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

/**
 * Restore plugin for local_coursedynamicrules.
 *
 * @package    local_coursedynamicrules
 * @copyright  2025 Wilber Narvaez <https://datacurso.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
/**
 * Defines course-level restore structure and processing for coursedynamicrules local plugin.
 *
 * @package   local_coursedynamicrules
 */
class restore_local_coursedynamicrules_plugin extends restore_local_plugin {
    /** @var array<int, string> Source role id => source role shortname, from the backup file. */
    protected $notificationroleshortnames = [];

    /** @var bool Whether the module step emptied the ids of its module. */
    protected $emptiedmodule = false;

    /** @var \stdClass[] The gates the backup recorded (cmid, actionid, fingerprint, fingerprint2), in file order. */
    protected $gates = [];

    /**
     * Define plugin structure
     *
     * @return restore_path_element[]
     */
    protected function define_course_plugin_structure() {
        return [
            new restore_path_element(
                'local_coursedynamicrules_rule',
                $this->get_pathfor('/coursedynamicrules_rules/coursedynamicrules_rule')
            ),
            new restore_path_element(
                'local_coursedynamicrules_condition',
                $this->get_pathfor(
                    '/coursedynamicrules_rules/coursedynamicrules_rule/coursedynamicrules_conditions/coursedynamicrules_condition'
                )
            ),
            new restore_path_element(
                'local_coursedynamicrules_action',
                $this->get_pathfor(
                    '/coursedynamicrules_rules/coursedynamicrules_rule/coursedynamicrules_actions/coursedynamicrules_action'
                )
            ),
            new restore_path_element(
                'local_coursedynamicrules_notificationrole',
                $this->get_pathfor('/coursedynamicrules_notificationroles/coursedynamicrules_notificationrole')
            ),
            new restore_path_element(
                'local_coursedynamicrules_gate',
                $this->get_pathfor('/coursedynamicrules_gates/coursedynamicrules_gate')
            ),

            // Legacy element names, from backups made before these elements were prefixed to avoid
            // a course backup naming collision with another local plugin. Kept so an archive created
            // before the rename still restores its data; each delegates to the same processing as
            // its current-name counterpart above.
            new restore_path_element(
                'local_coursedynamicrules_rule_legacy',
                $this->get_pathfor('/rules/rule')
            ),
            new restore_path_element(
                'local_coursedynamicrules_condition_legacy',
                $this->get_pathfor('/rules/rule/conditions/condition')
            ),
            new restore_path_element(
                'local_coursedynamicrules_action_legacy',
                $this->get_pathfor('/rules/rule/actions/action')
            ),
            new restore_path_element(
                'local_coursedynamicrules_notificationrole_legacy',
                $this->get_pathfor('/notificationroles/notificationrole')
            ),
        ];
    }


    /**
     * Connect to the restore of one module, so a restore without the course pass is cleaned too.
     *
     * The plugin writes no module data in a backup; the path only makes core call the methods below.
     *
     * @return restore_path_element[]
     */
    protected function define_module_plugin_structure() {
        return [
            new restore_path_element(
                'local_coursedynamicrules_module',
                $this->get_pathfor('/coursedynamicrules_module')
            ),
        ];
    }

    /**
     * Never called: see define_module_plugin_structure().
     *
     * @param array $data
     * @return void
     */
    public function process_local_coursedynamicrules_module($data) {
    }

    /**
     * Empty the ids of a module restored from another site without the course pass of this plugin.
     *
     * That is a single activity, or a merge into an existing course. It runs as soon as the module is
     * created, before core re-encodes its restrictions and can drop the marker. Where the course pass
     * runs, it must find the ids still there to match the gates the backup recorded. Ids of this site
     * are left: they stand for the same people, and no restored rule would write them again.
     *
     * @return void
     */
    public function after_execute_module() {
        if ($this->task->is_samesite() || $this->has_course_pass()) {
            return;
        }
        $this->emptiedmodule = \local_coursedynamicrules\local\restored_id_cleaner::empty_restrictions(
            (int) $this->task->get_moduleid(),
            (int) $this->task->get_courseid(),
            true
        );
    }

    /**
     * Once the module is complete, drop the AI key derived from a source student and refresh the course.
     *
     * @return void
     */
    public function after_restore_module() {
        if (!$this->emptiedmodule) {
            return;
        }
        \local_coursedynamicrules\local\restored_id_cleaner::clear_ai_key((int) $this->task->get_moduleid());
        rebuild_course_cache((int) $this->task->get_courseid(), true);
    }

    /**
     * Whether this restore also restores the course settings, which runs after_restore_course().
     *
     * @return bool
     */
    protected function has_course_pass(): bool {
        if ($this->task->get_info()->type !== backup::TYPE_1COURSE) {
            return false;
        }
        if ($this->task->get_target() == backup::TARGET_NEW_COURSE) {
            return true;
        }

        return $this->task->setting_exists('overwrite_conf') && (bool) $this->task->get_setting_value('overwrite_conf');
    }

