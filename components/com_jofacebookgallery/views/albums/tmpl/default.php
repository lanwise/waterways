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
$doc = JFactory::getDocument();
$al_showtitle = SettingsHelper::get('al_showtitle');
$al_showdate = SettingsHelper::get('al_showdate');
$ap_showtitle = SettingsHelper::get('ap_showtitle');
$ap_showdate = SettingsHelper::get('ap_showdate');

$a_enable_comment = SettingsHelper::get('a_enable_comment');	
$a_use_comment = SettingsHelper::get('a_use_comment');	
$a_socialshare = SettingsHelper::get('a_socialshare');
$a_show_desc = SettingsHelper::get('a_show_desc');
$a_position_desc = SettingsHelper::get('a_position_desc');


$doc->addStyleSheet('components/com_jofacebookgallery/assets/popup/slimbox/css/slimbox.css');
$doc->addScript('components/com_jofacebookgallery/assets/popup/slimbox/js/slimbox.js');

$item_id = JRequest::getVar('Itemid');
$link_return 		= JRoute::_('index.php?option=com_jofacebookgallery&view=category&id='.$this->album_info[0]->category_id.'&Itemid='.$item_id);	
?>
<div id="jofacebookgallery" class="jo-facebookgallery">
	<?php if($al_showtitle ==1 || $a_socialshare ==1){?>
	    <div class="jofacebookgallery-title jofacebookgallery-title-album">
	    	<?php if($this->album_info[0]->name !="" && $al_showtitle ==1){?>
	    		<h1><?php echo $this->album_info[0]->name?></h1>
	    	<?php }?>	
	    	<?php if($a_socialshare ==1){?>
		    	<div class="jofacebookgallery-share jofacebookgallery-share-album">
			    	<?php
						include_once JPATH_COMPONENT.'/views/comments/socialshare.php';
					?>
			    </div>
			<?php }?>    
	    </div>
    <?php }?>
    <div class="jofacebookgallery-header">
    	<?php if($al_showdate ==1){?>
        <div class="jofacebookgallery-header-total">
	            <div class="jofacebookgallery-stats-date"><?php echo date('F d, Y', strtotime($this->album_info[0]->created))?></div>			
			<div class="clr"></div>
        </div>
        <?php }?>
        <div class="jofacebookgallery-header-return">
			<a href="<?php echo $link_return;?>"><?php echo JText::_('COM_JOFACEBOOKGALLERY_ALBUM_RETURN')?></a>
        </div>
        <div class="clr"></div>
    </div>    
	<div class="jo-facebookimages">
		<?php if(($a_position_desc == '' || $a_position_desc == 1) && $a_show_desc ==1) {?>
		     <div class="jofacebookgallery-desc jofacebookgallery-desc-album">
		    	<?php echo $this->album_info[0]->description;?>
		    </div>
	    <?php }?>
		<table id="jo-album-list">
			<tr>
			<?php 
				$tableWidth = 100/SettingsHelper::get('p_column');
				$photoWidth = SettingsHelper::get('p_thumbwidth');				
				$photoHeight = SettingsHelper::get('p_thumbheight');	
				$al_option_thumb = SettingsHelper::get('p_option_thumbimage');	
				
				foreach ($this->photos as $index => $photo){
				if($al_option_thumb ==1 || $al_option_thumb ==''){
					$photo_thumb = $photo->picture;
				}else{
					$check_img_fb = strstr($photo->picture, '_s.jpg');
					if($check_img_fb !=''){
						$imgPath_n = str_replace('_s.jpg', '_n.jpg', $photo->picture);
						$photo_thumb = str_replace(basename($imgPath_n), SettingsHelper::get('p_option_thumbimage').'/'.basename($imgPath_n), $imgPath_n);					
					}else{
						$photo_thumb = $photo->picture;
					}	
				}
				
				$link = JRoute::_('index.php?option=com_jofacebookgallery&view=photo&id='.$photo->id.'&Itemid='.$item_id);	
				?>
					<td valign="top" width="<?php echo $tableWidth ?>%">
						<div style="width:<?php echo $photoWidth+20 ?>px;" class="jofacebookgallery-item">
							<div class="jofacebookgallery-image" id="jofacebookgallery-image-52">			
								<div style="width:<?php echo $photoWidth+20 ?>px;" class="jofacebookgallery-image-wrapper">			
									<table class="jofacebookgallery-table jofacebookgallery-table-med">
										<tbody><tr>
											<td class="jofacebookgallery-td-top-left"></td>
											<td class="jofacebookgallery-td-top-mid"></td>
											<td class="jofacebookgallery-td-top-right"></td>
										</tr>
										<tr>
											<td class="jofacebookgallery-td-mid-left"></td>
											<td class="jofacebookgallery-td-mid-mid">
												<div class="jofacebookgallery-image">
													<p style="background-image:none; margin:0px; width:<?php echo $photoWidth?>px; height:<?php echo $photoHeight?>px; display:block; overflow:hidden;">
														<a href="<?php echo $link?>">
															<span style="width:<?php echo $photoWidth?>px; height:<?php echo $photoHeight?>px; display:block; background-image: url(<?php echo $photo_thumb?>);"></span>
														</a>
													</p>
														<div class="jofacebookgallery-zoom">
															<a title="<?php echo $photo->name?>" rel="lightbox[]" href="<?php echo $photo->source?>" class="fwg-lightbox">
																<img src="components/com_jofacebookgallery/assets/images/zoom.png">
															</a>
														</div>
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
										<?php if($ap_showtitle ==1){?>
										    <div class="jofacebookgallery-name">
												<a href="<?php echo $link?>"><?php echo $photo->name?></a>
										    </div>
										<?php }?>    
									    <?php if($ap_showdate ==1){?>
											<div class="jofacebookgallery-date"><?php echo date('F d, Y', strtotime($photo->created))?></div>		
									    <?php }?>		
								</div>
							</div>
						</div>
					  </td>
					<?php if (($index + 1) % SettingsHelper::get('p_column') == 0): ?>
					</tr><tr>
					<?php endif ?>
				<?php } ?>
			</tr>
		</table>
		<?php if($this->pagination->get('pages.total') > 1){?>
			<div class="pagination">
				<p class="counter pull-right">
					<?php echo $this->pagination->getPagesCounter(); ?>
				</p>
				<?php echo $this->pagination->getPagesLinks(); ?>
			</div>	
		<?php }?>
		<?php if($a_position_desc == 2 && $a_show_desc ==1) {?>
		    <div class="jofacebookgallery-desc jofacebookgallery-desc-album">
		    	<?php echo $this->album_info[0]->description;?>
		    </div>
	    <?php }?>
		<?php if($a_enable_comment == 1){?>
			<div class="jofacebookgallery-comments jofacebookgallery-comments-album">
				<?php				
					if($a_use_comment == '' || $a_use_comment =='fb_comment' || $this->album_info[0]->fb_album_id == ''){
						include_once JPATH_COMPONENT.'/views/comments/commenturl.php' ;			
					}else{
						include_once JPATH_COMPONENT.'/views/comments/commentphoto.php' 	;		
					}	
				?>
			</div>
		<?php }?>	
	</div>	
</div>	
