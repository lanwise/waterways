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

defined('_JEXEC') or die;

class JofacebookgalleryModelPhotos extends JModelList
{

	public function __construct($config = array())
	{
		if (empty($config['filter_fields'])) {
			$config['filter_fields'] = array(
				'id', 'a.id',
				'name', 'a.name',
				'picture', 'a.picture',
				'filename', 'a.filename',
				'source', 'a.source',
				'checked_out', 'a.checked_out',
				'checked_out_time', 'a.checked_out_time',
				'state', 'a.state',
				'created', 'a.created',
				'ordering', 'a.ordering',
				'language', 'a.language',
			);
		}

		parent::__construct($config);
	}

	protected function populateState($ordering = null, $direction = null)
	{
		$app = JFactory::getApplication('administrator');

		// Load the filter state.
		$search = $this->getUserStateFromRequest($this->context.'.filter.search', 'filter_search');
		$this->setState('filter.search', $search);

		$published = $this->getUserStateFromRequest($this->context.'.filter.state', 'filter_published', '', 'string');
		$this->setState('filter.state', $published);

		// Load the parameters.
		$params = JComponentHelper::getParams('com_jofacebookgallery');
		$this->setState('params', $params);

		// List state information.
		parent::populateState('a.name', 'asc');
	}

	protected function getStoreId($id = '')
	{
		// Compile the store id.
		$id .= ':' . $this->getState('filter.search');
		$id .= ':' . $this->getState('filter.state');
		return parent::getStoreId($id);
	}

	protected function getListQuery()
	{
		// Create a new query object.
		$db		= $this->getDbo();
		$query	= $db->getQuery(true);
		$user	= JFactory::getUser();
		$album_id = JRequest::getVar('albums_id');
		// Select the required fields from the table.
		$query->select(
			$this->getState(
				'list.select',
				'a.id, a.album_id, a.fb_photo_id, a.fb_album_id, a.name, a.filename, a.picture, a.source,  a.checked_out, a.checked_out_time,' .
				'a.state, a.created, a.ordering,'.
				'a.language'
			)
		);
		$query->from($db->quoteName('#__jofbpt_photo').' AS a');

		$query->where('a.album_id = '.$album_id);
	
		// Filter by published state
		$published = $this->getState('filter.state');
		if (is_numeric($published)) {
			$query->where('a.state = '.(int) $published);
		} elseif ($published === '') {
			$query->where('(a.state IN (0, 1))');
		}

		// Filter by search in title
		$search = $this->getState('filter.search');
		if (!empty($search)) {
			if (stripos($search, 'id:') === 0) {
				$query->where('a.id = '.(int) substr($search, 3));
			} else {
				$search = $db->Quote('%'.$db->escape($search, true).'%');
				$query->where('(a.name LIKE '.$search.' OR a.filename LIKE '.$search.')');
			}
		}


		// Add the list ordering clause.
		$orderCol	= $this->state->get('list.ordering');
		$orderDirn	= $this->state->get('list.direction');
		if ($orderCol == 'a.ordering') {
			$orderCol = 'a.ordering';
		}
		$query->order($db->escape($orderCol.' '.$orderDirn));

		//echo nl2br(str_replace('#__','jos_',$query));
		return $query;
	}
	
	function updatephoto($fb_account_accesstoken, $fb_album_id){		
		$db =JFactory::getDBO();
		$row = JTable::getInstance('photo','JofacebookgalleryTable');
		$album_id = JRequest::getVar('albums_id');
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
		$db = &JFactory::getDBO();
		$query = "DELETE FROM #__jofbpt_photo WHERE fb_photo_id != '' AND album_id={$album_id} AND fb_photo_id NOT IN({$array_idfb_photo})";
		$db->setQuery($query);
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}	
	}
}
