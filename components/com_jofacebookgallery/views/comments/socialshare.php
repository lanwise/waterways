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
$doc = JFactory::getDocument();
$fabook_app_id_settings = SettingsHelper::get('cm_appid');			
$uri = JFactory::getURI();
$link = $uri->toString();
$view = JRequest::getVar('view');
if($view =='categories'){
	$title_share = 'Facebook gallery';
}elseif($view =='category'){
	$title_share = $this->category_info[0]->name;	
}elseif($view =='albums'){
	$title_share = $this->album_info[0]->name;
	$photo_cv = jofacebookgallery::getCoverPhoto($this->album_info[0]->cover_photo);
	$image_share = $photo_cv->picture;	
}elseif($view=='photo'){
	$title_share = strip_tags($this->photo->name);
	$image_share = $this->photo->source;
}

$metaadd = '<meta property="og:title" content="'.$title_share.'"/>'."\n";
$metaadd .= '<meta property="og:url" content="'. $link.'"/>'."\n";
$metaadd .='<meta content="'.@$image_share.'" property="og:image">'."\n";
$metaadd .='<link href="'.@$image_share.'" rel="image_src">'."\n";
$doc->addCustomTag($metaadd);
?>
	
	<div id="fb-root"></div>
	<script>(function(d, s, id) {
		var js, fjs = d.getElementsByTagName(s)[0];
		if (d.getElementById(id)) return;
		js = d.createElement(s); js.id = id;
		js.src = "//connect.facebook.net/en_GB/all.js#xfbml=1&appId=<?php echo $fabook_app_id_settings?>";
		fjs.parentNode.insertBefore(js, fjs);
	}(document, 'script', 'facebook-jssdk'));
	</script>
	
	<div class="sharefacebook">
		<div class="fb-like" data-href="<?php echo $link?>" data-send="true" data-layout="button_count" data-width="150" data-show-faces="true"></div>
	</div>
	
	<div class="sharetwitter">
		<a href="https://twitter.com/share" class="twitter-share-button" data-url="<?php echo $link?>" data-text="chao cac ban">Tweet</a>
		<script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script>
	</div>
	
	<div class="sharelinkedin">
		<script src="//platform.linkedin.com/in.js" type="text/javascript"></script>
		<script type="IN/Share" data-url="<?php echo $link?>" data-counter="right"></script>	
	</div>
	
	<div class="sharegoogle">
		<!-- Place this tag where you want the +1 button to render. -->
		<div class="g-plusone" data-size="medium" data-href="<?php echo $link?>"></div>
		
		<!-- Place this tag after the last +1 button tag. -->
		<script type="text/javascript">
		  (function() {
		    var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;
		    po.src = 'https://apis.google.com/js/plusone.js';
		    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);
		  })();
		</script>
	</div>