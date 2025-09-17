<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
$conn = conectate();
session_start();
// ------------------------------------------------->

$rol =  $_SESSION['rol'];

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">    
    
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
	<link rel="stylesheet" type="text/css" href="../css/principal.css">

    <title>INTRA-BAHIA</title>

    <!-- Bootstrap core CSS -->
	<!-- JQUERY -->
	  <script type="text/javascript" src="../validacion/validacion_general.js"></script>
      <link href="../bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">          
      <link href="../bootstrap/dist/css/dashboard.css" rel="stylesheet">
      <link rel="stylesheet" href="../bootstrap/dist/awesome/css/font-awesome.min.css" 	crossorigin="anonymous">      	  
	  <script src="../jquery/jquery-3.3.1.min.js"></script>	  
	  <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
      <link rel="stylesheet" href="../bootstrap/dist/toastr/toastr.min.css" 			crossorigin="anonymous">	

<!-- DataTables -->
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.dataTables.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.print.min.js"></script>




  </head>
<style>
<!--
body {
    /*background-color: #173F92 !important;*/
	background: rgb(24,66,142);
	background: linear-gradient(90deg, rgba(24,66,142,1) 22%, rgba(252,194,68,1) 100%, rgba(2,0,36,1) 100%);
    border: 0 !important;
}

.divider { 
	border-top: 1px solid #ccc; margin: 10px 0; 
} 

