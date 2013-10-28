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
<div class="adminform">
	<div class="cpanel-left">
		<div class="cpanel">
			<div class="joicon-wrapper">
				<div class="icon">
					<a href="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&view=album&layout=edit')?>">
						<img alt="" src="components/com_jofacebookgallery/assets/images/icon-48-album.png"><span><?php echo JTEXT::_('COM_JOFACEBOOKGALLERY_ADD_NEW_ALBUM')?></span>
					</a>
				</div>
			</div>
		</div>
		
		<div class="cpanel">
			<div class="joicon-wrapper">
				<div class="icon">
					<a href="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&view=albums')?>">
						<img alt="" src="components/com_jofacebookgallery/assets/images/icon-48-albums.png"><span><?php echo JTEXT::_('COM_JOFACEBOOKGALLERY_ALBUM_MANAGER')?></span>
					</a>
				</div>
			</div>
		</div>
		
		<div class="cpanel">
			<div class="joicon-wrapper">
				<div class="icon">
					<a href="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&view=categories')?>">
						<img alt="" src="components/com_jofacebookgallery/assets/images/icon-48-category.png"><span><?php echo JTEXT::_('COM_JOFACEBOOKGALLERY_CATEGORY_MANAGER')?></span>
					</a>
				</div>
			</div>
		</div>
		<div class="cpanel">
			<div class="joicon-wrapper">
				<div class="icon">
					<a href="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&view=accounts')?>">
						<img alt="" src="components/com_jofacebookgallery/assets/images/icon-48-accounts.png"><span><?php echo JTEXT::_('COM_JOFACEBOOKGALLERY_ACCOUNT_MANAGER')?></span>
					</a>
				</div>	
			</div>
		</div>		
		<div class="cpanel">
			<div class="joicon-wrapper">
				<div class="icon">
					<a href="<?php echo JRoute::_('index.php?option=com_jofacebookgallery&view=settings')?>">
						<img alt="" src="components/com_jofacebookgallery/assets/images/icon-48-config.png"><span><?php echo JTEXT::_('COM_JOFACEBOOKGALLERY_DASHBOARD_SETTINGS')?></span>
					</a>
				</div>
			</div>
		</div>
		<div style="clear: both;"></div>
	</div>	
</div>