<?php
/**
 * @version     3.0
 * @package     com_agendamentosx1
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Lanwise <charleycesar@gmail.com> - http://www.lanwise.com.br
 */

// No direct access
defined('_JEXEC') or die;

jimport('joomla.application.component.controllerform');

/**
 * Espaco controller class.
 */
class AgendamentosControllerEspaco extends JControllerForm
{

    function __construct() {
        $this->view_list = 'espacos';
        parent::__construct();
    }

}