-->
</style>
<!-- <body oncontextmenu="return false"  onLoad="ini()" onkeypress="parar()" onclick="parar()">  -->
  <body>
	
    <!-- nav titulo -->
    <nav class="navbar navbar-dark sticky-top navbar-expand-lg flex-md-nowrap p-0">     
	 <a id="a_titulo"  class="sombra_texto navbar-brand col-sm-6 col-md-2 mr-0" href="#"><b id="b_titulo">INTRA-BAHIA</b>
	
	 <img class="contorno" id="img_logo"/></a>

    <ul id="menu_horizontal" class="navbar-nav mr-auto mt-6 mt-lg-0"> </ul>

      <ul class="navbar-nav px-2">
		  
		  <li id="li_menu"  class="nav-item dropdown align-content-between">
			<a id="a_nombreusuario" class="sombra_texto nav-link dropdown-toggle active" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><b><?PHP echo $_SESSION['nombre'];?></b></a>
      		<div  class="dropdown-menu">
				 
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
						  <a class="dropdown-item" href="#" id="link_rol"><i    class="fa fa-exclamation-triangle"  aria-hidden="true"></i> - Roles </a>
						  <a class="dropdown-item" href="#" id="link_asigan"><i class="fa fa-user-plus" 			aria-hidden="true"></i> - Asignar User</a>
					  <div class="dropdown-divider"></div>	  
						  <a class="dropdown-item" href="#" id="link_base_datos"><i class="fa fa-database"     aria-hidden="true"></i> - Base de Datos</a>
						  <a class="dropdown-item" href="#" id="link_sistema"><i class="fa fa-external-link"   aria-hidden="true"></i> - Sistemas</a>

						  <!-- manejar por el GRUPO -->
						  <a class="dropdown-item" href="#" id="link_apertura"><i class="fa fa-window-maximize" aria-hidden="true"></i> - APERTURA DE PERIDO </a>
					  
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
    
    

    <div id="x1" class="container-fluid">
      <div id="x2" class="row">
        <nav id="nav_menu" class="col-md-2 d-none d-md-block bg-light sidebar">
          <div id="x3" class="sidebar-sticky">
            <ul class="nav flex-column">
              
			  <li class="nav-itemP">
               <a id="link_menu" href="#menu_ppal"  class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false">
                  <span data-feather="home"></span>
                  Menu <span class="sr-only">(current)</span>
                </a>
              </li>      

		  
              	<!-- AQUI  OPERACIONES-->	   
			    <ul class="nav flex-column mb-2">
				<div class="list-group panel">
	
					<a href="#menu1" class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false">
						<span data-feather="file-text"></span> 
							<span class="hidden-sm-down"> <span>OPERACIONES</span>&nbsp;<span data-feather="plus-circle"></span>				
						</span> 
					</a>

					<div class="collapse" id="menu1">
						<!--OPERACIONES -->

                      <li class="nav-itemP dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="mnu_programa" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <span data-feather="book"></span>
                              Procura
                            </a>
                                <div class="dropdown-menu">
                                  
                                  <a class="dropdown-item  menu_pqn" id="mnu_procura_solicitud" 	href="javascript:enviar_pagina('mnu_procura_solicitud','pro_solicitud.php')">
                                  <i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                                  Solicitud
                                  </a>
                    			
                                <?PHP if($rol == 100 || $rol == 300) {?>
                                      <a class="dropdown-item  menu_pqn" id="mnu_procura_aprueba" 	href="javascript:enviar_pagina('mnu_procura_aprueba','pro_solicitud_procura.php')">
                                      <i class="fa fa-copy" aria-hidden="true"></i>
                                      Aprobacion Solictiud
                                      </a>
                                      
                                      <a class="dropdown-item  menu_pqn" id="mnu_procura_nde" 	href="javascript:enviar_pagina('mnu_procura_nde','pro_analisis_nde.php')">
                                      <i class="fa fa-check-circle-o" aria-hidden="true"></i>
                                      Analisis
                                      </a>                                  
                                 <?PHP }?> 
          
                                  <a class="dropdown-item menu_pqn" id="mnu_procura_cantidad" 	href="javascript:enviar_pagina('mnu_procura_cantidad','pro_buzon_solicitud.php')">
                                  <i class="fa fa-binoculars" aria-hidden="true"></i>
                                  Buzon
                                  </a>     

                                  <a class="dropdown-item menu_pqn" id="mnu_procura_reporte" 	href="javascript:enviar_pagina('mnu_procura_reporte','../paginas/pro_reporte_NDE.php')">
                                  <i class="fa fa-file-word-o" aria-hidden="true"></i>
                                  Reporte General
                                  </a>     
                                  
                                                               
                          
									<?PHP  // inventario
								      if($rol == 100 || $rol == 500) { ?>
                                      <a class="dropdown-item  menu_pqn" id="mnu_procura_nde" 	href="javascript:enviar_pagina('mnu_inventario_item','pro_inventario_archivo.php')">
                                      
                                      <i class="fa fa-indent" aria-hidden="true"></i>
                                      Inventario
                                      </a> 
                                   <?PHP }?>
                          
                                    <!--
                                    LO NUEVO                  
                                    -->
                   
                                    <a class="dropdown-item  menu_pqn" id="mnu_procura_estad" 	href="http://192.168.30.88/Reporte" target="_blank">
                                  	<i class="fa fa-bar-chart" aria-hidden="true"></i>
                                      Estadistica
                                    </div>

                	         <?PHP  // rrhh
						      if($rol == 100 || $rol == 800) { ?>
                                  <li class="nav-itemP">

                                    <a class="dropdown-item  menu_pqn" id="mnu_pro_merma" 	href="javascript:enviar_pagina('mnu_pro_merma','../paginas/pro_merma.php')">
                                      <i class="fa fa-balance-scale" aria-hidden="true"></i>
                                       MERMA
                                    </a>
									<div class="divider"></div>

                                    <a class="dropdown-item  menu_pqn" id="mnu_pro_Pmerma" 	href="javascript:enviar_pagina('mnu_pro_Pmerma','../paginas/pro_proveedor_merma.php')">
                                      <i class="fa fa-address-book-o" aria-hidden="true"></i>
                                       PROVEERDOR FRUVER
                                    </a>
                                  </li>  
                             <?PHP }?>                                  
							<div class="divider"></div>
                	         <?PHP  // AVERIAS
						      if($rol == 100 || $rol == 700) { ?>
                                  <li class="nav-itemP">

                                    <a class="dropdown-item  menu_pqn" id="mnu_pro_Pmerma" 	href="javascript:enviar_pagina('mnu_pro_Paveria','../paginas/pro_averiaNew.php')">
                                      <i class="fa fa-bug" aria-hidden="true"></i>
                                       AVERIAS
                                    </a>
                                  </li>  
                             <?PHP }?>                                  
                             
                          </li>
					</div> <!--fin id="menu1"-->
				</div>
				
                

              	<!-- AQUI  RRHH-->	   
			    <ul class="nav flex-column mb-2">
				<div class="list-group panel">
	
				  <a href="#menu2" class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false">
						<span data-feather="file-text"></span> 
							<span class="hidden-sm-down"> <span>RRHH</span>&nbsp;<span data-feather="plus-circle"></span>				
						</span> 
					</a>
				<?PHP  // rrhh
				if($rol == 100 || $rol == 600) { ?>	
				  <div class="collapse" id="menu2">
						<!--RRHH -->

                          <li class="nav-itemP dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="mnu_programa" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <span data-feather="book"></span>
                              Asistencia
                            </a>
                                <div class="dropdown-menu">
                                  
                                  <a class="dropdown-item  menu_pqn" id="mnu_procura_solicitud" 	href="javascript:enviar_pagina('mnu_rrhh_asistencia','../paginas/rrhh_asitencia.php')">
                                  <i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                                  Buzon
                                  </a>
                    			
                                  
                                  <a class="dropdown-item  menu_pqn" id="mnu_rrhh_constancia" 	href="javascript:enviar_pagina('mnu_rrhh_constancia','../paginas/rrhh_constancia.php')">
                                  <i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                                  Constancias
                                  </a>
                    			
                                </div>
                                
                    </li>                          
				  </div> <!--fin id="menu1"-->
                   <?PHP }?>  
				</div>
				<!-- FIN RRHH-->	

                

    			  
