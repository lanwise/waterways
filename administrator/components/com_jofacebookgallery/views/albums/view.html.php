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

class JofacebookgalleryViewAlbums extends JViewLegacy
{
	protected $items;

	protected $pagination;

	protected $state;

	/**
	 * Display the view
	 */
	public function display($tpl = null)
	{
		$this->state		= $this->get('State');
		$this->items		= $this->get('Items');
		$this->pagination	= $this->get('Pagination');
		$this->Listcategory	= $this->get('Category');
		$this->Listaccounts	= $this->get('Accounts');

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

		JToolbarHelper::title(JText::_('COM_JOFACEBOOKGALLERY_ALBUMS'), 'albums.png');
		if (count($user->getAuthorisedCategories('com_jofacebookgallery', 'core.create')) > 0) {
			JToolbarHelper::addNew('album.add');
		}
		
		if ($canDo->get('core.create')) {
			JToolbarHelper::addNew('album.add');
		}
		if ($canDo->get('core.edit')) {
			JToolbarHelper::editList('album.edit');
		}
		if ($canDo->get('core.edit.state')) {

			JToolbarHelper::publish('albums.publish', 'JTOOLBAR_PUBLISH', true);
			JToolbarHelper::unpublish('albums.unpublish', 'JTOOLBAR_UNPUBLISH', true);
			
			JToolbarHelper::archiveList('albums.archive');
			JToolbarHelper::checkin('albums.checkin');
		}
		if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
			JToolbarHelper::deleteList('', 'albums.delete', 'JTOOLBAR_EMPTY_TRASH');
		} elseif ($canDo->get('core.edit.state')) {
			JToolbarHelper::trash('albums.trash');
		}


		JSubMenuHelper::setAction('index.php?option=com_jofacebookgallery&view=albums');
		
				
		JSubMenuHelper::addFilter(
			JText::_('JOPTION_SELECT_CATEGORY'),
			'filter_category_id',
			JHtml::_('select.options', $this->Listcategory, 'value', 'text', $this->state->get('filter.category_id'))
		);
		
		JSubMenuHelper::addFilter(
			JText::_('JOPTION_SELECT_ACCOUNT'),
			'filter_fb_account_id',
			JHtml::_('select.options', $this->Listaccounts, 'value', 'text', $this->state->get('filter.fb_account_id'))
		);

		JSubMenuHelper::addFilter(
			JText::_('JOPTION_SELECT_PUBLISHED'),
			'filter_published',
			JHtml::_('select.options', JHtml::_('jgrid.publishedOptions'), 'value', 'text', $this->state->get('filter.published'), true)
		);


		JSubMenuHelper::addFilter(
			JText::_('JOPTION_SELECT_ACCESS'),
			'filter_access',
			JHtml::_('select.options', JHtml::_('access.assetgroups'), 'value', 'text', $this->state->get('filter.access'))
		);

		JSubMenuHelper::addFilter(
			JText::_('JOPTION_SELECT_LANGUAGE'),
			'filter_language',
			JHtml::_('select.options', JHtml::_('contentlanguage.existing', true, true), 'value', 'text', $this->state->get('filter.language'))
		);
	}

	protected function getSortFields()
	{
		return array(
			'a.ordering' => JText::_('JGRID_HEADING_ORDERING'),
			'a.state' => JText::_('JSTATUS'),
			'a.name' => JText::_('JGLOBAL_TITLE'),
			'a.access' => JText::_('JGRID_HEADING_ACCESS'),
			'a.language' => JText::_('JGRID_HEADING_LANGUAGE'),
			'a.id' => JText::_('JGRID_HEADING_ID')
		);
	}
}
