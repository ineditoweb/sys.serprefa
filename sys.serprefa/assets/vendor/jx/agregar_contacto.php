<?php require_once('../../../Connections/conex.php')?>

<?php

//if (!isset($_SESSION)) {
//  session_start();
//}
$idreg2 = $_POST['idreg2'];
$nom_percontacto = $_POST['nom_percontacto'];
$ape_percontacto = $_POST['ape_percontacto'];
$mov1_percontacto = $_POST['mov1_percontacto']; 
$mov2_percontacto = $_POST['mov2_percontacto']; 
$ema_percontacto = $_POST['ema_percontacto']; 
$estatusid = '1';

$query = sprintf("SELECT * FROM percontacto  WHERE nom_percontacto='".$nom_percontacto."' and ape_percontacto='".$ape_percontacto."' and id_cliente='".$idreg2."'");
mysqli_select_db($conex, $database_conex);
$Login=mysqli_query($conex,$query) or die(mysqli_error());
$loginFoundUser = mysqli_num_rows($Login);


if($loginFoundUser==1){

    echo '3';
}

else {if ((isset($_POST["agregar"])) && ($_POST["agregar"] == "1")) {
  $insertSQL = sprintf("INSERT INTO percontacto (id_cliente, nom_percontacto, ape_percontacto, mov1_percontacto, mov2_percontacto, ema_percontacto, est_percontacto) 
  VALUES ('$idreg2', '$nom_percontacto', '$ape_percontacto', '$mov1_percontacto', '$mov2_percontacto', '$ema_percontacto', '$estatusid')");
  $Result1 = mysqli_query($conex, $insertSQL) or die(mysqli_error());

if($Result1==true){ 

  echo '1';
} else { 
  echo '0';

  }

}
}
?>