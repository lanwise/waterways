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
defined('_JEXEC') or die('Restricted access');
jimport('joomla.application.component.controllerform');
class JofacebookgalleryControllerDefault extends JControllerForm
{
	public function display ()	{
		parent::display();
	}
	
	function fbcomment(){
		JHtml::_('behavior.framework', true);
		$doc = &JFactory::getDocument();
		$post = JRequest::get( 'post' );		
		$accesstoken = $post['acesstoken'];
		$comment_to = $post['comment_to'];
		$accesstoken_getcomment = $post['accesstoken_getcomment'];
		
		$message = $post['content'];
		JoFacebookHelper::commentphoto($accesstoken, $comment_to, $message);
		$script ="
		window.addEvent('domready', function(){	    
			var jsonRequest = new Request.JSONP({				
				url: 'https://graph.facebook.com/".$comment_to."/comments?access_token=".$accesstoken_getcomment."&type=normal&expires_in=0',				
				onSuccess: function(person){
					$('jocommentList').set('html','');
					$('loading').set('html',''); 		 						
					for (var i=0; i<person.data.length; i++) {						
						licommentlist = new Element('li.commentlist');
						divwrap = new Element('div.commentlistwrap');
						
						apostactor = new Element('a.postactor', {'target':'_blank', 'href':'http://www.facebook.com/'+person.data[i].from.id});
						postactor_img = new Element('img.postactor_img', {'src':'https://graph.facebook.com/'+person.data[i].from.id+'/picture'});
						
						divcommentiner = new Element('div.commentiner');
						acommentlistname = new Element('a.commentlistname', {'target':'_blank', 'href':'http://www.facebook.com/'+person.data[i].from.id, 'text':person.data[i].from.name});
						divcommentpostText = new Element('div.commentpostText', {'text':person.data[i].message});
						divpostime = new Element('div.postime', {'text':Date.parse(person.data[i].created_time)});
						
						
						postactor_img.inject(apostactor); 
						apostactor.inject(divwrap);
						
						acommentlistname.inject(divcommentiner); 
						divcommentpostText.inject(divcommentiner); 
						divpostime.inject(divcommentiner); 
						
						divcommentiner.inject(divwrap); 
						
						divwrap.inject(licommentlist);
						licommentlist.inject($('jocommentList'),'bottom');							
					 	
					}			
				}
			}).send();  		
		});
		
		";
		$doc->addScriptDeclaration($script);
		
	}
}

