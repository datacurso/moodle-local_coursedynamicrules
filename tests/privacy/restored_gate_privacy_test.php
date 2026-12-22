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

use core_availability\tree;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\writer;
use local_coursedynamicrules\action\enableactivity\enableactivity_action;
use local_coursedynamicrules\local\aiactivity_key;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

/**
 * A gate restored with its course stays this plugin's data, even when core stripped its marker.
 *
 * Core re-encodes a module's whole availability tree on restore whenever a sibling condition changed
 * (a completion restriction always does), and availability_user::save() writes only the type and the
 * user ids: the ownership marker is gone. The backup now records, for every gate the plugin wrote,
 * a fingerprint of its action and the ids it lists, and the restore gives the marker back to the one
 * node that matches it - as written, not deduced - so the privacy provider can export and erase it.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \restore_local_coursedynamicrules_plugin
 * @covers     \backup_local_coursedynamicrules_plugin
 * @covers     \local_coursedynamicrules\local\gate_fingerprint
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class restored_gate_privacy_test extends \core_privacy\tests\provider_testcase {
    protected function setUp(): void {
        parent::setUp();
        if (!\core_plugin_manager::instance()->get_plugin_info('availability_user')) {
            $this->markTestSkipped('availability_user is not installed; the gates live in its nodes.');
        }
        $this->resetAfterTest(true);
        $this->setAdminUser();
    }

    /**
     * A restored gate whose marker core stripped is exported and erased like any other gate.
     *
     * CDR-PRIV-002-R1.
     *
     * @return void
     */
    public function test_a_restored_gate_whose_marker_core_stripped_is_exported_and_erased(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $gate = enableactivity_action::mark_node((object) ['type' => 'user', 'userids' => [(int) $student->id]], $actionid);
        $this->set_tree($cmid, [$gate, $this->completion_on((int) $other->cmid)]);

        $newcourseid = $this->restore_course($this->backup_course($course));
        $newcmid = $this->restored_module_of_action($newcourseid);
        $context = \context_module::instance($newcmid);

        $contextids = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        $this->assertContains(
            (int) $context->id,
            $contextids,
            'The restored gate still lists the student, but the provider does not claim it.'
        );

        $approved = new approved_contextlist($student, 'local_coursedynamicrules', $contextids);
        provider::export_user_data($approved);
        $exported = writer::with_context($context)->get_data(
            [get_string('privacy:export:activityaccess', 'local_coursedynamicrules')]
        );
        $this->assertNotEmpty($exported, 'The restored module is missing from the export.');
        $this->assertSame(1, $exported->restrictions);

        provider::delete_data_for_user($approved);

        foreach ($DB->get_records('course_modules', ['course' => $newcourseid], '', 'id, availability') as $cm) {
            $this->assertNotContains(
                (int) $student->id,
                $this->ids_in((string) $cm->availability),
                'After the erasure a module of the restored course still lists the student.'
            );
        }
    }

    /**
     * Of two identical restrictions, the restore claims only the plugin's and leaves the teacher's alone.
     *
     * Both nodes list the same student, so the version 1 fingerprint (action and ids) matched both and
     * the restore claimed neither. The version 2 fingerprint also records where the node sits in the
     * tree and the conditions beside it, so it tells the plugin's gate from the teacher's copy.
     *
     * CDR-PRIV-002-R2.
     *
     * @return void
     */
    public function test_restore_does_not_claim_a_teachers_identical_restriction(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $gate = enableactivity_action::mark_node((object) ['type' => 'user', 'userids' => [(int) $student->id]], $actionid);
        $teachers = (object) ['type' => 'user', 'userids' => [(int) $student->id]];
        $this->set_tree($cmid, [$gate, $teachers, $this->completion_on((int) $other->cmid)]);

        $newcourseid = $this->restore_course($this->backup_course($course));
        $newcmid = $this->restored_module_of_action($newcourseid);
        $newactionid = $this->restored_action_id($newcourseid);
        $context = \context_module::instance($newcmid);

        $root = json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]));
        $owned = enableactivity_action::owned_user_nodes($root);
        $this->assertCount(1, $owned, 'Exactly the plugin\'s gate is attributed after the restore.');
        $this->assertSame($root->c[0], $owned[0], 'The node attributed is not the plugin\'s gate.');
        $this->assertSame($newactionid, enableactivity_action::action_id_of($owned[0]));
        $this->assertNull(enableactivity_action::action_id_of($root->c[1]), 'The teacher\'s restriction was marked.');

        $contextids = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        $this->assertContains((int) $context->id, $contextids);
        $approved = new approved_contextlist($student, 'local_coursedynamicrules', $contextids);
        provider::export_user_data($approved);
        $exported = writer::with_context($context)->get_data(
            [get_string('privacy:export:activityaccess', 'local_coursedynamicrules')]
        );
        $this->assertSame(1, $exported->restrictions ?? null, 'Only the plugin\'s gate may be exported.');

        provider::delete_data_for_user($approved);

        $root = json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]));
        $this->assertSame([], array_map('intval', (array) $root->c[0]->userids), 'The plugin\'s gate still lists the student.');
        $this->assertSame([], array_map('intval', (array) $root->c[1]->userids), 'The teacher\'s copy still names the student.');
        $this->assertSame('completion', $root->c[2]->type, 'The teacher\'s other condition changed.');
    }

    /**
     * A backup that carries only the version 1 fingerprint restores as 1.8.13 and 1.8.14 did.
     *
     * Two identical restrictions both match the version 1 fingerprint, so neither is attributed; the
     * restore now also leaves a durable note for the student that the restriction could not be
     * attributed.
     *
     * CDR-PRIV-002-R2.
     *
     * @return void
     */
    public function test_a_version_1_backup_leaves_identical_restrictions_unattributed(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $gate = enableactivity_action::mark_node((object) ['type' => 'user', 'userids' => [(int) $student->id]], $actionid);
        $teachers = (object) ['type' => 'user', 'userids' => [(int) $student->id]];
        $this->set_tree($cmid, [$gate, $teachers, $this->completion_on((int) $other->cmid)]);

        $backupid = $this->backup_course($course);
        $this->strip_from_course_xml($backupid, '#\s*<fingerprint2>[^<]*</fingerprint2>#');
        $newcourseid = $this->restore_course($backupid);
        $newcmid = $this->restored_module_of_action($newcourseid);
        $availability = (string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]);
        $this->assertSame(
            [],
            enableactivity_action::owned_user_nodes(json_decode($availability)),
            'A version 1 backup marked one of two identical nodes as written by the plugin.'
        );

        $this->assertTrue(
            $DB->record_exists('local_coursedynamicrules_restnote', [
                'cmid' => $newcmid,
                'userid' => (int) $student->id,
                'reason' => 'ambiguous',
            ]),
            'The ambiguous restriction left no durable note for the student.'
        );

        $contextids = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        provider::delete_data_for_user(new approved_contextlist($student, 'local_coursedynamicrules', $contextids));
        $availability = (string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]);
        $this->assertSame([], $this->ids_in($availability), 'The student\'s id stayed in a restriction after the erasure.');
    }

    /**
     * A fingerprint2 that is not a SHA-256 hex digest is ignored, and the gate is matched on version 1.
     *
     * Internal security review, 2026-11-20.
     *
     * @return void
     */
    public function test_a_malformed_version_2_fingerprint_falls_back_to_version_1(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $gate = enableactivity_action::mark_node((object) ['type' => 'user', 'userids' => [(int) $student->id]], $actionid);
        $this->set_tree($cmid, [$gate, $this->completion_on((int) $other->cmid)]);

        $backupid = $this->backup_course($course);
        $this->replace_in_course_xml(
            $backupid,
            '#<fingerprint2>[^<]*</fingerprint2>#',
            '<fingerprint2>not-a-digest</fingerprint2>'
        );
        $newcourseid = $this->restore_course($backupid);
        $newcmid = $this->restored_module_of_action($newcourseid);

        $root = json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]));
        $owned = enableactivity_action::owned_user_nodes($root);
        $this->assertCount(1, $owned, 'A malformed version 2 fingerprint must fall back to version 1.');
        $this->assertSame($this->restored_action_id($newcourseid), enableactivity_action::action_id_of($owned[0]));
    }

    /**
     * A restore without groups drops the group condition beside the gate, and then nothing is claimed.
     *
     * Core removes a group condition when groups are not restored (core_availability\tree::update_after_restore),
     * which moves the gate and changes its siblings: the version 2 fingerprint no longer matches, and the
     * gate is only deduced, never attributed.
     *
     * Internal security review, 2026-11-20.
     *
     * @return void
     */
    public function test_a_restore_without_groups_claims_nothing(): void {
        global $DB;

        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $group = $this->getDataGenerator()->create_group(['courseid' => $course->id]);
        $gate = enableactivity_action::mark_node((object) ['type' => 'user', 'userids' => [(int) $student->id]], $actionid);
        $this->set_tree($cmid, [(object) ['type' => 'group', 'id' => (int) $group->id], $gate]);

        $newcourseid = $this->restore_course($this->backup_course($course), ['groups' => false]);
        $newcmid = $this->restored_module_of_action($newcourseid);

        $root = json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]));
        $this->assertCount(1, $root->c, 'Sanity: core must have dropped the group condition.');
        $this->assertSame([], enableactivity_action::owned_user_nodes($root), 'A gate whose position changed was claimed.');
    }

    /**
     * An AI activity restored on this site is attributed again, through the backup's fingerprint.
     *
     * The key in the ID number is an HMAC keyed with the site identifier, so on this site it
     * verifies nothing. The fingerprint in the backup does not depend on the site: the restore marks
     * the node again and writes the key of the restored action on this site.
     *
     * CDR-PRIV-002-R1.
     *
     * @return void
     */
    public function test_ai_activity_restored_on_this_site_is_reattributed(): void {
        global $DB;

        [$course, , $actionid] = $this->course_with_rule('createaiactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $generated = $this->getDataGenerator()->create_module('page', [
            'course' => $course->id,
            'idnumber' => aiactivity_key::for_action_user($actionid, (int) $student->id),
        ]);
        $node = enableactivity_action::mark_node((object) ['type' => 'user', 'userids' => [(int) $student->id]], $actionid);
        $this->set_tree((int) $generated->cmid, [$node, $this->completion_on((int) $other->cmid)]);

        $backupid = $this->backup_course($course);
        $newcourseid = $this->restore_course($backupid);

        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $newaction = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);
        $restoredcm = $DB->get_record(
            'course_modules',
            ['course' => $newcourseid, 'idnumber' => aiactivity_key::for_action_user((int) $newaction->id, (int) $student->id)],
            '*',
            IGNORE_MISSING
        );
        $this->assertNotEmpty($restoredcm, 'The restored activity does not carry the key of the restored action on this site.');

        $usernodes = array_values(array_filter(
            json_decode((string) $restoredcm->availability)->c,
            static fn($child) => ($child->type ?? '') === 'user'
        ));
        $this->assertCount(1, $usernodes);
        $this->assertSame((int) $newaction->id, enableactivity_action::action_id_of($usernodes[0]));
        $this->assertObjectNotHasProperty('sourceadopted', $usernodes[0]);

        $context = \context_module::instance((int) $restoredcm->id);
        $contextids = array_map('intval', provider::get_contexts_for_userid((int) $student->id)->get_contextids());
        $this->assertContains((int) $context->id, $contextids);

        provider::export_user_data(new approved_contextlist($student, 'local_coursedynamicrules', $contextids));
        $exported = writer::with_context($context)->get_data(
            [get_string('privacy:export:activityaccess', 'local_coursedynamicrules')]
        );
        $this->assertSame($restoredcm->idnumber, $exported->activitykey ?? null);
    }

    /**
     * A restriction nobody can attribute still names the student, so an erasure removes their id (CDR-PRIV-002-R2).
     *
     * @return void
     */
    public function test_erasure_removes_the_student_node_from_an_unattributed_restriction(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->user_node([$student->id])]);

        $this->assertContains(
            (int) \context_module::instance($cmid)->id,
            $this->contexts_of($student),
            'A module naming the student is not in their contextlist.'
        );
        $this->erase($student);

        $root = $this->tree_of($cmid);
        $this->assertSame([], $this->ids_in(json_encode($root)), 'The restriction still names the erased student.');
        // The emptied condition stays: without it the activity would open to the whole course.
        $this->assertCount(1, $root->c);
        $this->assertSame([false], $root->showc);
        $this->assertNotContains((int) \context_module::instance($cmid)->id, $this->contexts_of($student));
    }

    /**
     * Every other condition of the activity is left as it was, and the tree stays valid.
     *
     * @return void
     */
    public function test_erasure_keeps_the_teachers_other_conditions(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $date = (object) ['type' => 'date', 'd' => '>=', 't' => 1893456000];
        $others = $this->user_node([999999]);
        $this->set_tree($cmid, [$this->user_node([$student->id]), $date, $others]);

        $this->erase($student);

        $root = $this->tree_of($cmid);
        $this->assertEquals($date, $root->c[1]);
        $this->assertEquals($others, $root->c[2]);
        $this->assertCount(count($root->c), $root->showc);
        new tree($root);
    }

    /**
     * A group left holding only the erased student's condition is removed when that changes nobody's access.
     *
     * @return void
     */
    public function test_erasure_collapses_an_empty_container(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $date = (object) ['type' => 'date', 'd' => '>=', 't' => 1893456000];

        // The condition reads "must not be this student": without them, the group excludes nobody.
        $negated = tree::get_nested_json([$this->user_node([$student->id])], tree::OP_NOT_OR);
        $this->set_tree($cmid, [$negated, $date]);
        $this->erase($student);

        $root = $this->tree_of($cmid);
        $this->assertEquals([$date], $root->c);
        $this->assertSame([false], $root->showc, 'The show flags are no longer aligned with the conditions.');
        new tree($root);

        // Under "any of", a group only the student could pass adds nothing once they are gone.
        $group = tree::get_nested_json([$this->user_node([$student->id])]);
        $this->set_availability($cmid, tree::get_root_json([$group, $date], tree::OP_OR, false));
        $this->erase($student);

        $root = $this->tree_of($cmid);
        $this->assertEquals([$date], $root->c);
        $this->assertFalse($root->show);
        new tree($root);
    }

    /**
     * A restriction naming several students loses only the erased one.
     *
     * @return void
     */
    public function test_erasure_of_one_student_leaves_the_other_students_nodes(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->user_node([$student->id, $other->id]), $this->user_node([$other->id])]);

        $this->erase($student);

        $this->assertSame([(int) $other->id, (int) $other->id], $this->ids_in(json_encode($this->tree_of($cmid))));
    }

    /**
     * A tree over the node cap is noted and left as it is, and the other modules are still erased.
     *
     * @return void
     */
    public function test_erasure_handles_a_tree_over_the_node_cap_without_throwing(): void {
        global $DB;

        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $nodes = array_fill(0, 2000, $this->user_node([999999]));
        $nodes[] = $this->user_node([$student->id]);
        $this->set_tree($cmid, $nodes);
        $this->set_tree((int) $page->cmid, [$this->user_node([$student->id])]);
        $before = $DB->get_field('course_modules', 'availability', ['id' => $cmid]);

        $this->expectOutputRegex('/course module ' . $cmid . ' .*not rewritten/');
        $this->erase($student);

        $this->assertSame($before, $DB->get_field('course_modules', 'availability', ['id' => $cmid]));
        $this->assertSame([], $this->ids_in(json_encode($this->tree_of((int) $page->cmid))));
        $this->assertTrue($DB->record_exists(
            'local_coursedynamicrules_restnote',
            ['cmid' => $cmid, 'userid' => $student->id, 'reason' => 'toolarge']
        ));
        $context = \context_module::instance($cmid);
        provider::export_user_data(new approved_contextlist($student, 'local_coursedynamicrules', [$context->id]));
        $exported = writer::with_context($context)->get_data(
            [get_string('privacy:export:restorenote', 'local_coursedynamicrules')]
        );
        $this->assertSame('toolarge', $exported->notes[0]->reason ?? null);
    }

    /**
     * The export names every activity of the plugin's courses whose restrictions list the student, and nobody else.
     *
     * @return void
     */
    public function test_export_lists_every_module_that_names_the_student(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $second = (int) $this->getDataGenerator()->create_module('page', ['course' => $course->id])->cmid;
        $third = (int) $this->getDataGenerator()->create_module('page', ['course' => $course->id])->cmid;
        $this->set_tree($cmid, [$this->user_node([$student->id, $other->id])]);
        $this->set_tree($second, [$this->user_node([$student->id]), $this->user_node([$student->id])]);
        $this->set_tree($third, [$this->user_node([$other->id])]);

        $contextids = $this->contexts_of($student);
        provider::export_user_data(new approved_contextlist($student, 'local_coursedynamicrules', $contextids));

        foreach ([$cmid => 1, $second => 2] as $moduleid => $count) {
            $context = \context_module::instance($moduleid);
            $this->assertContains((int) $context->id, $contextids);
            $exported = writer::with_context($context)->get_data(
                [get_string('privacy:export:namedrestriction', 'local_coursedynamicrules')]
            );
            $this->assertSame(['restrictions', 'whatthismeans'], array_keys((array) $exported));
            $this->assertSame($count, $exported->restrictions);
        }
        $this->assertNotContains((int) \context_module::instance($third)->id, $contextids);

        $userlist = new \core_privacy\local\request\userlist(\context_module::instance($cmid), 'local_coursedynamicrules');
        provider::get_users_in_context($userlist);
        $this->assertEqualsCanonicalizing([(int) $student->id, (int) $other->id], $userlist->get_userids());

        provider::delete_data_for_users(new \core_privacy\local\request\approved_userlist(
            \context_module::instance($cmid),
            'local_coursedynamicrules',
            [(int) $student->id]
        ));
        $this->assertSame([(int) $other->id], $this->ids_in(json_encode($this->tree_of($cmid))));

        provider::delete_data_for_all_users_in_context(\context_module::instance($third));
        $this->assertSame([], $this->ids_in(json_encode($this->tree_of($third))));
    }

    /**
     * On another site the ids mean nothing, or somebody else: the plugin's restored restrictions lose them.
     *
     * @return void
     */
    public function test_restore_into_another_site_drops_attributable_gate_nodes(): void {
        [$newcourseid, $newcmid] = $this->restored_from_another_site();

        $root = $this->tree_of($newcmid);
        $this->assertSame([], $this->ids_in(json_encode($root)), 'Ids of the source site survived the restore.');
        $owned = enableactivity_action::owned_user_nodes($root);
        $this->assertCount(1, $owned, 'The restored restriction was not kept for the rule to write again.');
        $this->assertSame($this->restored_action_id($newcourseid), enableactivity_action::action_id_of($owned[0]));
    }

    /**
     * A copy without user data does not carry the students of the plugin's restrictions, nor the AI key.
     *
     * @return void
     */
    public function test_restore_without_user_data_drops_attributable_gate_nodes(): void {
        global $DB;

        [$course, , $actionid] = $this->course_with_rule('createaiactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $generated = $this->getDataGenerator()->create_module('page', [
            'course' => $course->id,
            'idnumber' => aiactivity_key::for_action_user($actionid, (int) $student->id),
        ]);
        $node = enableactivity_action::mark_node($this->user_node([$student->id]), $actionid);
        $this->set_tree((int) $generated->cmid, [$node]);

        $newcourseid = $this->restore_course($this->backup_course($course), ['users' => false]);

        $restored = $DB->get_records_select(
            'course_modules',
            'course = ? AND availability IS NOT NULL',
            [$newcourseid]
        );
        $this->assertCount(1, $restored);
        $cm = reset($restored);
        $this->assertSame([], $this->ids_in((string) $cm->availability));
        $this->assertSame('', (string) $cm->idnumber);
    }

    /**
     * The restored rule writes its restriction again, for this site's students only.
     *
     * @return void
     */
    public function test_rule_rewrites_its_gate_after_such_a_restore(): void {
        global $DB;

        [$newcourseid, $newcmid] = $this->restored_from_another_site();
        $newstudent = $this->getDataGenerator()->create_and_enrol(get_course($newcourseid), 'student');
        $record = $DB->get_record('local_coursedynamicrules_action', ['id' => $this->restored_action_id($newcourseid)]);

        $action = new enableactivity_action($record, $newcourseid);
        $action->execute((object) ['courseid' => $newcourseid, 'userid' => (int) $newstudent->id]);

        $root = $this->tree_of($newcmid);
        $this->assertSame([(int) $newstudent->id], $this->ids_in(json_encode($root)));
        $this->assertCount(1, enableactivity_action::owned_user_nodes($root));
    }

    /**
     * A backup that recorded no gate leaves nothing to attribute, and the erasure by id still covers it.
     *
     * @return void
     */
    public function test_backup_before_1_8_13_is_covered_by_the_erasure_by_id(): void {
        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $gate = enableactivity_action::mark_node($this->user_node([$student->id]), $actionid);
        $this->set_tree($cmid, [$gate, $this->user_node([$student->id]), $this->completion_on((int) $other->cmid)]);

        $backupid = $this->backup_course($course);
        $this->strip_from_course_xml($backupid, '#<coursedynamicrules_gates>.*?</coursedynamicrules_gates>#s');
        $newcourseid = $this->restore_course($backupid);
        $newcmid = $this->restored_module_of_action($newcourseid);
        $this->assertNotSame([], $this->ids_in(json_encode($this->tree_of($newcmid))), 'Sanity: the ids were restored.');

        $this->erase($student);

        $this->assertSame([], $this->ids_in(json_encode($this->tree_of($newcmid))));
    }

    /**
     * Students are evaluated against the course cache, which an erasure must rebuild.
     *
     * @return void
     */
    public function test_course_cache_is_rebuilt_after_erasure(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_tree($cmid, [$this->user_node([$student->id])]);
        $this->assertSame(
            [(int) $student->id],
            $this->ids_in((string) get_fast_modinfo($course->id)->get_cm($cmid)->availability)
        );

        $this->erase($student);

        $this->assertSame([], $this->ids_in((string) get_fast_modinfo($course->id)->get_cm($cmid)->availability));
    }

    /**
     * A course whose gate was backed up and restored as if it came from another site.
     *
     * @return array [restored course id, restored gated cmid]
     */
    private function restored_from_another_site(): array {
        [$course, $cmid, $actionid] = $this->course_with_rule('enableactivity', true);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $gate = enableactivity_action::mark_node($this->user_node([$student->id]), $actionid);
        $this->set_tree($cmid, [$gate, $this->completion_on((int) $other->cmid)]);

        $backupid = $this->backup_course($course);
        set_config('siteidentifier', 'anothersite' . random_string(24));
        $newcourseid = $this->restore_course($backupid);

        return [$newcourseid, $this->restored_module_of_action($newcourseid)];
    }

    /**
     * A site with the same address but another identity is another site, as core decides it.
     *
     * @return void
     */
    public function test_restore_with_the_same_address_but_another_site_identifier_drops_the_ids(): void {
        global $CFG;
        $wwwroot = $CFG->wwwroot;

        [, $newcmid] = $this->restored_from_another_site();

        $this->assertSame($wwwroot, $CFG->wwwroot);
        $this->assertSame([], $this->ids_in(json_encode($this->tree_of($newcmid))));
    }

    /**
     * Deleting everybody's data of a generated activity also clears the key derived from the student's id.
     *
     * @return void
     */
    public function test_erasing_a_whole_context_clears_the_ai_activity_key(): void {
        global $DB;

        [$course, , $actionid] = $this->course_with_rule('createaiactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $generated = $this->getDataGenerator()->create_module('page', [
            'course' => $course->id,
            'idnumber' => aiactivity_key::for_action_user($actionid, (int) $student->id),
        ]);
        $this->set_tree((int) $generated->cmid, [$this->user_node([$student->id])]);

        provider::delete_data_for_all_users_in_context(\context_module::instance($generated->cmid));

        $this->assertSame('', (string) $DB->get_field('course_modules', 'idnumber', ['id' => $generated->cmid]));
        $this->assertSame([], $this->ids_in(json_encode($this->tree_of((int) $generated->cmid))));
    }

    /**
     * A condition core cannot load is discarded by it, so the emptied restriction beside it must stay.
     *
     * Removing it from an OR group would leave a group with nothing to evaluate, which lets everybody in.
     *
     * @return void
     */
    public function test_erasure_keeps_the_empty_node_beside_an_unavailable_condition(): void {
        [$course, $cmid] = $this->course_with_rule('enableactivity', false);
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->set_availability($cmid, (object) [
            'op' => '|',
            'show' => true,
            'c' => [$this->user_node([$student->id]), (object) ['type' => 'nosuchplugin']],
        ]);
        $this->assertFalse($this->is_open($course, $cmid, (int) $other->id));

        $this->erase($student);

        $this->assertSame([], $this->ids_in(json_encode($this->tree_of($cmid))));
        $this->assertCount(2, $this->tree_of($cmid)->c);
        $this->assertFalse($this->is_open($course, $cmid, (int) $other->id));
    }

    /**
     * Whether core lets a user into a module.
     *
     * @param \stdClass $course The course.
     * @param int $cmid The module.
     * @param int $userid The user.
     * @return bool
     */
    private function is_open(\stdClass $course, int $cmid, int $userid): bool {
        get_fast_modinfo(0, 0, true);
        $cm = get_fast_modinfo($course->id, $userid)->get_cm($cmid);
        $info = '';

        return (new \core_availability\info_module($cm))->is_available($info, false, $userid);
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
     * The contexts the provider reports for a user.
     *
     * @param \stdClass $user The user.
     * @return int[]
     */
    private function contexts_of(\stdClass $user): array {
        return array_map('intval', provider::get_contexts_for_userid((int) $user->id)->get_contextids());
    }

    /**
     * Run an approved erasure of everything the provider reports for a user.
     *
     * @param \stdClass $user The user.
     * @return void
     */
    private function erase(\stdClass $user): void {
        provider::delete_data_for_user(
            new approved_contextlist($user, 'local_coursedynamicrules', $this->contexts_of($user))
        );
    }

    /**
     * The decoded availability tree of a module.
     *
     * @param int $cmid The module.
     * @return \stdClass
     */
    private function tree_of(int $cmid): \stdClass {
        global $DB;

        return json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $cmid]));
    }

    /**
     * Store a whole availability tree on a module.
     *
     * @param int $cmid The module.
     * @param \stdClass $tree The root.
     * @return void
     */
    private function set_availability(int $cmid, \stdClass $tree): void {
        global $DB;
        $DB->set_field('course_modules', 'availability', json_encode($tree), ['id' => $cmid]);
        rebuild_course_cache((int) $DB->get_field('course_modules', 'course', ['id' => $cmid]), true);
    }

    /**
     * A source course holding one rule with one action, and a page the action may gate.
     *
     * @param string $actiontype The action type.
     * @param bool $listpage Whether the action's params list the page (enable activity).
     * @return array [course, page cmid, action id]
     */
    private function course_with_rule(string $actiontype, bool $listpage): array {
        global $DB;

        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $ruleid = (int) $DB->insert_record('local_coursedynamicrules_rule', (object) [
            'courseid' => $course->id,
            'name' => 'Restored gate rule',
            'active' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $params = $listpage
            ? ['coursemodules' => [['id' => (int) $page->cmid, 'visible' => 1, 'visibleoncoursepage' => 1]]]
            : ['message' => 'Create a page', 'generateimages' => false, 'sectionnum' => 0, 'beforemod' => null];
        $actionid = (int) $DB->insert_record('local_coursedynamicrules_action', (object) [
            'ruleid' => $ruleid,
            'name' => $actiontype,
            'actiontype' => $actiontype,
            'params' => json_encode($params),
        ]);

        return [$course, (int) $page->cmid, $actionid];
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
        $tree = tree::get_root_json($nodes, tree::OP_AND, false);
        $DB->set_field('course_modules', 'availability', json_encode($tree), ['id' => $cmid]);
        rebuild_course_cache((int) $DB->get_field('course_modules', 'course', ['id' => $cmid]), true);
    }

    /**
     * The module the restored enable-activity action lists.
     *
     * @param int $courseid The restored course.
     * @return int The course module id.
     */
    private function restored_module_of_action(int $courseid): int {
        global $DB;
        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $courseid], '*', MUST_EXIST);
        $action = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);

        return (int) json_decode($action->params)->coursemodules[0]->id;
    }

    /**
     * The restored enable-activity action.
     *
     * @param int $courseid The restored course.
     * @return int The action id.
     */
    private function restored_action_id(int $courseid): int {
        global $DB;
        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $courseid], '*', MUST_EXIST);

        return (int) $DB->get_field('local_coursedynamicrules_action', 'id', ['ruleid' => $rule->id], MUST_EXIST);
    }

    /**
     * Replace what a pattern matches in the backup's course.xml.
     *
     * @param string $backupid The backup id.
     * @param string $pattern The regular expression.
     * @param string $replacement The replacement.
     * @return void
     */
    private function replace_in_course_xml(string $backupid, string $pattern, string $replacement): void {
        global $CFG;
        $path = $CFG->tempdir . '/backup/' . $backupid . '/course/course.xml';
        $xml = (string) file_get_contents($path);
        $replaced = preg_replace($pattern, $replacement, $xml, -1, $count);
        $this->assertGreaterThan(0, $count, 'The backup carried nothing to replace: the fixture means nothing.');
        file_put_contents($path, $replaced);
    }

    /**
     * Remove what a pattern matches from the backup's course.xml, to rebuild an older backup's shape.
     *
     * @param string $backupid The backup id.
     * @param string $pattern The regular expression to remove.
     * @return void
     */
    private function strip_from_course_xml(string $backupid, string $pattern): void {
        global $CFG;
        $path = $CFG->tempdir . '/backup/' . $backupid . '/course/course.xml';
        $xml = (string) file_get_contents($path);
        $stripped = preg_replace($pattern, '', $xml, -1, $count);
        $this->assertGreaterThan(0, $count, 'The backup carried nothing to strip: the fixture means nothing.');
        file_put_contents($path, $stripped);
    }

    /**
     * Every user id an availability tree lists, in tree order.
     *
     * @param string $availability The stored JSON.
     * @return int[]
     */
    private function ids_in(string $availability): array {
        $found = [];
        $walk = function ($node) use (&$walk, &$found) {
            foreach ((array) ($node->c ?? []) as $child) {
                $walk($child);
            }
            if (($node->type ?? null) === 'user') {
                foreach ((array) ($node->userids ?? []) as $id) {
                    $found[] = (int) $id;
                }
            }
        };
        $root = json_decode($availability);
        if (is_object($root)) {
            $walk($root);
        }

        return $found;
    }

    /**
     * Back a course up the way core does in its own tests.
     *
     * @param \stdClass $course The course.
     * @return string The backup id.
     */
    private function backup_course(\stdClass $course): string {
        global $CFG, $USER;

        $CFG->backup_file_logger_level = \backup::LOG_NONE;
        // Keep the extracted folder: the tests edit it before restoring.
        $CFG->keeptempdirectoriesonbackup = true;
        $bc = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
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
     * Restore a backup into a brand-new course.
     *
     * @param string $backupid The backup id.
     * @param array $settings Restore plan settings to set, name => value.
     * @return int The new course id.
     */
    private function restore_course(string $backupid, array $settings = []): int {
        global $CFG, $DB, $USER;

        $CFG->backup_file_logger_level = \backup::LOG_NONE;
        $categoryid = $DB->get_field('course_categories', 'id', ['parent' => 0], IGNORE_MULTIPLE);
        $newcourseid = \restore_dbops::create_new_course('Restored', 'RG' . random_string(4), $categoryid);
        $rc = new \restore_controller(
            $backupid,
            $newcourseid,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id,
            \backup::TARGET_NEW_COURSE
        );
        foreach ($settings as $name => $value) {
            $rc->get_plan()->get_setting($name)->set_value($value);
        }
        if (!$rc->execute_precheck()) {
            $results = $rc->get_precheck_results();
            if (!empty($results['errors'])) {
                $this->fail('Restore precheck errors: ' . json_encode($results['errors']));
            }
        }
        $rc->execute_plan();
        $rc->destroy();

        return $newcourseid;
    }
}
