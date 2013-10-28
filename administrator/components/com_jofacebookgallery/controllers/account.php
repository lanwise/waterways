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
defined('_JEXEC') or die;
jimport('joomla.application.component.controllerform');
jimport( 'joomla.database.table' );

class JofacebookgalleryControllerAccount extends JControllerForm
{

	public function save(){
		$db =JFactory::getDBO();
		$task		= $this->getTask();
		$row =JTable::getInstance('accounts','JofacebookgalleryTable');
		$post     = $this->input->post->get('jform', array(), 'array');
		if (!$row->bind( $post )) {
			JError::raiseWarning('', $row->getError() );
		}
		if (!$row->check()) {
			JError::raiseWarning('', $row->getError() );
			return $this->setRedirect('index.php?option=com_jofacebookgallery&view=accounts&layout=edit');
		}
		if (!$row->id) {
			$row->ordering = $row->getNextOrder();
		}
		if (!$row->store()) {
			JError::raiseWarning('', $row->getError() );
		}
		$facebook = new Facebook(array(
			'appId'  => $post["app_id"],
		  	'secret' => $post["app_secret"],
		));
		
		switch ($task)
		{
			case 'apply':
					$url = JURI::base().'index.php?option=com_jofacebookgallery&view=account&layout=edit&id='.$row->id;
					$logoutUrl = $facebook->getLogoutUrl(array('next' => $url));
					unset($_SESSION['fb_'.$post["app_id"].'_code']);
					unset($_SESSION['fb_'.$post["app_id"].'_access_token']);
					unset($_SESSION['fb_'.$post["app_id"].'_user_id']);
					$this->setRedirect($logoutUrl);
				break;

			case 'save2new':
					$url = JURI::base().'index.php?option=com_jofacebookgallery&view=account&layout=edit';
					$logoutUrl = $facebook->getLogoutUrl(array('next' => $url));
					unset($_SESSION['fb_'.$post["app_id"].'_code']);
					unset($_SESSION['fb_'.$post["app_id"].'_access_token']);
					unset($_SESSION['fb_'.$post["app_id"].'_user_id']);
					$this->setRedirect($url);
				break;
			
			default:	
				$this->setRedirect(JRoute::_('index.php?option=com_jofacebookgallery&view=accounts', false));
				break;
		}
	}
}
