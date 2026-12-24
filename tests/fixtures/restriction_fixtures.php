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

namespace local_coursedynamicrules;

use core_availability\tree;
use local_coursedynamicrules\action\enableactivity\enableactivity_action;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

/**
 * Courses, rules, availability trees and backups for the tests of the restrictions the rules write.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait restriction_fixtures {
    /**
     * A course holding one active enable-activity rule that lists a page.
     *
     * @return array [course, page cmid, action id]
     */
    private function course_with_gate_rule(): array {
        global $DB;

        $course = $this->getDataGenerator()->create_course(['enablecompletion' => 1]);
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $ruleid = (int) $DB->insert_record('local_coursedynamicrules_rule', (object) [
            'courseid' => $course->id,
            'name' => 'Gate rule',
            'active' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $params = ['coursemodules' => [['id' => (int) $page->cmid, 'visible' => 1, 'visibleoncoursepage' => 1]]];
        $actionid = (int) $DB->insert_record('local_coursedynamicrules_action', (object) [
            'ruleid' => $ruleid,
            'name' => 'enableactivity',
            'actiontype' => 'enableactivity',
            'params' => json_encode($params),
        ]);

        return [$course, (int) $page->cmid, $actionid];
    }

    /**
     * A user restriction as a teacher writes it.
     *
     * @param array $userids The users it names.
     * @return \stdClass
     */
    private function user_node(array $userids): \stdClass {
        return (object) ['type' => 'user', 'userids' => array_map('intval', $userids)];
    }

    /**
     * A user restriction carrying the marker of an action.
     *
     * @param array $userids The users it names.
     * @param int $actionid The action.
     * @return \stdClass
     */
    private function gate_node(array $userids, int $actionid): \stdClass {
        return enableactivity_action::mark_node($this->user_node($userids), $actionid);
    }

    /**
     * A completion condition on another module: the sibling that makes core re-encode the tree.
     *
     * @param int $cmid The module the completion refers to.
     * @return \stdClass
     */
    private function completion_on(int $cmid): \stdClass {
        return (object) ['type' => 'completion', 'cm' => $cmid, 'e' => 1];
    }

    /**
     * Store an AND tree of the given nodes on a module.
     *
     * @param int $cmid The module.
     * @param \stdClass[] $nodes The conditions.
     * @return void
     */
    private function set_tree(int $cmid, array $nodes): void {
        global $DB;
        $root = tree::get_root_json($nodes, tree::OP_AND, false);
        $DB->set_field('course_modules', 'availability', json_encode($root), ['id' => $cmid]);
        rebuild_course_cache((int) $DB->get_field('course_modules', 'course', ['id' => $cmid]), true);
    }

    /**
     * The stored availability of a module.
     *
     * @param int $cmid The module.
     * @return string
     */
    private function stored(int $cmid): string {
        global $DB;
        return (string) $DB->get_field('course_modules', 'availability', ['id' => $cmid]);
    }

    /**
     * Every user id an availability tree lists.
     *
     * @param int $cmid The module.
     * @return int[]
     */
    private function ids_of(int $cmid): array {
        $found = [];
        $pending = [json_decode($this->stored($cmid))];
        while ($pending !== []) {
            $node = array_pop($pending);
            foreach ((array) ($node->c ?? []) as $child) {
                $pending[] = $child;
            }
            foreach ((array) ($node->userids ?? []) as $id) {
                $found[] = (int) $id;
            }
        }
        sort($found);

        return $found;
    }

    /**
     * Back a course or an activity up, keeping the extracted folder so a test can edit it.
     *
     * @param string $type One of the backup::TYPE_ constants.
     * @param int $id The course or course module id.
     * @return string The backup id.
     */
    private function take_backup(string $type, int $id): string {
        global $CFG, $USER;

        $CFG->backup_file_logger_level = \backup::LOG_NONE;
        $CFG->keeptempdirectoriesonbackup = true;
        $bc = new \backup_controller(
            $type,
            $id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id
        );
        $backupid = $bc->get_backupid();
        $bc->execute_plan();
        $bc->destroy();

        return $backupid;
    }

    /**
     * Restore a backup into a course.
     *
     * @param string $backupid The backup id.
     * @param int $courseid The destination course.
     * @param int $target One of the backup::TARGET_ constants.
     * @return void
     */
    private function run_restore(string $backupid, int $courseid, int $target): void {
        global $CFG, $USER;

        $CFG->backup_file_logger_level = \backup::LOG_NONE;
        $rc = new \restore_controller(
            $backupid,
            $courseid,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id,
            $target
        );
        $this->assertTrue($rc->execute_precheck(), json_encode($rc->get_precheck_results()));
        $rc->execute_plan();
        $rc->destroy();
    }

    /**
     * Restore a course backup into a brand-new course.
     *
     * @param string $backupid The backup id.
     * @return int The new course id.
     */
    private function restore_as_new_course(string $backupid): int {
        global $DB;

        $categoryid = $DB->get_field('course_categories', 'id', ['parent' => 0], IGNORE_MULTIPLE);
        $courseid = \restore_dbops::create_new_course('Restored', 'RF' . random_string(4), $categoryid);
        $this->run_restore($backupid, $courseid, \backup::TARGET_NEW_COURSE);

        return $courseid;
    }

    /**
     * Make this site a different site from the one the backups were taken on.
     *
     * @return void
     */
    private function become_another_site(): void {
        set_config('siteidentifier', 'anothersite' . random_string(24));
    }
}
