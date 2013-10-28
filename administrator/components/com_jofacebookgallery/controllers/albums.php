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

class JofacebookgalleryControllerAlbums extends JControllerAdmin
{
	
	public function getModel($name = 'Album', $prefix = 'JofacebookgalleryModel', $config = array('ignore_request' => true))
	{
		$model = parent::getModel($name, $prefix, $config);
		return $model;
	}
	
	public function delete(){
		$destfolder 	    = JPATH_ROOT.'/images/jofacebookgallery';
		$destfolder_thumb = JPATH_ROOT.'/images/jofacebookgallery/thumb_jofacebookgallery';    
		$db =& JFactory::getDBO();
		$cid	= JRequest::getVar( 'cid', array(), '', 'array' );				
		JArrayHelper::toInteger($cid);
		$msg = '';
		
		for($i=0, $n=count($cid); $i<$n;$i++)
		{			
			$row =& JTable::getInstance('albums','JofacebookgalleryTable');					
			if (!$row->delete($cid[$i])) {
				$msg .= $row->getError();					 		
			}
			
			$db->setQuery('SELECT filename FROM #__jofbpt_photo WHERE album_id='.$cid[$i]);
			$filenames = $db->loadObjectList();
			foreach($filenames AS $filename){
				if($filename->filename !=''){
					JFile::delete($destfolder.'/'.$filename->filename);
					JFile::delete($destfolder_thumb.'/'.$filename->filename);
				}
			}
			
		 	$query = 'DELETE FROM #__jofbpt_photo where album_id='.$cid[$i];
			$db -> setQuery($query);
		 	if(!$db->query()){
		 		JError::raiseError(500, $db->getErrorMsg());
		 	}
		}		
		$this->setRedirect('index.php?option=com_jofacebookgallery&view=albums', $msg);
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
		$model = $this->getModel();

		// Save the ordering
		$return = $model->saveorder($pks, $order);

		if ($return)
		{
			echo "1";
		}

		// Close the application
		JFactory::getApplication()->close();
	}
	
}
