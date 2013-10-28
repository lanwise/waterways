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
defined('_JEXEC') or die ('Restricted access');

class modJoFacebookGallery{
	function getList(&$params)
	{
		$album_id  = $params->get('album_id');
		$order_by = $params->get('orderby');
		$order_type = $params->get('ordertype');
		$db = JFactory::getDBO();
		$query ="SELECT p.* FROM #__jofbpt_photo AS p WHERE p.state = 1 AND p.album_id=".$album_id." ORDER BY p.".$order_by." ".$ordertype;
		$db->setQuery($query);
		$items = $db->loadObjectList();
		return $items;
	}
}
?>
