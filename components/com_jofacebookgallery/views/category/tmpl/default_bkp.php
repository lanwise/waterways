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
$cc_showtitle = SettingsHelper::get('cc_showtitle');
$cc_showdate = SettingsHelper::get('cc_showdate');
$ca_showtitle = SettingsHelper::get('ca_showtitle');
$ca_showdate = SettingsHelper::get('ca_showdate');
$c_socialshare = SettingsHelper::get('c_socialshare');
$c_enable_comment = SettingsHelper::get('c_enable_comment');
$c_show_desc = SettingsHelper::get('c_show_desc');
$c_position_desc = SettingsHelper::get('c_position_desc');
$item_id = JRequest::getVar('Itemid');
?>
<div id="jofacebookgallery" class="jo-facebookgallery">
	<?php if($cc_showtitle ==1 || $c_socialshare ==1){?>
	    <div class="jofacebookgallery-title jofacebookgallery-title-cat page-header">
	    	<?php if($this->category_info[0]->name !="" && $cc_showtitle ==1){?>
	    		<h1><?php echo $this->category_info[0]->name?></h1>
	    	<?php }?>
	    </div>
    <?php }?>

    <div class="jofacebookgallery-header">
        <div class="jofacebookgallery-header-total">
          <?php if($cc_showdate ==1){?>
	        <div class="jofacebookgallery-stats-date"><?php echo date('F d, Y', strtotime($this->category_info[0]->created))?></div>
	        <?php }?>
	    	<?php if($c_socialshare ==1){?>
		    	<div class="jofacebookgallery-share jofacebookgallery-share-category">
			    	<?php
						include_once JPATH_COMPONENT.'/views/comments/socialshare.php'
					?>
			    </div>
			<?php }?>
        </div>    
        <div class="clr"></div>
    </div>

	<div class="jo-facebookalbum">
		<?php if(($c_position_desc == '' || $c_position_desc == 1) && $c_show_desc ==1) {?>
		    <div class="jofacebookgallery-desc jofacebookgallery-desc-cat">
		    	<?php echo $this->category_info[0]->description;?>
		    </div>
	    <?php }?>
		<table id="jo-album-list">
			<tr>
			<?php 
				$tableWidth = 100/SettingsHelper::get('al_column');
				$albumWidth = SettingsHelper::get('al_thumbwidth');				
				$albumHeight = SettingsHelper::get('al_thumbheight');	
				foreach ($this->albums as $index => $album) {
					$photo_cover = jofacebookgallery::getCoverPhoto($album->cover_photo);
									
					$al_option_thumb = SettingsHelper::get('al_option_thumbimage');					
					if($al_option_thumb ==1 || $al_option_thumb ==''){
						$photo_thumb = $photo_cover->picture;
					}else{
						$check_img_fb = strstr($photo_cover->picture, '_s.jpg');
						if($check_img_fb !=''){
							$imgPath_n = str_replace('_s.jpg', '_n.jpg', $photo_cover->picture);
							$photo_thumb = str_replace(basename($imgPath_n), SettingsHelper::get('al_option_thumbimage').'/'.basename($imgPath_n), $imgPath_n);					
						}else{
							$photo_thumb = $photo_cover->picture;
						}	
					}
					$link 		= JRoute::_('index.php?option=com_jofacebookgallery&view=albums&id='.$album->id.'&Itemid='.$item_id);	
					?>
					<td valign="top" width="<?php echo $tableWidth ?>%">
						<div class="jofacebookgallery-item" style="width:<?php echo $albumWidth+20?>px;" >  
							<div class="jofacebookgallery-image-wrapper">
								<table class="jofacebookgallery-table jofacebookgallery-table-small">
									<tr>
										<td class="jofacebookgallery-td-top-left"></td>
										<td class="jofacebookgallery-td-top-mid">
											<div class="jofacebookgallery-back2">
												<div class="jofacebookgallery-back1">
													<div class="jofacebookgallery-gradient"></div>
												</div>
											</div>
										</td>
										<td class="jofacebookgallery-td-top-right"></td>
									</tr>
									<tr>
										<td class="jofacebookgallery-td-mid-left">
											<div class="jofacebookgallery-back2">
												<div class="jofacebookgallery-back1">
													<div style="height:<?php echo $albumHeight?>px;" class="jofacebookgallery-gradient"></div>
												</div>
											</div>
										</td>
										<td class="jofacebookgallery-td-mid-mid">
											<div class="jofacebookgallery-image">
												<p style="background-image:none; margin:0px; width:<?php echo $albumWidth?>px; height:<?php echo $albumHeight?>px; display:block; overflow:hidden;">
													<a href="<?php echo $link;?>">							            			
														<span style="width:<?php echo $albumWidth?>px; height:<?php echo $albumHeight?>px; display:block; background-image: url(<?php echo $photo_thumb?>);"></span>
													</a>
												</a>	
											</div>						
										</td>
										<td class="jofacebookgallery-td-mid-right">
											<div class="jofacebookgallery-back2">
												<div class="jofacebookgallery-back1">
													<div style="height:<?php echo $albumHeight?>px;" class="jofacebookgallery-gradient"></div>
												</div>
											</div>
										</td>
									</tr>
									<tr>
										<td class="fwjofacebookgallery-td-bottom-left"></td>
										<td class="jofacebookgallery-td-bottom-mid">
											<div class="jofacebookgallery-back2">
												<div class="jofacebookgallery-back1">
													<div class="jofacebookgallery-gradient"></div>
												</div>
											</div>
										</td>
										<td class="jofacebookgallery-td-bottom-right"></td>
									</tr>
								</table>
							<?php if($ca_showtitle ==1){?>	
								<div class="jofacebookgallery-name">
									<a href="<?php echo $link?>"><?php echo $album->name?></a>
								</div>
							<?php }?>
							 <?php if($ca_showdate ==1){?>
								<div class="jofacebookgallery-date"><?php echo date('F d, Y', strtotime($album->created))?></div>
							<?php }?>					            
							</div>
						</div>
					  </td>
					<?php if (($index + 1) % SettingsHelper::get('al_column') == 0): ?>
					</tr><tr>
					<?php endif ?>
				<?php 
				} 
				?>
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
        <?php if($c_position_desc == 2 && $c_show_desc ==1) {?>
		    <div class="jofacebookgallery-desc jofacebookgallery-desc-cat">
		    	<?php echo $this->category_info[0]->description;?>
		    </div>
	    <?php }?>
	    
	    <?php if($c_enable_comment == 1){?>
			<div class="jofacebookgallery-comments jofacebookgallery-comments-album">
				<?php				
					include_once JPATH_COMPONENT.'/views/comments/commenturl.php' ;							
				?>
			</div>
		<?php }?>
	</div>
</div>
