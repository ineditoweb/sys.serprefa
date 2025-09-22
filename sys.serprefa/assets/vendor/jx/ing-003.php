<?php
session_start();
require ('../../../panel/phpqrcode/qrlib.php');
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


		$id_cliente = $_POST['idreg'];	
	
		if ($_POST['ccreg']=="") {
			$cc_cliente = "0";
		}else{
			$cc_cliente = $_POST['ccreg'];
		}	
		
		if ($_POST['nomreg']=="") {
			$nom_cliente = "";
		}else{
			$nom_cliente = $_POST['nomreg'];
		}	
		
		if ($_POST['apereg']=="") {
			$ape_cliente = "";
		}else{
			$ape_cliente = $_POST['apereg'];
		}					

		if ($_POST['dirreg']=="") {
			$dir_cliente = "";
		}else{
			$dir_cliente = $_POST['dirreg'];
		}					

		if ($_POST['emareg']=="") {
			$ema_cliente = "";
		}else{
			$ema_cliente = $_POST['emareg'];
		}					

		//$cla_cliente = $_POST['clareg'];
		//$num_cliente = $_POST['numreg'];

		if ($_POST['movreg']=="") {
			$mov_cliente = "";
		}else{
			$mov_cliente = $_POST['movreg'];
		}	
		
		if ($_POST['movreg2']=="") {
			$mov_cliente2 = "";
		}else{
			$mov_cliente2 = $_POST['movreg2'];
		}							

		if ($_POST['numpas']=="") {
			$numpas = "";
		}else{
			$numpas = $_POST['numpas'];
		}							

		if ($_POST['emareg2']=="") {
			$emareg2 = "";
		}else{
			$emareg2 = $_POST['emareg2'];
		}							
		
		$tcedula = $_POST['tcedula'];
		
		$tipdoc = $_POST['tipdoc'];		

		//$ava_cliente = $_POST['avareg'];
		//$ima_cliente = $_POST['imareg'];
		
		if ($_POST['obsgenerales']=="") {
			$obs_generales = "";
		}else{
			$obs_generales = $_POST['obsgenerales'];
		}			

		$id_estado = $_POST['iddesestado'];
		$id_municipio = $_POST['iddesmunicipio'];
		
		$archivox1 = $_POST['archivox1'];

	    $carpetaDestino="../../../panel/images/"; 
	    $target_path = $carpetaDestino. basename($_FILES['archivo']['name']);

		if ($target_path=="../../../panel/images/") {
			$ava_cliente = $archivox1;
		}else{
			$ava_cliente = basename($_FILES['archivo']['name']);
		}

		$fec_cliente = date('Y-m-d');
		
		$hor_cliente = date('H:i:sA'); 
		
//PRIMERA VALIDACION - EMAIL - CEDULA - PASAPORTE---

if ($_POST['tipdoc']==1) {//SI ES CEDULA

$result1 = mysqli_query($conex, "select cliente.id_cliente, cliente.cc_cliente, cliente.nom_cliente, cliente.ape_cliente, cliente.dir_cliente, cliente.ema_cliente FROM cliente where (cliente.ema_cliente='$ema_cliente' OR cliente.cc_cliente='$cc_cliente') AND cliente.est_cliente='1'");

$camp1=mysqli_fetch_array($result1);

if (mysqli_num_rows($result1)!=0){

echo '3';

//die(json_encode(array('creg' => 3)));

}//FINAL SI ES CEDULA

}

if ($_POST['tipdoc']==2) {//SI ES PASAPORTE

$result1 = mysqli_query($conex, "select cliente.id_cliente, cliente.cc_cliente, cliente.nom_cliente, cliente.ape_cliente, cliente.dir_cliente, cliente.ema_cliente FROM cliente where (cliente.ema_cliente='$ema_cliente' OR cliente.pas_cliente='$numpas') AND cliente.est_cliente='1'");

$camp1=mysqli_fetch_array($result1);

if (mysqli_num_rows($result1)!=0){

echo '3';

//die(json_encode(array('creg' => 3)));

}//FINAL SI ES PASAPORTE

}		

	$updateSQL = sprintf("UPDATE cliente SET cc_cliente = '$cc_cliente', nom_cliente = '$nom_cliente', ape_cliente = '$ape_cliente', dir_cliente = '$dir_cliente', ema_cliente = '$ema_cliente', ava_cliente = '$ava_cliente', est_cliente = '1', mov_cliente = '$mov_cliente', mov_cliente2 = '$mov_cliente2', obs_generales = '$obs_generales', id_estado = '$id_estado', id_municipio = '$id_municipio', tcedula = '$tcedula', pas_cliente = '$numpas', emas_cliente = '$emareg2', tipdoc = '$tipdoc' WHERE id_cliente = '$id_cliente'");
  $result1 = mysqli_query($conex, $updateSQL) or die(mysqli_error($conex));

		if ($target_path!="../../../panel/images/") {
			if(@move_uploaded_file($_FILES['archivo']['tmp_name'], $target_path)) {
			  $result = 1;
		   }
		}
				

//***************GENERAR CODIGO QR CLIENTE************

if (!empty($_POST['idreg'])) {

$dir = '../../../panel/temp/';

if(!file_exists($dir)) 
	mkdir($dir);
{
$cod=$_POST['idreg'];
$tam = '4';
$niv = 'H';
$filename = $dir.'qr'.$cod.'.png';
$marco=3;

QRcode::png('https://em3cargo.com/serven/web/serven/index.php?cod='.$cod,$filename,$niv,$tam,$marco);
//echo '<center><img src="'.$filename.'" class="card-img-top" /></center>';

}

}   
   
   sleep(1);		


if($result1==true)
{
  echo '1';
  //die(json_encode(array('creg' => 1)));
}

?>