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
use local_coursedynamicrules\local\owned_gate_eraser;
use local_coursedynamicrules\local\provider_dependency;
use local_coursedynamicrules\local\remote_erasure;
use local_coursedynamicrules\local\remote_export_client;
use local_coursedynamicrules\local\restore_note;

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
 * A node this plugin wrote is a user-type restriction stamped with an identity-bearing marker
 * (enableactivity_action::marker_prefix()). A node a teacher wrote through "Restrict access" is
 * byte-for-byte the same thing WITHOUT that marker. So the rule this class follows, in both
 * directions, is: claim the marked nodes, claim nothing else.
 *
 * With one exception, and it rests on proof rather than on shape. An AI-generated activity carries
 * its key in the ID number, which saving the module settings keeps and which nobody can forge
 * without the site identifier. When the key verifies against one of the course's AI actions and one
 * student, the module was generated for that student, and the single unmarked user node listing
 * exactly that student - the shape the action writes - is the action's node even after its marker
 * was lost. owned_gate_eraser holds both rules, and the user_deleted observer uses it too, so an
 * ordinary account deletion and a data-subject request clean the same nodes.
 *
 * That rule is not conservatism for its own sake - it is what keeps the plugin from lying. Core
 * gives a provider no way to report a partial deletion: delete_data_for_user() returns nothing,
 * \core_privacy\manager discards what it is given, and tool_dataprivacy marks the request DELETED
 * and mails the data subject "your data was deleted" regardless (process_data_request_task.php:152,
 * :216). Throwing does not change that; it only emails the DPO. The contextlist this class returns
 * IS the attestation. So it must contain only contexts this class can actually clean - and it must
 * then clean every one of them.
 *
 * One case breaks that, and it is reported rather than hidden. When an AI key verifies but TWO
 * unmarked nodes list exactly the student, nothing says which one the action wrote. The module is in
 * the contextlist, because the key itself is the student's data; the erasure edits nothing on it and
 * throws once the other contexts are done, so the DPO is mailed the module ids for a manual cleanup.
 * The data subject is still told the request completed - that is tool_dataprivacy's behaviour, and
 * the exception is the only channel there is.
 *
 * The other direction is just as load-bearing. Claiming an unmarked node would mean erasing, inside
 * a request approved for THIS component, a restriction some teacher wrote for their own reasons -
 * and doing it in a way nobody can undo.
 *
 * ERASURE REMOVES THE ID AND KEEPS THE NODE
 *
 * The availability tree is AND-combined: a node that disappears stops restricting anything. Delete
 * the node and the activity a rule had opened for one student opens for the entire course. Removing
 * the id is what the request asks for; removing the node is the opposite of it. The rewrite edits
 * the decoded JSON in place rather than going through \core_availability\tree::save(), because
 * save() re-serialises every sibling node from its own condition class and would drop the very
 * marker this class depends on.
 *
 * ONLY CONTEXT_MODULE IS ACTED ON
 *
 * The action attaches a gate to an activity, never to a section, so a node of ours never reaches
 * course_sections.availability. Context expiry hands this class course and category contexts too;
 * ignoring them is correct rather than a gap, because the module contexts underneath are flagged
 * separately and processed child-first (tool_dataprivacy\expired_contexts_manager, ORDER BY
 * ctx.path DESC).
 *
 * WHAT REMAINS UNCLAIMABLE, STATED RATHER THAN HIDDEN
 *
 * Three kinds of id written by this plugin cannot be attributed to it, and this class does not
 * pretend otherwise:
 *
 * 1. Nodes written by createaiactivity_action before it began marking them, on an activity that
 *    carries no key either. That action records the module it creates in no params and no table, so
 *    such a node is indistinguishable from a teacher's restriction. Activities generated since carry
 *    the marker and the key; one that is marked but unkeyed receives its key the next time its rule
 *    fires for that student.
 * 2. A node of an enable-activity action whose marker somebody destroyed by saving the module's
 *    settings form - ANY save of it, not only one that touches restrictions. For an AI-generated
 *    activity the key covers this case, unless the same save also changed or cleared the ID number,
 *    which the form allows. Measured on the reference site on
 *    2026-09-17: changing an activity's name and saving destroyed the marker, because the form
 *    writes the JSON the browser's availability editor rebuilt from its own model rather than
 *    the stored tree (documented at enableactivity_action::MARKER_KEY). This is the reason the
 *    unmarked set grows with ordinary use rather than staying an edge case: 12 of the 19 user
 *    restrictions on that site carried no marker that day.
 * 3. A marker a RESTORE stripped from an enable-activity node. Core re-encodes a module's whole
 *    tree through each condition's save() whenever any sibling changed, and availability_user::save()
 *    emits only {type, userids}. Since CDR-PRIV-002-R1 the backup records, for every node this plugin
 *    wrote, the module, the action and a fingerprint of the action and the ids the node lists
 *    (gate_fingerprint). The restore gives the marker back, as written rather than adopted, to the
 *    single node of the restored module that matches it - enable-activity and AI alike, on this site
 *    or another one - and rewrites an AI activity's key for the restored action on this site. Since
 *    CDR-PRIV-002-R2 the fingerprint (version 2) also covers the node's position in the tree and a
 *    summary of the conditions beside it, so a teacher's restriction listing exactly the same
 *    students no longer matches it. A backup carrying only version 1 (1.8.13, 1.8.14) still matches
 *    on the action and the ids, and two identical matching nodes are ambiguous: neither is marked,
 *    and the restore log says so. What follows applies to those, and to backups made before the
 *    fingerprint existed: an AI-generated activity is still re-marked from its key when it verifies,
 *    and an enable-activity node is only re-adopted. For a backup made before the fingerprint, an
 *    adhoc task then reconciles once (restore_reconciliation): a node is marked as written only when
 *    it is the one candidate of its module in the shape apply_availability() writes and exactly one
 *    restored action lists the module. Whatever stays ambiguous or deduced is recorded per user in
 *    local_coursedynamicrules_restnote (restore_note); that module context is in the user's
 *    contextlist, the export says the activity holds their id in a restriction that could not be
 *    attributed, without anyone else's id, and an erasure removes the note but, by design, not the
 *    id from a restriction this class cannot prove it wrote.
 *
 *    One case the reconciliation cannot get right, stated rather than hidden: with an active rule,
 *    when a teacher deleted the plugin's gate by hand and the restore deduced the teacher's own
 *    restriction - hidden when not met, directly under an AND root, listing only active students of
 *    the course - a backup made before 1.8.13 holds nothing that tells the two apart, and the
 *    reconciliation can attribute the teacher's restriction to the plugin. A restriction listing
 *    anyone else is never attributed. Trees of more than gate_fingerprint::MAX_TREE_NODES nodes get no
 *    fingerprint in the backup; their restore leaves the restriction deduced and noted, never claimed.
 *
 *    A re-adopted marker is not attributable either, and this class refuses it. The re-adoption
 *    claims the tree's single unmarked user node, which on a module the action still lists but whose
 *    own gate a teacher has since replaced is the TEACHER'S restriction: measured on this tree, a
 *    teacher's list of two students came back with one after an erasure approved for this component.
 *    The engine still needs that marker - apply_availability() matches on it alone, so an unmarked
 *    gate reads as no gate and a second, empty one gets appended, hiding the activity from everybody
 *    - so the re-adoption writes it and additionally records that it was deduced
 *    (enableactivity_action::MARKER_ADOPTED_KEY), and owned_user_nodes() skips anything carrying it.
 *    The engine may act on a deduction; nothing that attests to a regulator may. The cost is stated
 *    rather than hidden: a gate this plugin really did write, whose marker a restore stripped, is no
 *    longer exported or erased. Nodes re-adopted by releases 1.8.4 and 1.8.5, which recorded no such
 *    flag, are indistinguishable from written ones and remain claimable.
 *
 * None of the three can be closed by a better provider: the adopted enable-activity node, in
 * particular, stays outside the export and the erasure, although an ordinary account deletion still
 * clears it through the user_deleted observer. All three close the same way: by owning a
 * condition type of our own, so that ownership is structural instead of a property some other
 * component is free to drop. That is what the availability_coursedynamicrules plugin does. Until it
 * lands they are recorded here and in CHANGES.md, because a gap a reader can see is a different
 * thing from one the registry now hides behind a compliance tick.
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
        // site_id, timezone and site_url are not set by this plugin at all: aiprovider_datacurso's
        // shared transport adds them to every POST body (datacurso_api_base::send_request()). They
        // are declared here anyway, because they leave the site in requests this plugin makes, and
        // their strings say who adds them. That plugin declares them as its own location as well.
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

        $collection->add_external_location_link(
            'datacurso_ai',
            [
                'client_request_id' => 'privacy:metadata:datacurso_ai:client_request_id',
                'instructions' => 'privacy:metadata:datacurso_ai:instructions',
                'lang' => 'privacy:metadata:datacurso_ai:lang',
                'site_id' => 'privacy:metadata:datacurso_ai:site_id',
                'site_url' => 'privacy:metadata:datacurso_ai:site_url',
                'timezone' => 'privacy:metadata:datacurso_ai:timezone',
                'userid' => 'privacy:metadata:datacurso_ai:userid',
            ],
            'privacy:metadata:datacurso_ai'
        );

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
     * The module contexts whose gate - a node this plugin owns - lists the user, or whose ID number
     * is the user's AI activity key.
     *
     * The search is owned_gate_eraser::modules_holding(), which the user_deleted observer shares: it
     * narrows on the marker and decides on the decoded tree, and finds AI activities through their
     * key so a lost marker does not hide them.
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

        // The modules whose restriction a restore could not attribute, noted for the user (CDR-PRIV-002-R2).
        $cmids = array_values(array_unique(array_merge(
            owned_gate_eraser::modules_holding($userid),
            restore_note::modules_of($userid)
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
     * The users this plugin's own gates on a module list, and the student its AI key names.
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
     * Remove the user's id from this plugin's gates in every approved module context.
     *
     * @param approved_contextlist $contextlist The approved contexts to erase from.
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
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
        $ambiguous = [];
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
                if ((int) $context->contextlevel === CONTEXT_MODULE) {
                    restore_note::forget_users_in_module((int) $context->instanceid, [$userid]);
                }
                $result = self::erase_in($context, [$userid]);
                if ($result['courseid'] !== null) {
                    $courseids[$result['courseid']] = $result['courseid'];
                }
                if ($result['ambiguous']) {
                    $ambiguous[] = (int) $context->instanceid;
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
        self::report_ambiguous($ambiguous);
    }

    /**
     * Remove each listed user's id from this plugin's gates in the one approved module context.
     *
     * @param approved_userlist $userlist The approved users and their context.
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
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
        if ((int) $context->contextlevel === CONTEXT_MODULE) {
            restore_note::forget_users_in_module((int) $context->instanceid, array_map('intval', $userlist->get_userids()));
        }
        $result = self::erase_in($userlist->get_context(), array_map('intval', $userlist->get_userids()));
        if ($result['courseid'] !== null) {
            rebuild_course_cache($result['courseid'], true);
        }
        self::report_ambiguous($result['ambiguous'] ? [(int) $userlist->get_context()->instanceid] : []);
    }

    /**
     * Empty this plugin's gates in the module context, keeping the nodes themselves.
     *
     * The nodes are kept because deleting one removes a restriction, and an activity with one fewer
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
        if ((int) $context->contextlevel === CONTEXT_MODULE) {
            restore_note::forget_users_in_module((int) $context->instanceid, null);
        }
        $result = self::erase_in($context, null);
        if ($result['courseid'] !== null) {
            rebuild_course_cache($result['courseid'], true);
        }
        self::report_ambiguous($result['ambiguous'] ? [(int) $context->instanceid] : []);
    }

    /**
     * Export the notes of the restrictions a restore could not attribute, on one module.
     *
     * Each note says why (ambiguous or deduced) and when; it names no other user (CDR-PRIV-002-R2).
     *
     * @param \context $context The module context.
     * @param int $userid The user.
     * @return void
     */
    private static function export_restore_notes(\context $context, int $userid): void {
        $notes = [];
        foreach (restore_note::of_user_in_module($userid, (int) $context->instanceid) as $row) {
            $inferred = $row->reason === restore_note::REASON_INFERRED;
            $notes[] = (object) [
                'reason' => $inferred ? restore_note::REASON_INFERRED : restore_note::REASON_AMBIGUOUS,
                'explained' => get_string(
                    $inferred ? 'privacy:export:restorenote:inferred' : 'privacy:export:restorenote:ambiguous',
                    'local_coursedynamicrules'
                ),
                'timecreated' => transform::datetime((int) $row->timecreated),
            ];
        }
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
     * Erase the given users (or everyone) from this plugin's gates in a module context.
     *
     * Only CONTEXT_MODULE is acted on; see the class docblock. The erasure itself is
     * owned_gate_eraser::erase(), which the user_deleted observer shares.
     *
     * @param \context $context The context to erase.
     * @param int[]|null $userids The ids to remove, or null to remove every id.
     * @return array ['courseid' => int|null, 'ambiguous' => bool], as owned_gate_eraser::erase().
     */
    private static function erase_in(\context $context, ?array $userids): array {
        if ((int) $context->contextlevel !== CONTEXT_MODULE) {
            return ['courseid' => null, 'ambiguous' => false];
        }

        return owned_gate_eraser::erase((int) $context->instanceid, $userids);
    }

    /**
     * Report the AI activities an erasure left alone because the node to edit was ambiguous.
     *
     * The key proves the module was generated for the user, so the context is in the contextlist;
     * but two unmarked nodes list exactly that user and nothing says which one the action wrote.
     * Guessing could rewrite a teacher's restriction, so nothing on the module was edited. Raising is
     * the only channel core offers: the exception is caught per component and mailed to the data
     * protection officers (tool_dataprivacy\manager_observer). It is raised after every other context
     * was erased and its course invalidated, so one ambiguous module does not block the rest.
     *
     * @param int[] $cmids The modules left alone.
     * @return void
     * @throws \coding_exception When there is at least one.
     */
    private static function report_ambiguous(array $cmids): void {
        if ($cmids === []) {
            return;
        }
        throw new \coding_exception(
            'local_coursedynamicrules: ambiguous AI activity restriction left unedited, manual cleanup required',
            'course module(s) ' . implode(', ', $cmids) . ': more than one unmarked user restriction lists exactly '
                . 'the user the activity key names'
        );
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
     * enabled in the provider, or the service cannot be asked or does not answer, the export is not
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
        if (provider_dependency::is_enabled()) {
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