    /**
     * Record a notification role reference exported by the backup.
     *
     * Only remembers what the source site called the role; resolving it against this site happens
     * later, in the after-restore pass, once core's own role mapping is available to be preferred.
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_notificationrole($data) {
        $data = (object) $data;

        $roleid = (int) ($data->roleid ?? 0);
        $shortname = (string) ($data->shortname ?? '');

        if ($roleid > 0 && $shortname !== '') {
            $this->notificationroleshortnames[$roleid] = $shortname;
        }
    }

    /**
     * Record a gate the backup says this plugin wrote.
     *
     * Only remembered here: the module and the action are mapped in the after-restore pass, once both
     * exist and core has finished re-encoding the availability trees.
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_gate($data) {
        $data = (object) $data;

        $cmid = (int) ($data->cmid ?? 0);
        $actionid = (int) ($data->actionid ?? 0);
        $fingerprint = (string) ($data->fingerprint ?? '');
        // Version 2 (CDR-PRIV-002-R2); a backup made by 1.8.13 or 1.8.14 carries only version 1. Anything
        // but a SHA-256 hex digest is ignored, and the gate is matched on version 1 (internal security
        // review, 2026-11-20).
        $fingerprint2 = (string) ($data->fingerprint2 ?? '');
        if (preg_match('/^[0-9a-f]{64}$/', $fingerprint2) !== 1) {
            $fingerprint2 = '';
        }
        if ($cmid > 0 && $actionid > 0 && ($fingerprint !== '' || $fingerprint2 !== '')) {
            $this->gates[] = (object) [
                'cmid' => $cmid,
                'actionid' => $actionid,
                'fingerprint' => $fingerprint,
                'fingerprint2' => $fingerprint2,
            ];
        }
    }

    /**
     * Legacy path element: same processing as {@see self::process_local_coursedynamicrules_notificationrole()}.
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_notificationrole_legacy($data) {
        $this->process_local_coursedynamicrules_notificationrole($data);
    }

    /**
     * Process rule element
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_rule($data) {
        global $DB;

        $data = (object)$data;

        $record = new \stdClass();
        $record->courseid = $this->task->get_courseid();
        $record->name = $data->name ?? null;
        $record->description = $data->description ?? null;
        $record->active = $data->active ?? 0;
        $record->lastexecutiontime = $data->lastexecutiontime ?? null;
        $record->timecreated = $data->timecreated ?? time();
        $record->timemodified = $data->timemodified ?? time();

        // The activation lock travels with the rule, or restore becomes its back door: without
        // this, "edit a locked rule" is just "import the course and edit the copy". An archive
        // with no stamp (made before the lock existed) but active gets one by the same axiom the
        // 2026083002 upgrade applies to the installed base - active means it WAS activated.
        // Inactive unstamped rules restore unlocked, same grandfathering as the upgrade.
        $record->timeactivated = (int) ($data->timeactivated ?? 0) ?: null;
        if (!empty($record->active) && $record->timeactivated === null) {
            // Truthiness on purpose: zeros in the archive's time columns are skipped, never
            // copied - a stamp of literally 0 would fork the sealed predicate.
            $record->timeactivated = $record->timemodified ?: ($record->timecreated ?: time());
        }

        $newruleid = $DB->insert_record('local_coursedynamicrules_rule', $record);
        $this->set_mapping('local_coursedynamicrules_rule', $data->id, $newruleid, false);
    }

    /**
     * Legacy path element: same processing as {@see self::process_local_coursedynamicrules_rule()}.
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_rule_legacy($data) {
        $this->process_local_coursedynamicrules_rule($data);
    }

    /**
     * Process condition element
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_condition($data) {
        global $DB;

        $data = (object)$data;

        $record = new \stdClass();
        $record->ruleid = $this->get_mappingid('local_coursedynamicrules_rule', $data->ruleid);
        $record->name = $data->name ?? null;
        $record->conditiontype = $data->conditiontype ?? null;
        $record->eventname = $data->eventname ?? null;
        $record->params = $this->remap_condition_params($data->params ?? '');
        $record->lastexecutiontime = $data->lastexecutiontime ?? null;

        $newconditionid = $DB->insert_record('local_coursedynamicrules_condition', $record);
        $this->set_mapping('local_coursedynamicrules_condition', $data->id, $newconditionid, false);
    }

    /**
     * Legacy path element: same processing as {@see self::process_local_coursedynamicrules_condition()}.
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_condition_legacy($data) {
        $this->process_local_coursedynamicrules_condition($data);
    }

    /**
     * Process action element
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_action($data) {
        global $DB;

        $data = (object)$data;

        $record = new \stdClass();
        $record->ruleid = $this->get_mappingid('local_coursedynamicrules_rule', $data->ruleid);
        $record->name = $data->name ?? null;
        $record->actiontype = $data->actiontype ?? null;
        $record->params = $this->remap_action_params($data->params ?? '');
        $record->lastexecutiontime = $data->lastexecutiontime ?? null;

        $newactionid = $DB->insert_record('local_coursedynamicrules_action', $record);
        $this->set_mapping('local_coursedynamicrules_action', $data->id, $newactionid, false);
    }

    /**
     * Legacy path element: same processing as {@see self::process_local_coursedynamicrules_action()}.
     *
     * @param array $data
     *
     * @return void
     */
    public function process_local_coursedynamicrules_action_legacy($data) {
        $this->process_local_coursedynamicrules_action($data);
    }

    /**
     * Remap params for conditions.
     *
     * @param string $paramsjson
     * @return string
     */
    protected function remap_condition_params(string $paramsjson): string {
        $params = json_decode($paramsjson);
        if (!$params) {
            return $paramsjson;
        }

        if (isset($params->cmid)) {
            $mappedcmid = $this->get_mapped_cmid($params->cmid);
            // Keep original id if mapping is not available to avoid losing the condition definition.
            $params->cmid = $mappedcmid ?? $params->cmid;
        }

        if (!empty($params->gradeitemsconditions)) {
            $params->gradeitemsconditions = $this->remap_gradeitemsconditions($params->gradeitemsconditions);
        }

        return json_encode($params);
    }

