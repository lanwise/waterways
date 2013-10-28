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
defined('_JEXEC') or die ('Restricted access');
?>
<script type="text/javascript">
	Joomla.submitbutton = function(task){			
			Joomla.submitform(task, document.getElementById('settings-form'));		
	}
	window.addEvent('domready', function() {
		document.id('p_custom_size_chzn_o_0').addEvent('click', function(e){
			document.id('li_width').setStyle('display', 'none');
			document.id('li_height').setStyle('display', 'none');
		});
		document.id('p_custom_size_chzn_o_1').addEvent('click', function(e){
			document.id('li_width').setStyle('display', 'none');
			document.id('li_height').setStyle('display', 'none');
		});
		document.id('p_custom_size_chzn_o_2').addEvent('click', function(e){
			document.id('li_width').setStyle('display', 'block');
			document.id('li_height').setStyle('display', 'block');
		});
		if(document.id('p_custom_size').value==2) {
			document.id('li_width').setStyle('display', 'block');
			document.id('li_height').setStyle('display', 'block');
		} else {
			document.id('li_width').setStyle('display', 'none');
			document.id('li_height').setStyle('display', 'none');
		}
	});
	
</script>
<form action="" method="post" name="adminForm" id="settings-form" class="form-validate">
	<div class="row-fluid">
		<!-- Begin Weblinks -->
		<div class="span10 form-horizontal">
			<fieldset>
				<ul class="nav nav-tabs">
					<li class="active"><a href="#categoriessettings" data-toggle="tab"><?php echo JText::_('COM_JOFACEBOOKGALLERY_LAYOUT_CATEGORIES_SETTINGS')?></a></li>
					<li class=""><a href="#categorysettings" data-toggle="tab"><?php echo JText::_('COM_JOFACEBOOKGALLERY_LAYOUT_CATEGORY_SETTINGS')?></a></li>
					<li class=""><a href="#albumsettings" data-toggle="tab"><?php echo JText::_('COM_JOFACEBOOKGALLERY_LAYOUT_ALBUM_SETTINGS')?></a></li>
					<li class=""><a href="#photosettings" data-toggle="tab"><?php echo JText::_('COM_JOFACEBOOKGALLERY_LAYOUT_PHOTO_SETTINGS')?></a></li>
					<li class=""><a href="#commentsettings" data-toggle="tab"><?php echo JText::_('COM_JOFACEBOOKGALLERY_COMMENTS_SETTINGS')?></a></li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane active" id="categoriessettings">
						<div class="control-group">							
							<div class="control-label">
								<label class="hasTip required" title=""><?php echo JText::_("COM_JOFACEBOOKGALLERY_CAT_ORDER_BY")?></label></div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->order_by, 'cat_order_by', '', 'value', 'text', SettingsHelper::get('cat_order_by'))?>
							</div>							
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_CAT_ORDER_SORT")?></label>
							</div>	
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->order_sort, 'cat_order_sort', '', 'value', 'text', SettingsHelper::get('cat_order_sort'))?>
							</div>		
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_CAT_WIDTH")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cat_thumbwidth') ?>" id="cat_thumbwidth" name="cat_thumbwidth" >
							</div>	
						</div>					
					
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_CAT_HEIGHT")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cat_thumbheight') ?>" id="cat_thumbheight" name="cat_thumbheight" >
							</div>	
						</div>	
						
						
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NUMBER_OF_COLUMN")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cat_column') ?>" id="cat_column" name="cat_column" >
							</div>	
						</div>
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NUMBER_OF_ROWS")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cat_rows') ?>" id="cat_rows" name="cat_rows" >
							</div>	
						</div>	
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_CAT_TITLE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'cat_showtitle', '', SettingsHelper::get('cat_showtitle')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_CAT_DATE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'cat_showdate', '', SettingsHelper::get('cat_showdate')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_SOCIAL_SHARE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'cat_socialshare', '', SettingsHelper::get('cat_socialshare')) ?>
								</fieldset>
							</div>	
						</div>	
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_COMMENT")?></label>																	
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'cat_enable_comment', '', SettingsHelper::get('cat_enable_comment')) ?>
								</fieldset>		
							</div>									
						</div>											
					</div>
					
					<div class="tab-pane" id="categorysettings">
						<div class="control-group">							
							<div class="control-label">
								<label class="hasTip required" title=""><?php echo JText::_("COM_JOFACEBOOKGALLERY_ALBUM_ORDER_BY")?></label></div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->order_by, 'al_order_by', '', 'value', 'text', SettingsHelper::get('al_order_by'))?>
							</div>							
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_ALBUM_ORDER_SORT")?></label>
							</div>	
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->order_sort, 'al_order_sort', '', 'value', 'text', SettingsHelper::get('al_order_sort'))?>
							</div>		
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_ALBUM_WIDTH")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('al_thumbwidth') ?>" id="al_thumbwidth" name="al_thumbwidth" >
							</div>	
						</div>					
					
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_ALBUM_HEIGHT")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('al_thumbheight') ?>" id="al_thumbheight" name="al_thumbheight" >
							</div>	
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SIZE_IMAGE_USE_THUMB")?></label>
							</div>	
							<div class="controls">	
								<?php echo JHTML::_('select.genericList',$this->option_thumbimage, 'al_option_thumbimage', '', 'value', 'text', SettingsHelper::get('al_option_thumbimage'))?>
							</div>	
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NUMBER_OF_COLUMN")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('al_column') ?>" id="al_column" name="al_column" >
							</div>	
						</div>
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NUMBER_OF_ROWS")?></label>
							</div>	
							<div class="controls">	
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('al_rows') ?>" id="al_rows" name="al_rows" >
							</div>	
						</div>	
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_CC_TITLE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'cc_showtitle', '', SettingsHelper::get('cc_showtitle')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_CC_DATE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'cc_showdate', '', SettingsHelper::get('cc_showdate')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_CATEGORY_DESCRIPTION")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'c_show_desc', '', SettingsHelper::get('c_show_desc')) ?>
								</fieldset>	
							</div>	
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_POSITION_SHOW_DESCRIPTION")?></label>
							</div>	
							<div class="controls">	
								<?php echo JHTML::_('select.genericList',$this->position_description, 'c_position_desc', '', 'value', 'text', SettingsHelper::get('c_position_desc'))?>
							</div>	
						</div>		
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_C_TITLE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'ca_showtitle', '', SettingsHelper::get('ca_showtitle')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_C_DATE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'ca_showdate', '', SettingsHelper::get('ca_showdate')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_SOCIAL_SHARE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'c_socialshare', '', SettingsHelper::get('c_socialshare')) ?>
								</fieldset>
							</div>	
						</div>		
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_COMMENT")?></label>																	
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'c_enable_comment', '', SettingsHelper::get('c_enable_comment')) ?>
								</fieldset>		
							</div>									
						</div>										
					</div>
										
					
					<div class="tab-pane" id="albumsettings">				
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_ORDER_BY")?></label>												
							</div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->order_by, 'p_order_by', '', 'value', 'text', SettingsHelper::get('p_order_by'))?>		
							</div>						
						</div>	
					
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_ORDER_SORT")?></label>																		
							</div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->order_sort, 'p_order_sort', '', 'value', 'text', SettingsHelper::get('p_order_sort'))?>
							</div>									
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_WIDTH")?></label>																		
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('p_thumbwidth') ?>" id="p_thumbwidth" name="p_thumbwidth" >
							</div>									
						</div>	
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_HEIGHT")?></label>																		
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('p_thumbheight') ?>" id="p_thumbheight" name="p_thumbheight" >
							</div>									
						</div>	
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SIZE_IMAGE_USE_THUMB")?></label>
							</div>	
							<div class="controls">	
								<?php echo JHTML::_('select.genericList',$this->option_thumbimage, 'p_option_thumbimage', '', 'value', 'text', SettingsHelper::get('p_option_thumbimage'))?>
							</div>	
						</div>	
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NUMBER_OF_COLUMN")?></label>																		
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('p_column') ?>" id="p_column" name="p_column" >
							</div>									
						</div>	
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NUMBER_OF_ROWS")?></label>																		
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('p_rows') ?>" id="p_rows" name="p_rows" >
							</div>									
						</div>	
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_AL_TITLE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'al_showtitle', '', SettingsHelper::get('al_showtitle')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_AL_DATE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'al_showdate', '', SettingsHelper::get('al_showdate')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_ALBUM_DESCRIPTION")?></label>									
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'a_show_desc', '', SettingsHelper::get('a_show_desc')) ?>
								</fieldset>	
							</div>									
						</div>		
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_POSITION_SHOW_DESCRIPTION")?></label>						
							</div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->position_description, 'a_position_desc', '', 'value', 'text', SettingsHelper::get('a_position_desc'))?>												
							</div>									
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_COMMENT")?></label>																	
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'a_enable_comment', '', SettingsHelper::get('a_enable_comment')) ?>
								</fieldset>		
							</div>									
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_USING_COMMENT")?></label>						
							</div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->use_comment, 'a_use_comment', '', 'value', 'text', SettingsHelper::get('a_use_comment'))?>												
							</div>									
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_AP_TITLE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'ap_showtitle', '', SettingsHelper::get('ap_showtitle')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_AP_DATE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'ap_showdate', '', SettingsHelper::get('ap_showdate')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_SOCIAL_SHARE")?></label>								
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'a_socialshare', '', SettingsHelper::get('a_socialshare')) ?>
								</fieldset>		
							</div>									
						</div>
					</div>
									
					
					<div class="tab-pane" id="photosettings">		
											
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_CUSTOM_SIZE")?></label>						
							</div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->photo_size, 'p_custom_size', '', 'value', 'text', SettingsHelper::get('p_custom_size'))?>
							</div>
						</div>
						<div id="li_width" class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_SHOW_WIDTH")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('p_custom_width') ?>" id="p_custom_width" name="p_custom_width" >
							</div>
						</div>
						<div id="li_height" class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_SHOW_HEIGHT")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('p_custom_height') ?>" id="p_custom_height" name="p_custom_height" >
							</div>
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_NEXT_PREV_WIDTH")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('navwidth') ?>" id="navwidth" name="navwidth" >
							</div>
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_PHOTO_NEXT_PREV_HEIGHT")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('navheight') ?>" id="navheight" name="navheight" >
							</div>
						</div>
						
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SIZE_IMAGE_USE_THUMB")?></label>
							</div>	
							<div class="controls">	
								<?php echo JHTML::_('select.genericList',$this->option_thumbimage, 'nav_option_thumbimage', '', 'value', 'text', SettingsHelper::get('nav_option_thumbimage'))?>
							</div>	
						</div>	
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_P_TITLE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'p_showtitle', '', SettingsHelper::get('p_showtitle')) ?>
								</fieldset>
							</div>	
						</div>
						<div class="control-group">		
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_P_DATE")?></label>
							</div>	
							<div class="controls">	
								<fieldset class="radio btn-group joaddstyle">
								<?php echo JHTML::_('select.booleanlist', 'p_showdate', '', SettingsHelper::get('p_showdate')) ?>
								</fieldset>
							</div>	
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_COMMENT")?></label>						
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'p_enable_comment', '', SettingsHelper::get('p_enable_comment')) ?>
								</fieldset>
							</div>
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_USING_COMMENT")?></label>						
							</div>
							<div class="controls">
								<?php echo JHTML::_('select.genericList',$this->use_comment, 'p_use_comment', '', 'value', 'text', SettingsHelper::get('p_use_comment'))?>
							</div>
						</div>
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_SHOW_SOCIAL_SHARE")?></label>						
							</div>
							<div class="controls">
								<fieldset class="radio btn-group joaddstyle">
									<?php echo JHTML::_('select.booleanlist', 'p_socialshare', '', SettingsHelper::get('p_socialshare')) ?>
								</fieldset>
							</div>
						</div>
					</div>
					
					
					<div class="tab-pane" id="commentsettings">		
											
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_APP_ID")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cm_appid') ?>" id="cm_appid" name="cm_appid" >
							</div>
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_APP_SECRET")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cm_appsecret') ?>" id="cm_appsecret" name="cm_appsecret" >
							</div>
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_APP_CREATE_APP")?></label>							</div>
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_NUMBER_OF_POSTS")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cm_numberpost') ?>" id="cm_numberpost" name="cm_numberpost" >
							</div>
						</div>
						
						<div class="control-group">
							<div class="control-label">
								<label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FACEBOOK_NUMBER_OF_WIDTH")?></label>						
							</div>
							<div class="controls">
								<input type="text" size="20" class="inputbox required" value="<?php echo SettingsHelper::get('cm_width') ?>" id="cm_width" name="cm_width" >
							</div>
						</div>
					</div>	
					<input type="hidden" name="task" value="" />
				</div>
				
				
			</fieldset>			
		</div>
	</div>	
</form>