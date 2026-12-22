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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
require_once(__DIR__ . '/fixtures/testable_createaiactivity_action.php');

/**
 * The real backup/restore round trip, executed rather than described.
 *
 * The changelog claims two things about restoring a course with rules: role ids stored inside
 * notification actions are remapped to the restored course's roles, and the enable-activity
 * ownership markers survive the round trip. Around four hundred lines of backup and restore code
 * carry those claims - and until this file, not one of them ran under any test: a green suite
 * proved nothing about the single most failure-prone code in the release, which writes directly to
 * course_modules.availability and to action params during restore. Found by a blind judge.
 *
 * Every test here drives core's real backup_controller and restore_controller, the way
 * core/course/tests/backup_restore_activity_test.php does - no mocks, no shortcuts, the actual
 * plan execution the plugin hooks into.
 *
 * @package    local_coursedynamicrules
 * @category   test
 * @covers     \restore_local_coursedynamicrules_plugin
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class backup_restore_round_trip_test extends \advanced_testcase {
    /** @var string The ownership-marker prefix enableactivity writes into availability JSON. */
    private const MARKER_PREFIX = 'local_coursedynamicrules:';

    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
        $this->setAdminUser();
    }

    /**
     * Backup a course the way core does in its own tests.
     *
     * @param \stdClass $course
     * @param bool $users Whether the backup carries user data; without it the ids of the rules are not restored.
     * @return string Backup id.
     */
    private function backup_course(\stdClass $course, bool $users = false): string {
        global $CFG, $USER;

        $CFG->backup_file_logger_level = \backup::LOG_NONE;
        // MODE_GENERAL carries the users; keep its folder, the restore reads it.
        $CFG->keeptempdirectoriesonbackup = true;

        $bc = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            $users ? \backup::MODE_GENERAL : \backup::MODE_IMPORT,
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
     * @param string $backupid
     * @return int New course id.
     */
    private function restore_course(string $backupid): int {
        global $CFG, $DB, $USER;

        $CFG->backup_file_logger_level = \backup::LOG_NONE;

        $categoryid = $DB->get_field('course_categories', 'id', ['parent' => 0], IGNORE_MULTIPLE);
        $newcourseid = \restore_dbops::create_new_course('Restored', 'RT' . random_string(4), $categoryid);

        $rc = new \restore_controller(
            $backupid,
            $newcourseid,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id,
            \backup::TARGET_NEW_COURSE
        );
        // execute_precheck() returns true only with NO errors and NO warnings
        // (restore_controller:455-458); warnings alone still leave the restore in STATUS_AWAITING,
        // executable. Annotating a bare custom role produces exactly such a warning ("cannot be
        // mapped to any of the roles that you are allowed to assign"), and the human flow is to
        // read it and continue - which is the flow these tests exist to verify survives. So: fail
        // on errors, proceed over warnings, exactly like the admin clicking Continue.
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

    /**
     * A source course holding one page and one rule with the given action.
     *
     * @param string $actiontype
     * @param callable $paramsbuilder function(int $cmid): array - builds the action params.
     * @return array [course, cmid, ruleid, actionid]
     */
    private function course_with_rule(string $actiontype, callable $paramsbuilder): array {
        global $DB;

        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $page = $generator->create_module('page', ['course' => $course->id]);

        $ruleid = (int) $DB->insert_record('local_coursedynamicrules_rule', (object) [
            'courseid' => $course->id,
            'name' => 'Round trip rule',
            'description' => 'Travels whole',
            'active' => 1,
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        $DB->insert_record('local_coursedynamicrules_condition', (object) [
            'ruleid' => $ruleid,
            'name' => 'complete_activity',
            'conditiontype' => 'complete_activity',
            'params' => json_encode(['cmid' => (int) $page->cmid]),
        ]);
        $actionid = (int) $DB->insert_record('local_coursedynamicrules_action', (object) [
            'ruleid' => $ruleid,
            'name' => $actiontype,
            'actiontype' => $actiontype,
            'params' => json_encode($paramsbuilder((int) $page->cmid)),
        ]);

        return [$course, (int) $page->cmid, $ruleid, $actionid];
    }

    /**
     * MDL-INT-012: rule, condition and action arrive complete in the new course, and the condition remaps to the restored module.
     *
     * The rule, its condition and its action all exist in the restored course, and the
     * condition points at the RESTORED module, not the source one.
     */
    public function test_a_rule_travels_and_its_condition_points_at_the_restored_module(): void {
        global $DB;

        [$course, $sourcecmid] = $this->course_with_rule('sendnotification', static function (int $cmid): array {
            return ['subject' => 'S', 'body' => 'B', 'primaryroleids' => []];
        });

        $newcourseid = $this->restore_course($this->backup_course($course));

        $rules = $DB->get_records('local_coursedynamicrules_rule', ['courseid' => $newcourseid]);
        $this->assertCount(1, $rules, 'The rule travels.');
        $rule = reset($rules);

        $conditions = $DB->get_records('local_coursedynamicrules_condition', ['ruleid' => $rule->id]);
        $this->assertCount(1, $conditions, 'And its condition with it.');
        $condition = reset($conditions);

        $newcmid = (int) json_decode($condition->params)->cmid;
        $restoredcmids = array_keys(get_fast_modinfo($newcourseid)->cms);
        $this->assertContains($newcmid, $restoredcmids, 'The condition names a module of the NEW course.');
        $this->assertNotEquals(
            $sourcecmid,
            $newcmid,
            'Keeping the source cmid would watch completion in the wrong course - the silent variant '
            . 'of this failure is a rule that simply never fires.'
        );

        $this->assertCount(
            1,
            $DB->get_records('local_coursedynamicrules_action', ['ruleid' => $rule->id]),
            'And its action.'
        );
    }

    /**
     * MDL-INT-012, MDL-UNIT-018: on restore, notification role ids are resolved through the
     * three-level cascade (mapping, then the annotated shortname, not the raw number).
     *
     * Notification role ids follow the ROLE, not the number.
     *
     * The scenario the changelog promises to survive: the backup names a role by an id that means
     * something else - or nothing - on the target. Deleting the role after the backup and creating
     * a fresh one under the same shortname forces the resolver off the id and onto the shortname
     * the backup annotated. A restore that kept the number would notify whoever now owns it; a
     * restore that dropped it silently would notify nobody.
     */
    public function test_notification_roles_follow_the_role_not_the_number(): void {
        global $DB;

        $oldroleid = create_role('Round trip role', 'roundtrip', '');
        [$course] = $this->course_with_rule('sendnotification', static function (int $cmid) use ($oldroleid): array {
            return ['subject' => 'S', 'body' => 'B', 'primaryroleids' => [$oldroleid]];
        });

        $backupid = $this->backup_course($course);

        delete_role($oldroleid);
        $newroleid = create_role('Round trip role reborn', 'roundtrip', '');
        $this->assertNotEquals($oldroleid, $newroleid, 'Sanity: the reborn role must carry a different id.');

        $newcourseid = $this->restore_course($backupid);

        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $action = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);
        $roleids = json_decode($action->params)->primaryroleids;

        $this->assertCount(1, $roleids, 'The role reference survives.');
        $this->assertSame(
            'roundtrip',
            $DB->get_field('role', 'shortname', ['id' => (int) $roleids[0]], MUST_EXIST),
            'It resolves to the role with the annotated shortname - the people the author meant - '
            . 'not to the number the source site happened to use.'
        );
    }

    /**
     * MDL-INT-012: the enable-activity ownership marker survives restore even when core re-encodes a mixed availability tree.
     *
     * The ownership marker survives core RE-ENCODING the availability tree - the mixed-tree case.
     *
     * Final-review real finding: core's update_after_restore (availability/classes/info.php)
     * re-encodes the WHOLE tree via each condition's save() whenever ANY child changed - and a
     * completion/grade/date sibling always changes (id remap). availability_user::save() emits
     * only {type, userids}, so the plugin's custom marker property is stripped. A gated activity
     * with any teacher-added restriction beside ours - the normal case, since apply_availability
     * deliberately merges with existing restrictions - restored with an owner-less node: the
     * action could neither grant nor revoke, the activity stayed hidden forever. The user-only
     * tree of the sibling test is precisely the one shape core never re-encodes, which is why it
     * stayed green. This one carries a completion sibling so core's stripping ALWAYS runs.
     */
    public function test_the_marker_survives_core_re_encoding_of_mixed_trees(): void {
        if (!\core_plugin_manager::instance()->get_plugin_info('availability_user')) {
            $this->markTestSkipped('availability_user is not installed; the marker lives in one of its nodes.');
        }
        global $DB;

        [$course, $sourcecmid, $ruleid, $sourceactionid] = $this->course_with_rule(
            'enableactivity',
            static function (int $cmid): array {
                return ['coursemodules' => [['id' => $cmid, 'visible' => 1, 'visibleoncoursepage' => 1]]];
            }
        );

        // The tree a real course holds: OUR marked user node PLUS a teacher's completion
        // restriction on a second module - the sibling whose cm id remap forces the re-encode.
        // (Tracking itself is irrelevant here: availability_completion remaps its cm reference
        // on restore either way, and that remap is what triggers core's re-encode.)
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $marked = (object) ['type' => 'user', 'userids' => [], 'source' => self::MARKER_PREFIX . $sourceactionid];
        $completion = (object) ['type' => 'completion', 'cm' => (int) $other->cmid, 'e' => 1];
        $treejson = json_encode(tree::get_root_json([$marked, $completion], tree::OP_AND, false));
        $DB->set_field('course_modules', 'availability', $treejson, ['id' => $sourcecmid]);
        rebuild_course_cache($course->id, true);

        $newcourseid = $this->restore_course($this->backup_course($course));

        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $action = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);
        $newcmid = (int) json_decode($action->params)->coursemodules[0]->id;

        $availability = json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]));
        $this->assertNotNull($availability, 'The restored module keeps its availability tree.');

        $sources = [];
        foreach ($availability->c as $node) {
            if (($node->type ?? '') === 'user') {
                $sources[] = $node->source ?? '(stripped)';
            }
        }
        $this->assertContains(
            self::MARKER_PREFIX . $action->id,
            $sources,
            'Core re-encoded the mixed tree and the marker did not come back: the restored action '
            . 'owns nothing, and the activity stays hidden with no owner to ever grant access.'
        );
    }

    /**
     * MDL-INT-012: restored rules keep their activation state and stamp - sealed stay sealed, legacy-active gets stamped, inactive draft stays unlocked.
     *
     * The activation lock survives the round trip - restore cannot be the lock's back door.
     *
     * Found by both blind judges independently: without timeactivated in the backup structure,
     * duplicating or importing a course returns every sealed rule ACTIVE AND EDITABLE - "edit a
     * locked rule" becomes "import the course and edit the copy". Four states must land right:
     * a sealed rule keeps its stamp whether active or paused; a rule arriving active but unstamped
     * (an archive from before the lock existed) is stamped by the same axiom the 2026083002
     * upgrade applies to the installed base - active means it WAS activated; and an inactive
     * draft stays unlocked, because its activation history is unknowable.
     */
    public function test_the_activation_lock_survives_the_round_trip(): void {
        global $DB;

        $course = $this->getDataGenerator()->create_course();

        $make = function (string $name, int $active, ?int $timeactivated, int $times = 1) use ($DB, $course): void {
            $DB->insert_record('local_coursedynamicrules_rule', (object) [
                'courseid' => $course->id,
                'name' => $name,
                'description' => '',
                'active' => $active,
                'timeactivated' => $timeactivated,
                'timecreated' => 1000 * $times,
                'timemodified' => 2000 * $times,
            ]);
        };

        $make('Sealed active', 1, 7777);
        $make('Sealed paused', 0, 7777);
        $make('Legacy active', 1, null);
        $make('Inactive draft', 0, null);
        // Zeros in the time columns must be skipped by the restore stamp, never copied: a stamp
        // of literally 0 would fork the sealed predicate (round-2 judges).
        $make('Legacy zero times', 1, null, 0);

        $newcourseid = $this->restore_course($this->backup_course($course));

        $restored = [];
        foreach ($DB->get_records('local_coursedynamicrules_rule', ['courseid' => $newcourseid]) as $rule) {
            $restored[$rule->name] = $rule->timeactivated;
        }
        $this->assertCount(5, $restored, 'All five rules travel.');
        $this->assertGreaterThan(
            0,
            (int) $restored['Legacy zero times'],
            'An active rule whose archive offers only zero timestamps is stamped with now - never 0.'
        );

        $this->assertEquals(7777, $restored['Sealed active'], 'A sealed rule restores sealed, stamp intact.');
        $this->assertEquals(7777, $restored['Sealed paused'], 'Pausing never unseals - not even through a restore.');
        $this->assertNotNull(
            $restored['Legacy active'],
            'An old archive cannot say WHEN this rule was activated, but active says THAT it was: '
            . 'restoring it unlocked would reopen for every old backup the hole the upgrade closed.'
        );
        $this->assertNull(
            $restored['Inactive draft'],
            'An inactive rule is grandfathered unlocked, same as the upgrade decides.'
        );
    }

    /**
     * MDL-INT-012: the enable-activity ownership marker is rewritten onto the restored action's id (and its params point at the restored module).
     *
     * The enable-activity ownership marker is rewritten onto the restored action's id.
     *
     * Core restores course_modules.availability verbatim, so the restored restriction still names
     * the SOURCE action id. The restored action holds a new id and would recognise no node as its
     * own: it could neither grant nor revoke access, and the activity would stay hidden from every
     * student with no way back - the exact outcome the changelog claims this release prevents.
     */
    public function test_the_ownership_marker_names_the_restored_action(): void {
        global $DB;

        [$course, $sourcecmid, $ruleid, $sourceactionid] = $this->course_with_rule(
            'enableactivity',
            static function (int $cmid): array {
                // The PERSISTED shape, exactly as save_action() writes it: one snapshot object per
                // module, not a bare cmid - remap_coursemodules() reads ->id off each entry. The
                // first version of this fixture used plain ints and failed inside the remap, which
                // was the fixture violating the storage contract, not the restore misbehaving.
                return ['coursemodules' => [['id' => $cmid, 'visible' => 1, 'visibleoncoursepage' => 1]]];
            }
        );

        // The availability tree the action maintains in production: a user restriction whose node
        // carries the ownership marker naming the action.
        $node = (object) ['type' => 'user', 'userids' => [], 'source' => self::MARKER_PREFIX . $sourceactionid];
        $treejson = json_encode(tree::get_root_json([$node], tree::OP_AND, false));
        $DB->set_field('course_modules', 'availability', $treejson, ['id' => $sourcecmid]);
        rebuild_course_cache($course->id, true);

        $newcourseid = $this->restore_course($this->backup_course($course));

        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $action = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);

        // The action's own params point at the restored module.
        $newcmids = json_decode($action->params)->coursemodules;
        $this->assertCount(1, $newcmids);
        $newcmid = (int) $newcmids[0]->id;
        $this->assertNotEquals($sourcecmid, $newcmid, 'The action watches the restored module, not the source one.');

        // And that module's availability marker names the RESTORED action.
        $availability = json_decode((string) $DB->get_field('course_modules', 'availability', ['id' => $newcmid]));
        $this->assertNotNull($availability, 'The restored module keeps its availability tree.');
        $this->assertSame(
            self::MARKER_PREFIX . $action->id,
            $availability->c[0]->source,
            'A marker still naming the source action id belongs to nobody: the restored action could '
            . 'neither grant nor revoke, and the activity would stay hidden from every student.'
        );
    }

    /**
     * CDR-SEC-006: the AI activity's key is rewritten for the restored action, which then does not regenerate it.
     *
     * The key is derived from the action id, and the restored action holds a new one: left as it
     * was, the key would name the source action and the restored rule would generate the
     * student's activity a second time.
     */
    public function test_restore_rewrites_the_key_for_the_restored_action(): void {
        global $DB;
        foreach (['aiprovider_datacurso', 'local_coursegen'] as $component) {
            if (!\core_plugin_manager::instance()->get_plugin_info($component)) {
                $this->markTestSkipped($component . ' is not installed; the AI activity action requires it.');
            }
        }

        $actionparams = ['message' => 'Create a page', 'generateimages' => false, 'sectionnum' => 0, 'beforemod' => null];
        [$course, , , $sourceactionid] = $this->course_with_rule('createaiactivity', static function () use ($actionparams): array {
            return $actionparams;
        });
        $student = $this->getDataGenerator()->create_user();

        // The activity the source action generated for the student: keyed and marked.
        $sourcekey = local\aiactivity_key::for_action_user($sourceactionid, (int) $student->id);
        $generated = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'idnumber' => $sourcekey]);
        $node = (object) ['type' => 'user', 'userids' => [(int) $student->id], 'source' => self::MARKER_PREFIX . $sourceactionid];
        $DB->set_field(
            'course_modules',
            'availability',
            json_encode(tree::get_root_json([$node], tree::OP_AND, false)),
            ['id' => $generated->cmid]
        );
        rebuild_course_cache($course->id, true);

        $newcourseid = $this->restore_course($this->backup_course($course, true));

        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $action = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);
        $restoredcm = $DB->get_record_select(
            'course_modules',
            'course = :course AND ' . $DB->sql_like('idnumber', ':prefix'),
            ['course' => $newcourseid, 'prefix' => local\aiactivity_key::PREFIX . '%'],
            '*',
            MUST_EXIST
        );
        $this->assertSame(
            local\aiactivity_key::for_action_user((int) $action->id, (int) $student->id),
            $restoredcm->idnumber,
            'The restored activity must carry the key of the RESTORED action.'
        );

        // And the restored rule does not generate the student's activity again.
        $client = $this->getMockBuilder(\aiprovider_datacurso\httpclient\ai_course_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['request', 'get_base_url'])
            ->getMock();
        $client->expects($this->never())->method('request');
        action\createaiactivity\testable_createaiactivity_action::$client = $client;
        try {
            $restoredaction = new action\createaiactivity\testable_createaiactivity_action($action, $newcourseid);
            $restoredaction->execute((object) ['courseid' => $newcourseid, 'userid' => (int) $student->id]);
        } finally {
            action\createaiactivity\testable_createaiactivity_action::reset();
        }
    }

    /**
     * CDR-PRIV-002: a restore re-marks the AI activity's node from its key, so privacy reaches it.
     *
     * Sibling date and completion conditions make core re-encode the whole tree on restore, which
     * strips the marker from the AI node. The key in the ID number proves which restored action and
     * which student the module belongs to, so the node is marked again - as written, not adopted.
     */
    public function test_restore_reattributes_the_ai_activity_from_its_key(): void {
        if (!\core_plugin_manager::instance()->get_plugin_info('availability_user')) {
            $this->markTestSkipped('availability_user is not installed; the marker lives in one of its nodes.');
        }
        global $DB;

        [$course, , , $sourceactionid] = $this->course_with_rule('createaiactivity', static function (): array {
            return ['message' => 'Create a page', 'generateimages' => false, 'sectionnum' => 0, 'beforemod' => null];
        });
        $student = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);

        $sourcekey = local\aiactivity_key::for_action_user($sourceactionid, (int) $student->id);
        $generated = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'idnumber' => $sourcekey]);
        $nodes = [
            (object) ['type' => 'user', 'userids' => [(int) $student->id], 'source' => self::MARKER_PREFIX . $sourceactionid],
            (object) ['type' => 'date', 'd' => '>=', 't' => 1700000000],
            (object) ['type' => 'completion', 'cm' => (int) $other->cmid, 'e' => 1],
        ];
        $DB->set_field(
            'course_modules',
            'availability',
            json_encode(tree::get_root_json($nodes, tree::OP_AND, false)),
            ['id' => $generated->cmid]
        );
        rebuild_course_cache($course->id, true);

        $newcourseid = $this->restore_course($this->backup_course($course, true));

        $rule = $DB->get_record('local_coursedynamicrules_rule', ['courseid' => $newcourseid], '*', MUST_EXIST);
        $action = $DB->get_record('local_coursedynamicrules_action', ['ruleid' => $rule->id], '*', MUST_EXIST);
        $restoredcm = $DB->get_record(
            'course_modules',
            ['course' => $newcourseid, 'idnumber' => local\aiactivity_key::for_action_user((int) $action->id, (int) $student->id)],
            '*',
            MUST_EXIST
        );

        $usernodes = [];
        foreach (json_decode((string) $restoredcm->availability)->c as $node) {
            if (($node->type ?? '') === 'user') {
                $usernodes[] = $node;
            }
        }
        $this->assertCount(1, $usernodes);
        $this->assertSame(
            self::MARKER_PREFIX . $action->id,
            $usernodes[0]->source ?? '(stripped)',
            'The restored AI node carries no marker of the restored action: privacy can no longer prove it.'
        );
        $this->assertObjectNotHasProperty(
            'sourceadopted',
            $usernodes[0],
            'The key proves the attribution; the node must not be flagged as a deduction.'
        );
        $this->assertContains(
            (int) \context_module::instance($restoredcm->id)->id,
            array_map('intval', privacy\provider::get_contexts_for_userid((int) $student->id)->get_contextids())
        );
    }
}