    /**
     * Remap params for actions.
     *
     * @param string $paramsjson
     * @return string
     */
    protected function remap_action_params(string $paramsjson): string {
        $params = json_decode($paramsjson);
        if (!$params) {
            return $paramsjson;
        }

        if (!empty($params->coursemodules)) {
            $params->coursemodules = $this->remap_coursemodules($params->coursemodules);
        }

        if (!empty($params->beforemod)) {
            $mappedbeforemod = $this->get_mapped_cmid($params->beforemod);
            $params->beforemod = $mappedbeforemod ?? $params->beforemod;
        }

        if (isset($params->cmid)) {
            $mappedcmid = $this->get_mapped_cmid($params->cmid);
            $params->cmid = $mappedcmid ?? $params->cmid;
        }

        return json_encode($params);
    }

    /**
     * Remap grade item conditions to the new course ids.
     *
     * @param array|object $gradeitemsconditions
     * @return array
     */
    protected function remap_gradeitemsconditions($gradeitemsconditions): array {
        $remapped = [];
        foreach ((array)$gradeitemsconditions as $key => $gradeitemcondition) {
            $condition = (object)$gradeitemcondition;
            $oldgradeitemid = $condition->gradeitem ?? null;
            $newgradeitemid = $oldgradeitemid ? $this->get_mappingid('grade_item', $oldgradeitemid) : null;

            if ($newgradeitemid) {
                $condition->gradeitem = $newgradeitemid;
                $key = preg_replace('/_(\d+)$/', '_' . $newgradeitemid, (string)$key);
            }

            $remapped[$key] = $condition;
        }

        return $remapped;
    }

    /**
     * Remap course module references stored in params.
     *
     * @param array|object $coursemodules
     * @return array
     */
    protected function remap_coursemodules($coursemodules): array {
        $remapped = [];
        foreach ((array)$coursemodules as $coursemodule) {
            $coursemodule = (object)$coursemodule;
            $oldcmid = $coursemodule->id ?? null;
            $newcmid = $this->get_mapped_cmid($oldcmid);

            // If there is no mapping, keep the old id so the record is not lost.
            $coursemodule->id = $newcmid ?? $oldcmid;
            $remapped[] = $coursemodule;
        }

        return $remapped;
    }

    /**
     * Returns the new course module mapping.
     *
     * @param int|null $cmid
     * @return int|null
     */
    protected function get_mapped_cmid($cmid): ?int {
        if (empty($cmid)) {
            return null;
        }

        $newcmid = $this->get_mappingid('course_module', $cmid);

        return $newcmid ? (int)$newcmid : null;
    }

    /**
     * Final pass to remap any lingering ids once all mappings are available.
     *
     * @return void
     */
    public function after_restore_course() {
        $this->remap_persisted_params();
        $this->remap_notification_roles();
        $this->remap_ownership_markers();
        $this->reattribute_recorded_gates();
        $this->readopt_stripped_markers();
        $this->queue_reconciliation();
        $this->rekey_generated_ai_activities();
        $this->drop_foreign_gate_ids();
        $this->report_restored_components();
    }

