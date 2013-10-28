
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
//ini_set('display_errors',1);
#Quadra ID
$id = JRequest::getvar('id');
$user = JFactory::getUser();
if ( $user->get('guest') ) { //$user->get('guest') retorna '1' caso seja visitante
#echo JText::_('Você é um visitante!');
#Redirect com Joomla
$Redirect =& JFactory::getApplication();
$Redirect->redirect(JURI::root());
} else {
#está autenticado!
$id_user = $user->id;
$usuario = $user->username;
$nome = $user->name;
$groups = $user->groups;

if($user->groups[7] == 7 or $user->groups[8] == 8){
$adminYes = '&adminYes=AdministratorWater&';
}
$db = JFactory::getDBO();
$db->setQuery("SELECT * FROM wz21q_comprofiler WHERE user_id =".$id_user);
$rows = $db->loadObject();
#trazer dados da quadra
$db2 = JFactory::getDBO();
$db2->setQuery("SELECT * FROM wz21q_marcahorario_espacos WHERE id =".$id);
$rows2 = $db2->loadObject();
#trazer tipo de quadra
$db3 = JFactory::getDBO();
$db3->setQuery("SELECT * FROM wz21q_marcahorario_tipos_agendamentos WHERE id_tipo_agendamento =".$rows2->id_tipo_agendamento);
$rows3 = $db3->loadObject();
$bloco = $rows->cb_bloco;
$apartamento = $rows->cb_apartamento;

function diasemana($dia) {
	
	$diasemana = date("w", mktime(0,0,0,date('m'),$dia,date('Y')) );

	switch($diasemana) {
		case"0": $diasemana = "Domingo"; break;
		case"1": $diasemana = "Segunda"; break;
		case"2": $diasemana = "Terça";   break;
		case"3": $diasemana = "Quarta";  break;
		case"4": $diasemana = "Quinta";  break;
		case"5": $diasemana = "Sexta";   break;
		case"6": $diasemana = "Sábado";  break;
	}

	return "$diasemana";
}


function validateDate($date, $format = 'Y-m-d H:i:s')
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}
?>
<h3>Agendamentos de Horários [ <?php if($rows3->nome_tipo_agendamento){echo $rows3->nome_tipo_agendamento; };?> - <?php if($rows2->nome_espaco){echo $rows2->nome_espaco; };?> ]</h3>
<?php
/*echo "Quadra: ".$id."<br />";
echo "Tipo de agendamento: ".$rows3->nome_tipo_agendamento."<br />";
echo "Usuario: ".$usuario."<br />";
if($bloco)
echo "Bloco: ".$bloco."<br />";
if($apartamento)
echo "Apartamento: ".$apartamento."<br />";
*/

?>
<link href='fullcalendar-1.6.4/fullcalendar/fullcalendar.css' rel='stylesheet' />
<link href='fullcalendar-1.6.4/fullcalendar/fullcalendar.print.css' rel='stylesheet' media='print' />
<script src='fullcalendar-1.6.4/lib/jquery.min.js'></script>
<script src='fullcalendar-1.6.4/lib/jquery-ui.custom.min.js'></script>
<script src='fullcalendar-1.6.4/fullcalendar/fullcalendar.min.js'></script>
<script>

	$(document).ready(function() {



	
		$('#calendar').fullCalendar({
				buttonText: {
				month:'mês',
				week: 'semana',
				day:'dia',
				today:'hoje'
				},
			monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
			monthNamesShort:['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
			dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],			
			dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sab'],
			editable: false,
			
			header: {
				left: 'title',
				center: '',
				right: '<?php 
					if($adminYes){
					echo 'prev,next today month,agendaWeek,agendaDay';
					}else{
						if($id==2){

						echo 'prev,next, today month,agendaWeek,agendaDay';	
						}						
					}
			
				?>'
				
			},
			defaultView : '<?php 

						if($id==1){
							echo 'agendaDay';
						}else{
							echo 'month';	
						}						

			
				?>',
			timeFormat: 'H:mm{ - H:mm}',
			hiddenDays:[0,6],
			allDaySlot:false,
			minTime:'8:00am',
			maxTime:'10:00pm',
			events: "/json-events.php?id=<?echo $id.$adminYes;?>",
			
			eventDrop: function(event, delta) {
				alert(event.title + ' was moved ' + delta + ' days\n' +
					'(should probably update your database)');
			},
			
			loading: function(bool) {
				if (bool) $('#loading').show();
				else $('#loading').hide();
			}
			
		});
		
	});
