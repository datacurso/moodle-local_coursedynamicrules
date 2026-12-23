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
 * Plugin strings are defined here.
 *
 * @package     local_coursedynamicrules
 * @category    string
 * @copyright   2024 Industria Elearning <info@industriaelearning.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Actions';
$string['actions_help'] = 'Actions are used to define the actions that will be executed when the rule conditions are met';
$string['addactions'] = 'Add actions';
$string['addconditions'] = 'Add conditions';
$string['after'] = 'After';
$string['allcourseactivitymodules'] = 'All course activity modules';
$string['availabilitybusy'] = 'The access restrictions of this activity are being changed by another process. Nothing was changed: try again in a moment.';
$string['availabilityuserdisabledwarning'] = 'The "Restriction by user" availability restriction is disabled on this site. Activities that these rules were releasing student by student are now visible to EVERY student, because Moodle ignores restrictions whose plugin is unavailable. Re-enable it in Site administration > Plugins > Availability restrictions to restore the gating.';
$string['availableplaceholders'] = 'Available placeholders';
$string['backtolistrules'] = 'Back to list rules';
$string['basedate'] = 'Base date';
$string['basedate_help'] = 'Choose the reference date for evaluating inactivity:

* **From enrolment date**: Calculates from when the user enrolled.
* **From course start date**: Calculates from the course start date.
* **From rule activation**: Counts from the moment the rule was first activated. Pausing and reactivating the rule does not restart the count.';
$string['before'] = 'Before';
$string['checklicensekey'] = 'Check licence key';
$string['cleanupallmodules'] = 'Clean up user restrictions in all activities';
$string['cleanupallmodules_desc'] = 'Off by default. When off, privacy erasures and exports and the cleanup after a restore only cover courses that have Smart Rules AI rules (and the restrictions Smart Rules AI wrote). <strong>Warning: when on, the plugin also removes users from the user-specific access restrictions that teachers wrote by hand, in courses where it has no rules</strong>: a privacy erasure removes the person\'s id from them, and a restore of activities from another site empties them. An emptied restriction can leave the activity closed to everyone until a teacher edits it.';
$string['complete_activity'] = 'Activity completed';
$string['complete_activity_condition_info'] = 'This condition will check which user has completed the selected activity module.';
$string['complete_activity_description'] = 'Users who have completed the activity module \'{$a->moddescription}\'';
$string['completiondate'] = 'Completion date';
$string['componenttargetmissing'] = 'The selected activity is no longer available in this course, so this component can never take effect.';
$string['conditions'] = 'Conditions';
$string['conditions_help'] = 'Conditions define the criteria that must be met to run the actions of the rule. All conditions in a rule must be met (AND). To run the actions when at least one of several criteria is met (OR), create a separate rule for each criterion with the same actions.';
$string['copiedtoclipboard'] = 'Copied to clipboard';
$string['copyrecipients'] = 'Copy recipients';
$string['copyrecipients_help'] = 'Select which roles receive an informational copy when the condition is met for a matched user. Primary recipients are optional: leave them empty to notify only the copy roles, without messaging the matched user directly.';
$string['copytoclipboard'] = 'Copy to clipboard';
$string['course_inactivity'] = 'Course inactivity in time intervals';
$string['course_inactivity_custom_description'] = 'Users without activity in the course for intervals of {$a->intervals} {$a->unit} from {$a->basedate}';
$string['course_inactivity_info'] = 'This condition will check which users have had no activity in the course within the specified time intervals.';
$string['course_inactivity_recurring_description'] = 'Users without activity in the course at recurring intervals of {$a->intervals} {$a->unit} from {$a->basedate}';
$string['course_inactivity_task'] = 'Course inactivity task';
$string['coursedynamicrules:createaction'] = 'Create actions';
$string['coursedynamicrules:createcondition'] = 'Create conditions';
$string['coursedynamicrules:createrule'] = 'Create rules';
$string['coursedynamicrules:deleteaction'] = 'Delete actions';
$string['coursedynamicrules:deletecondition'] = 'Delete conditions';
$string['coursedynamicrules:deleterule'] = 'Delete rules';
$string['coursedynamicrules:deletesealedrule'] = 'Delete an activated (sealed) rule';
$string['coursedynamicrules:manageaction'] = 'Manage actions';
$string['coursedynamicrules:managecondition'] = 'Manage conditions';
$string['coursedynamicrules:managerule'] = 'Manage rules';
$string['coursedynamicrules:notification'] = 'Send notification';
$string['coursedynamicrules:updateaction'] = 'Update actions';
$string['coursedynamicrules:updatecondition'] = 'Update conditions';
$string['coursedynamicrules:updaterule'] = 'Update rules';
$string['coursedynamicrules:viewaction'] = 'View actions';
$string['coursedynamicrules:viewcondition'] = 'View conditions';
$string['coursedynamicrules:viewrule'] = 'View rules';
$string['courselink'] = 'Course link';
$string['coursemoduleelementnotfound'] = 'Course module select element not found.';
$string['coursename'] = 'Course name';
$string['coursestartdate'] = 'Course start date';
$string['courseurl'] = 'Course URL';
$string['createaiactivity'] = 'Create AI reinforcement activity';
$string['createaiactivity_action_info'] = 'This action will request the Datacurso AI service to generate a personalised reinforcement activity for users who meet the rule conditions.';
$string['createaiactivity_beforemod'] = 'Place before activity';
$string['createaiactivity_beforemod_help'] = 'Select the activity that the new resource should precede, or keep the default option to add it at the end of the section.';
$string['createaiactivity_beforemod_none'] = 'Do not position before another activity';
$string['createaiactivity_description'] = 'Generate an AI reinforcement activity in section "{$a->section}" using prompt "{$a->prompt}"';
$string['createaiactivity_description_beforemod'] = 'It will be inserted before "{$a}".';
$string['createaiactivity_description_generateimages'] = 'Image generation: {$a}.';
$string['createaiactivity_generateimages'] = 'Generate images with AI';
$string['createaiactivity_generateimages_label'] = 'Allow the AI to include generated images when supported.';
$string['createaiactivity_placeholders_info'] = 'Available placeholders: <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'AI prompt';
$string['createaiactivity_prompt_help'] = 'Write the instruction that will be sent to the AI service. You can include placeholders that will be replaced before sending the prompt.';
$string['createaiactivity_section'] = 'Course section';
$string['createrule'] = 'Create Rule';
$string['customintervals'] = 'Custom intervals';
$string['customintervals_help'] = 'Enter whole numbers greater than 0 in ascending order, separated by commas (e.g., "7,14,30"). Each number is an inactivity checkpoint measured from the base date.';
$string['datacurso'] = 'Datacurso';
$string['datacurso_brand_alt'] = 'Datacurso logo';
$string['date_from_course_start'] = 'From course start date';
$string['date_from_enrollment'] = 'From enrolment date';
$string['date_from_now'] = 'From rule activation';
$string['days'] = 'Days';
$string['deleteaction'] = 'Delete action';
$string['deleteactioncheck'] = 'Are you absolutely sure you want to completely delete this action?';
$string['deletecondition'] = 'Delete condition';
$string['deleteconditioncheck'] = 'Are you absolutely sure you want to completely delete this condition?';
$string['deletedaction'] = 'Deleted action <b>{$a}</b>';
$string['deletedcondition'] = 'Deleted condition <b>{$a}</b>';
$string['deletedrule'] = 'Deleted rule <b>{$a}</b>';
$string['deleterule'] = 'Delete rule';
$string['deleterulecheck'] = 'Are you absolutely sure you want to completely delete this rule?';
$string['deletingcondition'] = 'Deleting condition \'{$a}\'';
$string['deletingrule'] = 'Deleting rule \'{$a}\'';
$string['description'] = 'Description';
$string['duplicaterule'] = 'Duplicate rule';
$string['editaction'] = 'Edit action';
$string['editactions'] = 'Edit actions';
$string['editcondition'] = 'Edit condition';
$string['editconditions'] = 'Edit conditions';
$string['editrule'] = 'Edit rule';
$string['enableactivity'] = 'Enable activity';
$string['enableactivity_action_info'] = 'This action will enable selected activities modules for users who meet the rule conditions criteria.';
$string['enableactivity_alreadygated'] = 'Another action already opens \'{$a}\', in this rule or another one. Two actions cannot open the same activity: Moodle requires both to have opened it for a student, so adding it here would close it for the students the other action opened it for. Choose a different activity. Releasing it from the other action is only possible while that action\'s rule has never been activated.';
$string['enableactivity_description'] = 'Enable activities \'{$a}\'';
$string['enableactivity_noactivities'] = 'Enable activities: none chosen yet';
$string['enableactivity_nomodulesselected'] = 'Select at least one activity or resource.';
$string['enablegradegreaterthanorequal_help'] = 'Enable grade greater than or equal to';
$string['enablegradelessthan'] = 'Enable grade less than';
$string['enrollmentdate'] = 'Enrollment date';
$string['erasedstudent'] = 'Student';
$string['erasurepending'] = 'Smart Rules AI could not finish the erasure in every activity because another process was changing its access restrictions. The pending erasure is recorded and a scheduled task completes it.';
$string['erasuretextfailed'] = 'Smart Rules AI could not take the student out of every text of the activity {$a}. Edit that activity by hand; the rest of the erasure was made.';
$string['error_aiactivity_generation_failed'] = 'The AI service reported a failed activity generation: {$a}';
$string['error_aiactivity_review_loop'] = 'The AI service asked again for the activity plan to be reviewed after it was approved: {$a}. Generation was stopped so no more credits are spent.';
$string['error_anonymisation_failed'] = 'The student\'s name could not be removed from the text before sending it to the AI service, so nothing was sent.';
$string['error_empty_aiactivity_prompt'] = 'Create AI activity action executed without a valid prompt message.';
$string['error_required_local_coursegen'] = 'The plugin local_coursegen is required to execute the Create AI activity action.';
$string['error_required_local_coursegen_version'] = 'The Create AI activity action requires local_coursegen version {$a} or later. Please update the Course Creator AI plugin.';
$string['error_unexpected_airesponse'] = 'The AI service returned an unexpected response without a result payload.';
$string['error_unexpected_creating_aiactivity'] = 'Unexpected error while creating AI reinforcement activity: {$a}';
$string['errorcustomintervals'] = 'Custom intervals must be positive whole numbers in ascending order, separated by commas (e.g. 7,14,30).';
$string['errorgradeoutofrange'] = 'The value must be between {$a->min} and {$a->max}.';
$string['errorinvalidgradeitems'] = 'The grade conditions data is invalid. Please reload the page and configure the condition again.';
$string['errormaxgradeexceeded'] = 'The grade cannot exceed the maximum grade for the activity.';
$string['errornegativegrade'] = 'The grade must be 0 or greater.';
$string['errornocoursemodule'] = 'You must select an activity from this course.';
$string['errornocoursestart'] = 'This course has no start date, so "from course start" cannot be used. Set a course start date or choose a different base date.';
$string['errornogradeconditions'] = 'Enable at least one grade condition and enter a grade value.';
$string['errorperiodunit'] = 'The period unit must be one of: hours, days, weeks.';
$string['errorperiodvalue'] = 'The period must be a whole number greater than 0.';
$string['errorrecurringinterval'] = 'The recurring interval must be a whole number greater than 0.';
$string['event:action_created'] = 'Dynamic rule action created';
$string['event:action_deleted'] = 'Dynamic rule action deleted';
$string['event:action_updated'] = 'Dynamic rule action updated';
$string['event:condition_created'] = 'Dynamic rule condition created';
$string['event:condition_deleted'] = 'Dynamic rule condition deleted';
$string['event:condition_updated'] = 'Dynamic rule condition updated';
$string['event:remote_erasure_failed'] = 'Remote erasure of AI requests keeps failing';
$string['event:rule_autodeactivated'] = 'Dynamic rule deactivated by the engine';
$string['event:rule_created'] = 'Dynamic rule created';
$string['event:rule_deleted'] = 'Dynamic rule deleted';
$string['event:rule_updated'] = 'Dynamic rule updated';
$string['expectedcompletiondate'] = 'Expected completion date';
$string['firstname'] = 'User firstname';
$string['fullname'] = 'User fullname';
$string['generalsettings'] = 'General settings';
$string['grade'] = 'Grade';
$string['grade_in_activity'] = 'Grade in activity';
$string['grade_in_activity_condition_info'] = 'This condition will check which user has obtained the specified grade in the selected activity module.';
$string['grade_in_activity_description'] = 'For "{$a->moddescription}", the following grades must be obtained: {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'must be &#x2265;';
$string['gradegreaterthanorequal_help'] = 'The condition is met if the user\'s grade is greater than or equal to the specified value.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'must be <';
$string['gradelessthan_help'] = 'The condition is met if the user\'s grade is less than the specified value.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Hours';
$string['intervaltype'] = 'Interval type';
$string['intervaltype_help'] = 'Select how the interval will be evaluated:

