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

/**
 * Agendamentos helper.
 */
class AgendamentosHelper
{
	/**
	 * Configure the Linkbar.
	 */
	public static function addSubmenu($vName = '')
	{
		JHtmlSidebar::addEntry(
			JText::_('COM_AGENDAMENTOS_TITLE_AGENDAMENTOS'),
			'index.php?option=com_agendamentos&view=agendamentos',
			$vName == 'agendamentos'
		);
JHtmlSidebar::addEntry(
			JText::_('COM_AGENDAMENTOS_TITLE_ESPACOS'),
			'index.php?option=com_agendamentos&view=espacos',
			$vName == 'espacos'
		);
JHtmlSidebar::addEntry(
			JText::_('COM_AGENDAMENTOS_TITLE_FERIADOS'),
			'index.php?option=com_agendamentos&view=feriados',
			$vName == 'feriados'
		);
		$user =& JFactory::getUser();
if($user->username == 'admin'){
JHtmlSidebar::addEntry(
			JText::_('COM_AGENDAMENTOS_TITLE_TIPOSDEAGENDAMENTOS'),
			'index.php?option=com_agendamentos&view=tiposdeagendamentos',
			$vName == 'tiposdeagendamentos'
		);
		}


	}

	/**
	 * Gets a list of the actions that can be performed.
	 *
	 * @return	JObject
	 * @since	1.6
	 */
	public static function getActions()
	{
		$user	= JFactory::getUser();
		$result	= new JObject;

		$assetName = 'com_agendamentos';

		$actions = array(
			'core.admin', 'core.manage', 'core.create', 'core.edit', 'core.edit.own', 'core.edit.state', 'core.delete'
		);

		foreach ($actions as $action) {
			$result->set($action, $user->authorise($action, $assetName));
		}

		return $result;
	}
}
