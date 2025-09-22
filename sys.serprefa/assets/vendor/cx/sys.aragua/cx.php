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
$username_conex=$_SESSION['nomusuar'];
//$username_conex="root";
//$port_conex="5409";
$port_conex="4684";
$password_conex="";
//$password_conex="Venezuela1.$";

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
$username_conexsc=$_SESSION['nomusuar'];
//$username_conexsc="root";
//$port_conex="5409";
$port_conexsc="4684";
$password_conexsc="";
//$password_conexsc="Venezuela1.$";

$conexsc = mysqli_connect($hostname_conexsc, $username_conexsc, $password_conexsc, $database_conexsc, $port_conexsc) or 
die ("No se ha podido conectar al servidor de Base de datos"); 

/*
if(!$conexsc){
    echo "No se ha podido conectar al servidor de Base de datos serprefacobranzas";
} else {
    echo "Se conecto correctamente al la DataBase serprefacobranza";
}
*/

?>
