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
jimport('joomla.application.component.controllerform');
jimport( 'joomla.database.table' );

class JofacebookgalleryControllerAlbum extends JControllerForm
{
	public function save(){
		$db =JFactory::getDBO();
		$task		= $this->getTask();
		$row = JTable::getInstance('albums','JofacebookgalleryTable');
		$post = $this->input->post->get('jform', array(), 'array');		
		if (!$row->bind( $post )) {
			JError::raiseWarning('', $row->getError() );
		}
		if (!$row->check()) {
			JError::raiseWarning('', $row->getError() );
			return $this->setRedirect('index.php?option=com_jofacebookgallery&view=albums&layout=edit');
		}		
		if (!$row->id) {
			$row->ordering = $row->getNextOrder();
		}		
		/*GET INFOMATION ALBUM FACEBOOK*/
		$account_id = $post["fb_account_id"];
		$fb_album_id = $post["fb_album_id"];
		if($fb_album_id !='' && $account_id != 'selectaccount'){
			$fb_account = jofacebookgallery::getDataTable('#__jofbpt_accounts', 'WHERE id='.$account_id);	
			$fb_account_accesstoken = $fb_account[0]->fb_accesstoken;	
			$fb_album_info = JoFacebookHelper::getAlbumdetail($fb_account_accesstoken, $fb_album_id);		
			// Add Album Facebook in database	
			$row->location = $fb_album_info["location"];
			$row->link = $fb_album_info["link"];
			//$row->cover_photo = $fb_album_info["cover_photo"];
			$row->privacy = $fb_album_info["privacy"];
			$row->count = $fb_album_info["count"];
			$row->type = $fb_album_info["type"];
			$row->can_upload = $fb_album_info["can_upload"];
		}			
		/*Insert database*/		
		if (!$row->store()) {
			JError::raiseWarning('', $row->getError() );
		}		
		if($fb_album_id !='' && $account_id != 'selectaccount'){
			// Add photo album in database		
			$fb_photos = JoFacebookHelper::getPhoto($fb_account_accesstoken, $fb_album_id);		
			foreach($fb_photos['data'] AS $fb_album_photo){			
				if ($this->checkphoto($fb_album_photo['id'], $row->id)) {
					continue;
				}
				$row_photo =& JTable::getInstance('photo','JofacebookgalleryTable');			
				$row_photo->album_id = $row->id;
				$row_photo->fb_photo_id = $fb_album_photo["id"];
				$row_photo->fb_album_id = $row->fb_album_id;			
				$row_photo->name = $fb_album_photo["name"];
				$row_photo->picture = $fb_album_photo["picture"];
				$row_photo->source = $fb_album_photo["source"];
				$row_photo->link = $fb_album_photo["link"];
				$row_photo->icon = $fb_album_photo["icon"];
				$row_photo->created = $fb_album_photo["created_time"];
				$row_photo->ordering = $fb_album_photo["position"];
				$row_photo->state = 1;
				$row_photo->store();
				if($row_photo->fb_photo_id == $fb_album_info["cover_photo"]){
					$row->cover_photo = $row_photo->id;
					$row->store();
				}				
			}
		}
		switch ($task)
		{
			case 'apply':
					$this->setRedirect('index.php?option=com_jofacebookgallery&view=album&layout=edit&id='.$row->id);
				break;

			case 'save2new':
					$this->setRedirect(JRoute::_('index.php?option=com_jofacebookgallery&view=album&layout=edit', false));					
				break;

			default:	
				$this->setRedirect(JRoute::_('index.php?option=com_jofacebookgallery&view=albums', false));
				break;
		}
	}
	
	public function checkphoto($id, $albumId)
	{
		$db = &JFactory::getDBO();
		$db->setQuery("SELECT COUNT(*) FROM #__jofbpt_photo WHERE fb_photo_id LIKE '{$id}' AND album_id={$albumId} LIMIT 1");
		return (0 < intval($db->loadResult()));
	}
	
	
	public function createalbumfacebook(){
		$document = JFactory::getDocument();
		$post = JRequest::get( 'post' );
		$access_token = $post["fb_accesstoken"];
		$album_name = $post["name"];		
		$album_description = $post["description"];		
		$result = JoFacebookHelper::createAlbum($access_token, $album_name, $album_description);		
		$fb_album_id = $result->id;
		$document->addScriptDeclaration("					
			parent.SqueezeBox.close();
		");		
	}
}
