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

		$estjuridico = $_POST['estjuridico'];
		$id_cliente = $_POST['idreg2'];
		$idcompania = $_POST['idcompania'];
		$tdocumento = $_POST['tdocumento'];		

		if ($_POST['doccompania']=="") {
			$doccompania = "0";
		}else{
			$doccompania = $_POST['doccompania'];
		}	

		if ($_POST['nomcompania']=="") {
			$nomcompania = "";
		}else{
			$nomcompania = $_POST['nomcompania'];
		}	

		$tcedula = $_POST['tcedula'];
		
		$tipdoc = $_POST['tipdoc'];		
		
		if ($_POST['ccreg']=="") {
			$cc_reprlegal = "0";
		}else{
			$cc_reprlegal = $_POST['ccreg'];
		}	
		
		if ($_POST['numpas']=="") {
			$pas_reprlegal = "0";
		}else{
			$pas_reprlegal = $_POST['numpas'];
		}				
				
		if ($_POST['nomreprlegal']=="") {
			$nomreprlegal = "";
		}else{
			$nomreprlegal = $_POST['nomreprlegal'];
		}	

		if ($_POST['dircompania']=="") {
			$dircompania = "";
		}else{
			$dircompania = $_POST['dircompania'];
		}	

		if ($_POST['ema1compania']=="") {
			$ema1compania = "";
		}else{
			$ema1compania = $_POST['ema1compania'];
		}	

		if ($_POST['ema2compania']=="") {
			$ema2compania = "";
		}else{
			$ema2compania = $_POST['ema2compania'];
		}	

		if ($_POST['cel1compania']=="") {
			$cel1compania = "";
		}else{
			$cel1compania = $_POST['cel1compania'];
		}	

		if ($_POST['cel2compania']=="") {
			$cel2compania = "";
		}else{
			$cel2compania = $_POST['cel2compania'];
		}	
		
		$category = $_POST['category'];
		
		$subcategory = $_POST['subcategory'];
		
		$archivox1 = $_POST['archivox1'];

	    $carpetaDestino="../../../panel/images/";  
	    $target_path = $carpetaDestino. basename($_FILES['archivo1']['name']);

		if ($target_path=="../../../panel/images/") {
			$ava_cliente = $archivox1;
		}else{
			$ava_cliente = basename($_FILES['archivo1']['name']);
		}		

		$fec_cliente = date('Y-m-d');
		
		$hor_cliente = date('H:i:sA'); 


//PRIMERA VALIDACION - EMAIL - CEDULA - PASAPORTE---

if ($_POST['tipdoc']==1) {//SI ES CEDULA





//$result1 = mysqli_query($conex, "select * FROM compania where ema1_compania='$ema1compania' OR cc_reprlegal='$cc_reprlegal'");
$result1 = mysqli_query($conex, "select compania.ema1_compania, compania.cc_reprlegal, cliente.est_cliente FROM compania Inner Join cliente ON compania.id_cliente = cliente.id_cliente WHERE cliente.est_cliente =  '1' AND (compania.cc_reprlegal = '$cc_reprlegal' OR compania.ema1_compania =  '$ema1compania')");

$camp1=mysqli_fetch_array($result1);

if (mysqli_num_rows($result1)!=0){

echo '3';

//die(json_encode(array('creg' => 3)));
//header("location:cs16asovl.php");

}//FINAL SI ES CEDULA
}

if ($_POST['tipdoc']==2) {//SI ES CEDULA

$result1 = mysqli_query($conex, "select compania.ema1_compania, compania.cc_reprlegal, cliente.est_cliente FROM compania Inner Join cliente ON compania.id_cliente = cliente.id_cliente WHERE cliente.est_cliente =  '1' AND (compania.pas_reprlegal='$pas_reprlegal' OR compania.ema1_compania =  '$ema1compania')");
//$result1 = mysqli_query($conex, "select * FROM compania where ema1_compania='$ema1compania' OR pas_reprlegal='$pas_reprlegal'");

$camp1=mysqli_fetch_array($result1);

if (mysqli_num_rows($result1)!=0){

echo '3';

//die(json_encode(array('creg' => 3)));
//header("location:cs16asovvl.php");

}//FINAL SI ES CEDULA

}
		
	$updateSQL = sprintf("UPDATE compania SET tdocumento = '$tdocumento', doc_compania = '$doccompania', nom_compania = '$nomcompania', nom_reprlegal = '$nomreprlegal', dir_compania = '$dircompania', id_estado = '$category', id_municipio = '$subcategory', cel1_compania = '$cel1compania', cel2_compania = '$cel2compania', ema1_compania = '$ema1compania', ema2_compania = '$ema2compania', cc_reprlegal = '$cc_reprlegal', tcedula = '$tcedula', pas_reprlegal = '$pas_reprlegal', tipdoc = '$tipdoc' WHERE id_compania = '$idcompania'");
  $result1 = mysqli_query($conex, $updateSQL) or die(mysqli_error($conex));
  	
	$conex->query("UPDATE cliente SET ava_cliente = '$ava_cliente', est_cliente = '1' WHERE id_cliente = '$id_cliente'") or die(mysqli_error());	

		if ($target_path!="../../../panel/images/") {
			if(@move_uploaded_file($_FILES['archivo1']['tmp_name'], $target_path)) {
			  $result = 1;
		   }	
		}


//***************GENERAR CODIGO QR CLIENTE************

if (!empty($_POST['idreg2'])) {

$dir = '../../../panel/temp/';

if(!file_exists($dir)) 
	mkdir($dir);
{
$cod=$_POST['idreg2'];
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