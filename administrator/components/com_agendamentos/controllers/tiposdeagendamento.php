<?php
/**
 * @version     3.0
 * @package     com_agendamentos
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Lanwise <charleycesar@gmail.com> - http://www.lanwise.com.br
 */

// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.controllerform');

/**
 * Tiposdeagendamento controller class.
 */
class AgendamentosControllerTiposdeagendamento extends JControllerForm
{

    function __construct() {
        $this->view_list = 'tiposdeagendamentos';
        parent::__construct();
    }

}
