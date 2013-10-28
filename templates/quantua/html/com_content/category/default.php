<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_content
 *
 * @copyright   Copyright (C) 2005 - 2013 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT.'/helpers');

JHtml::_('behavior.caption');
?>
<style>
h2{
	font-size: 15px;
}
.item-page aside{
position:relative;
padding: 0;
}
.content-category{
	padding-top:0px;
}
#main .readmore a:link{
margin-right: -25px;
}
#main .readmore a:link,
#main .readmore a:visited,
#main a.readmore:link,
#main a.readmore:visited {
margin-top:-15px !important;
 }
</style>
<div class="category-list<?php echo $this->pageclass_sfx;?> item-page">

<?php
$this->subtemplatename = 'articles';
echo JLayoutHelper::render('joomla.content.category_default', $this);
?>

</div>
