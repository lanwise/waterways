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

jimport('joomla.application.component.controllerform');

/**
 * Agendamento controller class.
 */
class AgendamentosControllerAgendamento extends JControllerForm
{

    function __construct() {
        $this->view_list = 'agendamentos';
        parent::__construct();
    }

}