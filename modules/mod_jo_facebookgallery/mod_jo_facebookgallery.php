<?php
/*------------------------------------------------------------------------
# mod_jo_facebookgallery - JO Facebook Gallery for 1.6, 1.7, 2.5 Module
# -----------------------------------------------------------------------
# author: http://www.joomcore.com
# copyright Copyright (C) 2011 Joomcore.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomcore.com
# Technical Support:  Forum - http://www.joomcore.com/Support
-------------------------------------------------------------------------*/
defined('_JEXEC') or die ('Restricteted access');

require_once dirname(__FILE__).'/helper.php';
$doc = Jfactory::getDocument();
$doc->addStyleSheet(JURI::root(true).'/modules/mod_jo_facebookgallery/css/gridNavigation.css');
$doc->addStyleSheet(JURI::root(true).'/modules/mod_jo_facebookgallery/css/slimbox2.css');

$items = modJoFacebookGallery::getList($params);

require(JModuleHelper::getLayoutPath('mod_jo_facebookgallery'));
?>