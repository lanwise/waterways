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
JHtml::_('behavior.framework', true);
$item_id = JRequest::getVar('Itemid');
$p_showtitle = SettingsHelper::get('p_showtitle');	
$p_showdate = SettingsHelper::get('p_showdate');

$p_custom_size = SettingsHelper::get('p_custom_size');	
$p_custom_width = SettingsHelper::get('p_custom_width');	
$p_custom_height = SettingsHelper::get('p_custom_height');	
$p_enable_comment = SettingsHelper::get('p_enable_comment');	
$p_use_comment = SettingsHelper::get('p_use_comment');	
$p_socialshare = SettingsHelper::get('p_socialshare');

$navWidth = SettingsHelper::get('navwidth');				
$navHeight = SettingsHelper::get('navheight');	
$link_prev 		= JRoute::_('index.php?option=com_jofacebookgallery&view=photo&id='.$this->photo_prev->id.'&Itemid='.$item_id);	
$link_next 		= JRoute::_('index.php?option=com_jofacebookgallery&view=photo&id='.$this->photo_next->id.'&Itemid='.$item_id);	
$link_return 		= JRoute::_('index.php?option=com_jofacebookgallery&view=albums&id='.$this->photo->album_id.'&Itemid='.$item_id);	

$nav_option_thumb = SettingsHelper::get('nav_option_thumbimage');					
if($nav_option_thumb ==1 || $nav_option_thumb ==''){
	$photo_prev = $this->photo_prev->picture;
	$photo_next = $this->photo_next->picture;
}else{
	$check_pt_pre_fb = strstr($this->photo_prev->picture, '_s.jpg');
	if($check_pt_pre_fb !=''){
		$pre_imgPath_n = str_replace('_s.jpg', '_n.jpg', $this->photo_prev->picture);
		$photo_prev = str_replace(basename($pre_imgPath_n), SettingsHelper::get('nav_option_thumbimage').'/'.basename($pre_imgPath_n), $pre_imgPath_n);					
	}else{
		$photo_prev = $this->photo_prev->picture;
	}	
	$check_pt_next_fb = strstr($this->photo_next->picture, '_s.jpg');
	if($check_pt_next_fb !=''){
		$nex_imgPath_n = str_replace('_s.jpg', '_n.jpg', $this->photo_next->picture);
		$photo_next = str_replace(basename($nex_imgPath_n), SettingsHelper::get('nav_option_thumbimage').'/'.basename($nex_imgPath_n), $nex_imgPath_n);					
	}else{
		$photo_next = $this->photo_next->picture;
	}	
}