* **Custom intervals**: To add comma-separated values (e.g., 7,14,30) to evaluate inactivity at specific time points.
* **Recurring interval**: To evaluate inactivity at recurring intervals (e.g., every 7 days).';
$string['intervalunit'] = 'Time unit';
$string['intervalunit_help'] = 'Select the unit of time for the intervals.';
$string['invalidbasedate'] = 'Invalid base date type {$a}';
$string['invalidruleid'] = 'Invalid rule id';
$string['lastname'] = 'User lastname';
$string['licensekey'] = 'License Key';
$string['licensekey_desc'] = 'License key required to use this plugin';
$string['licensekeycompany'] = 'License Key for: {$a}';
$string['licensekeycompany_desc'] = 'License key required to use this plugin for company: {$a}';
$string['licensekeyinvalid'] = 'License key has expired or is invalid. Please go to <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> to renew or purchase a new license.';
$string['licensekeyvalid'] = 'License key is valid';
$string['limitnotice_body'] = 'The AI request limit of this site was reached, so the rule "{$a->rule}" in the course "{$a->course}" could not create the AI reinforcement activity for some students. Nothing was sent to the AI service for them and the rule tries again on a later run, once the limit allows it (the next attempt is possible from: {$a->retry}). The site administrator can review the limit in the Datacurso AI provider settings. You will not receive this notice again until the rule has worked once.';
$string['limitnotice_subject'] = 'Smart Rules AI: the AI request limit left the rule "{$a->rule}" unexecuted';
$string['messagebody'] = 'Body';
$string['messagebody_help'] = 'The following placeholders may be included in the message:

