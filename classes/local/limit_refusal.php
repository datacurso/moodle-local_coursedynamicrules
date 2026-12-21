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

namespace local_coursedynamicrules\local;

/**
 * What the plugin does when the AI request limit refuses a rule action.
 *
 * The Datacurso AI provider counts every AI request of a student before it leaves the site and refuses
 * the ones over the limit with the "error_ratelimit_exceeded" error. For a rule that run did nothing: no
 * activity was created and nothing was sent, so the action is retried on a later run. The teachers who
 * manage the course are told once, and again only after a later run of the rule worked.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class limit_refusal {
    /** @var string Capability that makes a user a teacher of the rules of a course. */
    private const TEACHER_CAPABILITY = 'local/coursedynamicrules:managerule';

    /**
     * @var string[] Error codes of the provider for the refusals that pass: a request of the student still running,
     *               and a request counter that could not decide. The provider refuses both before any work starts.
     */
    private const TRANSIENT_ERRORCODES = ['error_request_in_progress', 'request_limit_unavailable'];

    /**
     * Whether a failure is the AI request limit refusing the call.
     *
     * @param \Throwable $error The failure.
     * @return bool
     */
    public static function is_refusal(\Throwable $error): bool {
        return $error instanceof \moodle_exception
            && $error->module === 'aiprovider_datacurso'
            && $error->errorcode === 'error_ratelimit_exceeded';
    }

    /**
     * Whether a failure is the provider refusing the call for a reason that passes: a request of the student is still
     * running, or the request counter could not decide.
     *
     * That is a passing condition, not a limit reached: the teachers are not told and the action is retried. The
     * provider raises the refusal of an unavailable counter under the code of its generic HTTP error, so it is told
     * apart by its class too, named as a string so an older provider without that class does not break this plugin.
     * A license over its site limit or a signature that was not accepted do not pass on their
     * own, so they are not here and keep the usual failure path.
     *
     * @param \Throwable $error The failure.
     * @return bool
     */
    public static function is_in_progress(\Throwable $error): bool {
        if (!($error instanceof \moodle_exception) || $error->module !== 'aiprovider_datacurso') {
            return false;
        }
        $unavailableclass = '\\aiprovider_datacurso\\local\\request_limit_unavailable';
        return in_array($error->errorcode, self::TRANSIENT_ERRORCODES, true)
            || (class_exists($unavailableclass) && $error instanceof $unavailableclass);
    }

    /**
     * Remember the moment the student may try again, so the action does not call the service before it.
     *
     * Only a moment between now and one day ahead is kept; anything else is ignored and the action is simply
     * retried on the next run.
     *
     * @param int $ruleid The rule whose action was refused.
     * @param int $userid The student.
     * @param \Throwable $error The refusal; it carries the moment in its resetat property.
     * @return void
     */
    public static function remember_retry_at(int $ruleid, int $userid, \Throwable $error): void {
        $resetat = property_exists($error, 'resetat') ? $error->resetat : 0;
        if (!is_int($resetat)) {
            return;
        }
        $now = time();
        if ($resetat <= $now || $resetat > $now + DAYSECS) {
            return;
        }
        set_config(self::retry_config_name($ruleid, $userid), $resetat, 'local_coursedynamicrules');
    }

    /**
     * Whether the action of a rule must wait for a student because the limit named a moment still ahead.
     *
     * @param int $ruleid The rule.
     * @param int $userid The student.
     * @return bool
     */
    public static function must_wait(int $ruleid, int $userid): bool {
        $name = self::retry_config_name($ruleid, $userid);
        $retryat = (int) get_config('local_coursedynamicrules', $name);
        if ($retryat <= 0) {
            return false;
        }
        if ($retryat > time()) {
            return true;
        }
        unset_config($name, 'local_coursedynamicrules');
        return false;
    }

    /**
     * Forget the wait of a student: a run worked.
     *
     * @param int $ruleid The rule.
     * @param int $userid The student.
     * @return void
     */
    public static function clear_retry(int $ruleid, int $userid): void {
        $name = self::retry_config_name($ruleid, $userid);
        if (get_config('local_coursedynamicrules', $name)) {
            unset_config($name, 'local_coursedynamicrules');
        }
    }

    /**
     * Whether a wait of the student is stored, for any rule.
     *
     * @param int $userid The student.
     * @return bool
     */
    public static function has_retry_of(int $userid): bool {
        return self::stored_retry_names($userid, null) !== [];
    }

    /**
     * Forget the waits of a student, for every rule or only for the rules of one course.
     *
     * @param int $userid The student.
     * @param int|null $courseid The course whose rules are cleared, or null for every rule.
     * @return void
     */
    public static function forget_user(int $userid, ?int $courseid = null): void {
        $ruleids = null;
        if ($courseid !== null) {
            $ruleids = self::rule_ids_of_course($courseid);
        }
        self::unset_names(self::stored_retry_names($userid, $ruleids));
    }

    /**
     * Forget the waits of every student for the rules of a course.
     *
     * @param int $courseid The course.
     * @return void
     */
    public static function forget_course(int $courseid): void {
        $ruleids = self::rule_ids_of_course($courseid);
        self::unset_names(self::stored_retry_names(null, $ruleids));
    }

    /**
     * Ids of the rules of a course.
     *
     * @param int $courseid The course.
     * @return int[]
     */
    private static function rule_ids_of_course(int $courseid): array {
        global $DB;
        $ids = $DB->get_fieldset('local_coursedynamicrules_rule', 'id', ['courseid' => $courseid]);
        return array_map('intval', $ids);
    }

    /**
     * Names of the stored waits that match a student and a set of rules.
     *
     * @param int|null $userid The student, or null for any.
     * @param int[]|null $ruleids The rules, or null for any.
     * @return string[]
     */
    private static function stored_retry_names(?int $userid, ?array $ruleids): array {
        global $DB;
        $like = $DB->sql_like('name', ':name', true, true, false, '\\');
        $params = ['plugin' => 'local_coursedynamicrules', 'name' => $DB->sql_like_escape('limitretry_') . '%'];
        $names = $DB->get_fieldset_select('config_plugins', 'name', "plugin = :plugin AND $like", $params);
        $matching = [];
        foreach ($names as $name) {
            if (!preg_match('/^limitretry_(\d+)_(\d+)$/', $name, $parts)) {
                continue;
            }
            if ($userid !== null && (int) $parts[2] !== $userid) {
                continue;
            }
            if ($ruleids !== null && !in_array((int) $parts[1], $ruleids, true)) {
                continue;
            }
            $matching[] = $name;
        }
        return $matching;
    }

    /**
     * Remove stored settings of the plugin by name.
     *
     * @param string[] $names The names.
     * @return void
     */
    private static function unset_names(array $names): void {
        foreach ($names as $name) {
            unset_config($name, 'local_coursedynamicrules');
        }
    }

    /**
     * Tell the teachers of the course that the limit left a rule action unexecuted, once per refusal streak.
     *
     * Never throws: the caller is already handling the refusal.
     *
     * @param int $ruleid The rule whose action was refused.
     * @param int $courseid The course of the rule.
     * @param \Throwable $error The refusal; it carries the moment the student may try again.
     * @return int How many teachers were notified (0 when already notified or nobody to tell).
     */
    public static function notify_teachers_once(int $ruleid, int $courseid, \Throwable $error): int {
        global $DB;

        try {
            $lock = \core\lock\lock_config::get_lock_factory('local_coursedynamicrules')
                ->get_lock('limitnotice_' . $ruleid, 0);
            if (!$lock) {
                return 0;
            }
            try {
                if (get_config('local_coursedynamicrules', self::config_name($ruleid))) {
                    return 0;
                }
                $rule = $DB->get_record('local_coursedynamicrules_rule', ['id' => $ruleid, 'courseid' => $courseid]);
                $course = $DB->get_record('course', ['id' => $courseid]);
                if (!$rule || !$course) {
                    return 0;
                }
                // Marked before sending: a failure while sending must not turn into a message per student.
                set_config(self::config_name($ruleid), time(), 'local_coursedynamicrules');

                $resetat = property_exists($error, 'resetat') && is_int($error->resetat) ? $error->resetat : 0;
                $a = (object) [
                    'rule' => format_string($rule->name ?? '', true, ['context' => \context_course::instance($courseid)]),
                    'course' => format_string($course->fullname, true, ['context' => \context_course::instance($courseid)]),
                    'retry' => is_string($error->a ?? null) ? $error->a : '',
                ];
                $sent = 0;
                foreach (self::teachers($courseid) as $teacherid) {
                    $teacher = \core_user::get_user($teacherid);
                    if (!$teacher || $teacher->deleted) {
                        continue;
                    }
                    // Each notice is written in the language and time zone of its recipient, not of the process.
                    [$subject, $body] = self::in_language_of($teacher, function () use ($a, $resetat, $teacher) {
                        $text = clone $a;
                        if ($resetat > 0) {
                            $text->retry = userdate(
                                $resetat,
                                get_string('strftimedatetime', 'langconfig'),
                                \core_date::get_user_timezone($teacher)
                            );
                        }
                        return [
                            get_string('limitnotice_subject', 'local_coursedynamicrules', $text),
                            get_string('limitnotice_body', 'local_coursedynamicrules', $text),
                        ];
                    });
                    $message = new \core\message\message();
                    $message->component = 'local_coursedynamicrules';
                    $message->name = 'smart_rules_ai_notification';
                    $message->userfrom = \core_user::get_support_user();
                    $message->userto = $teacher;
                    $message->subject = $subject;
                    $message->fullmessage = $body;
                    $message->fullmessageformat = FORMAT_PLAIN;
                    $message->fullmessagehtml = '';
                    $message->smallmessage = $subject;
                    $message->notification = 1;
                    $message->courseid = $courseid;
                    if (message_send($message)) {
                        $sent++;
                    }
                }
                return $sent;
            } finally {
                $lock->release();
            }
        } catch (\Throwable $e) {
            mtrace('local_coursedynamicrules could not notify the limit refusal: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Run a callable with the interface language of a user, then restore the language of the process.
     *
     * @param \stdClass $user The recipient.
     * @param callable $build Builds what depends on the language.
     * @return mixed What the callable returns.
     */
    private static function in_language_of(\stdClass $user, callable $build): mixed {
        $previous = force_current_language((string) ($user->lang ?? ''));
        try {
            return $build();
        } finally {
            force_current_language($previous);
        }
    }

    /**
     * Re-arm the notice of a rule: a later run worked, so a new refusal deserves a new message.
     *
     * @param int $ruleid The rule.
     * @return void
     */
    public static function clear_notice(int $ruleid): void {
        if (get_config('local_coursedynamicrules', self::config_name($ruleid))) {
            unset_config(self::config_name($ruleid), 'local_coursedynamicrules');
        }
    }

    /**
     * Name of the setting that remembers the notice of a rule.
     *
     * @param int $ruleid The rule.
     * @return string
     */
    private static function config_name(int $ruleid): string {
        return 'limitnotice_' . $ruleid;
    }

    /**
     * Name of the setting that remembers when a student may try again for a rule.
     *
     * @param int $ruleid The rule.
     * @param int $userid The student.
     * @return string
     */
    private static function retry_config_name(int $ruleid, int $userid): string {
        return 'limitretry_' . $ruleid . '_' . $userid;
    }

    /**
     * Ids of the active enrolled users who manage the rules of the course.
     *
     * @param int $courseid The course.
     * @return int[]
     */
    private static function teachers(int $courseid): array {
        $context = \context_course::instance($courseid);
        $users = get_enrolled_users($context, self::TEACHER_CAPABILITY, 0, 'u.id', 'u.id', 0, 0, true);
        return array_map('intval', array_keys($users));
    }
}
