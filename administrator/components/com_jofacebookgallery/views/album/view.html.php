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
class JofacebookgalleryViewAlbum extends JViewLegacy {
	protected $state;

	protected $item;

	protected $form;

	/**
	 * Display the view
	 */
	public function display($tpl = null)
	{
		$doc =JFactory::getDocument();
		$this->state	= $this->get('State');
		$this->item		= $this->get('Item');
		$this->form		= $this->get('Form');
		$layout = $this->getLayout();
		// Check for errors.
		if (count($errors = $this->get('Errors'))) {
			JError::raiseError(500, implode("\n", $errors));
			return false;
		}
		switch($layout){
			case 'edit':
				$this->addToolbar();		
				/*Get Facebook Accounts*/
				$facebook_accounts = jofacebookgallery::getDataTable('#__jofbpt_accounts', 'WHERE state=1');
				$option_fb_acc = array();
				$option_fb_acc[] = JHTML::_('select.option', 'selectaccount', JText::_('COM_JOFACEBOOKGALLERY_SELECT_FACEBOOK_ACCOUNT'));
				foreach($facebook_accounts AS $option_acc){
					$option_fb_acc[] = JHTML::_('select.option', $option_acc->id, $option_acc->fb_name, 'value', 'text');
				}
				$this->assignRef('option_fb_acc',$option_fb_acc);
				/**/				
				$script0 = "
					var fbpage_name = new Array();
					var fbpage_value = new Array();
					fbpage_value['selectaccount'] = new Array('".JText::_('0')."');
					fbpage_name['selectaccount'] = new Array('".JText::_('COM_JOFACEBOOKGALLERY_SELECT_FACEBOOK_ACCOUNT')."');
				";
				$doc->addScriptDeclaration($script0);		
				$i= 0;
				foreach($facebook_accounts AS $option_pages){
					$fb_page[$i] = array();
					$fb_page_name[$i] = array();
					$facebookpages= JoFacebookHelper::getAccountpage($option_pages->fb_accesstoken);	
					
					$fb_page[$i][] = "'0'";
					$fb_page_name[$i][] = "'- Select Facebook Page -'";					
					$fb_page[$i][] = "'".$option_pages->fb_accesstoken."|".$option_pages->fb_id."|".$option_pages->fb_id."|".$option_pages->fb_accesstoken."'";
					$fb_page_name[$i][] = "'".$option_pages->fb_name."[Personal page]'";
					foreach($facebookpages['data'] AS $facebook_page){
						$facecbook_page_name = str_replace("'", "`", $facebook_page['name']);
						$fb_page[$i][] = "'".$option_pages->fb_accesstoken."|".$option_pages->fb_id."|".$facebook_page['id']."|".$facebook_page['access_token']."'";
						$fb_page_name[$i][] = "'".$facecbook_page_name."[".$facebook_page['category']."]'";
					}		
												
					$fb_page_id_string = implode(',', $fb_page[$i]);	
					$fb_page_name_string = implode(',', $fb_page_name[$i]);	
										
					/*Add array value account*/
					$script1 = "						
						fbpage_value['".$option_pages->id."'] = new Array(".$fb_page_id_string.");
						fbpage_name['".$option_pages->id."'] = new Array(".$fb_page_name_string.");						
					";					
					$doc->addScriptDeclaration($script1);	
					/*---------------------*/	
					
					$i = $i++;					
				}
				
				$script2 = "
					function setFbpage() {
						cntrySel = document.getElementById('jformfb_account_id');
						fbpageList = fbpage_name[cntrySel.value];
						fbpageValue = fbpage_value[cntrySel.value];
						changeSelect('fbpage', fbpageList, fbpageValue);
					}				
					
					function changeSelect(fieldID, newOptions, newValues) {
						selectField = document.getElementById(fieldID);
						selectField.options.length = 0;
						for (i=0; i<newOptions.length; i++) {
							selectField.options[selectField.length] = new Option(newOptions[i], newValues[i]);
						}
					}
					
					window.addEvent('domready', function() {
						  setFbpage();
					});
				";
				if($this->item->fb_album_id ==""){
					$doc->addScriptDeclaration($script2);		
				}	
			break;
			case 'albuminfo':
				$facebook_info = JRequest::getVar('fbinfo');
				$facebook_info = explode('|', $facebook_info);
				$facebook_accesstoken = $facebook_info[0];
				$facebook_page_id = $facebook_info[2];
				$facebook_albums_info = JoFacebookHelper::getAlbumInfo($facebook_accesstoken, $facebook_page_id);
				$this->assignRef('facebook_albums_info', $facebook_albums_info);
			break;
			case 'createnewalbum':
				$facebook_info = JRequest::getVar('fbinfo');
				$facebook_info = explode('|', $facebook_info);
				$facebook_accesstoken = $facebook_info[3];
				$this->assignRef('facebook_accesstoken', $facebook_accesstoken);
			break;	
		}
		parent::display($tpl);
	}

	protected function addToolbar()
	{
		JFactory::getApplication()->input->set('hidemainmenu', true);

		$user		= JFactory::getUser();
		$userId		= $user->get('id');
		$isNew		= ($this->item->id == 0);
		$checkedOut	= !($this->item->checked_out == 0 || $this->item->checked_out == $user->get('id'));
		// Since we don't track these assets at the item level, use the category id.
		$canDo	= jofacebookgallery::getActions();

		JToolbarHelper::title(JText::_('COM_JOFACEBOOKGALLERY_ALBUMS_'.($isNew ? 'NEW' : 'EDIT')), 'album.png');
	
		// If not checked out, can save the item.
		if (!$checkedOut && $canDo->get('core.edit'))
		{
			JToolbarHelper::apply('album.apply');
			JToolbarHelper::save('album.save');
		}
		if (!$checkedOut){
			JToolbarHelper::save2new('album.save2new');
		}
		if (empty($this->item->id)) {
			JToolbarHelper::cancel('album.cancel');
		}
		else {
			JToolbarHelper::cancel('album.cancel', 'JTOOLBAR_CLOSE');
		}

		JToolbarHelper::divider();
	}
	
}

?>