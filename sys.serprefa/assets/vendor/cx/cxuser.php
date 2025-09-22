<?php

session_start();

	if (!isset($_SESSION['idusu'])){
		$_SESSION['idusu'] = ''; 
	}	
	if (!isset($_SESSION['usuar'])){
		$_SESSION['usuar'] = ''; 
	}	
	if (!isset($_SESSION['nomusuar'])){
		$_SESSION['nomusuar'] = ''; 
	}
	if (!isset($_SESSION['des_usu'])){
		$_SESSION['des_usu'] = ''; 
	}		
	if (!isset($_SESSION['tipusuar'])){
		$_SESSION['tipusuar'] = ''; 
	} 

$usuario=$_POST['usuario'];
$contras=$_POST['contras'];

$_SESSION['nomusuar']=$_POST['usuario'];

$hostname_conexuser="localhost";
$database_conexuser="serprefa";
$username_conexuser="root";
//$port_conex="5409";
//$port_conexuser="4684";
//$password_conexuser="Venezuela1.$";
$port_conexuser="3306";
$password_conexuser="Venezuela1.$";

$conexuser = mysqli_connect($hostname_conexuser, $username_conexuser, $password_conexuser, $database_conexuser, $port_conexuser) or 
die ("No se ha podido conectar al servidor de Base de datos"); 

$rUser = mysqli_query($conexuser, "SELECT * FROM mysql.user WHERE User='$usuario'");

$campUser=mysqli_fetch_array($rUser);
$resUser = mysqli_num_rows($rUser);

if($resUser>=1){

    die(json_encode(array('usuario'=>$usuario,'nomusuarreg'=>$_SESSION['nomusuar'],'contras'=>$contras,'creg'=>1)));

}else{

    die(json_encode(array('creg' => 3)));

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////

?>
