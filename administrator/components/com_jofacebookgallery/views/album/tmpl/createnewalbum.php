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
JHtml::_('behavior.tooltip');
?>
<form action="" method="post" name="adminForm" id="adminForm">
<div class="col100 ">
	<div>
		<fieldset class="adminform">
			<legend><?php echo JText::_( 'COM_JOFACEBOOKGALLERY_CREATE_NEW_ALBUM_FACEBOOK' ); ?></legend>
				<div class="control-group">
					<div class="control-label"><label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NAME")?><span class="star">&nbsp;*</span></label></div>
					<div class="controls"><input type="text" size="40" class="inputbox required" value="" id="name" name="name" aria-required="true" required="required">	</div>
				</div>
				<div class="control-group">
					<div class="control-label"><label title="" class="hasTip required"><?php echo JText::_("COM_JOFACEBOOKGALLERY_DESCRIPTION")?><span class="star">&nbsp;*</span></label></div>
					<div class="controls"><textarea class="inputbox" rows="3" cols="30" id="description" name="description" aria-invalid="false"></textarea></div>
				</div>
				<div class="control-group">
					<div class="control-label"><button onclick="this.form.submit();"><?php echo JText::_( 'Go' ); ?></button></div>
					
				</div>
							
			
		</fieldset>	
	</div>
</div>		
<div class="clr"></div>
<input type="hidden" name="option" value="com_jofacebookgallery" />
<input type="hidden" name="task" value="album.createalbumfacebook" />
<input type="hidden" name="fb_accesstoken" value="<?php echo $this->facebook_accesstoken?>" />
</form>

