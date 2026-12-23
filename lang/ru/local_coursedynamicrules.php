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

$string['actions'] = 'Действия';
$string['actions_help'] = 'Действия используются для определения того, что будет выполняться при соблюдении условий правила';
$string['addactions'] = 'Добавить действия';
$string['addconditions'] = 'Добавить условия';
$string['after'] = 'После';
$string['allcourseactivitymodules'] = 'Все модули активности курса';
$string['availabilitybusy'] = 'Ограничения доступа этого элемента курса изменяются другим процессом. Ничего не изменено: повторите попытку чуть позже.';
$string['availableplaceholders'] = 'Доступные плейсхолдеры';
$string['backtolistrules'] = 'Назад к списку правил';
$string['basedate'] = 'Базовая дата';
$string['basedate_help'] = 'Выберите опорную дату для оценки неактивности:

* **С даты зачисления**: Рассчитывается с момента зачисления пользователя.
* **С даты начала курса**: Рассчитывается с даты начала курса.
* **С момента активации правила**: Отсчитывается с момента первой активации правила. Приостановка и повторная активация правила не сбрасывают отсчёт.';
$string['before'] = 'До';
$string['checklicensekey'] = 'Проверить лицензионный ключ';
$string['cleanupallmodules'] = 'Очищать ограничения по пользователям во всех элементах курса';
$string['cleanupallmodules_desc'] = 'По умолчанию выключено. Когда выключено, удаление, экспорт и очистка после восстановления охватывают только курсы с правилами Smart Rules AI (и ограничения, записанные плагином). <strong>Внимание: когда включено, плагин также удаляет пользователей из ограничений доступа по пользователям, заданных преподавателями вручную, в курсах без правил</strong>: удаление данных убирает идентификатор человека, а восстановление элементов с другого сайта очищает их. Очищенное ограничение может закрыть элемент для всех, пока преподаватель его не изменит.';
$string['complete_activity'] = 'Активность завершена';
$string['complete_activity_condition_info'] = 'Это условие проверит, какой пользователь завершил выбранный модуль активности.';
$string['complete_activity_description'] = 'Пользователи, завершившие модуль активности «{$a->moddescription}»';
$string['completiondate'] = 'Дата завершения';
$string['componenttargetmissing'] = 'Выбранная активность больше не доступна в этом курсе, поэтому этот компонент никогда не сработает.';
$string['conditions'] = 'Условия';
$string['conditions_help'] = 'Условия определяют критерии, которые должны быть выполнены для запуска действий правила';
$string['copiedtoclipboard'] = 'Скопировано в буфер обмена';
$string['copytoclipboard'] = 'Копировать в буфер обмена';
$string['course_inactivity'] = 'Неактивность в курсе по временным интервалам';
$string['course_inactivity_custom_description'] = 'Пользователи без активности в курсе в течение интервалов {$a->intervals} {$a->unit}, начиная с {$a->basedate}';
$string['course_inactivity_info'] = 'Это условие проверит пользователей, у которых не было активности в курсе в указанные временные интервалы.';
$string['course_inactivity_recurring_description'] = 'Пользователи без активности в курсе с повторяющимися интервалами {$a->intervals} {$a->unit}, начиная с {$a->basedate}';
$string['course_inactivity_task'] = 'Задача неактивности в курсе';
$string['coursedynamicrules:createaction'] = 'Создавать действия';
$string['coursedynamicrules:createcondition'] = 'Создавать условия';
$string['coursedynamicrules:createrule'] = 'Создавать правила';
$string['coursedynamicrules:deleteaction'] = 'Удалять действия';
$string['coursedynamicrules:deletecondition'] = 'Удалять условия';
$string['coursedynamicrules:deleterule'] = 'Удалять правила';
$string['coursedynamicrules:manageaction'] = 'Управлять действиями';
$string['coursedynamicrules:managecondition'] = 'Управлять условиями';
$string['coursedynamicrules:managerule'] = 'Управлять правилами';
$string['coursedynamicrules:notification'] = 'Отправить уведомление';
$string['coursedynamicrules:updateaction'] = 'Обновлять действия';
$string['coursedynamicrules:updatecondition'] = 'Обновлять условия';
$string['coursedynamicrules:updaterule'] = 'Обновлять правила';
$string['coursedynamicrules:viewaction'] = 'Просматривать действия';
$string['coursedynamicrules:viewcondition'] = 'Просматривать условия';
$string['coursedynamicrules:viewrule'] = 'Просматривать правила';
$string['courselink'] = 'Ссылка на курс';
$string['coursemoduleelementnotfound'] = 'Элемент выбора модуля активности курса не найден.';
$string['coursename'] = 'Название курса';
$string['coursestartdate'] = 'Дата начала курса';
$string['createaiactivity'] = 'Создать задание‑поддержку с ИИ';
$string['createaiactivity_action_info'] = 'Это действие запросит у сервиса Datacurso AI создание персонализированного задания‑поддержки для пользователей, соответствующих условиям правила.';
$string['createaiactivity_beforemod'] = 'Разместить перед активностью';
$string['createaiactivity_beforemod_help'] = 'Выберите активность, перед которой следует разместить новый ресурс, или оставьте значение по умолчанию, чтобы добавить его в конец раздела.';
$string['createaiactivity_beforemod_none'] = 'Не размещать перед другой активностью';
$string['createaiactivity_description'] = 'Сгенерировать задание‑поддержку с ИИ в разделе «{$a->section}» с использованием запроса «{$a->prompt}»';
$string['createaiactivity_generateimages'] = 'Генерировать изображения с помощью ИИ';
$string['createaiactivity_generateimages_label'] = 'Разрешить ИИ включать сгенерированные изображения, если поддерживается.';
$string['createaiactivity_placeholders_info'] = 'Доступные плейсхолдеры: <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'Запрос ИИ';
$string['createaiactivity_prompt_help'] = 'Напишите инструкцию, которая будет отправлена в сервис ИИ. Можно включать плейсхолдеры, которые будут заменены перед отправкой.';
$string['createaiactivity_section'] = 'Раздел курса';
$string['createrule'] = 'Создать правило';
$string['customintervals'] = 'Пользовательские интервалы';
$string['customintervals_help'] = 'Введите числа, разделённые запятыми, обозначающие периоды неактивности (например, «7,14,30»).';
$string['datacurso'] = 'Datacurso';
$string['date_from_course_start'] = 'С даты начала курса';
$string['date_from_enrollment'] = 'С даты зачисления';
$string['date_from_now'] = 'С момента активации правила';
$string['days'] = 'Дни';
$string['deleteactioncheck'] = 'Вы действительно хотите полностью удалить это действие?';
$string['deletecondition'] = 'Удалить условие';
$string['deleteconditioncheck'] = 'Вы действительно хотите полностью удалить это условие?';
$string['deletedaction'] = 'Действие удалено <b>{$a}</b>';
$string['deletedcondition'] = 'Условие удалено <b>{$a}</b>';
$string['deletedrule'] = 'Правило удалено <b>{$a}</b>';
$string['deleterule'] = 'Удалить правило';
$string['deleterulecheck'] = 'Вы действительно хотите полностью удалить это правило?';
$string['deletingcondition'] = 'Удаление условия "{$a}"';
$string['deletingrule'] = 'Удаление правила "{$a}"';
$string['description'] = 'Описание';
$string['editactions'] = 'Редактировать действия';
$string['editconditions'] = 'Редактировать условия';
$string['editrule'] = 'Редактировать правило';
$string['enableactivity'] = 'Включить активность';
$string['enableactivity_action_info'] = 'Это действие включит выбранные модули активности для пользователей, которые соответствуют критериям правила.';
$string['enableactivity_alreadygated'] = 'Другое действие уже открывает «{$a}» — в этом правиле или в другом. Два действия не могут открывать одну и ту же активность: Moodle требует, чтобы оба открыли её для студента, поэтому добавление здесь закроет её для студентов, которым её открыло другое действие. Выберите другую активность. Освободить её от другого действия можно только пока правило того действия ни разу не активировалось.';
$string['enableactivity_description'] = 'Включить активности "{$a}"';
$string['enableactivity_noactivities'] = 'Открыть активности: пока ни одна не выбрана';
$string['enablegradegreaterthanorequal_help'] = 'Включить оценку больше либо равную';
$string['enablegradelessthan'] = 'Включить оценку меньше чем';
$string['enrollmentdate'] = 'Дата зачисления';
$string['erasedstudent'] = 'Студент';
$string['erasurepending'] = 'Smart Rules AI не смог завершить удаление во всех элементах курса, так как другой процесс изменял их ограничения доступа. Отложенное удаление сохранено и будет выполнено запланированной задачей.';
$string['erasuretextfailed'] = 'Smart Rules AI не смог убрать студента из всех текстов элемента {$a}. Измените этот элемент вручную; остальное удаление выполнено.';
$string['errorgradeoutofrange'] = 'Значение должно быть между {$a->min} и {$a->max}.';
$string['errormaxgradeexceeded'] = 'Оценка не может превышать максимальную оценку для активности.';
$string['errornegativegrade'] = 'Оценка должна быть 0 или больше.';
$string['errornocoursemodule'] = 'Вы должны выбрать активность из этого курса.';
$string['event:remote_erasure_failed'] = 'Удалённое удаление запросов ИИ продолжает завершаться ошибкой';
$string['expectedcompletiondate'] = 'Ожидаемая дата завершения';
$string['firstname'] = 'Имя пользователя';
$string['fullname'] = 'Полное имя пользователя';
$string['generalsettings'] = 'Общие настройки';
$string['grade'] = 'Оценка';
$string['grade_in_activity'] = 'Оценка в активности';
$string['grade_in_activity_condition_info'] = 'Это условие проверит, какой пользователь получил указанную оценку в выбранном модуле активности.';
$string['grade_in_activity_description'] = 'Для "{$a->moddescription}" необходимо получить следующие оценки: {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'должна быть &#x2265;';
$string['gradegreaterthanorequal_help'] = 'Условие выполняется, если оценка пользователя больше либо равна указанному значению.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'должна быть <';
$string['gradelessthan_help'] = 'Условие выполняется, если оценка пользователя меньше указанного значения.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Часы';
$string['intervaltype'] = 'Тип интервала';
$string['intervaltype_help'] = 'Выберите, как будет оцениваться интервал:

* **Пользовательские интервалы**: чтобы добавить значения через запятую (например, 7,14,30) для оценки неактивности в конкретные моменты времени.
* **Повторяющийся интервал**: чтобы оценивать неактивность через повторяющиеся интервалы (например, каждые 7 дней).';
$string['intervalunit'] = 'Единица времени';
$string['intervalunit_help'] = 'Выберите единицу времени для интервалов.';
$string['invalidbasedate'] = 'Недопустимый тип базовой даты {$a}';
$string['invalidruleid'] = 'Недопустимый ID правила';
$string['lastname'] = 'Фамилия пользователя';
$string['licensekey'] = 'Лицензионный ключ';
$string['licensekey_desc'] = 'Лицензионный ключ, необходимый для использования этого плагина';
$string['licensekeycompany'] = 'Лицензионный ключ для: {$a}';
$string['licensekeycompany_desc'] = 'Лицензионный ключ, необходимый для использования этого плагина для компании: {$a}';
$string['licensekeyinvalid'] = 'Лицензионный ключ истёк или недействителен. Перейдите на <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a>, чтобы продлить или приобрести новый ключ.';
$string['licensekeyvalid'] = 'Лицензионный ключ действителен';
$string['messagebody'] = 'Текст';
$string['messagebody_help'] = 'В сообщение можно включить следующие плейсхолдеры:

* Название курса {$a->coursename}
* Полное имя пользователя {$a->fullname}
* Имя пользователя {$a->firstname}
* Фамилия пользователя {$a->lastname}
* Название модуля активности курса {$a->modulename}
* Название экземпляра модуля активности курса {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Уведомление Smart Rules AI';
$string['messagesubject'] = 'Тема';
$string['minutes'] = 'Минуты';
$string['missing_plugins_warning'] = '🔔 Улучшите ваши уведомления! Наши плагины <strong>Datacurso Message Hub</strong> позволяют отправлять уведомления через WhatsApp и SMS с использованием провайдеров, таких как Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">Нажмите здесь, чтобы приобрести и включить их сейчас!</a>';
$string['moduleinstancename'] = 'Название экземпляра модуля активности курса';
$string['modulename'] = 'Название модуля активности курса';
$string['months'] = 'Месяцы';
$string['mustselectonerole'] = 'Вы должны выбрать как минимум одну роль.';
$string['name'] = 'Название';
$string['no_complete_activity'] = 'Активность не завершена';
$string['no_complete_activity_condition_info'] = 'Это условие проверит, какой пользователь не завершил выбранный модуль активности после указанной даты.';
$string['no_complete_activity_description'] = 'Пользователи, которые не завершили модуль активности «{$a->moddescription}» после {$a->expectedcompletiondate}';
$string['no_complete_activity_task'] = 'Задача незавершенной активности';
$string['no_course_access'] = 'Нет доступа к курсу';
$string['no_course_access_condition_info'] = 'Это условие проверит, какие пользователи не заходили на этот курс в течение указанного периода.';
$string['no_course_access_description'] = 'Пользователи, которые более чем {$a->periodvalue} {$a->periodunit} не заходят на этот курс.';
$string['no_course_access_task'] = 'Задача отсутствия доступа к курсу';
$string['notification_action_info'] = 'Это действие отправит уведомление пользователям, соответствующим критериям правила.';
$string['now'] = 'Момента активации правила';
$string['passgrade'] = 'Завершение активности с проходной оценкой';
$string['passgrade_condition_info'] = 'Это условие проверит, какой пользователь завершил выбранный модуль активности с проходной оценкой.';
$string['passgrade_description'] = 'Пользователи, завершившие модуль активности «{$a}» с проходной оценкой';
$string['period'] = 'Период';
$string['period_help'] = 'Минимальное время, в течение которого пользователь не должен заходить на курс.';
$string['plugin_disabled'] = 'Для этого действия требуется, чтобы плагин <strong>{$a->pluginname}</strong> был включен. Перейдите на страницу <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a>, найдите <strong>{$a->visiblename}</strong> и включите его.';
$string['plugin_missing'] = 'Для этого действия требуется, чтобы плагин <strong>{$a->pluginname}</strong> был установлен и включен. Загрузите его с <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> и установите.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'Этот плагин недоступен, поскольку срок действия лицензии истек или она недействительна. Перейдите на <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a>, чтобы продлить или приобрести новую лицензию.';
$string['privacy:export:activitykey'] = 'Идентификационный номер элемента курса, который правило ИИ создало для вас. Это код, вычисленный из действия правила и вашего идентификатора пользователя: восстановить ваш идентификатор из него нельзя, но он указывает, что элемент курса создан именно для вас, поэтому относится к вашим данным. Он удаляется при удалении ваших данных.';
$string['privacy:export:airequests'] = 'Запросы на ИИ-активности, хранящиеся в сервисе курсов (Smart Rules AI)';
$string['privacy:export:airequestsexplained'] = 'Каждая запись — это запрос, который этот сайт отправил в сервис курсов Datacurso, чтобы создать для вас ИИ-активность. Для каждой ветки сервис хранит инструкции к активности, настройки запроса и созданную активность. Пустой идентификатор ветки означает, что запрос был сделан до того, как плагин начал записывать идентификаторы веток. Когда ваши данные удаляются, плагин просит сервис удалить эти ветки и забывает их здесь только после подтверждения сервиса. Дата в erasurerequested означает, что удаление запрошено, но сервис курсов его ещё не подтвердил; запросы удалённого курса перечислены в вашем собственном контексте.';
$string['privacy:export:namedrestriction'] = 'Ограничения активностей, в которых вы названы (Smart Rules AI)';
$string['privacy:export:namedrestrictionexplained'] = 'Ваш идентификатор пользователя указан в ограничениях доступа этой активности ({$a}): ограничение, называющее этого человека; авторство не установлено. Его мог записать преподаватель или правило. Удаление ваших данных для этого плагина убирает из него ваш идентификатор. Данные других пользователей здесь не показываются.';
$string['privacy:export:pending'] = 'Отложенные изменения ограничений доступа';
$string['privacy:export:pending:pendingerase'] = 'Ваше удаление из ограничений доступа этого элемента курса ещё не выполнено. Его завершит задача.';
$string['privacy:export:pending:pendinggrant'] = 'Правило ожидает добавления вас в ограничения доступа этого элемента курса.';
$string['privacy:export:pending:pendingrevoke'] = 'Ваше удаление из ограничений доступа этого элемента курса после удаления учётной записи ещё не выполнено. Его завершит задача.';
$string['privacy:export:restorenote'] = 'Ограничения активностей, которые восстановление курса не смогло атрибутировать (Smart Rules AI)';
$string['privacy:export:restorenote:ambiguous'] = 'При восстановлении курса правилом могло быть записано более одного ограничения этой активности, поэтому ни одно из них не было отнесено к Smart Rules AI. Ваш идентификатор пользователя по-прежнему указан хотя бы в одном из них.';
$string['privacy:export:restorenote:inferred'] = 'При восстановлении курса ограничение, в котором указан ваш идентификатор пользователя в этой активности, было отнесено к Smart Rules AI только по предположению, а не по записи о том, что написало правило.';
$string['privacy:export:restorenote:toolarge'] = 'Smart Rules AI не смог переписать ограничения доступа этой активности, поэтому ваш идентификатор пользователя всё ещё указан в них.';
$string['privacy:export:restorenoteexplained'] = 'Ваш идентификатор пользователя хранится в ограничении доступа этой активности, про которое Smart Rules AI не может доказать, что записал его сам. Удаление ваших данных для этого плагина убирает из него ваш идентификатор, если только причина не в том, что ограничения слишком велики: тогда попросите администратора сайта или преподавателя проверить их. Данные других пользователей здесь не показываются.';
$string['privacy:metadata:course_modules:idnumber'] = 'Идентификационный номер элемента курса, созданного правилом ИИ. Плагин записывает в него ключ, вычисленный из действия правила и идентификатора пользователя студента (хеш с ключом, начинающийся с cdrai_), чтобы один и тот же элемент никогда не создавался дважды для одного студента. Восстановить идентификатор пользователя из ключа нельзя, но ключ получен из него, поэтому он считается данными студента: он экспортируется вместе с его данными и удаляется при удалении этих данных. Текст этого элемента может называть студента: при удалении этих данных имя, адрес электронной почты, логин и идентификационный номер заменяются нейтральным словом.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'Случайный идентификатор (UUID), который этот сайт создаёт для каждого запроса и отправляет вместе с ним, чтобы сервис мог найти и удалить запрос, даже если ответ на него был потерян. Он никого не идентифицирует; он также сохраняется на этом сайте вместе с запросом.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Постоянный случайный идентификатор этого сайта Moodle. Этот плагин его не задаёт: общее подключение Datacurso (aiprovider_datacurso) добавляет его в запрос на создание элемента курса и в подтверждение его плана. Сервису курсов он нужен, чтобы применять ограничение числа запросов для каждого сайта и ограничивать удаление данных этим сайтом.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'Адрес этого сайта Moodle. Этот плагин его не задаёт, но установленная версия общего подключения Datacurso (aiprovider_datacurso) добавляет его в каждый отправляемый запрос.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Номер тенанта Workplace, лицензию которого использует запрос. Его добавляет в запрос общее подключение Datacurso (aiprovider_datacurso); этот плагин его не задаёт.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Часовой пояс учётной записи, от имени которой выполняется запрос. Этот плагин его не задаёт: общее подключение Datacurso (aiprovider_datacurso) добавляет его в каждый отправляемый запрос. Правила выполняются из запланированных задач, поэтому обычно это часовой пояс учётной записи, от имени которой работает задача (как правило, администратора), или часовой пояс сайта по умолчанию, а не студента.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Псевдоним пользователя, для которого создаётся закрепляющее задание, а не идентификатор пользователя Moodle. Плагин сам строит этот псевдоним через общее подключение Datacurso (aiprovider_datacurso) и кладёт в запрос его, а не настоящий идентификатор: настоящий идентификатор никогда не покидает сайт, но все запросы одного студента несут один и тот же псевдоним, поэтому сервис может их связать. Он отправляется с запросом задания и с утверждением его плана, чтобы использование оплачивалось за этого студента, а не за учётную запись, от имени которой работает запланированная задача.';
$string['privacy:metadata:datacurso_course_service'] = 'Сервис курсов Datacurso хранит для каждого запроса на ИИ-активность ветку с тем, что он получил и что создал. Удаление этих веток запрашивается у сервиса курсов; пока сервис его не подтвердит, запросы остаются записанными на этом сайте, а удаление повторяется.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'Активность, которую сервис создал для студента.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'Инструкции к активности, которые сервис получил для студента.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'Настройки запроса: язык, создание изображений и утверждение.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'Идентификатор студента, для которого сделан запрос.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'Запросы на ИИ-активности, которые плагин отправил в сервис курсов для каждого студента, чтобы их можно было экспортировать и запросить их удаление.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'Действие правила, сделавшее запрос.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'Случайный идентификатор, который этот сайт создал для запроса и отправил вместе с ним в сервис курсов, чтобы запрос можно было найти и удалить, даже если ответ на него был потерян. Он никого не идентифицирует.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'Активность, созданная по запросу, когда она уже существует.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'Курс, в котором сделан запрос.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'Сколько раз подряд удаление запроса в сервисе курсов завершилось ошибкой или не удалось проверить.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'Когда произошла последняя неудачная или непроверенная попытка удаления.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'Когда было запрошено удаление запроса. Запрос остаётся записанным, пока сервис курсов не подтвердит удаление.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'Идентификатор ветки, который сервис курсов присвоил запросу.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'Когда был сделан запрос.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'Студент, для которого сделан запрос.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Ограничения доступа, которые восстановление курса не смогло отнести к плагину, записанные для каждого указанного в них пользователя, чтобы сообщить ему об этом в экспорте данных.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'Действие правила, к которому может относиться ограничение, если оно известно.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'Активность, ограничение доступа которой указывает пользователя.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'Курс активности.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Почему ограничение отмечено: более одного возможного ограничения (ambiguous), отнесено только по предположению (inferred) или не может быть переписано при удалении (toolarge), либо изменение, ожидающее из-за того, что их записывал другой процесс (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'Когда была сделана запись.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'Пользователь, указанный в ограничении.';
$string['privacy:remotedata'] = 'Данные, хранящиеся в сервисе курсов (Smart Rules AI)';
$string['privacy:remotedataexplained'] = 'Что сервис курсов Datacurso хранит о вас для ИИ-активностей этого плагина, в том виде, в каком он вернул это при создании экспорта: каждый запрос (его настройки и созданный результат), расход ИИ по каждому запросу (операция, модель и токены) и сообщения каждого диалога. Запрашиваются только ветки, записанные на этом сайте для вас.';
$string['privacy:remotedataunavailable'] = 'Не удалось получить данные, хранящиеся в сервисе курсов Datacurso, при создании этого экспорта (сервис был недоступен или ИИ-провайдер отключён). Запросы, записанные на этом сайте, перечислены выше; попросите администратора сайта повторить экспорт, чтобы включить их.';
$string['provider_not_enabled_warning'] = 'Включите уведомления с помощью <strong>Datacurso Message Hub</strong>, чтобы это действие могло отправлять уведомления через WhatsApp и SMS с использованием провайдеров вроде Twilio.
Вы можете включить это в <a href="{$a}" target="_blank">Настройках уведомлений</a>, найдя <strong>Smart Rules AI notification</strong>.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">См. документацию для получения дополнительной информации.</a>';
$string['providerupdaterequired'] = 'Smart Rules AI сейчас недоступен. Обратитесь к администратору сайта.';
$string['providerupdaterequired_admin'] = 'Для Smart Rules AI нужен ИИ-провайдер Datacurso (aiprovider_datacurso) версии 1.7.0 или новее. Установлена более старая версия, поэтому Smart Rules AI приостановлен: правила не выполняются, а его страницы закрыты. Обновите ИИ-провайдер Datacurso до версии 1.7.0 или новее, чтобы снова им пользоваться.';
$string['recurringinterval'] = 'Повторяющийся интервал';
$string['recurringinterval_help'] = 'Введите числовое значение, представляющее повторяющийся интервал неактивности (например, «7» для каждых 7 дней неактивности).';
$string['remote_erasure_task'] = 'Отправлять в сервис курсов ожидающие удаления запросов на ИИ-активности';
$string['remoteerasurepending'] = 'Ожидающие удаления в сервисе курсов';
$string['remoteerasurepending_attempts'] = 'Неудачные попытки';
$string['remoteerasurepending_desc'] = 'Студенты, удаление запросов ИИ которых в сервисе курсов ожидается более {$a} дн. Запланированная задача продолжает их отправлять; удаление считается выполненным, только когда сервис его подтверждает и экспорт больше не возвращает данные.';
$string['remoteerasurepending_firstrequested'] = 'Ожидает с';
$string['remoteerasurepending_lastfailure'] = 'Последняя ошибка';
$string['remoteerasurepending_more'] = 'И ещё {$a}.';
$string['remoteerasurepending_none'] = 'Нет удалений, ожидающих дольше этого срока.';
$string['remoteerasurepending_requests'] = 'Запросы';
$string['remoteerasurepending_summary'] = 'Студентов с удалением, ожидающим дольше этого срока: {$a}.';
$string['remoteerasurepending_user'] = 'ID пользователя';
$string['remoteerasurependingdays'] = 'Дней до сообщения об ожидающем удалении';
$string['remoteerasurependingdays_desc'] = 'Удаление запросов ИИ в сервисе курсов, которое всё ещё ожидается после этого числа дней, показывается ниже, чтобы его можно было отследить. По умолчанию: 7.';
$string['remoteerasurependingdays_invalid'] = 'Введите целое число дней, не меньше 1.';
$string['rolestonotify'] = 'Роли для уведомления';
$string['rolestonotify_help'] = 'Выберите роли, которые должен иметь пользователь, чтобы получить уведомление. Необходимо выбрать как минимум одну.';
$string['ruleactive'] = 'Активно';
$string['ruleactive_help'] = 'Включить или отключить правило';
$string['ruleadd'] = 'Добавить правило';
$string['ruleaddedsuccessfully'] = 'Правило успешно добавлено';
$string['ruleinactive'] = 'Неактивно';
$string['rules'] = 'Правила';
$string['rules_help'] = 'Правила используются для определения набора условий и действий, которые будут выполняться';
$string['ruleupdatedsuccessfully'] = 'Правило успешно обновлено';
$string['searchcourseactivitymodules'] = 'Поиск модулей активности курса';
$string['selectanactivity'] = 'Выберите активность';
$string['sendnotification'] = 'Отправить уведомление';
$string['sendnotification_description'] = 'Отправить уведомление «{$a}» пользователям';
$string['task_skipped_plugindisabled'] = 'Плагин отключён в ИИ-провайдере Datacurso; выполнение пропущено.';
$string['task_skipped_providerupdaterequired'] = 'ИИ-провайдер Datacurso старше версии 1.7.0; выполнение пропущено. Обновите ИИ-провайдер Datacurso до версии 1.7.0 или новее.';
$string['typemissing'] = 'Отсутствует значение «type»';
$string['weeks'] = 'Недели';