<!--          <li class="nav-itemP">
                <a id="mnu_partida_presup" class="nav-link" href="#">
                  <span data-feather="archive"></span>
                   Administracion
                </a>
              </li>	


              <li class="nav-itemP">
                <a id="mnu_estru_presup" class="nav-link" href="#">
                  <span data-feather="book-open"></span>
                 	Sistema
                </a>
              </li>	
				
			  <li class="nav-itemP dropdown">
				<a class="nav-link dropdown-toggle" href="#" id="mnu_programa" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				  <span data-feather="book"></span>
				  Recursos Humanos
				</a>
					<div class="dropdown-menu">
					  
					  <a class="dropdown-item nav-link menu_pqn" id="mnu_programa_creacion" 	href="javascript:enviar_pagina('mnu_programa','issg_programa.php')">
					  <i class="fa fa-address-book-o" aria-hidden="true"></i></span>
					  Personal					  
					  </a>
		
					  <a class="dropdown-item nav-link menu_pqn" id="mnu_programa_detalle" 	href="javascript:enviar_pagina('mnu_programa_detalle','issg_programa_detalle.php')">
					  <i class="fa fa-tasks" aria-hidden="true"></i>
					  Laboral
					  </a>
					
					</div>
			  </li>
				
				
              <li class="nav-itemP">
                <a id="mnu_factura_serie" class="nav-link" href="#">
                  <span data-feather="folder"></span>
                  Almacen Principal
                </a>
              </li>
			  
              <li class="nav-itemP">
                <a id="mnu_aso_cont_presup_insta" class="nav-link" href="#">
                  <span data-feather="check"></span>
                  Compras
                </a>
              </li>
			  
              <li class="nav-itemP">
                <a id="mnu_saint_bco" class="nav-link" href="#">
                  <span data-feather="check-square"></span>
                  Servicios Generales
                </a>
              </li>				  
			  
	            </ul>
    -->      	
        
 </nav>
				
		<main id="main1" role="main" class="col-md-9 ml-sm-auto col-lg-10 pt-3 px-4"  >
			<div id="contenedor">							
			</div>	
		</main>
			
	 
</div>    
    
    
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    



	

    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script>window.jQuery || document.write('<script src="../bootstrap/assets/js/vendor/jquery-slim.min.js"><\/script>')</script>
    <script src="../bootstrap/assets/js/vendor/popper.min.js"></script>
    <script src="../bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="../bootstrap/dist/toastr/toastr.min.js"></script>

    <!-- Icons -->
    <script src="../bootstrap/dist/js/feather.min.js"></script>
    <script>
      feather.replace()
    </script>

    <!-- Graphs -->
    <script src="../bootstrap/dist/js/Chart.min.js"></script>
	

