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
 * What the plugin does when the AI request limit refuses a rule action.
 *
 * The Datacurso AI provider counts every AI request of a student before it leaves the site and refuses
 * the ones over the limit with the "error_ratelimit_exceeded" error. For a rule that run did nothing: no
 * activity was created and nothing was sent, so the action is retried on a later run. The teachers who
 * manage the course are told once, and again only after a later run of the rule worked.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class limit_refusal {
    /** @var string Capability that makes a user a teacher of the rules of a course. */
    private const TEACHER_CAPABILITY = 'local/coursedynamicrules:managerule';

    /**
     * Whether a failure is the AI request limit refusing the call.
     *
     * @param \Throwable $error The failure.
     * @return bool
     */
    public static function is_refusal(\Throwable $error): bool {
        return $error instanceof \moodle_exception
            && $error->module === 'aiprovider_datacurso'
            && $error->errorcode === 'error_ratelimit_exceeded';
    }

    /**
     * Tell the teachers of the course that the limit left a rule action unexecuted, once per refusal streak.
     *
     * Never throws: the caller is already handling the refusal.
     *
     * @param int $ruleid The rule whose action was refused.
     * @param int $courseid The course of the rule.
     * @param \Throwable $error The refusal; it carries the moment the student may try again.
     * @return int How many teachers were notified (0 when already notified or nobody to tell).
     */
    public static function notify_teachers_once(int $ruleid, int $courseid, \Throwable $error): int {
        global $DB;

        try {
            $lock = \core\lock\lock_config::get_lock_factory('local_coursedynamicrules')
                ->get_lock('limitnotice_' . $ruleid, 0);
            if (!$lock) {
                return 0;
            }
            try {
                if (get_config('local_coursedynamicrules', self::config_name($ruleid))) {
                    return 0;
                }
                $rule = $DB->get_record('local_coursedynamicrules_rule', ['id' => $ruleid, 'courseid' => $courseid]);
                $course = $DB->get_record('course', ['id' => $courseid]);
                if (!$rule || !$course) {
                    return 0;
                }
                // Marked before sending: a failure while sending must not turn into a message per student.
                set_config(self::config_name($ruleid), time(), 'local_coursedynamicrules');

                $a = (object) [
                    'rule' => format_string($rule->name ?? '', true, ['context' => \context_course::instance($courseid)]),
                    'course' => format_string($course->fullname, true, ['context' => \context_course::instance($courseid)]),
                    'retry' => is_string($error->a ?? null) ? $error->a : '',
                ];
                $sent = 0;
                foreach (self::teachers($courseid) as $teacher) {
                    $message = new \core\message\message();
                    $message->component = 'local_coursedynamicrules';
                    $message->name = 'smart_rules_ai_notification';
                    $message->userfrom = \core_user::get_support_user();
                    $message->userto = $teacher;
                    $message->subject = get_string('limitnotice_subject', 'local_coursedynamicrules', $a);
                    $message->fullmessage = get_string('limitnotice_body', 'local_coursedynamicrules', $a);
                    $message->fullmessageformat = FORMAT_PLAIN;
                    $message->fullmessagehtml = '';
                    $message->smallmessage = get_string('limitnotice_subject', 'local_coursedynamicrules', $a);
                    $message->notification = 1;
                    $message->courseid = $courseid;
                    if (message_send($message)) {
                        $sent++;
                    }
                }
                return $sent;
            } finally {
                $lock->release();
            }
        } catch (\Throwable $e) {
            mtrace('local_coursedynamicrules could not notify the limit refusal: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Re-arm the notice of a rule: a later run worked, so a new refusal deserves a new message.
     *
     * @param int $ruleid The rule.
     * @return void
     */
    public static function clear_notice(int $ruleid): void {
        if (get_config('local_coursedynamicrules', self::config_name($ruleid))) {
            unset_config(self::config_name($ruleid), 'local_coursedynamicrules');
        }
    }

    /**
     * Name of the setting that remembers the notice of a rule.
     *
     * @param int $ruleid The rule.
     * @return string
     */
    private static function config_name(int $ruleid): string {
        return 'limitnotice_' . $ruleid;
    }

    /**
     * Ids of the active enrolled users who manage the rules of the course.
     *
     * @param int $courseid The course.
     * @return int[]
     */
    private static function teachers(int $courseid): array {
        $context = \context_course::instance($courseid);
        $users = get_enrolled_users($context, self::TEACHER_CAPABILITY, 0, 'u.id', 'u.id', 0, 0, true);
        return array_map('intval', array_keys($users));
    }
}
