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

defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT.'/helpers/html');
JHtml::_('behavior.tooltip');
JHtml::_('behavior.modal');
JHtml::_('behavior.multiselect');

$user		= JFactory::getUser();
$userId		= $user->get('id');
$listOrder	= $this->escape($this->state->get('list.ordering'));
$listDirn	= $this->escape($this->state->get('list.direction'));
$canOrder	= $user->authorise('core.edit.state', 'com_jofacebookgallery');
$saveOrder	= $listOrder == 'a.ordering';
$albums_id = JRequest::getVar('albums_id');
if ($saveOrder)
{
	$saveOrderingUrl = 'index.php?option=com_jofacebookgallery&task=photos.saveOrderAjax&tmpl=component';
	JHtml::_('sortablelist.sortable', 'photoList', 'adminForm', strtolower($listDirn), $saveOrderingUrl);
}
$sortFields = $this->getSortFields();
?>
<script type="text/javascript">
	Joomla.orderTable = function() {
		table = document.getElementById("sortTable");
		direction = document.getElementById("directionTable");
		order = table.options[table.selectedIndex].value;
		if (order != '<?php echo $listOrder; ?>') {
			dirn = 'asc';
		} else {
			dirn = direction.options[direction.selectedIndex].value;
		}
		Joomla.tableOrdering(order, dirn, '');
	}
