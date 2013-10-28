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

defined('JPATH_BASE') or die;

class JFormFieldJocategory extends JFormField
{
	protected $type = 'Jocategory';

	protected function getInput()
	{
		$db = JFactory::getDBO();
		$html = array();
		
		// Build the query for the ordering list.
		$query = 'SELECT id AS value, name AS text' .
				' FROM #__jofbpt_category' .
				' ORDER BY ordering';
		$db->setQuery($query);
		$album_categorys = $db->loadObjectList();
		$option_category = array();
		$option_category[] = JHTML::_('select.option', '', JText::_('COM_JOFACEBOOKGALLERY_SELECT_CATEGORY'));
		foreach($album_categorys AS $option_cat){
			$option_category[] = JHTML::_('select.option', $option_cat->value, $option_cat->text, 'value', 'text');
		}		
		$html[] = JHTML::_('select.genericlist',  $option_category, 'jform[category_id]', '', 'value', 'text', $this->value);
		return implode($html);
	}
}

