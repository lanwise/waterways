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
defined('_JEXEC') or die();
// Access check.
if (!JFactory::getUser()->authorise('core.manage', 'com_jofacebookgallery'))
{
	return JError::raiseWarning(404, JText::_('JERROR_ALERTNOAUTHOR'));
}

jimport('joomla.application.component.controller');
require_once JPATH_COMPONENT.'/helpers/jofacebookgallery.php';
require_once JPATH_COMPONENT.'/helpers/settings.php';
require_once JPATH_COMPONENT.'/helpers/jofacebookhelper.php';
require_once JPATH_COMPONENT.'/tables/accounts.php';
require_once JPATH_COMPONENT.'/tables/category.php';
require_once JPATH_COMPONENT.'/tables/albums.php';
require_once JPATH_COMPONENT.'/tables/photo.php';
require_once JPATH_COMPONENT.'/libraries/facebook.php';
require_once JPATH_COMPONENT.'/libraries/thumb_image/ThumbLib.inc.php';

$doc = JFactory::getDocument();
$doc->addStyleSheet('components/com_jofacebookgallery/assets/jofacebookgallerystyle.css');

$controller	= JControllerLegacy::getInstance('jofacebookgallery');
$controller->execute(JFactory::getApplication()->input->get('task'));
$controller->redirect();
?>
