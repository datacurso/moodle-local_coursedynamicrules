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

namespace local_coursedynamicrules\privacy;

use local_coursedynamicrules\action\enableactivity\enableactivity_action;
use local_coursedynamicrules\restriction_fixtures;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/restriction_fixtures.php');

/**
 * The user ids of another site do not survive a restore in the restrictions the rules answer for.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \restore_local_coursedynamicrules_plugin
 * @covers     \local_coursedynamicrules\local\restored_id_cleaner
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class foreign_restore_ids_test extends \advanced_testcase {
    use restriction_fixtures;

    protected function setUp(): void {
        parent::setUp();
        if (!\core_plugin_manager::instance()->get_plugin_info('availability_user')) {
            $this->markTestSkipped('availability_user is not installed; the gates live in its nodes.');
        }
        $this->resetAfterTest(true);
        $this->setAdminUser();
    }

    /**
     * A marker the restore only deduced (adopted) does not keep another site's ids.
     *
     * @return void
     */
    public function test_an_adopted_gate_loses_the_ids_of_another_site(): void {
        global $CFG, $DB;

        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'completion' => 1]);
        $this->set_tree($cmid, [$this->gate_node([$student->id], $actionid), $this->completion_on((int) $other->cmid)]);
        $backupid = $this->take_backup(\backup::TYPE_1COURSE, (int) $course->id);
        // A backup made before 1.8.13 records no gate, so the restore can only adopt the stripped marker.
        $path = $CFG->tempdir . '/backup/' . $backupid . '/course/course.xml';
        $xml = preg_replace('#<coursedynamicrules_gates>.*?</coursedynamicrules_gates>#s', '', file_get_contents($path));
        file_put_contents($path, $xml);
        $this->become_another_site();

        $newcourseid = $this->restore_as_new_course($backupid);

        $newaction = $DB->get_record_sql(
            'SELECT a.* FROM {local_coursedynamicrules_action} a JOIN {local_coursedynamicrules_rule} r ON r.id = a.ruleid
              WHERE r.courseid = ?',
            [$newcourseid],
            MUST_EXIST
        );
        $newcmid = (int) json_decode($newaction->params)->coursemodules[0]->id;
        $root = json_decode($this->stored($newcmid));
        $this->assertTrue(enableactivity_action::is_adopted($root->c[0]), 'Sanity: the gate must be an adopted one.');
        $this->assertSame([], $this->ids_of($newcmid), 'Ids of the source site survived in an adopted gate.');
        $this->assertFalse(
            $DB->record_exists('local_coursedynamicrules_restnote', ['cmid' => $newcmid]),
            'A note still names a user of the source site.'
        );
    }

    /**
     * A single activity restored from another site loses the ids of the plugin's gate, setting or not.
     *
     * The completion condition makes core re-encode the tree and drop the marker after the restore.
     *
     * @return void
     */
    public function test_a_single_activity_from_another_site_loses_the_gate_ids(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'completion' => 1]);
        $this->set_tree($cmid, [$this->gate_node([$student->id], $actionid), $this->completion_on((int) $other->cmid)]);

        $restored = $this->restore_activity_elsewhere($cmid, true);

        $this->assertSame([], $this->ids_of($restored), 'Ids of the source site survived a single-activity restore.');
        $this->assertStringContainsString('"user"', $this->stored($restored), 'The closed restriction was removed.');
    }

    /**
     * On this site the ids stand for the same people, so a single-activity restore or duplicate keeps them.
     *
     * @return void
     */
    public function test_a_single_activity_of_this_site_keeps_the_gate_ids(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->gate_node([$student->id], $actionid)]);

        $restored = $this->restore_activity_elsewhere($cmid, false);

        $this->assertSame([(int) $student->id], $this->ids_of($restored));
    }

    /**
     * A course merged into another one restores no rules, and still loses the gate ids of another site.
     *
     * @return void
     */
    public function test_a_course_merged_from_another_site_loses_the_gate_ids(): void {
        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->gate_node([$student->id], $actionid)]);
        $destination = $this->getDataGenerator()->create_course();
        $backupid = $this->take_backup(\backup::TYPE_1COURSE, (int) $course->id);
        $this->become_another_site();

        $this->run_restore($backupid, (int) $destination->id, \backup::TARGET_EXISTING_ADDING);

        $restored = $this->only_restricted_module((int) $destination->id);
        $this->assertSame([], $this->ids_of($restored));
    }

    /**
     * With "all modules" off a teacher's restriction is left alone; with it on it is emptied too.
     *
     * @return void
     */
    public function test_all_modules_setting_extends_the_cleanup_to_restrictions_of_teachers(): void {
        [$course, $cmid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->user_node([$student->id])]);

        $off = $this->restore_activity_elsewhere($cmid, true);
        $this->assertSame([(int) $student->id], $this->ids_of($off), 'Off by default: nothing of a teacher changes.');

        set_config('cleanupallmodules', 1, 'local_coursedynamicrules');
        $on = $this->restore_activity_elsewhere($cmid, true);
        $this->assertSame([], $this->ids_of($on));
        $this->assertStringContainsString('"user"', $this->stored($on));
    }

    /**
     * The setting only reaches courses without rules: a course with rules keeps its teachers' restrictions.
     *
     * @return void
     */
    public function test_all_modules_setting_leaves_courses_with_rules_as_before(): void {
        [$course, $cmid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->user_node([$student->id])]);
        [$destination] = $this->course_with_gate_rule();
        set_config('cleanupallmodules', 1, 'local_coursedynamicrules');
        $backupid = $this->take_backup(\backup::TYPE_1ACTIVITY, $cmid);
        $this->become_another_site();

        $this->run_restore($backupid, (int) $destination->id, \backup::TARGET_EXISTING_ADDING);

        $this->assertSame([(int) $student->id], $this->ids_of($this->only_restricted_module((int) $destination->id)));
    }

    /**
     * An erasure reaches a course without rules only with the setting on.
     *
     * @return void
     */
    public function test_all_modules_setting_extends_the_erasure(): void {
        $course = $this->getDataGenerator()->create_course();
        $cmid = (int) $this->getDataGenerator()->create_module('page', ['course' => $course->id])->cmid;
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->user_node([$student->id])]);
        $contextid = (int) \context_module::instance($cmid)->id;

        $contexts = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        $this->assertNotContains($contextid, $contexts);

        set_config('cleanupallmodules', 1, 'local_coursedynamicrules');
        $contexts = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        $this->assertContains($contextid, $contexts);
        provider::delete_data_for_user(
            new \core_privacy\local\request\approved_contextlist($student, 'local_coursedynamicrules', $contexts)
        );

        $this->assertSame([], $this->ids_of($cmid));
    }

    /**
     * A tree of more than 500 conditions loses the gate ids of another site like any other.
     *
     * One gate shares its module with a teacher's restriction, so only the backup's fingerprint can tell
     * it apart once core has dropped the marker; the other was only adopted on the source site.
     *
     * @return void
     */
    public function test_large_trees_lose_the_gate_ids_of_another_site(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $listed = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'completion' => 1]);
        $second = (int) $this->getDataGenerator()->create_module('page', ['course' => $course->id])->cmid;
        $filler = array_fill(0, 600, (object) ['type' => 'date', 'd' => '>=', 't' => 1]);
        $completion = $this->completion_on((int) $other->cmid);
        $gate = $this->gate_node([$student->id], $actionid);
        $this->set_tree($cmid, array_merge([$gate, $this->user_node([$listed->id]), $completion], $filler));
        $adopted = $this->gate_node([$student->id], $actionid);
        $adopted->sourceadopted = true;
        $this->set_tree($second, array_merge([$adopted, $completion], $filler));
        $params = ['coursemodules' => [['id' => $cmid], ['id' => $second]]];
        $DB->set_field('local_coursedynamicrules_action', 'params', json_encode($params), ['id' => $actionid]);
        $backupid = $this->take_backup(\backup::TYPE_1COURSE, (int) $course->id);
        $this->become_another_site();

        $newcourseid = $this->restore_as_new_course($backupid);

        $restored = $DB->get_records_select(
            'course_modules',
            'course = ? AND availability IS NOT NULL',
            [$newcourseid],
            'id',
            'id'
        );
        $this->assertCount(2, $restored);
        [$first, $last] = array_keys($restored);
        $this->assertSame([(int) $listed->id], $this->ids_of($first), 'Only the teacher\'s restriction keeps its id.');
        $this->assertSame([], $this->ids_of($last), 'Ids of the source site survived in an adopted gate.');
    }

    /**
     * An erasure reaches a user restriction deep in a tree of more than 500 conditions.
     *
     * @return void
     */
    public function test_an_erasure_reaches_a_node_of_a_large_tree(): void {
        [$course, $cmid] = $this->course_with_gate_rule();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $filler = array_fill(0, 600, (object) ['type' => 'date', 'd' => '>=', 't' => 1]);
        $group = (object) ['op' => '&', 'c' => [$this->user_node([$student->id])]];
        $this->set_tree($cmid, array_merge($filler, [$group]));

        $contexts = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        $this->assertContains((int) \context_module::instance($cmid)->id, $contexts);
        $approved = new \core_privacy\local\request\approved_contextlist($student, 'local_coursedynamicrules', $contexts);
        provider::export_user_data($approved);
        $exported = \core_privacy\local\request\writer::with_context(\context_module::instance($cmid))->get_data(
            [get_string('privacy:export:namedrestriction', 'local_coursedynamicrules')]
        );
        $this->assertSame(1, $exported->restrictions ?? null);
        provider::delete_data_for_user($approved);

        $this->assertStringNotContainsString((string) $student->id, $this->stored($cmid));
    }

    /**
     * Back an activity up and restore it into an empty course.
     *
     * @param int $cmid The module.
     * @param bool $anothersite Whether the restore happens on another site.
     * @return int The restored module.
     */
    private function restore_activity_elsewhere(int $cmid, bool $anothersite): int {
        $destination = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $identifier = get_config('core', 'siteidentifier');
        $backupid = $this->take_backup(\backup::TYPE_1ACTIVITY, $cmid);
        if ($anothersite) {
            $this->become_another_site();
        }
        $this->run_restore($backupid, (int) $destination->id, \backup::TARGET_EXISTING_ADDING);
        set_config('siteidentifier', $identifier);

        return $this->only_restricted_module((int) $destination->id);
    }

    /**
     * The one module of a course that carries access restrictions.
     *
     * @param int $courseid The course.
     * @return int
     */
    private function only_restricted_module(int $courseid): int {
        global $DB;

        $rows = $DB->get_records_select('course_modules', 'course = ? AND availability IS NOT NULL', [$courseid], '', 'id');
        $this->assertCount(1, $rows);

        return (int) reset($rows)->id;
    }
}
