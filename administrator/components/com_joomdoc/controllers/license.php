<?php

/**
 * @version		$Id$
 * @package		Joomla.Administrator
 * @subpackage	JoomDOC
 * @author      ARTIO s.r.o., info@artio.net, http:://www.artio.net
 * @copyright	Copyright (C) 2011 Artio s.r.o.. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die();

jimport('joomla.application.component.controllerform');

class JoomDOCControllerLicense extends JoomDOCControllerForm {
    /**
     * Allow add license operation.
     *
     * @return boolean
     */
    public function allowAdd () {
        return JoomDOCAccess::licenses();
    }
    /**
     * Allow edit license operation.
     *
     * @return boolean
     */
    public function allowEdit () {
    	return true;
        return JoomDOCAccess::licenses();
    }
    /**
     * Allow save license operation.
     *
     * @return boolean
     */
    public function allowSave () {
        return JoomDOCAccess::licenses();
    }
    /**
     * Get license model.
     *
     * @return JoomDOCModelLicense
     */
    public function getModel () {
        return JModelLegacy::getInstance(JOOMDOC_LICENSE, JOOMDOC_MODEL_PREFIX);
    }
}
?>