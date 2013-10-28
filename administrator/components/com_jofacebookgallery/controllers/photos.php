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
jimport('joomla.filesystem.folder');
jimport('joomla.filesystem.file');
class JofacebookgalleryControllerPhotos extends JControllerAdmin
{
	
	function __construct()
	{
		parent::__construct();
		$this->registerTask('unpublish','publish');
		$this->registerTask('trash','publish');
	}
	
	public function getModel($name = 'photos', $prefix = 'JofacebookgalleryModel', $config = array('ignore_request' => true))
	{
		$model = parent::getModel($name, $prefix, $config);
		return $model;
	}
		
	public function saveOrderAjax()
	{
		// Get the input
		$input = JFactory::getApplication()->input;
		$pks = $input->post->get('cid', array(), 'array');
		$order = $input->post->get('order', array(), 'array');

		// Sanitize the input
		JArrayHelper::toInteger($pks);
		JArrayHelper::toInteger($order);

		// Get the model
		//$model = $this->getModel();
		$model = $this->getModel('photo','JofacebookgalleryModel');

		// Save the ordering
		$return = $model->saveorder($pks, $order);

		if ($return)
		{
			echo "1";
		}

		// Close the application
		JFactory::getApplication()->close();
	}
	
	
	public function publish()
	{
		$db=& JFactory::getDBO();
		$album_id = JRequest::getVar('albums_id');
		$cid = JRequest::getVar('cid', array(), '', 'array' );
		$publish	= ( $this->getTask() == 'publish' ? 1 : 0 );
		if($this->getTask() == 'publish'){
			$publish = 1;
		}elseif($this->getTask() == 'unpublish'){
			$publish = 0;
		}elseif($this->getTask() == 'trash'){
			$publish = -2;
		}
		$cids = implode( ',', $cid );
		$query = 'UPDATE #__jofbpt_photo' . 
				' SET state = ' . (int) $publish . 
				' WHERE id IN ( '. $cids .' )';
		$db->setQuery($query);		
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}		
		$db->setQuery("UPDATE #__jofbpt_albums SET count=(SELECT COUNT(*) FROM #__jofbpt_photo WHERE album_id={$album_id} AND state='1') WHERE id={$album_id}");
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}
		$this->setRedirect('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id);				
	}
	
	public function delete(){
		$db =JFactory::getDBO();
		$album_id = JRequest::getVar('albums_id');
		$info_album = jofacebookgallery::getDataTable('#__jofbpt_albums', ' where id='.$album_id);
		$fbpage= explode('|', $info_album[0]->fbpage);
		$accesstoken_page = $fbpage[3];		
		$cid	= JRequest::getVar( 'cid', array(), '', 'array' );		
		JArrayHelper::toInteger($cid);
		$destfolder 	    = JPATH_ROOT.'/images/jofacebookgallery';
		$destfolder_thumb = JPATH_ROOT.'/images/jofacebookgallery/thumb_jofacebookgallery';    	
		$msg = '';		
		for($i=0, $n=count($cid); $i<$n;$i++)
		{			
			$info_photo = jofacebookgallery::getDataTable('#__jofbpt_photo', ' where id='.$cid[$i]);
			$fb_photo_id = $info_photo[0]->fb_photo_id;
			if($fb_photo_id !=''){
				JoFacebookHelper::deletephoto($accesstoken_page, $fb_photo_id);
			}			
			$row = JTable::getInstance('photo','JofacebookgalleryTable');			
			if (!$row->delete($cid[$i])) {
				$msg .= $row->getError();					 		
			}
			// remove photo folder 
			if($info_photo[0]->filename !=''){
				JFile::delete($destfolder.'/'.$info_photo[0]->filename);
				JFile::delete($destfolder_thumb.'/'.$info_photo[0]->filename);
			}
		}		
		$db->setQuery("UPDATE #__jofbpt_albums SET count=(SELECT COUNT(*) FROM #__jofbpt_photo WHERE album_id={$album_id} AND state='1') WHERE id={$album_id}");
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}
		$this->setRedirect('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id, $msg);
	}
	
	public function cover(){
		$db = &JFactory::getDBO();
		$album_id = JRequest::getVar('albums_id');
		$id = JRequest::getVar('id');
		$db->setQuery("UPDATE #__jofbpt_albums SET cover_photo={$id} WHERE id={$album_id}");
		if (!$db->query()) {
			JError::raiseError(500,$db->getErrorMsg());
		}
		$this->setRedirect('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id, 'Update Cover ');
	}
	
	public function uploadphoto() {
		JRequest::checkToken() or jexit( 'Invalid Token' );
		$photoWidth = SettingsHelper::get('p_thumbwidth');				
		$photoHeight = SettingsHelper::get('p_thumbheight');
		$db =JFactory::getDBO();
		$task	= $this->getTask();
		$row = JTable::getInstance('photo','JofacebookgalleryTable');
		$post = JRequest::get( 'post' );
		$album_id = JRequest::getVar('albums_id');		
		$file = JRequest::getVar('source', null, 'files', 'array');
		$filename = JFile::makeSafe($file['name']); 
		//$filename = $album_id.$filename;
		$preg_filename = preg_replace('/[\s]+/','',$filename);
		$filename = $album_id.$preg_filename;
		//Set up the source and destination of the file
		$src = $file['tmp_name'];
		$destfolder 	    = JPATH_ROOT.'/images/jofacebookgallery';
		$destfolder_thumb = JPATH_ROOT.'/images/jofacebookgallery/thumb_jofacebookgallery';    					
		JFolder::create($destfolder, 0755);
		JFolder::create($destfolder_thumb, 0755);		
		$dest = $destfolder.'/'.$filename;
		$dest_thumb = $destfolder_thumb.'/'.$filename;	
				
		if($file['name'] !='' && $post['filename'] !=''){
			JFile::delete($destfolder.'/'.$post['filename']);
			JFile::delete($destfolder_thumb.'/'.$post['filename']);
		}						
		
		if (isset($post['uploadphoto'])) {
			if ((!isset($_FILES['source']) || empty($_FILES['source']['name'])) && $post['id'] == '') {
				JError::raiseWarning("2", " - You didn't upload a file");
				return $this->setRedirect('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id);
			}elseif($_FILES['source']['name'] !=''){
				$allowedExtensions = array('jpg', 'jpeg', 'gif', 'png');
				if (!in_array(strtolower(JFile::getExt($filename)), $allowedExtensions)) {
					JError::raiseWarning("2", " - Invalid file format - please upload a picture file");
					return $this->setRedirect('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id);
				} else {					
					// check file type, upload and resize image
					if ( (strtolower(JFile::getExt($filename) ) == 'jpg') || ( strtolower(JFile::getExt($filename) ) == 'png') || ( strtolower(JFile::getExt($filename) ) == 'gif') || ( strtolower(JFile::getExt($filename) ) == 'jpeg') ) {
						JFile::upload($src, $dest);						
						$thumb = PhpThumbFactory::create($dest);
						$thumb->adaptiveResize($photoWidth, $photoHeight);
						$thumb->save($dest_thumb, JFile::getExt($filename));						
					}
					//
					$picture = JUri::root().'images/jofacebookgallery/thumb_jofacebookgallery/'.$filename;	
					$source  = JUri::root().'images/jofacebookgallery/'.$filename;				
					if($post['postfacebook'] == 1 && $post['id'] =='' && $post['fb_album_id'] !=''){
						$fb_photo_id = JoFacebookHelper::upLoadphoto($post['fb_accesstoken'], $post['fb_album_id'], $post['name'], $filename);
						$row->fb_photo_id = $fb_photo_id;
					}	
				}
			}
			
			if (!$row->bind( $post )) {
				JError::raiseWarning('', $row->getError() );
			}
			if (!$row->check()) {
				JError::raiseWarning('', $row->getError() );
				return $this->setRedirect('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id);
			}
			$row->filename = $filename;
			$row->album_id = $album_id;
			$row->picture = 	$picture;
			$row->source = 	$source;
						
			$date = JFactory::getDate()->toSql();
			if (!$row->id) {
				$row->ordering = $row->getNextOrder();
			}
			$row->created = $date;
			if (!$row->store()) {
				JError::raiseWarning('', $row->getError() );
			}
			$query = 'SELECT a.cover_photo, a.id, p.id FROM #__jofbpt_albums AS a, #__jofbpt_photo AS p WHERE a.cover_photo = p.id AND a.id='.$album_id;
			$db->setQuery($query);
			$coverphoto = $db->loadResult();
			if($coverphoto ==''){
				$db->setQuery("UPDATE #__jofbpt_albums SET cover_photo=".$row->id." WHERE id =".$album_id);
				if (!$db->query()) {
					JError::raiseError(500,$db->getErrorMsg());
				}	
			}
			$db->setQuery("UPDATE #__jofbpt_albums SET count=(SELECT COUNT(*) FROM #__jofbpt_photo WHERE album_id={$album_id} AND state='1') WHERE id={$album_id}");
			if (!$db->query()) {
				JError::raiseError(500,$db->getErrorMsg());
			}	
		}		
		$this->setRedirect( 'index.php?option=com_jofacebookgallery&view=photos&albums_id='.$album_id);
	}
	
	public function cancel(){		
		$redirect_url = JRoute::_('index.php?option=com_jofacebookgallery&view=albums', false);
		$this->setRedirect($redirect_url);
	}	
	
}
