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

/**
 * One writer at a time on the access restrictions of a course module.
 *
 * Every write of the plugin reads the whole tree, edits it and writes it back, so two of them at once
 * would lose one: a rule could write back an id a privacy erasure had just removed. Each writer reads
 * and writes inside this lock. The lock is re-entrant within a process.
 *
 * A writer that cannot get it within the timeout writes nothing and must not report that it did:
 * what it owed is recorded (pending_writes) or the operation fails before changing anything.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class availability_lock {
    /** @var int Seconds a writer waits for a module by default. */
    public const DEFAULT_TIMEOUT = 30;

    /** @var array<int, array> cmid => ['lock' => \core\lock\lock, 'depth' => int] held by this process. */
    private static $held = [];

    /**
     * Run a write holding the lock of one module.
     *
     * @param int $cmid The course module.
     * @param callable $write The read-modify-write.
     * @return bool False when the module was busy and nothing was run.
     */
    public static function run(int $cmid, callable $write): bool {
        return self::run_all([$cmid], $write);
    }

    /**
     * Run a write holding the locks of several modules, taken in id order so two writers cannot deadlock.
     *
     * @param int[] $cmids The course modules.
     * @param callable $write The writes.
     * @return bool False when any module was busy and nothing was run.
     */
    public static function run_all(array $cmids, callable $write): bool {
        $cmids = array_values(array_unique(array_map('intval', $cmids)));
        sort($cmids);
        $taken = [];
        try {
            foreach ($cmids as $cmid) {
                if (!self::acquire($cmid)) {
                    return false;
                }
                $taken[] = $cmid;
            }
            $write();

            return true;
        } finally {
            array_walk($taken, [self::class, 'release']);
        }
    }

    /**
     * Take the lock of a module, or count one more use of it when this process already holds it.
     *
     * @param int $cmid The course module.
     * @return bool
     */
    private static function acquire(int $cmid): bool {
        if (isset(self::$held[$cmid])) {
            self::$held[$cmid]['depth']++;
            return true;
        }
        $timeout = get_config('local_coursedynamicrules', 'availabilitylocktimeout');
        if ($timeout === false) {
            $timeout = self::DEFAULT_TIMEOUT;
        }
        $factory = \core\lock\lock_config::get_lock_factory('local_coursedynamicrules');
        $lock = $factory->get_lock('availability_' . $cmid, (int) $timeout);
        if (!$lock) {
            return false;
        }
        self::$held[$cmid] = ['lock' => $lock, 'depth' => 1];

        return true;
    }

    /**
     * Give up one use of the lock of a module, releasing it with the last one.
     *
     * @param int $cmid The course module.
     * @return void
     */
    private static function release(int $cmid): void {
        self::$held[$cmid]['depth']--;
        if (self::$held[$cmid]['depth'] > 0) {
            return;
        }
        self::$held[$cmid]['lock']->release();
        unset(self::$held[$cmid]);
    }
}
