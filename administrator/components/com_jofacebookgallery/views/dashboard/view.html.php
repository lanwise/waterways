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

class JofacebookgalleryViewDashboard extends JViewLegacy {
	function display($tmp=null)	{
		jofacebookgallery::addSubmenu(JRequest::getCmd('dashboard'));
		JToolBarHelPer::title(JText::_('COM_JOFACEBOOK_GALLERY_DASHBOARD'),'jofacebookgallery_dashboard.png');
		parent::display($tmp);
	}
}

?>