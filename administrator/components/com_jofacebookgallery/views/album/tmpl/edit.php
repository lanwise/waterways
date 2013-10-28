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
$doc =JFactory::getDocument();
$doc->addScriptDeclaration('
	function JoSelectFbAlbumPage(album_id, album_name) {
		document.getElementById("jformfb_album_id").value = album_id;	
		document.getElementById("jformfb_album_name").value = album_name;		
		SqueezeBox.close();	}
');	
?>
<script type="text/javascript">
	Joomla.submitbutton = function(task)
	{
		if (task == 'album.cancel' || document.formvalidator.isValid(document.id('category-form'))) {
			<?php echo $this->form->getField('description')->save(); ?>
			Joomla.submitform(task, document.getElementById('category-form'));
		}
		else {
			alert('<?php echo $this->escape(JText::_('JGLOBAL_VALIDATION_FORM_FAILED'));?>');
		}
	}
</script>

<form action="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&layout=edit&id='.(int) $this->item->id); ?>" method="post" name="adminForm" id="category-form" class="form-validate">
	<div class="row-fluid">
		<!-- Begin Weblinks -->
		<div class="span10 form-horizontal">

	<fieldset>
		<ul class="nav nav-tabs">
			<li class="active"><a href="#details" data-toggle="tab"><?php echo empty($this->item->id) ? JText::_('COM_JOFACEBOOKGALLERY_NEW_ALBUM') : JText::sprintf('COM_JOFACEBOOKGALLERY_EDIT_ALBUM', $this->item->id); ?></a></li>
			<li><a href="#publishing" data-toggle="tab"><?php echo JText::_('JGLOBAL_FIELDSET_PUBLISHING');?></a></li>
			<?php
			$fieldSets = $this->form->getFieldsets('metadata');
			foreach ($fieldSets as $name => $fieldSet) :
			?>
			<li><a href="#metadata-<?php echo $name;?>" data-toggle="tab"><?php echo JText::_($fieldSet->label);?></a></li>
			<?php endforeach; ?>
		</ul>
		<div class="tab-content">
			<div class="tab-pane active" id="details">
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('name'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('name'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('category_id'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('category_id'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('ordering'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('ordering'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('description'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('description'); ?></div>
				</div>	
				
				
				<h4><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_SETTINGS")?></h4><hr>			
				<fieldset class="adminform">
					<?php if($this->item->fb_album_id ==""){?>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_USER")?></label>
							</div>
							<div class="controls">	
								<?php echo JHTML::_('select.genericlist',  $this->option_fb_acc, 'jform[fb_account_id]', 'onchange="setFbpage();"', 'value', 'text', $this->item->fb_account_id);?>
							</div>	
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_PAGE")?></label>
							</div>
							<div class="controls">	
								<select name="jform[fbpage]" id="fbpage" onchange="document.getElementById('pglinktoalbum').href = 'index.php?option=com_jofacebookgallery&view=album&layout=albuminfo&tmpl=component&fbinfo=' + this.value; document.getElementById('jocreatealbum').href = 'index.php?option=com_jofacebookgallery&view=album&layout=createnewalbum&tmpl=component&fbinfo=' + this.value"></select>
							</div>	
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_ALBUM")?></label>
							</div>
							<div class="controls">
								<span class="input-append">	
									<input type="hidden" size="40" class="inputbox" value="<?php echo $this->item->fb_album_id?>" name="jform[fb_album_id]" id="jformfb_album_id" >	
									<input type="text" size="40" class="inputbox input-medium" value="<?php echo $this->item->fb_album_name?>" name="jform[fb_album_name]" id="jformfb_album_name" readonly="readonly">
									<a rel="{handler: 'iframe', size: {x: 650, y: 375}}" href="" title="Select Album" class="modal btn btn-primary" id="pglinktoalbum">
										<i class="icon-list icon-white"></i><?php echo JText::_('COM_JOFACEBOOKGALLERY_SELECT_ALBUM_FACEBOOK')?>
									</a>									
									<a style="margin-left: 20px;" rel="{handler: 'iframe', size: {x: 350, y: 350}}" href="" title="Select Album" class="modal btn btn-primary" id="jocreatealbum">
										<?php echo JText::_('COM_JOFACEBOOKGALLERY_CREATE_NEW_ALBUM_FACEBOOK')?>			
									</a>									
								</span>	
							</div>	
						</div>	
						<?php }else{?>
							<div class="control-group">
								<div class="control-label">
									<label title="" class="hasTip required" for="jform_name"><?php echo JText::_('COM_JOFACEBOOKGALLERY_USING_FACEBOOK_ALBUM')?> <strong style="font-size: 13px;"><a target="_blank" href="<?php echo $this->item->link?>"><?php echo $this->item->fb_album_name?></a></strong> </label>
									<input type="hidden" size="40" class="inputbox" value="<?php echo $this->item->fb_account_id?>" id="fb_account_id" name="fb_account_id" >
									<input type="hidden" size="40" class="inputbox" value="<?php echo $this->item->fbpage?>" id="fbpage" name="fbpage" >		
									<input type="hidden" size="40" class="inputbox" value="<?php echo $this->item->fb_album_id?>" id="fb_album_id" name="fb_album_id" >	
									<input type="hidden" size="40" class="inputbox" value="<?php echo $this->item->fb_album_name?>" id="fb_album_name" name="fb_album_name">
								</div>	
							</div>	
						<?php }?>				
				</fieldset>				
			</div>

			<div class="tab-pane" id="publishing">
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('alias'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('alias'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('id'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('id'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('created_by'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('created_by'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('created_by_alias'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('created_by_alias'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('created'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('created'); ?></div>
				</div>
				
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('modified_by'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('modified_by'); ?></div>
				</div>
				<div class="control-group">
					<div class="control-label"><?php echo $this->form->getLabel('modified'); ?></div>
					<div class="controls"><?php echo $this->form->getInput('modified'); ?></div>
				</div>				
			</div>

			<?php echo $this->loadTemplate('metadata'); ?>

			<input type="hidden" name="task" value="" />
			<?php echo JHtml::_('form.token'); ?>
		</div>
		</div>
		<!-- End Weblinks -->		
		<!-- Begin Sidebar -->
		<div class="span2">
			<h4><?php echo JText::_('JDETAILS');?></h4>
			<hr />
			<fieldset class="form-vertical">
				<div class="control-group">
					<div class="controls">
						<?php echo $this->form->getValue('title'); ?>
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

				<div class="control-group">
					<div class="control-label">
						<?php echo $this->form->getLabel('access'); ?>
					</div>
					<div class="controls">
						<?php echo $this->form->getInput('access'); ?>
					</div>
				</div>
				<div class="control-group">
					<div class="control-label">
						<?php echo $this->form->getLabel('language'); ?>
					</div>
					<div class="controls">
						<?php echo $this->form->getInput('language'); ?>
					</div>
				</div>
			</fieldset>
		</div>
		<!-- End Sidebar -->
</form>
