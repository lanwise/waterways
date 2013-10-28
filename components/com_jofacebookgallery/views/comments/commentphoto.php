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
$fabook_appid_settings = SettingsHelper::get('cm_appid');			
$fabook_appsecret_settings = SettingsHelper::get('cm_appsecret');			
$cm_numberpost = SettingsHelper::get('cm_numberpost');			
$cm_width = SettingsHelper::get('cm_width');			
$view = JRequest::getVar('view');
$uri =  JFactory::getURI();
$link = $uri->toString();

$facebook = new Facebook(array(
  'appId'  => $fabook_appid_settings,
  'secret' => $fabook_appsecret_settings,
));

$fb_user = $facebook->getUser();
if ($fb_user) {
  $logoutUrl = $facebook->getLogoutUrl();
} else {
  $loginUrl = $facebook->getLoginUrl(array("scope" => "publish_stream"));
}
$fb_accesstoken_name = 'fb_'.$fabook_appid_settings.'_access_token';
$fb_user_id= 'fb_'.$fabook_appid_settings.'_user_id';


if($view =='photo'){
	$comment_to = $this->photo->fb_photo_id;
	$accesstoken_getcomment = $this->accesstoken_getcomment;
}elseif($view=='albums'){
	$comment_to = $this->album_info[0]->fb_album_id;
	$accesstoken_getcomment = $this->accesstoken_getcomment;
}
?>
<div class="jocommentphotowrap" style="width:<?php echo $cm_width?>;">
<?php if($comment_to !='' && $accesstoken_getcomment !=''){ ?>
<form id="jocommentphoto"  method="post" name="form" action="">
	<a href="http://www.facebook.com/<?php echo @$_SESSION[$fb_user_id]?>" target="_blank" onclick="" class="viewerProfileHref">
		<?php if($fb_user){ ?>
		<img alt="profile" src="https://graph.facebook.com/<?php echo $_SESSION[$fb_user_id]?>/picture" class="profileimg">
		<?php }else{?>
			<img alt="" src="components/com_jofacebookgallery/assets/images/comments.gif" class="profileimg">
		<?php }?>	
	</a>
	<div class="commentinnerWrap">
		<textarea class="jocomemnttextarea" cols="30" rows="2" name="content" id="content" maxlength="145" ></textarea><br />
	</div>	
	<div class="jopost">
		<label class="fbcommentbutton">
			<?php if($fb_user){ ?>
			<input type="submit"  value="Update"  id="v" name="<?php echo JText::_('COM_JOFACEBOOKGALLERY_SUBMIT')?>" class="comment_button"/>
			<?php }else{ ?>
				<a class="jologinfb" href="<?php echo $loginUrl?>"><?php echo JText::_('COM_JOFACEBOOKGALLERY_LOGIN_FACEBOOK')?></a>
			<?php }?>	
		</label>	
	</div>
	
<input type="hidden" name="comment_to" value="<?php echo $comment_to?>" />
<input type="hidden" name="acesstoken" value="<?php echo @$_SESSION[$fb_accesstoken_name]?>" />
<input type="hidden" name="option" value="com_jofacebookgallery" />
<input type="hidden" name="accesstoken_getcomment" value="<?php echo $accesstoken_getcomment?>" />
<input type="hidden" name="task" value="default.fbcomment" />
</form>

<script type="text/javascript">
	function showcomment(){
		$$('.johidecomment').setStyle('display', 'block');
	}
window.addEvent('domready', function(){
	var cm_numberpost = <?php echo $cm_numberpost?>;
		
    $('jocommentphoto').addEvent('submit', function(e) {
    	e.stop();    	
		var req = new Request.HTML({
			data: $('jocommentphoto'),
			onRequest: function(){ 
			    $('loading').set('html','<h3 style="text-align: center;"><img src="components/com_jofacebookgallery/assets/images/loader.gif"></h3>'); 
			},		
			onComplete: function(){
	            $('jocommentphoto').reset();
			}
	    }).send();	    
	});	
		
	var jsonRequest = new Request.JSONP({				
		url: 'https://graph.facebook.com/<?php echo $comment_to?>/comments?access_token=<?php echo $accesstoken_getcomment?>&type=normal&expires_in=0',
		onSuccess: function(person){
			$('jocommentList').set('html',''); 	
			for (var i=0; i<person.data.length; i++) {			
				licommentlist = new Element('li.commentlist', {'id':'idcommentlist'+i});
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
				
				if(i < cm_numberpost){
					$('idcommentlist'+i).addClass('joshowcomment');
				}else{
					$('idcommentlist'+i).addClass('johidecomment');						
				}	
			 	
			}			
			if(person.data.length>cm_numberpost){
				ashowcommentmore = new Element('a.showcommentmore', {
					'href':'javascript:void(0)', 'text': 'View more comment',
					'onclick': 'showcomment()'
				});
				ashowcommentmore.inject($('commentmore'),'bottom');
			}
		}
	}).send();  		

	
});
</script>
<div id="loading"></div>
<ul id="jocommentList">
	
</ul>
<div id="commentmore">
	
</div>
<?php } else {
	echo JText::_('COM_JOFACEBOOKGALLERY_ALBUMNOTEXISTS_FACEBOOK');
}?>
</div>
