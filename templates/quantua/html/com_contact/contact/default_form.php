
<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_contact
 *
 * @copyright   Copyright (C) 2005 - 2013 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;
JHtml::_('behavior.keepalive');
JHtml::_('behavior.formvalidation');
JHtml::_('behavior.tooltip');

if (isset($this->error)) : ?>
	<div class="contact-error">
		<?php echo $this->error; ?>
	</div>
	 
<?php endif; ?>
<script type="text/javascript" >
function changeUrl(params){
window.location = params;	
	
	}
</script>
<?php
if(!($_GET['check'])){
$_GET['check'] = 'ADM';	
	}
?>
<div class="contact-form">

	<form id="contact-form" action="<?php echo JRoute::_('index.php'); ?>" method="post" class="form-validate form-horizontal">
		<fieldset> 
			<legend><?php echo JText::_('COM_CONTACT_FORM_LABEL'); ?></legend>

<div class="control-group">			
						<div class="control-label"><input name="id" type="radio" value="1:administracao" onclick="location.href='http://www.waterways.com.br/contato.html?check=ADM';" <?php if($_GET['check']=='ADM'){echo 'checked';}else{if(!$_GET['check']){echo 'checked';}}?> />Fale com a Administração</div>
						<div class="control-label"><input name="id" type="radio" value="2:sindico" onclick="location.href='http://www.waterways.com.br/contato/2-sindico.html?check=SINDICO';" <?php if($_GET['check']=='SINDICO'){echo 'checked';}?> />Fale com o Sindico</div>
						
</div>
				
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_name'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_name'); ?></div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_email'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_email'); ?></div>
			</div>
					<div class="control-group">
				<div class="control-label"><?php echo "Bloco"; ?></div>
				<div class="controls"><select name="jform[contact_bloco]" id="jform_contact_bloco"> <option value="">Selecione um Bloco</option>
<option value="01 - WATERWAYS WIND ROSE WEST">01 - WATERWAYS WIND ROSE WEST</option>
<option value="02 - WATERWAYS SOUTHWEST">02 - WATERWAYS SOUTHWEST
</option>
<option value="03 - WATERWAYS WEST">03 - WATERWAYS WEST</option>
<option value="04 - WATERWAYS NORTHWEST">04 - WATERWAYS NORTHWEST</option>
<option value="05 - WATERWAYS NORTH">05 - WATERWAYS NORTH</option>
<option value="06 - WATERWAYS NORTHEAST">06 - WATERWAYS NORTHEAST</option>
<option value="07 - WATERWAYS EAST">07 - WATERWAYS EAST</option>
<option value="08 - WATERWAYS SOUTHEAST">08 - WATERWAYS SOUTHEAST</option>
<option value="09 - WATERWAYS ROSE EAST">09 - WATERWAYS ROSE EAST</option>				
				</select></div>
			</div>		
			<div class="control-group">
				<div class="control-label"><?php echo "Apartamento"; ?></div>
				<div class="controls"><input name="jform[contact_apt]" id="jform_contact_apt" value="" class="required" size="30" required="required" aria-required="true" type="text"></div>
			</div>
		
						
			<div class="control-group">
				<div class="control-label"><?php echo "Assunto"; ?> 
			
				<?php #echo $this->form->getLabel('contact_subject'); ?></div>
				<div class="controls">
				
<select name="jform[contact_subject]" id="jform_contact_emailmsg"> <option value="">Selecione um Assunto</option>
<option value="Duvidas - <?php echo $_GET['check']; ?> - ">Dúvidas</option>
<option value="Sugestoes - <?php echo $_GET['check']; ?> -">Sugestões</option>
<option value="Elogios - <?php echo $_GET['check']; ?> -">Elogios</option>
<option value="Reclamacoes - <?php echo $_GET['check']; ?> -">Reclamações</option>
<option value="Outros - <?php echo $_GET['check']; ?> -">Outros</option>

				</select>					
				
				</div>
			</div>
			<div class="control-group">
				<div class="control-label"><?php echo $this->form->getLabel('contact_message'); ?></div>
				<div class="controls"><?php echo $this->form->getInput('contact_message'); ?></div>
			</div>
			<?php if ($this->params->get('show_email_copy')) { ?>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('contact_email_copy'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('contact_email_copy'); ?></div>
				</div>
			<?php } ?>
			<?php //Dynamically load any additional fields from plugins. ?>
			<?php foreach ($this->form->getFieldsets() as $fieldset) : ?>
				<?php if ($fieldset->name != 'contact'):?>
					<?php $fields = $this->form->getFieldset($fieldset->name);?>
					<?php foreach ($fields as $field) : ?>
						<div class="control-group">
							<?php if ($field->hidden) : ?>
								<div class="controls">
									<?php echo $field->input;?>
								</div>
							<?php else:?>
								<div class="control-label">
									<?php echo $field->label; ?>
									<?php if (!$field->required && $field->type != "Spacer") : ?>
										<span class="optional"><?php echo JText::_('COM_CONTACT_OPTIONAL');?></span>
									<?php endif; ?>
								</div>
								<div class="controls"><?php echo $field->input;?></div>
							<?php endif;?>
						</div>
					<?php endforeach;?>
				<?php endif ?>
			<?php endforeach;?>

			<div class="form-actions"><button class="btn btn-primary validate" type="submit"><?php echo JText::_('COM_CONTACT_CONTACT_SEND'); ?></button>
				
				<input type="hidden" name="option" value="com_contact" />
				<input type="hidden" name="task" value="contact.submit" />
				<input type="hidden" name="return" value="<?php echo $this->return_page;?>" />
				
				<!--input type="hidden" name="id" value="<?php echo $this->contact->slug; ?>" /-->
				<?php echo JHtml::_('form.token'); ?>
			</div>
		</fieldset>
	</form>
</div>
