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
defined('_JEXEC') or die ('Restricted access');
class JofacebookgalleryViewPhotos extends JViewLegacy{
	protected $items;

	protected $pagination;

	protected $state;
	
	public function display($tpl = null)
	{
		
		$albums_id = JRequest::getVar('albums_id');
		$album_info = jofacebookgallery::getDataTable('#__jofbpt_albums', 'WHERE id='.$albums_id);
		$fbpage= explode('|', $album_info[0]->fbpage);
		if($album_info[0]->fb_album_id !=''){
			$model = JModelList::getInstance('photos','JofacebookgalleryModel');
			$model->updatephoto($fbpage[3], $album_info[0]->fb_album_id);
		}		
		$this->state		= $this->get('State');
		$this->items		= $this->get('Items');
		$this->pagination	= $this->get('Pagination');
		
		$this->assignRef('album_info', $album_info);
		jofacebookgallery::addSubmenu('albums');

		// Check for errors.
		if (count($errors = $this->get('Errors'))) {
			JError::raiseError(500, implode("\n", $errors));
			return false;
		}
	
		$this->addToolbar();
		parent::display($tpl);
	}
	
	protected function addToolbar()
	{
		require_once JPATH_COMPONENT.'/helpers/jofacebookgallery.php';

		$state	= $this->get('State');
		$canDo	= jofacebookgallery::getActions();
		$user	= JFactory::getUser();
		// Get the toolbar object instance
		$bar = JToolBar::getInstance('toolbar');

		JToolbarHelper::title(JText::_('COM_JOFACEBOOKGALLERY_JO_MANAGER_PHOTO').'['.$this->album_info[0]->name.']', 'photo.png');

		if ($canDo->get('core.edit.state')) {

			JToolbarHelper::publish('photos.publish', 'JTOOLBAR_PUBLISH', true);
			JToolbarHelper::unpublish('photos.unpublish', 'JTOOLBAR_UNPUBLISH', true);
		}
		if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
			JToolbarHelper::deleteList('', 'photos.delete', 'JTOOLBAR_EMPTY_TRASH');
		} elseif ($canDo->get('core.edit.state')) {
			JToolbarHelper::trash('photos.trash');
		}
		JToolbarHelper::cancel('photos.cancel');

		JSubMenuHelper::setAction('index.php?option=com_jofacebookgallery&view=photos&albums_id='.JRequest::getVar('albums_id'));

		JSubMenuHelper::addFilter(
			JText::_('JOPTION_SELECT_PUBLISHED'),
			'filter_published',
			JHtml::_('select.options', JHtml::_('jgrid.publishedOptions'), 'value', 'text', $this->state->get('filter.published'), true)
		);
	}

	protected function getSortFields()
	{
		return array(
			'a.ordering' => JText::_('JGRID_HEADING_ORDERING'),
			'a.state' => JText::_('JSTATUS'),
			'a.name' => JText::_('JGLOBAL_TITLE'),
			'a.id' => JText::_('JGRID_HEADING_ID')
		);
	}
	
}

?>