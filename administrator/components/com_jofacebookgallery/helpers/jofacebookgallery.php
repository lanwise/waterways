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

class jofacebookgallery
{
	public static $extension = 'com_jofacebookgallery';
	
	public static function addSubmenu($vName)
	{
		JSubMenuHelper::addEntry(
			JText::_('COM_JOFACEBOOKGALLERY_SUBMENU_DASHBOARD'),
			'index.php?option=com_jofacebookgallery&view=dashboard',
			$vName == 'dashboard'
		);

		JSubMenuHelper::addEntry(
			JText::_('COM_JOFACEBOOKGALLERY_SUBMENU_ALBUMS'),
			'index.php?option=com_jofacebookgallery&view=albums',
			$vName == 'albums'
		);
		
		JSubMenuHelper::addEntry(
			JText::_('COM_JOFACEBOOKGALLERY_SUBMENU_CATEGORY'),
			'index.php?option=com_jofacebookgallery&view=categories',
			$vName == 'categories'
		);

		JSubMenuHelper::addEntry(
			JText::_('COM_JOFACEBOOKGALLERY_SUBMENU_ACCOUNTS'),
			'index.php?option=com_jofacebookgallery&view=accounts',
			$vName == 'accounts'
		);
		
		JSubMenuHelper::addEntry(
			JText::_('COM_JOFACEBOOKGALLERY_SUBMENU_SETTING'),
			'index.php?option=com_jofacebookgallery&view=settings',
			$vName == 'settings'
		);
	}
	
	public static function getActions()
	{
		$user		= JFactory::getUser();
		$result		= new JObject;
		$assetName	= 'com_jofacebookgallery';
		$level = 'component';
		$actions = JAccess::getActions('com_banners', $level);
		foreach ($actions as $action) {
			$result->set($action->name,	$user->authorise($action->name, $assetName));
		}

		return $result;
	}
	
	
	public static function getDataTable($table, $where=''){
		$db = JFactory::getDBO();
		$query = 'SELECT * FROM '.$table.' '.$where;
		$db->setQuery($query);
		$result = $db->loadObjectList();
		return $result;   
	}
	
	public static function getCoverPhoto($cover_photo ){
		$db = JFactory::getDBO();
		$query ="SELECT p.fb_photo_id, p.picture, p.source FROM #__jofbpt_photo AS p WHERE p.id = ".intval($cover_photo);
		$db->setQuery($query);
		$item = $db->LoadObject();
		return $item;
	}
	
	public static function getNewSize($w,$h,$s_small){
		$imgPath_a = str_replace('_s.jpg', '_a.jpg', $s_small);
		$imgPath_n = str_replace('_a.jpg', '_n.jpg', $imgPath_a);
		$imgPath = $imgPath_a;
		//Get image thumbnail size
		$aSize = getImageSize($imgPath_a);
		
		if($aSize[0] = $w || $aSize[1] = $h){
			$nSize = getImageSize($imgPath_a);
			$aSize = $nSize;
			$imgPath = $imgPath_a;
		}else	if($aSize[0] < $w || $aSize[1] < $h){
			$nSize = getImageSize($imgPath_n);
			$aSize = $nSize;
			$imgPath = $imgPath_n;
		}
		if(!empty($aSize)){
			//Find percent ratio
			$ratioh = $w/$aSize[0];
			$ratiow = $h/$aSize[1];
			$ratio = max($ratioh, $ratiow); 
			$size[0] = intval($ratio*$aSize[0]);
			$size[1] = intval($ratio*$aSize[1]); 
			$size[2] = $imgPath;
			
			return $size;	
		}
	}	
	
}