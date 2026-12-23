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

namespace local_coursedynamicrules\helper;

/**
 * Tells students from teaching staff for the AI rule actions.
 *
 * A rule walks every active enrolled user, teachers included, but an AI reinforcement activity is for
 * students: a teacher must not receive one, nor spend the AI request limit on it.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class course_students {
    /** @var string[] Archetypes of the roles that make a user teaching staff. */
    private const STAFF_ARCHETYPES = ['editingteacher', 'teacher', 'manager', 'coursecreator'];

    /**
     * Whether the user is a student of the course: holds a student role there (inherited ones count)
     * and no teaching role.
     *
     * @param int $courseid The course.
     * @param int $userid The user.
     * @return bool
     */
    public static function is_student(int $courseid, int $userid): bool {
        $context = \context_course::instance($courseid);
        $roleids = array_map(
            fn($assignment) => (int) $assignment->roleid,
            get_user_roles($context, $userid, true)
        );
        if (!$roleids) {
            return false;
        }

        $studentroles = array_keys(get_archetype_roles('student'));
        $staffroles = [];
        foreach (self::STAFF_ARCHETYPES as $archetype) {
            $staffroles = array_merge($staffroles, array_keys(get_archetype_roles($archetype)));
        }

        return array_intersect($roleids, $studentroles) !== [] && array_intersect($roleids, $staffroles) === [];
    }
}