if($p_custom_size ==0 || $p_custom_size ==1){
	$image = '<img alt="'.$this->photo->name.'" src="'.$this->photo->source.'">';
}else{	
	$image ='
	<p style="background-image:none; margin:0px; width:'.$p_custom_width.'px; height:'.$p_custom_height.'px; display:block; overflow:hidden;">
		<img alt="'.$this->photo->name.'" src="'.$this->photo->source.'" style="width: 100%;">
	</p>';	
}
?>
<div id="jofacebookgallery" class="jo-facebookgallery">
	<?php if($p_showtitle ==1 || $p_socialshare ==1){?>
    <div class="jofacebookgallery-title jofacebookgallery-title-photo">
    	<?php if($this->photo->name !="" && $p_showtitle ==1){?>
    		<?php echo $this->photo->name?>
    	<?php }?>	
    	<?php if($p_socialshare ==1){?>
	    	<div class="jofacebookgallery-share jofacebookgallery-share-photo">
		    	<?php
					include_once JPATH_COMPONENT.'/views/comments/socialshare.php' 			
				?>
		    </div>
	    <?php }?>
	</div>    
    <?php }?>
    <div class="jofacebookgallery-header">
    	<?php if($p_showdate ==1){?>
        <div class="jofacebookgallery-header-total">
	            <div class="jofacebookgallery-stats-date"><?php echo date('F d, Y', strtotime($this->photo->created))?></div>			
			<div class="clr"></div>
        </div>
        <?php }?>
        <div class="jofacebookgallery-header-return">
			<a href="<?php echo $link_return;?>"><?php echo JText::_('COM_JOFACEBOOKGALLERY_PHOTO_RETURN')?></a>
        </div>
        <div class="clr"></div>
    </div>
	<div class="jo-facebookalbum">
		<div class="jofacebookgallery-image-wrapper">
			
			<table class="jofacebookgallery-table jofacebookgallery-table-big">
				<tbody><tr>
					<td class="jofacebookgallery-td-top-left"></td>
					<td class="jofacebookgallery-td-top-mid"></td>
					<td class="jofacebookgallery-td-top-right"></td>
				</tr>
				<tr>
					<td class="jofacebookgallery-td-mid-left"></td>
					<td class="jofacebookgallery-td-mid-mid">
						<div class="jofacebookgallery-image">
							<a title="Next" href="<?php echo $link_next?>">
					        <?php echo $image?>
							</a>
						</div>
					</td>
					<td class="jofacebookgallery-td-mid-right"></td>
				</tr>
				<tr>
					<td class="jofacebookgallery-td-bottom-left"></td>
					<td class="jofacebookgallery-td-bottom-mid"></td>
					<td class="jofacebookgallery-td-bottom-right"></td>
				</tr>
			</tbody></table>

		<table class="jofacebookgallery-image-info">
			<tbody><tr>
				<td class="jofacebookgallery-image-prev">
		        <a title="Previous image" href="<?php echo $link_prev?>">
					<table class="jofacebookgallery-table jofacebookgallery-table-med">
						<tbody><tr>
							<td class="jofacebookgallery-td-top-left"></td>
							<td class="jofacebookgallery-td-top-mid"></td>
							<td class="jofacebookgallery-td-top-right"></td>
						</tr>
						<tr>
							<td class="jofacebookgallery-td-mid-left"></td>
							<td class="jofacebookgallery-td-mid-mid">
								<p style="background-image:none; margin:0px; width:<?php echo $navWidth?>px; height:<?php echo $navHeight?>px; display:block; overflow:hidden;">
						        	<span style="width:<?php echo $navWidth?>px; height:<?php echo $navHeight?>px; display:block; background-image: url(<?php echo $photo_prev?>);"></span>
						        </p>	
							</td>
							<td class="jofacebookgallery-td-mid-right"></td>
						</tr>
						<tr>
							<td class="jofacebookgallery-td-bottom-left"></td>
							<td class="jofacebookgallery-td-bottom-mid"></td>
							<td class="jofacebookgallery-td-bottom-right"></td>
						</tr>
					</tbody></table>
			    </a>
				</td>
				<td class="jofacebookgallery-image-desc">
					<div class="jofacebookgallery-comments jofacebookgallery-comments-photo">
						<?php
						if($p_enable_comment == 1){
							if($p_use_comment == '' || $p_use_comment =='fb_comment' || $this->photo->fb_photo_id == ''){
								include_once JPATH_COMPONENT.'/views/comments/commenturl.php' ;			
							}else{
								include_once JPATH_COMPONENT.'/views/comments/commentphoto.php' 	;		
							}
						}		
						?>
					</div>
				</td>
				<td class="jofacebookgallery-image-next">
		        <a title="Next image" href="<?php echo $link_next?>">
					<table class="jofacebookgallery-table jofacebookgallery-table-med">
						<tbody><tr>
							<td class="jofacebookgallery-td-top-left"></td>
							<td class="jofacebookgallery-td-top-mid"></td>
							<td class="jofacebookgallery-td-top-right"></td>
						</tr>
						<tr>
							<td class="jofacebookgallery-td-mid-left"></td>
							<td class="jofacebookgallery-td-mid-mid">
								<p style="background-image:none; margin:0px; width:<?php echo $navWidth?>px; height:<?php echo $navHeight?>px; display:block; overflow:hidden;">
						         	<span style="width:<?php echo $navWidth?>px; height:<?php echo $navHeight?>px; display:block; background-image: url(<?php echo $photo_next?>);"></span>
						         </p>	
							</td>
							<td class="jofacebookgallery-td-mid-right"></td>
						</tr>
						<tr>
							<td class="jofacebookgallery-td-bottom-left"></td>
							<td class="jofacebookgallery-td-bottom-mid"></td>
							<td class="jofacebookgallery-td-bottom-right"></td>
						</tr>
					</tbody></table>
		        </a>
				</td>
			</tr>
		</tbody></table>
	</div>
	</div>
</div>	