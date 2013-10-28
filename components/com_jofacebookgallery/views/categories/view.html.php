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

class JofacebookgalleryViewCategories extends JViewLegacy
{
	public function display ($tpl = null)	{	
		$app		= JFactory::getApplication();
		$layout = $this->getLayout();
		$model =JModelList::getInstance('categories','JofacebookgalleryModel');
		$categories =$model->getData();
		//var_dump($albums);
		$pagination = $model->getPagination();
		$this->assignRef('categories',$categories);
		$this->assignRef('pagination',	$pagination);
		parent::display($tpl);
	}
}
