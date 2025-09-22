<?php
$hostname_conex="localhost";
$database_conex="serprefa";
$username_conex="root";
//$port_conex="5409";
$port_conex="4684";
$password_conex="Valencia1.$";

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
//$hostname_conexsc="192.168.5.18";
$database_conexsc="serprefacobranza";
$username_conexsc="root";
$port_conexsc="4684";
//$port_conexsc="5406";
$password_conexsc="Valencia1.$";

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
