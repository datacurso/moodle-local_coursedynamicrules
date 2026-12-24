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

namespace local_coursedynamicrules\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use core_privacy\local\request\transform;
use local_coursedynamicrules\local\limit_refusal;
use local_coursedynamicrules\local\availability_lock;
use local_coursedynamicrules\local\generated_text_eraser;
use local_coursedynamicrules\local\owned_gate_eraser;
use local_coursedynamicrules\local\pending_writes;
use local_coursedynamicrules\local\provider_dependency;
use local_coursedynamicrules\local\remote_erasure;
use local_coursedynamicrules\local\remote_export_client;
use local_coursedynamicrules\local\restore_note;
use local_coursedynamicrules\local\tenant_context;
use local_coursedynamicrules\local\user_restriction_eraser;

/**
 * Privacy provider for local_coursedynamicrules.
 *
 * Three of the plugin's own tables hold course configuration only - a rule, its conditions and its
 * actions - and no row in them names a person; the fourth, local_coursedynamicrules_aireq, records
 * the AI requests the course service keeps for each student (see below). The rest of its personal
 * data lives somewhere less obvious: the
 * enable-activity action grants a student access to an activity by writing that student's id into
 * {course_modules}.availability, a CORE column that no core component accounts for, and the
 * create-AI-activity action restricts the activity it generates to its student the same way, and
 * keys that activity's ID number with an HMAC of the action and the student (aiactivity_key).
 * core_availability's provider is a null_provider and so is availability_user's, so until this
 * class implemented the request interfaces those ids were declared by nobody, exported by nobody
 * and erased by nobody.
 *
 * WHAT THIS CLASS CLAIMS, AND WHY IT CLAIMS EXACTLY THAT
 *
 * The user's id, in every user restriction of the activities in scope, whoever wrote it
 * (user_restriction_eraser, CDR-PRIV-002-R2): the person the id names is the one asking, so the answer
 * does not depend on authorship. In scope are the activities of the courses that have rules of this
 * plugin, those with a restore note and those holding one of its gates. No other user's id is exported
 * or erased for that request.
 *
 * Authorship still decides what the export says. A node this plugin wrote is a user-type restriction
 * stamped with an identity-bearing marker (enableactivity_action::marker_prefix()); those are reported
 * with their rules. A node without it is byte-for-byte what a teacher writes through "Restrict access"
 * and is reported as naming the user, authorship not determined.
 *
 * One exception attributes an unmarked node, and it rests on proof rather than on shape. An AI-generated activity carries
 * its key in the ID number, which saving the module settings keeps and which nobody can forge
 * without the site identifier. When the key verifies against one of the course's AI actions and one
 * student, the module was generated for that student, and the single unmarked user node listing
 * exactly that student - the shape the action writes - is the action's node even after its marker
 * was lost. owned_gate_eraser holds both rules, and the user_deleted observer uses it too, so an
 * ordinary account deletion cleans the plugin's own nodes as a data-subject request does.
 *
 * The contextlist is what keeps the plugin from lying. Core
 * gives a provider no way to report a partial deletion: delete_data_for_user() returns nothing,
 * \core_privacy\manager discards what it is given, and tool_dataprivacy marks the request DELETED
 * and mails the data subject "your data was deleted" regardless (process_data_request_task.php:152,
 * :216). Throwing does not change that; it only emails the DPO. The contextlist this class returns
 * IS the attestation. So it must contain only contexts this class can actually clean - and it must
 * then clean every one of them.
 *
 * Trees are rewritten whatever their size. One case cannot be cleaned: a tree that cannot be encoded
 * again is left as it is. It does not raise, so the other activities are still erased; a restore note
 * with the reason "toolarge" records it, and the export shows it.
 *
 * ERASURE REMOVES THE ID AND KEEPS THE NODE WHEN THE NODE STILL DECIDES SOMETHING
 *
 * The availability tree is AND-combined: a node that disappears stops restricting anything. Delete
 * the node and the activity a rule had opened for one student opens for the entire course. Removing
 * the id is what the request asks for; removing the node is the opposite of it. The rewrite edits
 * the decoded JSON in place rather than going through \core_availability\tree::save(), because
 * save() re-serialises every sibling node from its own condition class and would drop the very
 * marker this class depends on. A node without the marker that is left naming nobody is removed only
 * when that changes nobody's access (user_restriction_eraser::prune()).
 *
 * ONLY CONTEXT_MODULE IS ACTED ON
 *
 * The action attaches a gate to an activity, never to a section, so a node of ours never reaches
 * course_sections.availability. Context expiry hands this class course and category contexts too;
 * ignoring them is correct rather than a gap, because the module contexts underneath are flagged
 * separately and processed child-first (tool_dataprivacy\expired_contexts_manager, ORDER BY
 * ctx.path DESC).
 *
 * WHAT IS NOT ATTRIBUTED, AND WHAT STAYS OUT OF REACH
 *
 * Core keeps no record of who wrote a restriction, and a saved module settings form or a restore can
 * drop the marker (enableactivity_action::MARKER_KEY). Such a node, one adopted by a restore
 * (MARKER_ADOPTED_KEY) and one a teacher wrote are exported and erased for the person named, and are
 * not presented as the plugin's. Since CDR-PRIV-002-R1 the backup records a fingerprint of every gate
 * (gate_fingerprint) so a restore can mark it again; restoring into another site, or without user
 * data, empties the plugin's restrictions instead (CDR-PRIV-002-R2).
 *
 * Two limits remain, both outside this class. Core does not remap the user ids of availability_user on
 * restore (availability_user\condition inherits update_after_restore() from
 * core_availability\tree_node, which changes nothing), so a restriction a teacher wrote can name
 * another person after a restore into another site; it is course content until the person it names
 * asks. And an activity in a course with no rule of this plugin, no note and no gate is not searched:
 * nothing there is this plugin's - unless the administrator turns on "all modules" (off by default),
 * which makes a request search and clean every module of the site.
 *
 * An account deletion without a request (the user_deleted observer) clears the plugin's own gates only;
 * a data request for the deleted user still reaches the rest.
 *
 * WHAT THE COURSE SERVICE KEEPS, AND HOW IT IS REACHED (CDR-PRIV-001-R2)
 *
 * Every AI activity starts with /activity/init, and the course service keeps that thread - the
 * activity instructions, the request configuration and the generated activity - on its side. The
 * plugin records each thread against its student and course in local_coursedynamicrules_aireq
 * (remote_erasure). Those rows put the COURSE context in the student's contextlist and are exported
 * there; the rows of a course deleted since put the student's USER context in it instead, because
 * the course context went with the course. On erasure the plugin first stamps the rows as pending
 * erasure, then asks the course service to erase those threads of this plugin, and deletes the rows
 * only once the service confirmed it. When it did not, the rows are kept, still exportable with the
 * date their erasure was requested, and the scheduled remote_erasure_task sends them again on every
 * run; the stamp, not any task, is what keeps the request. A course deletion and an account deletion
 * stamp the rows the same way. The production client (course_service_remote_erasure_client) sends
 * POST /privacy/erase to the course service; while the service does not confirm, the data subject is
 * told the request completed, because that is tool_dataprivacy's behaviour, while the remote part
 * stays pending and visible in the rows. What is sent for which rows is described in remote_erasure_client.
 *
 * The export asks the course service too (course_service_remote_export_client, POST /privacy/export):
 * for the threads recorded for the student in each exported context, the requests, the AI consumption
 * and the conversation messages the service keeps are written next to the recorded requests. When the
 * service cannot be asked or does not answer, the export still completes with a note saying so.
 *
 * WHAT AN ERASURE DOES TO ACCESS, WHICH IS NOT ALWAYS WHAT A READER EXPECTS
 *
 * Removing an id from a restriction changes what that restriction says, and that is the point. What
 * it does to the person's ACCESS is a separate question, and the answer splits cleanly in two.
 *
 * In the arrangements THIS PLUGIN writes - its restriction a direct child of an AND root, which is
 * all apply_availability() ever produces - an erasure either takes access away or changes nothing at
 * all, and never grants it. Measured: half and half. The half that changes nothing is a teacher's
 * own restriction, a date not yet arrived or a grade not reached, which was closing the activity
 * before and still is.
 *
 * Once somebody has rearranged the activity's restrictions around ours, the answer inverts. Measured
 * on a restriction of ours nested inside a negating group: it never takes access away, and half the
 * time it GRANTS it. That needs saying plainly, because it surprises people and because no design
 * avoids it.
 * The rearrangement is a negating group - "must NOT match" - and this plugin never puts one there:
 * it gets there when somebody regroups the activity's restrictions around ours, or when a restore's
 * re-adoption stamps a node that was already inside one. Under a negation the list means the
 * opposite of what it means anywhere else: it names the people kept OUT. So erasing somebody from it
 * admits them to an activity a teacher had excluded them from, and emptying it entirely - which is
 * what erasing a whole context does - admits everyone it named.
 *
 * That cannot be designed away, and refusing to act on such a node was tried and withdrawn. THERE,
 * who is excluded IS the personal data: an erasure that declines to remove it is an erasure that did
 * not happen, reported to the person as one that did. The one reassurance that does hold, and it was
 * measured too: somebody who is not named in the restriction is never affected either way.
 *
 * AN ERASURE IS NOT A BAN, AND THE RULE KEEPS RUNNING
 *
 * This class removes an id. It does not tell the engine to stop granting, because a deletion request
 * is not an instruction to exclude somebody from a course they are still enrolled on. So if the
 * person remains enrolled, alive and still meeting a rule's condition, a later run of that rule
 * writes their id back - and that is new processing rather than an erasure that failed.
 *
 * Which path the deletion came through decides whether that can happen at all, and only one of them
 * leaves the door open:
 *
 * - A data-subject request, which is the ordinary case, ends in delete_user(). Every walk over a
 *   course's users goes through get_enrolled_sql(), and core restricts that to u.deleted = 0
 *   (lib/enrollib.php:1516). A deleted account is never evaluated again, so nothing can write the id
 *   back. This path closes itself.
 * - Context expiry under a retention policy splits. When a USER's own context expires,
 *   tool_dataprivacy deletes the data and then the account (expired_contexts_manager.php:535), which
 *   is the case above. When a COURSE or ACTIVITY context expires (:442, :468, :512), the accounts
 *   stay, and a student still enrolled and still meeting the condition is granted again on the next
 *   run - within fifteen minutes, since that is the tasks' schedule.
 *
 * Nothing here records that a student was granted once, deliberately: a rule that refused to act on
 * somebody because of something it did months ago would be a rule that stopped doing its job, and
 * the plugin has no basis for treating an expired retention window as a standing exclusion. What
 * matters is that nobody reads a course-context expiry as permanent while the person is still
 * enrolled and still qualifies. Stated here rather than worked around.
 *
 * An erasure that names the student an AI key belongs to also clears that key, on the module and on
 * its grade item while it still holds it, because the key is derived from the student's id. That
 * re-arms the action: after a course or activity context expiry, a student who is still enrolled and
 * still meets the condition has the activity generated again on the next run, which is a new call to
 * the AI service. After an account deletion nothing is generated, for the reason given above.
 *
 * Deleting an account WITHOUT an approved request runs only the user_deleted observer. That
 * observer walks each enable-activity action's recorded modules and then runs the same eraser this
 * class uses, so a generated activity is cleaned on that path too.
 *
 * @package    local_coursedynamicrules
 * @copyright  2026 Industria Elearning <info@industriaelearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /** @var bool Whether an erasure of the current call found a module busy. */
    private static $pending = false;

    /** @var \moodle_exception|null The first text of the current call that could not be written. */
    private static $textfailure = null;

    /**
     * Describe the personal data leaving Moodle for external processing.
     *
     * @param collection $collection The metadata collection to add to.
     * @return collection The updated collection.
     */
    public static function get_metadata(collection $collection): collection {
        // These are the KEYS of the bodies that reach the AI service, not a prose description of
        // them: a field named here that the service never receives misdescribes the transfer just as
        // badly as an omission. external_transfer_declaration_test.php compares both directions
        // against the bodies captured on the wire, for both requests that carry one - /activity/init
        // and the /activity/feedback plan approval. Keys left out are operational controls rather
        // than data about a person: with_images (configured per action, but it names nobody),
        // auto_approve (always true, since cron has nobody to approve a plan), service_id (the
        // calling plugin's billing identity), and on the approval thread_id (the id the service
        // issued), approval_status (always 'accept') and instruction (always empty). That is this
        // plugin's own classification, pinned in the same test; it is not a legal one.
        //
        // site_id is not set by this plugin: aiprovider_datacurso's shared transport adds it to every
        // POST body. It is declared here because it leaves the site in requests this plugin makes, and
        // the course service needs it for the request limit of each site and the scope of an erasure.
        // On Workplace the transport also adds tenant_id, the number of the tenant whose licence is used.
        // A current transport adds neither the site URL nor a time zone to this plugin's requests
        // (CDR-PRIV-001-R2); an older one adds both, so what is declared follows the installed provider.
        //
        // Course name and course URL are deliberately NOT separate entries. They reach the service
        // only inside `instructions` - the URL masked as a placeholder - so declaring them as fields
        // of their own would claim a channel that does not exist. Their travel is disclosed in the
        // `instructions` string instead, which is where it is literally true.
        //
        // In course_modules: the ids the enable-activity and AI actions write into availability, a
        // core column nobody else declares, named as a whole column because that is what it is: a
        // JSON availability tree, of which this plugin owns some nodes and other components own
        // others. And the key an AI-generated activity carries in its ID number (aiactivity_key), an
        // HMAC of the action and the student's id: it names nobody in clear, but it is derived from
        // the student's id, so it is exported and erased with it.
        $collection->add_database_table(
            'course_modules',
            [
                'availability' => 'privacy:metadata:course_modules:availability',
                'idnumber' => 'privacy:metadata:course_modules:idnumber',
            ],
            'privacy:metadata:course_modules'
        );

        $sent = [
            'client_request_id' => 'privacy:metadata:datacurso_ai:client_request_id',
            'instructions' => 'privacy:metadata:datacurso_ai:instructions',
            'lang' => 'privacy:metadata:datacurso_ai:lang',
            'site_id' => 'privacy:metadata:datacurso_ai:site_id',
            'tenant_id' => 'privacy:metadata:datacurso_ai:tenant_id',
            'userid' => 'privacy:metadata:datacurso_ai:userid',
        ];
        if (!\local_coursedynamicrules\local\provider_dependency::omits_identity_fields()) {
            $sent['site_url'] = 'privacy:metadata:datacurso_ai:site_url';
            $sent['timezone'] = 'privacy:metadata:datacurso_ai:timezone';
        }
        $collection->add_external_location_link('datacurso_ai', $sent, 'privacy:metadata:datacurso_ai');

        // CDR-PRIV-001-R2: the threads the course service keeps per student, recorded here so they can
        // be listed and their erasure requested, and what the service keeps for each of them.
        $collection->add_database_table(
            remote_erasure::TABLE,
            [
                'actionid' => 'privacy:metadata:local_coursedynamicrules_aireq:actionid',
                'clientrequestid' => 'privacy:metadata:local_coursedynamicrules_aireq:clientrequestid',
                'cmid' => 'privacy:metadata:local_coursedynamicrules_aireq:cmid',
                'courseid' => 'privacy:metadata:local_coursedynamicrules_aireq:courseid',
                'erasureattempts' => 'privacy:metadata:local_coursedynamicrules_aireq:erasureattempts',
                'erasurefailedat' => 'privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat',
                'erasurerequested' => 'privacy:metadata:local_coursedynamicrules_aireq:erasurerequested',
                'threadid' => 'privacy:metadata:local_coursedynamicrules_aireq:threadid',
                'timecreated' => 'privacy:metadata:local_coursedynamicrules_aireq:timecreated',
                'userid' => 'privacy:metadata:local_coursedynamicrules_aireq:userid',
            ],
            'privacy:metadata:local_coursedynamicrules_aireq'
        );
        // CDR-PRIV-002-R2: the restrictions a restore could not attribute to the plugin, noted per user
        // they list so the user's export names the activity.
        $collection->add_database_table(
            restore_note::TABLE,
            [
                'actionid' => 'privacy:metadata:local_coursedynamicrules_restnote:actionid',
                'cmid' => 'privacy:metadata:local_coursedynamicrules_restnote:cmid',
                'courseid' => 'privacy:metadata:local_coursedynamicrules_restnote:courseid',
                'reason' => 'privacy:metadata:local_coursedynamicrules_restnote:reason',
                'timecreated' => 'privacy:metadata:local_coursedynamicrules_restnote:timecreated',
                'userid' => 'privacy:metadata:local_coursedynamicrules_restnote:userid',
            ],
            'privacy:metadata:local_coursedynamicrules_restnote'
        );
        // The moment a student may try an AI action again after the request limit refused it. The name
        // carries the rule and the student; the value is that moment, and it is kept for one day at most.
        $collection->add_database_table(
            'config_plugins',
            [
                'name' => 'privacy:metadata:config_plugins:name',
                'value' => 'privacy:metadata:config_plugins:value',
            ],
            'privacy:metadata:config_plugins'
        );
        $collection->add_external_location_link(
            'datacurso_course_service',
            [
                'generated_activity' => 'privacy:metadata:datacurso_course_service:generated_activity',
                'instructions' => 'privacy:metadata:datacurso_course_service:instructions',
                'request_config' => 'privacy:metadata:datacurso_course_service:request_config',
                'userid' => 'privacy:metadata:datacurso_course_service:userid',
            ],
            'privacy:metadata:datacurso_course_service'
        );

        return $collection;
    }

    /**
     * The module contexts in scope whose restrictions name the user, or whose ID number is the user's AI
     * activity key.
     *
     * user_restriction_eraser::modules_naming() finds any user restriction naming them;
     * owned_gate_eraser::modules_holding() adds the AI activities found through their key.
     *
     * Always returns a contextlist for a user who has already been deleted and has no context of
     * their own, rather than failing on the way to one - core asserts exactly that
     * (privacy/tests/privacy/provider_advanced_test.php, test_component_understands_deleted_users).
     * It reads no user record and resolves no user context, so nothing here depends on the account
     * still existing. A database failure still raises, as everywhere else.
     *
     * The course contexts in which the course service keeps an AI request thread of the user are added
     * too, from local_coursedynamicrules_aireq, and the user's own context when some of those requests
     * belong to a course deleted since (orphaned_requests_of()).
     *
     * @param int $userid The user to search for.
     * @return contextlist The module, course and user contexts, possibly empty.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        global $DB;

        $contextlist = new contextlist();
        $contextlist->add_from_sql(
            "SELECT ctx.id
               FROM {context} ctx
               JOIN {" . remote_erasure::TABLE . "} q ON q.courseid = ctx.instanceid
              WHERE ctx.contextlevel = :courselevel AND q.userid = :userid",
            ['courselevel' => CONTEXT_COURSE, 'userid' => $userid]
        );
        $contextlist->add_from_sql(
            "SELECT ctx.id
               FROM {context} ctx
              WHERE ctx.contextlevel = :userlevel AND ctx.instanceid = :userid
                    AND EXISTS (
                        SELECT 1
                          FROM {" . remote_erasure::TABLE . "} q
                     LEFT JOIN {course} c ON c.id = q.courseid
                         WHERE q.userid = :requestuserid AND c.id IS NULL
                    )",
            ['userlevel' => CONTEXT_USER, 'userid' => $userid, 'requestuserid' => $userid]
        );

        if (limit_refusal::has_retry_of($userid)) {
            $contextlist->add_user_context($userid);
        }

        // Every module in scope that names the user, whoever wrote the restriction, the AI activities keyed
        // for them and the noted ones (CDR-PRIV-002-R2).
        $cmids = array_values(array_unique(array_merge(
            owned_gate_eraser::modules_holding($userid),
            user_restriction_eraser::modules_naming($userid),
            restore_note::modules_of($userid),
            generated_text_eraser::modules_generated_for($userid)
        )));
        if ($cmids === []) {
            return $contextlist;
        }

        [$insql, $params] = $DB->get_in_or_equal($cmids, SQL_PARAMS_NAMED);
        $params['contextlevel'] = CONTEXT_MODULE;
        $contextlist->add_from_sql(
            "SELECT id FROM {context} WHERE contextlevel = :contextlevel AND instanceid $insql",
            $params
        );

        return $contextlist;
    }

    /**
     * The users the restrictions of a module in scope name, the student its AI key names and the noted ones.
     *
     * An HMAC key cannot be read back into a user id, so the ids the module's user nodes list are the
     * candidates, and the key decides which one it belongs to.
     *
     * @param userlist $userlist The userlist, carrying the context to inspect.
     * @return void
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if ((int) $context->contextlevel === CONTEXT_COURSE) {
            $userlist->add_from_sql(
                'userid',
                'SELECT userid FROM {' . remote_erasure::TABLE . '} WHERE courseid = :courseid',
                ['courseid' => (int) $context->instanceid]
            );
            return;
        }
        if ((int) $context->contextlevel === CONTEXT_USER) {
            $owner = (int) $context->instanceid;
            if (remote_erasure::orphaned_requests_of($owner) !== [] || limit_refusal::has_retry_of($owner)) {
                $userlist->add_user($owner);
            }
            return;
        }
        if ((int) $context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $userids = array_values(array_unique(array_merge(
            owned_gate_eraser::users_in_module((int) $context->instanceid),
            user_restriction_eraser::users_in_module((int) $context->instanceid),
            restore_note::users_in_module((int) $context->instanceid)
        )));
        if ($userids !== []) {
            $userlist->add_users($userids);
        }
    }

    /**
     * Export, per activity, WHAT IS STORED about the user - and nothing derived from it.
     *
     * This method used to report `granted => true`, under a heading that read "Activity access
     * granted". It was false, and not only in exotic trees. Measured against core's own evaluation:
     * an ordinary AND tree holding our restriction beside a date condition that has not arrived yet
     * reports "granted" for a student who cannot open the activity - which is the commonest shape
     * there is, since a teacher restricting an activity by date and a rule opening it for one
     * student are the two things this plugin exists to combine.
     *
     * The mistake was not the arithmetic, it was taking the job at all. Whether an activity is open
     * to somebody is a property of the WHOLE tree evaluated for that person at a moment in time, and
     * of things outside the tree entirely - the module's visibility, the person's capabilities, their
     * groups. A privacy export discloses data held, not outcomes computed, and core's own providers
     * do exactly that: core_group exports a group name and the time it was joined, mod_choice the
     * answer and when it changed. Neither derives anything.
     *
     * So three statements, each true for every tree that can be stored:
     *
     * 1. The user's id is in N restrictions on this activity that this plugin manages.
     * 2. These rules are associated with those restrictions NOW - which is deliberately not a claim
     *    that they put the id there. The marker proves this plugin wrote the NODE, and not even
     *    that reliably: the restore's re-adoption can stamp a node a teacher wrote. Any sentence
     *    resting on authorship is falsifiable until ownership is structural.
     * 3. This export does not say whether the activity is open to the user.
     *
     * For an AI activity generated for the user, the key in its ID number is exported too, as
     * stored, because it is derived from the user's id (aiactivity_key).
     *
     * In a course context, and in the user's own context for the requests of deleted courses, the
     * data the course service keeps for the threads recorded there is asked for and written next to
     * the recorded requests (export_remote_data()).
     *
     * The rules are counted and de-duplicated by ACTION id rather than by name. Two rules of one
     * course can share a name - a course copy makes that ordinary - and de-duplicating on the name
     * collapsed two distinct restrictions into one line, leaving the reader unable to tell one from
     * four.
     *
     * @param approved_contextlist $contextlist The approved contexts to export from.
     * @return void
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        $userid = (int) $contextlist->get_user()->id;
        $subcontext = [get_string('privacy:export:activityaccess', 'local_coursedynamicrules')];

        foreach ($contextlist->get_contexts() as $context) {
            if ((int) $context->contextlevel === CONTEXT_COURSE) {
                $rows = remote_erasure::requests_of($userid, (int) $context->instanceid);
                self::export_remote_requests($context, $rows);
                self::export_remote_data($context, $userid, $rows);
                continue;
            }
            if ((int) $context->contextlevel === CONTEXT_USER) {
                if ((int) $context->instanceid === $userid) {
                    $rows = remote_erasure::orphaned_requests_of($userid);
                    self::export_remote_requests($context, $rows);
                    self::export_remote_data($context, $userid, $rows);
                }
                continue;
            }
            if ((int) $context->contextlevel !== CONTEXT_MODULE) {
                continue;
            }
            self::export_restore_notes($context, $userid);
            $holdings = owned_gate_eraser::holdings((int) $context->instanceid, $userid);
            self::export_named_restrictions($context, $userid, count($holdings['actionids'] ?? []));
            if ($holdings === null) {
                continue;
            }

            // Keyed by action id so two same-named rules stay two, and an unresolvable marker does
            // not merge with another unresolvable one. A node with no readable action id keeps its
            // own slot under a negative key for the same reason.
            $rules = [];
            $holding = 0;
            $unresolved = 0;
            foreach ($holdings['actionids'] as $actionid) {
                $holding++;
                $key = $actionid ?? --$unresolved;
                $rules[$key] = self::rule_name_behind($actionid, $holdings['courseid']);
            }
            if ($holding === 0 && $holdings['aikey'] === null) {
                continue;
            }

            $data = (object) [
                'restrictions' => $holding,
                'rules' => array_values($rules),
                'whatthismeans' => get_string('privacy:export:idheld', 'local_coursedynamicrules', $holding),
            ];
            // The ID number of an AI activity generated for the user is derived from their id, so it
            // is theirs to see - exported as stored, with what it is.
            if ($holdings['aikey'] !== null) {
                $data->activitykey = $holdings['aikey'];
                $data->activitykeyexplained = get_string('privacy:export:activitykey', 'local_coursedynamicrules');
            }
            writer::with_context($context)->export_data($subcontext, $data);
        }
    }

    /**
     * Remove the user's id from the restrictions of every approved module context.
     *
     * @param approved_contextlist $contextlist The approved contexts to erase from.
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        self::$pending = false;
        $userid = (int) $contextlist->get_user()->id;

        // One invalidation per COURSE that changed, however many of its activities did. Each one
        // bumps the course's cache revision and throws away the cached settings of the whole course,
        // so doing it per activity makes a student granted a dozen activities pay a dozen full
        // invalidations inside one request - and every other user of that course rebuild from
        // scratch as many times. The plugin's user-deletion observer already works this way.
        //
        // The finally is load-bearing, not tidiness. Batching separates a write from the
        // invalidation it owes, so anything that leaves this loop early - the encode guard in the eraser,
        // or a database error on a later module - would carry the earlier modules' invalidations
        // away with it. The column would then say the id is gone while modinfo, which is what
        // students are actually evaluated against, still lets them in: the exact failure the
        // per-write invalidation existed to prevent, reintroduced by batching it.
        $courseids = [];
        $requestcourseids = [];
        try {
            foreach ($contextlist->get_contexts() as $context) {
                if ((int) $context->contextlevel === CONTEXT_COURSE) {
                    $requestcourseids[] = (int) $context->instanceid;
                    limit_refusal::forget_user($userid, (int) $context->instanceid);
                    continue;
                }
                if ((int) $context->contextlevel === CONTEXT_USER) {
                    if ((int) $context->instanceid === $userid) {
                        $requestcourseids = array_merge($requestcourseids, self::orphaned_courses_of($userid));
                        limit_refusal::forget_user($userid);
                    }
                    continue;
                }
                $courseid = self::erase_in($context, [$userid]);
                if ($courseid !== null) {
                    $courseids[$courseid] = $courseid;
                }
            }
        } finally {
            foreach ($courseids as $courseid) {
                rebuild_course_cache($courseid, true);
            }
        }
        // Every approved course is stamped before anything is sent, so a request covering all of the
        // user's courses goes out as one user-wide erasure instead of one per course.
        self::erase_remote_requests($userid, $requestcourseids);
        self::raise_if_pending();
    }

    /**
     * Remove each listed user's id from the restrictions of the one approved module context.
     *
     * @param approved_userlist $userlist The approved users and their context.
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        self::$pending = false;
        $context = $userlist->get_context();
        if ((int) $context->contextlevel === CONTEXT_COURSE) {
            foreach ($userlist->get_userids() as $userid) {
                self::erase_remote_requests((int) $userid, [(int) $context->instanceid]);
                limit_refusal::forget_user((int) $userid, (int) $context->instanceid);
            }
            return;
        }
        if ((int) $context->contextlevel === CONTEXT_USER) {
            $userid = (int) $context->instanceid;
            if (in_array($userid, array_map('intval', $userlist->get_userids()), true)) {
                self::erase_remote_requests($userid, self::orphaned_courses_of($userid));
                limit_refusal::forget_user($userid);
            }
            return;
        }
        $courseid = self::erase_in($context, array_map('intval', $userlist->get_userids()));
        if ($courseid !== null) {
            rebuild_course_cache($courseid, true);
        }
        self::raise_if_pending();
    }

    /**
     * Remove every user id from the restrictions of the module context, when it is in scope.
     *
     * The plugin's own nodes are kept because deleting one removes a restriction, and an activity with one fewer
     * restriction is open to more people. Keeping it is NOT the same as the activity staying closed,
     * which an earlier version of this line claimed: where the node sits under a negating group it
     * lists the people kept OUT, so emptying it admits exactly them. Measured, not reasoned. That
     * consequence cannot be designed away - there, who is excluded IS the personal data, and an
     * erasure that refuses to remove it is an erasure that did not happen.
     *
     * @param \context $context The context to erase.
     * @return void
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        self::$pending = false;
        if ((int) $context->contextlevel === CONTEXT_COURSE) {
            foreach (remote_erasure::users_in_course((int) $context->instanceid) as $userid) {
                self::erase_remote_requests($userid, [(int) $context->instanceid]);
            }
            limit_refusal::forget_course((int) $context->instanceid);
            return;
        }
        if ((int) $context->contextlevel === CONTEXT_USER) {
            $userid = (int) $context->instanceid;
            self::erase_remote_requests($userid, self::orphaned_courses_of($userid));
            limit_refusal::forget_user($userid);
            return;
        }
        $courseid = self::erase_in($context, null);
        if ($courseid !== null) {
            rebuild_course_cache($courseid, true);
        }
        self::raise_if_pending();
    }

    /**
     * Export the notes of the restrictions a restore could not attribute, on one module.
     *
     * Each note says why (ambiguous, deduced or not rewritable) and when; it names no other user (CDR-PRIV-002-R2).
     *
     * @param \context $context The module context.
     * @param int $userid The user.
     * @return void
     */
    private static function export_restore_notes(\context $context, int $userid): void {
        $notes = [];
        $pending = [];
        foreach (restore_note::of_user_in_module($userid, (int) $context->instanceid) as $row) {
            if (in_array($row->reason, [pending_writes::ERASE, pending_writes::REVOKE, pending_writes::GRANT], true)) {
                $pending[] = (object) [
                    'reason' => $row->reason,
                    'explained' => get_string('privacy:export:pending:' . $row->reason, 'local_coursedynamicrules'),
                    'timecreated' => transform::datetime((int) $row->timecreated),
                ];
                continue;
            }
            $known = [restore_note::REASON_INFERRED, restore_note::REASON_TOOLARGE];
            $reason = in_array($row->reason, $known, true) ? $row->reason : restore_note::REASON_AMBIGUOUS;
            $notes[] = (object) [
                'reason' => $reason,
                'explained' => get_string('privacy:export:restorenote:' . $reason, 'local_coursedynamicrules'),
                'timecreated' => transform::datetime((int) $row->timecreated),
            ];
        }
        self::export_pending_writes($context, $pending);
        if ($notes === []) {
            return;
        }
        // The writer shortens a folder name longer than 100 characters with filelib.php functions, which
        // the tool_dataprivacy export task does not load: a long translation must not break the export.
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        writer::with_context($context)->export_data(
            [get_string('privacy:export:restorenote', 'local_coursedynamicrules')],
            (object) [
                'notes' => $notes,
                'whatthismeans' => get_string('privacy:export:restorenoteexplained', 'local_coursedynamicrules'),
            ]
        );
    }

    /**
     * Export the changes to a module's restrictions still waiting to be made for the user.
     *
     * @param \context $context The module context.
     * @param \stdClass[] $pending The changes.
     * @return void
     */
    private static function export_pending_writes(\context $context, array $pending): void {
        if ($pending === []) {
            return;
        }
        // Long translations of the folder name are shortened with filelib.php functions (export_restore_notes()).
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        writer::with_context($context)->export_data(
            [get_string('privacy:export:pending', 'local_coursedynamicrules')],
            (object) ['changes' => $pending]
        );
    }

    /**
     * Export how many restrictions naming the user on a module are not attributed to the plugin.
     *
     * @param \context $context The module context.
     * @param int $userid The user.
     * @param int $attributed How many of the restrictions naming them are exported as the plugin's.
     * @return void
     */
    private static function export_named_restrictions(\context $context, int $userid, int $attributed): void {
        $count = user_restriction_eraser::count_naming((int) $context->instanceid, $userid) - $attributed;
        if ($count <= 0) {
            return;
        }
        // Long translations of the folder name are shortened with filelib.php functions (export_restore_notes()).
        global $CFG;
        require_once($CFG->libdir . '/filelib.php');
        writer::with_context($context)->export_data(
            [get_string('privacy:export:namedrestriction', 'local_coursedynamicrules')],
            (object) [
                'restrictions' => $count,
                'whatthismeans' => get_string('privacy:export:namedrestrictionexplained', 'local_coursedynamicrules', $count),
            ]
        );
    }

    /**
     * Erase the given users (or everyone) from the restrictions of a module context.
     *
     * Only CONTEXT_MODULE is acted on; see the class docblock. Every user restriction naming them is
     * rewritten first (user_restriction_eraser), then owned_gate_eraser clears what is left of the
     * plugin's own: the AI activity key. A tree that cannot be written back is noted, never raised, so
     * the other modules are still erased.
     *
     * @param \context $context The context to erase.
     * @param int[]|null $userids The ids to remove, or null to remove every id.
     * @return int|null The course whose cache must be rebuilt, or null when nothing changed.
     */
    private static function erase_in(\context $context, ?array $userids): ?int {
        if ((int) $context->contextlevel !== CONTEXT_MODULE) {
            return null;
        }
        $cmid = (int) $context->instanceid;
        // First, and outside the lock: the key and the restriction erased below are what proves the activity
        // was generated for the person, and its text is not part of its restrictions.
        $textcourseid = null;
        try {
            $textcourseid = generated_text_eraser::erase($cmid, $userids ?? self::users_of_module($cmid));
        } catch (\moodle_exception $e) {
            // Raised at the end of the request, once everything else is erased.
            self::$textfailure = self::$textfailure ?? $e;
        }
        $courseid = null;
        $done = availability_lock::run($cmid, static function () use ($cmid, $userids, &$courseid): void {
            $courseid = self::erase_module($cmid, $userids);
        });
        if ($done) {
            return $courseid ?? $textcourseid;
        }
        if ($textcourseid !== null) {
            rebuild_course_cache($textcourseid, true);
        }
        // Not made: recorded, so it is made later, and the caller must not report it done.
        pending_writes::record($cmid, $userids ?? self::users_of_module($cmid), pending_writes::ERASE);
        mtrace('local_coursedynamicrules: course module ' . $cmid . ' is busy; its erasure is pending.');
        self::$pending = true;

        return null;
    }

    /**
     * Every user the restrictions of a module name, the plugin's AI activity key included.
     *
     * @param int $cmid The course module.
     * @return int[]
     */
    private static function users_of_module(int $cmid): array {
        return array_values(array_unique(array_merge(
            user_restriction_eraser::users_in_module($cmid),
            owned_gate_eraser::users_in_module($cmid),
            generated_text_eraser::users_of_module($cmid)
        )));
    }

    /**
     * Fail the request when a module it covers could not be erased yet.
     *
     * Core marks the request completed whatever a provider does; raising is the channel that tells the
     * data protection officer that it was not, and the erasure itself stays recorded.
     *
     * @return void
     */
    private static function raise_if_pending(): void {
        $textfailure = self::$textfailure;
        self::$textfailure = null;
        if (!self::$pending) {
            if ($textfailure !== null) {
                throw $textfailure;
            }
            return;
        }
        self::$pending = false;
        throw new \moodle_exception('erasurepending', 'local_coursedynamicrules');
    }

    /**
     * The body of erase_in(), run while holding the lock of the module.
     *
     * @param int $cmid The course module.
     * @param int[]|null $userids The ids to remove, or null to remove every id.
     * @return int|null The course whose cache must be rebuilt, or null when nothing changed.
     */
    private static function erase_module(int $cmid, ?array $userids): ?int {
        // Listed BEFORE anything is edited: the AI activity key is derived from a student id, and once the
        // restrictions are emptied nothing is left to verify it against.
        $ids = $userids ?? self::users_of_module($cmid);
        $named = user_restriction_eraser::erase($cmid, $ids);
        $owned = owned_gate_eraser::erase($cmid, $ids);
        restore_note::forget_users_in_module($cmid, $userids);
        if ($named['skipped'] !== []) {
            // The request completes, so whoever reads the task log is told what stayed. No user id is printed.
            mtrace('local_coursedynamicrules: the restrictions of course module ' . $cmid . ' were not rewritten (tree not '
                . 'encodable); remove the erased users by hand.');
        }
        // Erasing everybody must not write user ids again.
        if ($userids !== null) {
            restore_note::record($named['course'], $cmid, null, $named['skipped'], restore_note::REASON_TOOLARGE);
        }

        return $named['courseid'] ?? $owned['courseid'];
    }

    /**
     * Stamp the user's AI requests of these courses as pending erasure, then send what can be sent.
     *
     * The stamp comes first and is what keeps the request: when the service does not confirm, the
     * rows stay and the scheduled remote_erasure_task sends them again (see remote_erasure).
     *
     * @param int $userid The user.
     * @param int[] $courseids The courses whose requests are to be erased.
     * @return void
     */
    private static function erase_remote_requests(int $userid, array $courseids): void {
        if ($courseids === []) {
            return;
        }
        remote_erasure::request_erasure($userid, array_values(array_unique($courseids)));
        remote_erasure::send_pending($userid);
    }

    /**
     * The deleted courses the user still has AI requests recorded in.
     *
     * @param int $userid The user.
     * @return int[] Course ids.
     */
    private static function orphaned_courses_of(int $userid): array {
        return array_values(array_unique(array_map(
            fn(\stdClass $row): int => (int) $row->courseid,
            remote_erasure::orphaned_requests_of($userid)
        )));
    }

    /**
     * Export the AI requests the course service keeps for the user, in a course or in their own context.
     *
     * What is recorded on this site, as stored: the thread id the service gave each request (empty
     * for a request recorded by the upgrade, whose thread was never stored, or one whose answer was
     * lost), the client request id sent with it (empty before 1.8.15), the course, the rule behind it,
     * the activity it generated, when it was made, when its erasure was requested (empty when it was
     * not) and, while it is pending, how many attempts failed and when the last one did. The rule of a
     * deleted course is gone with it and reads as unknown.
     *
     * @param \context $context The course context, or the user's own context for deleted courses.
     * @param \stdClass[] $rows The requests to export.
     * @return void
     */
    private static function export_remote_requests(\context $context, array $rows): void {
        $requests = [];
        foreach ($rows as $row) {
            $requests[] = [
                'threadid' => $row->threadid === null ? '' : (string) $row->threadid,
                'clientrequestid' => (string) ($row->clientrequestid ?? ''),
                'course' => (int) $row->courseid,
                'rule' => self::rule_name_behind((int) $row->actionid, (int) $row->courseid),
                'activity' => $row->cmid === null ? null : (int) $row->cmid,
                'timecreated' => transform::datetime((int) $row->timecreated),
                'erasurerequested' => $row->erasurerequested === null ? '' : transform::datetime((int) $row->erasurerequested),
                'erasureattempts' => (int) ($row->erasureattempts ?? 0),
                'erasurefailedat' => empty($row->erasurefailedat) ? '' : transform::datetime((int) $row->erasurefailedat),
            ];
        }
        if ($requests === []) {
            return;
        }

        writer::with_context($context)->export_data(
            [get_string('privacy:export:airequests', 'local_coursedynamicrules')],
            (object) [
                'requests' => $requests,
                'whatthismeans' => get_string('privacy:export:airequestsexplained', 'local_coursedynamicrules'),
            ]
        );
    }

    /**
     * Ask the course service for what it keeps about the user's threads in a context, and write it there.
     *
     * Only the thread ids and client request ids recorded on this site for the user in that context
     * are sent; requests recorded with neither have nothing to ask for. The answer is written with plain keys, the request
     * settings stripped of secrets and identifiers (readable_settings()). When the plugin is not
     * enabled in the provider for the student's tenant, or the service cannot be asked or does not answer, the export is not
     * failed: a note saying the data could not be retrieved is written instead. Nothing is logged.
     *
     * @param \context $context The course context, or the user's own context for deleted courses.
     * @param int $userid The user.
     * @param \stdClass[] $rows The requests recorded for the user in that context.
     * @return void
     */
    private static function export_remote_data(\context $context, int $userid, array $rows): void {
        $threadids = [];
        $keys = [];
        foreach ($rows as $row) {
            if ($row->threadid !== null && $row->threadid !== '') {
                $threadids[(string) $row->threadid] = (string) $row->threadid;
            }
            if (!empty($row->clientrequestid)) {
                $keys[(string) $row->clientrequestid] = (string) $row->clientrequestid;
            }
        }
        if ($threadids === [] && $keys === []) {
            return;
        }

        $data = null;
        // On Workplace the provider keeps the state per tenant: the student's tenant decides, never the
        // tenant of whoever runs the export (an administrator or the cron user).
        if (tenant_context::is_enabled_for_user($userid)) {
            try {
                $data = \core\di::get(remote_export_client::class)
                    ->export(remote_erasure::SERVICE_ID, $userid, array_values($threadids), array_values($keys));
            } catch (\Throwable $e) {
                $data = null;
            }
        }

        $subcontext = [get_string('privacy:remotedata', 'local_coursedynamicrules')];
        if ($data === null) {
            writer::with_context($context)->export_data($subcontext, (object) [
                'note' => get_string('privacy:remotedataunavailable', 'local_coursedynamicrules'),
            ]);
            return;
        }

        writer::with_context($context)->export_data($subcontext, (object) [
            'requests' => array_map(fn($item): array => [
                'threadid' => (string) ($item['thread_id'] ?? ''),
                'type' => $item['request_type'] ?? null,
                'status' => $item['status'] ?? null,
                'settings' => self::readable_settings($item['request_config'] ?? []),
                'result' => $item['final_result'] ?? null,
                'timecreated' => $item['created_at'] ?? null,
                'timemodified' => $item['updated_at'] ?? null,
            ], self::items($data['requests'] ?? [])),
            'consumption' => array_map(fn($item): array => [
                'threadid' => (string) ($item['thread_id'] ?? ''),
                'operation' => $item['action'] ?? null,
                'step' => $item['step'] ?? null,
                'model' => $item['model_name'] ?? null,
                'inputtokens' => $item['input_tokens'] ?? null,
                'outputtokens' => $item['output_tokens'] ?? null,
                'reasoningtokens' => $item['thoughts_token_count'] ?? null,
                'cachedtokens' => $item['cached_content_token_count'] ?? null,
                'totaltokens' => $item['total_tokens'] ?? null,
                'timecreated' => $item['created_at'] ?? null,
            ], self::items($data['token_usage'] ?? [])),
            'conversations' => array_map(fn($item): array => [
                'threadid' => (string) ($item['thread_id'] ?? ''),
                'messages' => array_map(fn($message): array => [
                    'author' => $message['type'] ?? null,
                    'content' => $message['content'] ?? null,
                ], self::items($item['messages'] ?? [])),
            ], self::items($data['threads'] ?? [])),
            'whatthismeans' => get_string('privacy:remotedataexplained', 'local_coursedynamicrules'),
        ]);
    }

    /**
     * The array entries of a list the service answered, anything else dropped.
     *
     * @param mixed $list The list.
     * @return array[] Its entries that are arrays, in order.
     */
    private static function items($list): array {
        if (!is_array($list)) {
            return [];
        }
        return array_values(array_filter($list, 'is_array'));
    }

    /**
     * The request settings the service kept, without secrets or identifiers, for the export.
     *
     * The service already removes the licence key; this removes, at every level, any key naming a
     * licence, key, token, secret or password, and the site id and pseudonymised user id the
     * transport added, so the export carries nothing but what the request asked for.
     *
     * @param mixed $settings The stored request configuration.
     * @return mixed The configuration without those keys.
     */
    private static function readable_settings($settings) {
        if (!is_array($settings)) {
            return $settings;
        }
        $readable = [];
        foreach ($settings as $key => $value) {
            if (is_string($key) && self::is_hidden_setting($key)) {
                continue;
            }
            $readable[$key] = self::readable_settings($value);
        }
        return $readable;
    }

    /**
     * Whether a request setting must stay out of the export.
     *
     * @param string $key The setting name.
     * @return bool
     */
    private static function is_hidden_setting(string $key): bool {
        $key = strtolower($key);
        if (in_array($key, ['site_id', 'siteid', 'userid', 'user_id', 'id'], true)) {
            return true;
        }
        return preg_match('/licen[cs]e|key|token|secret|password/', $key) === 1;
    }

    /**
     * The name of the rule whose action owns a gate, for the export.
     *
     * Scoped to the gate's OWN course, which is load-bearing rather than defensive. A course import
     * brings activities without rules - the plugin documents that as intended - so an imported module
     * can arrive carrying a marker minted wherever it was exported from. Every action id on the site
     * comes from one table and one sequence, so that id very probably belongs to a live action of a
     * different rule in a different course. Resolving it by id alone would answer "which rule opened
     * this for you?" with the name of a rule that never did, inside the one document where an
     * invented answer is worse than no answer.
     *
     * The action id comes from the node's marker, read through the action class so the format stays
     * owned by the one class that writes it, or from the AI key that attributed an unmarked node.
     *
     * @param int|null $actionid The action that owns the node, or null when it is unreadable.
     * @param int $courseid The course the gated module belongs to.
     * @return string The rule name, or a stated substitute when no rule of this course owns the gate.
     */
    private static function rule_name_behind(?int $actionid, int $courseid): string {
        global $DB;

        if ($actionid !== null) {
            $name = $DB->get_field_sql(
                "SELECT r.name
                   FROM {local_coursedynamicrules_action} a
                   JOIN {local_coursedynamicrules_rule} r ON r.id = a.ruleid
                  WHERE a.id = :actionid AND r.courseid = :courseid",
                ['actionid' => $actionid, 'courseid' => $courseid]
            );
            if ($name !== false && $name !== null && $name !== '') {
                return (string) $name;
            }
        }

        return get_string('privacy:export:ruledeleted', 'local_coursedynamicrules');
    }
}
