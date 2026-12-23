<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_coursedynamicrules\local;

/**
 * Takes the student's details out of the text of the activities an AI rule generated for them.
 *
 * The service writes placeholders and the action puts the student's name, email, username and ID number
 * back before it creates the activity, so an activity generated for a student can name them in any of its
 * texts. An erasure replaces them with a neutral word and keeps the activity.
 *
 * Only an activity generated for the person erased is edited. The texts covered are the ones an AI
 * activity can be created with: the activity itself, its content tables, the questions of its own question
 * bank, its rubric, its calendar events and its grade item. The details are the ones the account holds at
 * the time of the erasure: a name changed after the activity was generated is not recognised. Files and
 * the site logs are not edited.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generated_text_eraser {
    /**
     * @var array Content tables of each activity type, as [table, column naming the parent, parent table] and,
     * when only some rows are the generated ones, the condition they meet. A parent always comes before its
     * children; the activity's own table is the first parent.
     */
    private const CONTENT = [
        'book' => [['book_chapters', 'bookid', 'book']],
        'choice' => [['choice_options', 'choiceid', 'choice']],
        'data' => [
            ['data_fields', 'dataid', 'data'],
            ['data_records', 'dataid', 'data'],
            ['data_content', 'recordid', 'data_records'],
        ],
        'feedback' => [['feedback_item', 'feedback', 'feedback']],
        'forum' => [
            ['forum_discussions', 'forum', 'forum'],
            // The replies are what people wrote, not what was generated.
            ['forum_posts', 'discussion', 'forum_discussions', 'parent = 0'],
        ],
        'glossary' => [['glossary_entries', 'glossaryid', 'glossary']],
        'lesson' => [
            ['lesson_pages', 'lessonid', 'lesson'],
            ['lesson_answers', 'lessonid', 'lesson'],
        ],
        'quiz' => [
            ['quiz_feedback', 'quizid', 'quiz'],
            ['quiz_sections', 'quizid', 'quiz'],
        ],
        'wiki' => [
            ['wiki_subwikis', 'wikiid', 'wiki'],
            ['wiki_pages', 'subwikiid', 'wiki_subwikis'],
            ['wiki_versions', 'pageid', 'wiki_pages'],
            ['wiki_links', 'subwikiid', 'wiki_subwikis'],
        ],
        'workshop' => [['workshopform_accumulative', 'workshopid', 'workshop']],
    ];

    /** @var string[] Columns that hold a code rather than text. */
    private const CODES = [
        'behaviour', 'component', 'displayformat', 'eventtype', 'hashcode', 'idnumber', 'modulename', 'qtype', 'stamp',
        'typ', 'type', 'uuid',
    ];

    /** @var string[] The tables of the current call with a text that could not be written. */
    private static $failed = [];

    /**
     * The activities generated for a user, as the requests recorded for them say.
     *
     * It finds the activity after a teacher removed both its key and its restriction.
     *
     * @param int $userid The user.
     * @return int[] Course module ids that still exist.
     */
    public static function modules_generated_for(int $userid): array {
        global $DB;

        return array_map('intval', $DB->get_fieldset_sql(
            "SELECT DISTINCT cm.id
               FROM {course_modules} cm
               JOIN {" . remote_erasure::TABLE . "} q ON q.cmid = cm.id AND q.courseid = cm.course
              WHERE q.userid = :userid",
            ['userid' => $userid]
        ));
    }

    /**
     * The users an activity was generated for, as the requests recorded for it say.
     *
     * @param int $cmid The course module.
     * @return int[] User ids.
     */
    public static function users_of_module(int $cmid): array {
        global $DB;

        return array_map('intval', $DB->get_fieldset_sql(
            "SELECT DISTINCT q.userid
               FROM {course_modules} cm
               JOIN {" . remote_erasure::TABLE . "} q ON q.cmid = cm.id AND q.courseid = cm.course
              WHERE cm.id = :cmid",
            ['cmid' => $cmid]
        ));
    }

    /**
     * Replace the details of the users in the text of a module, when it was generated for them.
     *
     * Must run before the restriction and the key of the module are erased: they are what proves the
     * activity was generated for the user. A text that cannot be written does not stop the others: the call
     * raises once every one was tried, and the caller must still erase the rest.
     *
     * @param int $cmid The course module.
     * @param int[] $userids The users being erased.
     * @param \stdClass|null $account The account as it was before its deletion, when the caller has it.
     * @return int|null The course whose cache must be rebuilt, or null when nothing changed.
     * @throws \moodle_exception When a text could not be written.
     */
    public static function erase(int $cmid, array $userids, ?\stdClass $account = null): ?int {
        global $DB;

        $cm = $DB->get_record_sql(
            "SELECT cm.id, cm.course, cm.instance, m.name AS modname
               FROM {course_modules} cm
               JOIN {modules} m ON m.id = cm.module
              WHERE cm.id = :cmid",
            ['cmid' => $cmid]
        );
        if (!$cm) {
            return null;
        }
        self::$failed = [];
        $changed = false;
        foreach ($userids as $userid) {
            if (!self::is_generated_for($cmid, (int) $userid)) {
                continue;
            }
            $user = $account !== null && (int) $account->id === (int) $userid
                ? $account
                : $DB->get_record('user', ['id' => $userid]);
            if ($user) {
                $changed = self::rewrite($cm, $user) || $changed;
            }
        }

        if (self::$failed !== []) {
            if ($changed) {
                rebuild_course_cache((int) $cm->course, true);
            }
            throw new \moodle_exception('erasuretextfailed', 'local_coursedynamicrules', '', $cmid, implode(', ', self::$failed));
        }

        return $changed ? (int) $cm->course : null;
    }

    /**
     * Whether an AI rule generated the module for the user.
     *
     * @param int $cmid The course module.
     * @param int $userid The user.
     * @return bool
     */
    private static function is_generated_for(int $cmid, int $userid): bool {
        global $DB;

        if (in_array($userid, self::users_of_module($cmid), true)) {
            return true;
        }
        $holdings = owned_gate_eraser::holdings($cmid, $userid);
        if ($holdings === null) {
            return false;
        }
        if ($holdings['aikey'] !== null) {
            return true;
        }
        $actionids = array_filter($holdings['actionids']);
        if ($actionids === []) {
            return false;
        }
        [$insql, $params] = $DB->get_in_or_equal($actionids, SQL_PARAMS_NAMED);
        $params['actiontype'] = 'createaiactivity';

        return $DB->record_exists_select('local_coursedynamicrules_action', "id $insql AND actiontype = :actiontype", $params);
    }

    /**
     * Rewrite every text of a module without the details of the user.
     *
     * @param \stdClass $cm The module: id, course, instance and modname.
     * @param \stdClass $user The account.
     * @return bool Whether anything changed.
     */
    private static function rewrite(\stdClass $cm, \stdClass $user): bool {
        global $DB;

        $changed = self::rewrite_rows($cm->modname, 'id', [(int) $cm->instance], $user);
        if ($changed && isset($DB->get_columns($cm->modname)['timemodified'])) {
            // The search index only reads again what changed.
            $DB->set_field($cm->modname, 'timemodified', time(), ['id' => $cm->instance]);
        }

        $parents = [$cm->modname => [(int) $cm->instance]];
        foreach (self::CONTENT[$cm->modname] ?? [] as $content) {
            [$table, $column, $parent] = $content;
            $parents[$table] = self::ids($table, $column, $parents[$parent], $content[3] ?? '1 = 1');
            $changed = self::rewrite_rows($table, 'id', $parents[$table], $user) || $changed;
        }

        $contextid = (int) \context_module::instance((int) $cm->id)->id;
        $changed = self::rewrite_questions($contextid, $user) || $changed;
        $changed = self::rewrite_rubric($contextid, $user) || $changed;

        $events = array_map('intval', $DB->get_fieldset_select(
            'event',
            'id',
            'modulename = :modname AND instance = :instance',
            ['modname' => $cm->modname, 'instance' => $cm->instance]
        ));
        $changed = self::rewrite_rows('event', 'id', $events, $user) || $changed;

        foreach (['grade_items', 'grade_items_history'] as $table) {
            $items = array_map('intval', $DB->get_fieldset_select(
                $table,
                'id',
                "itemtype = 'mod' AND itemmodule = :modname AND iteminstance = :instance",
                ['modname' => $cm->modname, 'instance' => $cm->instance]
            ));
            $changed = self::rewrite_rows($table, 'id', $items, $user) || $changed;
        }

        if ($changed && $cm->modname === 'glossary') {
            \mod_glossary\local\concept_cache::reset_glossary($DB->get_record('glossary', ['id' => $cm->instance]));
        }

        return $changed;
    }

    /**
     * Rewrite the questions kept in the module's own question bank.
     *
     * @param int $contextid The module context.
     * @param \stdClass $user The account.
     * @return bool Whether anything changed.
     */
    private static function rewrite_questions(int $contextid, \stdClass $user): bool {
        global $CFG, $DB;

        $questionids = array_map('intval', $DB->get_fieldset_sql(
            "SELECT v.questionid
               FROM {question_versions} v
               JOIN {question_bank_entries} e ON e.id = v.questionbankentryid
               JOIN {question_categories} c ON c.id = e.questioncategoryid
              WHERE c.contextid = :contextid",
            ['contextid' => $contextid]
        ));
        if ($questionids === []) {
            return false;
        }

        $changed = self::rewrite_rows('question', 'id', $questionids, $user);
        // Every question type keeps its own tables, all of them naming the question.
        foreach ($DB->get_tables() as $table) {
            if (strpos($table, 'question_') !== 0 && strpos($table, 'qtype_') !== 0) {
                continue;
            }
            $columns = $DB->get_columns($table);
            $column = isset($columns['questionid']) ? 'questionid' : 'question';
            if (isset($columns[$column]) && isset($columns['id'])) {
                $changed = self::rewrite_rows($table, $column, $questionids, $user) || $changed;
            }
        }
        if ($changed) {
            require_once($CFG->libdir . '/questionlib.php');
            foreach ($questionids as $questionid) {
                \question_bank::notify_question_edited($questionid);
            }
        }

        return $changed;
    }

    /**
     * Rewrite the rubric the module is graded with.
     *
     * @param int $contextid The module context.
     * @param \stdClass $user The account.
     * @return bool Whether anything changed.
     */
    private static function rewrite_rubric(int $contextid, \stdClass $user): bool {
        $areas = self::ids('grading_areas', 'contextid', [$contextid]);
        $definitions = self::ids('grading_definitions', 'areaid', $areas);
        $criteria = self::ids('gradingform_rubric_criteria', 'definitionid', $definitions);

        $changed = self::rewrite_rows('grading_definitions', 'id', $definitions, $user);
        $changed = self::rewrite_rows('gradingform_rubric_criteria', 'id', $criteria, $user) || $changed;

        return self::rewrite_rows('gradingform_rubric_levels', 'criterionid', $criteria, $user) || $changed;
    }

    /**
     * The ids of the rows of a table hanging from these parents.
     *
     * @param string $table The table.
     * @param string $column The column naming the parent.
     * @param int[] $parentids The parents.
     * @param string $condition What else the rows must meet, as SQL without parameters.
     * @return int[]
     */
    private static function ids(string $table, string $column, array $parentids, string $condition = '1 = 1'): array {
        global $DB;

        if ($parentids === [] || !$DB->get_manager()->table_exists($table)) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal($parentids, SQL_PARAMS_NAMED);

        return array_map('intval', $DB->get_fieldset_select($table, 'id', "$column $insql AND $condition", $params));
    }

    /**
     * Rewrite the text columns of some rows.
     *
     * @param string $table The table.
     * @param string $column The column selecting the rows.
     * @param int[] $values The values of that column.
     * @param \stdClass $user The account.
     * @return bool Whether anything changed.
     */
    private static function rewrite_rows(string $table, string $column, array $values, \stdClass $user): bool {
        global $DB;

        if ($values === [] || !$DB->get_manager()->table_exists($table)) {
            return false;
        }
        $texts = [];
        foreach ($DB->get_columns($table) as $name => $info) {
            if (in_array($info->meta_type, ['C', 'X'], true) && !in_array($name, self::CODES, true)) {
                $texts[] = $name;
            }
        }
        if ($texts === []) {
            return false;
        }

        $changed = false;
        foreach (array_chunk($values, 500) as $chunk) {
            [$insql, $params] = $DB->get_in_or_equal($chunk, SQL_PARAMS_NAMED);
            $rows = $DB->get_recordset_select($table, "$column $insql", $params, '', 'id, ' . implode(', ', $texts));
            foreach ($rows as $row) {
                $update = [];
                foreach ($texts as $name) {
                    $text = (string) $row->$name;
                    // A serialised value carries the length of its strings: it holds settings, never this text.
                    if ($text === '' || preg_match('/^[aOs]:\d+:/', $text)) {
                        continue;
                    }
                    $clean = payload_anonymizer::neutralise($text, $user);
                    if ($clean !== $text) {
                        $max = $DB->get_columns($table)[$name]->max_length;
                        $update[$name] = $max > 0 ? \core_text::substr($clean, 0, $max) : $clean;
                    }
                }
                if ($update !== []) {
                    try {
                        $DB->update_record($table, (object) (['id' => $row->id] + $update));
                        $changed = true;
                    } catch (\dml_exception $e) {
                        // The error itself may quote the text, so only the place is kept.
                        self::$failed[] = $table . ':' . $row->id;
                    }
                }
            }
            $rows->close();
        }

        return $changed;
    }
}
