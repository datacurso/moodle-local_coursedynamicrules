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

$string['actions'] = 'Ações';
$string['actions_help'] = 'As ações são usadas para definir o que será executado quando as condições da regra forem atendidas';
$string['addactions'] = 'Adicionar ações';
$string['addconditions'] = 'Adicionar condições';
$string['after'] = 'Depois';
$string['allcourseactivitymodules'] = 'Todos os módulos de atividade do curso';
$string['availabilitybusy'] = 'As restrições de acesso desta atividade estão sendo alteradas por outro processo. Nada foi alterado: tente novamente em instantes.';
$string['availableplaceholders'] = 'Marcadores disponíveis';
$string['backtolistrules'] = 'Voltar à lista de regras';
$string['basedate'] = 'Data base';
$string['basedate_help'] = 'Escolha a data de referência para avaliar a inatividade:

* **Desde a data de inscrição**: Calcula a partir da inscrição do usuário.
* **Desde a data de início do curso**: Calcula a partir do início do curso.
* **A partir da ativação da regra**: Conta a partir da primeira ativação da regra. Pausar e reativar a regra não reinicia a contagem.';
$string['before'] = 'Antes';
$string['checklicensekey'] = 'Verificar chave de licença';
$string['cleanupallmodules'] = 'Limpar restrições de usuário em todas as atividades';
$string['cleanupallmodules_desc'] = 'Desativado por padrão. Desativado, a exclusão, a exportação e a limpeza após uma restauração abrangem apenas cursos com regras do Smart Rules AI (e as restrições escritas pelo plugin). <strong>Atenção: ativado, o plugin também remove usuários das restrições de acesso por usuário escritas à mão pelos professores, em cursos sem regras</strong>: uma exclusão de privacidade remove o id da pessoa e uma restauração de atividades de outro site as esvazia. Uma restrição esvaziada pode deixar a atividade fechada para todos até que um professor a edite.';
$string['complete_activity'] = 'Atividade concluída';
$string['complete_activity_condition_info'] = 'Esta condição verificará quais usuários concluíram o módulo de atividade selecionado.';
$string['complete_activity_description'] = 'Usuários que concluíram o módulo de atividade "{$a->moddescription}"';
$string['completiondate'] = 'Data de conclusão';
$string['componenttargetmissing'] = 'A atividade selecionada não está mais disponível neste curso, então este componente nunca poderá ter efeito.';
$string['conditions'] = 'Condições';
$string['conditions_help'] = 'As condições definem os critérios que devem ser atendidos para executar as ações da regra';
$string['copiedtoclipboard'] = 'Copiado para a área de transferência';
$string['copytoclipboard'] = 'Copiar para a área de transferência';
$string['course_inactivity'] = 'Inatividade no curso em intervalos de tempo';
$string['course_inactivity_custom_description'] = 'Usuários sem atividade no curso por intervalos de {$a->intervals} {$a->unit} a partir de {$a->basedate}';
$string['course_inactivity_info'] = 'Esta condição verificará quais usuários não tiveram atividade no curso dentro dos intervalos especificados.';
$string['course_inactivity_recurring_description'] = 'Usuários sem atividade no curso em intervalos recorrentes de {$a->intervals} {$a->unit} a partir de {$a->basedate}';
$string['course_inactivity_task'] = 'Tarefa de inatividade no curso';
$string['coursedynamicrules:createaction'] = 'Criar ações';
$string['coursedynamicrules:createcondition'] = 'Criar condições';
$string['coursedynamicrules:createrule'] = 'Criar regras';
$string['coursedynamicrules:deleteaction'] = 'Excluir ações';
$string['coursedynamicrules:deletecondition'] = 'Excluir condições';
$string['coursedynamicrules:deleterule'] = 'Excluir regras';
$string['coursedynamicrules:manageaction'] = 'Gerenciar ações';
$string['coursedynamicrules:managecondition'] = 'Gerenciar condições';
$string['coursedynamicrules:managerule'] = 'Gerenciar regras';
$string['coursedynamicrules:notification'] = 'Enviar notificação';
$string['coursedynamicrules:updateaction'] = 'Atualizar ações';
$string['coursedynamicrules:updatecondition'] = 'Atualizar condições';
$string['coursedynamicrules:updaterule'] = 'Atualizar regras';
$string['coursedynamicrules:viewaction'] = 'Ver ações';
$string['coursedynamicrules:viewcondition'] = 'Ver condições';
$string['coursedynamicrules:viewrule'] = 'Ver regras';
$string['courselink'] = 'Link do curso';
$string['coursemoduleelementnotfound'] = 'Elemento de seleção do módulo de atividade do curso não encontrado.';
$string['coursename'] = 'Nome do curso';
$string['coursestartdate'] = 'Data de início do curso';
$string['createaiactivity'] = 'Criar atividade de reforço com IA';
$string['createaiactivity_action_info'] = 'Esta ação solicitará ao serviço Datacurso AI a geração de uma atividade de reforço personalizada para os usuários que atenderem às condições da regra.';
$string['createaiactivity_beforemod'] = 'Colocar antes da atividade';
$string['createaiactivity_beforemod_help'] = 'Selecione a atividade que o novo recurso deve preceder ou mantenha a opção padrão para adicioná-lo ao final da seção.';
$string['createaiactivity_beforemod_none'] = 'Não posicionar antes de outra atividade';
$string['createaiactivity_description'] = 'Gerar uma atividade de reforço com IA na seção "{$a->section}" usando o prompt "{$a->prompt}"';
$string['createaiactivity_generateimages'] = 'Gerar imagens com IA';
$string['createaiactivity_generateimages_label'] = 'Permitir que a IA inclua imagens geradas quando suportado.';
$string['createaiactivity_placeholders_info'] = 'Marcadores disponíveis: <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'Prompt de IA';
$string['createaiactivity_prompt_help'] = 'Escreva a instrução que será enviada ao serviço de IA. Você pode incluir marcadores que serão substituídos antes do envio.';
$string['createaiactivity_section'] = 'Seção do curso';
$string['createrule'] = 'Criar regra';
$string['customintervals'] = 'Intervalos personalizados';
$string['customintervals_help'] = 'Insira números separados por vírgulas representando períodos de inatividade (ex.: "7,14,30").';
$string['datacurso'] = 'Datacurso';
$string['date_from_course_start'] = 'Desde a data de início do curso';
$string['date_from_enrollment'] = 'Desde a data de inscrição';
$string['date_from_now'] = 'A partir da ativação da regra';
$string['days'] = 'Dias';
$string['deleteactioncheck'] = 'Tem certeza de que deseja excluir completamente esta ação?';
$string['deletecondition'] = 'Excluir condição';
$string['deleteconditioncheck'] = 'Tem certeza de que deseja excluir completamente esta condição?';
$string['deletedaction'] = 'Ação excluída <b>{$a}</b>';
$string['deletedcondition'] = 'Condição excluída <b>{$a}</b>';
$string['deletedrule'] = 'Regra excluída <b>{$a}</b>';
$string['deleterule'] = 'Excluir regra';
$string['deleterulecheck'] = 'Tem certeza de que deseja excluir completamente esta regra?';
$string['deletingcondition'] = 'Excluindo condição "{$a}"';
$string['deletingrule'] = 'Excluindo regra "{$a}"';
$string['description'] = 'Descrição';
$string['editactions'] = 'Editar ações';
$string['editconditions'] = 'Editar condições';
$string['editrule'] = 'Editar regra';
$string['enableactivity'] = 'Habilitar atividade';
$string['enableactivity_action_info'] = 'Esta ação habilitará os módulos de atividades selecionados para os usuários que atenderem aos critérios da regra.';
$string['enableactivity_alreadygated'] = 'Outra ação já abre "{$a}", nesta regra ou em outra. Duas ações não podem abrir a mesma atividade: o Moodle exige que ambas a tenham aberto para um estudante, então adicioná-la aqui a fecharia para os estudantes para quem a outra ação já a abriu. Escolha outra atividade. Liberá-la da outra ação só é possível enquanto a regra dessa ação nunca tiver sido ativada.';
$string['enableactivity_description'] = 'Habilitar atividades "{$a}"';
$string['enableactivity_noactivities'] = 'Habilitar atividades: nenhuma escolhida ainda';
$string['enablegradegreaterthanorequal_help'] = 'Habilitar nota maior ou igual a';
$string['enablegradelessthan'] = 'Habilitar nota menor que';
$string['enrollmentdate'] = 'Data de inscrição';
$string['erasedstudent'] = 'Estudante';
$string['erasurepending'] = 'O Smart Rules AI não conseguiu concluir a exclusão em todas as atividades porque outro processo estava alterando as restrições de acesso. A exclusão pendente foi registrada e uma tarefa agendada a conclui.';
$string['erasuretextfailed'] = 'O Smart Rules AI não conseguiu retirar o estudante de todos os textos da atividade {$a}. Edite essa atividade manualmente; o restante da exclusão foi feito.';
$string['errorgradeoutofrange'] = 'O valor deve estar entre {$a->min} e {$a->max}.';
$string['errormaxgradeexceeded'] = 'A nota não pode exceder a nota máxima da atividade.';
$string['errornegativegrade'] = 'A nota deve ser 0 ou maior.';
$string['errornocoursemodule'] = 'Você deve selecionar uma atividade deste curso.';
$string['event:remote_erasure_failed'] = 'A eliminação remota de pedidos de IA continua a falhar';
$string['expectedcompletiondate'] = 'Data de conclusão prevista';
$string['firstname'] = 'Nome do usuário';
$string['fullname'] = 'Nome completo do usuário';
$string['generalsettings'] = 'Configurações gerais';
$string['grade'] = 'Nota';
$string['grade_in_activity'] = 'Nota na atividade';
$string['grade_in_activity_condition_info'] = 'Esta condição verificará qual usuário obteve a nota especificada no módulo de atividade selecionado.';
$string['grade_in_activity_description'] = 'Para "{$a->moddescription}", devem ser obtidas as seguintes notas: {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'deve ser &#x2265;';
$string['gradegreaterthanorequal_help'] = 'A condição é atendida se a nota do usuário for maior ou igual ao valor especificado.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'deve ser <';
$string['gradelessthan_help'] = 'A condição é atendida se a nota do usuário for menor que o valor especificado.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Horas';
$string['intervaltype'] = 'Tipo de intervalo';
$string['intervaltype_help'] = 'Selecione como o intervalo será avaliado:\n\n* **Intervalos personalizados**: Para adicionar valores separados por vírgulas (ex.: 7,14,30) e avaliar a inatividade em momentos específicos.\n* **Intervalo recorrente**: Para avaliar a inatividade em intervalos recorrentes (ex.: a cada 7 dias).';
$string['intervalunit'] = 'Unidade de tempo';
$string['intervalunit_help'] = 'Selecione a unidade de tempo para os intervalos.';
$string['invalidbasedate'] = 'Tipo de data base inválido {$a}';
$string['invalidruleid'] = 'ID de regra inválido';
$string['lastname'] = 'Sobrenome do usuário';
$string['licensekey'] = 'Chave de licença';
$string['licensekey_desc'] = 'Chave de licença necessária para usar este plugin';
$string['licensekeycompany'] = 'Chave de licença para: {$a}';
$string['licensekeycompany_desc'] = 'Chave de licença necessária para usar este plugin para a empresa: {$a}';
$string['licensekeyinvalid'] = 'A chave de licença expirou ou é inválida. Acesse <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> para renová-la ou comprar uma nova.';
$string['licensekeyvalid'] = 'A chave de licença é válida';
$string['messagebody'] = 'Corpo';
$string['messagebody_help'] = 'Os seguintes marcadores podem ser incluídos na mensagem:\n\n* Nome do curso {$a->coursename}\n* Nome completo do usuário {$a->fullname}\n* Nome do usuário {$a->firstname}\n* Sobrenome do usuário {$a->lastname}\n* Nome do módulo de atividade do curso {$a->modulename}\n* Nome da instância do módulo de atividade do curso {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Notificação do Smart Rules AI';
$string['messagesubject'] = 'Assunto';
$string['minutes'] = 'Minutos';
$string['missing_plugins_warning'] = 'Melhore suas notificações! Nossos plugins <strong>Datacurso Message Hub</strong> permitem enviar notificações via WhatsApp e SMS usando provedores como Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">Clique aqui para comprá-los e habilitá-los agora!</a>';
$string['moduleinstancename'] = 'Nome da instância do módulo de atividade do curso';
$string['modulename'] = 'Nome do módulo de atividade do curso';
$string['months'] = 'Meses';
$string['mustselectonerole'] = 'Você deve selecionar pelo menos um papel.';
$string['name'] = 'Nome';
$string['no_complete_activity'] = 'Atividade não concluída';
$string['no_complete_activity_condition_info'] = 'Esta condição verificará qual usuário não concluiu o módulo de atividade selecionado após a data especificada.';
$string['no_complete_activity_description'] = 'Usuários que não concluíram o módulo de atividade "{$a->moddescription}" após {$a->expectedcompletiondate}';
$string['no_complete_activity_task'] = 'Tarefa de atividade não concluída';
$string['no_course_access'] = 'Sem acesso ao curso';
$string['no_course_access_condition_info'] = 'Esta condição verificará quais usuários não acessaram este curso dentro do período especificado.';
$string['no_course_access_description'] = 'Usuários que ficam mais de {$a->periodvalue} {$a->periodunit} sem acessar este curso.';
$string['no_course_access_task'] = 'Tarefa sem acesso ao curso';
$string['notification_action_info'] = 'Esta ação enviará uma notificação aos usuários que atenderem aos critérios da regra.';
$string['now'] = 'ativação da regra';
$string['passgrade'] = 'Conclusão da atividade com nota de aprovação';
$string['passgrade_condition_info'] = 'Esta condição verificará qual usuário concluiu o módulo de atividade selecionado com nota de aprovação.';
$string['passgrade_description'] = 'Usuários que concluíram o módulo de atividade "{$a}" com nota de aprovação';
$string['period'] = 'Período';
$string['period_help'] = 'O tempo mínimo que um usuário deve ficar sem acessar o curso.';
$string['plugin_disabled'] = 'Esta ação requer que o plugin <strong>{$a->pluginname}</strong> esteja habilitado. Acesse a página <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a>, pesquise por <strong>{$a->visiblename}</strong> e habilite-o.';
$string['plugin_missing'] = 'Esta ação requer que o plugin <strong>{$a->pluginname}</strong> esteja instalado e habilitado. Baixe-o em <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> e instale-o.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'Este plugin não está disponível porque a licença do produto expirou ou é inválida. Acesse <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> para renovar ou comprar uma nova licença.';
$string['privacy:export:activitykey'] = 'O número de ID de uma atividade que uma regra de IA gerou para você. É um código calculado a partir da ação da regra e do seu id de usuário: seu id não pode ser recuperado a partir dele, mas ele identifica a atividade como a gerada para você, por isso faz parte dos seus dados. Ele é apagado quando seus dados são apagados.';
$string['privacy:export:airequests'] = 'Solicitações de atividades com IA guardadas pelo serviço de cursos (Smart Rules AI)';
$string['privacy:export:airequestsexplained'] = 'Cada entrada é uma solicitação que este site enviou ao serviço de cursos da Datacurso para gerar uma atividade com IA para si. Para cada fio, o serviço guarda as instruções da atividade, a configuração da solicitação e a atividade gerada. Um id de fio vazio significa que a solicitação foi feita antes de o plugin registar ids de fio. Quando os seus dados são apagados, o plugin pede ao serviço que apague estes fios e só os esquece aqui quando o serviço o confirma. Uma data em erasurerequested significa que o apagamento foi pedido e o serviço de cursos ainda não o confirmou; as solicitações de um curso eliminado aparecem no seu próprio contexto.';
$string['privacy:export:namedrestriction'] = 'Restrições de atividades que citam você (Smart Rules AI)';
$string['privacy:export:namedrestrictionexplained'] = 'O seu id de usuário é citado em {$a} restrição(ões) de acesso desta atividade: restrição que cita esta pessoa; autoria não determinada. Ela pode ter sido escrita por um professor ou por uma regra. Uma eliminação dos seus dados para este plugin remove o seu id dela. Nenhum dado de outro usuário é mostrado aqui.';
$string['privacy:export:pending'] = 'Alterações pendentes nas restrições de acesso';
$string['privacy:export:pending:pendingerase'] = 'Sua exclusão das restrições de acesso desta atividade ainda não foi feita. Uma tarefa a conclui.';
$string['privacy:export:pending:pendinggrant'] = 'Uma regra está aguardando para adicionar você às restrições de acesso desta atividade.';
$string['privacy:export:pending:pendingrevoke'] = 'Sua remoção das restrições de acesso desta atividade após a exclusão da sua conta ainda não foi feita. Uma tarefa a conclui.';
$string['privacy:export:restorenote'] = 'Restrições de atividades que uma restauração do curso não conseguiu atribuir (Smart Rules AI)';
$string['privacy:export:restorenote:ambiguous'] = 'Ao restaurar o curso, mais de uma restrição desta atividade podia ser a escrita pela regra, por isso nenhuma foi atribuída ao Smart Rules AI. O seu id de usuário continua listado em pelo menos uma delas.';
$string['privacy:export:restorenote:inferred'] = 'Ao restaurar o curso, a restrição que lista o seu id de usuário nesta atividade foi atribuída ao Smart Rules AI apenas por dedução, não a partir de um registro do que a regra escreveu.';
$string['privacy:export:restorenote:toolarge'] = 'O Smart Rules AI não conseguiu reescrever as restrições de acesso desta atividade, por isso o seu id de usuário continua listado nelas.';
$string['privacy:export:restorenoteexplained'] = 'O seu id de usuário está guardado numa restrição de acesso desta atividade que o Smart Rules AI não consegue provar que escreveu. Uma eliminação dos seus dados para este plugin remove o seu id dela, salvo se o motivo disser que as restrições são grandes demais: nesse caso, peça ao administrador do site ou ao professor que as reveja. Nenhum dado de outro usuário é mostrado aqui.';
$string['privacy:metadata:course_modules:idnumber'] = 'O número de ID de uma atividade gerada por uma regra de IA. O plugin o define com uma chave calculada a partir da ação da regra e do id de usuário do estudante (um hash com chave que começa com cdrai_), para que a mesma atividade nunca seja gerada duas vezes para o mesmo estudante. O id de usuário não pode ser recuperado a partir da chave, mas a chave é derivada dele, por isso é tratada como dado do estudante: é exportada com os seus dados e apagada quando esses dados são apagados. O texto dessa atividade pode citar o estudante: quando esses dados são apagados, o nome, o e-mail, o nome de usuário e o número de ID são substituídos por uma palavra neutra.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'Um identificador aleatório (UUID) que este site gera para cada pedido e envia com ele, para que o serviço possa encontrar e eliminar o pedido mesmo quando a resposta se perdeu. Não identifica ninguém; também é registado neste site com o pedido.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Um identificador aleatório e permanente deste site Moodle. Este plugin não o define: a conexão compartilhada da Datacurso (aiprovider_datacurso) o adiciona à solicitação da atividade e à aprovação do seu plano. O serviço de cursos precisa dele para aplicar o limite de solicitações de cada site e para restringir uma eliminação a este site.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'O endereço deste site Moodle. Este plugin não o define, mas a versão instalada da conexão compartilhada da Datacurso (aiprovider_datacurso) o adiciona a cada solicitação que envia.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'O número do tenant do Workplace cuja licença a solicitação usa. A conexão compartilhada da Datacurso (aiprovider_datacurso) o adiciona à solicitação; este plugin não o define.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'O fuso horário da conta com a qual a solicitação é executada. Este plugin não o define: a conexão compartilhada da Datacurso (aiprovider_datacurso) o adiciona a cada solicitação que envia. As regras são executadas a partir de tarefas agendadas, então normalmente é o fuso horário da conta que executa a tarefa (geralmente o administrador) ou o padrão do site, e não o do estudante.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Um pseudônimo do usuário para quem a atividade de reforço é gerada, não o id de usuário do Moodle. Este plugin constrói esse pseudônimo com a conexão compartilhada da Datacurso (aiprovider_datacurso) e o coloca na solicitação, nunca o id real: o id real nunca sai do site, mas todas as solicitações do mesmo estudante levam o mesmo pseudônimo, por isso o serviço pode vinculá-las. É enviado com a solicitação da atividade e com a aprovação do seu plano, para que o uso seja cobrado desse estudante e não da conta com a qual a tarefa agendada é executada.';
$string['privacy:metadata:datacurso_course_service'] = 'O serviço de cursos da Datacurso guarda, para cada solicitação de atividade com IA, um fio com o que recebeu e o que produziu. O apagamento destes fios é pedido ao serviço de cursos; até o serviço o confirmar, as solicitações continuam registadas neste site e o apagamento é tentado novamente.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'A atividade que o serviço gerou para o estudante.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'As instruções da atividade que o serviço recebeu para o estudante.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'A configuração da solicitação: idioma, geração de imagens e aprovação.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'O id do estudante para quem a solicitação foi feita.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'As solicitações de atividades com IA que o plugin enviou ao serviço de cursos para cada estudante, para as poder exportar e pedir o seu apagamento.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'A ação da regra que fez a solicitação.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'Um identificador aleatório que este site gerou para o pedido e enviou com ele ao serviço de cursos, para que o pedido possa ser encontrado e eliminado mesmo quando a resposta se perdeu. Não identifica ninguém.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'A atividade gerada pela solicitação, quando já existe.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'O curso em que a solicitação foi feita.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'Quantas vezes seguidas a eliminação do pedido no serviço de cursos falhou ou não pôde ser verificada.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'Quando ocorreu a última tentativa de eliminação falhada ou não verificada.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'Quando foi pedido o apagamento da solicitação. A solicitação continua registada até o serviço de cursos confirmar o apagamento.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'O id de fio que o serviço de cursos deu à solicitação.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'Quando a solicitação foi feita.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'O estudante para quem a solicitação foi feita.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Restrições de acesso que uma restauração do curso não conseguiu atribuir ao plugin, registradas para cada usuário que listam para que ele possa ser informado numa exportação de privacidade.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'A ação da regra a que a restrição pode pertencer, quando conhecida.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'A atividade cuja restrição de acesso lista o usuário.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'O curso da atividade.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Porque a restrição está anotada: mais de uma restrição candidata (ambiguous), atribuída apenas por dedução (inferred) ou não pôde ser reescrita numa eliminação (toolarge), ou uma alteração que aguarda porque outro processo as estava gravando (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'Quando a nota foi registrada.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'O usuário que a restrição lista.';
$string['privacy:remotedata'] = 'Dados guardados pelo serviço de cursos (Smart Rules AI)';
$string['privacy:remotedataexplained'] = 'O que o serviço de cursos da Datacurso guarda sobre si para as atividades com IA deste plugin, tal como o devolveu ao fazer esta exportação: cada solicitação (a sua configuração e o resultado gerado), o consumo de IA de cada solicitação (operação, modelo e tokens) e as mensagens de cada conversa. Só são pedidos os fios registados neste site para si.';
$string['privacy:remotedataunavailable'] = 'Não foi possível obter os dados guardados pelo serviço de cursos da Datacurso ao fazer esta exportação (o serviço não estava disponível ou o fornecedor de IA está desativado). As solicitações registadas neste site estão listadas acima; peça ao administrador do site que repita a exportação para os incluir.';
$string['provider_not_enabled_warning'] = 'Ative as notificações com o <strong>Datacurso Message Hub</strong> para que esta ação envie notificações via WhatsApp e SMS usando provedores como Twilio.
Você pode habilitar em <a href="{$a}" target="_blank">Configurações de notificação</a> pesquisando por <strong>Smart Rules AI notification</strong>.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">Consulte a documentação para mais informações.</a>';
$string['providerupdaterequired'] = 'O Smart Rules AI não está disponível no momento. Entre em contato com o administrador do site.';
$string['providerupdaterequired_admin'] = 'O Smart Rules AI precisa do provedor de IA da Datacurso (aiprovider_datacurso) 1.7.0 ou posterior. A versão instalada é anterior, então o Smart Rules AI está pausado: nenhuma regra é executada e suas páginas permanecem fechadas. Atualize o provedor de IA da Datacurso para a versão 1.7.0 ou posterior para usá-lo novamente.';
$string['recurringinterval'] = 'Intervalo recorrente';
$string['recurringinterval_help'] = 'Insira um valor numérico que represente um intervalo recorrente de inatividade (ex.: "7" para a cada 7 dias de inatividade).';
$string['remote_erasure_task'] = 'Enviar ao serviço de cursos os apagamentos pendentes de solicitações de atividades com IA';
$string['remoteerasurepending'] = 'Eliminações pendentes no serviço de cursos';
$string['remoteerasurepending_attempts'] = 'Tentativas falhadas';
$string['remoteerasurepending_desc'] = 'Estudantes cuja eliminação de pedidos de IA no serviço de cursos está pendente há mais de {$a} dia(s). A tarefa agendada continua a enviá-las; uma eliminação só conta como feita quando o serviço a confirma e uma exportação já não devolve os dados.';
$string['remoteerasurepending_firstrequested'] = 'Pendente desde';
$string['remoteerasurepending_lastfailure'] = 'Última falha';
$string['remoteerasurepending_more'] = 'E mais {$a}.';
$string['remoteerasurepending_none'] = 'Nenhuma eliminação está pendente há mais tempo do que isso.';
$string['remoteerasurepending_requests'] = 'Pedidos';
$string['remoteerasurepending_summary'] = '{$a} estudante(s) com uma eliminação pendente há mais tempo do que isso.';
$string['remoteerasurepending_user'] = 'Id do utilizador';
$string['remoteerasurependingdays'] = 'Dias antes de reportar uma eliminação pendente';
$string['remoteerasurependingdays_desc'] = 'Uma eliminação de pedidos de IA no serviço de cursos ainda pendente após este número de dias é listada abaixo, para acompanhamento. Predefinição: 7.';
$string['remoteerasurependingdays_invalid'] = 'Introduza um número inteiro de dias, pelo menos 1.';
$string['rolestonotify'] = 'Funções a notificar';
$string['rolestonotify_help'] = 'Selecione as funções que o usuário deve ter para receber a notificação. Selecione pelo menos uma.';
$string['ruleactive'] = 'Ativa';
$string['ruleactive_help'] = 'Ativar ou desativar a regra';
$string['ruleadd'] = 'Adicionar regra';
$string['ruleaddedsuccessfully'] = 'Regra adicionada com sucesso';
$string['ruleinactive'] = 'Inativa';
$string['rules'] = 'Regras';
$string['rules_help'] = 'As regras são usadas para definir um conjunto de condições e ações que serão executadas';
$string['ruleupdatedsuccessfully'] = 'Regra atualizada com sucesso';
$string['searchcourseactivitymodules'] = 'Pesquisar módulos de atividade do curso';
$string['selectanactivity'] = 'Selecionar uma atividade';
$string['sendnotification'] = 'Enviar notificação';
$string['sendnotification_description'] = 'Enviar notificação "{$a}" aos usuários';
$string['task_skipped_plugindisabled'] = 'O plugin está desativado no provedor de IA da Datacurso; execução ignorada.';
$string['task_skipped_providerupdaterequired'] = 'O provedor de IA da Datacurso é anterior à 1.7.0; execução ignorada. Atualize o provedor de IA da Datacurso para a versão 1.7.0 ou posterior.';
$string['typemissing'] = 'Valor "type" ausente';
$string['weeks'] = 'Semanas';