</script>
<form action="" method="post" name="adminForm" id="adminForm" style="width:700px; float: left;">
	<div id="filter-bar" class="btn-toolbar">

		<div class="btn-group pull-right hidden-phone">
			<label for="limit" class="element-invisible"><?php echo JText::_('JFIELD_PLG_SEARCH_SEARCHLIMIT_DESC');?></label>
			<?php echo $this->pagination->getLimitBox(); ?>
		</div>
		<div class="btn-group pull-right hidden-phone">
			<label for="directionTable" class="element-invisible"><?php echo JText::_('JFIELD_ORDERING_DESC');?></label>
			<select name="directionTable" id="directionTable" class="input-medium" onchange="Joomla.orderTable()">
				<option value=""><?php echo JText::_('JFIELD_ORDERING_DESC');?></option>
				<option value="asc" <?php if ($listDirn == 'asc') echo 'selected="selected"'; ?>><?php echo JText::_('JGLOBAL_ORDER_ASCENDING');?></option>
				<option value="desc" <?php if ($listDirn == 'desc') echo 'selected="selected"'; ?>><?php echo JText::_('JGLOBAL_ORDER_DESCENDING');?></option>
			</select>
		</div>
		<div class="btn-group pull-right">
			<label for="sortTable" class="element-invisible"><?php echo JText::_('JGLOBAL_SORT_BY');?></label>
			<select name="sortTable" id="sortTable" class="input-medium" onchange="Joomla.orderTable()">
				<option value=""><?php echo JText::_('JGLOBAL_SORT_BY');?></option>
				<?php echo JHtml::_('select.options', $sortFields, 'value', 'text', $listOrder);?>
			</select>
		</div>
	</div>
	<div class="clearfix"> </div>
	<table class="table table-striped" id="photoList">
		<thead>
			<tr>
				<th width="1%" class="nowrap center hidden-phone">
					<?php echo JHtml::_('grid.sort', '<i class="icon-menu-2"></i>', 'a.ordering', $listDirn, $listOrder, null, 'asc', 'JGRID_HEADING_ORDERING'); ?>
				</th>
				<th width="1%" class="hidden-phone">
					<input type="checkbox" name="checkall-toggle" value="" title="<?php echo JText::_('JGLOBAL_CHECK_ALL'); ?>" onclick="Joomla.checkAll(this)" />
				</th>
				<th>
					<?php echo JHtml::_('grid.sort', 'COM_JOFACEBOOKGALLERY_PHOTO', 'a.id', $listDirn, $listOrder); ?>
				</th>
				<th width="1%" class="nowrap hidden-phone">
					<?php echo JHtml::_('grid.sort', 'COM_JOFACEBOOKGALLERY_PUBLISHED', 'a.state', $listDirn, $listOrder); ?>
				</th>
				<th width="1%" class="nowrap hidden-phone">
					<?php echo JHtml::_('grid.sort', 'COM_JOFACEBOOKGALLERY_CREATED', 'a.created', $listDirn, $listOrder); ?>
				</th>
				<th width="1%" class="nowrap center hidden-phone">
					<?php echo JHtml::_('grid.sort', 'JGRID_HEADING_ID', 'a.id', $listDirn, $listOrder); ?>
				</th>
			</tr>
		</thead>
		<tfoot>
			<tr>
				<td colspan="10">
					<?php echo $this->pagination->getListFooter(); ?>
				</td>
			</tr>
		</tfoot>
		<tbody>
		<?php foreach ($this->items as $i => $item) :
			$ordering   = ($listOrder == 'a.ordering');
			$canCreate  = $user->authorise('core.create',     'com_jofacebookgallery');
			$canEdit    = $user->authorise('core.edit',       'com_jofacebookgallery');
			$canCheckin = $user->authorise('core.manage',     'com_checkin');
			$canChange  = $user->authorise('core.edit.state', 'com_jofacebookgallery');
			$link_delete = JRoute::_('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$albums_id.'&task=photos.trash&cid[]='.$item->id);	
			$link_cover = JRoute::_('index.php?option=com_jofacebookgallery&view=photos&albums_id='.$albums_id.'&task=photos.cover&id='.$item->id);	
			?>
			<tr class="row<?php echo $i % 2; ?>" sortable-group-id="1">
				<td class="order nowrap center hidden-phone">
				<?php if ($canChange) :
					$disableClassName = '';
					$disabledLabel	  = '';
					if (!$saveOrder) :
						$disabledLabel    = JText::_('JORDERINGDISABLED');
						$disableClassName = 'inactive tip-top';
					endif; ?>
					<span class="sortable-handler <?php echo $disableClassName?>" title="<?php echo $disabledLabel?>" rel="tooltip">
						<i class="icon-menu"></i>
					</span>
					<input type="text" style="display:none"  name="order[]" size="5" value="<?php echo $item->ordering;?>" class="width-20 text-area-order " />
				<?php else : ?>
					<span class="sortable-handler inactive" >
						<i class="icon-menu"></i>
					</span>
				<?php endif; ?>
				</td>
				<td class="center hidden-phone">
					<?php echo JHtml::_('grid.id', $i, $item->id); ?>
				</td>
				<td>
				<a style="float: left; margin-right: 10px;" rel="{handler: 'iframe', size: {x: 800, y: 550}}" href="<?php echo $item->source?>" title="Popup Photo" class="modal">
					<img src="<?php echo $item->picture?>">
				</a>
				<?php echo $item->name?></td>			
			<td align="center">
				<p><a class="btn btn-micro active" title="Cover" href="<?php echo $link_cover?>"><img alt="" src="components/com_jofacebookgallery/assets/images/<?php echo ($this->album_info[0]->cover_photo == $item->id) ? 'icon-16-cover' : 'icon-16-nocover' ?>.png"></a></p>				
				<p><a class="btn btn-micro active" title="Edit" href="javascript:void(0)" onclick="document.getElementById('postfb').style.display='none';document.getElementById('jophoto').src = '<?php echo $item->picture;?>';document.getElementById('name').value = '<?php echo $item->name;?>';document.getElementById('id').value = '<?php echo $item->id;?>'; document.getElementById('filename').value = '<?php echo $item->filename;?>';"><img alt="" src="components/com_jofacebookgallery/assets/images/icon-16-edit.png"></a></p>				
				<p><?php echo JHtml::_('jgrid.published', $item->state, $i, 'photos.', $canChange, 'cb', '', ''); ?></p>				
				<p><a class="btn btn-micro active" title="Delete" href="<?php echo $link_delete?>"><img alt="" src="components/com_jofacebookgallery/assets/images/icon-16-delete.gif"></a></p>				
			</td>
				<td class="small nowrap hidden-phone">
					<?php echo $this->escape($item->created); ?>
				</td>
				<td class="center hidden-phone">
					<?php echo (int) $item->id; ?>
				</td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<input type="hidden" name="task" value="" />
	<input type="hidden" name="boxchecked" value="0" />
	<input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>" />
	<input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>" />
	<?php echo JHtml::_('form.token'); ?>
</form>

<?php 
$fbpage= explode('|', $this->album_info[0]->fbpage);
?>

<form action="" method="post" method="post" style="float: left; border: 1px solid #cccccc; padding: 10px; margin: 80px 0px 0px 30px;" enctype="multipart/form-data">
	<fieldset>
		<table style="float: right;">
			<tr>
				<td nowrap="nowrap">
					<?php if($fbpage[2] !=''){?>
						<img src="http://graph.facebook.com/<?php echo $fbpage[2]?>/picture">
					<?php }?>	
				</td>
			</tr>
		</table>
	</fieldset>	
	<div class="col100">
		<div>
			<fieldset class="adminform">
				<h4><?php echo JText::_("COM_JOFACEBOOKGALLERY_NEW_AND_EDIT_PHOTO")?></h4>			
						<div class="control-group">
							<div class="control-label"><label title="" class="hasTip required" for="jform_name"><?php echo JText::_("COM_JOFACEBOOKGALLERY_NAME")?><span class="star">&nbsp;*</span></label></div>
							<div class="controls"><input type="text" size="40" class="inputbox required" value="" id="name" name="name" >	</div>
						</div>
						<div class="control-group">
							<div class="controls"><img src="" id="jophoto"></div>
						</div>
						<div class="control-group">
							<div class="control-label"><label title="" class="hasTip required" for="jform_name"><?php echo JText::_("COM_JOFACEBOOKGALLERY_FILENAME")?></label></div>
							<div class="controls"><input id="source" name="source" type="file" size="24"></div>
						</div>
						<?php if($this->album_info[0]->fb_album_id !='' && $fbpage != '') {?>
							<div class="control-group" id="postfb">
								<div class="control-label"><label title="" class="hasTip required" for="jform_name"><?php echo JText::_("COM_JOFACEBOOKGALLERY_POSTFACEBOOK")?></label></div>
								<div class="controls"><?php echo JHTML::_('select.booleanlist', 'postfacebook', '', '') ?></div>
							</div>
						<?php }?>	
						<div class="control-group">
							<div class="control-label"><input type="submit" name="uploadphoto" value="Continue &rarr;"><input type="reset" value="Reset!" onclick="document.getElementById('jophoto').src='';document.getElementById('postfb').style.display='inline';document.getElementById('name').value='';document.getElementById('id').value='';"></div>
						</div>		
				
			</fieldset>
		</div>
	</div>		
	<div>
		<input type="hidden" name="task" value="photos.uploadphoto"/>
		<input type="hidden" name="boxchecked" value="0" />
		<input type="hidden" name="id" id="id" value=""/>
		<input type="hidden" name="filename" id="filename" value=""/>
		<input type="hidden" name="fb_album_id" id="fb_album_id" value="<?php echo $this->album_info[0]->fb_album_id?>"/>
		<input type="hidden" name="fb_accesstoken" id="fb_accesstoken" value="<?php echo $fbpage[3]?>"/>
		<?php echo JHtml::_('form.token'); ?>
	</div>	
</form>