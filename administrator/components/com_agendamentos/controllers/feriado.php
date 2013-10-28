<?php
/**
 * @version     3.0
 * @package     com_agendamentosx2
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Lanwise <charleycesar@gmail.com> - http://www.lanwise.com.br
 */

// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.controllerform');

/**
 * Feriado controller class.
 */
class AgendamentosControllerFeriado extends JControllerForm
{

    function __construct() {
        $this->view_list = 'feriados';
        parent::__construct();
    }

}
