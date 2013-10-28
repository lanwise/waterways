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

class JofacebookgalleryViewAlbums extends JViewLegacy
{
	public function display ($tpl = null)	{
		$app		= JFactory::getApplication();	
		$layout = $this->getLayout();
		$model =JModelList::getInstance('albums','JofacebookgalleryModel');				
		$album_info = jofacebookgallery::getDataTable('#__jofbpt_albums', 'WHERE id='.JRequest::getVar('id'));				
		if($album_info[0]->fbpage!='0'){
			$fb_page_info = explode('|', $album_info[0]->fbpage);	
			if($album_info[0]->fb_album_id !=''){
				$model->updatephoto($fb_page_info[3], $album_info[0]->fb_album_id);
			}
			$this->assignRef('accesstoken_getcomment',$fb_page_info[3]);				
		}
		if ($album_info[0]->metadesc)	{
			$this->document->setDescription($album_info[0]->metadesc);
		}
		if ($album_info[0]->metakey)	{
			$this->document->setMetadata('keywords', $album_info[0]->metakey);
		}
		$photos =$model->getData();	
		$pagination = $model->getPagination();
		$this->assignRef('photos',$photos);
		$this->assignRef('album_info', $album_info);
		$this->assignRef('pagination',	$pagination);
		
		parent::display($tpl);
	}
}
