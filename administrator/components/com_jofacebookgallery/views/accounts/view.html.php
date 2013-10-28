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

class JofacebookgalleryViewAccounts extends JViewLegacy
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

		jofacebookgallery::addSubmenu('accounts');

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

		JToolbarHelper::title(JText::_('COM_JOFACEBOOKGALLERY_ACCOUNTS'), 'accounts.png');
		if (count($user->getAuthorisedCategories('com_jofacebookgallery', 'core.create')) > 0) {
			JToolbarHelper::addNew('account.add');
		}
		
		if ($canDo->get('core.create')) {
			JToolbarHelper::addNew('account.add');
		}
		if ($canDo->get('core.edit')) {
			JToolbarHelper::editList('account.edit');
		}
		if ($canDo->get('core.edit.state')) {

			JToolbarHelper::publish('accounts.publish', 'JTOOLBAR_PUBLISH', true);
			JToolbarHelper::unpublish('accounts.unpublish', 'JTOOLBAR_UNPUBLISH', true);
			
			JToolbarHelper::archiveList('accounts.archive');
			JToolbarHelper::checkin('accounts.checkin');
		}
		if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
			JToolbarHelper::deleteList('', 'accounts.delete', 'JTOOLBAR_EMPTY_TRASH');
		} elseif ($canDo->get('core.edit.state')) {
			JToolbarHelper::trash('accounts.trash');
		}


		JSubMenuHelper::setAction('index.php?option=com_jofacebookgallery&view=accounts');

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
			'a.fb_name' => JText::_('COM_JOFACEBOOKGALLERY_ACCOUNTS_FACEBOOK_NAME'),
			'a.id' => JText::_('JGRID_HEADING_ID')
		);
	}
}
