<?php require_once('../../../Connections/conex.php')?>

<?php

//if (!isset($_SESSION)) {
//  session_start();
//}
$idreg = $_POST['idreg'];
$direnv = $_POST['direnv'];
$iddespais = $_POST['iddespais'];
$iddesestado2 = $_POST['iddesestado2']; 
$iddesmunicipio2 = $_POST['iddesmunicipio2']; 
$estatusid = '1';

$query = sprintf("SELECT * FROM direnvio  WHERE dir_direnvio='".$direnv."' and id_pais='".$iddespais."' and id_estado='".$iddesestado2."'  and id_cliente='".$idreg."'");
mysqli_select_db($conex, $database_conex);
$Login=mysqli_query($conex,$query) or die(mysqli_error());
$loginFoundUser = mysqli_num_rows($Login);


if($loginFoundUser==1){

    echo '3';
}

else {if ((isset($_POST["agregar"])) && ($_POST["agregar"] == "1")) {
  $insertSQL = sprintf("INSERT INTO direnvio (dir_direnvio, id_cliente, id_pais, id_estado, id_municipio, est_direnvio) 
  VALUES ('$direnv', '$idreg', '$iddespais', '$iddesestado2', '$iddesmunicipio2', '$estatusid')");
  $Result1 = mysqli_query($conex, $insertSQL) or die(mysqli_error());

if($Result1==true){ 

  echo '1';
} else { 
  echo '0';

  }

}
}
?>