</script>
<style>
.btnCustom{
    background: none repeat scroll 0% 0% rgb(23, 78, 128);
    border: 1px solid #000;
    color: #fff !important;
    cursor: pointer;
    
    margin: 10px;
    padding: 5px;
    
}
	body {
		margin-top: 40px;
		text-align: center;
		font-size: 14px;
		font-family: "Lucida Grande",Helvetica,Arial,Verdana,sans-serif;
		}
		
	#loading {
		position: absolute;
		top: 5px;
		right: 5px;
		}

	#calendar {
		width: 900px;
		margin: 0 auto;
		}
</style>



<div id='wrap'>


<div id='calendar'></div>


<div style='clear:both'></div>
</div>
<?php if($rows3->nome_tipo_agendamento == 'Diario'){

#Checar se o apartamento tem agendamento para a data atual se houver não pode haver formulario de marcação caso contrario exibe o formulario de marcação
$banco = JFactory::getDBO();
$banco->setQuery('SELECT * FROM `wz21q_marcahorario_agendamentos` WHERE `apartamento` = '.$apartamento.' and `id_espaco` = '.$id.' and `bloco` = "'.$bloco.'" and cast(`data_agendamento` as DATE) = "'.date('Y-m-d').'"');
$is_marcado = $banco->loadObject();
#Buscar Agendamentos
$banco2 = JFactory::getDBO();
$banco2->setQuery('SELECT * FROM `wz21q_marcahorario_agendamentos` WHERE cast(`data_agendamento` as DATE) = "'.date('Y-m-d').'" and `id_espaco` ='.$id.'');
$horarios_ocupados = $banco2->loadObjectList();
//var_dump($horarios_ocupados);
if($is_marcado->data_agendamento){
echo "<br />Horário marcado dia ".date("d/m/Y", strtotime("$is_marcado->data_agendamento"))." às ".date("H:i:s", strtotime("$is_marcado->data_agendamento"))."<br />";

}else{
#só pode existir se houver algum horario ocupado
if($horarios_ocupados){
foreach($horarios_ocupados as $horarios_ocupado){
#Monto o array com horarios indisponiveis
$option["$horarios_ocupado->data_agendamento"] = $horarios_ocupado;
}#[x]Fim do foreach
}#[x]Fim do se houver horarios ocupados
?>
<h3>
Horários disponiveis </h3>
<form method="post" name="marcar_id" action="<?php $_SERVER['PHP_SELF'];?>">
	<table>
		<tr>
			<td>
				<select name="hora">
						<?php
#For com todos os horarios para gerar as options
for($i=8;$i<=21;$i++){
#defino que se i for menor que 10 tenho que colocar o 0 na frente ex. 01 02 03
$i = str_pad($i,2,"0",STR_PAD_LEFT);
#Verifico se já existe alguma data ocupada se não houver gera a option com os horarios disponiveis
if(!$option[date("Y-m-d $i:00:00")]){
$as = $i+1;
echo "<option value='".date('Y-m-d '.$i.':00:00')."'>$i:00 às ".str_pad($as,2,"0",STR_PAD_LEFT).":00</option>";
}
}#[x]For

?>

				</select>
		</td>
			<td>
				<input type="submit" name="enviar" class="btnCustom" value="Marcar" />
			</td>
		</tr>
	</table>
</form> 

<?php
if(isset($_POST['enviar'])==1){
$exe = JFactory::getDBO();
$hora = $_POST['hora'];

if(!$option["$hora"]){
$sql = "INSERT INTO `wz21q_marcahorario_agendamentos`(`user_id`, `apartamento`, `bloco`, `data_agendamento`, `id_espaco`) VALUES ($id_user,'$apartamento','$bloco','$hora',$id)";
if(validateDate($_POST['hora'])){
#echo 'eh uma data valida';
$exe->setQuery($sql);
$exe->query();
$page = $_SERVER['PHP_SELF'];
//echo "Agendamento realizado com sucesso.";
header("Location: ?option=com_agendamentos&view=espacos&layout=quadras&id=$id");
}


}else{echo "Esse Horario já está agendado!";}
}#[x]Fim do clicar botao
}#[x]Pode Parcar
}#[x]Fim marcacao Diaria
if($rows3->nome_tipo_agendamento == 'Mensal'){
################################################# MENSAL #######################################################3
#pegar total de dias no mes
?>
	<script type="text/javascript">
		$(document).ready( function() {
			$(":input").click(function(){
				var NumeroMaximo = 2;
				if ($('#one').find(':input').filter(':checked').size() > NumeroMaximo){
					alert('nao pode selecionar mais de 2 dias por semana');
					return false;
				}
				if ($('#semana').find(':input').filter(':checked').size() > NumeroMaximo){
					alert('nao pode selecionar mais de 2 dias por semana');
					return false;
				}
				if ($('#semana1').find(':input').filter(':checked').size() > NumeroMaximo){
					alert('nao pode selecionar mais de 2 dias por semana');
					return false;
 				}
				if ($('#semana2').find(':input').filter(':checked').size() > NumeroMaximo){
					alert('nao pode selecionar mais de 2 dias por semana');
					return false;
				}
				if ($('#semana3').find(':input').filter(':checked').size() > NumeroMaximo){
					alert('nao pode selecionar mais de 2 dias por semana');
					return false;
				}
			});
 		});
	</script>
<form name="Quadra_mes" action="<?php echo $_SERVER['SELF'];?>" method="post">
	<?php
$semanas =1;
#Procuro Horarios ocupados
$BuscaHorario = JFactory::getDBO();
$BuscaHorario->setQuery('SELECT * FROM `wz21q_marcahorario_agendamentos` WHERE `id_espaco` = '.$id);
$Hmarcados = $BuscaHorario->loadObjectList();
#Buscar Feriados
$BuscaFeriado = JFactory::getDBO();
$BuscaFeriado->setQuery('SELECT * FROM `wz21q_marcahorario_feriados` WHERE `mes_feriado` = "'.date("m").'"');
$Feriados = $BuscaFeriado->loadObjectList();
	foreach($Feriados as $Feriado){
	 $dia_feriado[$Feriado->dia_feriado] = $Feriado->dia_feriado;
		}
#só pode existir se houver algum horario ocupado
if($Hmarcados){
foreach($Hmarcados as $Hmarcados_ocupado){
#Monto o array com horarios indisponiveis

$option["$Hmarcados_ocupado->data_agendamento"] = 1;
if($Hmarcados_ocupado->apartamento == $apartamento){

$diasMarcadosProprio[date("d", strtotime($Hmarcados_ocupado->data_agendamento))] = date("d", strtotime($diasMarcadosProprio["$apartamento"]));
$option['proprio'] = true;
$datasMarcadasProprio[]['Datas'] = $Hmarcados_ocupado->data_agendamento;
$dias_marcados = count($diasMarcadosProprio);
$datasMarcadas["$Hmarcados_ocupado->data_agendamento"] = $Hmarcados_ocupado->data_agendamento;
	}
}#[x]Fim do foreach
}#[x]Fim do se houver horarios ocupados
#pego todos os dias do mes
		$total = cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'));
		$dia_atual_mes = date('d');

		echo "<div id='master' style='width:900px;margin:10px;'>";
		echo "<div id='one' style='float:left;border:#000 1px solid;padding:5px;width:200px;margin:5px 5px 5px 5px;'>";
		for($j=$dia_atual_mes;$j<=$total;$j++){
			$j = str_pad($j,2,"0",STR_PAD_LEFT);
			if(diasemana($j) == 'Domingo' or diasemana($j) == 'Sábado' or isset($dia_feriado[$j])){
				#echo "<br><font color='red'>Dia da semana: $j " .diasemana($j)."</font><br>";
			}else{
			
				
				//echo "<br><font color='green'>Dia da semana: $j " .diasemana($j)."</font><br>";
				if($count){$count = $count +1;}else{$count = 1;}
				//if($count % 5){
				if(diasemana($j) != 'Sexta'){
	?>
<input type='checkbox' name='data[<?php echo $j; ?>]' <?php if($diasMarcadosProprio[$j]){echo "checked disabled";}  ?>> 

	<?php
		echo $j.'/'.date('m/Y').' (' .diasemana($j).')';
	?>
<select name="hora[<?php echo $j;?>]" <?php if($diasMarcadosProprio[$j]){echo 'disabled';}?>>
	<?php
		#For com todos os horarios para gerar as options
		for($i=8;$i<=21;$i++){
			#defino que se i for menor que 10 tenho que colocar o 0 na frente ex. 01 02 03
			$i = str_pad($i,2,"0",STR_PAD_LEFT);
#var_dump($option);	
			#Verifico se já existe alguma data ocupada se não houver gera a option com os horarios disponiveis
			if(!$option[date("Y-m-$j $i:00:00")]){
				$as = $i+1;
				echo "<option value='".date('Y-m-'.$j.' '.$i.':00:00')."'>$i:00 às ".str_pad($as,2,"0",STR_PAD_LEFT).":00</option>";
			}elseif($datasMarcadas[date("Y-m-$j $i:00:00")]){
				$as = $i+1;
				echo "<option value='".date('Y-m-'.$j.' '.$i.':00:00')."' selected>$i:00 às ".str_pad($as,2,"0",STR_PAD_LEFT).":00</option>";			
			}
		}#[x]For

	?>
</select>
<br/>
	<?php
		//echo "$count";
		}else{	//echo $j;
			if($j>25){
				$style = 'clear:both;';
			}else{
				$style = 'float:left;';
			}
			if($j>6 and $j <14){
				$id_div = 'two';
			}elseif($j>13 and $j <21){
				$id_div = 'three';
			}elseif($j>20 and $j <26){
				$id_div = 'four';
			}elseif($j>26){
				$id_div = 'five';
			}
	?>
<input type='checkbox' name='data[<?php echo $j; ?>]' <?php if($diasMarcadosProprio[$j]){echo 'checked disabled';}?>>
	<?php
		echo $j.'/'.date('m/Y').' ('.diasemana($j).')<br/>';
	?>
<select name="hora[<?php echo $j;?>]" <?php if($diasMarcadosProprio[$j]){echo 'disabled';}?>>
	<?php
		#For com todos os horarios para gerar as options
		for($i=8;$i<=21;$i++){
			#defino que se i for menor que 10 tenho que colocar o 0 na frente ex. 01 02 03
			$i = str_pad($i,2,"0",STR_PAD_LEFT);
			#Verifico se já existe alguma data ocupada se não houver gera a option com os horarios disponiveis
			if(!$option[date("Y-m-$j $i:00:00")]){
				$as = $i+1;
				echo "<option value='".date('Y-m-'.$j.' '.$i.':00:00')."'>$i:00 às ".str_pad($as,2,"0",STR_PAD_LEFT).":00</option>";
			}elseif($datasMarcadas[date("Y-m-$j $i:00:00")]){
				$as = $i+1;
				echo "<option value='".date('Y-m-'.$j.' '.$i.':00:00')."' selected>$i:00 às ".str_pad($as,2,"0",STR_PAD_LEFT).":00</option>";			
			}
		}#[x]For
	?>
</select>
<br/>
	<?php	$semanas = $semanas + 1;
		echo '</div><div id="semana'.$o++.'" style="'.$style.'border:#000 1px solid;padding:5px;width:200px;margin:5px 5px 5px 5px;">';
		}
		}
		}#[x]Fim do for
		echo '</div>';
		echo '</div>';
		#echo "Mes".date('m')." e tem $total de dias no mes";
	?>
<div style="clear:both;">
<?php
$dias_possivel = $semanas*2;

if($dias_possivel == $dias_marcados){
	echo '<style>#master{display:none;}</style>';
echo "Horários Marcados:<br />";	
	foreach($datasMarcadasProprio as $key2=>$value2){

			$Data = $value2['Datas'];
			echo "Dia ".date("d/m/Y", strtotime("$Data"))." às ".date("H:i:s", strtotime("$Data"))."<br />";
		}
}else{
echo '<input type="submit" class="btnCustom" value="Marcar Mensal" name="mmensal" />';
}
/*
if($semanas == 5){ 
	if($dias_marcados==10){
		echo '<style>#master{display:none;}</style>';
echo "Horários Marcados:<br />";	
	foreach($datasMarcadasProprio as $key2=>$value2){

			$Data = $value2['Datas'];
			echo "Dia ".date("d/m/Y", strtotime("$Data"))." às ".date("H:i:s", strtotime("$Data"))."<br />";
		}
	}else{
echo '<input type="submit" class="btnCustom" value="Marcar Mensal" name="mmensal" />';
}
}elseif($semanas == 4){
	if($dias_marcados==8){
		echo '<style>#master{display:none;}</style>';
echo "Horários Marcados:<br />";
		foreach($datasMarcadasProprio as $key2=>$value2){
			$Data = $value2['Datas'];
			echo "Dia ".date("d/m/Y", strtotime("$Data"))." às ".date("H:i:s", strtotime("$Data"))."<br />";
		}
	}else{
echo '<input type="submit" class="btnCustom" value="Marcar Mensal" name="mmensal" />';
}
}*/
?>
</div>
</form>
	<?php
		#fazer a logica do marcar mensal
		if(isset($_POST['mmensal'])==1){
			$exec =& JFactory::getDBO();
			#$sql;
			foreach($_POST['data'] as $key => $marca ){
				$horarios = $_POST['hora'][$key];

				if(validateDate($horarios)){
					$sql = "INSERT INTO `wz21q_marcahorario_agendamentos`(`user_id`, `apartamento`, `bloco`, `data_agendamento`, `id_espaco`) VALUES ($id_user,'$apartamento','$bloco','$horarios',$id);";
			$exec->setQuery($sql);
			$exec->query();
			unset($sql);
				}
			}
			
			$page = $_SERVER['PHP_SELF'];
			header("Location: ?option=com_agendamentos&view=espacos&layout=quadras&id=$id");
		}#[x]fim do isset POST	
		}
	?>

<div><br />
<a href="?option=com_agendamentos&view=espacos" class="btnCustom">Voltar</a>
</div>
	<?php
		}
	?>
