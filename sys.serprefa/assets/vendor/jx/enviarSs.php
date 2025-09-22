<?PHP
session_start();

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

	echo "Buenas";
	
	echo $_SESSION['tipusuar'];

?>