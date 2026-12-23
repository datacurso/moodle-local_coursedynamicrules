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

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;

/**
 * Tests for the privacy handling of the moment a student may try an AI action again after the request limit.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \local_coursedynamicrules\privacy\provider
 * @covers     \local_coursedynamicrules\local\limit_refusal
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class limit_retry_test extends \core_privacy\tests\provider_testcase {
    /**
     * Insert a rule for a course and return its id.
     *
     * @param int $courseid The course.
     * @return int The rule id.
     */
    private function create_rule(int $courseid): int {
        global $DB;
        return (int) $DB->insert_record('local_coursedynamicrules_rule', (object) [
            'courseid' => $courseid,
            'name' => 'AI rule',
            'active' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Store the wait of a student for a rule, as the limit refusal does.
     *
     * @param int $ruleid The rule.
     * @param int $userid The student.
     * @return void
     */
    private function wait(int $ruleid, int $userid): void {
        set_config('limitretry_' . $ruleid . '_' . $userid, time() + HOURSECS, 'local_coursedynamicrules');
    }

    /**
     * Whether the wait of a student for a rule is stored.
     *
     * @param int $ruleid The rule.
     * @param int $userid The student.
     * @return bool
     */
    private function waits(int $ruleid, int $userid): bool {
        global $DB;
        return $DB->record_exists('config_plugins', [
            'plugin' => 'local_coursedynamicrules',
            'name' => 'limitretry_' . $ruleid . '_' . $userid,
        ]);
    }

    /**
     * Ids of the contexts the provider lists for a user.
     *
     * @param int $userid The user.
     * @return int[]
     */
    private function context_ids(int $userid): array {
        return array_map('intval', provider::get_contexts_for_userid($userid)->get_contextids());
    }

    /**
     * The key is declared as a table of the site configuration with its two fields.
     */
    public function test_the_retry_key_is_declared(): void {
        $items = [];
        foreach (provider::get_metadata(new collection('local_coursedynamicrules'))->get_collection() as $item) {
            $items[$item->get_name()] = $item;
        }

        $this->assertArrayHasKey('config_plugins', $items);
        $fields = array_keys($items['config_plugins']->get_privacy_fields());
        sort($fields);
        $this->assertSame(['name', 'value'], $fields);
        foreach ([$items['config_plugins']->get_summary(), ...array_values($items['config_plugins']->get_privacy_fields())] as $id) {
            $this->assertNotSame('[[' . $id . ']]', get_string($id, 'local_coursedynamicrules'));
        }
    }

    /**
     * The user context lists the user only while a wait is stored for them.
     */
    public function test_the_user_context_is_listed_only_with_a_stored_wait(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $ruleid = $this->create_rule((int) $course->id);
        $usercontext = \context_user::instance($user->id);

        $this->assertNotContains((int) $usercontext->id, $this->context_ids((int) $user->id));

        $this->wait($ruleid, (int) $user->id);

        $this->assertContains((int) $usercontext->id, $this->context_ids((int) $user->id));

        $userlist = new userlist($usercontext, 'local_coursedynamicrules');
        provider::get_users_in_context($userlist);
        $this->assertSame([(int) $user->id], array_map('intval', $userlist->get_userids()));
    }

    /**
     * Erasing the user context removes every wait of that user and no other, even when an id ends like theirs.
     */
    public function test_user_erasure_removes_only_the_waits_of_that_user(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $user = $generator->create_user();
        $other = $generator->create_user();
        $course = $generator->create_course();
        $rule1 = $this->create_rule((int) $course->id);
        $rule2 = $this->create_rule((int) $generator->create_course()->id);
        $this->wait($rule1, (int) $user->id);
        $this->wait($rule2, (int) $user->id);
        $this->wait($rule1, (int) $other->id);
        $this->wait($rule1, 10 * (int) $user->id + 1);
        $this->wait($rule1, (int) ('1' . $user->id));

        provider::delete_data_for_user(new approved_contextlist(
            $user,
            'local_coursedynamicrules',
            [\context_user::instance($user->id)->id]
        ));

        $this->assertFalse($this->waits($rule1, (int) $user->id));
        $this->assertFalse($this->waits($rule2, (int) $user->id));
        $this->assertTrue($this->waits($rule1, (int) $other->id));
        $this->assertTrue($this->waits($rule1, 10 * (int) $user->id + 1));
        $this->assertTrue($this->waits($rule1, (int) ('1' . $user->id)));
    }

    /**
     * Erasing a course context removes the waits of that user for the rules of that course only.
     */
    public function test_course_erasure_of_a_user_keeps_the_waits_of_other_courses(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $user = $generator->create_user();
        $course = $generator->create_course();
        $rule1 = $this->create_rule((int) $course->id);
        $rule2 = $this->create_rule((int) $generator->create_course()->id);
        $this->wait($rule1, (int) $user->id);
        $this->wait($rule2, (int) $user->id);

        provider::delete_data_for_user(new approved_contextlist(
            $user,
            'local_coursedynamicrules',
            [\context_course::instance($course->id)->id]
        ));

        $this->assertFalse($this->waits($rule1, (int) $user->id));
        $this->assertTrue($this->waits($rule2, (int) $user->id));
    }

    /**
     * An approved user list erases the waits of its users in a course or in their own context.
     */
    public function test_user_list_erasure_removes_the_waits_of_the_listed_users(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $user = $generator->create_user();
        $other = $generator->create_user();
        $course = $generator->create_course();
        $ruleid = $this->create_rule((int) $course->id);
        $this->wait($ruleid, (int) $user->id);
        $this->wait($ruleid, (int) $other->id);

        $context = \context_course::instance($course->id);
        provider::delete_data_for_users(new approved_userlist($context, 'local_coursedynamicrules', [(int) $user->id]));
        $this->assertFalse($this->waits($ruleid, (int) $user->id));
        $this->assertTrue($this->waits($ruleid, (int) $other->id));

        $this->wait($ruleid, (int) $user->id);
        $usercontext = \context_user::instance($other->id);
        provider::delete_data_for_users(new approved_userlist($usercontext, 'local_coursedynamicrules', [(int) $other->id]));
        $this->assertFalse($this->waits($ruleid, (int) $other->id));
        $this->assertTrue($this->waits($ruleid, (int) $user->id));
    }

    /**
     * Erasing every user of a course removes the waits of its rules and keeps those of other courses.
     */
    public function test_erasing_a_course_context_removes_the_waits_of_its_rules(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $user = $generator->create_user();
        $other = $generator->create_user();
        $course = $generator->create_course();
        $ruleid = $this->create_rule((int) $course->id);
        $elsewhere = $this->create_rule((int) $generator->create_course()->id);
        $this->wait($ruleid, (int) $user->id);
        $this->wait($ruleid, (int) $other->id);
        $this->wait($elsewhere, (int) $user->id);

        provider::delete_data_for_all_users_in_context(\context_course::instance($course->id));

        $this->assertFalse($this->waits($ruleid, (int) $user->id));
        $this->assertFalse($this->waits($ruleid, (int) $other->id));
        $this->assertTrue($this->waits($elsewhere, (int) $user->id));

        provider::delete_data_for_all_users_in_context(\context_user::instance($user->id));
        $this->assertFalse($this->waits($elsewhere, (int) $user->id));
    }
}
