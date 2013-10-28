<?php
defined('_JEXEC') or die;
	$user =& JFactory::getUser();
	$db = JFactory::getDBO();
	$db->setQuery("SELECT * FROM wz21q_comprofiler WHERE user_id =".$user->id);
	$rows = $db->loadObject();
if(!$rows){

header('Location: http://waterways.com.br/area-do-morador.html');
}
?>
<h3>Ordens de serviço devem ser feitas exclusivamente por telefone.</h3><br />
<ul><li>Governança - ramal 1021</li>
<li>Manutenção em apartamentos - ramal 1022</li>
</ul>
<!--form action="/?option=com_agendamentos&view=espacos&layout=os" method="post">
			
				Pedido
					<div>
						<input type="radio" name="contact_subject" value="Servicos Gerais(OS)" checked="checked" />Serviços Gerais 
						<input type="radio" name="contact_subject" value="Governanca" />Governança
					</div>
				
			
			
					<div >Descrição:</div>
						<div>
							<textarea id="jform_contact_message" class="required" name="contact_message" rows="10" cols="50"></textarea>
						</div>
					
						<input type="submit" name="enviar" value="Enviar" />
					</div>
			</div>
</form-->
<?php
/*
	if(isset($_POST['enviar'])==1){



//$to = "assinaturaojb@batistas.com";
$to = "administracao@waterways.com.br";
$subject = $_POST['contact_subject'];


$message = "Nome: ".$user->name."\n";
		$message .= "E-mail: ".$user->email."\n";
		$message .= "Bloco: ".$rows->cb_bloco."\n";
		$message .= "Apartamento: ".$rows->cb_apartamento."\n";
		$message .= "Descricao: ".$_POST['contact_message']."\n";


			$mail = JFactory::getMailer();
			$mail->addRecipient($to);			
			#$mail->addRecipient('programador@lanwise.com.br');
			$mail->setSender(array('dev@lanwise.com.br','ADM'));
			$mail->setSubject('WaterWays'.': '.$subject);
			$mail->setBody($message);
			$sent = $mail->Send();

if ($sent) {
echo "<h2 style='color:green;'>Enviado com sucesso, aguarde nosso contato!</h2>";
} else {
echo "Ocorreu um erro, por favor contate o adminstrador !";
}



	}*/
?>

