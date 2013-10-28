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

defined('_JEXEC') or die;

jimport('joomla.application.categories');

function jofacebookgalleryBuildRoute(&$query)
{
	$segments = array();
	
	if(isset($query['view']))
   {
        $segments[] = $query['view'];
        unset( $query['view'] );
   }
   if(isset($query['layout'])){
   		
   		$segments[] = $query['layout'];
        unset( $query['layout'] );
   }
   if(isset($query['id']))
   {
        $segments[] = $query['id'];
        unset( $query['id'] );
   }
    if(isset($query['task']))
   {
        $segments[] = $query['task'];
        unset($query['task']);
   }
    return $segments;
}

function jofacebookgalleryParseRoute($segments)
{
   $vars = array();
   $app = JFactory::getApplication();
   $menu = $app->getMenu();
   $item = $menu->getActive();
   // Count segments
   $count = count( $segments );
   //Handle View and Identifier
   switch(@$segments[0])
	{
		case 'categories':
			$vars['view']='categories';			
			break;
		case 'category':
			$vars['view']='category';
			$id = $segments[1];
			$vars['id'] = $id;
			break;
		case 'albums':
			$vars['view']='albums';
			$id = $segments[1];
			$vars['id'] = $id;
			break;
		case 'photo':
			$vars['view']='photo';
			$id = $segments[1];
			$vars['id'] = $id;
			break;			
	}
   return $vars;	
}
