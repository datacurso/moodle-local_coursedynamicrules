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

namespace local_coursedynamicrules\task;

use local_coursedynamicrules\action\enableactivity\enableactivity_action;
use local_coursedynamicrules\local\pending_writes;

/**
 * Makes the writes on access restrictions that found their module busy.
 *
 * Custom data, only for a gate that could not be written on activation: actionid (int), cmid (int).
 * Every run also makes the other writes owed (pending_writes). It fails while anything is left, so
 * core retries it; the scheduled remote_erasure_task queues it again should core give up.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pending_availability_task extends \core\task\adhoc_task {
    /**
     * Queue the task, once.
     *
     * @return void
     */
    public static function queue(): void {
        \core\task\manager::queue_adhoc_task(new self(), true);
    }

    /**
     * Queue the writing of a gate.
     *
     * @param int $actionid The enable-activity action.
     * @param int $cmid The module.
     * @return void
     */
    public static function queue_gate(int $actionid, int $cmid): void {
        $task = new self();
        $task->set_custom_data(['actionid' => $actionid, 'cmid' => $cmid]);
        \core\task\manager::queue_adhoc_task($task, true);
    }

    /**
     * Whether the gate of an action on a module is still waiting to be written.
     *
     * @param int $actionid The action.
     * @param int $cmid The module.
     * @return bool
     */
    public static function has_gate(int $actionid, int $cmid): bool {
        foreach (\core\task\manager::get_adhoc_tasks(self::class) as $task) {
            $data = $task->get_custom_data();
            if ((int) ($data->actionid ?? 0) === $actionid && (int) ($data->cmid ?? 0) === $cmid) {
                return true;
            }
        }

        return false;
    }

    /**
     * Write what is owed.
     *
     * @return void
     */
    public function execute() {
        $gated = $this->write_gate();
        $done = pending_writes::run();
        if (!$gated || !$done) {
            throw new \moodle_exception('availabilitybusy', 'local_coursedynamicrules');
        }
    }

    /**
     * Write the gate this task was queued for, if any.
     *
     * @return bool False when its module is still busy.
     */
    private function write_gate(): bool {
        global $DB;

        $data = $this->get_custom_data();
        if (empty($data->actionid)) {
            return true;
        }
        $sql = "SELECT a.*, r.courseid
                  FROM {local_coursedynamicrules_action} a
                  JOIN {local_coursedynamicrules_rule} r ON r.id = a.ruleid
                 WHERE a.id = :actionid AND " . pending_writes::RULE_STILL_OWES;
        $record = $DB->get_record_sql($sql, ['actionid' => (int) $data->actionid]);
        if (!$record) {
            mtrace('local_coursedynamicrules: waiting restriction dropped for action ' . (int) $data->actionid
                . ' on course module ' . (int) $data->cmid . ': its rule was paused or deleted.');
            return true;
        }
        $action = new enableactivity_action($record, (int) $record->courseid);

        return $action->apply_gate((int) $data->cmid);
    }
}
