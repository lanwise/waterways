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

class JofacebookgalleryModelCategory extends JModelList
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
		$number_album_per_page = SettingsHelper::get('al_column') * SettingsHelper::get('al_rows');
		$limit		= $mainframe->getUserStateFromRequest( 'global.list.limit', 'limit', $number_album_per_page, 'int' );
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
		$cat_id = JRequest::getVar('id');
		$order_by = SettingsHelper::get('al_order_by');
		$order_sort = SettingsHelper::get('al_order_sort');
		
		$groups	= implode(',', $user->getAuthorisedViewLevels());
		$query->select($this->getState('list.select', 'a.*'));
		$query->from($db->quoteName('#__jofbpt_albums').' AS a');
		$query->where('a.count > 0 AND a.state = 1 AND a.access IN ('.$groups.')');
		
		$query->where('a.category_id = '.(int) $cat_id);
		$query->join('LEFT', '#__jofbpt_category AS c ON c.id = a.category_id');
		$query->where('c.access IN ('.$groups.')');
		$query->where('a.language in (' . $db->Quote(JFactory::getLanguage()->getTag()) . ',' . $db->Quote('*') . ')');
		$query->order('a.'.$order_by.' '.$order_sort);
		//$query ="SELECT a.* FROM #__jofbpt_albums AS a WHERE a.state = 1 AND a.category_id=".$cat_id." ORDER BY a.".$order_by." ".$order_sort;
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

	public function getTable($type = 'albums', $prefix = 'JofacebookgalleryTable', $config = array()) {
		return JTable::getInstance($type, $prefix, $config);
	}	
}
