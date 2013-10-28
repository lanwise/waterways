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
<div id="jofacebookgallery-fba">
	<fieldset class="adminform">
		<legend><?php echo JText::_('COM_JOFACEBOOKGALLERY_SELECT_ALBUM')?></legend>
		<ul>
			<?php if(count($this->facebook_albums_info['data']) >0){?>
				<?php foreach($this->facebook_albums_info['data'] AS $facebook_album) {?>
					<li class="joicon-16-edb-categories">
						<a onclick="if (window.parent) window.parent.JoSelectFbAlbumPage('<?php echo $facebook_album["id"]?>', '<?php echo $facebook_album["name"]?>');" href="#"><?php echo $facebook_album['name']?></a> [<?php echo @$facebook_album['count']?> <?php echo JText::_('COM_JOFACEBOOKGALLERY_PHOTO')?>]
					</li>			
				<?php }?>
			<?php }else{?>
				<li>
					<?php echo JText::_('COM_JOFACEBOOKGALLERY_SELECT_NO_ALBUM')?>
				</li>
			<?php }?>	
		</ul>			
	</fieldset>		
</div>
	