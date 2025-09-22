<?php 
session_start();

	if (!isset($_SESSION['idusu'])){
		$_SESSION['idusu'] = ''; 
	}	
	if (!isset($_SESSION['usuar'])){
		$_SESSION['usuar'] = ''; 
	}	
	if (!isset($_SESSION['des_usu'])){
		$_SESSION['des_usu'] = ''; 
	}			
	if (!isset($_SESSION['tipusuar'])){
		$_SESSION['tipusuar'] = ''; 
	}
	
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Serprefa Aragua, c.a. | Sistema Control Funerario</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Serprefa Aragua, c.a. | Sistema Control Funerario" name="description" />
        <meta content="IneditoWeb" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="../assets/images/favicon.png">

		<!-- App css -->
		<link href="../assets/css/bootstrap-modern.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet" />
		<link href="../assets/css/app-modern.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

		<link href="../assets/css/bootstrap-modern-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" />
		<link href="../assets/css/app-modern-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" />

		<!-- icons -->
		<link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
		

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>  

<script language="JavaScript" type="text/JavaScript">

  //Swal.fire("Mensaje De Error","Extension no permitida: " + ext+"","error");
  //return Swal.fire("Mensaje De Advertencia","Seleccionar un Archivo Excel","warning");
  //Swal.fire("Mensaje de Confirmacion","Datos Registrados","sucess");

function validarafiliado(f){

			//var er_email=/(.+\@.+\..+)$/
			var er_usuario=/([0-9\s\+\-\_]|[a-z]|[A-Z]|á|é|í|ó|ú|ñ|ü|\.|_)$/
			var er_contras=/([0-9\s\+\-\_]|[a-z]|[A-Z]|á|é|í|ó|ú|ñ|ü|\.|_)$/							
				
			if(!er_usuario.test(formEmpty.usuario.value)){
			 Swal.fire("Contenido No Valido","Nombre Usuario","error");
			 formEmpty.usuario.focus();
			 return false
			}

			if(!er_contras.test(formEmpty.contras.value)){
			 Swal.fire("Contenido No Valido","Contraseña","error");	
			 formEmpty.contras.focus();
			 return false
			}			

return true
}

</script>
		

    </head>

    <body class="loading auth-fluid-pages pb-0">

        <div class="auth-fluid">
            <!--Auth fluid left content -->
            <div class="auth-fluid-form-box">
                <div class="align-items-center d-flex h-100">
                    <div class="card-body">

                        <!-- Logo -->
                        <div class="auth-brand text-center text-lg-left">
                            <div class="auth-logo">
                                <a href="index.html" class="logo logo-dark text-center">
                                    <span class="logo-lg">
                                        <img src="../assets/images/logo-dark.png" alt="" height="22">
                                    </span>
                                </a>
            
                                <a href="index.html" class="logo logo-light text-center">
                                    <span class="logo-lg">
                                        <img src="../assets/images/logo-light.png" alt="" height="22">
                                    </span>
                                </a>
                            </div>
                        </div>

                        <!-- title-->
                        <h4 class="mt-0">Acceso Sistema</h4>
                        <p class="text-muted mb-4">Ingrese su usuario y contraseña para acceder a la cuenta.</p>

                        <!-- form -->
                        <form id="formEmpty" data-smk-icon="glyphicon-remove" name="formEmpty" action="javascript:()">
                            <div class="form-group">
                                <label for="emailaddress">Usuario Sistema</label>

							  <input id="idusu" name="idusu" type="hidden">
							  <input id="usuar" name="usuar" type="hidden">
							  <input id="des_usu" name="des_usu" type="hidden">
							  <input id="tipusuar" name="tipusuar" type="hidden">
								
								<input class="form-control" placeholder="Ingrese Usuario..." name="usuario" id="usuario" type="text" required>
                            </div>
                            <div class="form-group">
                                
                                <label for="password">Contraseña</label>
                                <div class="input-group input-group-merge">
								<input class="form-control" placeholder="Ingrese Contraseña..." name="contras" id="contras" type="password" required>
								
                                    <div class="input-group-append" data-password="false">
                                        <div class="input-group-text">
                                            <span class="password-eye font-12"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkbox-signin">
                                    <label class="custom-control-label" for="checkbox-signin">Recuerdame</label>
                                </div>
                            </div>
                            <div class="form-group mb-0 text-center">
                                <!--<button class="btn btn-primary btn-block" type="submit">Ingresar Sistema</button>-->


							<a class='btn btn-primary btn-block' href='javascript:document.formEmpty.submit();' onClick="return validarafiliado(this)" id="btnEmpty">
							Ingresar Sistema
							</a>								
                            </div>
                            <!-- social-->
                            <div class="text-center mt-4">
                                <p class="text-muted font-16">Redes Sociales</p>
                                <ul class="social-list list-inline mt-3">
                                    <li class="list-inline-item">
                                        <a href="https://www.facebook.com/serprefa" class="social-list-item border-primary text-primary"><i class="mdi mdi-facebook"></i></a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://twitter.com/Serprefaragua" class="social-list-item border-info text-info"><i class="mdi mdi-twitter"></i></a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="https://www.instagram.com/serprefaragua/" class="social-list-item border-secondary text-secondary"><i class="mdi mdi-instagram"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </form>
                        <!-- end form-->

                        <!-- Footer-->
                        <footer class="footer footer-alt">
                            <p class="text-muted"><a href="https://serprefaragua.com/" class="text-muted ml-1"><b>serprefaragua.com</b></a></p>
                        </footer>

                    </div> <!-- end .card-body -->
                </div> <!-- end .align-items-center.d-flex.h-100-->
            </div>
            <!-- end auth-fluid-form-box-->

            <!-- Auth fluid right content -->
            <div class="auth-fluid-right text-center">
                <div class="auth-user-testimonial">
                    <h2 class="mb-3 text-white">Una Mano Amiga en esos Momentos Dificiles</h2>
                    <p class="lead"><i class="mdi mdi-format-quote-open"></i>  Somos una empresa lider en el servicio de prevision funeraria, reconocida nacional e internacionalmente por su calidad, responsabilidad y etica que nuestros clientes cuenten con una organización compuesta por personal tecnico y profesional altamente calificado y motivado al logro, presentando niveles optimos de calidad, atencion y rapidez para satisfacer a nuestros afiliados. <i class="mdi mdi-format-quote-close"></i>
                    </p>
                    <h5 class="text-white">
                        Serprefa Aragua, c.a.
                    </h5>
                </div> <!-- end auth-user-testimonial-->
            </div>
            <!-- end Auth fluid right content -->
        </div>
        <!-- end auth-fluid-->

        <!-- Vendor js -->
        <script src="../assets/js/vendor.min.js"></script>

        <!-- App js -->
        <script src="../assets/js/app.min.js"></script>
		

	  <script src="./assets/argonsel/jquery.min.js"></script>
	  <script src="./assets/argonsel/js.cookie.js"></script>  
	  <script src="./assets/argonsel/select2.min.js"></script>
	  <script src="./assets/argonsel/bootstrap.bundle.min.js"></script>
	  <script src="./assets/argonsel/js.cookie.js"></script>
	  <script src="./assets/argonsel/jquery.scrollbar.min.js"></script>
	  <script src="./assets/vendor/js/jquery.js"></script>
	  <script src="./assets/vendor/js/jquery.min.js"></script>
	  <script src="./assets/vendor/jquery/jquery.min.js"></script>
	  <!--<script src="./assets/vendor/js/smoke.min.js"></script>-->
	  <script src="./assets/vendor/js/bootstrap-1.js"></script>  		
        
    </body>
</html>