    /**
     * Give the marker back to every gate the backup recorded, on the node its fingerprint matches.
     *
     * Runs after remap_ownership_markers() and BEFORE readopt_stripped_markers(): a node this pass
     * marks is written by the plugin as far as the privacy provider is concerned (mark_node(), not
     * adopted), and the re-adoption then finds its action's marker already there and leaves it alone.
     *
     * Each gate names the source module and action, mapped here onto the ones this restore created
     * (the course module mapping only holds modules of this restore, so another course's activity is
     * never touched). On that module the one node whose fingerprint matches is marked for the restored
     * action. When the action creates AI activities and the node lists exactly one student, the module's
     * key is rewritten for the restored action on THIS site too: the key is an HMAC keyed with the site
     * identifier, so on another site the copied key verifies nothing (CDR-PRIV-002-R1).
     *
     * The version 2 fingerprint also covers the node's position and its siblings, so a teacher's copy
     * listing the same students no longer matches (CDR-PRIV-002-R2); a backup that carries only version
     * 1 is matched on it as before. Two or more matching nodes are ambiguous: none is marked, they keep
     * whatever the re-adoption decides, the count goes to the restore log and every user they list gets
     * a durable note (restore_note). A backup made before gates were recorded has none; its deduced
     * markers are reconciled once by an adhoc task (queue_reconciliation()).
     *
     * @return void
     */
    protected function reattribute_recorded_gates(): void {
        global $DB;

        $courseid = $this->task->get_courseid();
        $remarked = 0;
        $ambiguous = 0;
        // Grouped by module and action, so each tree is read, hashed and written once.
        $recorded = [];
        foreach ($this->gates as $gate) {
            $newcmid = $this->get_mapped_cmid($gate->cmid);
            $newactionid = (int) $this->get_mappingid('local_coursedynamicrules_action', $gate->actionid);
            if ($newcmid === null || $newactionid <= 0) {
                continue;
            }
            $recorded[$newcmid][(int) $gate->actionid . ':' . $newactionid][] = [
                (string) $gate->fingerprint,
                (string) ($gate->fingerprint2 ?? ''),
            ];
        }
        foreach ($recorded as $newcmid => $actions) {
            $cm = $DB->get_record('course_modules', ['id' => $newcmid, 'course' => $courseid], 'id, idnumber, availability');
            $root = $cm ? json_decode((string) $cm->availability) : null;
            if (!$root instanceof \stdClass) {
                continue;
            }

            $marked = false;
            foreach ($actions as $key => $gates) {
                [$sourceactionid, $newactionid] = array_map('intval', explode(':', $key));
                $matched = \local_coursedynamicrules\local\gate_fingerprint::matching_nodes_of(
                    $root,
                    $sourceactionid,
                    $newactionid,
                    $gates
                );
                foreach ($matched as $nodes) {
                    if (count($nodes) > 1) {
                        $ambiguous++;
                        foreach ($nodes as $node) {
                            \local_coursedynamicrules\local\restore_note::record(
                                (int) $courseid,
                                (int) $cm->id,
                                $newactionid,
                                \local_coursedynamicrules\local\owned_gate_eraser::userids_of($node),
                                \local_coursedynamicrules\local\restore_note::REASON_AMBIGUOUS
                            );
                        }
                        continue;
                    }
                    if (count($nodes) === 0) {
                        continue;
                    }

                    \local_coursedynamicrules\action\enableactivity\enableactivity_action::mark_node($nodes[0], $newactionid);
                    $marked = true;
                    $this->rekey_reattributed_ai_activity($cm, $newactionid, $nodes[0]);
                }
            }

            $encoded = $marked ? json_encode($root) : false;
            if (is_string($encoded) && $encoded !== $cm->availability) {
                $DB->set_field('course_modules', 'availability', $encoded, ['id' => $cm->id]);
                $remarked++;
            }
        }

        if ($ambiguous > 0) {
            $this->task->log(
                'local_coursedynamicrules: ' . $ambiguous . ' restored access restriction(s) recorded by the backup '
                . 'matched more than one identical restriction on their activity, so none of them was attributed '
                . 'to the plugin. They are excluded from privacy exports and erasures and need a manual check.',
                backup::LOG_WARNING
            );
        }
        if ($remarked > 0) {
            rebuild_course_cache($courseid, true);
        }
    }

    /**
     * Write the restored action's key on an AI activity whose gate the backup's fingerprint matched.
     *
     * Only an ID number that already is a key of this plugin is rewritten, never one a teacher set,
     * and only when the node names exactly one student, the shape the AI action writes.
     *
     * @param \stdClass $cm The restored module row (id, idnumber, availability).
     * @param int $actionid The restored action.
     * @param \stdClass $node The node just marked for it.
     * @return void
     */
    protected function rekey_reattributed_ai_activity(\stdClass $cm, int $actionid, \stdClass $node): void {
        global $DB;

        if (strpos((string) $cm->idnumber, \local_coursedynamicrules\local\aiactivity_key::PREFIX) !== 0) {
            return;
        }
        if ($DB->get_field('local_coursedynamicrules_action', 'actiontype', ['id' => $actionid]) !== 'createaiactivity') {
            return;
        }
        $userids = \local_coursedynamicrules\local\owned_gate_eraser::userids_of($node);
        if (count($userids) !== 1) {
            return;
        }
        $key = \local_coursedynamicrules\local\aiactivity_key::for_action_user($actionid, $userids[0]);
        if ($key !== $cm->idnumber) {
            \local_coursedynamicrules\action\createaiactivity\createaiactivity_action::set_generated_module_key(
                (int) $cm->id,
                $key
            );
        }
    }

    /**
     * Rewrite the idempotency key of the restored AI activities onto the restored actions.
     *
     * An AI-generated activity carries in its ID number a key derived from its action and student
     * (\local_coursedynamicrules\local\aiactivity_key). The restored action holds a new id, so the
     * key restored verbatim names the source action, and the restored rule would generate the
     * student's activity again. Each restored module with a key is matched against the restored
     * createaiactivity actions and the students its restriction lists, and rewritten when one of
     * them reproduces the key.
     *
     * The key is an HMAC keyed with the site identifier. Restored on another site it matches nothing
     * and is left as it is; the restored action then recognises the activity by its ownership marker
     * (remapped above), and only if that marker was lost too is the activity generated once more.
     *
     * A key that matches also proves who the module belongs to, so it gives back the marker core
     * strips when it re-encodes a tree with a changed sibling condition (CDR-PRIV-002). When no node
     * carries the restored action's marker and exactly one unmarked user node lists exactly the
     * student - the shape the action writes - that node is marked again with mark_node(), WITHOUT the
     * adopted flag: the attribution is verified, not deduced as readopt_stripped_markers() does, so
     * the privacy provider may act on it. Two such nodes are ambiguous and left unmarked; the
     * provider still finds the module through its key and reports it instead of guessing.
     *
     * @return void
     */
    protected function rekey_generated_ai_activities(): void {
        global $DB;

        $actionidmap = [];
        foreach ($this->get_restored_action_id_map() as $oldactionid => $newactionid) {
            $type = $DB->get_field('local_coursedynamicrules_action', 'actiontype', ['id' => $newactionid]);
            if ($type === 'createaiactivity') {
                $actionidmap[$oldactionid] = $newactionid;
            }
        }
        // Only the modules THIS restore created, for the reason given in remap_ownership_markers().
        $restoredcmids = $this->get_restored_course_module_ids();
        if (empty($actionidmap) || empty($restoredcmids)) {
            return;
        }

        [$insql, $inparams] = $DB->get_in_or_equal($restoredcmids, SQL_PARAMS_NAMED, 'cm');
        $modules = $DB->get_records_select(
            'course_modules',
            "id $insql AND course = :courseid AND " . $DB->sql_like('idnumber', ':prefix') . ' AND availability IS NOT NULL',
            $inparams + [
                'courseid' => $this->task->get_courseid(),
                'prefix' => $DB->sql_like_escape(\local_coursedynamicrules\local\aiactivity_key::PREFIX) . '%',
            ],
            '',
            'id, idnumber, availability'
        );

        $remarked = false;
        foreach ($modules as $module) {
            $tree = json_decode((string) $module->availability);
            if (!$tree instanceof \stdClass) {
                continue;
            }
            $match = \local_coursedynamicrules\local\aiactivity_key::attribution(
                (string) $module->idnumber,
                array_keys($actionidmap),
                \local_coursedynamicrules\local\aiactivity_key::user_ids_in_tree($tree)
            );
            if ($match === null) {
                continue;
            }
            [$oldactionid, $userid] = $match;
            $newactionid = (int) $actionidmap[$oldactionid];
            $newkey = \local_coursedynamicrules\local\aiactivity_key::for_action_user($newactionid, $userid);
            if ($newkey !== $module->idnumber) {
                \local_coursedynamicrules\action\createaiactivity\createaiactivity_action::set_generated_module_key(
                    (int) $module->id,
                    $newkey
                );
            }

            if ($this->remark_generated_node($tree, $newactionid, $userid)) {
                $DB->set_field('course_modules', 'availability', json_encode($tree), ['id' => $module->id]);
                $remarked = true;
            }
        }

        if ($remarked) {
            rebuild_course_cache($this->task->get_courseid(), true);
        }
    }

