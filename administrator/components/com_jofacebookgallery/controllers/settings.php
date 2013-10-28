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

// No direct access.
defined('_JEXEC') or die;
jimport('joomla.application.component.controllerform');
jimport( 'joomla.database.table' );

class JofacebookgalleryControllerSettings extends JControllerAdmin
{
	public function apply(){
		if (JRequest::getMethod() == 'POST')
		{
			$params = JRequest::get('post');
			if (isset($params)) 
			{
				foreach ($params as $key => $value) {
					SettingsHelper::set($key, (!is_array($value)) ? $value : serialize($value));
				}
				SettingsHelper::save();
			}
		}
		$message = JText::_('COM_JOFACEBOOKGALLERY_SETTINGS_SUCCESSFULLY_SAVED');
		$this->setRedirect('index.php?option=com_jofacebookgallery&view=settings', $message);		
	}
	
}
