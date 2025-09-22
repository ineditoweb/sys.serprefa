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

$hostname_conex="localhost";
$database_conex="serprefa";
//$username_conex="root";
$username_conex=$_SESSION['nomusuar'];
//$port_conex="5409";
$port_conex="3306";
//$password_conex="789789789";
$password_conex="";

$conex = mysqli_connect($hostname_conex, $username_conex, $password_conex, $database_conex, $port_conex) or 
die ("No se ha podido conectar al servidor de Base de datos"); 

/*
if(!$conex){
    echo "No se ha podido conectar al servidor de Base de datos serprefa ---- ";
} else {
    echo "Se conecto correctamente al la DataBase serprefa ---- ";
}
*/

///////////////////////////////////////////////////////////////////////////////////////////////////////////

$hostname_conexsc="localhost";
$database_conexsc="serprefacobranza";
//$username_conexsc="root";
$username_conexsc=$_SESSION['nomusuar'];
//$port_conex="5409";
$port_conexsc="3306";
//$password_conexsc="789789789";
$password_conexsc="";

$conexsc = mysqli_connect($hostname_conexsc, $username_conexsc, $password_conexsc, $database_conexsc, $port_conexsc) or 
die ("No se ha podido conectar al servidor de Base de datos"); 


///////////////////////////////////////////////////////////////////////////////////////////////////////////
//CONEX SERVIDOR REMOTO SAD2016

/*
$hostname_conexrem="intranet.serprefa.com";
$database_conexrem="serprefa";
$username_conexrem="root";
$port_conexrem="4684";
$password_conexrem="Venezuela1.$";
*/

/*
$hostname_conexrem="localhost";
$database_conexrem="serprefa";
$username_conexrem=$_SESSION['nomusuar'];
$port_conexrem="3306";
$password_conexrem="";
*/

$hostname_conexrem="localhost";
$database_conexrem="serprefa";
$username_conexrem=$_SESSION['nomusuar'];
$port_conexrem="3306";
$password_conexrem="";

$conexrem = mysqli_connect($hostname_conexrem, $username_conexrem, $password_conexrem, $database_conexrem, $port_conexrem) or 
die ("No se ha podido conectar al servidor de Base de datos"); 

///////////////////////////////////////////////////////////////////////////////////////////////////////////
//CONEX SERVIDOR REMOTO CLOUD
/*
$hostname_conexremd="cloud.serprefa.com";
$database_conexremd="serprefa";
$username_conexremd="Jaime";
$port_conexremd="4684";
$password_conexremd="";
*/

/*
$hostname_conexremd="localhost";
$database_conexremd="serprefa";
$username_conexremd=$_SESSION['nomusuar'];
$port_conexremd="3306";
$password_conexremd="";
*/

$hostname_conexremd="cloud.serprefa.com";
$database_conexremd="serprefa";
$username_conexremd=$_SESSION['nomusuar'];
$port_conexremd="4684";
$password_conexremd="";

$conexremd = mysqli_connect($hostname_conexremd, $username_conexremd, $password_conexremd, $database_conexremd, $port_conexremd) or 
die ("No se ha podido conectar al servidor de Base de datos"); 



/*
if(!$conexsc){
    echo "No se ha podido conectar al servidor de Base de datos serprefacobranzas";
} else {
    echo "Se conecto correctamente al la DataBase serprefacobranza";
}
*/

?>
