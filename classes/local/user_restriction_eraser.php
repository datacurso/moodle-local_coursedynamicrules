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

/**
 * Finds and removes a user's id in the user restrictions of the plugin's activities, whoever wrote them.
 *
 * A privacy erasure is asked for by the person the id names, so it does not depend on who wrote the
 * restriction (CDR-PRIV-002-R2). The modules in scope are those of the courses that have rules of this
 * plugin, those with a restore note, and those holding a gate of the plugin - or every module of the
 * site when the administrator turned on "all modules" (covers_all_modules()).
 *
 * Only the id is removed. A condition left without ids is removed from the tree when that changes
 * nobody's access; otherwise it stays, empty, because removing it would open the activity to people it
 * was closed to. A condition carrying this plugin's marker always stays: its rule writes into it again.
 * Nothing is removed from a tree with a condition of a type that is not enabled here: core discards it
 * when it loads the tree, so what removing a sibling would do to the access cannot be told.
 *
 * A tree is rewritten whatever its size, one module at a time, so the request is never reported done with
 * the person still in it. The work is linear in the tree, which core itself loads on every course page.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user_restriction_eraser {
    /**
     * Whether the administrator extended the cleanup to every module, rules or not. Off by default.
     *
     * @return bool
     */
    public static function covers_all_modules(): bool {
        return (bool) get_config('local_coursedynamicrules', 'cleanupallmodules');
    }

    /**
     * The modules in scope with a user restriction naming the user.
     *
     * @param int $userid The user.
     * @return int[] Course module ids.
     */
    public static function modules_naming(int $userid): array {
        global $DB;

        $like = $DB->sql_like('availability', ':user');
        $rs = $DB->get_recordset_select('course_modules', $like, ['user' => '%"user"%'], '', 'id, course, availability');
        $scope = self::scope();
        $cmids = [];
        foreach ($rs as $cm) {
            if (self::in_scope($cm, $scope) && in_array($userid, self::ids_of_tree($cm->availability), true)) {
                $cmids[] = (int) $cm->id;
            }
        }
        $rs->close();

        return $cmids;
    }

    /**
     * Every user a module in scope names in its user restrictions.
     *
     * @param int $cmid The course module.
     * @return int[] User ids, empty when the module is out of scope.
     */
    public static function users_in_module(int $cmid): array {
        $cm = self::scoped_module($cmid);

        return $cm === null ? [] : array_values(array_unique(self::ids_of_tree($cm->availability)));
    }

    /**
     * How many user restrictions of a module in scope name the user.
     *
     * @param int $cmid The course module.
     * @param int $userid The user.
     * @return int
     */
    public static function count_naming(int $cmid, int $userid): int {
        $cm = self::scoped_module($cmid);

        return $cm === null ? 0 : count(array_keys(self::ids_of_tree($cm->availability), $userid, true));
    }

    /**
     * Remove the given users from every user restriction of a module in scope.
     *
     * The tree is edited as decoded JSON, so every other condition is written back as it was. The
     * caller owes the course cache rebuild.
     *
     * @param int $cmid The course module.
     * @param int[] $userids The ids to remove.
     * @return array ['courseid' => int|null course to invalidate, 'skipped' => int[] ids still named because the
     *     tree could not be rewritten (not encodable), 'course' => int the module's course].
     */
    public static function erase(int $cmid, array $userids): array {
        global $DB;

        $result = ['courseid' => null, 'skipped' => [], 'course' => 0];
        $cm = self::scoped_module($cmid);
        $root = $cm === null ? null : json_decode((string) $cm->availability);
        if (!$root instanceof \stdClass) {
            return $result;
        }
        $result['course'] = (int) $cm->course;
        $named = array_values(array_intersect($userids, self::ids_of_tree($cm->availability)));
        if ($named === []) {
            return $result;
        }
        $enabled = \core\plugininfo\availability::get_enabled_plugins();
        self::prune($root, false, array_fill_keys($named, true), self::only_enabled_conditions($root, $enabled));
        $encoded = json_encode($root);
        if (!is_string($encoded)) {
            // An empty column means no restriction at all, so nothing is written.
            $result['skipped'] = $named;
            return $result;
        }
        $DB->set_field('course_modules', 'availability', $encoded, ['id' => $cm->id]);
        $result['courseid'] = (int) $cm->course;

        return $result;
    }

    /**
     * Remove the ids from the user conditions under a group, then the conditions and groups that became empty
     * and no longer decide anything.
     *
     * Negation and operator are read as core_availability\tree::get_logic_flags() does. A condition with no
     * ids is always false, or always true under a negation; removing it changes nothing when that value is
     * the identity of its group's operator. A group whose conditions are all constant is constant itself,
     * and its parent applies the same test to it. The last child of a group is never removed from inside.
     *
     * @param \stdClass $group The group, modified in place.
     * @param bool $not Whether the group is evaluated negated.
     * @param bool[] $gone The ids to remove, as keys.
     * @param bool $removable Whether emptied conditions may be removed at all.
     * @return bool|null The value the group now always has because of this erasure, or null.
     */
    private static function prune(\stdClass $group, bool $not, array $gone, bool $removable): ?bool {
        $op = (string) ($group->op ?? '&');
        $innernot = ($op === '!&' || $op === '!|') ? !$not : $not;
        $and = ($op === '&' || $op === '!&') !== $innernot;

        $children = array_values((array) ($group->c ?? []));
        $values = [];
        foreach ($children as $index => $child) {
            $values[$index] = null;
            if (!$child instanceof \stdClass) {
                continue;
            }
            if (!isset($child->type)) {
                $values[$index] = self::prune($child, $innernot, $gone, $removable);
                continue;
            }
            if ($child->type !== 'user') {
                continue;
            }
            $before = owned_gate_eraser::userids_of($child);
            $after = array_values(array_filter($before, static fn(int $id): bool => !isset($gone[$id])));
            if ($after === $before) {
                continue;
            }
            $child->userids = $after;
            unset($child->userid);
            if ($after === [] && enableactivity_action::action_id_of($child) === null) {
                $values[$index] = $innernot;
            }
        }

        $showc = is_array($group->showc ?? null) ? array_values($group->showc) : null;
        $remaining = count($children);
        foreach ($values as $index => $value) {
            if ($removable && $value === $and && $remaining > 1) {
                unset($children[$index], $values[$index], $showc[$index]);
                $remaining--;
            }
        }
        $group->c = array_values($children);
        if ($showc !== null) {
            $group->showc = array_values($showc);
        }

        if ($values === [] || in_array(null, $values, true)) {
            return null;
        }

        return $and ? !in_array(false, $values, true) : in_array(true, $values, true);
    }

    /**
     * Whether every condition of a tree is of an enabled availability plugin, so core evaluates all of them.
     *
     * @param \stdClass $node The root or a subtree.
     * @param string[] $enabled The enabled availability plugins.
     * @return bool
     */
    private static function only_enabled_conditions(\stdClass $node, array $enabled): bool {
        if (isset($node->type)) {
            return in_array($node->type, $enabled, true);
        }
        foreach ((array) ($node->c ?? []) as $child) {
            if ($child instanceof \stdClass && !self::only_enabled_conditions($child, $enabled)) {
                return false;
            }
        }

        return true;
    }

    /**
     * The ids the user conditions of a stored tree name, one entry per condition and user.
     *
     * @param string|null $availability The stored JSON.
     * @return int[]
     */
    private static function ids_of_tree(?string $availability): array {
        $root = json_decode((string) $availability);
        $ids = [];
        $pending = $root instanceof \stdClass ? [$root] : [];
        while ($pending !== []) {
            $node = array_pop($pending);
            if (isset($node->type)) {
                if ($node->type === 'user') {
                    foreach (owned_gate_eraser::userids_of($node) as $id) {
                        $ids[] = $id;
                    }
                }
                continue;
            }
            foreach ((array) ($node->c ?? []) as $child) {
                if ($child instanceof \stdClass) {
                    $pending[] = $child;
                }
            }
        }

        return $ids;
    }

    /**
     * The courses with rules and the modules with restore notes.
     *
     * @return array [array courseid => mixed, array cmid => mixed]
     */
    private static function scope(): array {
        global $DB;

        return [
            array_flip($DB->get_fieldset_select('local_coursedynamicrules_rule', 'DISTINCT courseid', '')),
            array_flip($DB->get_fieldset_select(restore_note::TABLE, 'DISTINCT cmid', '')),
        ];
    }

    /**
     * Whether the plugin answers for the user restrictions of a module.
     *
     * @param \stdClass $cm The module row (id, course, availability).
     * @param array $scope As scope() returns it.
     * @return bool
     */
    private static function in_scope(\stdClass $cm, array $scope): bool {
        [$courseids, $noted] = $scope;

        return self::covers_all_modules() || isset($courseids[$cm->course]) || isset($noted[$cm->id])
            || strpos((string) $cm->availability, enableactivity_action::marker_prefix()) !== false;
    }

    /**
     * A module row, when the module is in scope.
     *
     * @param int $cmid The course module.
     * @return \stdClass|null Row with id, course and availability.
     */
    private static function scoped_module(int $cmid): ?\stdClass {
        global $DB;

        $cm = $DB->get_record('course_modules', ['id' => $cmid], 'id, course, availability');

        return $cm && self::in_scope($cm, self::scope()) ? $cm : null;
    }
}
