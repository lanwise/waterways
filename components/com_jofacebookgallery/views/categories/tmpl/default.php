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
$cat_showtitle = SettingsHelper::get('cat_showtitle');	
$cat_showdate = SettingsHelper::get('cat_showdate');	
$cat_enable_comment = SettingsHelper::get('cat_enable_comment');	
$cat_socialshare = SettingsHelper::get('cat_socialshare');
$item_id = JRequest::getVar('Itemid');
$menu = &Jsite::getMenu();
$menuname = $menu->getActive()->title;
?>
<div id="jofacebookgallery" class="jo-facebookgallery">
	
	    <div class="jofacebookgallery-title jofacebookgallery-title-album">
	    	<h1><?php echo $menuname;?></h1>	    	
			<?php if($cat_socialshare ==1){?>
		    	<div class="jofacebookgallery-share jofacebookgallery-share-album">
			    	<?php
						include_once JPATH_COMPONENT.'/views/comments/socialshare.php';
					?>
			    </div>
		    <?php }?>
		</div>    
     
	<div class="jo-facebookimages">
		<table id="jo-album-list">
			<tr>
			<?php 
				$tableWidth = 100/SettingsHelper::get('cat_column');
				$catWidth = SettingsHelper::get('cat_thumbwidth');				
				$catHeight = SettingsHelper::get('cat_thumbheight');				
				foreach ($this->categories as $index => $category){
								
				$link = JRoute::_('index.php?option=com_jofacebookgallery&view=category&id='.$category->id.'&Itemid='.$item_id);	
				?>
					<td valign="top" width="<?php echo $tableWidth ?>%">
						<div style="width:<?php echo $catWidth+20 ?>px;" class="jofacebookgallery-item">
							<div class="jofacebookgallery-image" id="jofacebookgallery-image-52">			
								<div style="width:<?php echo $catWidth+20 ?>px;" class="jofacebookgallery-image-wrapper">			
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
													<p style="background-image:none; margin:0px; width:<?php echo $catWidth?>px; height:<?php echo $catHeight?>px; display:block; overflow:hidden;">
														<a href="<?php echo $link?>">
															<?php if($category->cover_photo !=''){?>
																<span style="width:<?php echo $catWidth?>px; height:<?php echo $catHeight?>px; display:block; background: url(<?php echo $category->cover_photo?>) no-repeat;"></span>
															<?php }else{?>	
																<?php echo $category->name;?>
															<?php }?>	
														</a>
													</p>														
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
										<?php if($cat_showtitle ==1){?>		
									    <div class="jofacebookgallery-name">
											<a href="<?php echo $link?>"><?php echo $category->name?></a>
									    </div>
									    <?php }?>
									    <?php if($cat_showdate ==1){?>	
										<div class="jofacebookgallery-date"><?php echo date('F d, Y', strtotime($category->created))?></div>		
									    <?php }?>		
								</div>
							</div>
						</div>
					  </td>
					<?php if (($index + 1) % SettingsHelper::get('cat_column') == 0): ?>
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
		<?php if($cat_enable_comment == 1){?>
			<div class="jofacebookgallery-comments jofacebookgallery-comments-album">
				<?php				
					include_once JPATH_COMPONENT.'/views/comments/commenturl.php' ;							
				?>
			</div>
		<?php }?>	
	</div>	
</div>	