<!-- aqui hace el llamado -->	
<script type="text/javascript">
function enviar_pagina(menu,pagina){

	//alert(pagina)
	
	$("#contenedor").empty();		
	
		
	
	if(
		pagina == '../paginas/rrhh_asitencia.php' 
	 || pagina == '../paginas/pro_merma.php' 
	 || pagina == '../paginas/pro_proveedor_merma.php' 
	 || pagina == '../paginas/pro_averiaNew.php'
	 || pagina == '../paginas/pro_reporte_NDE.php'
	) {

			window.open(pagina, '_blank');
	}
	else{
		
		$('#'+menu).last().addClass("active");
		$('#contenedor').load('../paginas/'+pagina);
	}
}




$(document).ready(function(){

	// marca el item actual en azul
	
	$(function() {
		var itemp = $(".nav-itemP a");
		
		itemp.click(function() {
			
			itemp.removeClass('active');
			$(this).addClass('active');
		});		
	});
	

	//$('#link_menu').on('click', function(){				
		//$("#contenedor").empty();		
	//	$('#mnu').last().addClass("active");		
	//});

	/*
	$('#mnu_base_datos').on('click', function(){					
		$("#contenedor").empty();		
		$('#mnu_base_datos').last().addClass("active");	
		$('#contenedor').load('../paginas/issg_base_datos.php');		
	});
	
	
	
	$('#mnu_sucursales').on('click', function(){					
		$("#contenedor").empty();		
		$('#mnu_sucursales').last().addClass("active");	
		$('#contenedor').load('../paginas/issg_sucursal.php');		
	});
	*/
	/*$('#mnu_programa').on('click', function(){					
		$("#contenedor").empty();		
		$('#mnu_programa').last().addClass("active");	
		$('#contenedor').load('../paginas/issg_programa.php');		
	});*/

	/*$('#mnu_programa_detalle').on('click', function(){					
		$("#contenedor").empty();		
		$('#mnu_programa_detalle').last().addClass("active");	
		$('#contenedor').load('../paginas/issg_programa_detalle.php');		
	});
	
	$('#mnu_cta_contable').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_cta_contable').last().addClass("active");
		$('#contenedor').load('../paginas/issg_cta_contable.php');	
  	});
	
	$('#mnu_partida_presup').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_partida_presup').last().addClass("active");
		$('#contenedor').load('../paginas/issg_partida_presupuestaria.php');	
  	});
	
	$('#mnu_estru_presup').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_estru_presup').last().addClass("active");
		$('#contenedor').load('../paginas/issg_estru_presup.php');	
  	});	

	$('#mnu_factura_serie').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_factura_serie').last().addClass("active");
		$('#contenedor').load('../paginas/issg_factura_serie.php');	
  	});	

	$('#mnu_saint_bco').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_saint_bco').last().addClass("active");
		$('#contenedor').load('../paginas/issg_saint_banco.php');	
  	});	

	
	$('#mnu_reporte').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_reporte').last().addClass("active");
		//$('#contenedor').load('../paginas/issg_cta_contable.php');	
  	});	
	
	$('#mnu_integracion').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_integracion').last().addClass("active");
		//$('#contenedor').load('../paginas/issg_cta_contable.php');	
  	});		

	$('#mnu_usuario').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_usuario').last().addClass("active");
		//$('#contenedor').load('../paginas/issg_cta_contable.php');	
  	});	
		
	$('#mnu_aso_cont_presup_insta').on('click', function(){				
		$("#contenedor").empty();		
		$('#mnu_aso_cont_presup_insta').last().addClass("active");
		$('#contenedor').load('../paginas/issg_aso_contab_presu.php');
  	});
	
  	$('#link_cambiaclave').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_cambioclave.php');
  	});	

  	$('#link_grupo').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_grupo.php');
  	});	

  	$('#link_rol').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_rol.php');
  	});	
		
  	$('#link_asigan').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_usuario.php');
  	});		
	
  	$('#link_base_datos').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_base_datos.php');
  	});	
	
  	$('#link_sistema').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_sistema.php');
  	});	
	
  	$('#link_apertura').on('click', function(){
    	$("#contenedor").empty();
    	$('#contenedor').load('../paginas/issg_apertura.php');
  	});	

  	//$('#link_menu').on('click', function(){
    //	$("#contenedor").empty();
  	//});
	
*/

});	//  fin $(document).ready(



</script>	

<!-- Bootstrap CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css"/>

<!--MODAL-->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!--FIN MODAL-->  
    

<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 

	
  </body>

</html>