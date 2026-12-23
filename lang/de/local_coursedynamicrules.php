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

$string['actions'] = 'Aktionen';
$string['actions_help'] = 'Aktionen definieren die Vorgänge, die ausgeführt werden, wenn die Bedingungen der Regel erfüllt sind';
$string['addactions'] = 'Aktionen hinzufügen';
$string['addconditions'] = 'Bedingungen hinzufügen';
$string['after'] = 'Nach';
$string['allcourseactivitymodules'] = 'Alle Kurs-Aktivitätsmodule';
$string['availabilitybusy'] = 'Die Zugangsbeschränkungen dieser Aktivität werden gerade von einem anderen Prozess geändert. Es wurde nichts geändert: Versuchen Sie es gleich noch einmal.';
$string['availableplaceholders'] = 'Verfügbare Platzhalter';
$string['backtolistrules'] = 'Zurück zur Regelnliste';
$string['basedate'] = 'Basisdatum';
$string['basedate_help'] = 'Wählen Sie das Referenzdatum zur Bewertung der Inaktivität:

* **Ab Einschreibedatum**: Berechnet ab dem Zeitpunkt der Einschreibung.
* **Ab Kursbeginn**: Berechnet ab dem Kursstartdatum.
* **Ab Aktivierung der Regel**: Zählt ab dem Zeitpunkt, an dem die Regel zum ersten Mal aktiviert wurde. Pausieren und erneutes Aktivieren setzen die Zählung nicht zurück.';
$string['before'] = 'Vor';
$string['checklicensekey'] = 'Lizenzschlüssel prüfen';
$string['cleanupallmodules'] = 'Nutzerbeschränkungen in allen Aktivitäten bereinigen';
$string['cleanupallmodules_desc'] = 'Standardmäßig aus. Ausgeschaltet erfassen Löschung, Export und die Bereinigung nach einer Wiederherstellung nur Kurse mit Regeln von Smart Rules AI (und die vom Plugin geschriebenen Beschränkungen). <strong>Warnung: Eingeschaltet entfernt das Plugin auch Nutzer/innen aus den von Lehrenden von Hand angelegten nutzerbezogenen Zugangsbeschränkungen in Kursen ohne Regeln</strong>: Eine Datenschutzlöschung entfernt die ID der Person, und eine Wiederherstellung von Aktivitäten von einer anderen Website leert sie. Eine geleerte Beschränkung kann die Aktivität für alle sperren, bis eine Lehrperson sie bearbeitet.';
$string['complete_activity'] = 'Aktivität abgeschlossen';
$string['complete_activity_condition_info'] = 'Diese Bedingung prüft, welche Nutzer das ausgewählte Aktivitätsmodul abgeschlossen haben.';
$string['complete_activity_description'] = 'Nutzer, die das Aktivitätsmodul "{$a->moddescription}" abgeschlossen haben';
$string['completiondate'] = 'Abschlussdatum';
$string['componenttargetmissing'] = 'Die ausgewählte Aktivität ist in diesem Kurs nicht mehr verfügbar, daher kann diese Komponente niemals wirksam werden.';
$string['conditions'] = 'Bedingungen';
$string['conditions_help'] = 'Bedingungen definieren die Kriterien, die erfüllt sein müssen, damit die Regelaktionen ausgeführt werden';
$string['copiedtoclipboard'] = 'In die Zwischenablage kopiert';
$string['copytoclipboard'] = 'In die Zwischenablage kopieren';
$string['course_inactivity'] = 'Kursinaktivität in Zeitintervallen';
$string['course_inactivity_custom_description'] = 'Nutzer ohne Aktivität im Kurs über Intervalle von {$a->intervals} {$a->unit} ab {$a->basedate}';
$string['course_inactivity_info'] = 'Diese Bedingung prüft, welche Nutzer innerhalb der angegebenen Zeitintervalle keine Aktivität im Kurs hatten.';
$string['course_inactivity_recurring_description'] = 'Nutzer ohne Aktivität im Kurs in wiederkehrenden Intervallen von {$a->intervals} {$a->unit} ab {$a->basedate}';
$string['course_inactivity_task'] = 'Aufgabe Kursinaktivität';
$string['coursedynamicrules:createaction'] = 'Aktionen erstellen';
$string['coursedynamicrules:createcondition'] = 'Bedingungen erstellen';
$string['coursedynamicrules:createrule'] = 'Regeln erstellen';
$string['coursedynamicrules:deleteaction'] = 'Aktionen löschen';
$string['coursedynamicrules:deletecondition'] = 'Bedingungen löschen';
$string['coursedynamicrules:deleterule'] = 'Regeln löschen';
$string['coursedynamicrules:manageaction'] = 'Aktionen verwalten';
$string['coursedynamicrules:managecondition'] = 'Bedingungen verwalten';
$string['coursedynamicrules:managerule'] = 'Regeln verwalten';
$string['coursedynamicrules:notification'] = 'Benachrichtigung senden';
$string['coursedynamicrules:updateaction'] = 'Aktionen aktualisieren';
$string['coursedynamicrules:updatecondition'] = 'Bedingungen aktualisieren';
$string['coursedynamicrules:updaterule'] = 'Regeln aktualisieren';
$string['coursedynamicrules:viewaction'] = 'Aktionen anzeigen';
$string['coursedynamicrules:viewcondition'] = 'Bedingungen anzeigen';
$string['coursedynamicrules:viewrule'] = 'Regeln anzeigen';
$string['courselink'] = 'Kurslink';
$string['coursemoduleelementnotfound'] = 'Auswahlelement für Kurs-Aktivitätsmodul nicht gefunden.';
$string['coursename'] = 'Kursname';
$string['coursestartdate'] = 'Kursbeginn';
$string['createaiactivity'] = 'KI-Verstärkungsaktivität erstellen';
$string['createaiactivity_action_info'] = 'Diese Aktion fordert den Datacurso-AI-Dienst auf, eine personalisierte Verstärkungsaktivität für Nutzer zu generieren, die die Regelbedingungen erfüllen.';
$string['createaiactivity_beforemod'] = 'Vor Aktivität einfügen';
$string['createaiactivity_beforemod_help'] = 'Wählen Sie die Aktivität aus, vor der die neue Ressource eingefügt werden soll, oder lassen Sie die Standardoption, um sie am Ende des Abschnitts hinzuzufügen.';
$string['createaiactivity_beforemod_none'] = 'Nicht vor eine andere Aktivität positionieren';
$string['createaiactivity_description'] = 'Erzeuge eine KI-Verstärkungsaktivität im Abschnitt "{$a->section}" mit dem Prompt "{$a->prompt}"';
$string['createaiactivity_generateimages'] = 'Bilder mit KI generieren';
$string['createaiactivity_generateimages_label'] = 'Erlauben, dass die KI bei Unterstützung generierte Bilder einbezieht.';
$string['createaiactivity_placeholders_info'] = 'Verfügbare Platzhalter: <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'KI-Prompt';
$string['createaiactivity_prompt_help'] = 'Geben Sie die Anweisung ein, die an den KI-Dienst gesendet wird. Sie können Platzhalter einfügen, die vor dem Senden ersetzt werden.';
$string['createaiactivity_section'] = 'Kursabschnitt';
$string['createrule'] = 'Regel erstellen';
$string['customintervals'] = 'Benutzerdefinierte Intervalle';
$string['customintervals_help'] = 'Geben Sie durch Komma getrennte Zahlen für Inaktivitätszeiträume ein (z. B. "7,14,30").';
$string['datacurso'] = 'Datacurso';
$string['date_from_course_start'] = 'Ab Kursbeginn';
$string['date_from_enrollment'] = 'Ab Einschreibedatum';
$string['date_from_now'] = 'Ab Aktivierung der Regel';
$string['days'] = 'Tage';
$string['deleteactioncheck'] = 'Sind Sie absolut sicher, dass Sie diese Aktion vollständig löschen möchten?';
$string['deletecondition'] = 'Bedingung löschen';
$string['deleteconditioncheck'] = 'Sind Sie absolut sicher, dass Sie diese Bedingung vollständig löschen möchten?';
$string['deletedaction'] = 'Aktion gelöscht <b>{$a}</b>';
$string['deletedcondition'] = 'Bedingung gelöscht <b>{$a}</b>';
$string['deletedrule'] = 'Regel gelöscht <b>{$a}</b>';
$string['deleterule'] = 'Regel löschen';
$string['deleterulecheck'] = 'Sind Sie absolut sicher, dass Sie diese Regel vollständig löschen möchten?';
$string['deletingcondition'] = 'Bedingung wird gelöscht "{$a}"';
$string['deletingrule'] = 'Regel wird gelöscht "{$a}"';
$string['description'] = 'Beschreibung';
$string['editactions'] = 'Aktionen bearbeiten';
$string['editconditions'] = 'Bedingungen bearbeiten';
$string['editrule'] = 'Regel bearbeiten';
$string['enableactivity'] = 'Aktivität aktivieren';
$string['enableactivity_action_info'] = 'Diese Aktion aktiviert ausgewählte Aktivitätsmodule für Nutzer, die die Regelkriterien erfüllen.';
$string['enableactivity_alreadygated'] = 'Eine andere Aktion gibt "{$a}" bereits frei, in dieser oder einer anderen Regel. Zwei Aktionen können dieselbe Aktivität nicht freigeben: Moodle verlangt, dass beide sie für einen Nutzer freigegeben haben, daher würde das Hinzufügen hier sie für die Nutzer der anderen Aktion schließen. Wählen Sie eine andere Aktivität. Aus der anderen Aktion lässt sie sich nur lösen, solange deren Regel nie aktiviert wurde.';
$string['enableactivity_description'] = 'Aktivitäten aktivieren "{$a}"';
$string['enableactivity_noactivities'] = 'Aktivitäten freigeben: noch keine ausgewählt';
$string['enablegradegreaterthanorequal_help'] = 'Note größer oder gleich aktivieren';
$string['enablegradelessthan'] = 'Note kleiner als aktivieren';
$string['enrollmentdate'] = 'Einschreibedatum';
$string['erasedstudent'] = 'Teilnehmer/in';
$string['erasurepending'] = 'Smart Rules AI konnte die Löschung nicht in allen Aktivitäten abschließen, weil ein anderer Prozess deren Zugangsbeschränkungen geändert hat. Die ausstehende Löschung ist vermerkt und wird von einer geplanten Aufgabe abgeschlossen.';
$string['erasuretextfailed'] = 'Smart Rules AI konnte die Person nicht aus allen Texten der Aktivität {$a} entfernen. Bearbeiten Sie diese Aktivität von Hand; der Rest der Löschung wurde ausgeführt.';
$string['errorgradeoutofrange'] = 'Der Wert muss zwischen {$a->min} und {$a->max} liegen.';
$string['errormaxgradeexceeded'] = 'Die Note darf die Maximalpunktzahl der Aktivität nicht überschreiten.';
$string['errornegativegrade'] = 'Die Note muss 0 oder größer sein.';
$string['errornocoursemodule'] = 'Sie müssen eine Aktivität aus diesem Kurs auswählen.';
$string['event:remote_erasure_failed'] = 'Entfernte Löschung von KI-Anfragen schlägt weiterhin fehl';
$string['expectedcompletiondate'] = 'Voraussichtliches Abschlussdatum';
$string['firstname'] = 'Vorname des Nutzers';
$string['fullname'] = 'Vollständiger Name des Nutzers';
$string['generalsettings'] = 'Allgemeine Einstellungen';
$string['grade'] = 'Note';
$string['grade_in_activity'] = 'Note in Aktivität';
$string['grade_in_activity_condition_info'] = 'Diese Bedingung prüft, welcher Nutzer die angegebene Note im ausgewählten Aktivitätsmodul erreicht hat.';
$string['grade_in_activity_description'] = 'Für "{$a->moddescription}" müssen folgende Noten erreicht werden: {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'muss &#x2265; sein';
$string['gradegreaterthanorequal_help'] = 'Die Bedingung ist erfüllt, wenn die Note des Nutzers größer oder gleich dem angegebenen Wert ist.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'muss < sein';
$string['gradelessthan_help'] = 'Die Bedingung ist erfüllt, wenn die Note des Nutzers kleiner als der angegebene Wert ist.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Stunden';
$string['intervaltype'] = 'Intervalltyp';
$string['intervaltype_help'] = 'Wählen Sie, wie das Intervall bewertet wird:

* **Benutzerdefinierte Intervalle**: Kommagetrennte Werte (z. B. 7,14,30), um Inaktivität zu bestimmten Zeitpunkten zu bewerten.
* **Wiederkehrendes Intervall**: Inaktivität in wiederkehrenden Intervallen (z. B. alle 7 Tage) bewerten.';
$string['intervalunit'] = 'Zeiteinheit';
$string['intervalunit_help'] = 'Wählen Sie die Zeiteinheit für die Intervalle.';
$string['invalidbasedate'] = 'Ungültiger Basisdatumstyp {$a}';
$string['invalidruleid'] = 'Ungültige Regel-ID';
$string['lastname'] = 'Nachname des Nutzers';
$string['licensekey'] = 'Lizenzschlüssel';
$string['licensekey_desc'] = 'Für die Nutzung dieses Plugins ist ein Lizenzschlüssel erforderlich';
$string['licensekeycompany'] = 'Lizenzschlüssel für: {$a}';
$string['licensekeycompany_desc'] = 'Lizenzschlüssel zur Nutzung dieses Plugins für das Unternehmen: {$a}';
$string['licensekeyinvalid'] = 'Der Lizenzschlüssel ist abgelaufen oder ungültig. Bitte gehen Sie zu <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a>, um ihn zu erneuern oder einen neuen zu erwerben.';
$string['licensekeyvalid'] = 'Lizenzschlüssel ist gültig';
$string['messagebody'] = 'Nachrichtentext';
$string['messagebody_help'] = 'Die folgenden Platzhalter können in der Nachricht verwendet werden:

* Kursname {$a->coursename}
* Vollständiger Nutzername {$a->fullname}
* Nutzer-Vorname {$a->firstname}
* Nutzer-Nachname {$a->lastname}
* Name des Kurs-Aktivitätsmoduls {$a->modulename}
* Name der Instanz des Kurs-Aktivitätsmoduls {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Smart Rules AI Benachrichtigung';
$string['messagesubject'] = 'Betreff';
$string['minutes'] = 'Minuten';
$string['missing_plugins_warning'] = '🔔 Verbessern Sie Ihre Benachrichtigungen! Unsere <strong>Datacurso Message Hub</strong>-Plugins ermöglichen das Senden von Benachrichtigungen über WhatsApp und SMS mit Anbietern wie Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">Klicken Sie hier, um sie jetzt zu kaufen und zu aktivieren!</a>';
$string['moduleinstancename'] = 'Name der Instanz des Kurs-Aktivitätsmoduls';
$string['modulename'] = 'Name des Kurs-Aktivitätsmoduls';
$string['months'] = 'Monate';
$string['mustselectonerole'] = 'Sie müssen mindestens eine Rolle auswählen.';
$string['name'] = 'Name';
$string['no_complete_activity'] = 'Aktivität nicht abgeschlossen';
$string['no_complete_activity_condition_info'] = 'Diese Bedingung prüft, welcher Nutzer das ausgewählte Aktivitätsmodul nach dem angegebenen Datum nicht abgeschlossen hat.';
$string['no_complete_activity_description'] = 'Nutzer, die das Aktivitätsmodul "{$a->moddescription}" nach {$a->expectedcompletiondate} nicht abgeschlossen haben';
$string['no_complete_activity_task'] = 'Aufgabe Nicht abgeschlossene Aktivität';
$string['no_course_access'] = 'Kein Kurszugriff';
$string['no_course_access_condition_info'] = 'Diese Bedingung prüft, welche Nutzer innerhalb des angegebenen Zeitraums nicht auf diesen Kurs zugegriffen haben.';
$string['no_course_access_description'] = 'Nutzer, die mehr als {$a->periodvalue} {$a->periodunit} benötigen, ohne auf diesen Kurs zuzugreifen.';
$string['no_course_access_task'] = 'Aufgabe Kein Kurszugriff';
$string['notification_action_info'] = 'Diese Aktion sendet eine Benachrichtigung an Nutzer, die die Regelkriterien erfüllen.';
$string['now'] = 'Der Aktivierung der Regel';
$string['passgrade'] = 'Aktivitätsabschluss mit Bestehensnote';
$string['passgrade_condition_info'] = 'Diese Bedingung prüft, welcher Nutzer das ausgewählte Aktivitätsmodul mit Bestehensnote abgeschlossen hat.';
$string['passgrade_description'] = 'Nutzer, die das Aktivitätsmodul "{$a}" mit Bestehensnote abgeschlossen haben';
$string['period'] = 'Zeitraum';
$string['period_help'] = 'Die Mindestzeit, die ein Nutzer ohne Zugriff auf den Kurs verbringen muss.';
$string['plugin_disabled'] = 'Für diese Aktion muss das Plugin <strong>{$a->pluginname}</strong> aktiviert sein. Gehen Sie zur Seite <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a>, suchen Sie <strong>{$a->visiblename}</strong> und aktivieren Sie es.';
$string['plugin_missing'] = 'Für diese Aktion muss das Plugin <strong>{$a->pluginname}</strong> installiert und aktiviert sein. Laden Sie es von <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> herunter und installieren Sie es.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'Dieses Plugin ist nicht verfügbar, da die Produktlizenz abgelaufen oder ungültig ist. Bitte gehen Sie zu <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a>, um sie zu erneuern oder eine neue zu erwerben.';
$string['privacy:export:activitykey'] = 'Die ID-Nummer einer Aktivität, die eine KI-Regel für Sie erzeugt hat. Sie ist ein Code, der aus der Aktion der Regel und Ihrer Nutzer-ID berechnet wird: Ihre ID lässt sich daraus nicht zurückgewinnen, aber der Code kennzeichnet die Aktivität als die für Sie erzeugte und gehört daher zu Ihren Daten. Er wird gelöscht, wenn Ihre Daten gelöscht werden.';
$string['privacy:export:airequests'] = 'Vom Kursdienst gespeicherte KI-Aktivitätsanfragen (Smart Rules AI)';
$string['privacy:export:airequestsexplained'] = 'Jeder Eintrag ist eine Anfrage, die diese Website an den Datacurso-Kursdienst gesendet hat, um eine KI-Aktivität für Sie zu erzeugen. Zu jedem Thread speichert der Dienst die Aktivitätsanweisungen, die Konfiguration der Anfrage und die erzeugte Aktivität. Eine leere Thread-ID bedeutet, dass die Anfrage gestellt wurde, bevor das Plugin Thread-IDs gespeichert hat. Wenn Ihre Daten gelöscht werden, bittet das Plugin den Dienst, diese Threads zu löschen, und vergisst sie hier erst, wenn der Dienst dies bestätigt. Ein Datum unter erasurerequested bedeutet, dass die Löschung angefordert wurde und der Kursdienst sie noch nicht bestätigt hat; Anfragen eines gelöschten Kurses werden in Ihrem eigenen Kontext aufgeführt.';
$string['privacy:export:namedrestriction'] = 'Aktivitätseinschränkungen, die Sie nennen (Smart Rules AI)';
$string['privacy:export:namedrestrictionexplained'] = 'Ihre Nutzer-ID wird in {$a} Zugriffseinschränkung(en) dieser Aktivität genannt: Einschränkung, die diese Person nennt; Urheberschaft nicht festgestellt. Sie kann von einer Lehrkraft oder von einer Regel stammen. Eine Löschung Ihrer Daten für dieses Plugin entfernt Ihre ID daraus. Hier werden keine Daten anderer Nutzer/innen angezeigt.';
$string['privacy:export:pending'] = 'Ausstehende Änderungen an Zugangsbeschränkungen';
$string['privacy:export:pending:pendingerase'] = 'Ihre Löschung aus den Zugangsbeschränkungen dieser Aktivität ist noch nicht erfolgt. Eine Aufgabe schließt sie ab.';
$string['privacy:export:pending:pendinggrant'] = 'Eine Regel wartet darauf, Sie zu den Zugangsbeschränkungen dieser Aktivität hinzuzufügen.';
$string['privacy:export:pending:pendingrevoke'] = 'Ihre Entfernung aus den Zugangsbeschränkungen dieser Aktivität nach der Löschung Ihres Kontos ist noch nicht erfolgt. Eine Aufgabe schließt sie ab.';
$string['privacy:export:restorenote'] = 'Aktivitätseinschränkungen, die eine Kurswiederherstellung nicht zuordnen konnte (Smart Rules AI)';
$string['privacy:export:restorenote:ambiguous'] = 'Bei der Wiederherstellung des Kurses konnte mehr als eine Einschränkung dieser Aktivität diejenige sein, die die Regel geschrieben hat, daher wurde keine davon Smart Rules AI zugeordnet. Ihre Nutzer-ID steht weiterhin in mindestens einer davon.';
$string['privacy:export:restorenote:inferred'] = 'Bei der Wiederherstellung des Kurses wurde die Einschränkung, die Ihre Nutzer-ID in dieser Aktivität enthält, Smart Rules AI nur durch Ableitung zugeordnet, nicht anhand eines Nachweises dessen, was die Regel geschrieben hat.';
$string['privacy:export:restorenote:toolarge'] = 'Die Zugriffseinschränkungen dieser Aktivität konnten von Smart Rules AI nicht neu geschrieben werden, daher ist Ihre Nutzer-ID weiterhin darin enthalten.';
$string['privacy:export:restorenoteexplained'] = 'Ihre Nutzer-ID ist in einer Zugriffseinschränkung dieser Aktivität gespeichert, von der Smart Rules AI nicht nachweisen kann, dass es sie geschrieben hat. Eine Löschung Ihrer Daten für dieses Plugin entfernt Ihre ID daraus, außer der Grund lautet, dass die Einschränkungen zu groß sind: Bitten Sie dann die Administration der Website oder die Lehrkraft, sie zu prüfen. Hier werden keine Daten anderer Nutzer/innen angezeigt.';
$string['privacy:metadata:course_modules:idnumber'] = 'Die ID-Nummer einer Aktivität, die von einer KI-Regel erzeugt wurde. Das Plugin setzt sie auf einen Schlüssel, der aus der Aktion der Regel und der Nutzer-ID der Teilnehmerin oder des Teilnehmers berechnet wird (ein verschlüsselter Hash, der mit cdrai_ beginnt), damit dieselbe Aktivität für dieselbe Person nie zweimal erzeugt wird. Die Nutzer-ID lässt sich aus dem Schlüssel nicht zurückgewinnen, aber der Schlüssel ist von ihr abgeleitet und wird daher als Daten dieser Person behandelt: Er wird mit ihren Daten exportiert und gelöscht, wenn diese Daten gelöscht werden. Der Text dieser Aktivität kann die Person nennen: Beim Löschen dieser Daten werden Name, E-Mail-Adresse, Anmeldename und ID-Nummer durch ein neutrales Wort ersetzt.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'Eine zufällige ID (UUID), die diese Website für jede Anfrage erzeugt und mit ihr sendet, damit der Dienst die Anfrage auch dann finden und löschen kann, wenn ihre Antwort verloren ging. Sie bezeichnet niemanden; sie wird mit der Anfrage auch auf dieser Website gespeichert.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Eine dauerhafte, zufällige Kennung dieser Moodle-Website. Dieses Plugin setzt sie nicht: Die gemeinsame Datacurso-Verbindung (aiprovider_datacurso) fügt sie der Anfrage nach der Aktivität und der Freigabe ihres Plans hinzu. Der Kursdienst benötigt sie, um das Anfragelimit je Website anzuwenden und eine Löschung auf diese Website zu beschränken.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'Die Adresse dieser Moodle-Website. Dieses Plugin setzt sie nicht, aber die installierte Version der gemeinsamen Datacurso-Verbindung (aiprovider_datacurso) fügt sie jeder Anfrage hinzu, die sie sendet.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Die Nummer des Workplace-Mandanten, dessen Lizenz die Anfrage verwendet. Die gemeinsame Datacurso-Verbindung (aiprovider_datacurso) fügt sie der Anfrage hinzu; dieses Plugin setzt sie nicht.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Die Zeitzone des Kontos, unter dem die Anfrage läuft. Dieses Plugin setzt sie nicht: Die gemeinsame Datacurso-Verbindung (aiprovider_datacurso) fügt sie jeder Anfrage hinzu, die sie sendet. Regeln laufen in geplanten Aufgaben, daher ist es normalerweise die Zeitzone des Kontos, unter dem die Aufgabe läuft (meist die Administration), oder die Standardzeitzone der Website, nicht die der Teilnehmerin oder des Teilnehmers.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Ein Pseudonym der Nutzerin bzw. des Nutzers, für die bzw. den die Verstärkungsaktivität erzeugt wird, nicht die Moodle-Nutzer-ID. Dieses Plugin bildet dieses Pseudonym selbst mit der gemeinsamen Datacurso-Verbindung (aiprovider_datacurso) und legt es in die Anfrage, nie die echte ID: Die echte ID verlässt die Website nie, aber alle Anfragen derselben Person tragen dasselbe Pseudonym, sodass der Dienst sie verknüpfen kann. Es wird mit der Aktivitätsanfrage und mit der Freigabe ihres Plans gesendet, damit die Nutzung dieser Person und nicht dem Konto der geplanten Aufgabe berechnet wird.';
$string['privacy:metadata:datacurso_course_service'] = 'Der Datacurso-Kursdienst speichert zu jeder KI-Aktivitätsanfrage einen Thread mit dem, was er erhalten und erzeugt hat. Die Löschung dieser Threads wird beim Kursdienst angefordert; bis der Dienst sie bestätigt, bleiben die Anfragen auf dieser Website gespeichert und die Löschung wird erneut versucht.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'Die Aktivität, die der Dienst für die/den Teilnehmer/in erzeugt hat.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'Die Aktivitätsanweisungen, die der Dienst für die/den Teilnehmer/in erhalten hat.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'Die Konfiguration der Anfrage: Sprache, Bilderzeugung und Freigabe.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'Die ID der/des Teilnehmer/in, für die/den die Anfrage gestellt wurde.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'Die KI-Aktivitätsanfragen, die das Plugin für jede/n Teilnehmer/in an den Kursdienst gesendet hat, damit sie exportiert und ihre Löschung angefordert werden können.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'Die Regelaktion, die die Anfrage gestellt hat.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'Eine zufällige ID, die diese Website für die Anfrage erzeugt und mit ihr an den Kursdienst gesendet hat, damit die Anfrage auch dann gefunden und gelöscht werden kann, wenn ihre Antwort verloren ging. Sie bezeichnet niemanden.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'Die durch die Anfrage erzeugte Aktivität, sobald sie existiert.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'Der Kurs, in dem die Anfrage gestellt wurde.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'Wie oft in Folge die Löschung der Anfrage beim Kursdienst fehlgeschlagen ist oder nicht überprüft werden konnte.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'Wann der letzte fehlgeschlagene oder nicht überprüfte Löschversuch stattfand.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'Wann die Löschung der Anfrage angefordert wurde. Die Anfrage bleibt gespeichert, bis der Kursdienst die Löschung bestätigt.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'Die Thread-ID, die der Kursdienst der Anfrage gegeben hat.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'Wann die Anfrage gestellt wurde.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'Die/der Teilnehmer/in, für die/den die Anfrage gestellt wurde.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Zugriffseinschränkungen, die eine Kurswiederherstellung dem Plugin nicht zuordnen konnte, für jede/n darin aufgeführte/n Nutzer/in vermerkt, damit sie/er in einem Datenschutzexport darüber informiert wird.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'Die Regelaktion, zu der die Einschränkung gehören kann, sofern bekannt.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'Die Aktivität, deren Zugriffseinschränkung die Nutzerin/den Nutzer aufführt.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'Der Kurs der Aktivität.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Warum die Einschränkung vermerkt ist: mehr als eine mögliche Einschränkung (ambiguous), nur durch Ableitung zugeordnet (inferred) oder konnte bei einer Löschung nicht neu geschrieben werden (toolarge) oder eine Änderung, die wartet, weil ein anderer Prozess sie bearbeitet hat (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'Wann der Vermerk gespeichert wurde.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'Die Nutzerin/der Nutzer, die/den die Einschränkung aufführt.';
$string['privacy:remotedata'] = 'Vom Kursdienst gespeicherte Daten (Smart Rules AI)';
$string['privacy:remotedataexplained'] = 'Was der Datacurso-Kursdienst für die KI-Aktivitäten dieses Plugins über Sie speichert, so wie er es bei diesem Export zurückgegeben hat: jede Anfrage (ihre Einstellungen und das erzeugte Ergebnis), der KI-Verbrauch jeder Anfrage (Vorgang, Modell und Tokens) und die Nachrichten jeder Unterhaltung. Angefragt werden nur die Threads, die auf dieser Website für Sie gespeichert sind.';
$string['privacy:remotedataunavailable'] = 'Die vom Datacurso-Kursdienst gespeicherten Daten konnten bei diesem Export nicht abgerufen werden (der Dienst war nicht erreichbar oder der KI-Anbieter ist deaktiviert). Die auf dieser Website gespeicherten Anfragen sind oben aufgeführt; bitten Sie die Administration, den Export zu wiederholen, um sie einzuschließen.';
$string['provider_not_enabled_warning'] = 'Aktivieren Sie Benachrichtigungen mit <strong>Datacurso Message Hub</strong>, damit diese Aktion Benachrichtigungen über WhatsApp und SMS mit Anbietern wie Twilio sendet.
Sie können dies unter <a href="{$a}" target="_blank">Benachrichtigungseinstellungen</a> aktivieren, indem Sie nach <strong>Smart Rules AI notification</strong> suchen.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">Weitere Informationen finden Sie in der Dokumentation.</a>';
$string['providerupdaterequired'] = 'Smart Rules AI ist derzeit nicht verfügbar. Bitte wenden Sie sich an die Administration der Website.';
$string['providerupdaterequired_admin'] = 'Smart Rules AI benötigt den Datacurso-KI-Anbieter (aiprovider_datacurso) 1.7.0 oder neuer. Die installierte Version ist älter, daher ist Smart Rules AI pausiert: Es werden keine Regeln ausgeführt und die Seiten bleiben geschlossen. Aktualisieren Sie den Datacurso-KI-Anbieter auf 1.7.0 oder neuer, um es wieder zu nutzen.';
$string['recurringinterval'] = 'Wiederkehrendes Intervall';
$string['recurringinterval_help'] = 'Geben Sie einen numerischen Wert für ein wiederkehrendes Inaktivitätsintervall ein (z. B. "7" für alle 7 Tage Inaktivität).';
$string['remote_erasure_task'] = 'Ausstehende Löschungen von KI-Aktivitätsanfragen an den Kursdienst senden';
$string['remoteerasurepending'] = 'Ausstehende Löschungen beim Kursdienst';
$string['remoteerasurepending_attempts'] = 'Fehlgeschlagene Versuche';
$string['remoteerasurepending_desc'] = 'Teilnehmer/innen, deren Löschung von KI-Anfragen beim Kursdienst seit mehr als {$a} Tag(en) aussteht. Die geplante Aufgabe sendet sie weiterhin; eine Löschung gilt erst als erledigt, wenn der Dienst sie bestätigt und ein Export die Daten nicht mehr zurückgibt.';
$string['remoteerasurepending_firstrequested'] = 'Ausstehend seit';
$string['remoteerasurepending_lastfailure'] = 'Letzter Fehler';
$string['remoteerasurepending_more'] = 'Und {$a} weitere.';
$string['remoteerasurepending_none'] = 'Keine Löschung steht länger aus.';
$string['remoteerasurepending_requests'] = 'Anfragen';
$string['remoteerasurepending_summary'] = '{$a} Teilnehmer/innen mit einer länger ausstehenden Löschung.';
$string['remoteerasurepending_user'] = 'Nutzer-ID';
$string['remoteerasurependingdays'] = 'Tage, bis eine ausstehende Löschung gemeldet wird';
$string['remoteerasurependingdays_desc'] = 'Eine Löschung von KI-Anfragen beim Kursdienst, die nach so vielen Tagen noch aussteht, wird unten aufgeführt, damit sie nachverfolgt werden kann. Standard: 7.';
$string['remoteerasurependingdays_invalid'] = 'Geben Sie eine ganze Zahl von Tagen ein, mindestens 1.';
$string['rolestonotify'] = 'Zu benachrichtigende Rollen';
$string['rolestonotify_help'] = 'Wählen Sie die Rollen aus, die der Nutzer haben muss, um die Benachrichtigung zu erhalten. Wählen Sie mindestens eine aus.';
$string['ruleactive'] = 'Aktiv';
$string['ruleactive_help'] = 'Regel aktivieren oder deaktivieren';
$string['ruleadd'] = 'Regel hinzufügen';
$string['ruleaddedsuccessfully'] = 'Regel erfolgreich hinzugefügt';
$string['ruleinactive'] = 'Inaktiv';
$string['rules'] = 'Regeln';
$string['rules_help'] = 'Regeln definieren eine Reihe von Bedingungen und Aktionen, die ausgeführt werden';
$string['ruleupdatedsuccessfully'] = 'Regel erfolgreich aktualisiert';
$string['searchcourseactivitymodules'] = 'Kurs-Aktivitätsmodule suchen';
$string['selectanactivity'] = 'Aktivität auswählen';
$string['sendnotification'] = 'Benachrichtigung senden';
$string['sendnotification_description'] = 'Benachrichtigung "{$a}" an Nutzer senden';
$string['task_skipped_plugindisabled'] = 'Das Plugin ist im Datacurso-KI-Anbieter deaktiviert; die Ausführung wird übersprungen.';
$string['task_skipped_providerupdaterequired'] = 'Der Datacurso-KI-Anbieter ist älter als 1.7.0; die Ausführung wird übersprungen. Aktualisieren Sie den Datacurso-KI-Anbieter auf 1.7.0 oder neuer.';
$string['typemissing'] = 'Fehlender Wert "type"';
$string['weeks'] = 'Wochen';
