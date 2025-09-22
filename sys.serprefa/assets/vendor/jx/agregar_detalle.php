<?php require_once('../../../Connections/conex.php')?>

<?php

//if (!isset($_SESSION)) {
//  session_start();
//}
$idfenvios = $_POST['idfenvios'];
$idtipproducto = $_POST['idtipproducto'];
$idempcompra = $_POST['idempcompra'];
$cant_detenvios = $_POST['cant_detenvios']; 
$des_detenvios = $_POST['des_detenvios']; 
$estdetenvios = '1';

$query = sprintf("SELECT * FROM detenvios WHERE des_detenvios='".$des_detenvios."' and cant_detenvios='".$cant_detenvios."' and id_envios='".$idfenvios."'");
mysqli_select_db($conex, $database_conex);
$Login=mysqli_query($conex,$query) or die(mysqli_error());
$loginFoundUser = mysqli_num_rows($Login);


if($loginFoundUser==1){

    echo '3';
}

else {if ((isset($_POST["agregar"])) && ($_POST["agregar"] == "1")) {
  $insertSQL = sprintf("INSERT INTO detenvios (id_envios, id_tipproducto, id_empcompra, cant_detenvios, des_detenvios, pro_seguro, mon_seguro, obs_detenvios, est_detenvios) 
  VALUES ('$idfenvios', '$idtipproducto', '$idempcompra', '$cant_detenvios', '$des_detenvios', '0', '0', '', '$estdetenvios')");
  $Result1 = mysqli_query($conex, $insertSQL) or die(mysqli_error());

if($Result1==true){ 

  echo '1';
} else { 
  echo '0';

  }

}
}
?>