<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
$conn = conectate();
session_start();
// ------------------------------------------------->

//$rol =  $_SESSION['rol'];
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');


$rol =  $_SESSION['rol'];

$fecha_actual = date("d/m/Y H:i:s");
$nombre_pagina = '- Menu Ppal';
if(isset($_POST['nombre_pagina'])){
	$nombre_pagina = $_POST['nombre_pagina'];}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BahiaWeb - Ppal</title>
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
    
<!-- Incluir jQuery AQUI LO NUEVO OJOOOO -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Incluir Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Incluir Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
   <!-- FIN jQuery AQUI LO NUEVO OJOOOO -->
    
    
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
	<!-- Incluye las bibliotecas necesarias -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
  
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    
    <!-- Incluye Bootstrap Datepicker --> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script> 
    <!-- Incluye el archivo de localización en español --> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.es.min.js"></script>
    <!-- Bootstrap core CSS -->   

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>    
    
    
    <!-- GRAFICOS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>    
    
    <!--MODAL-->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!--FIN MODAL-->     

    <!-- Bootstrap JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>


    
	
	<script src="../validacion/validacion_general.js"></script>
	<link rel="stylesheet" type="text/css" href="../css/general.css">

<style>
	body {
		font-family: Arial, sans-serif;
		margin: 0;
		padding: 0;
		font-size: 14px;
	}

	header {
		background: linear-gradient(to right, #325CA8, #1B3E7E);
		color: white;
		padding: 10px;
		display: flex;
		justify-content: space-between;
		align-items: center;
		border-bottom: 1px solid #ddd;
	}

	header h1 {
		margin: 0;
		font-size: 24px;
	}

	header img {
		height: 40px;
		background-color: transparent;
		margin-left: 50px;
	}

	.user-info {
		display: flex;
		align-items: center;
	}

	.user-info span {
		margin-right: 10px;
	}

	nav {
		background-color: #325CA8;
	}

	nav ul {
		list-style-type: none;
		padding: 0;
	}

	nav ul li {
		padding: 5px 0;
	}

	nav ul li ul {
		padding-left: 20px;
	}

	article {
		padding: 20px;
	}

	form label {
		margin-top: 10px;
	}

	form input {
		margin-bottom: 10px;
		padding: 5px;
	}

	table {
		width: 100%;
		border-collapse: collapse;
		margin-top: 20px;
	}

	table, th, td {
		border: 1px solid #ddd;
	}

	th, td {
		padding: 10px;
		text-align: left;
	}

	footer {
		background: linear-gradient(to right, #325CA8, #1B3E7E);
		color: #FFC107;
		padding: 10px;
		text-align: center;
		border-top: 1px solid #ddd;
		position: fixed;
		width: 100%;
		bottom: 0;
	}

	main {
		background-color: #f0f0f0;
		position: relative;
	}

	#sidebar {
		width: 120px;
		transition: transform 0.3s ease;
	}

	#sidebar.collapsed {
		transform: translateX(-100%);
	}

	.nav-link {
		display: flex;
		align-items: center;
		transition: background-color 0.3s, color 0.3s;
	}

	.nav-link i {
		margin-right: 10px;
	}

	.nav-link:hover, .nav-link.active {
		background-color: #FFC107;
		color: #325CA8;
	}

	.content-wrapper {
		border: 2px solid black;
		padding: 20px;
		background-color: white;
		position: relative;
	}
	
	

	#main-content::before {
		content: "";
		background: url('../imagenes/png/logo.png') no-repeat center center;
		background-size: contain;
		opacity: 0.3;
		position: absolute;
		top: 35;
		left: 10%;
		width: 75%;
		height: 75%;
		z-index: 0;
	}

	#main-content .content-wrapper {
		position: relative;
		z-index: 1;
	}

	.spinner {
		display: none;
		position: fixed;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		z-index: 9999;
	}

	.spinner img {
		width: 100px;
		height: 100px;
		border-radius: 50%;
		animation: spin 1s linear infinite;
	}

	@keyframes spin {
		0% { transform: rotate(0deg); }
		100% { transform: rotate(360deg); }
	}

	@media (max-width: 768px) {
		header {
			flex-direction: column;
			align-items: flex-start;
		}

		.user-info {
			margin-top: 10px;
		}

		#sidebar {
			display: none;
		}

		#menu-toggle {
			display: block;
		}

		main {
			margin-top: 20px;
		}

		.content-wrapper {
			padding: 10px;
		}
	}

