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

use core_privacy\local\request\approved_contextlist;
use local_coursedynamicrules\action\enableactivity\enableactivity_action;
use local_coursedynamicrules\privacy\provider;
use local_coursedynamicrules\restriction_fixtures;
use local_coursedynamicrules\task\pending_availability_task;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/restriction_fixtures.php');

/**
 * One writer at a time on the restrictions of a module, and no write lost when it is busy.
 *
 * Another process holding the lock of a module is simulated by taking it here with the file lock factory.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \local_coursedynamicrules\local\availability_lock
 * @covers     \local_coursedynamicrules\local\pending_writes
 * @covers     \local_coursedynamicrules\task\pending_availability_task
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class availability_lock_test extends \core_privacy\tests\provider_testcase {
    use restriction_fixtures;

    /** @var \core\lock\lock|null The lock another process holds. */
    private $held = null;

    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        if (!\core_plugin_manager::instance()->get_plugin_info('availability_user')) {
            $this->markTestSkipped('availability_user is not installed; the gates live in its nodes.');
        }
        $this->resetAfterTest(true);
        $this->setAdminUser();
        $CFG->lock_factory = '\core\lock\file_lock_factory';
        set_config('availabilitylocktimeout', 0, 'local_coursedynamicrules');
    }

    public function tearDown(): void {
        $this->release();
        parent::tearDown();
    }

    /**
     * Take the lock of a module, as another process writing it would.
     *
     * @param int $cmid The module.
     * @return void
     */
    private function hold(int $cmid): void {
        $factory = \core\lock\lock_config::get_lock_factory('local_coursedynamicrules');
        $this->held = $factory->get_lock('availability_' . $cmid, 0);
        $this->assertNotFalse($this->held);
    }

    /**
     * Release the lock taken by hold().
     *
     * @return void
     */
    private function release(): void {
        if ($this->held) {
            $this->held->release();
        }
        $this->held = null;
    }

    /**
     * The action of a record.
     *
     * @param int $actionid The action.
     * @param int $courseid The course.
     * @return enableactivity_action
     */
    private function action(int $actionid, int $courseid): enableactivity_action {
        global $DB;
        return new enableactivity_action($DB->get_record('local_coursedynamicrules_action', ['id' => $actionid]), $courseid);
    }

    /**
     * The rule an action belongs to.
     *
     * @param int $actionid The action.
     * @return \local_coursedynamicrules\core\rule
     */
    private function rule_of(int $actionid): \local_coursedynamicrules\core\rule {
        global $DB;

        $ruleid = $DB->get_field('local_coursedynamicrules_action', 'ruleid', ['id' => $actionid]);
        $record = $DB->get_record('local_coursedynamicrules_rule', ['id' => $ruleid]);

        return new \local_coursedynamicrules\core\rule($record, []);
    }

    /**
     * Run every queued pending-write task.
     *
     * @return void
     */
    private function run_pending(): void {
        ob_start();
        foreach (\core\task\manager::get_adhoc_tasks(pending_availability_task::class) as $task) {
            $task->execute();
        }
        ob_end_clean();
    }

    /**
     * An erasure that finds a module busy fails, stays recorded and is completed later.
     *
     * @return void
     */
    public function test_an_erasure_of_a_busy_module_is_not_reported_as_done(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->gate_node([$student->id], $actionid)]);
        $approved = new approved_contextlist($student, 'local_coursedynamicrules', [\context_module::instance($cmid)->id]);
        $this->hold($cmid);

        $thrown = null;
        ob_start();
        try {
            provider::delete_data_for_user($approved);
        } catch (\moodle_exception $e) {
            $thrown = $e;
        }
        ob_end_clean();

        $this->assertNotNull($thrown, 'The erasure of a busy module ended as if it had erased it.');
        $this->assertSame('erasurepending', $thrown->errorcode);
        $this->assertSame([(int) $student->id], $this->ids_of($cmid));
        $this->assertContains(
            (int) \context_module::instance($cmid)->id,
            array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids())
        );
        $this->assertTrue($DB->record_exists(
            'local_coursedynamicrules_restnote',
            ['cmid' => $cmid, 'userid' => $student->id, 'reason' => 'pendingerase']
        ));

        // The account is deleted by the data request right after: the pending erasure must survive it.
        delete_user($student);
        $this->release();
        $this->run_pending();

        $this->assertSame([], $this->ids_of($cmid));
        $this->assertFalse($DB->record_exists('local_coursedynamicrules_restnote', ['cmid' => $cmid]));
    }

    /**
     * A grant that finds the module busy is written later, not lost.
     *
     * @return void
     */
    public function test_a_grant_on_a_busy_module_is_written_later(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->gate_node([], $actionid)]);
        $this->hold($cmid);

        $this->action($actionid, (int) $course->id)->execute((object) ['userid' => (int) $student->id]);
        $this->assertSame([], $this->ids_of($cmid), 'The action wrote over a module another process holds.');

        $this->release();
        $this->run_pending();
        $this->assertSame([(int) $student->id], $this->ids_of($cmid));
    }

    /**
     * An erasure cancels a grant still waiting, so it cannot write the id back.
     *
     * @return void
     */
    public function test_an_erasure_cancels_a_waiting_grant(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->gate_node([], $actionid)]);
        $this->hold($cmid);
        $this->action($actionid, (int) $course->id)->execute((object) ['userid' => (int) $student->id]);
        $this->release();

        provider::delete_data_for_user(
            new approved_contextlist($student, 'local_coursedynamicrules', [\context_module::instance($cmid)->id])
        );
        $this->run_pending();

        $this->assertSame([], $this->ids_of($cmid));
    }

    /**
     * An account deletion that finds the module busy removes the id later.
     *
     * @return void
     */
    public function test_an_account_deletion_on_a_busy_module_is_completed_later(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->gate_node([$student->id], $actionid)]);
        $this->hold($cmid);

        delete_user($student);
        $this->assertSame([(int) $student->id], $this->ids_of($cmid));

        $this->release();
        $this->run_pending();
        $this->assertSame([], $this->ids_of($cmid));
    }

    /**
     * A gate that cannot be written on activation is written later, and grants wait for it.
     *
     * @return void
     */
    public function test_a_gate_on_a_busy_module_is_applied_later(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->hold($cmid);
        $this->action($actionid, (int) $course->id)->on_rule_activated();
        $this->assertSame('', $this->stored($cmid));
        $this->action($actionid, (int) $course->id)->execute((object) ['userid' => (int) $student->id]);

        $this->release();
        $this->run_pending();

        $this->assertSame([(int) $student->id], $this->ids_of($cmid));
    }

    /**
     * The engine switching a one-shot rule off does not cancel what that rule already owes.
     *
     * @return void
     */
    public function test_a_self_deactivated_rule_still_gets_its_grant_and_gate(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->hold($cmid);
        $this->action($actionid, (int) $course->id)->on_rule_activated();
        $this->action($actionid, (int) $course->id)->execute((object) ['userid' => (int) $student->id]);
        $this->rule_of($actionid)->set_active(false);

        $this->release();
        $this->run_pending();

        $this->assertSame([(int) $student->id], $this->ids_of($cmid));
    }

    /**
     * A rule a person paused cancels what it owes, and the task says so.
     *
     * @return void
     */
    public function test_a_paused_rule_cancels_its_pending_writes_and_says_so(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->hold($cmid);
        $this->action($actionid, (int) $course->id)->on_rule_activated();
        $this->action($actionid, (int) $course->id)->execute((object) ['userid' => (int) $student->id]);
        $rule = $this->rule_of($actionid);
        $DB->update_record('local_coursedynamicrules_rule', (object) [
            'id' => $rule->get_id(),
            'active' => 0,
            'timeautodeactivated' => null,
        ]);

        $this->release();
        ob_start();
        foreach (\core\task\manager::get_adhoc_tasks(pending_availability_task::class) as $task) {
            $task->execute();
        }
        $output = ob_get_clean();

        $this->assertSame('', $this->stored($cmid));
        $this->assertFalse($DB->record_exists('local_coursedynamicrules_restnote', ['cmid' => $cmid]));
        $this->assertStringContainsString('waiting grant dropped', $output);
        $this->assertStringContainsString('waiting restriction dropped', $output);
    }

    /**
     * Deleting an action whose module is busy changes nothing and says so.
     *
     * @return void
     */
    public function test_deleting_an_action_on_a_busy_module_changes_nothing(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $this->set_tree($cmid, [$this->gate_node([], $actionid)]);
        $before = $this->stored($cmid);
        $this->hold($cmid);

        try {
            $this->action($actionid, (int) $course->id)->delete();
            $this->fail('The action was deleted over a busy module.');
        } catch (\moodle_exception $e) {
            $this->assertSame('availabilitybusy', $e->errorcode);
        }

        $this->assertSame($before, $this->stored($cmid));
        $this->assertTrue($DB->record_exists('local_coursedynamicrules_action', ['id' => $actionid]));
    }
}
