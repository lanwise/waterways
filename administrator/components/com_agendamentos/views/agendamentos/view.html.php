<?php
/**
 * @version     3.0
 * @package     com_agendamentos
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Charley Programador <charleycesar@gmail.com> - http://www.lanwise.com
 */

// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.view');

/**
 * View class for a list of Agendamentos.
 */
class AgendamentosViewAgendamentos extends JViewLegacy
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

		// Check for errors.
		if (count($errors = $this->get('Errors'))) {
			throw new Exception(implode("\n", $errors));
		}
        
		AgendamentosHelper::addSubmenu('agendamentos');
        
		$this->addToolbar();
        
        $this->sidebar = JHtmlSidebar::render();
		parent::display($tpl);
	}

	/**
	 * Add the page title and toolbar.
	 *
	 * @since	1.6
	 */
	protected function addToolbar()
	{
		require_once JPATH_COMPONENT.'/helpers/agendamentos.php';

		$state	= $this->get('State');
		$canDo	= AgendamentosHelper::getActions($state->get('filter.category_id'));

		JToolBarHelper::title(JText::_('COM_AGENDAMENTOS_TITLE_AGENDAMENTOS'), 'agendamentos.png');

        //Check if the form exists before showing the add/edit buttons
        $formPath = JPATH_COMPONENT_ADMINISTRATOR.'/views/agendamento';
        if (file_exists($formPath)) {

            if ($canDo->get('core.create')) {
			    JToolBarHelper::addNew('agendamento.add','JTOOLBAR_NEW');
		    }

		    if ($canDo->get('core.edit') && isset($this->items[0])) {
			    JToolBarHelper::editList('agendamento.edit','JTOOLBAR_EDIT');
		    }

        }

		if ($canDo->get('core.edit.state')) {

            if (isset($this->items[0]->state)) {
			    JToolBarHelper::divider();
			    JToolBarHelper::custom('agendamentos.publish', 'publish.png', 'publish_f2.png','JTOOLBAR_PUBLISH', true);
			    JToolBarHelper::custom('agendamentos.unpublish', 'unpublish.png', 'unpublish_f2.png', 'JTOOLBAR_UNPUBLISH', true);
            } else if (isset($this->items[0])) {
                //If this component does not use state then show a direct delete button as we can not trash
                JToolBarHelper::deleteList('', 'agendamentos.delete','JTOOLBAR_DELETE');
            }

            if (isset($this->items[0]->state)) {
			    JToolBarHelper::divider();
			    JToolBarHelper::archiveList('agendamentos.archive','JTOOLBAR_ARCHIVE');
            }
            if (isset($this->items[0]->checked_out)) {
            	JToolBarHelper::custom('agendamentos.checkin', 'checkin.png', 'checkin_f2.png', 'JTOOLBAR_CHECKIN', true);
            }
		}
        
        //Show trash and delete for components that uses the state field
        if (isset($this->items[0]->state)) {
		    if ($state->get('filter.state') == -2 && $canDo->get('core.delete')) {
			    JToolBarHelper::deleteList('', 'agendamentos.delete','JTOOLBAR_EMPTY_TRASH');
			    JToolBarHelper::divider();
		    } else if ($canDo->get('core.edit.state')) {
			    JToolBarHelper::trash('agendamentos.trash','JTOOLBAR_TRASH');
			    JToolBarHelper::divider();
		    }
        }

		if ($canDo->get('core.admin')) {
			JToolBarHelper::preferences('com_agendamentos');
		}
        
        //Set sidebar action - New in 3.0
		JHtmlSidebar::setAction('index.php?option=com_agendamentos&view=agendamentos');
        
        $this->extra_sidebar = '';
                //Filter for the field ".id_espaco;
        jimport('joomla.form.form');
        $options = array();
        JForm::addFormPath(JPATH_COMPONENT . '/models/forms');
        $form = JForm::getInstance('com_agendamentos.agendamento', 'agendamento');

        $field = $form->getField('id_espaco');

        $query = $form->getFieldAttribute('id_espaco','query');
        $translate = $form->getFieldAttribute('id_espaco','translate');
        $key = $form->getFieldAttribute('id_espaco','key_field');
        $value = $form->getFieldAttribute('id_espaco','value_field');

        // Get the database object.
        $db = JFactory::getDBO();

        // Set the query and get the result list.
        $db->setQuery($query);
        $items = $db->loadObjectlist();

        // Build the field options.
        if (!empty($items))
        {
            foreach ($items as $item)
            {
                if ($translate == true)
                {
                    $options[] = JHtml::_('select.option', $item->$key, JText::_($item->$value));
                }
                else
                {
                    $options[] = JHtml::_('select.option', $item->$key, $item->$value);
                }
            }
        }

        JHtmlSidebar::addFilter(
            'ID Espaco',
            'filter_id_espaco',
            JHtml::_('select.options', $options, "value", "text", $this->state->get('filter.id_espaco')),
            true
        );
        
	}
    
	protected function getSortFields()
	{
		return array(
		'a.id' => JText::_('JGRID_HEADING_ID'),
		'a.user_id' => JText::_('COM_AGENDAMENTOS_AGENDAMENTOS_USER_ID'),
		'a.apartamento' => JText::_('COM_AGENDAMENTOS_AGENDAMENTOS_APARTAMENTO'),
		'a.bloco' => JText::_('COM_AGENDAMENTOS_AGENDAMENTOS_BLOCO'),
		'a.data_agendamento' => JText::_('COM_AGENDAMENTOS_AGENDAMENTOS_DATA_AGENDAMENTO'),
		'a.id_espaco' => JText::_('COM_AGENDAMENTOS_AGENDAMENTOS_ID_ESPACO'),
		);
	}

    
}
