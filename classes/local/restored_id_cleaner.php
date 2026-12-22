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

use local_coursedynamicrules\action\createaiactivity\createaiactivity_action;
use local_coursedynamicrules\action\enableactivity\enableactivity_action;

/**
 * Empties the user ids of a restored module whose ids do not stand for this site's students.
 *
 * The condition stays, closed, so the activity does not open to the course (CDR-PRIV-002-R2).
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restored_id_cleaner {
    /**
     * Empty the ids of every restriction of a restored module carrying the plugin's marker.
     *
     * A marker the restore only adopted counts too. The note that such a node was deduced goes
     * with the ids it listed.
     *
     * @param int $cmid The restored module.
     * @param int $courseid The course it was restored into.
     * @return bool Whether anything was emptied. The caller owes the course cache rebuild.
     */
    public static function empty_gates(int $cmid, int $courseid): bool {
        global $DB;

        $availability = $DB->get_field('course_modules', 'availability', ['id' => $cmid, 'course' => $courseid]);
        $root = json_decode((string) $availability);
        if (!$root instanceof \stdClass) {
            return false;
        }
        $actionids = [];
        foreach (enableactivity_action::marked_user_nodes($root) as $node) {
            if (owned_gate_eraser::userids_of($node) === []) {
                continue;
            }
            $node->userids = [];
            unset($node->userid);
            $actionids[] = enableactivity_action::action_id_of($node);
        }
        if ($actionids === []) {
            return false;
        }
        $encoded = json_encode($root);
        if (!is_string($encoded)) {
            return false;
        }
        $DB->set_field('course_modules', 'availability', $encoded, ['id' => $cmid]);
        restore_note::forget_inferred($cmid, array_values(array_unique($actionids)));

        return true;
    }

    /**
     * Clear the AI activity key of a restored module, which is derived from a source student's id.
     *
     * @param int $cmid The restored module.
     * @return void
     */
    public static function clear_ai_key(int $cmid): void {
        global $DB;

        $idnumber = (string) $DB->get_field('course_modules', 'idnumber', ['id' => $cmid]);
        if (strpos($idnumber, aiactivity_key::PREFIX) === 0) {
            createaiactivity_action::set_generated_module_key($cmid, '');
        }
    }
}
