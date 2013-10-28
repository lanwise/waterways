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
defined('_JEXEC') or die ('Restricted access');
JImport('joomla.application.component.view');
class JofacebookgalleryViewAccount extends JViewLegacy {
	protected $state;

	protected $item;

	protected $form;

	/**
	 * Display the view
	 */
	public function display($tpl = null)
	{
		$this->state	= $this->get('State');
		$this->item		= $this->get('Item');
		$this->form		= $this->get('Form');
		
		if($this->item->app_id !='' && $this->item->app_secret !=''){
			$facebook = new Facebook(array(
				'appId'  => $this->item->app_id,
			  	'secret' => $this->item->app_secret,
			));
			
			$user = $facebook->getUser();					
			if ($user) {
				try {
					// Proceed knowing you have a logged in user who's authenticated.
					$user_profile = $facebook->api('/me');
				} catch (FacebookApiException $e) {
					error_log($e);
					$user = null;
				}
			}
			if ($user) {
				$logoutUrl = $facebook->getLogoutUrl();
			} else {
				$loginUrl = $facebook->getLoginUrl();
			}
			$this->assignRef('user_profile', $user_profile);
			$this->assignRef('user', $user);
			$this->assignRef('loginUrl', $loginUrl);
			$this->assignRef('logoutUrl', $logoutUrl);
			//get accesstoken
			$app_access = "fb_".$this->item->app_id."_access_token";					
			if($this->item->fb_accesstoken !=""){						
				$access_token = $this->item->fb_accesstoken;
			} else {
				$access_token = @$_SESSION[$app_access];
			}					
			$this->assignRef('app_access', $app_access);
		}
		
		// Check for errors.
		if (count($errors = $this->get('Errors'))) {
			JError::raiseError(500, implode("\n", $errors));
			return false;
		}

		$this->addToolbar();
		parent::display($tpl);
	}

	protected function addToolbar()
	{
		JFactory::getApplication()->input->set('hidemainmenu', true);

		$user		= JFactory::getUser();
		$userId		= $user->get('id');
		$isNew		= ($this->item->id == 0);
		// Since we don't track these assets at the item level, use the category id.
		$canDo	= jofacebookgallery::getActions();

		JToolbarHelper::title(JText::_('COM_JOFACEBOOKGALLERY_FACEBOOK_'.($isNew ? 'NEW' : 'EDIT')), 'account.png');
	
		// If not checked out, can save the item.
		if ($canDo->get('core.edit'))
		{
			JToolbarHelper::apply('account.apply');
			JToolbarHelper::save('account.save');
		}
		
		JToolbarHelper::save2new('account.save2new');
	
		if (empty($this->item->id)) {
			JToolbarHelper::cancel('account.cancel');
		}
		else {
			JToolbarHelper::cancel('account.cancel', 'JTOOLBAR_CLOSE');
		}

		JToolbarHelper::divider();
	}
	
}

?>