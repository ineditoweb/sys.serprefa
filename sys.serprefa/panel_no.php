<?php 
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
	
?>
<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8" />
        <title>Serprefa Aragua, c.a. | Sistema Control Funerario</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Serprefa Aragua, c.a. | Sistema Control Funerario" name="description" />
        <meta content="IneditoWeb" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="../assets/images/favicon.png">

        <!-- Plugins css -->
        <link href="../assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
        <link href="../assets/libs/selectize/css/selectize.bootstrap3.css" rel="stylesheet" type="text/css" />
        
        <!-- App css -->
        <link href="../assets/css/bootstrap-modern.min.css" rel="stylesheet" type="text/css" id="bs-default-stylesheet" />
        <link href="../assets/css/app-modern.min.css" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

        <link href="../assets/css/bootstrap-modern-dark.min.css" rel="stylesheet" type="text/css" id="bs-dark-stylesheet" />
        <link href="../assets/css/app-modern-dark.min.css" rel="stylesheet" type="text/css" id="app-dark-stylesheet" />

        <!-- icons -->
        <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    </head>

    <body class="loading" data-layout-mode="detached" data-layout='{"mode": "light", "width": "fluid", "menuPosition": "fixed", "sidebar": { "color": "light", "size": "default", "showuser": true}, "topbar": {"color": "dark"}, "showRightSidebarOnPageLoad": true}'>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
            <div class="navbar-custom">
                <div class="container-fluid">
                    <ul class="list-unstyled topnav-menu float-right mb-0">

                        <li class="d-none d-lg-block">
                            <form class="app-search">
                                <div class="app-search-box dropdown">
                                    <div class="input-group">
                                        <input type="search" class="form-control" placeholder="Buscar Afiliado..." id="top-search">
                                        <div class="input-group-append">
                                            <button class="btn" type="submit">
                                                <i class="fe-search"></i>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </li>
    
                        <li class="dropdown d-inline-block d-lg-none">
                            <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <i class="fe-search noti-icon"></i>
                            </a>
                            <div class="dropdown-menu dropdown-lg dropdown-menu-right p-0">
                                <form class="p-3">
                                    <input type="text" class="form-control" placeholder="Buscar Afiliado ..." aria-label="Buscar Afiliado">
                                </form>
                            </div>
                        </li>
    
                        <li class="dropdown d-none d-lg-inline-block">
                            <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="fullscreen" href="#">
                                <i class="fe-maximize noti-icon"></i>
                            </a>
                        </li>
    
                        <li class="dropdown d-none d-lg-inline-block topbar-dropdown">
                            <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <i class="fe-grid noti-icon"></i>
                            </a>
                            <div class="dropdown-menu dropdown-lg dropdown-menu-right">
    
                                <div class="p-lg-1">
                                    <div class="row no-gutters">
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="../assets/images/brands/1.png" alt="slack">
                                                <span>Afiliados</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="../assets/images/brands/2.png" alt="Github">
                                                <span>Administración</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="../assets/images/brands/3.png" alt="dribbble">
                                                <span>Contratos</span>
                                            </a>
                                        </div>
                                    </div>
    
                                    <div class="row no-gutters">
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="../assets/images/brands/4.png" alt="bitbucket">
                                                <span>Siniestros</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="../assets/images/brands/5.png" alt="dropbox">
                                                <span>Cobranzas</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="../assets/images/brands/6.png" alt="G Suite">
                                                <span>Funerarias</span>
                                            </a>
                                        </div>
                            
                                    </div>
                                </div>
    
                            </div>
                        </li>
    
                        <li class="dropdown d-none d-lg-inline-block topbar-dropdown">
                            <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <img src="../assets/images/flags/ve.jpg" alt="user-image" height="16">
                            </a>
                        </li>
            
                        <li class="dropdown notification-list topbar-dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <i class="fe-bell noti-icon"></i>
                                <span class="badge badge-danger rounded-circle noti-icon-badge">2</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-lg">
    
                                <!-- item-->
                                <div class="dropdown-item noti-title">
                                    <h5 class="m-0">
                                        <span class="float-right">
                                        </span>Tareas & Notificación
                                    </h5>
                                </div>
    
                                <div class="noti-scroll" data-simplebar>
    
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item active">
                                        <div class="notify-icon">
                                            <img src="../assets/images/users/user-1.jpg" class="img-fluid rounded-circle" alt="" /> </div>
                                        <p class="notify-details">Francis González</p>
                                        <p class="text-muted mb-0 user-msg">
                                            <small>Reunión Oficina Serprefa Valencia</small>
                                        </p>
                                    </a>
    
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <div class="notify-icon">
                                            <img src="../assets/images/users/user-4.jpg" class="img-fluid rounded-circle" alt="" /> </div>
                                        <p class="notify-details">Marcos Becerra</p>
                                        <p class="text-muted mb-0 user-msg">
                                            <small>Siniestros Mes de Enero 2021. Por favor enviar a mi email</small>
                                        </p>
                                    </a>

                                </div>
    
                                <!-- All-->
                                <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item notify-all">
                                    Ver Más
                                    <i class="fe-arrow-right"></i>
                                </a>
    
                            </div>
                        </li>
    
                        <li class="dropdown notification-list topbar-dropdown">
                            <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <img src="../assets/images/users/user-1.jpg" alt="user-image" class="rounded-circle">
                                <span class="pro-user-name ml-1">
                                    Francis González <i class="mdi mdi-chevron-down"></i> 
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                <!-- item-->
                                <div class="dropdown-header noti-title">
                                    <h6 class="text-overflow m-0">Bienvenido !</h6>
                                </div>
    
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="fe-user"></i>
                                    <span>Mi Cuenta</span>
                                </a>
    
                                <div class="dropdown-divider"></div>
    
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="fe-log-out"></i>
                                    <span>Cerrar Sesión</span>
                                </a>
    
                            </div>
                        </li>
    
                        <!--<li class="dropdown notification-list">
                            <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">
                                <i class="fe-settings noti-icon"></i>
                            </a>
                        </li>-->
    
                    </ul>
    
                    <!-- LOGO -->
                    <div class="logo-box">
                        <a href="index.html" class="logo logo-dark text-center">
                            <span class="logo-sm">
                                <img src="../assets/images/logo-sm.png" alt="" height="22">
                                <!-- <span class="logo-lg-text-light">UBold</span> -->
                            </span>
                            <span class="logo-lg">
                                <img src="../assets/images/logo-dark.png" alt="" height="20">
                                <!-- <span class="logo-lg-text-light">U</span> -->
                            </span>
                        </a>
    
                        <a href="index.html" class="logo logo-light text-center">
                            <span class="logo-sm">
                                <img src="../assets/images/logo-sm.png" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="../assets/images/logo-light.png" alt="" height="20">
                            </span>
                        </a>
                    </div>
    
                    <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
                        <li>
                            <button class="button-menu-mobile waves-effect waves-light">
                                <i class="fe-menu"></i>
                            </button>
                        </li>

                        <li>
                            <!-- Mobile menu toggle (Horizontal Layout)-->
                            <a class="navbar-toggle nav-link" data-toggle="collapse" data-target="#topnav-menu-content">
                                <div class="lines">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </a>
                            <!-- End mobile menu toggle-->
                        </li>   
            
                        <li class="dropdown d-none d-xl-block">
                            <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                Create New
                                <i class="mdi mdi-chevron-down"></i> 
                            </a>
                            <div class="dropdown-menu">
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="fe-briefcase mr-1"></i>
                                    <span>New Projects</span>
                                </a>
    
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="fe-user mr-1"></i>
                                    <span>Create Users</span>
                                </a>
    
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="fe-bar-chart-line- mr-1"></i>
                                    <span>Revenue Report</span>
                                </a>
    
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="fe-settings mr-1"></i>
                                    <span>Settings</span>
                                </a>
    
                                <div class="dropdown-divider"></div>
    
                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <i class="fe-headphones mr-1"></i>
                                    <span>Help & Support</span>
                                </a>
    
                            </div>
                        </li>
    
                        <li class="dropdown dropdown-mega d-none d-xl-block">
                            <a class="nav-link dropdown-toggle waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                Mega Menu
                                <i class="mdi mdi-chevron-down"></i> 
                            </a>
                            <div class="dropdown-menu dropdown-megamenu">
                                <div class="row">
                                    <div class="col-sm-8">
                            
                                        <div class="row">
                                            <div class="col-md-4">
                                                <h5 class="text-dark mt-0 font-weight-normal">UI Components</h5>
                                                <ul class="list-unstyled megamenu-list">
                                                    <li>
                                                        <a href="javascript:void(0);">Widgets</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Nestable List</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Range Sliders</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Masonry Items</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Sweet Alerts</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Treeview Page</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Tour Page</a>
                                                    </li>
                                                </ul>
                                            </div>
    
                                            <div class="col-md-4">
                                                <h5 class="text-dark mt-0 font-weight-normal">Applications</h5>
                                                <ul class="list-unstyled megamenu-list">
                                                    <li>
                                                        <a href="javascript:void(0);">eCommerce Pages</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">CRM Pages</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Email</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Calendar</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Team Contacts</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Task Board</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Email Templates</a>
                                                    </li>
                                                </ul>
                                            </div>
    
                                            <div class="col-md-4">
                                                <h5 class="text-dark mt-0 font-weight-normal">Extra Pages</h5>
                                                <ul class="list-unstyled megamenu-list">
                                                    <li>
                                                        <a href="javascript:void(0);">Left Sidebar with User</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Menu Collapsed</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Small Left Sidebar</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">New Header Style</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Search Result</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Gallery Pages</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);">Maintenance & Coming Soon</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="text-center mt-3">
                                            <h3 class="text-dark">Special Discount Sale!</h3>
                                            <h4>Save up to 70% off.</h4>
                                            <button class="btn btn-primary btn-rounded mt-3">Download Now</button>
                                        </div>
                                    </div>
                                </div>
    
                            </div>
                        </li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
            </div>
            <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
            <div class="left-side-menu">

                <div class="h-100" data-simplebar>

                    <!-- User box -->
                    <div class="user-box text-center">
                        <img src="../assets/images/users/user-1.jpg" alt="user-img" title="Mat Helme"
                            class="rounded-circle avatar-md">
                        <div class="dropdown">
                            <a href="javascript: void(0);" class="text-dark font-weight-normal dropdown-toggle h5 mt-2 mb-1 d-block"
                                data-toggle="dropdown">Francis González</a>
                            <div class="dropdown-menu user-pro-dropdown">

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="fe-user mr-1"></i>
                                    <span>Mi Cuenta</span>
                                </a>

                                <!-- item-->
                                <a href="javascript:void(0);" class="dropdown-item notify-item">
                                    <i class="fe-log-out mr-1"></i>
                                    <span>Cerrar Sesión</span>
                                </a>

                            </div>
                        </div>
                        <p class="text-muted">Gerente Administrativo</p>
                    </div>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">

                        <ul id="side-menu">

                            <li class="menu-title">Archivo</li>
                
                            <li>
                                <a href="#" data-toggle="collapse">
                                    
									<i data-feather="users"></i>
                                    <span> Cambiar Usuario </span>
                                </a>
                            </li>

                            <li class="menu-title mt-2">Procesos</li>



                            <li>
                                <a href="#sidebarGenerar" data-toggle="collapse">
                                    <i data-feather="folder-plus"></i>
                                    <span> Generar Archivo </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarGenerar">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Generar Excel</a>
                                        </li>
                                        <li>
                                            <a href="#">Generar Archivo</a>
                                        </li>
                                        <li>
                                            <a href="#">Generar Archivo Banco</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarImportar" data-toggle="collapse">
                                    <i data-feather="pocket"></i>
                                    <span> Importar </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarImportar">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Importar Afiliados Excel</a>
                                        </li>
                                        <li>
                                            <a href="#">Importación de Afiliados</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarControl" data-toggle="collapse">
                                    <i data-feather="cpu"></i>
                                    <span> Control </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarControl">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="email-inbox.html">Control de Ingresos</a>
                                        </li>
                                        <li>
                                            <a href="email-read.html">Control de Cobranzas</a>
                                        </li>
                                        <li>
                                            <a href="email-compose.html">Control de Cotizaciones</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
							
							


                            <li>
                                <a href="#sidebarCreacion" data-toggle="collapse">
                                    <i data-feather="clipboard"></i>
                                    <span> Creación </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarCreacion">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Creación Dolar</a>
                                        </li>
                                        <li>
                                            <a href="#">Administración</a>
                                        </li>
                                        <li>
                                            <a href="#">Imprimir Carnets</a>
                                        </li>
                                        <li>
                                            <a href="#">Carga de Siniestro</a>
                                        </li>
                                        <li>
                                            <a href="#">Creación de Contratos</a>
                                        </li>
																				
                                    </ul>
                                </div>
                            </li>

							<li class="menu-title mt-2">Mantenimiento</li>

                            <li>
                                <a href="#sidebarCreacion1" data-toggle="collapse">
                                    <i data-feather="layout"></i>
                                    <span> Creación </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarCreacion1">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Creación de Usuario</a>
                                        </li>
                                        <li>
                                            <a href="#">Creación de Funerarias</a>
                                        </li>
                                        <li>
                                            <a href="#">Creación de Cementerio</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>


                            <li>
                                <a href="#sidebarActivar" data-toggle="collapse">
                                    <i data-feather="book"></i>
                                    <span> Activar/Eliminar </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarActivar">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Buscar Afiliado</a>
                                        </li>
                                        <li>
                                            <a href="#">Eliminar Afiliados</a>
                                        </li>
                                        <li>
                                            <a href="#">Activar/Desactivar Afiliados</a>
                                        </li>
                                        <li>
                                            <a href="#">Desactivación Masiva x Excel</a>
                                        </li>																				
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarActualizar" data-toggle="collapse">
                                    <i data-feather="aperture"></i>
                                    <span> Actualizar </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarActualizar">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Actualizar Afiliados / Cont-Dep-Plan</a>
                                        </li>
                                        <li>
                                            <a href="#">Actualizar General Afiliados / Masivo