    /**
     * Mark the AI node of a restored activity again, when its key verified the attribution.
     *
     * @param \stdClass $tree The decoded availability tree, modified in place.
     * @param int $actionid The restored createaiactivity action.
     * @param int $userid The student the key names.
     * @return bool Whether a node was marked.
     */
    protected function remark_generated_node(\stdClass $tree, int $actionid, int $userid): bool {
        foreach (\local_coursedynamicrules\action\enableactivity\enableactivity_action::owned_user_nodes($tree) as $node) {
            if (\local_coursedynamicrules\action\enableactivity\enableactivity_action::action_id_of($node) === $actionid) {
                return false;
            }
        }
        $nodes = \local_coursedynamicrules\local\owned_gate_eraser::generated_nodes($tree, $userid);
        if (count($nodes) !== 1) {
            return false;
        }
        \local_coursedynamicrules\action\enableactivity\enableactivity_action::mark_node($nodes[0], $actionid);

        return true;
    }

    /**
     * Empty the plugin's restrictions when the restored user ids do not stand for this site's students.
     *
     * Core does not remap the ids of availability_user, so after a restore from another site, or without
     * user data, an id names nobody or somebody else (CDR-PRIV-002-R2). Only the restrictions carrying this
     * plugin's marker are emptied (adopted ones only after a restore from another site), of the modules this restore created
     * (restored_id_cleaner). The marked node stays, closed, and
     * the restored rule writes this site's students into it on its next run; the AI activity key, derived
     * from the source student, is cleared. What carries no marker keeps its restore note.
     *
     * @return void
     */
    protected function drop_foreign_gate_ids(): void {
        global $DB;

        // Core decides what "same site" means: the hash of the site identifier, not the address alone.
        if ($this->task->is_samesite() && $this->get_setting_value('users')) {
            return;
        }
        $courseid = (int) $this->task->get_courseid();
        $changed = false;
        foreach ($this->get_restored_course_module_ids() as $cmid) {
            $foreign = !$this->task->is_samesite();
            if (\local_coursedynamicrules\local\restored_id_cleaner::empty_restrictions($cmid, $courseid, $foreign)) {
                \local_coursedynamicrules\local\restored_id_cleaner::clear_ai_key($cmid);
                $changed = true;
            }
        }
        if ($changed) {
            $this->task->log(
                'local_coursedynamicrules: the restored user ids do not stand for students of this site, so they were '
                . 'removed from the restrictions of the rules. Each rule writes them again when it next runs.',
                backup::LOG_INFO
            );
            rebuild_course_cache($courseid, true);
        }
    }

    /**
     * Report every rule, condition and action this restore created.
     *
     * A course copy can land a dozen active rules on a site at once - automation that will notify
     * students and spend money on generated activities - and every other way a rule comes into
     * being emits the plugin's own creation event. This path emitted none, so the operator asking
     * where a rule came from had nothing but core's restore log, which does not name them.
     *
     * Emitted last, after the remapping passes above, by convention rather than by necessity: the
     * payload is a context and an id, and that id is the same whichever order they run in. The ids
     * come from the restore's own mapping table, so they are the rows that now exist, never the
     * source's.
     *
     * @return void
     */
    protected function report_restored_components(): void {
        $context = \context_course::instance($this->task->get_courseid());

        $kinds = [
            'local_coursedynamicrules_rule' => \local_coursedynamicrules\event\rule_created::class,
            'local_coursedynamicrules_condition' => \local_coursedynamicrules\event\condition_created::class,
            'local_coursedynamicrules_action' => \local_coursedynamicrules\event\action_created::class,
        ];

        foreach ($kinds as $itemname => $eventclass) {
            foreach ($this->get_restored_ids($itemname) as $newid) {
                $eventclass::create([
                    'context' => $context,
                    'objectid' => $newid,
                ])->trigger();
            }
        }
    }

