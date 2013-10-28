<?php 
ini_set('display_errors',0);
	 $host = 'mysql14.lanwise.com.br';
	 $user = 'lanwise15';
	 $password = 'radiocbbbd01';
	 $db = 'lanwise15';
	

$con = mysql_connect($host,$user,$password) or die('nao conectei');
mysql_select_db($db,$con) or die('nao encontramos a base');
$quadra =$_GET['id'];
$total = cal_days_in_month(CAL_GREGORIAN, date('m'), date('Y'));
$campos = 'id, apartamento as apt, bloco, data_agendamento';
if($_GET['adminYes'] == 'AdministratorWater'){
$conditionsqd1 = '`id_espaco` ='.$quadra;
$conditionsqd2 = '`id_espaco` ='.$quadra;
}else{
$conditionsqd1 = 'cast(`data_agendamento` as DATE) = "'.date('Y-m-d').'" and `id_espaco` ='.$quadra;
$conditionsqd2 = '`data_agendamento` BETWEEN "'.date('Y-m-01 00:00:00').'" AND "'.date("Y-m-$total 23:59:59").'" and `id_espaco` ='.$quadra;
}
if($quadra ==1){
	$sql = 'SELECT '.$campos.' FROM `wz21q_marcahorario_agendamentos` WHERE '.$conditionsqd1;
}elseif($quadra ==2){
	$sql = 'SELECT '.$campos.' FROM `wz21q_marcahorario_agendamentos` WHERE '.$conditionsqd2;
}
#echo $sql;
/*$sql = "SELECT id, apartamento as apt, bloco, data_agendamento FROM wz21q_marcahorario_agendamentos where id_espaco=".$quadra;
*/
$setQuery = mysql_query($sql);
$array;

while($row = mysql_fetch_assoc($setQuery)){

$start = date("Y-m-d H:i:s", strtotime($row['data_agendamento']));
$end = date("Y-m-d H:i:s", strtotime('+1 hour', strtotime($row['data_agendamento'])));
if($_GET['adminYes'] == 'AdministratorWater'){
	$bloco = explode('-',$row['bloco']);
 	$ocupado = 'APT'.$row['apt'].' BL'.$bloco[0];
	$url = 'administrator/index.php?option=com_agendamentos&view=agendamento&layout=edit&id='.$row['id'];
}else{
	$ocupado = "Ocupado";
	$url = '';

}
$array[] = array('id'=>$row['id'],'title'=>$ocupado,'start'=>$start,'end'=>$end,'url'=>$url,'allDay'=>false); 

}
echo json_encode($array);


?>
