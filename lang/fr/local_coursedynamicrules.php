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
 * @copyright   2025 Wilber Narvaez <https://datacurso.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Actions';
$string['actions_help'] = 'Les actions servent à définir ce qui sera exécuté lorsque les conditions de la règle sont remplies';
$string['addactions'] = 'Ajouter des actions';
$string['addconditions'] = 'Ajouter des conditions';
$string['after'] = 'Après';
$string['allcourseactivitymodules'] = 'Tous les modules d’activité du cours';
$string['availabilitybusy'] = 'Les restrictions d’accès de cette activité sont en cours de modification par un autre processus. Rien n’a été modifié : réessayez dans un instant.';
$string['availableplaceholders'] = 'Variables disponibles';
$string['backtolistrules'] = 'Retour à la liste des règles';
$string['basedate'] = 'Date de référence';
$string['basedate_help'] = 'Choisissez la date de référence pour évaluer l’inactivité :

* **Depuis la date d’inscription** : Calcule depuis l’inscription de l’utilisateur.
* **Depuis la date de début du cours** : Calcule depuis le début du cours.
* **Depuis l’activation de la règle** : Compte depuis la première activation de la règle. Mettre la règle en pause puis la réactiver ne réinitialise pas le décompte.';
$string['before'] = 'Avant';
$string['checklicensekey'] = 'Vérifier la clé de licence';
$string['cleanupallmodules'] = 'Nettoyer les restrictions d’utilisateur dans toutes les activités';
$string['cleanupallmodules_desc'] = 'Désactivé par défaut. Désactivé, l’effacement, l’export et le nettoyage après une restauration ne couvrent que les cours ayant des règles Smart Rules AI (et les restrictions écrites par le plugin). <strong>Attention : activé, le plugin retire aussi des utilisateurs des restrictions d’accès par utilisateur écrites à la main par les enseignants, dans des cours sans règles</strong> : un effacement retire l’identifiant de la personne et une restauration d’activités depuis un autre site les vide. Une restriction vidée peut laisser l’activité fermée à tous jusqu’à ce qu’un enseignant la modifie.';
$string['complete_activity'] = 'Activité terminée';
$string['complete_activity_condition_info'] = 'Cette condition vérifie quels utilisateurs ont terminé le module d’activité sélectionné.';
$string['complete_activity_description'] = 'Utilisateurs ayant terminé le module d’activité « {$a->moddescription} »';
$string['completiondate'] = 'Date d’achèvement';
$string['componenttargetmissing'] = 'L’activité sélectionnée n’est plus disponible dans ce cours, ce composant ne pourra donc jamais prendre effet.';
$string['conditions'] = 'Conditions';
$string['conditions_help'] = 'Les conditions définissent les critères à satisfaire pour exécuter les actions de la règle';
$string['copiedtoclipboard'] = 'Copié dans le presse‑papiers';
$string['copytoclipboard'] = 'Copier dans le presse‑papiers';
$string['course_inactivity'] = 'Inactivité du cours par intervalles de temps';
$string['course_inactivity_custom_description'] = 'Utilisateurs sans activité dans le cours pendant des intervalles de {$a->intervals} {$a->unit} à partir de {$a->basedate}';
$string['course_inactivity_info'] = 'Cette condition vérifie quels utilisateurs n’ont eu aucune activité dans le cours pendant les intervalles indiqués.';
$string['course_inactivity_recurring_description'] = 'Utilisateurs sans activité dans le cours à des intervalles récurrents de {$a->intervals} {$a->unit} à partir de {$a->basedate}';
$string['course_inactivity_task'] = 'Tâche d’inactivité du cours';
$string['coursedynamicrules:createaction'] = 'Créer des actions';
$string['coursedynamicrules:createcondition'] = 'Créer des conditions';
$string['coursedynamicrules:createrule'] = 'Créer des règles';
$string['coursedynamicrules:deleteaction'] = 'Supprimer des actions';
$string['coursedynamicrules:deletecondition'] = 'Supprimer des conditions';
$string['coursedynamicrules:deleterule'] = 'Supprimer des règles';
$string['coursedynamicrules:manageaction'] = 'Gérer les actions';
$string['coursedynamicrules:managecondition'] = 'Gérer les conditions';
$string['coursedynamicrules:managerule'] = 'Gérer les règles';
$string['coursedynamicrules:notification'] = 'Envoyer une notification';
$string['coursedynamicrules:updateaction'] = 'Mettre à jour les actions';
$string['coursedynamicrules:updatecondition'] = 'Mettre à jour les conditions';
$string['coursedynamicrules:updaterule'] = 'Mettre à jour les règles';
$string['coursedynamicrules:viewaction'] = 'Voir les actions';
$string['coursedynamicrules:viewcondition'] = 'Voir les conditions';
$string['coursedynamicrules:viewrule'] = 'Voir les règles';
$string['courselink'] = 'Lien du cours';
$string['coursemoduleelementnotfound'] = 'Élément de sélection du module d’activité du cours introuvable.';
$string['coursename'] = 'Nom du cours';
$string['coursestartdate'] = 'Date de début du cours';
$string['createaiactivity'] = 'Créer une activité de renforcement par IA';
$string['createaiactivity_action_info'] = 'Cette action demandera au service Datacurso AI de générer une activité de renforcement personnalisée pour les utilisateurs qui remplissent les conditions de la règle.';
$string['createaiactivity_beforemod'] = 'Placer avant l’activité';
$string['createaiactivity_beforemod_help'] = 'Sélectionnez l’activité que la nouvelle ressource doit précéder, ou conservez l’option par défaut pour l’ajouter à la fin de la section.';
$string['createaiactivity_beforemod_none'] = 'Ne pas positionner avant une autre activité';
$string['createaiactivity_description'] = 'Générer une activité de renforcement IA dans la section « {$a->section} » avec le prompt « {$a->prompt} »';
$string['createaiactivity_generateimages'] = 'Générer des images avec l’IA';
$string['createaiactivity_generateimages_label'] = 'Autoriser l’IA à inclure des images générées lorsque cela est pris en charge.';
$string['createaiactivity_placeholders_info'] = 'Variables disponibles : <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'Invite IA';
$string['createaiactivity_prompt_help'] = 'Saisissez l’instruction qui sera envoyée au service d’IA. Vous pouvez inclure des variables qui seront remplacées avant l’envoi.';
$string['createaiactivity_section'] = 'Section du cours';
$string['createrule'] = 'Créer une règle';
$string['customintervals'] = 'Intervalles personnalisés';
$string['customintervals_help'] = 'Saisissez des nombres séparés par des virgules représentant des périodes d’inactivité (ex. « 7,14,30 »).';
$string['datacurso'] = 'Datacurso';
$string['date_from_course_start'] = 'Depuis la date de début du cours';
$string['date_from_enrollment'] = 'Depuis la date d’inscription';
$string['date_from_now'] = 'Depuis l’activation de la règle';
$string['days'] = 'Jours';
$string['deleteactioncheck'] = 'Êtes‑vous absolument sûr de vouloir supprimer complètement cette action ?';
$string['deletecondition'] = 'Supprimer la condition';
$string['deleteconditioncheck'] = 'Êtes‑vous absolument sûr de vouloir supprimer complètement cette condition ?';
$string['deletedaction'] = 'Action supprimée <b>{$a}</b>';
$string['deletedcondition'] = 'Condition supprimée <b>{$a}</b>';
$string['deletedrule'] = 'Règle supprimée <b>{$a}</b>';
$string['deleterule'] = 'Supprimer la règle';
$string['deleterulecheck'] = 'Êtes‑vous absolument sûr de vouloir supprimer complètement cette règle ?';
$string['deletingcondition'] = 'Suppression de la condition « {$a} »';
$string['deletingrule'] = 'Suppression de la règle « {$a} »';
$string['description'] = 'Description';
$string['editactions'] = 'Modifier les actions';
$string['editconditions'] = 'Modifier les conditions';
$string['editrule'] = 'Modifier la règle';
$string['enableactivity'] = 'Activer l’activité';
$string['enableactivity_action_info'] = 'Cette action activera les modules d’activité sélectionnés pour les utilisateurs qui répondent aux critères de la règle.';
$string['enableactivity_alreadygated'] = 'Une autre action ouvre déjà « {$a} », dans cette règle ou une autre. Deux actions ne peuvent pas ouvrir la même activité : Moodle exige que les deux l’aient ouverte pour un étudiant, donc l’ajouter ici la fermerait pour les étudiants auxquels l’autre action l’a ouverte. Choisissez une autre activité. La retirer de l’autre action n’est possible que si la règle de celle-ci n’a jamais été activée.';
$string['enableactivity_description'] = 'Activer les activités « {$a} »';
$string['enableactivity_noactivities'] = 'Activer des activités : aucune choisie pour le moment';
$string['enablegradegreaterthanorequal_help'] = 'Activer la note supérieure ou égale à';
$string['enablegradelessthan'] = 'Activer la note inférieure à';
$string['enrollmentdate'] = 'Date d’inscription';
$string['erasedstudent'] = 'Étudiant';
$string['erasurepending'] = 'Smart Rules AI n’a pas pu terminer l’effacement dans toutes les activités car un autre processus modifiait leurs restrictions d’accès. L’effacement en attente est enregistré et une tâche planifiée le termine.';
$string['erasuretextfailed'] = 'Smart Rules AI n’a pas pu retirer l’étudiant de tous les textes de l’activité {$a}. Modifiez cette activité à la main ; le reste de l’effacement a été effectué.';
$string['errorgradeoutofrange'] = 'La valeur doit être comprise entre {$a->min} et {$a->max}.';
$string['errormaxgradeexceeded'] = 'La note ne peut pas dépasser la note maximale de l’activité.';
$string['errornegativegrade'] = 'La note doit être supérieure ou égale à 0.';
$string['errornocoursemodule'] = 'Vous devez sélectionner une activité de ce cours.';
$string['event:remote_erasure_failed'] = 'L\'effacement distant des requêtes IA échoue toujours';
$string['expectedcompletiondate'] = 'Date d’achèvement prévue';
$string['firstname'] = 'Prénom de l’utilisateur';
$string['fullname'] = 'Nom complet de l’utilisateur';
$string['generalsettings'] = 'Paramètres généraux';
$string['grade'] = 'Note';
$string['grade_in_activity'] = 'Note dans l’activité';
$string['grade_in_activity_condition_info'] = 'Cette condition vérifiera quel utilisateur a obtenu la note spécifiée dans le module d’activité sélectionné.';
$string['grade_in_activity_description'] = 'Pour « {$a->moddescription} », les notes suivantes doivent être obtenues : {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'doit être &#x2265;';
$string['gradegreaterthanorequal_help'] = 'La condition est remplie si la note de l’utilisateur est supérieure ou égale à la valeur spécifiée.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'doit être <';
$string['gradelessthan_help'] = 'La condition est remplie si la note de l’utilisateur est inférieure à la valeur spécifiée.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Heures';
$string['intervaltype'] = 'Type d’intervalle';
$string['intervaltype_help'] = 'Sélectionnez la façon dont l’intervalle sera évalué :

