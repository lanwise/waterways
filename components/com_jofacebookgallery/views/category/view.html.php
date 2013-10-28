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

class JofacebookgalleryViewCategory extends JViewLegacy
{
	public function display ($tpl = null)	{	
		$app		= JFactory::getApplication();
		$layout = $this->getLayout();
		$model =JModelList::getInstance('category','JofacebookgalleryModel');
		$albums =$model->getData();
		$pagination = $model->getPagination();
		$category_info = jofacebookgallery::getDataTable('#__jofbpt_category', 'WHERE id='.JRequest::getVar('id'));
		if ($category_info[0]->metadesc)	{
			$this->document->setDescription($category_info[0]->metadesc);
		}
		if ($category_info[0]->metakey)	{
			$this->document->setMetadata('keywords', $category_info[0]->metakey);
		}
		$this->assignRef('albums',$albums);
		$this->assignRef('category_info', $category_info);
		$this->assignRef('pagination',	$pagination);
		parent::display($tpl);
	}
}
