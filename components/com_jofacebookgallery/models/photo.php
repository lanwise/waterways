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
jimport('joomla.application.component.modellist');

class JofacebookgalleryModelPhoto extends JModelList
{
	
	function __construct()
	{
		parent::__construct();				
	}
	
	function getData($photo_id)
	{
		$db = JFactory::getDBO();
		$query ="SELECT p.* FROM #__jofbpt_photo AS p WHERE p.id=".intval($photo_id);
		$db->setQuery($query);
		$result = $db->loadObject();
		return $result;
	}
	
	public function getTable($type = 'photo', $prefix = 'JofacebookgalleryTable', $config = array()) {
		return JTable::getInstance($type, $prefix, $config);
	}	
	
	function nextPrew($id){
				
		$nav = array();
		$navItems = array();
		$table = JTable::getInstance('photo', 'JofacebookgalleryTable');
		$order_by = SettingsHelper::get('p_order_by');
		$order_sort = SettingsHelper::get('p_order_sort');
		$albumId = $table->load($id);
		$albumId  = $table->getProperties();
		$albumId = $albumId['album_id'];
		$query = "SELECT * FROM #__jofbpt_photo WHERE album_id ={$albumId} AND state = 1 ORDER BY ".$order_by." ".$order_sort;
		$this->_db->setQuery($query);
		$results = $this->_db->loadObjectList();
		$i = 0;
		foreach($results as $result){
			$navItems[$i] = $result->id;
			if($id == $result->id){
				$x = $i;
			}
			$i++;
		}
		if($x == 0){
			$nav[] = $navItems[$i-1];
			$nav[] = $navItems[$x+1];			
		} elseif($x == ($i-1)){
			$nav[] = $navItems[$x-1];
			$nav[] = $navItems[$i-$i];
		}else {
			$nav[] = $navItems[$x-1];
			$nav[] = $navItems[$x+1];
		}
		if($x == $i){
			$nav[] = $navItems[$x-1];
			$nav[] = '';
		}
		return $nav ;		
	}
				
}