    /**
     * The ids this restore created for one of the plugin's tables.
     *
     * @param string $itemname The mapping name used by set_mapping() when the row was inserted.
     * @return int[] The new ids, in no particular order.
     */
    protected function get_restored_ids(string $itemname): array {
        global $DB;

        $records = $DB->get_records(
            'backup_ids_temp',
            ['backupid' => $this->get_restoreid(), 'itemname' => $itemname],
            '',
            'id, newitemid'
        );

        $ids = [];
        foreach ($records as $record) {
            if (!empty($record->newitemid)) {
                $ids[] = (int) $record->newitemid;
            }
        }

        return $ids;
    }

    /**
     * Re-adopt ownership markers that core's own restore stripped from mixed availability trees.
     *
     * remap_ownership_markers() renames markers that survived the restore - but core's
     * update_after_restore re-encodes any tree in which a sibling condition changed (a
     * completion/grade/date restriction always does, by id remap), and availability_user's save()
     * drops the marker property in that re-encode. This pass runs after core's re-encode (this
     * hook is a later step of restore_final_task) and re-derives ownership from the restored
     * action's OWN params - the snapshot that names the modules it manages - adopting the single
     * unmarked user node exactly the way execute() adopts pre-marker legacy trees in production.
     *
     * That derivation is a deduction, not a record: on a module this action still lists but whose
     * own gate a teacher has since replaced, the node adopted is the teacher's. The adopted nodes
     * are therefore stamped as deduced (enableactivity_action::MARKER_ADOPTED_KEY) so the privacy
     * provider ignores them, and the count is reported here rather than in debugging() - for the
     * same reason the dropped notification roles are, a few methods down: the restore log is what an
     * operator reads afterwards, and this pass writes into a core column on their behalf.
     *
     * A gate the backup recorded with its fingerprint has already been marked as written by
     * reattribute_recorded_gates(), so this pass finds its marker and leaves it alone: only gates
     * from older backups, and ambiguous ones, are left to this deduction.
     *
     * @return void
     */
    protected function readopt_stripped_markers() {
        global $DB;

        $courseid = $this->task->get_courseid();
        $rewritten = 0;

        foreach ($this->get_restored_action_id_map() as $newactionid) {
            $action = $DB->get_record(
                'local_coursedynamicrules_action',
                ['id' => $newactionid],
                'id, actiontype, params'
            );
            if (!$action || $action->actiontype !== 'enableactivity') {
                continue;
            }

            $params = json_decode((string) $action->params);
            foreach ((array) ($params->coursemodules ?? []) as $coursemodule) {
                $cmid = (int) (is_object($coursemodule) ? ($coursemodule->id ?? 0) : $coursemodule);
                if ($cmid <= 0) {
                    continue;
                }
                // The course filter below is load-bearing, not defensive decoration. Params were
                // remapped first (after_restore_course order), but remap_coursemodules() KEEPS the old
                // id when there is no mapping - which is exactly what happens when the operator
                // deselects an activity at the Schema stage - so this cmid CAN be a live module of a
                // pre-existing course. Removing the filter would read, and later write, another
                // course's activity.
                $availability = $DB->get_field(
                    'course_modules',
                    'availability',
                    ['id' => $cmid, 'course' => $courseid]
                );
                if (empty($availability)) {
                    continue;
                }
                $adopted = \local_coursedynamicrules\action\enableactivity\enableactivity_action::adopt_stripped_marker(
                    (string) $availability,
                    (int) $action->id
                );
                if ($adopted !== null && $adopted !== $availability) {
                    $DB->set_field('course_modules', 'availability', $adopted, ['id' => $cmid]);
                    $rewritten++;
                    $this->note_adopted_nodes((int) $courseid, $cmid, (int) $action->id, $adopted);
                }
            }
        }

        if ($rewritten > 0) {
            // Never silent, for the same reason the dropped notification roles are not: this pass
            // decided who owns a restriction inside a core column, and it decided it by elimination.
            // An operator who sees this can check whether any of those activities carried a user
            // restriction of the teacher's own; nobody can check what nobody was told.
            $this->task->log(
                'local_coursedynamicrules: re-adopted ' . $rewritten . ' access restriction(s) whose '
                . 'ownership marker did not survive the restore. Ownership was deduced from each '
                . 'action\'s own list of activities, not recorded, so these are excluded from privacy '
                . 'exports and erasures until the plugin writes them again.',
                backup::LOG_WARNING
            );
            rebuild_course_cache($courseid, true);
        }
    }

    /**
     * Note, for every user it lists, the node the re-adoption just deduced for an action.
     *
     * The privacy provider refuses a deduced marker, so the user's id stays in the restored course
     * without being exported or erased as the plugin's; the note is what tells the user (CDR-PRIV-002-R2).
     *
     * @param int $courseid The restored course.
     * @param int $cmid The module.
     * @param int $actionid The restored action.
     * @param string $availability The module's availability after the adoption.
     * @return void
     */
    protected function note_adopted_nodes(int $courseid, int $cmid, int $actionid, string $availability): void {
        $root = json_decode($availability);
        if (!$root instanceof \stdClass) {
            return;
        }
        foreach (\local_coursedynamicrules\local\gate_fingerprint::positions($root) as $located) {
            $node = $located['node'];
            if (
                \local_coursedynamicrules\action\enableactivity\enableactivity_action::action_id_of($node) === $actionid
                && \local_coursedynamicrules\action\enableactivity\enableactivity_action::is_adopted($node)
            ) {
                \local_coursedynamicrules\local\restore_note::record(
                    $courseid,
                    $cmid,
                    $actionid,
                    \local_coursedynamicrules\local\owned_gate_eraser::userids_of($node),
                    \local_coursedynamicrules\local\restore_note::REASON_INFERRED
                );
            }
        }
    }

