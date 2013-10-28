<?php
/**
 * @version     3.0
 * @package     com_agendamentos
 * @copyright   Copyright (C) 2013. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 * @author      Lanwise <charleycesar@gmail.com> - http://www.lanwise.com.br
 */
// no direct access
defined('_JEXEC') or die;
?>
<script type="text/javascript">
    function deleteItem(item_id){
        if(confirm("<?php echo JText::_('COM_AGENDAMENTOS_DELETE_MESSAGE'); ?>")){
            document.getElementById('form-feriado-delete-' + item_id).submit();
        }
    }
</script>

<div class="items">
    <ul class="items_list">
<?php $show = false; ?>
        <?php foreach ($this->items as $item) : ?>

            
				<?php
						$show = true;
						?>
							<li><?php echo $item->nome_feriado; ?>
								<?php
									if(JFactory::getUser()->authorise('core.delete','com_agendamentos')):
									?>
										<a href="javascript:deleteItem(<?php echo $item->id; ?>);"><?php echo JText::_("COM_AGENDAMENTOS_DELETE_ITEM"); ?></a>
										<form id="form-feriado-delete-<?php echo $item->id; ?>" style="display:inline" action="<?php echo JRoute::_('index.php?option=com_agendamentos&task=feriado.remove'); ?>" method="post" class="form-validate" enctype="multipart/form-data">
											<input type="hidden" name="jform[id]" value="<?php echo $item->id; ?>" />
											<input type="hidden" name="jform[nome_feriado]" value="<?php echo $item->nome_feriado; ?>" />
											<input type="hidden" name="jform[dia_feriado]" value="<?php echo $item->dia_feriado; ?>" />
											<input type="hidden" name="jform[mes_feriado]" value="<?php echo $item->mes_feriado; ?>" />
											<input type="hidden" name="jform[created_by]" value="<?php echo $item->created_by; ?>" />
											<input type="hidden" name="option" value="com_agendamentos" />
											<input type="hidden" name="task" value="feriado.remove" />
											<?php echo JHtml::_('form.token'); ?>
										</form>
									<?php
									endif;
								?>
							</li>

<?php endforeach; ?>
        <?php
        if (!$show):
            echo JText::_('COM_AGENDAMENTOS_NO_ITEMS');
        endif;
        ?>
    </ul>
</div>
<?php if ($show): ?>
    <div class="pagination">
        <p class="counter">
            <?php echo $this->pagination->getPagesCounter(); ?>
        </p>
        <?php echo $this->pagination->getPagesLinks(); ?>
    </div>
<?php endif; ?>


									<?php if(JFactory::getUser()->authorise('core.create','com_agendamentos')): ?><a href="<?php echo JRoute::_('index.php?option=com_agendamentos&task=feriado.edit&id=0'); ?>"><?php echo JText::_("COM_AGENDAMENTOS_ADD_ITEM"); ?></a>
	<?php endif; ?>
