<?php 
/*------------------------------------------------------------------------
# mod_jo_facebookgallery - JO Facebook Gallery for 1.6, 1.7, 2.5 Module
# -----------------------------------------------------------------------
# author: http://www.joomcore.com
# copyright Copyright (C) 2011 Joomcore.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomcore.com
# Technical Support:  Forum - http://www.joomcore.com/Support
-------------------------------------------------------------------------*/
defined('_JEXEC') or die('Restricted access'); 
JHtml::_('behavior.framework', true);

require_once JPATH_SITE.'/administrator/components/com_jofacebookgallery/helpers/jofacebookgallery.php';

$js_jquery=JUri::root()."modules/mod_jo_facebookgallery/js/jquery-1.6.1.min.js";
$js_easing=JUri::root()."modules/mod_jo_facebookgallery/js/jquery.easing.1.3.js";
$js_mousewheel=JUri::root()."modules/mod_jo_facebookgallery/js/jquery.mousewheel.js";
$js_grid=JUri::root()."modules/mod_jo_facebookgallery/js/jquery.gridnav.js";
$js_slimbox=JUri::root()."modules/mod_jo_facebookgallery/js/slimbox2.js";
?>
<?php 
if($params->get("loadjquery")==1){
?>
	<script type="text/javascript" src="<?php echo $js_jquery?>"></script>
<?php 
}
?>
<script type="text/javascript" src="<?php echo $js_easing?>"></script>
<script type="text/javascript" src="<?php echo $js_mousewheel?>"></script>
<script type="text/javascript" src="<?php echo $js_grid?>"></script>
<script type="text/javascript" src="<?php echo $js_slimbox?>"></script>
<?php
$thumbwidth = $params->get('thumbwidth');
$thumbheight = $params->get('thumbheight');
if($params->get('auto') == 1){
	$timeout = intval($params->get('timeout'));
}else{
	$timeout = "''";
}
$module_id = $module->id;
?>
<script type="text/javascript">
	var jo = jQuery.noConflict();
	jo(document).ready(function($){
		row = <?php echo intval($params->get("rows"))?>;
		imgonrow = <?php echo intval($params->get("imgonrow"))?>;
		
		height_li = $('#jofb_container<?php echo $module_id?> li').height();
		width_li = $('#jofb_container<?php echo $module_id?> li').width();
		
		height_mod = height_li * row;
		width_mod = width_li * imgonrow;
		
		$('#jofb_container<?php echo $module_id?>').css({height: height_mod+'px', width: width_mod+'px'});
		$('#jofb_container<?php echo $module_id?>').gridnav({		
			rows    : <?php echo intval($params->get("rows"))?>,
			type	: {
				mode		: '<?php echo $params->get("model")?>',
				speed		: <?php echo intval($params->get("speed"))?>,
				easing		: '',//<?php echo $params->get("easing")?>',
				factor      : 50,
				reverse     : false,
				timeout     : <?php echo $timeout?>					
			}
		});
	});
</script>

<div class="mod-jofacebookgallery <?php echo $params->get('moduleclass_sfx')?>">
	<div id="jofb_container<?php echo $module_id?>" class="jofb_container">
		<?php if($params->get('shownav')==1){?>
		<div class="jofb_nav">
			<span id="jofb_prev" class="jofb_prev">Previous</span>
			<span id="jofb_next" class="jofb_next">Next</span>
		</div>
		<?php }?>
		<div class="jofb_wrapper">
			<ul class="jofb_gallery">
				<?php
					$getsizethumb = $params->get('getsizethumb');									
					foreach($items AS $item){
					
						if($getsizethumb ==1 || $getsizethumb ==''){
							$photo_thumb = $item->picture;
						}else{
							$imgPath_n = str_replace('_s.jpg', '_n.jpg', $item->picture);
							$photo_thumb = str_replace(basename($imgPath_n), $getsizethumb.'/'.basename($imgPath_n), $imgPath_n);					
						}					
				?>
				<li>
					<p style="width:<?php echo $thumbwidth?>px; height:<?php echo $thumbheight?>px; display:block; overflow:hidden;">
						<a href="<?php echo $item->source?>" rel="lightbox[<?php echo $params->get('album_id')?>]">
							<img src="<?php echo $photo_thumb?>">
						</a>
					</p>	
				</li>
				<?php }?>
			</ul>
		</div>
	</div>
</div>


  