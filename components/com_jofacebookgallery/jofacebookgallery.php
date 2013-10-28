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

// No direct access.
defined('_JEXEC') or die;

jimport('joomla.application.component.controller');
$doc = JFactory::getDocument();
$doc->addStyleSheet('components/com_jofacebookgallery/assets/jofacebookgallery.css');
require_once JPATH_COMPONENT_ADMINISTRATOR.'/helpers/settings.php';
require_once JPATH_COMPONENT_ADMINISTRATOR.'/helpers/jofacebookgallery.php';
require_once JPATH_COMPONENT_ADMINISTRATOR.'/helpers/jofacebookhelper.php';
require_once JPATH_COMPONENT.'/libraries/facebook.php';


$controller	= JControllerLegacy::getInstance('jofacebookgallery');
$controller->execute(JFactory::getApplication()->input->get('task'));
$controller->redirect();

