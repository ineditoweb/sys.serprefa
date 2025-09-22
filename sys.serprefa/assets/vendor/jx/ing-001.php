<?php
session_start();
include('../cx/cx.php');
//include('mcript.php');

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
	
//$dato_encriptado = $encriptar($dato);
//$dato_desencriptado = $desencriptar($dato_encriptado);

$usuario=$_POST['usuario'];
//$contrasp=$encriptar($_POST['contras']);
//$contras=$desencriptar($contrasp);

$contras=$_POST['contras'];

//$resultacc = mysqli_query($conex, "select usuarios.id_usuario, usuarios.cc_usuario, usuarios.nom_usuario, usuarios.ape_usuario, usuarios.dir_usuario, usuarios.ema_usuario, usuarios.ava_usuario, usuarios.ima_usuario, usuarios.cla_usuario, usuarios.fec_usuario, usuarios.hor_usuario, usuarios.est_usuario, usuarios.tip_usuario from usuario where usuarios.ema_usuario='$email' and usuarios.cla_usuario='$contras' and usuarios.est_usuario='1'");

$resultacc = mysqli_query($conex, "select usuarios.id_usuario, usuarios.cc_usuario, usuarios.nom_usuario, usuarios.ape_usuario, usuarios.dir_usuario, usuarios.ema_usuario, usuarios.ava_usuario, usuarios.cla_usuario, usuarios.fec_usuario, usuarios.hor_usuario, usuarios.est_usuario, usuarios.mov_usuario, usuarios.ini_usuario, usuarios.fec_nacimiento, usuarios.id_cargo, cargo.des_cargo, usuarios.id_tipusuario, tipusuario.des_tipusuario FROM usuarios Inner Join cargo ON cargo.id_cargo = usuarios.id_cargo Inner Join tipusuario ON tipusuario.id_tipusuario = usuarios.id_tipusuario where usuarios.nom_usuario='$usuario' and usuarios.cla_usuario='$contras' and usuarios.est_usuario='1'");

$camp=mysqli_fetch_array($resultacc);
$idusureg=$camp["id_usuario"];
//$usuarreg=$camp["nom_usuario"]." ".$camp["ape_usuario"];
$usuarreg=$camp["nom_usuario"]." ".$camp["ape_usuario"];
$des_usureg=$camp["des_cargo"];
$tipusuarreg=$camp["des_tipusuario"];

$_SESSION['idusu']=$camp["id_usuario"];
$_SESSION['usuar']=$camp["nom_usuario"]." ".$camp["ape_usuario"];
$_SESSION['nomusuar']=$camp["nom_usuario"];
//$_SESSION['usuar']=$camp["nombre"]." ".$camp["ape_usuario"];
$_SESSION['des_usu']=$camp["des_cargo"];
$_SESSION['tipusuar']=$camp["des_tipusuario"];

$resuluser = mysqli_num_rows($resultacc);
if($resuluser==1){

die(json_encode(array('idusureg'=>$_SESSION['idusu'],'nomusuarreg'=>$_SESSION['nomusuar'],'usuarreg'=>$_SESSION['usuar'],'des_usureg'=>$_SESSION['des_usu'],'tipusuarreg'=>$_SESSION['tipusuar'],'creg'=>1)));

}else{

die(json_encode(array('creg' => 3)));

}


////    echo '1';
//}

//if (mysqli_num_rows($resultacc)!=0){
//header("location:../../web/panel/");

/*}else{


$resultacc = mysqli_query($conex, "select id_cliente, cc_cliente, nom_cliente, ape_cliente, dir_cliente, ema_cliente, ava_cliente, ima_cliente, cla_cliente, fec_cliente, hor_cliente, est_cliente, mov_cliente, id_estado, id_municipio, obs_generales from cliente where ema_cliente='$email' and cla_cliente='$contras' and est_cliente='1'");

$camp=mysqli_fetch_array($resultacc);
$idusureg=$camp["id_cliente"];
$usuarreg=$camp["nom_cliente"]." ".$camp["ape_cliente"];
$ema_usureg=$camp["ema_cliente"];
$tipusuarreg="Cliente";
$_SESSION['idusu']=$camp["id_cliente"];
$_SESSION['usuar']=$camp["nom_cliente"]." ".$camp["ape_cliente"];
$_SESSION['ema_usu']=$camp["ema_cliente"];
$_SESSION['tipusuar']="Cliente";

$resuluser = mysqli_num_rows($resultacc);
if($resuluser==1){

die(json_encode(array('idusureg'=>$_SESSION['idusu'],'usuarreg'=>$_SESSION['usuar'],'ema_usureg'=>$_SESSION['ema_usu'],'tipusuarreg'=>$_SESSION['tipusuar'],'creg'=>1)));

////////    echo '1';
//}

//if (mysqli_num_rows($resultacc)!=0){
//header("location:../../web/panel/");


}else{

die(json_encode(array('creg' => 3)));

////echo '3';

}
//}

*/

?>