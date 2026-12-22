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
}