    /**
     * Queue the one-time reconciliation of a backup made before gates were fingerprinted.
     *
     * Such a backup records no gate, so the restore could only deduce the stripped markers. The adhoc
     * task, run after the restore has finished, marks a node as written only when the evidence the
     * course holds leaves one candidate (restore_reconciliation), and notes the rest (CDR-PRIV-002-R2).
     * A backup that records gates is never reconciled: its fingerprints decided already.
     *
     * @return void
     */
    protected function queue_reconciliation(): void {
        global $DB;

        if ($this->gates !== []) {
            return;
        }
        $actionids = [];
        foreach ($this->get_restored_action_id_map() as $newactionid) {
            if ($DB->get_field('local_coursedynamicrules_action', 'actiontype', ['id' => $newactionid]) === 'enableactivity') {
                $actionids[] = (int) $newactionid;
            }
        }
        if ($actionids !== []) {
            \local_coursedynamicrules\task\restore_reconciliation_task::queue((int) $this->task->get_courseid(), $actionids);
        }
    }

    /**
     * Resolve every notification role reference of the restored rules against THIS site.
     *
     * Runs in the after-restore pass on purpose: core's role mapping only exists once the restore's
     * own role decisions are settled, so resolving earlier would drop references that were about to
     * become resolvable. Resolution order is deliberate:
     *   1. core's role mapping - it reflects the restore's (possibly operator-chosen) decisions;
     *   2. the source shortname, which is stable across sites, matched against a local role;
     *   3. drop it. A role id that resolves to nothing on this site is worse than one recipient
     *      fewer: kept as-is it either addresses nobody or, on another site, addresses whoever
     *      happens to hold that number now.
     *
     * @return void
     */
    protected function remap_notification_roles() {
        global $DB;

        $records = $DB->get_records(
            'backup_ids_temp',
            [
                'backupid' => $this->get_restoreid(),
                'itemname' => 'local_coursedynamicrules_action',
            ],
            '',
            'id, newitemid'
        );

        foreach ($records as $record) {
            if (empty($record->newitemid)) {
                continue;
            }

            $action = $DB->get_record(
                'local_coursedynamicrules_action',
                ['id' => $record->newitemid],
                'id, params'
            );
            if (!$action) {
                continue;
            }

            $remapped = $this->remap_action_roles((string) $action->params);
            if ($remapped !== (string) $action->params) {
                $DB->set_field('local_coursedynamicrules_action', 'params', $remapped, ['id' => $action->id]);
            }
        }
    }

    /**
     * Rewrite the role id lists stored in one action's params.
     *
     * @param string $paramsjson
     * @return string
     */
    protected function remap_action_roles(string $paramsjson): string {
        $params = json_decode($paramsjson);
        if (!is_object($params)) {
            return $paramsjson;
        }

        $touched = false;
        foreach (\local_coursedynamicrules\action\sendnotification\sendnotification_action::ROLE_PARAM_KEYS as $key) {
            if (!isset($params->{$key})) {
                continue;
            }

            $resolved = [];
            $dropped = [];
            foreach ((array) $params->{$key} as $roleid) {
                $newroleid = $this->resolve_restored_roleid((int) $roleid);
                if ($newroleid !== null) {
                    $resolved[] = $newroleid;
                } else {
                    $dropped[] = (int) $roleid;
                }
            }

            $resolved = array_values(array_unique($resolved));
            if ($resolved !== array_map('intval', (array) $params->{$key})) {
                $params->{$key} = $resolved;
                $touched = true;
            }

            if (!empty($dropped)) {
                // Never silent: an operator has to be able to find out why a restored rule notifies
                // fewer people than the original did. This belongs in the restore's own log, not in
                // debugging() - the restore log is what an operator actually reads afterwards, and a
                // debugging() call here would also surface as unexpected output under PHPUnit.
                $this->task->log(
                    'local_coursedynamicrules: dropped notification role ids with no equivalent in '
                    . 'this site (' . $key . '): ' . implode(', ', $dropped),
                    backup::LOG_WARNING
                );
            }
        }

        return $touched ? json_encode($params) : $paramsjson;
    }

    /**
     * The id this site uses for a role the source site called $oldroleid, or null when there is none.
     *
     * @param int $oldroleid
     * @return int|null
     */
    protected function resolve_restored_roleid(int $oldroleid): ?int {
        global $DB;

        if ($oldroleid <= 0) {
            return null;
        }

        $mapped = $this->get_mappingid('role', $oldroleid);
        if (!empty($mapped) && $DB->record_exists('role', ['id' => $mapped])) {
            return (int) $mapped;
        }

        $shortname = $this->notificationroleshortnames[$oldroleid] ?? null;
        if ($shortname !== null) {
            $localroleid = $DB->get_field('role', 'id', ['shortname' => $shortname]);
            if (!empty($localroleid)) {
                return (int) $localroleid;
            }
        }

        // Last resort, and only reachable for a backup produced BEFORE this plugin exported role
        // shortnames: with neither a mapping nor a shortname there is nothing to resolve against, so
        // a numerically valid id is kept. That is right for a same-site restore and is the best
        // available guess elsewhere - a newer backup file always takes the shortname path above.
        if ($DB->record_exists('role', ['id' => $oldroleid])) {
            return $oldroleid;
        }

        return null;
    }

