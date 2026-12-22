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

use local_coursedynamicrules\action\enableactivity\enableactivity_action;
use local_coursedynamicrules\task\pending_availability_task;

/**
 * The writes on a module's restrictions that found it busy, kept until they are made.
 *
 * Each is a row of local_coursedynamicrules_restnote with one of the reasons below, so the existing
 * clean-ups apply to it: deleting the module or the course drops it, the privacy export lists it,
 * and an erasure of the person drops a grant still waiting. A pending erasure survives the deletion of
 * the account (restore_note::forget_user()).
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pending_writes {
    /** @var string A privacy erasure that has not been made yet. */
    public const ERASE = 'pendingerase';

    /** @var string The removal of a deleted account from the plugin's restrictions, not made yet. */
    public const REVOKE = 'pendingrevoke';

    /** @var string A grant of a rule that has not been written yet. */
    public const GRANT = 'pendinggrant';

    /**
     * SQL, on the rule aliased r, for a rule whose owed grants and gates are still to be written: in force,
     * or switched off by the engine after running (set_active() stamps timeautodeactivated, which any
     * change a person makes to the switch clears). A rule a person paused or deleted cancels them.
     */
    public const RULE_STILL_OWES = '(r.active = 1 OR r.timeautodeactivated IS NOT NULL)';

    /**
     * Record a write owed to a module and queue the task that makes it.
     *
     * @param int $cmid The course module.
     * @param int[] $userids The users it concerns.
     * @param string $reason ERASE, REVOKE or GRANT.
     * @param int|null $actionid The action owing a grant.
     * @return void
     */
    public static function record(int $cmid, array $userids, string $reason, ?int $actionid = null): void {
        global $DB;

        $courseid = (int) $DB->get_field('course_modules', 'course', ['id' => $cmid]);
        if ($courseid === 0) {
            return;
        }
        restore_note::record($courseid, $cmid, $actionid, $userids, $reason);
        pending_availability_task::queue();
    }

    /**
     * Whether any write is still owed.
     *
     * @return bool
     */
    public static function any(): bool {
        global $DB;

        [$insql, $params] = $DB->get_in_or_equal([self::ERASE, self::REVOKE, self::GRANT]);

        return $DB->record_exists_select(restore_note::TABLE, "reason $insql", $params);
    }

    /**
     * Make every write owed that can be made now, erasures first.
     *
     * @return bool True when nothing is left owed.
     */
    public static function run(): bool {
        global $DB;

        foreach ([self::ERASE, self::REVOKE, self::GRANT] as $reason) {
            $rows = $DB->get_records(restore_note::TABLE, ['reason' => $reason], 'cmid, id');
            foreach ($rows as $row) {
                self::make($row);
            }
        }

        return !self::any();
    }

    /**
     * Make one write, dropping its row only when it was made.
     *
     * @param \stdClass $row The restnote row.
     * @return void
     */
    private static function make(\stdClass $row): void {
        global $DB;

        // An earlier write of this run may have dropped it.
        if (!$DB->record_exists(restore_note::TABLE, ['id' => $row->id])) {
            return;
        }
        $cmid = (int) $row->cmid;
        $userid = (int) $row->userid;
        availability_lock::run($cmid, static function () use ($row, $cmid, $userid): void {
            global $DB;

            $done = true;
            if ($row->reason === self::GRANT) {
                $done = self::grant($row);
            } else if ($row->reason === self::ERASE) {
                self::erase($cmid, $userid);
            } else {
                self::revoke($cmid, $userid);
            }
            if ($done) {
                $DB->delete_records(restore_note::TABLE, ['id' => $row->id]);
            }
        });
    }

    /**
     * Remove a person from every restriction of a module, as their erasure asked.
     *
     * @param int $cmid The course module.
     * @param int $userid The user.
     * @return void
     */
    private static function erase(int $cmid, int $userid): void {
        $named = user_restriction_eraser::erase($cmid, [$userid]);
        $owned = owned_gate_eraser::erase($cmid, [$userid]);
        restore_note::forget_users_in_module($cmid, [$userid]);
        if ($named['skipped'] !== []) {
            restore_note::record($named['course'], $cmid, null, $named['skipped'], restore_note::REASON_TOOLARGE);
        }
        $courseid = $named['courseid'] ?? $owned['courseid'];
        if ($courseid !== null) {
            rebuild_course_cache($courseid, true);
        }
    }

    /**
     * Remove a deleted account from the plugin's restrictions of a module.
     *
     * @param int $cmid The course module.
     * @param int $userid The user.
     * @return void
     */
    private static function revoke(int $cmid, int $userid): void {
        global $DB;

        $sql = "SELECT a.*, r.courseid
                  FROM {local_coursedynamicrules_action} a
                  JOIN {local_coursedynamicrules_rule} r ON r.id = a.ruleid
                  JOIN {course_modules} cm ON cm.course = r.courseid
                 WHERE a.actiontype = :actiontype AND cm.id = :cmid";
        foreach ($DB->get_records_sql($sql, ['actiontype' => 'enableactivity', 'cmid' => $cmid]) as $record) {
            $action = new enableactivity_action($record, (int) $record->courseid);
            if ($action->revoke_user($userid)) {
                rebuild_course_cache((int) $record->courseid, true);
            }
        }
        $courseid = owned_gate_eraser::erase($cmid, [$userid])['courseid'];
        if ($courseid !== null) {
            rebuild_course_cache($courseid, true);
        }
    }

    /**
     * Write a waiting grant, when the rule still owes it and the person can still receive it. A grant
     * that cannot be written any more is reported in the task log before its row is dropped.
     *
     * @param \stdClass $row The restnote row.
     * @return bool False when it is still owed.
     */
    private static function grant(\stdClass $row): bool {
        global $DB;

        $sql = "SELECT a.*, r.courseid
                  FROM {local_coursedynamicrules_action} a
                  JOIN {local_coursedynamicrules_rule} r ON r.id = a.ruleid
                 WHERE a.id = :actionid AND " . self::RULE_STILL_OWES;
        $record = $DB->get_record_sql($sql, ['actionid' => (int) $row->actionid]);
        $dropped = 'local_coursedynamicrules: waiting grant dropped for action ' . (int) $row->actionid
            . ' on course module ' . (int) $row->cmid . ': ';
        if (!$record) {
            mtrace($dropped . 'its rule was paused or deleted.');
            return true;
        }
        if (!$DB->record_exists('user', ['id' => $row->userid, 'deleted' => 0])) {
            mtrace($dropped . 'the account was deleted.');
            return true;
        }
        $action = new enableactivity_action($record, (int) $record->courseid);
        $written = $action->grant_waiting((int) $row->cmid, (int) $row->userid);
        if ($written === null) {
            mtrace($dropped . 'the action no longer restricts that activity.');
            return true;
        }

        return $written;
    }
}