* Course name {$a->coursename}
* User fullname {$a->fullname}
* User firstname {$a->firstname}
* User lastname {$a->lastname}
* Course activity module name {$a->modulename}
* Course activity module instance name {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Smart Rules AI notification';
$string['messagesubject'] = 'Subject';
$string['minutes'] = 'Minutes';
$string['missing_plugins_warning'] = '🔔 Enhance your notifications! Our <strong>Datacurso Message Hub</strong> plugins let you send notifications via WhatsApp and SMS using providers like Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">Click here to purchase and enable them now!</a>';
$string['moduleinstancename'] = 'Course activity module instance name';
$string['modulename'] = 'Course activity module name';
$string['months'] = 'Months';
$string['mustselectoneobservedrole'] = 'You must select at least one observed role.';
$string['mustselectonerecipient'] = 'You must select at least one recipient role, primary or copy.';
$string['mustselectonerole'] = 'You must select at least one role.';
$string['name'] = 'Name';
$string['no_complete_activity'] = 'Activity not completed';
$string['no_complete_activity_condition_info'] = 'This condition will check which user has not completed the selected activity module after the specified date.';
$string['no_complete_activity_description'] = 'Users who have not completed the activity module \'{$a->moddescription}\' after {$a->expectedcompletiondate}';
$string['no_complete_activity_task'] = 'No complete activity task';
$string['no_course_access'] = 'No course access';
$string['no_course_access_condition_info'] = 'This condition will check which users have not accessed this course within the specified time period.';
$string['no_course_access_description'] = 'Users who take more than {$a->periodvalue} {$a->periodunit} without accessing this course.';
$string['no_course_access_task'] = 'No course access task';
$string['notification_action_info'] = 'This action will send a notification to users who meet the rule conditions criteria.';
$string['notificationtargeting'] = 'Notification targeting';
$string['notificationtargeting_help'] = 'Define who receives the primary notification and who receives an informational copy. If a condition is met for a user in the primary recipients roles, that user receives the primary notification and copy recipients receive an informational copy.';
$string['notificationtargeting_info'] = 'Define who receives the primary notification and who receives an informational copy. If a condition is met for a user in the primary recipients roles, that user receives the primary notification and copy recipients receive an informational copy.';
$string['now'] = 'The rule\'s activation';
$string['observer_notification_intro'] = 'Observation copy: this notification was generated for {$a} based on the rule conditions.';
$string['observer_notification_subject'] = 'Observation: {$a->fullname} received "{$a->subject}"';
$string['passgrade'] = 'Activity completion with passing grade';
$string['passgrade_condition_info'] = 'This condition will check which user has completed the selected activity module with a passing grade.';
$string['passgrade_description'] = 'Users who have completed the activity module \'{$a}\' with a passing grade';
$string['period'] = 'Period';
$string['period_help'] = 'The minimum amount of time a user must go without accessing the course. Enter a whole number greater than 0.';
$string['plugin_disabled'] = 'This action requires the plugin <strong>{$a->pluginname}</strong> to be enabled. Please access to the <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a> page, search <strong>{$a->visiblename}</strong> and enable it.';
$string['plugin_missing'] = 'This action requires the plugin <strong>{$a->pluginname}</strong> to be installed and enabled. Please download it from <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> and install it.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'This plugin is not available, because the product license has expired or is invalid. Please go to <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> to renew or purchase a new license.';
$string['primaryrecipients'] = 'Primary recipients';
$string['primaryrecipients_help'] = 'Select which roles receive the primary notification when the condition is met for a user in those roles.';
$string['privacy:export:activityaccess'] = 'Activity restrictions holding your user id (Smart Rules AI)';
$string['privacy:export:activitykey'] = 'The ID number of an activity an AI rule generated for you. It is a code computed from the rule\'s action and your user id: your id cannot be read back from it, but it marks the activity as the one generated for you, so it is part of your data. It is cleared when your data is erased.';
$string['privacy:export:airequests'] = 'AI activity requests kept by the course service (Smart Rules AI)';
$string['privacy:export:airequestsexplained'] = 'Each entry is a request this site sent to the Datacurso course service to generate an AI activity for you. For each thread the service keeps the activity instructions, the request configuration and the generated activity. An empty thread id means the request was made before the plugin recorded thread ids. When your data is erased, the plugin asks the service to erase these threads and forgets them here only once the service confirms. A date under erasurerequested means its erasure was asked for and the course service has not confirmed it yet; requests of a deleted course are listed in your own context.';
$string['privacy:export:idheld'] = 'Your user id is stored in {$a} access restriction(s) on this activity that Smart Rules AI currently manages. The rules named here are the ones associated with those restrictions now; they are not necessarily what placed your id there, because a teacher can edit the same restriction from the activity\'s access settings. This export does not state whether the activity is open to you: that depends on the whole set of restrictions on it, and on much else besides.';
$string['privacy:export:namedrestriction'] = 'Activity restrictions naming you (Smart Rules AI)';
$string['privacy:export:namedrestrictionexplained'] = 'Your user id is named in {$a} access restriction(s) on this activity: restriction naming this person; authorship not determined. It may have been written by a teacher or by a rule. An erasure of your data for this plugin removes your id from it. No other user\'s data is shown here.';
$string['privacy:export:pending'] = 'Pending changes to access restrictions';
$string['privacy:export:pending:pendingerase'] = 'Your erasure from the access restrictions of this activity has not been made yet. A task completes it.';
$string['privacy:export:pending:pendinggrant'] = 'A rule is waiting to add you to the access restrictions of this activity.';
$string['privacy:export:pending:pendingrevoke'] = 'Your removal from the access restrictions of this activity after your account was deleted has not been made yet. A task completes it.';
$string['privacy:export:restorenote'] = 'Activity restrictions a course restore could not attribute (Smart Rules AI)';
$string['privacy:export:restorenote:ambiguous'] = 'When the course was restored, more than one restriction on this activity could have been the one the rule wrote, so none of them was attributed to Smart Rules AI. Your user id is still listed in at least one of them.';
$string['privacy:export:restorenote:inferred'] = 'When the course was restored, the restriction listing your user id on this activity was attributed to Smart Rules AI only by deduction, not from a record of what the rule wrote.';
$string['privacy:export:restorenote:toolarge'] = 'The access restrictions of this activity could not be rewritten by Smart Rules AI, so your user id is still listed in them.';
$string['privacy:export:restorenoteexplained'] = 'Your user id is stored in an access restriction on this activity that Smart Rules AI cannot prove it wrote. An erasure of your data for this plugin removes your id from it, unless the reason says the restrictions are too large: then ask the site administrator or the teacher to review them. No other user\'s data is shown here.';
$string['privacy:export:ruledeleted'] = 'No rule of this course is currently associated with this restriction';
$string['privacy:metadata:config_plugins'] = 'Smart Rules AI remembers, for one day at most, when a student may try an AI action again after the AI request limit refused it. It does so in a plugin setting of the site, not in a table of this plugin.';
$string['privacy:metadata:config_plugins:name'] = 'Name of the setting, limitretry_ followed by the rule id and the student\'s user id, so it names the student.';
$string['privacy:metadata:config_plugins:value'] = 'The moment, as a Unix time, when the student may try the action of the rule again.';
$string['privacy:metadata:course_modules'] = 'Smart Rules AI records which students a rule has opened an activity for. It does so inside the access restrictions of the activity itself, which is a core field of the course module rather than a table of this plugin. An activity generated by an AI rule also carries, in its ID number, a key derived from the student it was generated for.';
$string['privacy:metadata:course_modules:availability'] = 'The access restrictions of an activity. When a rule grants a student access, the plugin adds that student\'s user id to its own restriction inside this field, and marks that restriction as its own. A privacy export or erasure also covers any other user restriction naming you in the activities of courses that have rules of this plugin; the export says when its authorship is not determined.';
$string['privacy:metadata:course_modules:idnumber'] = 'The ID number of an activity generated by an AI rule. The plugin sets it to a key computed from the rule\'s action and the student\'s user id (a keyed hash starting with cdrai_), so that the same activity is never generated twice for the same student. The user id cannot be read back from the key, but the key is derived from it, so it is treated as the student\'s data: it is exported with the student\'s data and cleared when that data is erased. The text of that activity may name the student: when that data is erased, the name, email, username and ID number are replaced with a neutral word.';
$string['privacy:metadata:datacurso_ai'] = 'Course context is sent to the Datacurso AI service to generate reinforcement activities: once to request the activity and, when the service asks for it, once more to approve its plan.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'A random id (UUID) this site generates for each request and sends with it, so the service can find and erase the request even when its answer was lost. It names nobody; it is also recorded on this site with the request.';
$string['privacy:metadata:datacurso_ai:instructions'] = 'The prompt describing the reinforcement activity to generate. It carries free text from two places, so what it contains depends on how the course and the action were configured. First, the prompt configured on the action itself: if it uses the course placeholders, the course name is sent as part of it. Second, and whether or not any placeholder is used, the course\'s own AI context prompt (the one a teacher saved in Course Creator AI, which this plugin reads but does not store) is prepended to it when one is set for the course. Before the request leaves Moodle, the student\'s name, email address, username and ID number, and the course URL, are replaced with placeholder markers, which are put back only in the activity created on this site; the request still carries a stable pseudonym of the user, so this is pseudonymisation and not anonymisation, and the data remains personal data. Only exact, whole-word occurrences are replaced: a misspelt or partial form of them, or the details of any person other than the student the activity is generated for, is sent as written.';
$string['privacy:metadata:datacurso_ai:lang'] = 'The language the activity is generated in: the user\'s language preference, falling back to the course language, then to the language of the session the task runs in, and finally to English.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'A persistent random identifier of this Moodle site. This plugin does not set it: the shared Datacurso connection (aiprovider_datacurso) adds it to the activity request and its plan approval. The course service needs it to apply the request limit of each site and to limit an erasure to this site.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'The address of this Moodle site. This plugin no longer sets it, but the shared Datacurso connection (aiprovider_datacurso) adds it to every request it sends, so it still leaves the site with every request.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'The number of the Workplace tenant whose licence the request uses. The shared Datacurso connection (aiprovider_datacurso) adds it to the request; this plugin does not set it.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'The time zone of the account the request runs as. This plugin does not set it: the shared Datacurso connection (aiprovider_datacurso) adds it to every request it sends. Rules run from scheduled tasks, so it is normally the time zone of the account the task runs as (usually the administrator) or the site default, not the student\'s.';
$string['privacy:metadata:datacurso_ai:userid'] = 'A pseudonym of the user the reinforcement activity is generated for, not the Moodle user id. This plugin builds that pseudonym itself with the shared Datacurso connection (aiprovider_datacurso) and puts it in the request, never the real id: the real id never leaves the site, but every request of the same student carries the same pseudonym, so the service can link them. It is sent with the activity request and with its plan approval, so that the use is billed to that student rather than to the account the scheduled task runs as.';
$string['privacy:metadata:datacurso_course_service'] = 'The Datacurso course service keeps, for every AI activity request, a thread with what it received and what it produced. Erasure of these threads is requested through the course service; until the service confirms it, the requests stay recorded on this site and the erasure is retried.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'The activity the service generated for the student.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'The activity instructions the service received for the student.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'The configuration of the request: language, image generation and approval settings.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'The id of the student the request was made for.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'The AI activity requests the plugin sent to the course service for each student, so they can be exported and their erasure requested.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'The rule action that made the request.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'A random id this site generated for the request and sent to the course service with it, so the request can be found and erased even when its answer was lost. It names nobody.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'The activity generated by the request, once it exists.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'The course the request was made in.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'How many consecutive times the erasure of the request on the course service failed or could not be verified.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'When the last failed or unverified erasure attempt happened.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'When the erasure of the request was asked for. The request stays recorded until the course service confirms the erasure.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'The thread id the course service gave the request.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'When the request was made.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'The student the request was made for.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Access restrictions a course restore could not attribute to the plugin, recorded for each user they list so that the user can be told in a privacy export.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'The rule action the restriction may belong to, when one is known.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'The activity whose access restriction lists the user.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'The course of the activity.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Why the restriction is noted: more than one candidate restriction (ambiguous), attributed only by deduction (inferred), or not rewritable by an erasure (toolarge), or a change still waiting because another process was writing them (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'When the note was recorded.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'The user the restriction lists.';
$string['privacy:remotedata'] = 'Data kept by the course service (Smart Rules AI)';
$string['privacy:remotedataexplained'] = 'What the Datacurso course service keeps about you for the AI activities of this plugin, as it returned it when this export was made: each request (its settings and the generated result), the AI consumption of each request (operation, model and tokens) and the messages of each conversation. Only the threads recorded on this site for you are asked for.';
$string['privacy:remotedataunavailable'] = 'The data kept by the Datacurso course service could not be retrieved when this export was made (the service was not available or the AI provider is disabled). The requests recorded on this site are listed above; ask the site administrator to repeat the export to include it.';
$string['provider_not_enabled_warning'] = 'Enable notifications with <strong>Datacurso Message Hub</strong> to this action to send notifications via WhatsApp and SMS using providers like Twilio.
You can enable it from <a href="{$a}" target="_blank">Notification settings</a> and searching <strong>Smart Rules AI notification</strong>.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">See documentation for more information.</a>';
$string['providerupdaterequired'] = 'Smart Rules AI is not available right now. Please contact your site administrator.';
$string['providerupdaterequired_admin'] = 'Smart Rules AI needs the Datacurso AI provider (aiprovider_datacurso) 1.7.0 or later. The installed version is older, so Smart Rules AI is paused: no rule runs and its pages stay closed. Update the Datacurso AI provider to 1.7.0 or later to use it again.';
$string['recurringinterval'] = 'Recurring interval';
$string['recurringinterval_help'] = 'Enter a whole number greater than 0 representing a recurring inactivity interval (e.g., "7" for every 7 days of inactivity).';
$string['remote_erasure_task'] = 'Send pending erasures of AI activity requests to the course service';
$string['remoteerasurepending'] = 'Erasures pending on the course service';
$string['remoteerasurepending_attempts'] = 'Failed attempts';
$string['remoteerasurepending_desc'] = 'Students whose erasure of AI requests on the course service has been pending for more than {$a} day(s). The scheduled task keeps sending them; an erasure counts as done only once the service confirms it and an export no longer returns the data.';
$string['remoteerasurepending_firstrequested'] = 'Pending since';
$string['remoteerasurepending_lastfailure'] = 'Last failure';
$string['remoteerasurepending_more'] = 'And {$a} more.';
$string['remoteerasurepending_none'] = 'No erasure has been pending for longer than that.';
$string['remoteerasurepending_requests'] = 'Requests';
$string['remoteerasurepending_summary'] = '{$a} student(s) with an erasure pending for longer than that.';
$string['remoteerasurepending_user'] = 'User id';
$string['remoteerasurependingdays'] = 'Days before a pending erasure is reported';
$string['remoteerasurependingdays_desc'] = 'An erasure of AI requests on the course service still pending after this many days is listed below, so it can be followed up. Default: 7.';
$string['remoteerasurependingdays_invalid'] = 'Enter a whole number of days, at least 1.';
$string['rolestonotify'] = 'Roles to notify';
$string['rolestonotify_help'] = 'Select the roles the user must have to receive the notification. You must select at least one.';
$string['ruleactivateconfirm'] = 'You are about to activate this rule. Once activated it can never be modified again: its name, description, conditions and actions become permanent. You will still be able to pause and reactivate it at any time, and to delete it entirely. Pausing carries its own risk: while paused the rule does nothing, and when reactivated it acts on everyone who currently meets its conditions - including people it already acted on. One-shot rules pause themselves after firing and follow the same reactivation behaviour, without further warnings.';
$string['ruleactivateconfirmbutton'] = 'Activate permanently';
$string['ruleactivatedsuccessfully'] = 'The rule was activated. It can no longer be modified - only paused, reactivated or deleted.';
$string['ruleactivationactionbroken'] = 'A rule cannot be activated while one of its actions cannot be loaded by this site - the plugin it belongs to may be missing or disabled. Remove the action, or restore the plugin, and activate the rule then - activation is permanent.';
$string['ruleactivationactionidle'] = 'A rule cannot be activated while one of its actions could do nothing if it ran. An "enable activity" action needs at least one chosen activity that still exists. Choose its activities and activate the rule then - activation is permanent.';
$string['ruleactivationincomplete'] = 'A rule cannot be activated until it has at least one condition and one action, and every "enable activity" action has its activities chosen. Save it, complete its components, and activate it then - activation is permanent.';
$string['ruleactivationnoactions'] = 'A rule cannot be activated until it has at least one action. Add one and activate the rule then - activation is permanent.';
$string['ruleactivationnoconditions'] = 'A rule cannot be activated until it has at least one condition. Add one and activate the rule then - activation is permanent.';
$string['ruleactive'] = 'Active';
$string['ruleactive_help'] = 'Enable or disable the rule';
$string['ruleadd'] = 'Add rule';
$string['ruleaddedsuccessfully'] = 'Rule added successfully';
$string['rulealreadyactivated'] = 'This rule has already been activated. Activation happens only once - from the rules list you can pause or reactivate it, or delete it entirely.';
$string['rulecopyname'] = '{$a} (copy)';
$string['rulecopynamenumbered'] = '{$a->name} (copy {$a->n})';
$string['ruleduplicated'] = 'Rule duplicated. The copy is inactive and fully editable.';
$string['ruleexecuted'] = 'Executed';
$string['ruleinactive'] = 'Inactive';
$string['rulelocked'] = 'This rule was activated and can no longer be modified. You can pause or reactivate it, or delete it entirely.';
$string['rulelockededitsdiscarded'] = 'This rule is locked, so only its active state was saved - the other changes were discarded.';
$string['rulepaused'] = 'Paused';
$string['rules'] = 'Rules';
$string['rules_help'] = 'Rules are used to define set of conditions and actions that will be executed';
$string['ruleupdatedsuccessfully'] = 'Rule updated successfully';
$string['searchcourseactivitymodules'] = 'Search course activity modules';
$string['selectanactivity'] = 'Select an activity';
$string['sendnotification'] = 'Send notification';
$string['sendnotification_description'] = 'Send notification \'{$a}\' to users';
$string['sendnotification_description_details'] = 'Recipients: {$a->primaryroles}. Copy to: {$a->copyroles}. Message: "{$a->body}"';
$string['task_skipped_plugindisabled'] = 'The plugin is disabled in the Datacurso AI provider; skipping.';
$string['task_skipped_providerupdaterequired'] = 'The Datacurso AI provider is older than 1.7.0; skipping. Update the Datacurso AI provider to 1.7.0 or later.';
$string['taskbatchsize'] = 'Users per batch';
$string['taskbatchsize_desc'] = 'How many enrolled users each scheduled task fetches at a time while it walks a course. The tasks never hold more than this many at once, so a lower value costs less memory per run and more queries; a higher one, the opposite. Courses larger than this value are reported in the task log. Default: 500.';
$string['typemissing'] = 'Missing value "type"';
$string['viewactions'] = 'View actions';
$string['viewconditions'] = 'View conditions';
$string['weeks'] = 'Weeks';
