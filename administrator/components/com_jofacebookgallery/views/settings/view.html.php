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
JImport('joomla.application.component.view');
class JofacebookgalleryViewSettings extends JViewLegacy {
	function display($tmp=null)	{
		jofacebookgallery::addSubmenu('settings');
		$mainframe = JFactory::getApplication();
		$layout = $this->getLayout();
		JToolBarHelPer::title(JText::_('COM_JOFACEBOOKGALLERY_SETTINGS'),'jofacebookgallery_settings.png');
		JToolBarHelper::apply('settings.apply', 'JTOOLBAR_APPLY');
		$methodpopup = array(
			array('value'=>'', 'text'=>'Link Default'),
			array('value'=>'2', 'text'=>'Is_Gd'),
			array('value'=>'3', 'text'=>'Tiny Url'),
		);
		
		$order_by = array(
			array('value'=>'ordering', 'text'=>'Ordering'),
			array('value'=>'created', 'text'=>'Created'),
		);
		
		$order_sort = array(
			array('value'=>'ASC', 'text'=>'Ascending'),
			array('value'=>'DESC', 'text'=>'Descending'),	
		);
		
		$use_comment = array(
			array('value'=>' ', 'text'=>' - Select comment - '),
			array('value'=>'fb_comment', 'text'=>'Facebook comment URL'),
			array('value'=>'fb_comment_photo', 'text'=>'JO Facebook comment photo'),	
		);
		
		$photo_size = array(
			array('value'=>'0', 'text'=>' - Select photo size - '),
			array('value'=>'1', 'text'=>'Default photo size'),
			array('value'=>'2', 'text'=>'Custom photo size'),	
		);
		
		$position_description = array(
			array('value'=>'', 'text'=>' - Select  - '),
			array('value'=>'1', 'text'=>'Top'),
			array('value'=>'2', 'text'=>'Buttom'),	
		);
		
		$option_thumbimage = array(
			array('value'=>'', 'text'=>' - Select Size Photo Create Thumbnail - '),
			array('value'=>'1', 'text'=>'Thumb Default'),
			array('value'=>'p50x50', 'text'=>'P50x50'),
			array('value'=>'p130x130', 'text'=>'P130x130'),
			array('value'=>'p206x206', 'text'=>'P206x206'),
			array('value'=>'p320x320', 'text'=>'P320x320'),
			array('value'=>'p480x480', 'text'=>'P480x480'),
			array('value'=>'p600x600', 'text'=>'P600x600'),
			array('value'=>'p720x720', 'text'=>'P720x720'),
			array('value'=>'p2480x2480', 'text'=>'P2480x2480'),			
		);
				
		$this->assignRef('order_by', $order_by);
		$this->assignRef('order_sort', $order_sort);
		$this->assignRef('methodpopup',$methodpopup);
		$this->assignRef('use_comment', $use_comment);
		$this->assignRef('photo_size', $photo_size);
		$this->assignRef('position_description', $position_description);
		$this->assignRef('option_thumbimage', $option_thumbimage);
		parent::display($tmp);
	}
	
}

?>