</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>


                            <li>
                                <a href="#sidebarDatos" data-toggle="collapse">
                                    <i data-feather="file-text"></i>
                                    <span> Datos </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarDatos">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Definir Campos TXT</a>
                                        </li>
                                        <li>
                                            <a href="#">Cambio de Afiliados</a>
                                        </li>
                                        <li>
                                            <a href="#">Comparación Registros</a>
                                        </li>
                                        <li>
                                            <a href="#">Precargar Datos Afiliados</a>
                                        </li>
                                        <li>
                                            <a href="#">Sincronizar Tablas Serprefa</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>
							
							<li class="menu-title mt-2">Reportes</li>

                            <li>
                                <a href="#sidebarGeneral" data-toggle="collapse">
                                    <i data-feather="bar-chart-2"></i>
                                    <span> Generales </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarGeneral">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Reporte Fosa</a>
                                        </li>
                                        <li>
                                            <a href="#">Relación Anual</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte S.N.C</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Siniestro</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Cremación</a>
                                        </li>
                                        <li>
                                            <a href="#">Listado de Afiliados</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Cotizaciones</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Siniestralidad</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Dependencias</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Carga Familiar</a>
                                        </li>
                                        <li>
                                            <a href="#">Relación Anual Clientes</a>
                                        </li>
                                        <li>
                                            <a href="#">Listado Entrega Carnet</a>
                                        </li>
                                        <li>
                                            <a href="#">Renovación de Convenio</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Detallado Estatus</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Servicios x Asesor</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Detallado Comisión</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Comisión Beneficiario</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Afiliados - Fecha Ingreso</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Totales Servicios</a>
                                        </li>																																								
                                    </ul>
                                </div>
                            </li>

                            <li>
                                <a href="#sidebarAdmin" data-toggle="collapse">
                                    <i data-feather="layers"></i>
                                    <span> Administrativos </span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <div class="collapse" id="sidebarAdmin">
                                    <ul class="nav-second-level">
                                        <li>
                                            <a href="#">Relación Gastos</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Proveedores</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Cobranza</a>
                                        </li>
                                        <li>
                                            <a href="#">Generar Libro Diario Bancario</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte SNC Pagadas x Banco</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte SNC Pagadas x Contrato</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Fosa Pagadas x Banco</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Fosa Pagadas x Contrato</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Funeraria X Cancelar</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Beneficiarios X Cancelar</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Funeraria Pagadas x Banco</a>
                                        </li>
                                        <li>
                                            <a href="#">Reporte Servicios Pagados x Funeraria</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                        </ul>

                    </div>
                    <!-- End Sidebar -->

                    <div class="clearfix"></div>

                </div>
                <!-- Sidebar -left -->

            </div>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <form class="form-inline">
                                            <div class="form-group">
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control border-0 shadow" id="dash-daterange">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-blue border-blue text-white">
                                                            <i class="mdi mdi-calendar-range"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <h4 class="page-title">Dashboard Serprefa</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 

                        <div class="row">
                            <div class="col-md-6 col-xl-3">
                                <div class="widget-rounded-circle card-box">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="avatar-lg rounded-circle bg-soft-pink border-pink border">
                                                <i class="fe-users font-22 avatar-title text-pink"></i>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-right">
                                                <h3 class="mt-1 text-dark"><span data-plugin="counterup">41</span></h3>
                                                <p class="text-muted mb-1 text-truncate">Afiliados Nuevos</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="widget-rounded-circle card-box">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="avatar-lg rounded-circle bg-soft-blue border-blue border">
                                                <i class="fe-check-circle font-22 avatar-title text-blue"></i>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-right">
                                                <h3 class="text-dark mt-1"><span data-plugin="counterup">25</span></h3>
                                                <p class="text-muted mb-1 text-truncate">Total S.N.C</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="widget-rounded-circle card-box">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="avatar-lg rounded-circle bg-soft-success border-success border">
                                                <i class="fe-bar-chart-line- font-22 avatar-title text-success"></i>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-right">
                                                <h3 class="text-dark mt-1"><span data-plugin="counterup">68</span>%</h3>
                                                <p class="text-muted mb-1 text-truncate">Cobranzas</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="widget-rounded-circle card-box">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="avatar-lg rounded-circle bg-soft-warning border-warning border">
                                                <i class="fe-eye font-22 avatar-title text-warning"></i>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-right">
                                                <h3 class="text-dark mt-1"><span data-plugin="counterup">31</span></h3>
                                                <p class="text-muted mb-1 text-truncate">Total Siniestros</p>
                                            </div>
                                        </div>
                                    </div> <!-- end row-->
                                </div> <!-- end widget-rounded-circle-->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row-->

                        <div class="row">
                            <div class="col-lg-4">
                                <div class="card-box">
                                    <div class="dropdown float-right">
                                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <!-- item-->
                                            <a href="javascript:void(0);" class="dropdown-item">Exportar PDF</a>
                                            <!-- item-->
                                            <a href="javascript:void(0);" class="dropdown-item">Exportar Excel</a>
										</div>
                                    </div>

                                    <h4 class="header-title mb-0">Total Cobrado</h4>

                                    <div class="widget-chart text-center" dir="ltr">
                                        
                                        <div id="total-revenue" class="mt-0"  data-colors="#5671f0"></div>

                                        <h5 class="text-muted mt-0">Total Cobrado Mes Actual</h5>
                                        <h2>$45.000</h2>

                                        <p class="text-muted w-75 mx-auto sp-line-2">Balance Objetivos</p>

                                        <div class="row mt-3">
                                            <div class="col-4">
                                                <p class="text-muted font-15 mb-1 text-truncate">Hoy</p>
                                                <h4><i class="fe-arrow-down text-danger mr-1"></i>7.8%</h4>
                                            </div>
                                            <div class="col-4">
                                                <p class="text-muted font-15 mb-1 text-truncate">Semana</p>
                                                <h4><i class="fe-arrow-up text-success mr-1"></i>1.4%</h4>
                                            </div>
                                            <div class="col-4">
                                                <p class="text-muted font-15 mb-1 text-truncate">Mes</p>
                                                <h4><i class="fe-arrow-down text-danger mr-1"></i>15%</h4>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div> <!-- end card-box -->
                            </div> <!-- end col-->

                            <div class="col-lg-8">
                                <div class="card-box pb-2">
                                    <div class="float-right d-none d-md-inline-block">
                                        <div class="btn-group mb-2">
                                            <button type="button" class="btn btn-xs btn-light">Hoy</button>
                                            <button type="button" class="btn btn-xs btn-light">Semana</button>
                                            <button type="button" class="btn btn-xs btn-secondary">Mes</button>
                                        </div>
                                    </div>

                                    <h4 class="header-title mb-3">Analisis Siniestros</h4>

                                    <div dir="ltr">
                                        <div id="sales-analytics" class="mt-4" data-colors="#43bfe5,#6c757d"></div>
                                    </div>
                                </div> <!-- end card-box -->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row -->

                        <div class="row">
                            <div class="col-xl-6">
                                <div class="card-box">
                                    <div class="dropdown float-right">
                                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <!-- item-->
                                            <a href="javascript:void(0);" class="dropdown-item">Exportar PDF</a>
                                            <!-- item-->
                                            <a href="javascript:void(0);" class="dropdown-item">Exportar Excel</a>
                                        </div>
                                    </div>

                                    <h4 class="header-title mb-3">Tareas & Notificación</h4>

                                    <div class="table-responsive">
                                        <table class="table table-borderless table-hover table-nowrap table-centered m-0">

                                            <thead class="thead-light">
                                                <tr>
                                                    <th colspan="2" class="font-weight-medium">Usuario</th>
                                                    <th class="font-weight-medium">Fecha</th>
                                                    <th class="font-weight-medium">Actividad</th>
                                                    <th class="font-weight-medium">Observación</th>
                                                    <th class="font-weight-medium">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td style="width: 36px;">
                                                        <img src="../assets/images/users/user-2.jpg" alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                                    </td>
    
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">Luis Pantoja</h5>
                                                        <p class="mb-0 text-muted"><small>Asistente Sistemas</small></p>
                                                    </td>
    
                                                    <td>
														21/10/2020
                                                    </td>
    
                                                    <td>
 														Importar Excel
                                                    </td>
    
                                                    <td>
                                                        Tomar Nuevo Formato
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-plus"></i></a>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-danger"><i class="mdi mdi-minus"></i></a>
                                                    </td>
                                                </tr>
    
                                                <tr>
                                                    <td style="width: 36px;">
                                                        <img src="../assets/images/users/user-3.jpg" alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                                    </td>
    
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">Francisco Jose</h5>
                                                        <p class="mb-0 text-muted"><small>Coordinador General</small></p>
                                                    </td>
    
                                                    <td>
                                                         23/10/2020
                                                    </td>
    
                                                    <td>
                                                        Nuevos Afiliados
                                                    </td>
    
                                                    <td>
                                                        Pendiente Incorporarlos
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-plus"></i></a>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-danger"><i class="mdi mdi-minus"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 36px;">
                                                        <img src="../assets/images/users/user-4.jpg" alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                                    </td>
    
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">Marcos Becerra</h5>
                                                        <p class="mb-0 text-muted"><small>Genente General</small></p>
                                                    </td>
    
                                                    <td>
														26/12/2020
                                                    </td>
    
                                                    <td>
                                                        Reunión Vendedores
                                                    </td>
    
                                                    <td>
                                                        Resultados 2020
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-plus"></i></a>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-danger"><i class="mdi mdi-minus"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 36px;">
                                                        <img src="../assets/images/users/user-5.jpg" alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                                    </td>
    
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">Giancarlo Melo</h5>
                                                        <p class="mb-0 text-muted"><small>Director Ejecutivo</small></p>
                                                    </td>
    
                                                    <td>
														03/01/2021
                                                    </td>
    
                                                    <td>
                                                        Supermercado San Diego
                                                    </td>
    
                                                    <td>
                                                        Visita Renovación Contrato
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-plus"></i></a>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-danger"><i class="mdi mdi-minus"></i></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 36px;">
                                                        <img src="../assets/images/users/user-1.jpg" alt="contact-img" title="contact-img" class="rounded-circle avatar-sm" />
                                                    </td>
    
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">Francis González</h5>
                                                        <p class="mb-0 text-muted"><small>Gerente Administrativo</small></p>
                                                    </td>
    
                                                    <td>
														20/01/2021
                                                    </td>
    
                                                    <td>
                                                        Reunión Zoom
                                                    </td>
    
                                                    <td>
                                                        Todos los Empleados
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-plus"></i></a>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-danger"><i class="mdi mdi-minus"></i></a>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div> <!-- end col -->

                            <div class="col-xl-6">
                                <div class="card-box">
                                    <div class="dropdown float-right">
                                        <a href="#" class="dropdown-toggle arrow-none card-drop" data-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <!-- item-->
                                            <a href="javascript:void(0);" class="dropdown-item">Exportar PDF</a>
                                            <!-- item-->
                                            <a href="javascript:void(0);" class="dropdown-item">Exportar Excel</a>
                                        </div>
                                    </div>

                                    <h4 class="header-title mb-3">Resumen Siniestros</h4>

                                    <div class="table-responsive">
                                        <table class="table table-borderless table-nowrap table-hover table-centered m-0">

                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="font-weight-medium">Funeraria</th>
                                                    <th class="font-weight-medium">Fecha</th>
                                                    <th class="font-weight-medium">Monto</th>
                                                    <th class="font-weight-medium">Estatus</th>
                                                    <th class="font-weight-medium">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">FUNERARIA SAN FRANCISCO C.A</h5>
                                                    </td>
    
                                                    <td>
                                                        25/10/2020
                                                    </td>
    
                                                    <td>
                                                        1.500.000,00
                                                    </td>
    
                                                    <td>
                                                        <span class="badge bg-soft-warning text-warning">Pendiente</span>
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-pencil"></i></a>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">VIRGEN DEL CARMEN</h5>
                                                    </td>
    
                                                    <td>
                                                        12/11/2020
                                                    </td>
    
                                                    <td>
                                                        5.500.000,00
                                                    </td>
    
                                                    <td>
                                                        <span class="badge bg-soft-success text-success">Pagado</span>
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-pencil"></i></a>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">LA EQUITATIVA</h5>
                                                    </td>
    
                                                    <td>
                                                        18/11/2020
                                                    </td>
    
                                                    <td>
                                                        7.800.000,00
                                                    </td>
    
                                                    <td>
                                                        <span class="badge bg-soft-success text-success">Pagado</span>
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-pencil"></i></a>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">LA VICTORIA</h5>
                                                    </td>
    
                                                    <td>
                                                        20/12/2020
                                                    </td>
    
                                                    <td>
                                                        7.900.000,00
                                                    </td>
    
                                                    <td>
                                                        <span class="badge bg-soft-danger text-danger">Anulada</span>
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-pencil"></i></a>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">SAN JOSE</h5>
                                                    </td>
    
                                                    <td>
                                                        22/12/2020
                                                    </td>
    
                                                    <td>
                                                        8.900.000,00
                                                    </td>
    
                                                    <td>
                                                        <span class="badge bg-soft-warning text-warning">Pendiente</span>
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-pencil"></i></a>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <h5 class="m-0 font-weight-normal">Advertise Revenue</h5>
                                                    </td>
    
                                                    <td>
                                                        24/12/2020
                                                    </td>
    
                                                    <td>
                                                        10.900.000,00
                                                    </td>
    
                                                    <td>
                                                        <span class="badge bg-soft-success text-success">Pagado</span>
                                                    </td>
    
                                                    <td>
                                                        <a href="javascript: void(0);" class="btn btn-xs btn-light"><i class="mdi mdi-pencil"></i></a>
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div> <!-- end .table-responsive-->
                                </div> <!-- end card-box-->
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                2008 - <script>document.write(new Date().getFullYear())</script> &copy; <a href="">Serprefa Aragua, c.a.</a> 
                            </div>
                            <div class="col-md-6">
                                <div class="text-md-right footer-links d-none d-sm-block">
                                    <!--<a href="javascript:void(0);">About Us</a>
                                    <a href="javascript:void(0);">Help</a>
                                    <a href="javascript:void(0);">Contact Us</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Right Sidebar -->
        <div class="right-bar">
            <div data-simplebar class="h-100">
    
                <!-- Nav tabs -->
                <ul class="nav nav-tabs nav-bordered nav-justified" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link py-2" data-toggle="tab" href="#chat-tab" role="tab">
                            <i class="mdi mdi-message-text d-block font-22 my-1"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-2" data-toggle="tab" href="#tasks-tab" role="tab">
                            <i class="mdi mdi-format-list-checkbox d-block font-22 my-1"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-2 active" data-toggle="tab" href="#settings-tab" role="tab">
                            <i class="mdi mdi-cog-outline d-block font-22 my-1"></i>
                        </a>
                    </li>
                </ul>

                <!-- Tab panes -->
                

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="../assets/js/vendor.min.js"></script>

        <!-- Plugins js-->
        <script src="../assets/libs/flatpickr/flatpickr.min.js"></script>
        <script src="../assets/libs/apexcharts/apexcharts.min.js"></script>

        <script src="../assets/libs/selectize/js/standalone/selectize.min.js"></script>

        <!-- Dashboar 1 init js-->
        <script src="../assets/js/pages/dashboard-1.init.js"></script>

        <!-- App js-->
        <script src="../assets/js/app.min.js"></script>
        
    </body>
</html>