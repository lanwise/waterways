<?php
/*------------------------------------------------------------------------
# com_jofacebookgallery - JO Facebook Gallery Component for Joomla 1.6, 1.7, 2.5, 3.x
# ------------------------------------------------------------------------
# author: http://www.joomcore.com
# copyright Copyright (C) 2011 Joomcore.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomcore.com
# Technical Support:  Forum - http://www.joomcore.com/Support
-------------------------------------------------------------------------*/

// No direct access

defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT.'/helpers/html');
JHtml::_('behavior.tooltip');
JHtml::_('behavior.formvalidation');


if($this->item->fb_id !=""){
	$facebook_id = $this->item->fb_id;
}else{
	$facebook_id = @$this->user_profile["id"];	
}	
if($this->item->fb_name !=""){
	$facebook_name = $this->item->fb_name;
} else {
	$facebook_name = @$this->user_profile["name"];
}
if($this->item->fb_accesstoken !=""){
	$accesstoken =$this->item->fb_accesstoken;
} else {
	$accesstoken = @$_SESSION[$this->app_access];
}

?>
<script type="text/javascript">
	Joomla.submitbutton = function(task)
	{
		if (task == 'account.cancel' || document.formvalidator.isValid(document.id('account-form'))) {
			Joomla.submitform(task, document.getElementById('account-form'));
		}
		else {
			alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED'));?>');
		}
	}
	window.addEvent('domready', function() {
		document.id('jform_fb_id').value = '<?php echo $facebook_id?>';
		document.id('jform_fb_name').value = '<?php echo $facebook_name?>';
		document.id('jform_fb_accesstoken').value = '<?php echo $accesstoken?>';
	});	
	
</script>
<form action="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&view=account&layout=edit&id='.(int) $this->item->id); ?>" method="post" name="adminForm" id="account-form" class="form-validate">
	<div class="row-fluid">
		<!-- Begin Weblinks -->
		<div class="span10 form-horizontal">
			<fieldset>
				<div class="tab-content">
					<div class="tab-pane active" id="details">
						<div class="control-group">
							<div class="control-label"><?php echo $this->form->getLabel('app_id'); ?></div>
							<div class="controls"><?php echo $this->form->getInput('app_id'); ?></div>
						</div>
						<div class="control-group">
							<div class="control-label"><?php echo $this->form->getLabel('app_secret'); ?></div>
							<div class="controls"><?php echo $this->form->getInput('app_secret'); ?></div>
						</div>							
						<div class="control-group">
							<div class="control-label">
								<?php echo JText::_('COM_JOFACEBOOKGALLERY_APP_NOTE')?>				
							</div>	
						</div>
						<?php if(trim($this->item->app_id) !='' && trim($this->item->app_secret) !=''){ ?>
						<?php if($this->item->fb_id ==""){?>
							<div class="control-group">
								<div class="control-label">
									<a href="<?php echo $this->loginUrl; ?>"><img src="components/com_jofacebookgallery/assets/images/fb_login.gif"></a>
								</div>	
							</div>	
						<?php }?> 
						<?php if($accesstoken !=""){
						?>	
							
							<div class="control-group">
								<div class="control-label"><?php echo $this->form->getLabel('fb_id'); ?></div>
								<div class="controls"><?php echo $this->form->getInput('fb_id'); ?></div>
							</div>	
							
							<div class="control-group">
								<div class="control-label"><?php echo $this->form->getLabel('fb_name'); ?></div>
								<div class="controls"><?php echo $this->form->getInput('fb_name'); ?></div>
							</div>						
							
							<div class="control-group">
								<div class="control-label"><?php echo $this->form->getLabel('fb_accesstoken'); ?></div>
								<div class="controls"><?php echo $this->form->getInput('fb_accesstoken'); ?></div>
							</div>	
						<?php }?>	
						<?php }?>	
							<div class="control-group">
								<div class="control-label"><?php echo $this->form->getLabel('ordering'); ?></div>
								<div class="controls"><?php echo $this->form->getInput('ordering'); ?></div>
							</div>		
							<div class="control-group">
								<div class="control-label"><?php echo $this->form->getLabel('created'); ?></div>
								<div class="controls"><?php echo $this->form->getInput('created'); ?></div>
							</div>	
							
							<div class="control-group">
								<div class="control-label"><?php echo $this->form->getLabel('id'); ?></div>
								<div class="controls"><?php echo $this->form->getInput('id'); ?></div>
							</div>		

					</div>
					<input type="hidden" name="task" value="" />
					<?php echo JHtml::_('form.token'); ?>
				</div>		
			</fieldset>
		</div>
		<!-- End account -->		
		<!-- Begin Sidebar -->
		<div class="span2">
			<h4><?php echo JText::_('JDETAILS');?></h4>
			<hr />
			<fieldset class="form-vertical">
				<div class="control-group">
					<div class="controls">
						<?php echo $this->form->getValue('fb_name'); ?>
					</div>
				</div>
				<div class="control-group">
					<div class="control-label">
						<?php echo $this->form->getLabel('state'); ?>
					</div>
					<div class="controls">
						<?php echo $this->form->getInput('state'); ?>
					</div>
				</div>				
			</fieldset>
		</div>
		<!-- End Sidebar -->
</form>
