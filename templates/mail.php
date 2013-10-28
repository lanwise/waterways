<?php
//if(isset($_POST['enviar'])==1){
	var_dump($_POST);
$subject = $_POST['contact_subject'];
$message = "Nome: ".$_POST['contact_name']."<br/>";
$message .= "E-mail: ".$_POST['contact_email']."<br/>";
$message .= "Bloco: ".$_POST['contact_bloco']."<br/>";
$message .= "Apartamento: ".$_POST['contact_apt']."<br/>";
$message .= "Descricao: ".$_POST['contact_message']."<br/>";
$envio = mail('charleycesar@gmail.com', $subject."teste" , $message."teste");
if($envio){
echo "<font color='green'><b>Solicitação enviada com sucesso aguarde o contato...</b></font>";
}else{
echo "<font color='red'><b>Falha ao enviar, tente novamente mais tarde.</b></font>";
}
//}
?>
