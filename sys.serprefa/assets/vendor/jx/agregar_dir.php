<?php require_once('../../../Connections/conex.php')?>

<?php

//if (!isset($_SESSION)) {
//  session_start();
//}
$idregenv = $_POST['idregenv'];
$estdenvdircont = '2';

$query = sprintf("SELECT * FROM denvdircont WHERE id_dircontac='".$idregenv."' and est_denvdircont='2'");
mysqli_select_db($conex, $database_conex);
$Login=mysqli_query($conex,$query) or die(mysqli_error());
$loginFoundUser = mysqli_num_rows($Login);


if($loginFoundUser==1){

    echo '3';
}

else {if ((isset($_POST["agregar"])) && ($_POST["agregar"] == "1")) {
  $insertSQL = sprintf("INSERT INTO denvdircont (id_envdircont, id_dircontac, est_denvdircont) 
  VALUES ('0', '$idregenv', '$estdenvdircont')");
  $Result1 = mysqli_query($conex, $insertSQL) or die(mysqli_error());

if($Result1==true){ 

  echo '1';
} else { 
  echo '0';

  }

}
}
?>