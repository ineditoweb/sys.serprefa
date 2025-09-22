<?php
session_start();
include('../cx/cx.php');
include('mcript.php');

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

date_default_timezone_set('America/Caracas'); 
mysqli_set_charset($conex,'utf8');

$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];

$nombreape=$_POST['nombre'].' '.$_POST['apellido'];

$email=$_POST['email'];
$contrasp=$encriptar($_POST['contras']);
$contras=$desencriptar($contrasp);

$tipocli=$_POST['tipocli'];

$fecha = date('Y-m-d');		
$hora = date('H:i:sA'); 


$result1 = mysqli_query($conex, "select cliente.id_cliente, cliente.cc_cliente, cliente.nom_cliente, cliente.ape_cliente, cliente.dir_cliente, cliente.ema_cliente FROM cliente where cliente.ema_cliente='$email'");
$camp1=mysqli_fetch_array($result1);

$resuluser = mysqli_num_rows($result1);
if($resuluser==1){

die(json_encode(array('creg' => 3)));

}else{

$bus_ult=mysqli_query($conex, "select * from cliente order by num_cliente desc");
$reg_ult=mysqli_fetch_array($bus_ult);
if (mysqli_num_rows($bus_ult)!=0){
	$numcliente=$reg_ult['num_cliente']+1;
} else {
	$numcliente='1';
}



$conex->query("INSERT INTO cliente VALUES('', '0', '$nombre', '$apellido', ' ', '$email', 'avatar.jpg', 'fondo.jpg', '$contras', '$fecha', '$hora', '0', '0', '7', '90', ' ', '$numcliente', '0','V','0',' ', '1')") or die(mysqli_error());

$bus_cli=mysqli_query($conex, "select * from cliente order by id_cliente desc");
$reg_cli=mysqli_fetch_array($bus_cli);
$idreg2=$reg_cli['id_cliente'];

if ($tipocli == '2') {
$conex->query("INSERT INTO compania VALUES('', '$idreg2', 'J', '0', ' ', '$nombreape', ' ', '7', '127', '0', '0', '$email', ' ', '1', '0', 'V', '0', '1', 'avatar.jpg')") or die(mysqli_error());
}


//BUSCAR EL ULTIMO REGISTRO***************************

$bus_reg=mysqli_query($conex, "select * from cliente order by id_cliente desc");
$reg_bus=mysqli_fetch_array($bus_reg);
$idcliente=$reg_bus['id_cliente'];

    require("../../../PHPMailer1/class.phpmailer.php");
    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->Host = "mail.em3cargo.com";
    $mail->Username = "info@em3cargo.com";
    $mail->Password = "Em98278/090?9Cargo";
    $mail->SMTPAuth = true;
    $mail->CharSet = "UTF-8";
    $mail->From = "info@em3cargo.com";
    $mail->FromName = "ACTIVAR REGISTRO DE CUENTA";
    $mail->IsHTML(true);
    $mail->Subject = "FELICIDADES!!!". " " .$_POST['nombre'];
    $mail->AltBody = $_POST['header']."\n\n".$_POST['body'];
    $mail->AddEmbeddedImage('logo.gif','my-logo');
    $mail->AddEmbeddedImage('bg.gif','my-bg');

	$mail->AddAddress('info@em3cargo.com','ACTIVAR REGISTRO DE CUENTA');
	$mail->AddAddress($_POST['email'],'ACTIVAR REGISTRO DE CUENTA');

    $mail->Body = "<html xmlns='http://www.w3.org/1999/xhtml'><head><meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' /><title>Em3Cargo ::. </title><style type='text/css'>body {	margin-left: 0px;	margin-top: 0px;	margin-right: 0px;	margin-bottom: 0px;}.style1 {	font-family: Calibri, Tahoma;	color: #858585;.style2 {font-family: Calibri, Tahoma; color: #000099; text-decoration:none; font-size: medium; }.style3 {color: #C32B68}</style></head><body><table width='700' border='0' align='center' cellpadding='0' cellspacing='0'>  <tr>    <td>&nbsp;</td>  </tr>  <tr>    <td>&nbsp;</td>  </tr>    <tr>    <td>&nbsp;</td>  </tr></table><table width='700' border='0' align='center' cellpadding='1' cellspacing='0' bgcolor='#E1E1E1'>  <tr>    <td><table width='700' border='0' align='center' cellpadding='0' cellspacing='0' bgcolor='#FAFAFA'>      <tr>        <td width='20'>&nbsp;</td>        <td width='658'>&nbsp;</td>        <td width='22'>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><img src='https://em3cargo.com/serven/assets/img/brand/blue.png' width='325' height='80' /></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><span class='style1'>FELICIDADES!!! ".$_POST['nombre']." </span></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td class='style1'>Para activar su cuenta, haga clic en este v&iacute;nculo.<br />          Al darle clic podra ingresar al sistema de <span class='style3'>info@servenlogistica.com</span> para comenzar a utilizar nuestro sitio web. </td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>       <td>&nbsp;</td>        <td class='style1'><a href='https://em3cargo.com/serven/web/activereg.php?re8wxp=".$idcliente."' class='style2'>ACTIVAR CUENTA</a></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><span class='style1'>Gracias</span></td>       <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td><span class='style1'>El equipo de <span class='style3'>info@em3cargo.com</span></span></td>        <td>&nbsp;</td>      </tr>      <tr>        <td>&nbsp;</td>        <td>&nbsp;</td>        <td>&nbsp;</td>      </tr>    </table></td>  </tr></table></body></html>";

    if(!$mail->Send()) {
		die(json_encode(array('creg' => 4)));
    } else {
		die(json_encode(array('creg' => 1)));	
    }
}

?>