* **Intervalles personnalisés** : pour ajouter des valeurs séparées par des virgules (p. ex., 7,14,30) afin d’évaluer l’inactivité à des moments spécifiques.
* **Intervalle récurrent** : pour évaluer l’inactivité à des intervalles récurrents (p. ex., tous les 7 jours).';
$string['intervalunit'] = 'Unité de temps';
$string['intervalunit_help'] = 'Sélectionnez l’unité de temps pour les intervalles.';
$string['invalidbasedate'] = 'Type de date de référence invalide {$a}';
$string['invalidruleid'] = 'ID de règle invalide';
$string['lastname'] = 'Nom de famille de l’utilisateur';
$string['licensekey'] = 'Clé de licence';
$string['licensekey_desc'] = 'Clé de licence requise pour utiliser ce plugin';
$string['licensekeycompany'] = 'Clé de licence pour : {$a}';
$string['licensekeycompany_desc'] = 'Clé de licence requise pour utiliser ce plugin pour l’entreprise : {$a}';
$string['licensekeyinvalid'] = 'La clé de licence a expiré ou n’est pas valide. Veuillez aller sur <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> pour la renouveler ou en acheter une nouvelle.';
$string['licensekeyvalid'] = 'La clé de licence est valide';
$string['messagebody'] = 'Corps';
$string['messagebody_help'] = 'Les variables suivantes peuvent être incluses dans le message :

