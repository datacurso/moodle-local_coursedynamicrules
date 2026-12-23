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

$string['actions'] = 'Acciones';
$string['actions_help'] = 'Las acciones se utilizan para definir las tareas que se ejecutarán cuando se cumplan las condiciones de la regla';
$string['addactions'] = 'Añadir acciones';
$string['addconditions'] = 'Añadir condiciones';
$string['after'] = 'Después';
$string['allcourseactivitymodules'] = 'Todos los módulos de actividad del curso';
$string['availabilitybusy'] = 'Otro proceso está modificando las restricciones de acceso de esta actividad. No se cambió nada: inténtelo de nuevo en un momento.';
$string['availabilityuserdisabledwarning'] = 'La restricción de acceso «Restricción por usuario» está desactivada en este sitio. Las actividades que estas reglas liberaban alumno por alumno ahora son visibles para TODOS los estudiantes, porque Moodle ignora las restricciones cuyo plugin no está disponible. Vuelva a activarla en Administración del sitio > Plugins > Restricciones de acceso para restaurar el control.';
$string['availableplaceholders'] = 'Marcadores disponibles';
$string['backtolistrules'] = 'Volver a la lista de reglas';
$string['basedate'] = 'Fecha base';
$string['basedate_help'] = 'Elija la fecha de referencia para evaluar la inactividad:

* **Desde la fecha de matrícula**: Calcula desde cuando el usuario se matriculó.
* **Desde la fecha de inicio del curso**: Calcula desde la fecha de inicio del curso.
* **Desde la activación de la regla**: Cuenta desde el momento en que la regla se activó por primera vez. Pausar y reactivar la regla no reinicia la cuenta.';
$string['before'] = 'Antes';
$string['checklicensekey'] = 'Comprobar clave de licencia';
$string['cleanupallmodules'] = 'Limpiar restricciones de usuario en todas las actividades';
$string['cleanupallmodules_desc'] = 'Desactivado por defecto. Desactivado, el borrado y la exportación de privacidad y la limpieza tras una restauración solo cubren los cursos que tienen reglas de Reglas Inteligentes IA (y las restricciones que el plugin escribió). <strong>Advertencia: activado, el plugin también quita usuarios de las restricciones de acceso por usuario que los docentes escribieron a mano, en cursos donde no tiene reglas</strong>: un borrado de privacidad quita el id de la persona y una restauración de actividades desde otro sitio las vacía. Una restricción vaciada puede dejar la actividad cerrada para todos hasta que un docente la edite.';
$string['complete_activity'] = 'Actividad completada';
$string['complete_activity_condition_info'] = 'Esta condición comprobará qué usuario ha completado el módulo de actividad seleccionado.';
$string['complete_activity_description'] = 'Usuarios que han completado el módulo de actividad "{$a->moddescription}"';
$string['completiondate'] = 'Fecha de finalización';
$string['componenttargetmissing'] = 'La actividad seleccionada ya no está disponible en este curso, así que este componente nunca podrá surtir efecto.';
$string['conditions'] = 'Condiciones';
$string['conditions_help'] = 'Las condiciones definen los criterios que deben cumplirse para ejecutar las acciones de la regla. Todas las condiciones de una regla deben cumplirse (Y). Para ejecutar las acciones cuando se cumpla al menos uno de varios criterios (O), cree una regla separada por cada criterio con las mismas acciones.';
$string['copiedtoclipboard'] = 'Copiado al portapapeles';
$string['copyrecipients'] = 'Destinatarios en copia';
$string['copyrecipients_help'] = 'Selecciona los roles que recibirán una copia informativa cuando la condición se cumpla para un usuario coincidente. Los destinatarios principales son opcionales: déjalos vacíos para notificar solo a los roles en copia, sin enviar mensaje directo al usuario coincidente.';
$string['copytoclipboard'] = 'Copiar al portapapeles';
$string['course_inactivity'] = 'Inactividad en el curso por intervalos de tiempo';
$string['course_inactivity_custom_description'] = 'Usuarios sin actividad en el curso durante intervalos de {$a->intervals} {$a->unit} desde {$a->basedate}';
$string['course_inactivity_info'] = 'Esta condición comprobará qué usuarios no han tenido actividad en el curso dentro de los intervalos de tiempo especificados.';
$string['course_inactivity_recurring_description'] = 'Usuarios sin actividad en el curso en intervalos recurrentes de {$a->intervals} {$a->unit} desde {$a->basedate}';
$string['course_inactivity_task'] = 'Tarea de inactividad en el curso';
$string['coursedynamicrules:createaction'] = 'Crear acciones';
$string['coursedynamicrules:createcondition'] = 'Crear condiciones';
$string['coursedynamicrules:createrule'] = 'Crear reglas';
$string['coursedynamicrules:deleteaction'] = 'Eliminar acciones';
$string['coursedynamicrules:deletecondition'] = 'Eliminar condiciones';
$string['coursedynamicrules:deleterule'] = 'Eliminar reglas';
$string['coursedynamicrules:deletesealedrule'] = 'Eliminar una regla activada (sellada)';
$string['coursedynamicrules:manageaction'] = 'Gestionar acciones';
$string['coursedynamicrules:managecondition'] = 'Gestionar condiciones';
$string['coursedynamicrules:managerule'] = 'Gestionar reglas';
$string['coursedynamicrules:notification'] = 'Enviar notificación';
$string['coursedynamicrules:updateaction'] = 'Actualizar acciones';
$string['coursedynamicrules:updatecondition'] = 'Actualizar condiciones';
$string['coursedynamicrules:updaterule'] = 'Actualizar reglas';
$string['coursedynamicrules:viewaction'] = 'Ver acciones';
$string['coursedynamicrules:viewcondition'] = 'Ver condiciones';
$string['coursedynamicrules:viewrule'] = 'Ver reglas';
$string['courselink'] = 'Enlace del curso';
$string['coursemoduleelementnotfound'] = 'No se encontró el elemento de selección de módulo de actividad del curso.';
$string['coursename'] = 'Nombre del curso';
$string['coursestartdate'] = 'Fecha de inicio del curso';
$string['courseurl'] = 'URL del curso';
$string['createaiactivity'] = 'Crear actividad de refuerzo con IA';
$string['createaiactivity_action_info'] = 'Esta acción solicitará al servicio Datacurso AI que genere una actividad de refuerzo personalizada para los usuarios que cumplan las condiciones de la regla.';
$string['createaiactivity_beforemod'] = 'Colocar antes de la actividad';
$string['createaiactivity_beforemod_help'] = 'Seleccione la actividad que el nuevo recurso debe preceder, o mantenga la opción predeterminada para añadirlo al final de la sección.';
$string['createaiactivity_beforemod_none'] = 'No posicionar antes de otra actividad';
$string['createaiactivity_description'] = 'Generar una actividad de refuerzo con IA en la sección "{$a->section}" usando el prompt "{$a->prompt}"';
$string['createaiactivity_description_beforemod'] = 'Se insertará antes de "{$a}".';
$string['createaiactivity_description_generateimages'] = 'Generación de imágenes: {$a}.';
$string['createaiactivity_generateimages'] = 'Generar imágenes con IA';
$string['createaiactivity_generateimages_label'] = 'Permitir que la IA incluya imágenes generadas cuando sea compatible.';
$string['createaiactivity_placeholders_info'] = 'Marcadores disponibles: <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'Prompt de IA';
$string['createaiactivity_prompt_help'] = 'Escriba la instrucción que se enviará al servicio de IA. Puede incluir marcadores que se reemplazarán antes de enviar el prompt.';
$string['createaiactivity_section'] = 'Sección del curso';
$string['createrule'] = 'Crear regla';
$string['customintervals'] = 'Intervalos personalizados';
$string['customintervals_help'] = 'Ingrese números enteros mayores que 0 en orden ascendente, separados por comas (p. ej., "7,14,30"). Cada número es un punto de control de inactividad medido desde la fecha base.';
$string['datacurso'] = 'Datacurso';
$string['datacurso_brand_alt'] = 'Logotipo de Datacurso';
$string['date_from_course_start'] = 'Desde la fecha de inicio del curso';
$string['date_from_enrollment'] = 'Desde la fecha de matrícula';
$string['date_from_now'] = 'Desde la activación de la regla';
$string['days'] = 'Días';
$string['deleteaction'] = 'Eliminar acción';
$string['deleteactioncheck'] = '¿Está absolutamente seguro de que desea eliminar por completo esta acción?';
$string['deletecondition'] = 'Eliminar condición';
$string['deleteconditioncheck'] = '¿Está absolutamente seguro de que desea eliminar por completo esta condición?';
$string['deletedaction'] = 'Acción eliminada <b>{$a}</b>';
$string['deletedcondition'] = 'Condición eliminada <b>{$a}</b>';
$string['deletedrule'] = 'Regla eliminada <b>{$a}</b>';
$string['deleterule'] = 'Eliminar regla';
$string['deleterulecheck'] = '¿Está absolutamente seguro de que desea eliminar por completo esta regla?';
$string['deletingcondition'] = 'Eliminando condición "{$a}"';
$string['deletingrule'] = 'Eliminando regla "{$a}"';
$string['description'] = 'Descripción';
$string['duplicaterule'] = 'Duplicar regla';
$string['editaction'] = 'Editar acción';
$string['editactions'] = 'Editar acciones';
$string['editcondition'] = 'Editar condición';
$string['editconditions'] = 'Editar condiciones';
$string['editrule'] = 'Editar regla';
$string['enableactivity'] = 'Habilitar actividad';
$string['enableactivity_action_info'] = 'Esta acción habilitará los módulos de actividades seleccionados para los usuarios que cumplan los criterios de la regla.';
$string['enableactivity_alreadygated'] = 'Otra acción ya abre "{$a}", en esta regla o en otra. Dos acciones no pueden abrir la misma actividad: Moodle exige que ambas la hayan abierto para un estudiante, así que agregarla acá la cerraría para los estudiantes a los que la otra acción ya se la abrió. Elija otra actividad. Liberarla de la otra acción sólo es posible mientras la regla de esa acción nunca haya sido activada.';
$string['enableactivity_description'] = 'Habilitar actividades "{$a}"';
$string['enableactivity_noactivities'] = 'Habilitar actividades: ninguna elegida todavía';
$string['enableactivity_nomodulesselected'] = 'Seleccione al menos una actividad o recurso.';
$string['enablegradegreaterthanorequal_help'] = 'Habilitar calificación mayor o igual que';
$string['enablegradelessthan'] = 'Habilitar calificación menor que';
$string['enrollmentdate'] = 'Fecha de matrícula';
$string['erasedstudent'] = 'Estudiante';
$string['erasurepending'] = 'Smart Rules AI no pudo terminar el borrado en todas las actividades porque otro proceso estaba modificando sus restricciones de acceso. El borrado pendiente quedó registrado y una tarea programada lo completa.';
$string['erasuretextfailed'] = 'Smart Rules AI no pudo quitar al estudiante de todos los textos de la actividad {$a}. Edita esa actividad a mano; el resto del borrado se hizo.';
$string['error_aiactivity_generation_failed'] = 'El servicio de IA reportó una generación de actividad fallida: {$a}';
$string['error_aiactivity_review_loop'] = 'El servicio de IA volvió a pedir la revisión del plan de la actividad después de aprobarlo: {$a}. Se detuvo la generación para no consumir más créditos.';
$string['error_anonymisation_failed'] = 'No se pudo quitar el nombre del estudiante del texto antes de enviarlo al servicio de IA, por lo que no se envió nada.';
$string['error_empty_aiactivity_prompt'] = 'La acción de Crear actividad con IA se ejecutó sin un mensaje de prompt válido.';
$string['error_required_local_coursegen'] = 'Se requiere el complemento local_coursegen para ejecutar la acción de Crear actividad con IA.';
$string['error_required_local_coursegen_version'] = 'La acción de Crear actividad con IA requiere local_coursegen versión {$a} o superior. Actualice el complemento Course Creator AI.';
$string['error_unexpected_airesponse'] = 'El servicio de IA devolvió una respuesta inesperada sin el resultado esperado.';
$string['error_unexpected_creating_aiactivity'] = 'Error inesperado al crear la actividad de refuerzo con IA: {$a}';
$string['errorcustomintervals'] = 'Los intervalos personalizados deben ser números enteros positivos en orden ascendente, separados por comas (ej. 7,14,30).';
$string['errorgradeoutofrange'] = 'El valor debe estar entre {$a->min} y {$a->max}.';
$string['errorinvalidgradeitems'] = 'Los datos de las condiciones de calificación no son válidos. Recargue la página y configure la condición de nuevo.';
$string['errormaxgradeexceeded'] = 'La calificación no puede exceder la calificación máxima de la actividad.';
$string['errornegativegrade'] = 'La calificación debe ser 0 o mayor.';
$string['errornocoursemodule'] = 'Debe seleccionar una actividad de este curso.';
$string['errornocoursestart'] = 'Este curso no tiene fecha de inicio, por lo que no se puede usar «desde el inicio del curso». Configure una fecha de inicio del curso o elija otra fecha base.';
$string['errornogradeconditions'] = 'Habilite al menos una condición de calificación e ingrese un valor.';
$string['errorperiodunit'] = 'La unidad del período debe ser una de: horas, días, semanas.';
$string['errorperiodvalue'] = 'El período debe ser un número entero mayor que 0.';
$string['errorrecurringinterval'] = 'El intervalo recurrente debe ser un número entero mayor que 0.';
$string['event:action_created'] = 'Acción de regla dinámica creada';
$string['event:action_deleted'] = 'Acción de regla dinámica eliminada';
$string['event:action_updated'] = 'Acción de regla dinámica actualizada';
$string['event:condition_created'] = 'Condición de regla dinámica creada';
$string['event:condition_deleted'] = 'Condición de regla dinámica eliminada';
$string['event:condition_updated'] = 'Condición de regla dinámica actualizada';
$string['event:remote_erasure_failed'] = 'El borrado remoto de solicitudes de IA sigue fallando';
$string['event:rule_autodeactivated'] = 'Regla dinámica desactivada por el motor';
$string['event:rule_created'] = 'Regla dinámica creada';
$string['event:rule_deleted'] = 'Regla dinámica eliminada';
$string['event:rule_updated'] = 'Regla dinámica actualizada';
$string['expectedcompletiondate'] = 'Fecha de finalización prevista';
$string['firstname'] = 'Nombre del usuario';
$string['fullname'] = 'Nombre completo del usuario';
$string['generalsettings'] = 'Configuración general';
$string['grade'] = 'Calificación';
$string['grade_in_activity'] = 'Calificación en la actividad';
$string['grade_in_activity_condition_info'] = 'Esta condición comprobará qué usuario ha obtenido la calificación indicada en el módulo de actividad seleccionado.';
$string['grade_in_activity_description'] = 'Para "{$a->moddescription}", se deben obtener las siguientes calificaciones: {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'debe ser &#x2265;';
$string['gradegreaterthanorequal_help'] = 'La condición se cumple si la calificación del usuario es mayor o igual que el valor especificado.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'debe ser <';
$string['gradelessthan_help'] = 'La condición se cumple si la calificación del usuario es menor que el valor especificado.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Horas';
$string['intervaltype'] = 'Tipo de intervalo';
$string['intervaltype_help'] = 'Seleccione cómo se evaluará el intervalo:

* **Intervalos personalizados**: Para agregar valores separados por comas (p. ej., 7,14,30) y evaluar la inactividad en puntos de tiempo específicos.
* **Intervalo recurrente**: Para evaluar la inactividad en intervalos recurrentes (p. ej., cada 7 días).';
$string['intervalunit'] = 'Unidad de tiempo';
$string['intervalunit_help'] = 'Seleccione la unidad de tiempo para los intervalos.';
$string['invalidbasedate'] = 'Tipo de fecha base no válido {$a}';
$string['invalidruleid'] = 'ID de regla no válido';
$string['lastname'] = 'Apellido del usuario';
$string['licensekey'] = 'Clave de licencia';
$string['licensekey_desc'] = 'Clave de licencia requerida para usar este complemento';
$string['licensekeycompany'] = 'Clave de licencia para: {$a}';
$string['licensekeycompany_desc'] = 'Clave de licencia requerida para usar este complemento para la empresa: {$a}';
$string['licensekeyinvalid'] = 'La clave de licencia ha caducado o no es válida. Vaya a <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> para renovarla o comprar una nueva.';
$string['licensekeyvalid'] = 'La clave de licencia es válida';
$string['limitnotice_body'] = 'Se alcanzó el límite de solicitudes de IA de este sitio, por lo que la regla "{$a->rule}" del curso "{$a->course}" no pudo crear la actividad de refuerzo con IA para algunos estudiantes. No se envió nada al servicio de IA por ellos y la regla vuelve a intentarlo en una ejecución posterior, cuando el límite lo permita (el próximo intento es posible desde: {$a->retry}). El administrador del sitio puede revisar el límite en los ajustes del proveedor Datacurso AI. No recibirá este aviso de nuevo hasta que la regla haya funcionado una vez.';
$string['limitnotice_subject'] = 'Smart Rules AI: el límite de solicitudes de IA dejó sin ejecutar la regla "{$a->rule}"';
$string['messagebody'] = 'Cuerpo';
$string['messagebody_help'] = 'Se pueden incluir los siguientes marcadores en el mensaje:

* Nombre del curso {$a->coursename}
* Nombre completo del usuario {$a->fullname}
* Nombre del usuario {$a->firstname}
* Apellido del usuario {$a->lastname}
* Nombre del módulo de actividad del curso {$a->modulename}
* Nombre de la instancia del módulo de actividad del curso {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Notificación de Smart Rules AI';
$string['messagesubject'] = 'Asunto';
$string['minutes'] = 'Minutos';
$string['missing_plugins_warning'] = '🔔 ¡Mejore sus notificaciones! Nuestros complementos de <strong>Datacurso Message Hub</strong> le permiten enviar notificaciones por WhatsApp y SMS utilizando proveedores como Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">¡Haga clic aquí para comprarlos y habilitarlos ahora!</a>';
$string['moduleinstancename'] = 'Nombre de la instancia del módulo de actividad del curso';
$string['modulename'] = 'Nombre del módulo de actividad del curso';
$string['months'] = 'Meses';
$string['mustselectoneobservedrole'] = 'Debe seleccionar al menos un rol observado.';
$string['mustselectonerecipient'] = 'Debe seleccionar al menos un rol de destinatarios, principal o en copia.';
$string['mustselectonerole'] = 'Debe seleccionar al menos un rol.';
$string['name'] = 'Nombre';
$string['no_complete_activity'] = 'Actividad no completada';
$string['no_complete_activity_condition_info'] = 'Esta condición comprobará qué usuario no ha completado el módulo de actividad seleccionado después de la fecha especificada.';
$string['no_complete_activity_description'] = 'Usuarios que no han completado el módulo de actividad "{$a->moddescription}" después de {$a->expectedcompletiondate}';
$string['no_complete_activity_task'] = 'Tarea de actividad no completada';
$string['no_course_access'] = 'Sin acceso al curso';
$string['no_course_access_condition_info'] = 'Esta condición comprobará qué usuarios no han accedido a este curso dentro del periodo de tiempo especificado.';
$string['no_course_access_description'] = 'Usuarios que tardan más de {$a->periodvalue} {$a->periodunit} sin acceder a este curso.';
$string['no_course_access_task'] = 'Tarea de falta de acceso al curso';
$string['notification_action_info'] = 'Esta acción enviará una notificación a los usuarios que cumplan los criterios de la regla.';
$string['notificationtargeting'] = 'Segmentación de la notificación';
$string['notificationtargeting_help'] = 'Define quién recibe la notificación principal y quién recibe una copia informativa. Si una condición se cumple para un usuario dentro de los roles de destinatarios principales, ese usuario recibe la notificación principal y los destinatarios en copia reciben una copia informativa.';
$string['notificationtargeting_info'] = 'Define quién recibe la notificación principal y quién recibe una copia informativa. Si una condición se cumple para un usuario de los destinatarios principales, ese usuario recibe la notificación principal y los destinatarios en copia reciben una copia informativa.';
$string['now'] = 'La activación de la regla';
$string['observer_notification_intro'] = 'Copia de observación: esta notificación fue generada para {$a} según las condiciones de la regla.';
$string['observer_notification_subject'] = 'Observación: {$a->fullname} recibió "{$a->subject}"';
$string['passgrade'] = 'Finalización de actividad con calificación aprobatoria';
$string['passgrade_condition_info'] = 'Esta condición comprobará qué usuario ha completado el módulo de actividad seleccionado con calificación aprobatoria.';
$string['passgrade_description'] = 'Usuarios que han completado el módulo de actividad "{$a}" con calificación aprobatoria';
$string['period'] = 'Periodo';
$string['period_help'] = 'La cantidad mínima de tiempo que un usuario debe pasar sin acceder al curso. Ingrese un número entero mayor que 0.';
$string['plugin_disabled'] = 'Esta acción requiere que el complemento <strong>{$a->pluginname}</strong> esté habilitado. Acceda a la página <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a>, busque <strong>{$a->visiblename}</strong> y habilítelo.';
$string['plugin_missing'] = 'Esta acción requiere que el complemento <strong>{$a->pluginname}</strong> esté instalado y habilitado. Descárguelo desde <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> e instálelo.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'Este complemento no está disponible porque la licencia del producto ha caducado o no es válida. Vaya a <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> para renovarla o comprar una nueva.';
$string['primaryrecipients'] = 'Destinatarios principales';
$string['primaryrecipients_help'] = 'Selecciona los roles que recibirán la notificación principal cuando la condición se cumpla para un usuario de esos roles.';
$string['privacy:export:activityaccess'] = 'Restricciones de actividad que contienen su id de usuario (Smart Rules AI)';
$string['privacy:export:activitykey'] = 'El número de ID de una actividad que una regla de IA generó para usted. Es un código calculado a partir de la acción de la regla y de su id de usuario: su id no se puede recuperar a partir de él, pero identifica la actividad como la generada para usted, así que forma parte de sus datos. Se borra cuando se borran sus datos.';
$string['privacy:export:airequests'] = 'Solicitudes de actividades con IA guardadas por el servicio de cursos (Reglas Inteligentes IA)';
$string['privacy:export:airequestsexplained'] = 'Cada entrada es una solicitud que este sitio envió al servicio de cursos de Datacurso para generar una actividad con IA para usted. Por cada hilo el servicio guarda las instrucciones de la actividad, la configuración de la solicitud y la actividad generada. Un id de hilo vacío significa que la solicitud se hizo antes de que el plugin registrara los ids de hilo. Cuando se borran sus datos, el plugin pide al servicio que borre estos hilos y solo los olvida aquí cuando el servicio lo confirma. Una fecha en erasurerequested significa que se pidió su borrado y el servicio de cursos aún no lo ha confirmado; las solicitudes de un curso eliminado aparecen en su propio contexto.';
$string['privacy:export:idheld'] = 'Su id de usuario está almacenado en {$a} restricción(es) de acceso de esta actividad que Smart Rules AI gestiona actualmente. Las reglas que se nombran son las asociadas ahora a esas restricciones; no son necesariamente lo que puso ahí su id, porque un docente puede editar la misma restricción desde los ajustes de acceso de la actividad. Esta exportación no indica si la actividad está abierta para usted: eso depende del conjunto completo de restricciones que tenga, y de bastantes cosas más.';
$string['privacy:export:namedrestriction'] = 'Restricciones de actividad que le nombran (Reglas Inteligentes IA)';
$string['privacy:export:namedrestrictionexplained'] = 'Su id de usuario figura en {$a} restricción(es) de acceso de esta actividad: restricción que nombra a esta persona; autoría no determinada. Puede haberla escrito un profesor o una regla. Un borrado de sus datos para este plugin quita su id de ella. Aquí no se muestran datos de ningún otro usuario.';
$string['privacy:export:pending'] = 'Cambios pendientes en restricciones de acceso';
$string['privacy:export:pending:pendingerase'] = 'Su borrado de las restricciones de acceso de esta actividad todavía no se ha realizado. Una tarea lo completa.';
$string['privacy:export:pending:pendinggrant'] = 'Una regla está esperando para agregarle a las restricciones de acceso de esta actividad.';
$string['privacy:export:pending:pendingrevoke'] = 'Su retiro de las restricciones de acceso de esta actividad tras la eliminación de su cuenta todavía no se ha realizado. Una tarea lo completa.';
$string['privacy:export:restorenote'] = 'Restricciones que una restauración del curso no pudo atribuir (Reglas Inteligentes IA)';
$string['privacy:export:restorenote:ambiguous'] = 'Al restaurar el curso, más de una restricción de esta actividad podía ser la que escribió la regla, así que ninguna se atribuyó a Reglas Inteligentes IA. Su id de usuario sigue figurando en al menos una de ellas.';
$string['privacy:export:restorenote:inferred'] = 'Al restaurar el curso, la restricción que lista su id de usuario en esta actividad se atribuyó a Reglas Inteligentes IA solo por deducción, no a partir de un registro de lo que escribió la regla.';
$string['privacy:export:restorenote:toolarge'] = 'Reglas Inteligentes IA no pudo reescribir las restricciones de acceso de esta actividad, así que su id de usuario sigue figurando en ellas.';
$string['privacy:export:restorenoteexplained'] = 'Su id de usuario está almacenado en una restricción de acceso de esta actividad que Reglas Inteligentes IA no puede demostrar que escribió. Un borrado de sus datos para este plugin quita su id de ella, salvo que el motivo diga que las restricciones son demasiado grandes: en ese caso, pida al administrador del sitio o al profesor que las revise. Aquí no se muestran datos de ningún otro usuario.';
$string['privacy:export:ruledeleted'] = 'Ninguna regla de este curso está asociada actualmente a esta restricción';
$string['privacy:metadata:config_plugins'] = 'Smart Rules AI recuerda, durante un día como máximo, cuándo puede un estudiante volver a intentar una acción de IA después de que el límite de solicitudes de IA la rechazó. Lo hace en un ajuste del plugin en el sitio y no en una tabla de este plugin.';
$string['privacy:metadata:config_plugins:name'] = 'Nombre del ajuste, limitretry_ seguido del id de la regla y del id de usuario del estudiante, por lo que identifica al estudiante.';
$string['privacy:metadata:config_plugins:value'] = 'El momento, como tiempo Unix, en que el estudiante puede volver a intentar la acción de la regla.';
$string['privacy:metadata:course_modules'] = 'Smart Rules AI registra a qué estudiantes les ha abierto una actividad una regla. Lo hace dentro de las restricciones de acceso de la propia actividad, que es un campo del núcleo del módulo del curso y no una tabla de este plugin. Una actividad generada por una regla de IA lleva además, en su número de ID, una clave derivada del estudiante para el que se generó.';
$string['privacy:metadata:course_modules:availability'] = 'Las restricciones de acceso de una actividad. Cuando una regla concede acceso a un estudiante, el plugin añade el id de usuario de ese estudiante a su propia restricción dentro de este campo y la marca como suya. Una exportación o un borrado de privacidad cubre además cualquier otra restricción de usuario que le nombre en las actividades de los cursos con reglas de este plugin; la exportación indica cuándo no está determinada su autoría.';
$string['privacy:metadata:course_modules:idnumber'] = 'El número de ID de una actividad generada por una regla de IA. El plugin lo establece con una clave calculada a partir de la acción de la regla y del id de usuario del estudiante (un hash con clave que empieza por cdrai_), para que nunca se genere dos veces la misma actividad para el mismo estudiante. El id de usuario no se puede recuperar a partir de la clave, pero la clave se deriva de él, así que se trata como dato del estudiante: se exporta con sus datos y se borra cuando esos datos se borran. El texto de esa actividad puede nombrar al estudiante: al borrar esos datos, el nombre, el correo, el nombre de usuario y el número de ID se reemplazan por una palabra neutra.';
$string['privacy:metadata:datacurso_ai'] = 'Se envía contexto del curso al servicio de IA de Datacurso para generar actividades de refuerzo: una vez para solicitar la actividad y, cuando el servicio lo pide, otra vez para aprobar su plan.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'Un identificador aleatorio (UUID) que este sitio genera para cada solicitud y envía con ella, para que el servicio pueda encontrar y borrar la solicitud aunque su respuesta se haya perdido. No identifica a nadie; también se registra en este sitio con la solicitud.';
$string['privacy:metadata:datacurso_ai:instructions'] = 'El prompt que describe la actividad de refuerzo a generar. Lleva texto libre de dos orígenes, así que lo que contiene depende de cómo se configuraron el curso y la acción. Primero, el prompt configurado en la acción: si usa los marcadores del curso, el nombre del curso se envía como parte de él. Segundo, y se usen marcadores o no, el prompt de contexto de IA del curso (el que un docente guardó en Course Creator AI, que este plugin lee pero no almacena) se antepone cuando el curso tiene uno definido. Antes de que la solicitud salga de Moodle, el nombre, el correo electrónico, el nombre de usuario y el número de ID del estudiante, y la URL del curso, se reemplazan por marcas de sustitución, que solo se restauran en la actividad creada en este sitio; la solicitud sigue llevando un seudónimo estable del usuario, por lo que se trata de seudonimización y no de anonimización, y el dato sigue siendo dato personal. Solo se reemplazan las apariciones exactas y como palabra completa: una forma mal escrita o parcial de ellas, o los datos de cualquier persona distinta del estudiante para el que se genera la actividad, se envían tal como están escritos.';
$string['privacy:metadata:datacurso_ai:lang'] = 'El idioma en el que se genera la actividad: la preferencia de idioma del usuario y, en su defecto, el idioma del curso, luego el idioma de la sesión en la que corre la tarea y, por último, inglés.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Un identificador aleatorio y persistente de este sitio Moodle. Este plugin no lo establece: la conexión compartida de Datacurso (aiprovider_datacurso) lo añade a la solicitud de la actividad y a la aprobación de su plan. El servicio de cursos lo necesita para aplicar el límite de solicitudes de cada sitio y para limitar un borrado a este sitio.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'La dirección de este sitio Moodle. Este plugin ya no la establece, pero la conexión compartida de Datacurso (aiprovider_datacurso) la añade a cada solicitud que envía, así que sigue saliendo del sitio con cada solicitud.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'El número del tenant de Workplace cuya licencia usa la solicitud. Lo añade la conexión compartida de Datacurso (aiprovider_datacurso); este plugin no lo establece.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'La zona horaria de la cuenta con la que se ejecuta la solicitud. Este plugin no la establece: la conexión compartida de Datacurso (aiprovider_datacurso) la añade a cada solicitud que envía. Las reglas se ejecutan desde tareas programadas, así que normalmente es la zona horaria de la cuenta con la que corre la tarea (por lo general, el administrador) o la del sitio, no la del estudiante.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un seudónimo del usuario para el que se genera la actividad de refuerzo, no el id de usuario de Moodle. Este plugin construye ese seudónimo con la conexión compartida de Datacurso (aiprovider_datacurso) y lo pone en la solicitud, nunca el id real: el id real nunca sale del sitio, pero todas las solicitudes del mismo estudiante llevan el mismo seudónimo, por lo que el servicio puede vincularlas. Se envía con la solicitud de la actividad y con la aprobación de su plan, para que el uso se facture a ese estudiante y no a la cuenta con la que corre la tarea programada.';
$string['privacy:metadata:datacurso_course_service'] = 'El servicio de cursos de Datacurso guarda, por cada solicitud de actividad con IA, un hilo con lo que recibió y lo que produjo. El borrado de estos hilos se solicita al servicio de cursos; hasta que el servicio lo confirma, las solicitudes siguen registradas en este sitio y el borrado se reintenta.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'La actividad que el servicio generó para el estudiante.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'Las instrucciones de la actividad que el servicio recibió para el estudiante.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'La configuración de la solicitud: idioma, generación de imágenes y aprobación.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'El id del estudiante para quien se hizo la solicitud.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'Las solicitudes de actividades con IA que el plugin envió al servicio de cursos por cada estudiante, para poder exportarlas y pedir su borrado.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'La acción de la regla que hizo la solicitud.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'Un identificador aleatorio que este sitio generó para la solicitud y envió con ella al servicio de cursos, para poder encontrarla y borrarla aunque su respuesta se haya perdido. No identifica a nadie.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'La actividad generada por la solicitud, cuando ya existe.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'El curso en el que se hizo la solicitud.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'Cuántas veces seguidas el borrado de la solicitud en el servicio de cursos falló o no pudo verificarse.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'Cuándo ocurrió el último intento de borrado fallido o no verificado.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'Cuándo se pidió el borrado de la solicitud. La solicitud sigue registrada hasta que el servicio de cursos confirma el borrado.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'El id de hilo que el servicio de cursos asignó a la solicitud.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'Cuándo se hizo la solicitud.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'El estudiante para quien se hizo la solicitud.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Restricciones de acceso que una restauración del curso no pudo atribuir al plugin, registradas por cada usuario que listan para poder informarle en una exportación de privacidad.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'La acción de la regla a la que puede pertenecer la restricción, cuando se conoce.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'La actividad cuya restricción de acceso lista al usuario.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'El curso de la actividad.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Por qué se anota la restricción: más de una restricción candidata (ambiguous), atribuida solo por deducción (inferred) o que un borrado no pudo reescribir (toolarge), o un cambio que espera porque otro proceso las estaba modificando (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'Cuándo se registró la nota.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'El usuario que lista la restricción.';
$string['privacy:remotedata'] = 'Datos guardados por el servicio de cursos (Reglas Inteligentes IA)';
$string['privacy:remotedataexplained'] = 'Lo que el servicio de cursos de Datacurso guarda sobre usted para las actividades con IA de este plugin, tal como lo devolvió al hacer esta exportación: cada solicitud (su configuración y el resultado generado), el consumo de IA de cada solicitud (operación, modelo y tokens) y los mensajes de cada conversación. Solo se piden los hilos registrados en este sitio para usted.';
$string['privacy:remotedataunavailable'] = 'No se pudieron obtener los datos guardados por el servicio de cursos de Datacurso al hacer esta exportación (el servicio no estaba disponible o el proveedor de IA está deshabilitado). Las solicitudes registradas en este sitio se listan arriba; pida al administrador del sitio que repita la exportación para incluirlos.';
$string['provider_not_enabled_warning'] = 'Habilite las notificaciones con <strong>Datacurso Message Hub</strong> para que esta acción envíe notificaciones por WhatsApp y SMS utilizando proveedores como Twilio.
Puede habilitarlo desde <a href="{$a}" target="_blank">Configuración de notificaciones</a> buscando <strong>Smart Rules AI notification</strong>.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">Consulte la documentación para más información.</a>';
$string['providerupdaterequired'] = 'Smart Rules AI no está disponible en este momento. Contacta al administrador del sitio.';
$string['providerupdaterequired_admin'] = 'Smart Rules AI necesita el proveedor de IA de Datacurso (aiprovider_datacurso) 1.7.0 o posterior. La versión instalada es anterior, así que Smart Rules AI está en pausa: no se ejecuta ninguna regla y sus páginas permanecen cerradas. Actualiza el proveedor de IA de Datacurso a la versión 1.7.0 o posterior para volver a usarlo.';
$string['recurringinterval'] = 'Intervalo recurrente';
$string['recurringinterval_help'] = 'Ingrese un número entero mayor que 0 que represente un intervalo recurrente de inactividad (p. ej., "7" para cada 7 días de inactividad).';
$string['remote_erasure_task'] = 'Enviar al servicio de cursos los borrados pendientes de solicitudes de actividades con IA';
$string['remoteerasurepending'] = 'Borrados pendientes en el servicio de cursos';
$string['remoteerasurepending_attempts'] = 'Intentos fallidos';
$string['remoteerasurepending_desc'] = 'Estudiantes cuyo borrado de solicitudes de IA en el servicio de cursos lleva pendiente más de {$a} día(s). La tarea programada los sigue enviando; un borrado solo cuenta como hecho cuando el servicio lo confirma y una exportación ya no devuelve los datos.';
$string['remoteerasurepending_firstrequested'] = 'Pendiente desde';
$string['remoteerasurepending_lastfailure'] = 'Último fallo';
$string['remoteerasurepending_more'] = 'Y {$a} más.';
$string['remoteerasurepending_none'] = 'Ningún borrado lleva pendiente más tiempo que ese.';
$string['remoteerasurepending_requests'] = 'Solicitudes';
$string['remoteerasurepending_summary'] = '{$a} estudiante(s) con un borrado pendiente desde hace más tiempo que ese.';
$string['remoteerasurepending_user'] = 'Id de usuario';
$string['remoteerasurependingdays'] = 'Días antes de informar un borrado pendiente';
$string['remoteerasurependingdays_desc'] = 'Un borrado de solicitudes de IA en el servicio de cursos que siga pendiente después de estos días se lista abajo, para darle seguimiento. Valor por defecto: 7.';
$string['remoteerasurependingdays_invalid'] = 'Introduce un número entero de días, al menos 1.';
$string['rolestonotify'] = 'Roles a notificar';
$string['rolestonotify_help'] = 'Seleccione los roles que el usuario debe tener para recibir la notificación. Debe seleccionar al menos uno.';
$string['ruleactivateconfirm'] = 'Está a punto de activar esta regla. Una vez activada no se podrá modificar nunca más: su nombre, descripción, condiciones y acciones quedan permanentes. Podrá pausarla y reactivarla en cualquier momento, y eliminarla por completo. Pausar tiene su propio riesgo: mientras está en pausa la regla no hace nada, y al reactivarla actúa sobre todos los que cumplan sus condiciones en ese momento, incluidas las personas sobre las que ya actuó. Las reglas de un solo disparo se pausan solas tras ejecutarse y siguen el mismo comportamiento al reactivarse, sin más advertencias.';
$string['ruleactivateconfirmbutton'] = 'Activar permanentemente';
$string['ruleactivatedsuccessfully'] = 'La regla fue activada. Ya no se puede modificar: solo pausar, reactivar o eliminar.';
$string['ruleactivationactionbroken'] = 'Una regla no puede activarse mientras este sitio no pueda cargar una de sus acciones: el plugin al que pertenece puede faltar o estar desactivado. Quite la acción, o restaure el plugin, y actívela entonces: la activación es permanente.';
$string['ruleactivationactionidle'] = 'Una regla no puede activarse mientras una de sus acciones no pudiera hacer nada si se ejecutara. Una acción de "habilitar actividad" necesita al menos una actividad elegida que siga existiendo. Elija sus actividades y actívela entonces: la activación es permanente.';
$string['ruleactivationincomplete'] = 'Una regla no se puede activar hasta que tenga al menos una condición y una acción, y toda acción de "habilitar actividad" tenga sus actividades elegidas. Guárdela, complete sus componentes y actívela entonces: la activación es permanente.';
$string['ruleactivationnoactions'] = 'Una regla no puede activarse hasta que tenga al menos una acción. Agregue una y actívela entonces: la activación es permanente.';
$string['ruleactivationnoconditions'] = 'Una regla no puede activarse hasta que tenga al menos una condición. Agregue una y actívela entonces: la activación es permanente.';
$string['ruleactive'] = 'Activa';
$string['ruleactive_help'] = 'Habilitar o deshabilitar la regla';
$string['ruleadd'] = 'Añadir regla';
$string['ruleaddedsuccessfully'] = 'Regla añadida correctamente';
$string['rulealreadyactivated'] = 'Esta regla ya fue activada. La activación ocurre solo una vez: desde la lista de reglas puede pausarla o reactivarla, o eliminarla por completo.';
$string['rulecopyname'] = '{$a} (copia)';
$string['rulecopynamenumbered'] = '{$a->name} (copia {$a->n})';
$string['ruleduplicated'] = 'Regla duplicada. La copia está inactiva y es totalmente editable.';
$string['ruleexecuted'] = 'Ejecutada';
$string['ruleinactive'] = 'Inactiva';
$string['rulelocked'] = 'Esta regla ya fue activada y no se puede modificar. Puede pausarla o reactivarla, o eliminarla por completo.';
$string['rulelockededitsdiscarded'] = 'Esta regla está bloqueada, así que solo se guardó su estado de activación: los demás cambios fueron descartados.';
$string['rulepaused'] = 'En pausa';
$string['rules'] = 'Reglas';
$string['rules_help'] = 'Las reglas se utilizan para definir un conjunto de condiciones y acciones que se ejecutarán';
$string['ruleupdatedsuccessfully'] = 'Regla actualizada correctamente';
$string['searchcourseactivitymodules'] = 'Buscar módulos de actividad del curso';
$string['selectanactivity'] = 'Seleccioná una actividad';
$string['sendnotification'] = 'Enviar notificación';
$string['sendnotification_description'] = 'Enviar notificación "{$a}" a los usuarios';
$string['sendnotification_description_details'] = 'Destinatarios: {$a->primaryroles}. Con copia a: {$a->copyroles}. Mensaje: "{$a->body}"';
$string['task_skipped_plugindisabled'] = 'El plugin está deshabilitado en el proveedor de IA de Datacurso; se omite la ejecución.';
$string['task_skipped_providerupdaterequired'] = 'El proveedor de IA de Datacurso es anterior a la 1.7.0; se omite la ejecución. Actualiza el proveedor de IA de Datacurso a la versión 1.7.0 o posterior.';
$string['taskbatchsize'] = 'Usuarios por lote';
$string['taskbatchsize_desc'] = 'Cuántos usuarios matriculados toma cada tarea programada por vez mientras recorre un curso. Las tareas nunca retienen más de esa cantidad a la vez, así que un valor menor cuesta menos memoria por corrida y más consultas; uno mayor, al revés. Los cursos que superan este valor se informan en el registro de la tarea. Por omisión: 500.';
$string['typemissing'] = 'Falta el valor "type"';
$string['viewactions'] = 'Ver acciones';
$string['viewconditions'] = 'Ver condiciones';
$string['weeks'] = 'Semanas';
