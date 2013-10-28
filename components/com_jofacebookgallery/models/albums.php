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

class JofacebookgalleryModelAlbums extends JModelList
{
	var $_data;
	var $_pagination = null;
	var $total		 = null;
	
	function __construct()
	{
		$option = JRequest::getVar('option');
		$mainframe = JFactory::getApplication('administrator');
		parent::__construct();
		
		// Get the pagination request variables
		$number_photo_per_page = SettingsHelper::get('p_column') * SettingsHelper::get('p_rows');
		$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $number_photo_per_page, 'int' );
		$limitstart = JRequest::getVar('limitstart', 0, '', 'int');
		// In case limit has been changed, adjust limitstart accordingly
		$limitstart = ($limit != 0 ? (floor($limitstart / $limit) * $limit) : 0);
		
		$this->setState('limit', $limit);
		$this->setState('limitstart', $limitstart);
		
		$array = JRequest::getVar('cid',  0, '', 'array');
		$this->setId((int)$array[0]);
	}
	
	function setId($id)
	{
		$this->_id		= $id;
		$this->_data	= null;
	}
	
	function _buildQuery()
	{
		$db		= $this->getDbo();
		$user	= JFactory::getUser();
		$query	= $db->getQuery(true);		
		$album_id = JRequest::getVar('id');
		$order_by = SettingsHelper::get('p_order_by');
		$order_sort = SettingsHelper::get('p_order_sort');
		
		$groups	= implode(',', $user->getAuthorisedViewLevels());
		$query->select($this->getState('list.select', 'p.*'));
		$query->from($db->quoteName('#__jofbpt_photo').' AS p');
		$query->where(' p.state = 1');
		$query->where('p.album_id = '.(int) $album_id);
		$query->join('LEFT', '#__jofbpt_albums AS a ON a.id = p.album_id');
		$query->where('a.access IN ('.$groups.')');
		$query->order('p.'.$order_by.' '.$order_sort);		
		//$query ="SELECT p.* FROM #__jofbpt_photo AS p WHERE p.state = 1 AND p.album_id=".$album_id." ORDER BY p.".$order_by." ".$order_sort;
		return $query;
	}
	
	function getData()
	{
		// Lets load the data if it doesn't already exist
		if (empty( $this->_data ))
		{
			$query = $this->_buildQuery();
			$this->_data = $this->_getList($query, $this->getState('limitstart'), $this->getState('limit'));
		}
		return $this->_data;
	}
	
	function getPagination()
	{
		// Lets load the content if it doesn't already exist
		if (empty($this->_pagination)) {
			jimport('joomla.html.pagination');
			$this->_pagination = new JPagination($this->getTotal(), $this->getState('limitstart'), $this->getState('limit'));
		}		
		return $this->_pagination;
	}
	
	function getTotal()
	{
		// Lets load the content if it doesn't already exist
		if (empty($this->_total)) {
			$query = $this->_buildquery();
			$this->_total = $this->_getListCount($query);
		}		
		return $this->_total;
	}

	public function getTable($type = 'photo', $prefix = 'JofacebookgalleryTable', $config = array()) {
		return JTable::getInstance($type, $prefix, $config);
	}	
	
	function updatephoto($fb_account_accesstoken, $fb_album_id){		
		$db =JFactory::getDBO();
		$row = JTable::getInstance('photo','JofacebookgalleryTable');
		$album_id = JRequest::getVar('id');
		$fb_photos = JoFacebookHelper::getPhoto($fb_account_accesstoken, $fb_album_id);	
		$fb_photo_id = array();	
		foreach($fb_photos['data'] AS $fb_album_photo){			
			$fb_photo_id[] = $fb_album_photo["id"];
			if ($this->checkphoto($fb_album_photo['id'], $album_id)) {
				continue;
			}
			$row_photo =& JTable::getInstance('photo','JofacebookgalleryTable');			
			$row_photo->album_id = $album_id;
			$row_photo->fb_photo_id = $fb_album_photo["id"];
			$row_photo->fb_album_id = $fb_album_id;			
			$row_photo->name = $fb_album_photo["name"];
			$row_photo->picture = $fb_album_photo["picture"];
			$row_photo->source = $fb_album_photo["source"];
			$row_photo->link = $fb_album_photo["link"];
			$row_photo->icon = $fb_album_photo["icon"];
			$row_photo->created = $fb_album_photo["created_time"];
			$row_photo->ordering = $fb_album_photo["position"];
			$row_photo->state = 1;
			$row_photo->store();
		}
		
		$string_fb_photo_id = implode(',', $fb_photo_id);
		$this->checkdelete($string_fb_photo_id, $album_id);
		
		$db->setQuery("UPDATE #__jofbpt_albums SET count=(SELECT COUNT(*) FROM #__jofbpt_photo WHERE album_id={$album_id} AND state='1') WHERE id={$album_id}");
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}
	}
	
	public function checkphoto($id, $albumId)
	{
		$db = JFactory::getDBO();
		$db->setQuery("SELECT COUNT(*) FROM #__jofbpt_photo WHERE fb_photo_id LIKE '{$id}' AND album_id={$albumId} LIMIT 1");
		return (0 < intval($db->loadResult()));
	}
	
	public function checkdelete($array_idfb_photo, $album_id){
		$db = JFactory::getDBO();
		$query = "DELETE FROM #__jofbpt_photo WHERE fb_photo_id != '' AND album_id={$album_id} AND fb_photo_id NOT IN({$array_idfb_photo})";
		$db->setQuery($query);
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}	
	}			
}