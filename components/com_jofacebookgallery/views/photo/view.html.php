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

class JofacebookgalleryViewPhoto extends JViewLegacy
{
	public function display ($tpl = null)	{	
		$layout = $this->getLayout();
				
		$model =JModelList::getInstance('photo','JofacebookgalleryModel');
		$photo_id = JRequest::getVar('id');
		$photo =$model->getData($photo_id);
		$album_info = jofacebookgallery::getDataTable('#__jofbpt_albums', 'WHERE id='.$photo->album_id);
		if($album_info[0]->fbpage != '0'){
			$fb_page_info = explode('|', $album_info[0]->fbpage);			
			$this->assignRef('accesstoken_getcomment',$fb_page_info[3]);
		}	
		$navPic = $model->nextPrew($photo_id);
		$photo_prev = $model->getData($navPic[0]);
		$photo_next = $model->getData($navPic[1]);
		$this->assignRef('photo',$photo);
		$this->assignRef('photo_prev',$photo_prev);
		$this->assignRef('photo_next',$photo_next);
		
		parent::display($tpl);
	}
}