    /**
     * Reconcile the "enable activity" ownership markers of the restored course modules.
     *
     * The availability JSON of a course module is restored verbatim by core, so a restored
     * restriction still names the SOURCE action id. The restored action holds a new id, recognises
     * no node as its own, and can therefore neither grant nor revoke access: the activity stays
     * hidden from every student with no way back. Rewrite each marker onto the id the action was
     * actually restored under.
     *
     * @return void
     */
    protected function remap_ownership_markers() {
        global $DB;

        $actionidmap = $this->get_restored_action_id_map();
        if (empty($actionidmap)) {
            return;
        }

        // ONLY the course modules created by THIS restore may be rewritten. When restoring into an
        // existing course the backup's old action ids share a number space with the live ones, so
        // sweeping every module of the course would rewrite a marker that belongs to an action the
        // target course already had - silently stealing its node and breaking a rule that worked.
        $restoredcmids = $this->get_restored_course_module_ids();
        if (empty($restoredcmids)) {
            return;
        }

        $courseid = $this->task->get_courseid();
        [$insql, $inparams] = $DB->get_in_or_equal($restoredcmids, SQL_PARAMS_NAMED, 'cm');
        $modules = $DB->get_records_select(
            'course_modules',
            "id $insql AND course = :courseid AND availability IS NOT NULL",
            $inparams + ['courseid' => $courseid],
            '',
            'id, availability'
        );

        $rewritten = 0;
        foreach ($modules as $module) {
            $remapped = \local_coursedynamicrules\action\enableactivity\enableactivity_action::remap_ownership_markers(
                $module->availability,
                $actionidmap
            );
            if ($remapped !== null && $remapped !== $module->availability) {
                $DB->set_field('course_modules', 'availability', $remapped, ['id' => $module->id]);
                $rewritten++;
            }
        }

        if ($rewritten > 0) {
            // A course module's availability is part of the course cache: without this the restored
            // course keeps serving the stale tree until something else rebuilds it.
            rebuild_course_cache($courseid, true);
        }
    }

    /**
     * The ids of the course modules this restore created.
     *
     * @return int[]
     */
    protected function get_restored_course_module_ids(): array {
        global $DB;

        $records = $DB->get_records(
            'backup_ids_temp',
            [
                'backupid' => $this->get_restoreid(),
                'itemname' => 'course_module',
            ],
            '',
            'id, newitemid'
        );

        $cmids = [];
        foreach ($records as $record) {
            if (!empty($record->newitemid)) {
                $cmids[] = (int) $record->newitemid;
            }
        }

        return array_values(array_unique($cmids));
    }

    /**
     * Map of source action id => restored action id, as recorded while the actions were processed.
     *
     * @return array
     */
    protected function get_restored_action_id_map(): array {
        global $DB;

        $records = $DB->get_records(
            'backup_ids_temp',
            [
                'backupid' => $this->get_restoreid(),
                'itemname' => 'local_coursedynamicrules_action',
            ],
            '',
            'id, itemid, newitemid'
        );

        $map = [];
        foreach ($records as $record) {
            if (!empty($record->newitemid)) {
                $map[(int) $record->itemid] = (int) $record->newitemid;
            }
        }

        return $map;
    }

    /**
     * Re-run param remapping for restored rules so cmids/grade items update after activities are created.
     *
     * @return void
     */
    protected function remap_persisted_params() {
        global $DB;

        $records = $DB->get_records(
            'backup_ids_temp',
            [
                'backupid' => $this->get_restoreid(),
                'itemname' => 'local_coursedynamicrules_rule',
            ],
            '',
            'itemid, newitemid'
        );

        if (empty($records)) {
            return;
        }

        foreach ($records as $record) {
            $newruleid = $record->newitemid;

            $this->remap_condition_records($newruleid);
            $this->remap_action_records($newruleid);
        }
    }

    /**
     * Remap and persist params for conditions of a rule.
     *
     * @param int $ruleid
     * @return void
     */
    protected function remap_condition_records(int $ruleid) {
        global $DB;

        $conditions = $DB->get_records('local_coursedynamicrules_condition', ['ruleid' => $ruleid]);
        foreach ($conditions as $condition) {
            $paramsjson = $condition->params ?? '';
            $remappedjson = $this->remap_condition_params($paramsjson);

            if ($remappedjson !== $paramsjson) {
                $DB->set_field('local_coursedynamicrules_condition', 'params', $remappedjson, ['id' => $condition->id]);
            }
        }
    }

    /**
     * Remap and persist params for actions of a rule.
     *
     * @param int $ruleid
     * @return void
     */
    protected function remap_action_records(int $ruleid) {
        global $DB;

        $actions = $DB->get_records('local_coursedynamicrules_action', ['ruleid' => $ruleid]);
        foreach ($actions as $action) {
            $paramsjson = $action->params ?? '';
            $remappedjson = $this->remap_action_params($paramsjson);

            if ($remappedjson !== $paramsjson) {
                $DB->set_field('local_coursedynamicrules_action', 'params', $remappedjson, ['id' => $action->id]);
            }
        }
    }
}
