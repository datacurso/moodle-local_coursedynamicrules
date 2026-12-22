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

use aiprovider_datacurso\httpclient\ai_course_api;
use local_coursedynamicrules\local\limit_refusal;
use local_coursedynamicrules\local\remote_erasure;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../fixtures/testable_createaiactivity_action.php');

/**
 * How the AI activity action behaves under the AI request limit (milestone 529).
 *
 * The provider refuses a call over the limit before anything leaves the site. For the rule that run did
 * nothing: no row stays, the teachers are told once and the action is retried on a later run. Teachers
 * walked by a rule get no AI activity, and the call is logged for the student, not for cron.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \local_coursedynamicrules\action\createaiactivity\createaiactivity_action
 * @covers     \local_coursedynamicrules\local\limit_refusal
 * @covers     \local_coursedynamicrules\helper\course_students
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class createaiactivity_request_limit_test extends \advanced_testcase {
    /** @var int Rule of the action under test. */
    private int $ruleid;

    /** @var int Action under test. */
    private int $actionid;

    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
        foreach (['aiprovider_datacurso', 'local_coursegen'] as $component) {
            if (!\core_plugin_manager::instance()->get_plugin_info($component)) {
                $this->markTestSkipped($component . ' is not installed; the AI activity action requires it.');
            }
        }
        $this->setAdminUser();
    }

    protected function tearDown(): void {
        testable_createaiactivity_action::reset();
        parent::tearDown();
    }

    /**
     * A course with a rule holding one AI action, a student and a teacher.
     *
     * @return array [course, student, teacher]
     */
    private function create_scenario(): array {
        global $DB;
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->ruleid = (int) $DB->insert_record('local_coursedynamicrules_rule', (object) [
            'courseid' => $course->id,
            'name' => 'AI rule',
            'active' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $this->actionid = (int) $DB->insert_record('local_coursedynamicrules_action', (object) [
            'ruleid' => $this->ruleid,
            'name' => 'createaiactivity',
            'actiontype' => 'createaiactivity',
            'params' => json_encode(['message' => 'Create a page', 'generateimages' => false, 'sectionnum' => 0,
                'beforemod' => null]),
        ]);
        return [$course, $student, $teacher];
    }

    /**
     * A client double that answers every call with the given callable and records the audit context set on it.
     *
     * @param callable $answer Answer of request().
     * @param array|null $audit Filled with [context, relateduserid] when the audit context is set.
     * @return ai_course_api
     */
    private function client(callable $answer, ?array &$audit = null): ai_course_api {
        $client = $this->getMockBuilder(ai_course_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['request', 'get_base_url', 'set_audit_context'])
            ->getMock();
        $client->method('request')->willReturnCallback($answer);
        $client->method('get_base_url')->willReturn('https://ai.example.test/api/v1/');
        $client->method('set_audit_context')->willReturnCallback(
            function (\context $context, ?int $relateduserid = null) use (&$audit, $client) {
                $audit = [$context, $relateduserid];
                return $client;
            }
        );
        return $client;
    }

    /**
     * The refusal the provider raises when the limit is reached.
     *
     * @return \moodle_exception
     */
    private function refusal(): \moodle_exception {
        $class = '\\aiprovider_datacurso\\local\\request_limit_exceeded';
        if (class_exists($class)) {
            return new $class(1893495600);
        }
        return new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso', '', '1 Jan 2030, 10:00');
    }

    /**
     * Run the action for a user, discarding what the task log would print.
     *
     * @param \stdClass $course The course.
     * @param \stdClass $user The user.
     * @return string What was printed.
     */
    private function run_action(\stdClass $course, \stdClass $user): string {
        global $DB;
        $record = $DB->get_record('local_coursedynamicrules_action', ['id' => $this->actionid], '*', MUST_EXIST);
        $action = new testable_createaiactivity_action($record, (int) $course->id);
        ob_start();
        try {
            $action->execute((object) ['courseid' => $course->id, 'userid' => (int) $user->id]);
        } finally {
            $output = ob_get_clean();
        }
        return $output;
    }

    /**
     * A flat page result, as the service returns it.
     *
     * @return array
     */
    private function page_result(): array {
        return [
            'action' => 'create',
            'resource_type' => 'page',
            'parameters' => [
                'modulename' => 'page',
                'name' => 'AI page',
                'introeditor' => ['text' => '<p>Intro</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
                'page' => ['text' => '<p>Content</p>', 'format' => FORMAT_HTML, 'itemid' => 0],
                'display' => 5,
                'printintro' => 0,
                'printlastmodified' => 1,
                'visible' => 1,
                'cmidnumber' => '',
            ],
        ];
    }

    /**
     * A call the limit refuses leaves no row behind, creates nothing and is not reported as a failure.
     */
    public function test_a_refused_call_leaves_no_row_and_no_activity(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        $calls = 0;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls) {
            $calls++;
            throw $this->refusal();
        });

        $output = $this->run_action($course, $student);

        $this->assertSame(1, $calls);
        $this->assertStringContainsString('AI request limit was reached', $output);
        $this->assertStringNotContainsString('failed', $output);
        $this->assertSame(0, $DB->count_records(remote_erasure::TABLE, ['userid' => $student->id]));
        $this->assertSame(0, $DB->count_records('page', ['course' => $course->id]));
        $this->assertDebuggingNotCalled();
    }

    /**
     * A refused action is not marked as done: the next run calls the service again and creates the activity.
     */
    public function test_a_refused_action_is_retried_on_a_later_run(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        $answers = [
            function () {
                throw $this->refusal();
            },
            fn() => ['thread_id' => 'thread-1', 'status' => 'pending'],
        ];
        $calls = 0;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls, $answers) {
            return $answers[$calls++]();
        });
        testable_createaiactivity_action::$streamevent = ['type' => 'completed', 'result' => $this->page_result()];

        $this->run_action($course, $student);
        $this->assertSame(0, $DB->count_records('page', ['course' => $course->id]));

        $this->run_action($course, $student);
        $this->assertSame(2, $calls);
        $this->assertSame(1, $DB->count_records('page', ['course' => $course->id]));
    }

    /**
     * The teachers of the course get one notice, however many students the limit refuses.
     */
    public function test_the_teachers_are_notified_once_per_streak(): void {
        [$course, $student, $teacher] = $this->create_scenario();
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        testable_createaiactivity_action::$client = $this->client(function () {
            throw $this->refusal();
        });
        $sink = $this->redirectMessages();

        $this->run_action($course, $student);
        $this->run_action($course, $other);

        $messages = $sink->get_messages();
        $this->assertCount(1, $messages);
        $this->assertSame((int) $teacher->id, (int) $messages[0]->useridto);
        $this->assertStringContainsString('AI rule', $messages[0]->subject);
        $retry = class_exists('\\aiprovider_datacurso\\local\\request_limit_exceeded')
            ? userdate(1893495600, get_string('strftimedatetime', 'langconfig'))
            : '1 Jan 2030, 10:00';
        $this->assertStringContainsString($retry, $messages[0]->fullmessage);
    }

    /**
     * The notice is written for the teacher who receives it: the language and the time zone of the teacher, not
     * the ones of the background process that sends it.
     */
    public function test_the_notice_uses_the_language_and_time_zone_of_the_teacher(): void {
        global $CFG;
        [$course, $student] = $this->create_scenario();
        $this->simulate_cron_in_spanish();
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher', [
            'lang' => 'en',
            'timezone' => 'America/Bogota',
        ]);
        testable_createaiactivity_action::$client = $this->client(function () {
            throw $this->refusal();
        });
        $sink = $this->redirectMessages();

        $this->run_action($course, $student);

        $messages = array_values(array_filter(
            $sink->get_messages(),
            fn($message) => (int) $message->useridto === (int) $teacher->id
        ));
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('AI request limit', $messages[0]->fullmessage);
        $this->assertStringContainsString('1 January 2030, 6:00 AM', $messages[0]->fullmessage);
        $this->assertStringContainsString('AI request limit', $messages[0]->subject);
        $this->assertSame('es', $CFG->lang, 'The process language is restored after the notice.');
    }

    /**
     * A teacher who reads Spanish keeps getting the notice in Spanish.
     */
    public function test_the_notice_of_a_spanish_teacher_is_in_spanish(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        $this->simulate_cron_in_spanish();
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher', [
            'timezone' => 'America/Bogota',
        ]);
        $DB->set_field('user', 'lang', 'es', ['id' => $teacher->id]);
        testable_createaiactivity_action::$client = $this->client(function () {
            throw $this->refusal();
        });
        $sink = $this->redirectMessages();

        $this->run_action($course, $student);

        $messages = array_values(array_filter(
            $sink->get_messages(),
            fn($message) => (int) $message->useridto === (int) $teacher->id
        ));
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('límite de solicitudes de IA', $messages[0]->fullmessage);
        $this->assertStringContainsString('06:00', $messages[0]->fullmessage);
    }

    /**
     * Make the process run like the cron of a Spanish site on a server in London: Spanish, London time, nobody logged in.
     *
     * @return void
     */
    private function simulate_cron_in_spanish(): void {
        global $CFG;
        $langdir = $CFG->dataroot . '/lang/es';
        if (!is_dir($langdir)) {
            mkdir($langdir, $CFG->directorypermissions, true);
        }
        file_put_contents(
            $langdir . '/langconfig.php',
            "<?php\n\$string['thislanguage'] = 'Espanol';\n\$string['thislanguageint'] = 'Spanish';\n"
            . "\$string['strftimedatetime'] = '%d de %B de %Y, %H:%M';\n"
        );
        get_string_manager()->reset_caches();
        $CFG->lang = 'es';
        $CFG->timezone = 'Europe/London';
        $this->setUser(0);
    }

    /**
     * After a run that worked, a new refusal is notified again.
     */
    public function test_a_run_that_worked_rearms_the_notice(): void {
        [$course, $student, $teacher] = $this->create_scenario();
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $sink = $this->redirectMessages();

        testable_createaiactivity_action::$client = $this->client(function () {
            throw $this->refusal();
        });
        $this->run_action($course, $student);
        $this->assertCount(1, $sink->get_messages());

        testable_createaiactivity_action::$client = $this->client(fn() => ['thread_id' => 'thread-1', 'status' => 'pending']);
        testable_createaiactivity_action::$streamevent = ['type' => 'completed', 'result' => $this->page_result()];
        $this->run_action($course, $other);

        testable_createaiactivity_action::$client = $this->client(function () {
            throw $this->refusal();
        });
        $this->run_action($course, $student);
        $this->assertCount(2, $sink->get_messages());
    }

    /**
     * A refusal that names the moment the student may try again holds the action back until then, for that student only.
     */
    public function test_the_action_waits_for_the_retry_time_of_the_refusal(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $calls = 0;
        $retryat = time() + 1800;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls, $retryat) {
            $calls++;
            if ($calls === 1) {
                throw new \aiprovider_datacurso\local\request_limit_exceeded($retryat);
            }
            return ['thread_id' => 'thread-' . $calls, 'status' => 'pending'];
        });
        testable_createaiactivity_action::$streamevent = ['type' => 'completed', 'result' => $this->page_result()];

        $this->run_action($course, $student);
        $this->assertSame(1, $calls);

        $printed = $this->run_action($course, $student);
        $this->assertSame(1, $calls, 'The service is not called again before the retry time.');
        $this->assertStringContainsString('retry', $printed);

        $this->run_action($course, $other);
        $this->assertSame(2, $calls, 'Another student is not held back.');

        $name = 'limitretry_' . $this->ruleid . '_' . $student->id;
        set_config($name, time() - 1, 'local_coursedynamicrules');
        $this->run_action($course, $student);
        $this->assertSame(3, $calls, 'After the retry time the service is called again.');
        $this->assertFalse(get_config('local_coursedynamicrules', $name), 'A run that worked forgets the wait.');
    }

    /**
     * A retry time that is in the past, or further than a day ahead, is not remembered.
     *
     * @dataProvider out_of_range_retry_times_provider
     * @param int $retryat Moment the refusal names.
     */
    public function test_an_out_of_range_retry_time_is_not_remembered(int $retryat): void {
        [$course, $student] = $this->create_scenario();
        $calls = 0;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls, $retryat) {
            $calls++;
            throw new \aiprovider_datacurso\local\request_limit_exceeded($retryat);
        });

        $this->run_action($course, $student);
        $this->run_action($course, $student);

        $this->assertSame(2, $calls);
        $this->assertFalse(get_config('local_coursedynamicrules', 'limitretry_' . $this->ruleid . '_' . $student->id));
    }

    /**
     * Retry times that must not hold the action back.
     *
     * @return array
     */
    public static function out_of_range_retry_times_provider(): array {
        return [
            'PHP_INT_MAX' => [PHP_INT_MAX],
            'eleven digits' => [99999999999],
            'past' => [1000000000],
            'a day and a minute ahead' => [time() + 86400 + 60],
        ];
    }

    /**
     * A request that is still running is a passing condition: nobody is told and the action is retried at once.
     */
    public function test_a_request_in_progress_is_transient_and_tells_nobody(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        $calls = 0;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls) {
            $calls++;
            if ($calls === 1) {
                throw new \aiprovider_datacurso\local\request_in_progress(time() + 5);
            }
            return ['thread_id' => 'thread-1', 'status' => 'pending'];
        });
        testable_createaiactivity_action::$streamevent = ['type' => 'completed', 'result' => $this->page_result()];
        $sink = $this->redirectMessages();

        $this->run_action($course, $student);

        $this->assertCount(0, $sink->get_messages(), 'The teachers are not told about a request in progress.');
        $this->assertSame(0, $DB->count_records(remote_erasure::TABLE));
        $this->assertFalse(get_config('local_coursedynamicrules', 'limitnotice_' . $this->ruleid));
        $this->assertFalse(get_config('local_coursedynamicrules', 'limitretry_' . $this->ruleid . '_' . $student->id));

        $this->run_action($course, $student);
        $this->assertSame(2, $calls);
        $this->assertSame(1, $DB->count_records('page', ['course' => $course->id]));
    }

    /**
     * A request counter that could not decide refused the call before any work: it is transient like a request in
     * progress, so nobody is told and the action is retried on a later run.
     */
    public function test_a_counter_that_could_not_decide_is_transient_and_tells_nobody(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        $calls = 0;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls) {
            $calls++;
            if ($calls === 1) {
                throw new \aiprovider_datacurso\local\request_limit_unavailable();
            }
            return ['thread_id' => 'thread-1', 'status' => 'pending'];
        });
        testable_createaiactivity_action::$streamevent = ['type' => 'completed', 'result' => $this->page_result()];
        $sink = $this->redirectMessages();

        $this->run_action($course, $student);

        $this->assertCount(0, $sink->get_messages());
        $this->assertSame(0, $DB->count_records(remote_erasure::TABLE));
        $this->assertFalse(get_config('local_coursedynamicrules', 'limitnotice_' . $this->ruleid));

        $this->run_action($course, $student);
        $this->assertSame(2, $calls);
        $this->assertSame(1, $DB->count_records('page', ['course' => $course->id]));
    }

    /**
     * The refusals that pass are told apart from the ones that do not: a license over its site limit and a signature
     * that was not accepted do not fix themselves on a later run.
     */
    public function test_is_in_progress_recognises_only_the_refusals_that_pass(): void {
        $this->assertTrue(limit_refusal::is_in_progress(new \moodle_exception('error_request_in_progress', 'aiprovider_datacurso')));
        $this->assertTrue(limit_refusal::is_in_progress(new \moodle_exception('request_limit_unavailable', 'aiprovider_datacurso')));
        $this->assertTrue(limit_refusal::is_in_progress(new \aiprovider_datacurso\local\request_limit_unavailable()));
        $this->assertFalse(limit_refusal::is_in_progress(new \moodle_exception('request_site_limit_reached', 'aiprovider_datacurso')));
        $this->assertFalse(limit_refusal::is_in_progress(new \moodle_exception('request_signature_invalid', 'aiprovider_datacurso')));
        $this->assertFalse(limit_refusal::is_in_progress(new \moodle_exception('httperror', 'aiprovider_datacurso', '', 503)));
        $this->assertFalse(limit_refusal::is_in_progress(new \moodle_exception('request_limit_unavailable', 'moodle')));
    }

    /**
     * Any other failure is not a limit refusal: it keeps its row and tells nobody.
     */
    public function test_another_failure_keeps_the_row_and_sends_no_notice(): void {
        global $DB;
        [$course, $student] = $this->create_scenario();
        testable_createaiactivity_action::$client = $this->client(function () {
            throw new \moodle_exception('error_unexpected_airesponse', 'local_coursedynamicrules');
        });
        $sink = $this->redirectMessages();

        $this->run_action($course, $student);

        $this->assertDebuggingCalled();
        $this->assertSame(1, $DB->count_records(remote_erasure::TABLE, ['userid' => $student->id]));
        $this->assertCount(0, $sink->get_messages());
    }

    /**
     * Teachers are skipped before anything is recorded or sent.
     */
    public function test_a_teacher_gets_no_ai_activity(): void {
        global $DB;
        [$course, , $teacher] = $this->create_scenario();
        $calls = 0;
        testable_createaiactivity_action::$client = $this->client(function () use (&$calls) {
            $calls++;
            return ['thread_id' => 'thread-1', 'status' => 'pending'];
        });

        $output = $this->run_action($course, $teacher);

        $this->assertSame(0, $calls);
        $this->assertStringContainsString('not a student', $output);
        $this->assertSame(0, $DB->count_records(remote_erasure::TABLE));
        $this->assertSame(0, $DB->count_records('page', ['course' => $course->id]));
    }

    /**
     * A user with a student role who also teaches is staff, and a user with no role is not a student.
     */
    public function test_only_users_with_a_student_role_and_no_teaching_role_count_as_students(): void {
        [$course, $student, $teacher] = $this->create_scenario();
        $both = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->getDataGenerator()->enrol_user($both->id, $course->id, 'teacher');
        $norole = $this->getDataGenerator()->create_user();

        $this->assertTrue(\local_coursedynamicrules\helper\course_students::is_student((int) $course->id, (int) $student->id));
        $this->assertFalse(\local_coursedynamicrules\helper\course_students::is_student((int) $course->id, (int) $teacher->id));
        $this->assertFalse(\local_coursedynamicrules\helper\course_students::is_student((int) $course->id, (int) $both->id));
        $this->assertFalse(\local_coursedynamicrules\helper\course_students::is_student((int) $course->id, (int) $norole->id));
    }

    /**
     * The call carries the student, in the payload and in the audit context, not the cron administrator.
     */
    public function test_the_call_is_made_for_the_student(): void {
        [$course, $student] = $this->create_scenario();
        $body = null;
        $audit = null;
        testable_createaiactivity_action::$client = $this->client(function ($method, $path, $payload = []) use (&$body) {
            $body = $payload;
            return ['thread_id' => 'thread-1', 'status' => 'pending'];
        }, $audit);
        testable_createaiactivity_action::$streamevent = ['type' => 'completed', 'result' => $this->page_result()];

        $this->run_action($course, $student);

        $this->assertSame(\aiprovider_datacurso\local\outbound_privacy::pseudonymise_userid((int) $student->id), $body['userid']);
        $this->assertSame('local_coursedynamicrules', $body['service_id']);
        $this->assertSame((int) \context_course::instance($course->id)->id, (int) $audit[0]->id);
        $this->assertSame((int) $student->id, $audit[1]);
    }

    /**
     * Only the provider's limit error counts as a limit refusal.
     */
    public function test_is_refusal_recognises_only_the_limit_error(): void {
        $this->assertTrue(limit_refusal::is_refusal($this->refusal()));
        $this->assertFalse(limit_refusal::is_refusal(new \moodle_exception('providerdisabled', 'aiprovider_datacurso')));
        $this->assertFalse(limit_refusal::is_refusal(new \RuntimeException('error_ratelimit_exceeded')));
    }
}
