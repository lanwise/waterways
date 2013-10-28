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
defined('_JEXEC') or die();

jimport('joomla.form.helper');
JFormHelper::loadFieldClass('list');

class JFormFieldFcategories extends JFormField
{
	protected $type = 'Fcategories';
	
	protected function getInput() 
	{
		$db = JFactory::getDBO();
		$query = $db->getQuery(true);
		$db->setQuery("SELECT '0' AS id, '-- Select Categories --' AS name UNION (SELECT id, name FROM #__jofbpt_category WHERE state=1 ORDER BY ordering ASC)");
		$messages = $db->loadObjectList();
		$options = array();
		
		if ($messages)
		{
			foreach($messages as $message) 
			{
				
				$options[] = JHtml::_('select.option', $message->id, $message->name);
			}
		}
		
		return JHTML::_('select.genericlist', $options, 'jform[params][fbcategories][]',  'class="inputbox" multiple="multiple" size="15"', 'value', 'text', $this->value);
	}
}
?>