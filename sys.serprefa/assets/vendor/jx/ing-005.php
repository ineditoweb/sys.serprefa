<?php
session_start();
include('../cx/cx.php');

header('Content-Type: text/html; charset=UTF-8');

	if (!isset($_SESSION['idusu'])){
		$_SESSION['idusu'] = ''; 
	}	
	if (!isset($_SESSION['usuar'])){
		$_SESSION['usuar'] = ''; 
	}	
	if (!isset($_SESSION['ema_usu'])){
		$_SESSION['ema_usu'] = ''; 
	}		
	if (!isset($_SESSION['tipusuar'])){
		$_SESSION['tipusuar'] = ''; 
	} 
	
//$dato_encriptado = $encriptar($dato);
//$dato_desencriptado = $desencriptar($dato_encriptado);

mysqli_set_charset($conex,'utf8');

$email=$_POST['email'];

$fecha = date('Y-m-d');		
$hora = date('H:i:sA'); 

$result1 = mysqli_query($conex, "select cliente.id_cliente, cliente.cc_cliente, cliente.nom_cliente, cliente.cla_cliente, cliente.ape_cliente, cliente.dir_cliente, cliente.ema_cliente FROM cliente where cliente.ema_cliente='$email'");

$camp1=mysqli_fetch_array($result1);
$clacliente=$camp1['cla_cliente'];
$nombre=$camp1['nom_cliente']." ".$camp1['ape_cliente'];

if (mysqli_num_rows($result1)==0){

die(json_encode(array('creg' => 3)));

}else{


    require("PHPMailer1/class.phpmailer.php");
    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->Host = "mail.em3cargo.com";
    $mail->Username = "info@em3cargo.com";
    $mail->Password = "Em98278/090?9Cargo";
    $mail->SMTPAuth = true;
    $mail->CharSet = "UTF-8";
    $mail->From = "info@em3cargo.com";
    $mail->FromName = "RECORDAR CLAVE DE LA CUENTA";
    $mail->IsHTML(true);
	$mail->Subject = "TU CLAVE DE LA CUENTA!!!". " " .$nombre;
    $mail->AltBody = $_POST['header']."\n\n".$_POST['body'];
    $mail->AddEmbeddedImage('logo.gif','my-logo');
    $mail->AddEmbeddedImage('bg.gif','my-bg');

	$mail->AddAddress('info@em3cargo.com','RECORDAR CLAVE DE LA CUENTA');
	$mail->AddAddress($_POST['email'],'RECORDAR CLAVE DE LA CUENTA');

    $mail->Body = "<html xmlns='http://www.w3.org/1999/xhtml'><head><meta http-equiv='Content-Type' content='text/html; charset=	iso-8859-1' /><title>Em3Cargo ::. </title><style type='text/css'>body {	margin-left: 0px;	margin-top: 0px;	margin-right: 0px;	margin-bottom: 0px;}.style1 {	font-family: Calibri, Tahoma;	color: #858585;.style2 {font-family: Calibri, Tahoma; color: #000099; text-decoration:none; font-size: medium; }.style3 {color: #C32B68}</style></head><body><table width='700' border='0' align='center' cellpadding='0' cellspacing='0'>  <tr>    <td>&nbsp;</td>  </tr>  <tr>    <td>&nbsp;</td>  </tr>    <tr>    <td>&nbsp;</td>  </tr></table><table width='700' border='0' align='center' cellpadding='1' cellspacing='0' bgcolor='#E1E1E1'>  <tr>    <td><table width='700' border='0' align='center' cellpadding='0' cellspacing='0' bgcolor='#FAFAFA'>      <tr>        <td width='20'>&nbsp;</td>        <td width='658'>&nbsp;</td>        <td width='22'>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><img src='https://em3cargo.com/serven/assets/img/brand/blue.png' width='325' height='80' /></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><span class='style1'>RECORDAR CONTRASEÑA DE LA CUENTA!!! ".$nombre." </span></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td class='style1'>Su contraseña del registro de la cuenta es: ".$clacliente."<br />          Recuerde que podrá realizar cambios en su Perfil del Cliente </td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr> <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><span class='style1'>Gracias</span></td>       <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><span class='style1'>El equipo de <span class='style3'>info@servenlogistica.com</span></span></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>    </table></td>  </tr></table></body></html>";


    if(!$mail->Send()) {
		die(json_encode(array('creg' => 4)));
    } else {
		die(json_encode(array('creg' => 1)));	
    }	
}
?>