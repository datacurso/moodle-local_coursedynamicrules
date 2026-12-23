<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_coursedynamicrules\action\createaiactivity;

use moodle_url;
use aiprovider_datacurso\httpclient\ai_course_api;
use core_availability\tree;
use local_coursedynamicrules\action\enableactivity\enableactivity_action;
use local_coursedynamicrules\core\action;
use local_coursedynamicrules\core\rule;
use local_coursedynamicrules\form\actions\createaiactivity_form;
use local_coursedynamicrules\helper\component_renderer;
use local_coursedynamicrules\helper\course_students;
use local_coursedynamicrules\local\aiactivity_key;
use local_coursedynamicrules\local\limit_refusal;
use local_coursedynamicrules\local\generated_text_eraser;
use local_coursedynamicrules\local\owned_gate_eraser;
use local_coursedynamicrules\local\payload_anonymizer;
use local_coursedynamicrules\local\remote_erasure;
use local_coursegen\ai_context;
use local_coursegen\local\service\create_mod_service;

/**
 * Class createaiactivity_action
 *
 * @package    local_coursedynamicrules
 * @copyright  2025 Wilber Narvaez <https://datacurso.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class createaiactivity_action extends action {
    /** @var int Minimum local_coursegen version providing the create_mod_service API. */
    public const COURSEGEN_MIN_VERSION = 2026082400;

    /** @var int Maximum seconds to keep the activity generation stream open. */
    public const STREAM_TIMEOUT = 600;

    /** @var int Plan approvals sent per generation before giving up on a service that keeps asking. */
    public const MAX_APPROVAL_ROUNDS = 1;

    /** @var string[] Stream event types that end a stream read. */
    public const TERMINAL_EVENT_TYPES = ['completed', 'failed', 'error', 'review_needed'];

    /** @var string type of the action */
    protected $type = 'createaiactivity';

    /**
     * Execute the action
     *
     * The request is recorded for the student (remote_erasure::record_request()) BEFORE /activity/init
     * is called, under a random client request id that the call carries as client_request_id; the
     * thread id is added once the answer arrives. When the service opened the thread but its answer
     * never arrived (a timeout or a dropped connection), the row stays with its key and no thread id,
     * so the request is still listed in a privacy export and erased by key (CDR-PRIV-001-R2).
     * Residual limit: a course service that predates client_request_id ignores the key, so against
     * such a service the request whose answer was lost can neither be exported nor erased by it, and
     * a user-wide erasure reaches its thread only if its run finished.
     *
     * @param object $context Context of the rule
     */
    public function execute($context) {
        global $CFG, $COURSE, $DB, $OUTPUT, $PAGE;

        $coursegenversion = $this->get_coursegen_versiondb();
        if ($coursegenversion === null) {
            debugging(get_string('error_required_local_coursegen', 'local_coursedynamicrules'), DEBUG_DEVELOPER);
            return;
        }
        if ($coursegenversion < self::COURSEGEN_MIN_VERSION) {
            debugging(
                get_string(
                    'error_required_local_coursegen_version',
                    'local_coursedynamicrules',
                    self::COURSEGEN_MIN_VERSION
                ),
                DEBUG_DEVELOPER
            );
            return;
        }

        $courseid = $context->courseid;
        $userid = $context->userid;

        $message = $this->params->message ?? '';
        if (trim($message) === '') {
            debugging(get_string('error_empty_aiactivity_prompt', 'local_coursedynamicrules'), DEBUG_DEVELOPER);
            return;
        }

        // The activity is for students: a teacher walked by the rule gets none and spends no AI request.
        if (!course_students::is_student((int) $courseid, (int) $userid)) {
            mtrace("local_coursedynamicrules createaiactivity skipped: user {$userid} is not a student of "
                . "course {$courseid}.");
            return;
        }

        // One activity per action and student (CDR-SEC-006). Every trigger can fire again - a
        // regrade, a completion ticked back on, the next period of a periodic rule - and two cron
        // processes can run the same rule at once. The lock serialises generation for this student;
        // the key, checked under it, stops any later trigger before the paid call.
        $actionid = (int) $this->get_id();
        $key = aiactivity_key::for_action_user($actionid, (int) $userid);
        $lock = \core\lock\lock_config::get_lock_factory('local_coursedynamicrules')
            ->get_lock("aigen_{$actionid}_{$userid}", 0);
        if (!$lock) {
            mtrace("local_coursedynamicrules createaiactivity skipped: another process is generating "
                . "this activity (action {$actionid}).");
            return;
        }

        // The step being attempted, reported with a failure so the task log tells which call failed.
        $stage = 'init';
        // Known once the service opened the thread, so a failure can keep it erasable.
        $requestid = null;
        $threadid = null;
        $clientrequestid = null;
        try {
            require_once($CFG->dirroot . '/course/lib.php');
            require_once($CFG->dirroot . '/course/modlib.php');

            if ($this->generated_module_exists((int) $courseid, (int) $userid, $key)) {
                return;
            }

            // The limit named a moment for this student that has not come yet: the service would only refuse again.
            if (limit_refusal::must_wait((int) $this->get_ruleid(), (int) $userid)) {
                mtrace("local_coursedynamicrules createaiactivity waits: the AI request limit names a retry time "
                    . "that has not come (action {$actionid}, user {$userid}); retry later.");
                return;
            }

            $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
            $user = $DB->get_record('user', ['id' => $userid], '*', MUST_EXIST);

            $sectionnum = (int) ($this->params->sectionnum ?? 0);
            $beforemod = $this->params->beforemod ?? null;
            $beforemod = $beforemod ? (int) $beforemod : null;
            $generateimages = !empty($this->params->generateimages);

            $prompt = $this->build_prompt($message, $course, $user);

            // The v2 service has no server-side course context: a custom prompt is the
            // only context type it can honor, inlined as a preamble of the instructions.
            $aicontext = ai_context::get_valid_course_context($courseid);
            $instructions = $prompt;
            if (!empty($aicontext->prompt_text)) {
                $instructions = trim(html_to_text($aicontext->prompt_text, 0, false)) . "\n\n" . $instructions;
            }

            // No site_url here (CDR-PRIV-001-R2): nothing in this plugin needs the service to know
            // it. aiprovider_datacurso's shared transport adds site_id and the language to the body, and
            // leaves the site URL and the time zone out for this plugin (datacurso_api_base);
            // tests/privacy/outgoing_request_test.php captures the final body and pins it.
            $payload = [
                'instructions' => $instructions,
                'lang' => $this->resolve_request_language($user, $course),
                'with_images' => $generateimages,
                // The student, sent explicitly for billing as the site-scoped pseudonym of the AI provider
                // (CDR-PRIV-001-R2), never the Moodle id: without a userid the transport falls back to
                // $USER, which under cron is the administrator.
                'userid' => $this->pseudonym_of((int) $userid),
                // Rules run unattended from cron: nobody can approve the plan.
                'auto_approve' => true,
                // Billing identity: consumption belongs to SmartRules, not coursegen.
                'service_id' => 'local_coursedynamicrules',
            ];

            // The course URL is masked too: it carries the site address and the course id, and
            // {$a->courseurl} or a URL typed by hand puts it in the instructions.
            $anonymized = payload_anonymizer::anonymize($payload, $user, self::course_url($course));
            $payload = $anonymized['payload'];
            $replacements = $anonymized['replacements'];

            // The correlation key (CDR-PRIV-001-R2): a random UUID that names nobody, sent with the
            // call and stored by the service before any run. Added after the anonymiser, which has
            // nothing to mask in it.
            $clientrequestid = remote_erasure::new_client_request_id();
            $payload['client_request_id'] = $clientrequestid;

            // These calls may take a long time depending on prompt complexity.
            \core_php_time_limit::raise();
            raise_memory_limit(MEMORY_EXTRA);
            \core\session\manager::write_close();

            $baseurl = get_config('local_coursegen', 'datacurso_service_url') ?: null;
            $baseurleu = get_config('local_coursegen', 'datacurso_service_url_eu') ?: null;
            $client = $this->get_api_client($baseurl, $baseurleu);
            // The request is logged in the course of the rule and for the student it is made for, not
            // for the administrator cron runs as.
            if (method_exists($client, 'set_audit_context')) {
                $client->set_audit_context(\context_course::instance((int) $courseid), (int) $userid);
            }

            // From the call on, the course service may keep a thread for this student - the
            // instructions, the request configuration and, later, the generated activity - whatever
            // happens next, even if its answer is lost. The request is therefore recorded BEFORE the
            // call, under its key, so a privacy request can always list it and ask the service to
            // erase it (CDR-PRIV-001-R2).
            $requestid = remote_erasure::record_request(
                $actionid,
                (int) $courseid,
                (int) $userid,
                null,
                null,
                $clientrequestid
            );

            $init = $client->request('POST', '/activity/init', $payload);
            $threadid = is_array($init) ? ($init['thread_id'] ?? null) : null;
            if (!is_string($threadid) || $threadid === '') {
                throw new \moodle_exception('error_unexpected_airesponse', 'local_coursedynamicrules');
            }
            // An erasure may have run meanwhile: the thread is then recorded again, pending erasure.
            $requestid = remote_erasure::attach_thread(
                $requestid,
                $threadid,
                $actionid,
                (int) $courseid,
                (int) $userid,
                $clientrequestid
            );

            // The graph only advances while the stream is open: consume it until a lifecycle
            // event. The service ignores auto_approve and stops on review_needed once the plan
            // is drafted: nobody can review it under cron, so the plan is approved on the
            // student's behalf and the stream is read again - once, so a service that keeps
            // asking cannot spend credits in a loop.
            $streamurl = $client->get_base_url() . 'activity/stream/' . rawurlencode($threadid);
            $stage = 'stream';
            $event = $this->read_activity_stream($streamurl);
            $approvals = 0;
            while (($event['type'] ?? '') === 'review_needed') {
                $stage = 'feedback';
                if ($approvals >= self::MAX_APPROVAL_ROUNDS) {
                    throw new \moodle_exception(
                        'error_aiactivity_review_loop',
                        'local_coursedynamicrules',
                        '',
                        self::event_message($event)
                    );
                }
                $client->request('POST', '/activity/feedback', [
                    'thread_id' => $threadid,
                    'approval_status' => 'accept',
                    'instruction' => '',
                    // Explicit: under cron the provider would otherwise bill $USER, the administrator.
                    'userid' => $this->pseudonym_of((int) $userid),
                ]);
                $approvals++;
                $stage = 'stream';
                $event = $this->read_activity_stream($streamurl);
            }

            $eventtype = $event['type'] ?? '';
            if ($eventtype === 'failed' || $eventtype === 'error') {
                throw new \moodle_exception(
                    'error_aiactivity_generation_failed',
                    'local_coursedynamicrules',
                    '',
                    self::event_message($event)
                );
            }

            $resultinfo = ($eventtype === 'completed' && !empty($event['result'])) ? $event['result'] : null;
            if (!is_array($resultinfo)) {
                // The stream may have been cut right at the end: the persisted result
                // is the source of truth for a finished thread.
                $stage = 'result';
                $resultinfo = $client->request('GET', '/activity/result/' . rawurlencode($threadid));
            }
            $stage = 'create';

            $resultinfo = payload_anonymizer::deanonymize_data($resultinfo, $replacements);

            if (!is_array($resultinfo) || empty($resultinfo['resource_type'])) {
                throw new \moodle_exception('error_unexpected_airesponse', 'local_coursedynamicrules');
            }

            // The service may omit mod_settings for simple module types, but
            // create_mod_service reads the key unconditionally.
            if (isset($resultinfo['parameters']) && is_array($resultinfo['parameters'])) {
                $resultinfo['parameters']['mod_settings'] = $resultinfo['parameters']['mod_settings'] ?? null;
            }

            // The module form built by create_mod_service reads the current course from the
            // $COURSE global, and building it initialises the page theme, which resets
            // $COURSE to the site when the current page has no course. Under cron both
            // globals point at the site course, so module creation runs against a fresh
            // page bound to the target course, restored afterwards.
            $previouspage = $PAGE;
            $previouscourse = $COURSE;
            $previousoutput = $OUTPUT;
            $PAGE = new \moodle_page();
            $PAGE->set_course($course);
            try {
                $newcm = create_mod_service::create_from_ai_result($resultinfo, $course, $sectionnum, $beforemod);
            } finally {
                $PAGE = $previouspage;
                $COURSE = $previouscourse;
                $OUTPUT = $previousoutput;
            }

            // The key goes on before anything else can fail: from here on the activity exists. An ID
            // number the generator already set is kept; the marker below still identifies the module.
            if ((string) $DB->get_field('course_modules', 'idnumber', ['id' => $newcm->coursemodule]) === '') {
                self::set_generated_module_key((int) $newcm->coursemodule, $key);
            }
            // An erasure may have run while the generation used the thread: it is then recorded again,
            // pending erasure.
            $requestid = remote_erasure::attach_module(
                $requestid,
                (int) $newcm->coursemodule,
                $threadid,
                $actionid,
                (int) $courseid,
                (int) $userid,
                $clientrequestid
            );

            // Restrict the new activity to the current user only, and stamp the restriction as this
            // plugin's own. The stamp is what makes the student's id REACHABLE: nothing in core
            // accounts for course_modules.availability - availability_user is a null provider - so
            // this plugin's privacy provider is the only thing that can export or erase that id, and
            // it will only claim a node it can prove it wrote, because claiming an unmarked one would
            // mean rewriting restrictions teachers added by hand. Written bare, as it was until now,
            // the id was invisible to a data-subject request while tool_dataprivacy reported it
            // erased. The activity this action creates is recorded in no params and in no table of
            // the plugin, so the node itself is the only place that ownership can be recorded.
            $availabilityoptions = enableactivity_action::mark_node(
                (object) [
                    'type' => 'user',
                    'userids' => [$userid],
                ],
                (int) $this->get_id()
            );
            $availability = tree::get_root_json([$availabilityoptions], tree::OP_AND, false);

            $DB->set_field(
                'course_modules',
                'availability',
                json_encode($availability),
                ['id' => $newcm->coursemodule]
            );

            set_coursemodule_visible($newcm->coursemodule, 1);
            self::settle_late_erasure((int) $newcm->coursemodule, $requestid, $user);
            rebuild_course_cache($courseid, true);

            // A run that worked re-arms the notice of the teachers for the next refusal.
            limit_refusal::clear_notice((int) $this->get_ruleid());
            limit_refusal::clear_retry((int) $this->get_ruleid(), (int) $userid);
        } catch (\Throwable $e) {
            if (limit_refusal::is_refusal($e)) {
                // The AI request limit refused the call: nothing was sent and nothing was created, so
                // this is not a failure. The action runs again on a later run of the rule.
                mtrace("local_coursedynamicrules createaiactivity not sent: the AI request limit was reached "
                    . "(action {$actionid}, user {$userid}); it is retried on a later run.");
                if ($requestid !== null) {
                    self::settle_failed_request(
                        $e,
                        $requestid,
                        $threadid,
                        $actionid,
                        (int) $courseid,
                        (int) $userid,
                        $clientrequestid
                    );
                }
                limit_refusal::remember_retry_at((int) $this->get_ruleid(), (int) $userid, $e);
                limit_refusal::notify_teachers_once((int) $this->get_ruleid(), (int) $courseid, $e);
                return;
            }
            if (limit_refusal::is_in_progress($e)) {
                // A request of this student is still running: nothing was sent or created, so this is a passing
                // condition. Nobody is told and the action runs again on a later run of the rule.
                mtrace("local_coursedynamicrules createaiactivity not sent: a request of the user is still running "
                    . "(action {$actionid}, user {$userid}); it is retried on a later run.");
                if ($requestid !== null) {
                    self::settle_failed_request(
                        $e,
                        $requestid,
                        $threadid,
                        $actionid,
                        (int) $courseid,
                        (int) $userid,
                        $clientrequestid
                    );
                }
                return;
            }
            // The task log keeps a durable record even with debugging off: a failed PAID
            // generation must never be invisible (final-review finding - the same silence this
            // release's changelog criticizes about the 1.8.x breakage).
            mtrace('local_coursedynamicrules createaiactivity failed: [stage: ' . $stage . '] ' . $e->getMessage());
            debugging(
                get_string('error_unexpected_creating_aiactivity', 'local_coursedynamicrules', $e->getMessage()),
                DEBUG_DEVELOPER
            );
            if ($requestid !== null) {
                self::settle_failed_request($e, $requestid, $threadid, $actionid, (int) $courseid, (int) $userid, $clientrequestid);
            }
        } finally {
            $lock->release();
        }
    }

    /**
     * Take the student out of an activity created after their data was erased.
     *
     * The generation takes minutes, and an erasure made meanwhile found no activity to clean. Its request
     * is then recorded pending erasure (remote_erasure::attach_module()), which is what tells it. The
     * restriction and the key are only emptied when the account is gone: while it exists the rule would
     * just generate the activity again.
     *
     * @param int $cmid The generated module.
     * @param int $requestid The row recorded for the request.
     * @param \stdClass $user The account as it was when the generation started.
     * @return void
     */
    private static function settle_late_erasure(int $cmid, int $requestid, \stdClass $user): void {
        global $DB;

        if (!$DB->get_field(remote_erasure::TABLE, 'erasurerequested', ['id' => $requestid])) {
            return;
        }
        try {
            generated_text_eraser::erase($cmid, [(int) $user->id], $user);
        } finally {
            if ($DB->record_exists('user', ['id' => $user->id, 'deleted' => 1])) {
                owned_gate_eraser::erase($cmid, [(int) $user->id]);
            }
        }
    }

    /**
     * Leave the request of a failed generation recorded exactly as far as it reached the service.
     *
     * Refused by the provider before /activity/init left the site, the request names nothing on the
     * service and its row is forgotten. Once the service opened a thread, the failed generation may
     * have used it after an erasure removed its row, so it is kept erasable (remote_erasure::
     * release_thread()). Any other failure keeps the row, erasable by its key. Never throws: the
     * caller is already handling a failure.
     *
     * @param \Throwable $error Why the generation failed.
     * @param int $requestid The row recorded before /activity/init.
     * @param mixed $threadid The thread id the service answered with, or null.
     * @param int $actionid The action.
     * @param int $courseid The course.
     * @param int $userid The student.
     * @param string|null $clientrequestid The client request id.
     * @return void
     */
    private static function settle_failed_request(
        \Throwable $error,
        int $requestid,
        $threadid,
        int $actionid,
        int $courseid,
        int $userid,
        ?string $clientrequestid
    ): void {
        try {
            if ($threadid === null && remote_erasure::is_refused_before_sending($error)) {
                remote_erasure::forget_unsent($requestid);
            } else if (is_string($threadid) && $threadid !== '') {
                remote_erasure::release_thread($requestid, $threadid, $actionid, $courseid, $userid, $clientrequestid);
            }
        } catch (\Throwable $settleerror) {
            mtrace('local_coursedynamicrules createaiactivity could not settle the request record: '
                . $settleerror->getMessage());
        }
    }

    /**
     * Whether this action already generated the student's activity in the course.
     *
     * The key in the ID number is the record: it survives saving the module settings, which the
     * availability marker does not. Activities generated by 1.8.6 and 1.8.7 carry only the marker,
     * so a module whose marked node names this action and lists exactly this student counts too,
     * and is given its key now (only when its ID number is empty), so it no longer depends on the
     * marker. A deleted module does not count, nor does one whose ID number a teacher cleared in
     * the module settings (saving them also drops the marker): the next trigger generates again,
     * which is the documented way to re-arm it.
     *
     * @param int $courseid Course id.
     * @param int $userid Student.
     * @param string $key The student's key for this action.
     * @return bool
     */
    private function generated_module_exists(int $courseid, int $userid, string $key): bool {
        global $DB;

        if ($DB->record_exists('course_modules', ['course' => $courseid, 'idnumber' => $key, 'deletioninprogress' => 0])) {
            return true;
        }

        $actionid = (int) $this->get_id();
        // The LIKE only narrows the scan; the decoded tree decides (a ":1" marker also matches ":12").
        $marker = enableactivity_action::marker_prefix() . $actionid;
        $candidates = $DB->get_records_select(
            'course_modules',
            'course = :courseid AND deletioninprogress = 0 AND ' . $DB->sql_like('availability', ':marker'),
            ['courseid' => $courseid, 'marker' => '%' . $DB->sql_like_escape($marker) . '%'],
            'id',
            'id, idnumber, availability'
        );
        foreach ($candidates as $cm) {
            $tree = json_decode((string) $cm->availability);
            if (!is_object($tree)) {
                continue;
            }
            foreach (enableactivity_action::owned_user_nodes($tree) as $node) {
                $userids = array_map('intval', (array) ($node->userids ?? []));
                if (enableactivity_action::action_id_of($node) === $actionid && $userids === [$userid]) {
                    if ((string) $cm->idnumber === '') {
                        self::set_generated_module_key((int) $cm->id, $key);
                    }
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Write an idempotency key into a generated module's ID number, and into its grade item's.
     *
     * Core keeps the ID number of a module's main grade item (itemnumber 0) equal to the module's
     * own whenever the module settings are saved (course/modlib.php). The grade item follows here
     * too, so the gradebook does not show a different ID number until the next save; it is changed
     * only when it is empty or still holds the module's previous ID number, never when a teacher
     * set it.
     *
     * An empty key clears it, which the privacy eraser does when it erases the student
     * (owned_gate_eraser::erase()); the grade item is cleared only while it still holds the key.
     *
     * @param int $cmid Course module id.
     * @param string $key The key to write (aiactivity_key), or '' to clear it.
     * @return void
     */
    public static function set_generated_module_key(int $cmid, string $key): void {
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->libdir . '/gradelib.php');

        $cm = get_coursemodule_from_id('', $cmid, 0, false, MUST_EXIST);
        $previous = (string) $cm->idnumber;
        set_coursemodule_idnumber($cmid, $key);

        $item = \grade_item::fetch([
            'courseid' => $cm->course,
            'itemtype' => 'mod',
            'itemmodule' => $cm->modname,
            'iteminstance' => $cm->instance,
            'itemnumber' => 0,
        ]);
        if ($item && in_array((string) $item->idnumber, ['', $previous], true) && $item->idnumber !== $key) {
            $item->idnumber = $key;
            $item->update('local_coursedynamicrules');
        }
    }

    /**
     * Creates and returns an instance of the form for editing the action.
     *
     * @param mixed $action the action attribute for the form.
     * @param mixed $customdata form custom data.
     * @param string $method form method.
     * @param string $target form target.
     * @param mixed $attributes form attributes.
     * @param bool $editable whether the form is editable.
     * @param array|null $ajaxformdata ajax form data.
     */
    public function build_editform(
        $action = null,
        $customdata = null,
        $method = 'post',
        $target = '',
        $attributes = null,
        $editable = true,
        $ajaxformdata = null
    ) {
        $this->actionform = new createaiactivity_form(
            $action,
            $customdata,
            $method,
            $target,
            $attributes,
            $editable,
            $ajaxformdata
        );
    }

    /**
     * Saves the action after it has been created or edited.
     *
     * @param object $formdata
     * @return int The id of the saved action record.
     */
    public function save_action($formdata) {
        $params = [
            'message' => trim($formdata->message),
            'generateimages' => !empty($formdata->generateimages),
            'sectionnum' => (int) $formdata->sectionnum,
            'beforemod' => empty($formdata->beforemod) ? null : (int) $formdata->beforemod,
        ];

        return $this->upsert($params, $formdata);
    }

    /**
     * Returns the description of the action to visualization.
     *
     * @return string
     */
    public function get_description() {
        return $this->build_description(false);
    }

    #[\Override]
    public function get_listing_description() {
        return $this->build_description(true);
    }

    /**
     * Compose the description, with the AI prompt either whole or cut for the listing.
     *
     * @param bool $forlisting Whether to cut the prompt to the listing budget.
     * @return string
     */
    private function build_description(bool $forlisting) {
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');

        $course = get_course($this->courseid);
        $sectionnum = (int) ($this->params->sectionnum ?? 0);
        $sectionname = get_section_name($course, $sectionnum);
        // On the component page the WHOLE prompt, never a teaser: the operator reading that card
        // is reading what the AI service will actually receive (product ask 2026-08-31).
        $prompt = $this->params->message ?? '';
        if ($forlisting) {
            $prompt = component_renderer::cut_freetext($prompt);
        }

        $data = (object) [
            'section' => $sectionname,
            'prompt' => $prompt,
        ];

        $description = get_string('createaiactivity_description', 'local_coursedynamicrules', $data);

        $generateimages = !empty($this->params->generateimages) ? get_string('yes') : get_string('no');
        $description .= ' ' . get_string(
            'createaiactivity_description_generateimages',
            'local_coursedynamicrules',
            $generateimages
        );

        $beforemod = !empty($this->params->beforemod) ? (int) $this->params->beforemod : null;
        if ($beforemod) {
            $modinfo = get_fast_modinfo($course);
            $cm = $modinfo->cms[$beforemod] ?? null;
            if ($cm) {
                $description .= ' ' . get_string(
                    'createaiactivity_description_beforemod',
                    'local_coursedynamicrules',
                    $cm->name
                );
            }
        }

        return $description;
    }

    /**
     * The pseudonym the Datacurso services know a student by.
     *
     * The shared site-scoped pseudonym of aiprovider_datacurso, the same value it puts in every request of the
     * suite and the one a privacy request quotes to the services, so the Moodle id of the student is not in the
     * body this plugin builds.
     *
     * @param int $userid Moodle user id.
     * @return string 32-character hexadecimal token.
     */
    protected function pseudonym_of(int $userid): string {
        return \local_coursedynamicrules\local\provider_dependency::pseudonymise_userid($userid);
    }

    /**
     * Build the HTTP client for the Datacurso AI course service.
     *
     * Protected factory so tests can inject a double, mirroring the seam used by
     * local_coursegen's web services.
     *
     * @param string|null $baseurl Configured service URL override, or null for the provider default.
     * @param string|null $baseurleu Configured EU service URL override, or null for the provider default.
     * @return ai_course_api
     */
    protected function get_api_client(?string $baseurl, ?string $baseurleu): ai_course_api {
        return new ai_course_api(null, $baseurl, $baseurleu, 'local_coursedynamicrules');
    }

    /**
     * Build the cURL client that reads the activity stream. Protected so tests can record the request.
     *
     * @return \curl
     */
    protected function get_stream_curl(): \curl {
        return new \curl();
    }

    /**
     * Consume the activity generation SSE stream until a lifecycle event.
     *
     * The v2 service only advances the generation graph while this stream is
     * open, so the connection is held until a "completed", "failed", "error" or
     * "review_needed" event arrives (or STREAM_TIMEOUT expires). Returns that
     * event's data, or an empty array when the stream ended without one.
     *
     * @param string $streamurl Absolute URL of the activity stream.
     * @return array
     */
    protected function read_activity_stream(string $streamurl): array {
        $finalevent = [];
        $buffer = '';

        $curl = $this->get_stream_curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => self::STREAM_TIMEOUT,
            // A redirect is never followed: it would replay the signature of the request to another address.
            'CURLOPT_FOLLOWLOCATION' => false,
            'CURLOPT_MAXREDIRS' => 0,
            'CURLOPT_HTTPHEADER' => array_merge(
                ['Accept: text/event-stream'],
                \local_coursedynamicrules\local\provider_dependency::signature_header_lines('GET', $streamurl)
            ),
            'CURLOPT_RETURNTRANSFER' => false,
            'CURLOPT_WRITEFUNCTION' => function ($handle, $chunk) use (&$buffer, &$finalevent) {
                $buffer .= $chunk;
                while (($pos = strpos($buffer, "\n")) !== false) {
                    $line = substr($buffer, 0, $pos);
                    $buffer = substr($buffer, $pos + 1);
                    $event = self::terminal_event_from_line($line);
                    if ($event !== null) {
                        $finalevent = $event;
                        // Abort the transfer: the lifecycle event arrived.
                        return 0;
                    }
                }
                return strlen($chunk);
            },
        ]);

        $curl->get($streamurl);

        return $finalevent;
    }

    /**
     * Parse one SSE line and return its event when it ends a stream read.
     *
     * Only "data:" lines carrying a JSON object whose type is one of TERMINAL_EVENT_TYPES
     * count; progress events (status, token, done), comments and malformed lines return null.
     *
     * @param string $line One line of the event stream.
     * @return array|null The decoded event, or null when the line does not end the read.
     */
    public static function terminal_event_from_line(string $line): ?array {
        $line = trim($line);
        if (strpos($line, 'data:') !== 0) {
            return null;
        }
        $data = json_decode(trim(substr($line, 5)), true);
        if (!is_array($data)) {
            return null;
        }
        $type = $data['type'] ?? '';
        return in_array($type, self::TERMINAL_EVENT_TYPES, true) ? $data : null;
    }

    /**
     * Return the readable message of a stream event.
     *
     * The service localizes event messages as {string_id, string} objects; older events carry a
     * plain string.
     *
     * @param array $event Decoded stream event.
     * @return string
     */
    protected static function event_message(array $event): string {
        $message = $event['message'] ?? '';
        if (is_array($message)) {
            $message = $message['string'] ?? json_encode($message);
        }
        return (string) $message;
    }

    /**
     * Return the installed local_coursegen version, or null when it is not installed.
     *
     * @return int|null
     */
    protected function get_coursegen_versiondb(): ?int {
        $plugininfo = \core_plugin_manager::instance()->get_plugin_info('local_coursegen');
        if (!$plugininfo || empty($plugininfo->versiondb)) {
            return null;
        }

        return (int) $plugininfo->versiondb;
    }

    /**
     * Resolve the language to request from the AI service.
     *
     * Under cron the current language is the site default, so the target user's language
     * is preferred, then the course language. The result is normalised to the primary
     * language subtag (e.g. "es_MX" or "es-mx" become "es").
     *
     * @param \stdClass $user Target user of the rule.
     * @param \stdClass $course Course the activity is created in.
     * @return string
     */
    protected function resolve_request_language(\stdClass $user, \stdClass $course): string {
        $candidates = [
            $user->lang ?? '',
            $course->lang ?? '',
            current_language(),
        ];

        foreach ($candidates as $candidate) {
            $normalized = trim(\core_text::strtolower(str_replace('-', '_', (string) $candidate)));
            if ($normalized === '') {
                continue;
            }
            $parts = explode('_', $normalized);
            if ($parts[0] !== '') {
                return $parts[0];
            }
        }

        return 'en';
    }

    /**
     * The plugins the AI activity form needs: the gate it writes, the generator it calls and the
     * provider that answers.
     *
     * @return array
     */
    public static function required_plugins(): array {
        return [
            [
                'pluginname' => 'availability_user',
                'enableurl' => new moodle_url('/admin/tool/availabilityconditions/'),
                'downloadurl' => 'https://moodle.org/plugins/availability_user/versions',
            ],
            [
                'pluginname' => 'local_coursegen',
                'downloadurl' => 'https://moodle.org/plugins/local_coursegen/versions',
            ],
            [
                'pluginname' => 'aiprovider_datacurso',
                'downloadurl' => 'https://moodle.org/plugins/aiprovider_datacurso/versions',
            ],
        ];
    }

    /**
     * The markers this action substitutes, in the order the help should list them.
     *
     * The form asks the action instead of repeating the list, so the help cannot drift from what is
     * actually replaced below - which is exactly how the AI form came to offer {$a->courselink}, a
     * marker its own action never knew, leaving the literal text in the prompt.
     *
     * @return string[] Marker names, without the {$a->...} wrapper.
     */
    public static function placeholder_markers(): array {
        return ['coursename', 'courseurl', 'fullname', 'firstname', 'lastname'];
    }

    /**
     * Build the AI prompt replacing placeholders.
     *
     * @param string $message
     * @param \stdClass $course
     * @param \stdClass $user
     * @return string
     */
    protected function build_prompt(string $message, \stdClass $course, \stdClass $user): string {
        $placeholders = [
            '{$a->coursename}' => format_string($course->fullname),
            '{$a->courseurl}' => self::course_url($course),
            '{$a->fullname}' => fullname($user),
            '{$a->firstname}' => $user->firstname,
            '{$a->lastname}' => $user->lastname,
        ];

        return strtr($message, $placeholders);
    }

    /**
     * The URL {$a->courseurl} stands for, which the anonymizer masks before the request leaves.
     *
     * @param \stdClass $course
     * @return string
     */
    private static function course_url(\stdClass $course): string {
        return (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false);
    }
}