@media (max-width: 768px) {
	#menu-toggle {
		display: block;
	}

	#sidebar {
		display: none;
	}

	#sidebar.collapsed {
		display: block;
		transform: translateX(0);
	}
}
	

	@media (max-width: 576px) {
		header h1 {
			font-size: 20px;
		}

		.user-info span {
			font-size: 12px;
		}

		.spinner img {
			width: 50px;
			height: 50px;
		}
	}

	.sombra_texto {
		text-shadow: black 0.1em 0.1em 0.2em;
	}

	/*
	#menu-toggle {
		position: fixed;
		top: 10px;
		left: 10px;
		z-index: 1000;
	}*/

	#menu-toggle 
	{ 	position: fixed; 
		top: 10px; 
		left: 10px; 
		z-index: 1000; 
		background-color: #FFC107; /* Fondo amarillo */ 
		color: white; /* Color del texto */ 
		border: none; 
		padding: 10px; 
		border-radius: 5px; 
	}
	
	.horizontal-menu ul li a {
		font-size:12px;
	}

/* Estilos para el menú */ 
.nav-item { position: relative; } 
.submenu { display: none; background-color: #343a40; padding: 0; list-style: none; margin-left: 20px; /* Ajusta el margen según sea necesario */ } 
.nav-item 
.nav-link { color: white; padding: 10px; display: block; text-decoration: none; } 
.nav-item 
.nav-link:hover { background-color: #495057; }
	
.divider { 
	border-top: 1px solid #ccc; margin: 10px 0; 
} 

/* Ajusta el tamaño según sea necesario */
.small-triangle {
	font-size: 0.75em;  
}

.toast { 

	min-width: 600px; /* Ajusta el ancho mínimo del mensaje */ 
	min-height: 100px; /* Ajusta la altura mínima del mensaje */ 
	padding: 20px; /* Ajusta el padding */ 	
}	

    </style>
</head>
<body oncontextmenu="return false"  onLoad="ini()" onkeypress="parar()" onclick="parar()">

    <header class="bg-primary text-white p-3 d-flex justify-content-between align-items-center border-bottom">
        <div class="d-flex align-items-center">
            <img src="../imagenes/png/logo.png" alt="Logo" class="mr-2" style="height: 40px;">
            <h1 class="sombra_texto m-0">BahiaWeb</h1>
        </div>
        <div class="user-info">

            <!-- nav titulo -->
            <nav class="horizontal-menu navbar navbar-dark sticky-top navbar-expand-lg flex-md-nowrap p-0">        
            <ul id="menu_horizontal" class="navbar-nav mr-auto mt-6 mt-lg-0"> </ul>        
              <ul class="navbar-nav px-2">                  
                  <li id="li_menu"  class="nav-item dropdown align-content-between">
                    <a id="a_nombreusuario" class="sombra_texto nav-link dropdown-toggle active" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><b><?PHP echo $_SESSION['nombre'];?></b></a>
                    <div class="horizontal-menu dropdown-menu">
                         
                         <?PHP if ($_SESSION['rol'] <= 100){ ?>
                              <a id="a_rolA" class="dropdown-item disabled" href="#">Rol - <b><?PHP echo $_SESSION['nrol'];?></b></a>
                         <?PHP }else{?>
                              <a id="a_rolB" class="dropdown-item disabled" href="#">Rol - <b><?PHP echo $_SESSION['nrol'];?></b></a>
                         <?PHP }?>
                          
                          <a class="dropdown-item disabled" href="#">Grupo - <?PHP echo $_SESSION['ngrupo'];?></a>
                          <div class="dropdown-divider"></div>
                              <a class="dropdown-item" href="#" id="link_cambiaclave"><i class="fa fa-key" aria-hidden="true"></i> - Cambiar Clave</a>			  
                         
                         <?PHP if ($_SESSION['rol'] <= 100){ ?>
                              <div class="dropdown-divider"></div>
                                  <a class="dropdown-item" href="#" id="link_grupo"><i  class="fa fa-users" 				aria-hidden="true"></i> - Grupos </a>
                                  <a class="dropdown-item" href="#" id="link_rol">  <i  class="fa fa-exclamation-triangle"  aria-hidden="true"></i> - Roles </a>
                                  <a class="dropdown-item" href="#" id="link_asigan"><i class="fa fa-user-plus" 			aria-hidden="true"></i> - Asignar User</a>
                              <div class="dropdown-divider"></div>	  
                                  <a class="dropdown-item" href="#" id="link_base_datos"><i class="fa fa-database"     aria-hidden="true"></i> - Base de Datos</a>
        
                                  <!-- manejar por el GRUPO 
                                  <a class="dropdown-item" href="#" id="link_apertura"><i class="fa fa-window-maximize" aria-hidden="true"></i> - APERTURA DE PERIDO </a>
                              	  -->	
                          <?PHP }?>
                          
                     
                          
                          
                          <div class="dropdown-divider"></div>	  
                          <a class="dropdown-item" href="#"><i class="fa fa-question-circle" aria-hidden="true"></i> Ayuda</a>
                    </div>
                  </li>	     
             
                <li class="nav-item text-nowrap">
                  <a id="a_desconectar" class="sombra_texto nav-link" href="../index.php">Desconectar</a>
                </li>
             
              </ul>
        
            </nav> <!-- fin  nav titulo -->



        </div>
    </header>
    <div class="container-fluid">
        <div class="row">
            <button class="btn btn-primary" id="menu-toggle"><i class="fas fa-bars"></i></button>
            <nav class="vertical-menu col-12 col-md-2 bg-dark text-white p-3 vh-100" id="sidebar">
		
            <ul class="nav flex-column">
                <li class="nav-item">
                    
                    <a href="#" class="nav-link text-white" id="operacionesLink"><i class="fas fa-table"></i> Operaciones</a>
                    <div class="dropdown-divider"></div>
                    <ul class="submenu" id="operacionesSubmenu">                        
                        <li class="nav-item">
                            
                            <a href="#" class="nav-link" id="procuraLink"><i class="fas fa-barcode"></i> Procura &nbsp;&nbsp; <span class="small-triangle">&#x25BC;</span></a>
                            
                            <ul class="submenu" id="procuraSubmenu">
                                
                                
                             	   	<li class="nav-item"><a href="../paginas/pro_solicitud_new.php"		  		class="pagina nav-link"><i class="fa fa-file" 		aria-hidden="true"></i>Solicitud</a></li>
 	                                <li class="nav-item"><a href="../paginas/pro_buzon_solicitud_new.php"  		class="pagina nav-link"><i class="fa fa-inbox" 		aria-hidden="true"></i>Buzón</a></li>                                	
                               
                              <?PHP if($rol == 100 || $rol == 300) {?>
                                <li class="nav-item"><a href="../paginas/pro_analisis_nde_new.php"	  		class="pagina nav-link"><i class="fa fa-signal" 	aria-hidden="true"></i>Análisis</a></li>
                                <li class="nav-item"><a href="../paginas/pro_solicitud_procura_new.php"		class="pagina nav-link"><i class="fa fa-check" 		aria-hidden="true"></i>Aprobación</a></li>
                                

                                <li class="nav-item"><a href="../paginas/pro_reporte_NDE_new.php"	  		class="pagina nav-link"><i class="fa fa-file-pdf" 	aria-hidden="true"></i>Reporte General</a></li>
                              <?PHP }?>
                                 
                                 
                                <?PHP  // inventario
								     if($rol == 100 || $rol == 500 || $rol == 800) { ?>
                                <li class="nav-item"><a href="../paginas/pro_inventario_archivo_new.php"	class="pagina nav-link"><i class="fa fa-indent" 	aria-hidden="true"></i>Inventario</a></li>                                
                                <?PHP }?>
                            </ul>
                        </li>                       
                        <?PHP  // merma
                        if($rol == 100 ||  $rol == 300 || $rol == 500  || $rol == 800) { ?>
                        <div class="dropdown-divider"></div>
                        <li class="nav-item"><a href="../paginas/pro_merma_new.php" 			class="pagina nav-link"><i class="fas fa-balance-scale"></i> Merma</a></li>
                        <li class="nav-item"><a href="../paginas/pro_proveedor_merma_new.php"	class="pagina nav-link"><i class="fas fa fa-id-badge"></i> Proveedor Fruver</a></li>
                        <div class="dropdown-divider"></div>
                        <?PHP }?>

				
                <li class="nav-item">
                    <a href="#" class="nav-link" id="cajapLink"><i class="fa fa-bug"></i> AVERIA</span></a>
					<div class="dropdown-divider"></div>
                   
					   <?PHP  // AVERIAS
                         if($rol == 100 || $rol == 200 ||  $rol == 700 || $rol == 1200 ) { ?> 
                        <ul class="submenu" id="cajapSubmenu">
                            <li class="nav-item"><a href="../paginas/molde_averiaNew_farma.php" 	class="pagina nav-link"><i class="fa fa-thermometer-empty" 	aria-hidden="true"></i> FARMABAHIA </a></li>                                
                            <li class="nav-item"><a href="../paginas/molde_averiaNew.php" 			class="pagina nav-link"><i class="fa fa-home" 				aria-hidden="true"></i> BAHIA ALMACEN PPAL </a></li>
                            <li class="nav-item"><a href="../paginas/molde_averia_tienda.php" 		class="pagina nav-link"><i class="fa fa-building-o"			aria-hidden="true"></i> BAHIA TIENDA </a></li>
                        </ul>                        
                        <?PHP }?>                    
                </li> 


                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" id="rrhhLink"><i class="fas fa-users"></i> Rrhh</span></a>
					<div class="dropdown-divider"></div>
                   
                   <?PHP  // rrhh
					if($rol == 100 || $rol == 600) { ?>	
                    <ul class="submenu" id="rrhhSubmenu">
	                    <li class="nav-item"><a href="../paginas/rrhh_asitencia.php" 	class="pagina nav-link"><i class="fa fa-address-book" 		aria-hidden="true"></i>Asistencias</a></li>                                
						<li class="nav-item"><a href="../paginas/contruccion.html" 		class="pagina nav-link"><i class="fa fa-file-word" 			aria-hidden="true"></i>Constancias</a></li>
                        <li class="nav-item"><a href="../paginas/rrhh_cumpleanos.php" 		class="pagina nav-link"><i class="fa fa fa-birthday-cake" 	aria-hidden="true"></i>Cumpleaños</a></li>
                    </ul>
                    <?PHP }else{?>	
                    <ul class="submenu" id="rrhhSubmenu">
                        <li class="nav-item"><a href="../paginas/rrhh_cumpleanos.php" 	class="pagina nav-link"><i class="fa fa-birthday-cake" 	aria-hidden="true"></i>Cumpleaños</a></li>
                    </ul>
                    
					<?PHP }?>                    
                    
                </li>               

                <li class="nav-item">
                    <a href="#" class="nav-link" id="cajapLink"><i class="fa fa-archive"></i> Caja Principal</span></a>
					<div class="dropdown-divider"></div>
                   
					   <?PHP  // caja ppal
                        if($rol == 100 || $rol == 900 || $rol == 1400) { ?>	
                        <ul class="submenu" id="cajapSubmenu">
                            <li class="nav-item"><a href="../paginas/caja_BalanceGeneral.php" 	class="pagina nav-link"><i class="fa fa-balance-scale" 		aria-hidden="true"></i>Balance G. BAHIA</a></li>                                
                            <li class="nav-item"><a href="../paginas/caja_BalanceGeneral.php" 	class="pagina nav-link"><i class="fa fa-balance-scale" 		aria-hidden="true"></i>Balance G. FARMACIA</a></li>
                        </ul>                        
                        <?PHP }?>                    
                </li>               


				<!--  COMPRAS -->
                
                <li class="nav-item">
                    <a href="#" class="nav-link" id="compraLink"><i class="fa fa-handshake-o"></i> Compras</span></a>
					<div class="dropdown-divider"></div>
                   
					   <?PHP  
                        if($rol == 100 || $rol == 200 || $rol == 700 || $rol == 800 || $rol == 1200 ) { ?>
                        <ul class="submenu" id="compraSubmenu">
                            <li class="nav-item"><a href="../paginas/pro_producto.php" 			class="pagina nav-link"><i class="fa fa-cart-plus"	aria-hidden="true"></i>Productos</a></li>
                            <li class="nav-item"><a href="../paginas/pro_producto_tabla.php" 	class="pagina nav-link"><i class="fa fa-bars" 		aria-hidden="true"></i>Tabla Productos</a></li>
                        </ul>                        
                        
                        
                        <?PHP }?>                    
                </li> 



				<!--  ADMON -->
                <li class="nav-item">              
                    <a href="#" class="nav-link" id="admonLink"><i class="fa fa-money"></i> Administracion</span></a>					
               		<div class="dropdown-divider"></div>
                   <?PHP  
                    if($rol == 100 || $rol == 200 || $rol == 900 || $rol == 1400 ) { ?>
                    <ul class="submenu" id="admonSubmenu">
                        <li class="nav-item"><a href="../paginas/admon_histo_tasa.php" 		class="pagina nav-link"><i class="fa fa-usd" aria-hidden="true"></i>Historico Tasa</a></li>
                        <li class="nav-item"><a href="../paginas/admon.php" 	class="pagina nav-link"><i class="fa fa-usd" aria-hidden="true"></i>Feriados - Bancarios </a></li>
                    </ul>                        

	
                    <?PHP }?>                                            

                </li>
                
                
				
 
                <li class="nav-item">              
                    <a href="#" class="nav-link" id="sistemaLink"><i class="fa fa-sitemap"></i> Sistemas</span></a>					
               		<div class="dropdown-divider"></div>
                   <?PHP  
                    if($rol == 100 || $rol == 200 || $rol == 900) { ?>
                    <ul class="submenu" id="sistemaSubmenu">
                        <li class="nav-item"><a href="../paginas/crea_usuario.php" 	class="pagina nav-link"><i class="fa fa-id-badge"	aria-hidden="true"></i>Usuario BahiaWeb</a></li>
                    </ul>                        
	
                    <?PHP }?>                                            

                </li>



				<!--  REPORTES  -->
                <li class="nav-item">              
                    <a href="#" class="nav-link" id="reporteLink"><i class="fa fa-files-o"></i> Reportes </span></a>					
               		<div class="dropdown-divider"></div>
                   <?PHP  
                    if($rol == 100 || $rol == 200 || $rol == 900) { ?>
                    <ul class="submenu" id="reporteSubmenu">
                        <li class="nav-item"><a href="../paginas/portal_reporte.php" 	class="pagina nav-link"><i class="fa fa-file-text"	aria-hidden="true"></i>Portal de Reportes</a></li>
                        <li class="nav-item"><a href="../paginas/editar_iconos.php" 	class="pagina nav-link"><i class="fa fa-at" 	aria-hidden="true"></i>Editar Iconos </a></li>
	                    <div class="dropdown-divider"></div>
                    </ul>                        

                    <?PHP }?>                                            

                </li>
                
               
                 
            </ul>
			
          
            </nav>             
            <main class="col-12 col-md-10 p-4 bg-light" id="main-content">
                <!-- aqui cae todas las pagina que son llamados del menu -->
            </main>
        </div>
    </div>
    <footer class="bg-primary text-white p-3 text-center border-top">
        <span id="pagina"></span>
        <span id="fecha"></span>
    </footer>
    <div id="spinner" class="spinner">
        <img src="../imagenes/png/logo.png" alt="Loading...">
    </div>


    
    <!-- bootbox code -->
    <script src="../bootbox/bootbox.all.min.js"></script> 
    
    
<script>
document.addEventListener('DOMContentLoaded', function() {
    var operacionesLink 	= document.getElementById('operacionesLink');
    var operacionesSubmenu 	= document.getElementById('operacionesSubmenu');
  
    var procuraLink 	= document.getElementById('procuraLink');
    var procuraSubmenu 	= document.getElementById('procuraSubmenu');

	var rrhhLink 		= document.getElementById('rrhhLink');
	var rrhhSubmenu 	= document.getElementById('rrhhSubmenu');

	var cajapLink 		= document.getElementById('cajapLink');
	var cajapSubmenu 	= document.getElementById('cajapSubmenu');

	var compraLink 		= document.getElementById('compraLink');
	var compraSubmenu 	= document.getElementById('compraSubmenu');

	var sistemaLink 	= document.getElementById('sistemaLink');
	var sistemaSubmenu 	= document.getElementById('sistemaSubmenu');
	
	var admonLink 		= document.getElementById('admonLink');
	var admonSubmenu 	= document.getElementById('admonSubmenu');	

	var reporteLink 	= document.getElementById('reporteLink');
	var reporteSubmenu 	= document.getElementById('reporteSubmenu');



    operacionesLink.addEventListener('click', function(event) {
        event.preventDefault();
        operacionesSubmenu.style.display = operacionesSubmenu.style.display === 'block' ? 'none' : 'block';
    });

    procuraLink.addEventListener('click', function(event) {
        event.preventDefault();
        procuraSubmenu.style.display = procuraSubmenu.style.display === 'block' ? 'none' : 'block';
    });
	
    rrhhLink.addEventListener('click', function(event) {
        event.preventDefault();
        rrhhSubmenu.style.display = rrhhSubmenu.style.display === 'block' ? 'none' : 'block';
    });	
	
    cajapLink.addEventListener('click', function(event) {
        event.preventDefault();
        cajapSubmenu.style.display = cajapSubmenu.style.display === 'block' ? 'none' : 'block';

    });	
	
    compraLink.addEventListener('click', function(event) {
        event.preventDefault();
        compraSubmenu.style.display = compraSubmenu.style.display === 'block' ? 'none' : 'block';
    });	

    sistemaLink.addEventListener('click', function(event) {
        event.preventDefault();
        sistemaSubmenu.style.display = sistemaSubmenu.style.display === 'block' ? 'none' : 'block';
    });		
	
    admonLink.addEventListener('click', function(event) {
        event.preventDefault();
        admonSubmenu.style.display = admonSubmenu.style.display === 'block' ? 'none' : 'block';
    });		
	
    reporteLink.addEventListener('click', function(event) {
        event.preventDefault();
        reporteSubmenu.style.display = reporteSubmenu.style.display === 'block' ? 'none' : 'block';
    });		
	
});
</script>
    
 <script>
        $(document).ready(function() {
			
			 

			$('.nav-link').mouseover(function() { 
				var optionName = $(this).text().trim(); 
				$('#pagina').text(optionName); }).mouseout(function() { 
					$('#pagina').text(''); 
			});		
			
			$('.dropdown-toggle').dropdown();
			
            $('#menu-toggle').click(function() {
                $('#sidebar').toggleClass('collapsed');
            });
            
			
			
			
			$('.pagina').click(function(event) {
                event.preventDefault();
                var page = $(this).attr('href');
                var title = $(this).text();

				
	

                // Mostrar el spinner
                $('#spinner').show();

                // Mostrar el main-content
                $('#main-content').show();

                // Cargar la página y ocultar el spinner después de un retraso
                $('#main-content').load(page, function() {
                    setTimeout(function() {
                        $('#spinner').hide();               
                    }, 1000);
                });

                // Remover la clase 'active' de todos los enlaces
                $('nav ul li a').removeClass('active');
                // Agregar la clase 'active' al enlace seleccionado
                $(this).addClass('active');
            });

        });
		

  function enviapagina(pagina) {
    window.location.href = pagina;
  }


</script>
</body>
</html>