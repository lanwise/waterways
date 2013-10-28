<?php
/**
 * @version     3.0
 * @package     com_agendamentosx1
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Lanwise <charleycesar@gmail.com> - http://www.lanwise.com.br
 */

// No direct access.
defined('_JEXEC') or die;

require_once JPATH_COMPONENT.'/controller.php';

/**
 * Espacos list controller class.
 */
class AgendamentosControllerEspacos extends Agendamentosx1Controller
{
	/**
	 * Proxy for getModel.
	 * @since	1.6
	 */
	public function &getModel($name = 'Espacos', $prefix = 'AgendamentosModel')
	{
		$model = parent::getModel($name, $prefix, array('ignore_request' => true));
		return $model;
	}
}
