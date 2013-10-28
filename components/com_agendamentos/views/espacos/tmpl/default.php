<?php
/**
 * @version     3.0
 * @package     com_agendamentos
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Lanwise <charleycesar@gmail.com> - http://www.lanwise.com.br
 */
// no direct access
defined('_JEXEC') or die;
//$user =&  JFactory::getUser();
$user = JFactory::getUser();
if ( $user->get('guest') ) { //$user->get('guest') retorna '1' caso seja visitante
#echo JText::_('Você é um visitante!');
#Redirect com Joomla
$Redirect =& JFactory::getApplication();
$Redirect->redirect(JURI::root());
} else {
#está autenticado!


?>
<style>
.box-float{
float:left;
width:200px;
height:200px;
padding-top:30px;
/*background-color: #6495ED;
color: #20B2AA;*/
text-align:center;
}
</style>
<script type="text/javascript">
    function deleteItem(item_id){
        if(confirm("<?php echo JText::_('COM_AGENDAMENTOS_DELETE_MESSAGE'); ?>")){
            document.getElementById('form-espaco-delete-' + item_id).submit();
        }
    }
</script>
<h1>Marcação de Horário</h1>
Id : <?php echo $user->id;?><br />
Usuario : <?php echo $user->username;?><br />
Nome : <?php echo $user->name;?><br />
<div><img src="http://www.waterways.com.br/images/003.jpg" width="200px" style="padding-left:25px" /><img style="padding-left:10px" src="http://www.waterways.com.br/images/003.jpg" width="200px" /></div>
<div class="items">
    <ul class="items_list">
<?php $show = false; ?>
        <?php foreach ($this->items as $item) : ?>

            
				<?php
						$show = true;
						?>
							<li class="box-float">
<a style="font-size:125%; font-weight:bold;"
 href='index.php?option=com_agendamentos&view=espacos&layout=quadras&id=<?php echo $item->id;?>'
><?php echo $item->nome_espaco; ?></a>
								<?php
									if(JFactory::getUser()->authorise('core.delete','com_agendamentos')):
									/*
?>
										<!--a href="javascript:deleteItem(<?php echo $item->id; ?>);"><?php echo JText::_("COM_AGENDAMENTOS_DELETE_ITEM"); ?></a-->
										
<form id="form-espaco-delete-<?php echo $item->id; ?>" style="display:inline" action="<?php echo JRoute::_('index.php?option=com_agendamentos&task=espaco.remove'); ?>" method="post" class="form-validate" enctype="multipart/form-data">
											<input type="hidden" name="jform[id]" value="<?php echo $item->id; ?>" />
											<input type="hidden" name="jform[id_tipo_agendamento]" value="<?php echo $item->id_tipo_agendamento; ?>" />
											<input type="hidden" name="jform[nome_espaco]" value="<?php echo $item->nome_espaco; ?>" />
											<input type="hidden" name="jform[created_by]" value="<?php echo $item->created_by; ?>" />
											<input type="hidden" name="option" value="com_agendamentos" />
											<input type="hidden" name="task" value="espaco.remove" />
											<?php echo JHtml::_('form.token'); ?>
										</form>
									<?php
		*/
							endif;

								?>
							</li>

<?php endforeach; ?>
        <?php
        if (!$show):
            echo JText::_('COM_AGENDAMENTOS_NO_ITEMS');
        endif;
        ?>
    </ul>
</div>

<div style="clear:both">
Regras gerais:<br>
<p align="justify">
A quadra de jogo poderá ser agendada apenas com 24 horas de antecedência. Cada login, correspondente a um determinado apartamento, está autorizado a marcar uma hora por dia. Exemplo, se você quer marcar a quadra de jogo para quinta-feira das 16h às 17h, só poderá marcar na quarta-feira (entre 0h01 e 23h59).
</p>
<p align="justify">
A quadra de aulas poderá ser agendada mensalmente. Cada login, correspondente a um determinado apartamento, está autorizado a marcar duas aulas por semana, sendo uma hora cada aula. Em todo dia primeiro, todos os horários disponíveis no mês aparecerão para o usuário logado. Isso significa, que o morador poderá agendar suas aulas para os próximos trinta dias desde que agende os horários no início do mês. Exemplo, se você decidir marcar suas aulas no dia 10 de novembro, poderá marcar horários apenas até o dia 30, pois os os horários de dezembro, só ficarão disponíveis no dia primeiro de dezembro. Recomendamos agilizar as marcações sempre no início de cada mês, a partir da 0h01.
</p>
<p align="justify">
**Lembramos que o morador que faltar duas aulas consecutivas sem comunicar à administração, terá todo os horários, marcados naquele mês, desmarcados. Assim, correrá o risco de ter esses horários ocupados por outro morador.
</p>
<p align="justify">
**As quadras funcionam de segunda à sexta-feira, das 8h às 22h.
</p>
</div>
<?php if ($show): ?>
    <div class="pagination">
        <p class="counter">
            <?php echo $this->pagination->getPagesCounter(); ?>
        </p>
        <?php echo $this->pagination->getPagesLinks(); ?>
    </div>
<?php endif; ?>


									<?php if(JFactory::getUser()->authorise('core.create','com_agendamentos')): ?><!--a href="<?php echo JRoute::_('index.php?option=com_agendamentos&task=espaco.edit&id=0'); ?>"><?php echo JText::_("COM_AGENDAMENTOS_ADD_ITEM"); ?></a-->
	<?php endif; 


}
?>