* Nom du cours {$a->coursename}
* Nom complet de l’utilisateur {$a->fullname}
* Prénom de l’utilisateur {$a->firstname}
* Nom de famille de l’utilisateur {$a->lastname}
* Nom du module d’activité du cours {$a->modulename}
* Nom de l’instance du module d’activité du cours {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Notification Smart Rules AI';
$string['messagesubject'] = 'Objet';
$string['minutes'] = 'Minutes';
$string['missing_plugins_warning'] = '🔔 Améliorez vos notifications ! Nos plugins <strong>Datacurso Message Hub</strong> vous permettent d’envoyer des notifications via WhatsApp et SMS avec des fournisseurs comme Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">Cliquez ici pour les acheter et les activer maintenant !</a>';
$string['moduleinstancename'] = 'Nom de l’instance du module d’activité du cours';
$string['modulename'] = 'Nom du module d’activité du cours';
$string['months'] = 'Mois';
$string['mustselectonerole'] = 'Vous devez sélectionner au moins un rôle.';
$string['name'] = 'Nom';
$string['no_complete_activity'] = 'Activité non terminée';
$string['no_complete_activity_condition_info'] = 'Cette condition vérifie quel utilisateur n’a pas terminé le module d’activité sélectionné après la date indiquée.';
$string['no_complete_activity_description'] = 'Utilisateurs qui n’ont pas terminé le module d’activité « {$a->moddescription} » après {$a->expectedcompletiondate}';
$string['no_complete_activity_task'] = 'Tâche activité non terminée';
$string['no_course_access'] = 'Aucun accès au cours';
$string['no_course_access_condition_info'] = 'Cette condition vérifie quels utilisateurs n’ont pas accédé à ce cours pendant la période spécifiée.';
$string['no_course_access_description'] = 'Utilisateurs restant plus de {$a->periodvalue} {$a->periodunit} sans accéder à ce cours.';
$string['no_course_access_task'] = 'Tâche absence d’accès au cours';
$string['notification_action_info'] = 'Cette action enverra une notification aux utilisateurs qui répondent aux critères de la règle.';
$string['now'] = 'L’activation de la règle';
$string['passgrade'] = 'Achèvement de l’activité avec note de passage';
$string['passgrade_condition_info'] = 'Cette condition vérifie quel utilisateur a terminé le module d’activité sélectionné avec une note de passage.';
$string['passgrade_description'] = 'Utilisateurs ayant terminé le module d’activité « {$a} » avec une note de passage';
$string['period'] = 'Période';
$string['period_help'] = 'La durée minimale pendant laquelle un utilisateur doit rester sans accéder au cours.';
$string['plugin_disabled'] = 'Cette action nécessite que le plugin <strong>{$a->pluginname}</strong> soit activé. Veuillez accéder à la page <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a>, rechercher <strong>{$a->visiblename}</strong> et l’activer.';
$string['plugin_missing'] = 'Cette action nécessite que le plugin <strong>{$a->pluginname}</strong> soit installé et activé. Veuillez le télécharger depuis <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> et l’installer.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'Ce plugin n’est pas disponible, car la licence du produit a expiré ou n’est pas valide. Veuillez vous rendre sur <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> pour la renouveler ou en acheter une nouvelle.';
$string['privacy:export:activitykey'] = 'Le numéro d’identification d’une activité qu’une règle d’IA a générée pour vous. C’est un code calculé à partir de l’action de la règle et de votre identifiant d’utilisateur : votre identifiant ne peut pas en être retrouvé, mais ce code désigne l’activité comme celle générée pour vous ; il fait donc partie de vos données. Il est effacé lorsque vos données sont effacées.';
$string['privacy:export:airequests'] = 'Demandes d\'activités IA conservées par le service de cours (Smart Rules AI)';
$string['privacy:export:airequestsexplained'] = 'Chaque entrée est une demande que ce site a envoyée au service de cours Datacurso pour générer une activité IA pour vous. Pour chaque fil, le service conserve les instructions de l\'activité, la configuration de la demande et l\'activité générée. Un identifiant de fil vide signifie que la demande a été faite avant que le plugin n\'enregistre les identifiants de fil. Lorsque vos données sont effacées, le plugin demande au service d\'effacer ces fils et ne les oublie ici qu\'une fois que le service l\'a confirmé. Une date sous erasurerequested signifie que son effacement a été demandé et que le service de cours ne l\'a pas encore confirmé ; les demandes d\'un cours supprimé figurent dans votre propre contexte.';
$string['privacy:export:namedrestriction'] = 'Restrictions d\'activités vous désignant (Smart Rules AI)';
$string['privacy:export:namedrestrictionexplained'] = 'Votre identifiant d\'utilisateur est désigné dans {$a} restriction(s) d\'accès de cette activité : restriction désignant cette personne ; auteur non déterminé. Elle a pu être écrite par un enseignant ou par une règle. Un effacement de vos données pour ce plugin en retire votre identifiant. Aucune donnée d\'un autre utilisateur n\'est affichée ici.';
$string['privacy:export:pending'] = 'Modifications en attente des restrictions d’accès';
$string['privacy:export:pending:pendingerase'] = 'Votre effacement des restrictions d’accès de cette activité n’a pas encore été effectué. Une tâche le termine.';
$string['privacy:export:pending:pendinggrant'] = 'Une règle attend de vous ajouter aux restrictions d’accès de cette activité.';
$string['privacy:export:pending:pendingrevoke'] = 'Votre retrait des restrictions d’accès de cette activité après la suppression de votre compte n’a pas encore été effectué. Une tâche le termine.';
$string['privacy:export:restorenote'] = 'Restrictions d\'activités qu\'une restauration du cours n\'a pas pu attribuer (Smart Rules AI)';
$string['privacy:export:restorenote:ambiguous'] = 'Lors de la restauration du cours, plus d\'une restriction de cette activité pouvait être celle écrite par la règle ; aucune n\'a donc été attribuée à Smart Rules AI. Votre identifiant d\'utilisateur figure encore dans au moins l\'une d\'elles.';
$string['privacy:export:restorenote:inferred'] = 'Lors de la restauration du cours, la restriction qui liste votre identifiant d\'utilisateur sur cette activité a été attribuée à Smart Rules AI uniquement par déduction, et non à partir d\'un enregistrement de ce que la règle a écrit.';
$string['privacy:export:restorenote:toolarge'] = 'Smart Rules AI n’a pas pu réécrire les restrictions d’accès de cette activité ; votre identifiant d’utilisateur y figure donc encore.';
$string['privacy:export:restorenoteexplained'] = 'Votre identifiant d\'utilisateur est stocké dans une restriction d\'accès de cette activité dont Smart Rules AI ne peut pas prouver qu\'il l\'a écrite. Un effacement de vos données pour ce plugin en retire votre identifiant, sauf si le motif indique que les restrictions sont trop volumineuses : demandez alors à l\'administrateur du site ou à l\'enseignant de les vérifier. Aucune donnée d\'un autre utilisateur n\'est affichée ici.';
$string['privacy:metadata:course_modules:idnumber'] = 'Le numéro d’identification d’une activité générée par une règle d’IA. Le plugin y place une clé calculée à partir de l’action de la règle et de l’identifiant d’utilisateur de l’étudiant (un hachage à clé commençant par cdrai_), afin que la même activité ne soit jamais générée deux fois pour le même étudiant. L’identifiant ne peut pas être retrouvé à partir de la clé, mais la clé en est dérivée ; elle est donc traitée comme une donnée de l’étudiant : elle est exportée avec ses données et effacée lorsque ces données sont effacées. Le texte de cette activité peut nommer l’étudiant : lorsque ces données sont effacées, le nom, l’adresse e-mail, le nom d’utilisateur et le numéro d’identification sont remplacés par un mot neutre.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'Un identifiant aléatoire (UUID) que ce site génère pour chaque requête et envoie avec elle, afin que le service puisse retrouver et effacer la requête même si sa réponse a été perdue. Il ne désigne personne ; il est aussi enregistré sur ce site avec la requête.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Un identifiant aléatoire et permanent de ce site Moodle. Ce plugin ne le définit pas : la connexion Datacurso partagée (aiprovider_datacurso) l’ajoute à la demande d’activité et à l’approbation de son plan. Le service de cours en a besoin pour appliquer la limite de requêtes de chaque site et pour limiter un effacement à ce site.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'L’adresse de ce site Moodle. Ce plugin ne la définit pas, mais la version installée de la connexion Datacurso partagée (aiprovider_datacurso) l’ajoute à chaque requête qu’elle envoie.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Le numéro du locataire Workplace dont la requête utilise la licence. La connexion Datacurso partagée (aiprovider_datacurso) l’ajoute à la requête ; ce plugin ne le définit pas.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Le fuseau horaire du compte sous lequel la requête s’exécute. Ce plugin ne le définit pas : la connexion Datacurso partagée (aiprovider_datacurso) l’ajoute à chaque requête qu’elle envoie. Les règles s’exécutent depuis des tâches planifiées ; c’est donc normalement le fuseau horaire du compte qui exécute la tâche (en général l’administrateur) ou celui du site, et non celui de l’étudiant.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un pseudonyme de l’utilisateur pour qui l’activité de renforcement est générée, et non l’identifiant d’utilisateur Moodle. Ce plugin construit lui-même ce pseudonyme avec la connexion Datacurso partagée (aiprovider_datacurso) et le place dans la requête, jamais l’identifiant réel : l’identifiant réel ne quitte jamais le site, mais toutes les requêtes d’un même étudiant portent le même pseudonyme, ce qui permet au service de les relier. Il est envoyé avec la requête d’activité et avec l’approbation de son plan, afin que l’utilisation soit facturée à cet étudiant et non au compte sous lequel s’exécute la tâche planifiée.';
$string['privacy:metadata:datacurso_course_service'] = 'Le service de cours Datacurso conserve, pour chaque demande d\'activité IA, un fil avec ce qu\'il a reçu et ce qu\'il a produit. L\'effacement de ces fils est demandé au service de cours ; tant que le service ne l\'a pas confirmé, les demandes restent enregistrées sur ce site et l\'effacement est retenté.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'L\'activité que le service a générée pour l\'étudiant.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'Les instructions de l\'activité que le service a reçues pour l\'étudiant.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'La configuration de la demande : langue, génération d\'images et approbation.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'L\'identifiant de l\'étudiant pour qui la demande a été faite.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'Les demandes d\'activités IA que le plugin a envoyées au service de cours pour chaque étudiant, afin de pouvoir les exporter et en demander l\'effacement.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'L\'action de la règle qui a fait la demande.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'Un identifiant aléatoire que ce site a généré pour la requête et envoyé avec elle au service de cours, afin que la requête puisse être retrouvée et effacée même si sa réponse a été perdue. Il ne désigne personne.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'L\'activité générée par la demande, une fois qu\'elle existe.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'Le cours dans lequel la demande a été faite.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'Nombre de fois consécutives où l\'effacement de la requête sur le service de cours a échoué ou n\'a pas pu être vérifié.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'Date de la dernière tentative d\'effacement échouée ou non vérifiée.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'Quand l\'effacement de la demande a été demandé. La demande reste enregistrée jusqu\'à ce que le service de cours confirme l\'effacement.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'L\'identifiant de fil que le service de cours a donné à la demande.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'Quand la demande a été faite.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'L\'étudiant pour qui la demande a été faite.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Restrictions d\'accès qu\'une restauration du cours n\'a pas pu attribuer au plugin, enregistrées pour chaque utilisateur qu\'elles listent afin de l\'en informer dans un export de confidentialité.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'L\'action de la règle à laquelle la restriction peut appartenir, lorsqu\'elle est connue.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'L\'activité dont la restriction d\'accès liste l\'utilisateur.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'Le cours de l\'activité.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Pourquoi la restriction est notée : plus d\'une restriction candidate (ambiguous), attribuée uniquement par déduction (inferred), ou impossible à réécrire lors d\'un effacement (toolarge), ou une modification en attente parce qu\'un autre processus les écrivait (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'Date à laquelle la note a été enregistrée.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'L\'utilisateur que la restriction liste.';
$string['privacy:remotedata'] = 'Données conservées par le service de cours (Smart Rules AI)';
$string['privacy:remotedataexplained'] = 'Ce que le service de cours Datacurso conserve à votre sujet pour les activités IA de ce plugin, tel qu\'il l\'a renvoyé lors de cet export : chaque demande (ses paramètres et le résultat généré), la consommation d\'IA de chaque demande (opération, modèle et jetons) et les messages de chaque conversation. Seuls les fils enregistrés sur ce site pour vous sont demandés.';
$string['privacy:remotedataunavailable'] = 'Les données conservées par le service de cours Datacurso n\'ont pas pu être récupérées lors de cet export (le service n\'était pas disponible ou le fournisseur d\'IA est désactivé). Les demandes enregistrées sur ce site sont listées ci-dessus ; demandez à l\'administrateur du site de refaire l\'export pour les inclure.';
$string['provider_not_enabled_warning'] = 'Activez les notifications avec <strong>Datacurso Message Hub</strong> pour que cette action envoie des notifications via WhatsApp et SMS avec des fournisseurs comme Twilio.
Vous pouvez l’activer depuis <a href="{$a}" target="_blank">Paramètres des notifications</a> en recherchant <strong>Smart Rules AI notification</strong>.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">Voir la documentation pour plus d’informations.</a>';
$string['providerupdaterequired'] = 'Smart Rules AI n’est pas disponible pour le moment. Veuillez contacter l’administrateur du site.';
$string['providerupdaterequired_admin'] = 'Smart Rules AI nécessite le fournisseur d’IA Datacurso (aiprovider_datacurso) 1.7.0 ou ultérieur. La version installée est plus ancienne, Smart Rules AI est donc en pause : aucune règle ne s’exécute et ses pages restent fermées. Mettez à jour le fournisseur d’IA Datacurso vers la version 1.7.0 ou ultérieure pour l’utiliser à nouveau.';
$string['recurringinterval'] = 'Intervalle récurrent';
$string['recurringinterval_help'] = 'Saisissez une valeur numérique représentant un intervalle récurrent d’inactivité (par ex. « 7 » pour tous les 7 jours d’inactivité).';
$string['remote_erasure_task'] = 'Envoyer au service de cours les effacements en attente des demandes d\'activités IA';
$string['remoteerasurepending'] = 'Effacements en attente sur le service de cours';
$string['remoteerasurepending_attempts'] = 'Tentatives échouées';
$string['remoteerasurepending_desc'] = 'Étudiants dont l\'effacement des requêtes IA sur le service de cours est en attente depuis plus de {$a} jour(s). La tâche planifiée continue de les envoyer ; un effacement n\'est considéré comme fait que lorsque le service le confirme et qu\'un export ne renvoie plus les données.';
$string['remoteerasurepending_firstrequested'] = 'En attente depuis';
$string['remoteerasurepending_lastfailure'] = 'Dernier échec';
$string['remoteerasurepending_more'] = 'Et {$a} de plus.';
$string['remoteerasurepending_none'] = 'Aucun effacement n\'est en attente depuis plus longtemps.';
$string['remoteerasurepending_requests'] = 'Requêtes';
$string['remoteerasurepending_summary'] = '{$a} étudiant(s) avec un effacement en attente depuis plus longtemps.';
$string['remoteerasurepending_user'] = 'Id de l\'utilisateur';
$string['remoteerasurependingdays'] = 'Jours avant de signaler un effacement en attente';
$string['remoteerasurependingdays_desc'] = 'Un effacement de requêtes IA sur le service de cours toujours en attente après ce nombre de jours est listé ci-dessous, pour pouvoir le suivre. Par défaut : 7.';
$string['remoteerasurependingdays_invalid'] = 'Saisissez un nombre entier de jours, au moins 1.';
$string['rolestonotify'] = 'Rôles à notifier';
$string['rolestonotify_help'] = 'Sélectionnez les rôles que l’utilisateur doit avoir pour recevoir la notification. Vous devez en sélectionner au moins un.';
$string['ruleactive'] = 'Active';
$string['ruleactive_help'] = 'Activer ou désactiver la règle';
$string['ruleadd'] = 'Ajouter une règle';
$string['ruleaddedsuccessfully'] = 'Règle ajoutée avec succès';
$string['ruleinactive'] = 'Inactive';
$string['rules'] = 'Règles';
$string['rules_help'] = 'Les règles servent à définir un ensemble de conditions et d’actions qui seront exécutées';
$string['ruleupdatedsuccessfully'] = 'Règle mise à jour avec succès';
$string['searchcourseactivitymodules'] = 'Rechercher des modules d’activité du cours';
$string['selectanactivity'] = 'Sélectionner une activité';
$string['sendnotification'] = 'Envoyer une notification';
$string['sendnotification_description'] = 'Envoyer la notification « {$a} » aux utilisateurs';
$string['task_skipped_plugindisabled'] = 'Le plugin est désactivé dans le fournisseur d’IA Datacurso ; exécution ignorée.';
$string['task_skipped_providerupdaterequired'] = 'Le fournisseur d’IA Datacurso est antérieur à 1.7.0 ; exécution ignorée. Mettez à jour le fournisseur d’IA Datacurso vers la version 1.7.0 ou ultérieure.';
$string['typemissing'] = 'Valeur « type » manquante';
$string['weeks'] = 'Semaines';
