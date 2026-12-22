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

namespace local_coursedynamicrules\privacy;

use core_privacy\local\request\approved_contextlist;
use local_coursedynamicrules\local\payload_anonymizer;
use local_coursedynamicrules\local\remote_erasure;
use local_coursedynamicrules\tests\generated_ai_activity;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/generated_ai_activity.php');

/**
 * An erasure takes the student out of the text of the activities an AI rule generated for them.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_coursedynamicrules\local\generated_text_eraser
 * @covers     \local_coursedynamicrules\local\payload_anonymizer
 */
final class generated_text_erasure_test extends \advanced_testcase {
    /** @var string What a generated text says. */
    private const TEXT = '<p>Hola, <strong>Baltasar</strong>. '
        . 'Baltasar Quiñones, escribe a BALTASAR.q@example.com o Quiñones Baltasar.</p>';

    /** @var string[] What must be gone. */
    private const DETAILS = ['Baltasar', 'Quiñones', 'BALTASAR'];

    /**
     * A course, a student and the AI action of a rule.
     *
     * @return array [course, student, action id]
     */
    private function scenario(): array {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student', [
            'firstname' => 'Baltasar',
            'lastname' => 'Quiñones',
            'email' => 'baltasar.q@example.com',
            'username' => 'balta.q77',
        ]);

        return [$course, $student, generated_ai_activity::create_action((int) $course->id)];
    }

    /**
     * Erase a user's data for this plugin, as an approved request does.
     *
     * @param \stdClass $user The user.
     * @return void
     */
    private function erase(\stdClass $user): void {
        $contexts = provider::get_contexts_for_userid((int) $user->id);
        provider::delete_data_for_user(
            new approved_contextlist($user, 'local_coursedynamicrules', $contexts->get_contextids())
        );
    }

    /**
     * Every row, in any table, whose text still names the student.
     *
     * The whole database is read, so a table nobody thought of fails the test.
     *
     * @return string[] table.column of each row found.
     */
    private function places_naming_the_student(): array {
        global $DB;
        $found = [];
        foreach ($DB->get_tables(false) as $table) {
            if (in_array($table, ['user', 'logstore_standard_log', 'files', 'config_log'], true)) {
                continue;
            }
            foreach ($DB->get_records($table) as $row) {
                foreach ((array) $row as $column => $value) {
                    foreach (self::DETAILS as $detail) {
                        if (strpos((string) $value, $detail) !== false) {
                            $found["$table.$column"] = "$table.$column";
                        }
                    }
                }
            }
        }

        return array_values($found);
    }

    /**
     * Write the generated text in every text column of a type's content.
     *
     * @param string $modname The type.
     * @param int $cmid The module.
     * @return void
     */
    private function fill(string $modname, int $cmid): void {
        global $DB;
        $instance = (int) $DB->get_field('course_modules', 'instance', ['id' => $cmid]);
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_' . $modname);
        $main = ['id' => $instance, 'name' => 'Repaso de Baltasar', 'intro' => self::TEXT];
        if ($modname === 'page') {
            $main['content'] = self::TEXT;
        }
        $DB->update_record($modname, (object) $main);
        $DB->set_field('grade_items', 'itemname', 'Repaso de Baltasar', ['itemmodule' => $modname, 'iteminstance' => $instance]);
        $DB->insert_record('event', (object) [
            'name' => 'Repaso de Baltasar', 'description' => self::TEXT, 'format' => FORMAT_HTML, 'courseid' => 0,
            'groupid' => 0, 'userid' => 0, 'modulename' => $modname, 'instance' => $instance, 'eventtype' => 'due',
            'timestart' => time(), 'timeduration' => 0, 'visible' => 1, 'uuid' => '', 'sequence' => 1, 'timemodified' => time(),
        ]);
        $record = $DB->get_record($modname, ['id' => $instance]);
        $record->cmid = $cmid;
        switch ($modname) {
            case 'book':
                $generator->create_chapter(['bookid' => $instance, 'title' => 'Baltasar', 'content' => self::TEXT]);
                break;
            case 'data':
                $field = $generator->create_field((object) ['name' => 'Baltasar', 'type' => 'text'], $record);
                $generator->create_entry($record, [$field->field->id => 'Baltasar Quiñones']);
                break;
            case 'feedback':
                $generator->create_item_textfield($record, ['name' => 'Baltasar, ¿qué opinas?']);
                break;
            case 'forum':
                $generator->create_discussion([
                    'course' => $record->course, 'forum' => $instance, 'userid' => get_admin()->id,
                    'name' => 'Para Baltasar', 'message' => self::TEXT,
                ]);
                break;
            case 'glossary':
                $generator->create_content($record, ['concept' => 'Baltasar', 'definition' => self::TEXT]);
                break;
            case 'lesson':
                $generator->create_question_truefalse($record, ['title' => 'Baltasar']);
                $DB->set_field('lesson_pages', 'contents', self::TEXT, ['lessonid' => $instance]);
                $DB->set_field('lesson_answers', 'response', self::TEXT, ['lessonid' => $instance]);
                break;
            case 'wiki':
                $generator->create_page($record, ['title' => 'Baltasar', 'content' => self::TEXT]);
                break;
            case 'workshop':
                $DB->insert_record('workshopform_accumulative', (object) [
                    'workshopid' => $instance, 'sort' => 1, 'description' => self::TEXT, 'descriptionformat' => FORMAT_HTML,
                    'grade' => 10, 'weight' => 1,
                ]);
                break;
            case 'choice':
                $DB->set_field('choice_options', 'text', 'Baltasar', ['choiceid' => $instance]);
                break;
            case 'assign':
                $this->fill_rubric($cmid);
                break;
            case 'quiz':
                $this->fill_quiz($cmid, $instance);
                break;
        }
    }

    /**
     * A rubric naming the student.
     *
     * @param int $cmid The assignment.
     * @return void
     */
    private function fill_rubric(int $cmid): void {
        $this->getDataGenerator()->get_plugin_generator('gradingform_rubric')->create_instance(
            \context_module::instance($cmid),
            'mod_assign',
            'submissions',
            'Rúbrica de Baltasar',
            self::TEXT,
            ['Baltasar explica' => ['Baltasar no lo explica' => 0, 'Baltasar lo explica' => 1]]
        );
    }

    /**
     * Questions of every type the generator knows, naming the student, in the quiz's own bank.
     *
     * @param int $cmid The quiz module.
     * @param int $instance The quiz.
     * @return void
     */
    private function fill_quiz(int $cmid, int $instance): void {
        global $DB;
        $generator = $this->getDataGenerator()->get_plugin_generator('core_question');
        $category = $generator->create_question_category(['contextid' => \context_module::instance($cmid)->id]);
        $types = ['multichoice' => null, 'truefalse' => null, 'shortanswer' => null, 'essay' => null, 'match' => null,
            'numerical' => null, 'gapselect' => 'missingchoiceno'];
        foreach ($types as $qtype => $which) {
            $question = $generator->create_question($qtype, $which, ['category' => $category->id, 'name' => 'Baltasar ' . $qtype]);
            $DB->set_field('question', 'questiontext', self::TEXT, ['id' => $question->id]);
            $DB->set_field('question_answers', 'feedback', self::TEXT, ['question' => $question->id]);
            $DB->set_field('qtype_match_subquestions', 'answertext', 'Baltasar', ['questionid' => $question->id]);
            $DB->set_field('question_gapselect', 'correctfeedback', self::TEXT, ['questionid' => $question->id]);
            $DB->set_field('qtype_essay_options', 'graderinfo', self::TEXT, ['questionid' => $question->id]);
            $DB->set_field('qtype_multichoice_options', 'correctfeedback', self::TEXT, ['questionid' => $question->id]);
            quiz_add_quiz_question($question->id, $DB->get_record('quiz', ['id' => $instance]));
        }
        $DB->insert_record('quiz_feedback', (object) [
            'quizid' => $instance, 'feedbacktext' => self::TEXT, 'feedbacktextformat' => FORMAT_HTML, 'mingrade' => 0,
            'maxgrade' => 11,
        ]);
        $DB->set_field('quiz_sections', 'heading', 'Baltasar', ['quizid' => $instance]);
    }

    /**
     * No text of any activity type names the student after their erasure.
     *
     * @dataProvider activity_types_provider
     * @param string $modname The type.
     */
    public function test_an_erasure_takes_the_student_out_of_every_text(string $modname): void {
        global $DB;
        [$course, $student, $actionid] = $this->scenario();
        $cmid = generated_ai_activity::create(
            $this->getDataGenerator(),
            (int) $course->id,
            $actionid,
            (int) $student->id,
            $modname
        );
        $this->fill($modname, $cmid);
        $this->assertNotEmpty($this->places_naming_the_student());

        $this->erase($student);

        $this->assertSame([], $this->places_naming_the_student());
        $this->assertTrue($DB->record_exists('course_modules', ['id' => $cmid]));
        $this->assertSame('Repaso de Student', get_fast_modinfo($course)->get_cm($cmid)->name);
    }

    /**
     * The types an AI activity can be created with that keep text in the database.
     *
     * @return array
     */
    public static function activity_types_provider(): array {
        $types = ['page', 'label', 'url', 'assign', 'book', 'choice', 'data', 'feedback', 'forum', 'glossary', 'lesson',
            'quiz', 'wiki', 'workshop'];

        return array_combine($types, array_map(fn(string $type): array => [$type], $types));
    }

    /**
     * Deleting the account without a request does the same, email and username included.
     */
    public function test_deleting_the_account_takes_the_student_out_of_the_text(): void {
        global $DB;
        [$course, $student, $actionid] = $this->scenario();
        $cmid = generated_ai_activity::create($this->getDataGenerator(), (int) $course->id, $actionid, (int) $student->id);
        $instance = (int) $DB->get_field('course_modules', 'instance', ['id' => $cmid]);
        $DB->set_field('page', 'content', self::TEXT . ' balta.q77', ['id' => $instance]);

        delete_user($student);

        $this->assertSame(
            '<p>Hola, <strong>Student</strong>. Student, escribe a Student o Student.</p> Student',
            $DB->get_field('page', 'content', ['id' => $instance])
        );
    }

    /**
     * The activity is found by its recorded request when a teacher removed its key and its restriction.
     */
    public function test_the_activity_is_found_by_its_recorded_request(): void {
        global $DB;
        [$course, $student, $actionid] = $this->scenario();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'content' => self::TEXT]);
        $requestid = remote_erasure::record_request($actionid, (int) $course->id, (int) $student->id, 'thread', (int) $page->cmid);
        $this->assertNotEmpty($requestid);

        $this->erase($student);

        $this->assertStringNotContainsString('Baltasar', $DB->get_field('page', 'content', ['id' => $page->id]));
    }

    /**
     * An activity of a teacher, or one generated for somebody else, is not edited.
     */
    public function test_other_activities_keep_their_text(): void {
        global $DB;
        [$course, $student, $actionid] = $this->scenario();
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $manual = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'content' => self::TEXT]);
        $DB->set_field('course_modules', 'availability', json_encode([
            'op' => '&', 'c' => [['type' => 'user', 'userids' => [(int) $student->id]]], 'showc' => [false],
        ]), ['id' => $manual->cmid]);
        $cmid = generated_ai_activity::create($this->getDataGenerator(), (int) $course->id, $actionid, (int) $other->id);
        $theirs = (int) $DB->get_field('course_modules', 'instance', ['id' => $cmid]);
        $DB->set_field('page', 'content', self::TEXT, ['id' => $theirs]);

        $this->erase($student);

        $this->assertSame(self::TEXT, $DB->get_field('page', 'content', ['id' => $manual->id]));
        $this->assertSame(self::TEXT, $DB->get_field('page', 'content', ['id' => $theirs]));
    }

    /**
     * A text that cannot be written does not stop the rest of the erasure, and the request is told.
     */
    public function test_a_text_that_cannot_be_written_does_not_stop_the_erasure(): void {
        global $DB;
        // PostgreSQL gives up the whole transaction of the test at the first refused write.
        $this->preventResetByRollback();
        [$course, $student, $actionid] = $this->scenario();
        $cmid = generated_ai_activity::create(
            $this->getDataGenerator(),
            (int) $course->id,
            $actionid,
            (int) $student->id,
            'wiki'
        );
        $wiki = $DB->get_record('wiki', ['id' => $DB->get_field('course_modules', 'instance', ['id' => $cmid])]);
        $wiki->cmid = $cmid;
        $generator = $this->getDataGenerator()->get_plugin_generator('mod_wiki');
        // Two pages of one wiki cannot share a title, and the first one would take the title of the second.
        $first = $generator->create_page($wiki, ['title' => 'Baltasar', 'content' => 'Uno']);
        $generator->create_page($wiki, ['title' => 'Student', 'content' => 'Dos']);
        $last = $generator->create_page($wiki, ['title' => 'Tres', 'content' => self::TEXT]);

        try {
            $this->erase($student);
            $this->fail('The request was not told that a text could not be written.');
        } catch (\moodle_exception $e) {
            $this->assertSame('erasuretextfailed', $e->errorcode);
        }

        $this->assertSame('Baltasar', $DB->get_field('wiki_pages', 'title', ['id' => $first->id]));
        $this->assertStringNotContainsString(
            'Baltasar',
            implode(' ', $DB->get_fieldset_select('wiki_versions', 'content', 'pageid = ?', [$last->id]))
        );
        $this->assertSame([], generated_ai_activity::ids_of(generated_ai_activity::user_nodes($cmid)[0]));
        $this->assertSame('', (string) $DB->get_field('course_modules', 'idnumber', ['id' => $cmid]));
    }

    /**
     * Only whole details are replaced, and an ordinary word or number is not taken for one.
     *
     * @dataProvider neutralise_provider
     * @param array $account The account.
     * @param string $text The text.
     * @param string $expected The text expected.
     */
    public function test_neutralise(array $account, string $text, string $expected): void {
        $user = (object) ($account + [
            'firstname' => 'Eva', 'lastname' => "O'Brien", 'firstnamephonetic' => '', 'lastnamephonetic' => '',
            'middlename' => '', 'alternatename' => '', 'email' => 'eva@example.com', 'username' => 'eva', 'idnumber' => '',
            'lang' => 'en',
        ]);

        $this->assertSame($expected, payload_anonymizer::neutralise($text, $user));
    }

    /**
     * Texts and what is left of them.
     *
     * @return array
     */
    public static function neutralise_provider(): array {
        return [
            'inside another word' => [[], 'La Evaluación de Eva', 'La Evaluación de Student'],
            'full name with an apostrophe' => [[], "Hi Eva O'Brien, hi O'Brien", 'Hi Student, hi Student'],
            'apostrophe as HTML' => [[], 'Hi Eva O&#039;Brien', 'Hi Student'],
            'accents as HTML' => [['lastname' => 'Quiñones'], 'Sr. Qui&ntilde;ones.', 'Sr. Student.'],
            'a short number is not an ID number' => [['idnumber' => '2024'], '2024 fue 2024', '2024 fue 2024'],
            'an ordinary word is not a username' => [['username' => 'student'], 'every student', 'every student'],
            'a distinctive ID number' => [['idnumber' => 'CC-1020304'], 'ID CC-1020304.', 'ID Student.'],
            'somebody else with a longer address' => [[], 'eva@example.com.co', 'eva@example.com.co'],
            'nothing to replace' => [[], 'Fotosíntesis', 'Fotosíntesis'],
        ];
    }
}
