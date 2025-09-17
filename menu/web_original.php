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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
	<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
	<!-- DataTables -->
	<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    
	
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
		opacity: 0.1;
		position: absolute;
		top: 35;
		left: 0;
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
<body>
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
                                <li class="nav-item"><a href="../paginas/pro_solicitud_new.php"		  		class="pagina nav-link"><i class="fa fa-file" 	aria-hidden="true"></i>Solicitud</a></li>
                                <li class="nav-item"><a href="../paginas/pro_solicitud_procura_new.php"		class="pagina nav-link"><i class="fa fa-check" 	aria-hidden="true"></i>Aprobacion</a></li>
                                <li class="nav-item"><a href="../paginas/pro_analisis_nde_new.php"	  		class="pagina nav-link"><i class="fa fa-signal" 	aria-hidden="true"></i>Analisis</a></li>
                                <li class="nav-item"><a href="../paginas/pro_buzon_solicitud_new.php"  		class="pagina nav-link"><i class="fa fa-inbox" 	aria-hidden="true"></i>Buzon</a></li>
                                <li class="nav-item"><a href="../paginas/molde_pagina.php"		  		class="pagina nav-link"><i class="fa fa-file-pdf" aria-hidden="true"></i>Reporte General</a></li>
                                <li class="nav-item"><a href="../paginas/subopcion2.html"			  		class="pagina nav-link"><i class="fa fa-indent" 	aria-hidden="true"></i>Inventario</a></li>                                
                            </ul>
                        </li>                       
                        <div class="dropdown-divider"></div>
                        <li class="nav-item"><a href="../paginas/subopcion2.html" class="pagina nav-link"><i class="fas fa-balance-scale"></i> Merma</a></li>
                        <li class="nav-item"><a href="../paginas/subopcion3.html" class="pagina nav-link"><i class="fas fa fa-id-badge"></i> Proveedor Fruver</a></li>
                        <div class="dropdown-divider"></div>
                        <li class="nav-item"><a href="../paginas/subopcion3.html" class="pagina nav-link"><i class="fa fa-bug" aria-hidden="true"></i> Averias</a></li>
                        <div class="dropdown-divider"></div>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link" id="rrhhLink"><i class="fas fa-users"></i> Rrhh</span></a>
					<div class="dropdown-divider"></div>
                    <ul class="submenu" id="rrhhSubmenu">
	                    <li class="nav-item"><a href="../paginas/subopcion2.html" class="pagina nav-link"><i class="fa fa-address-book" aria-hidden="true"></i>Asistencias</a></li>                                
						<li class="nav-item"><a href="../paginas/subopcion2.html" class="pagina nav-link"><i class="fa fa-file-word" 	aria-hidden="true"></i>Constancias</a></li>                                                        
                    </ul>                                    
                </li>
                
                
                <ul class="submenu" id="rrhhSubmenu">
                <div class="dropdown-divider"></div>
	                <li class="nav-item">
                     <ul class="submenu" id="rrhhSubmenu">
                    	<li class="nav-item"><a href="../paginas/subopcion2.html" class="pagina nav-link"><i class="fa fa-user-plus" aria-hidden="true"></i>Asistencias</a></li> 
                        <li class="nav-item"><a href="../paginas/subopcion2.html" class="pagina nav-link"><i class="fa fa-file-word" aria-hidden="true"></i>Constancias</a></li> 
                      </ul>
                    </li>
	                
                </ul>
            
                <li class="nav-item"><a href="../paginas/otra_pagina_mas.html" class="nav-link text-white"><i class="fas fa-folder"></i> Otra Página Más</a></li>
            </ul>
			<div class="dropdown-divider"></div>

            </nav>             
            <main class="col-12 col-md-10 p-4 bg-light" id="main-content">
                <!-- aqui cae todas las pagina que son llamados del menu -->
            </main>
        </div>
    </div>
    <footer class="bg-primary text-white p-3 text-center border-top">
        <span>23/11/2024 09:15:49</span>
        <span>- Menu Ppal</span>
    </footer>
    <div id="spinner" class="spinner">
        <img src="../imagenes/png/logo.png" alt="Loading...">
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- bootbox code -->
    <script src="../bootbox/bootbox.all.min.js"></script> 
    
    <!--MODAL-->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!--FIN MODAL-->     


    <!-- Bootstrap JS --> 
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    
<script>
document.addEventListener('DOMContentLoaded', function() {
    var operacionesLink 	= document.getElementById('operacionesLink');
    var operacionesSubmenu 	= document.getElementById('operacionesSubmenu');
  
    var procuraLink 	= document.getElementById('procuraLink');
    var procuraSubmenu 	= document.getElementById('procuraSubmenu');

	var rrhhLink 		= document.getElementById('rrhhLink');
	var rrhhSubmenu 	= document.getElementById('rrhhSubmenu');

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
});
</script>
    
 <script>
        $(document).ready(function() {
			
			$('.dropdown-toggle').dropdown();
			
            $('#menu-toggle').click(function() {
                $('#sidebar').toggleClass('collapsed');
            });
            
			$('.pagina').click(function(event) {
                event.preventDefault();
                var page = $(this).attr('href');
                var title = $(this).text();

				//alert(page)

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
		
	function enviapagina(pagina){
	}		
    </script>
</body>
</html>