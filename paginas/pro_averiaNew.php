<?PHP
header('Access-Control-Allow-Origin: *');
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");

//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
//session_start();

//echo $_SESSION['nombre'];



$fecha_actual = date("Y-m-d H:i:s");

$txt_departamento = '';
if(isset($_POST['txt_departamento'])){
	$txt_departamento = $_POST['txt_departamento'];}
	
$cbo_status = 0;
if(isset($_POST['cbo_status'])){
	$cbo_status = $_POST['cbo_status'];}	
	
 
$cbo_averia_pro = 0;
if(isset($_POST['cbo_averia_pro'])){
	$cbo_averia_pro = $_POST['cbo_averia_pro'];}	

$txt_observacion = '';
if(isset($_POST['txt_observacion'])){
	$txt_observacion = $_POST['txt_observacion'];}	

$cbo_ave_pro = '';
if(isset($_POST['cbo_ave_pro'])){
	$cbo_ave_pro = $_POST['cbo_ave_pro'];}	

	
$qryd = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_DEPARTAMENTO] 0";
$rstd  = sqlsrv_query( $conn, $qryd, array(), array("Scrollable"=>"buffered"));

$qrys = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_TIPO_AVERIA] ".$cbo_status;
$rsts  = sqlsrv_query( $conn, $qrys, array(), array("Scrollable"=>"buffered"));

$qryap = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_AVERIAXPROVEEDOR] '".$cbo_ave_pro."'";
$rstap  = sqlsrv_query( $conn, $qryap, array(), array("Scrollable"=>"buffered"));




?>

<!DOCTYPE html>
<html>
<title>OPERACIONES - AVERIA -</title>
<head>
    <meta charset="UTF-8">
	<meta http-equiv="Content-type" content="text/html"; charset="UTF-8"/>
	<meta http-equiv="content-type" content="text/html"; charset="ISO-8859-1"/>
	<meta http-equiv="Content-Type" content="text/html;" charset="utf-8"/>
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
	
    <!-- Required meta tags -->
    <meta charset="utf-8">	
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no, user-scalable=no">
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Pragma"  content="no-cache" />
    <!-- Bootstrap core CSS -->

    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
   
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">    

	<!-- fecha -->
	<link rel="stylesheet" href="http://code.jquery.com/ui/1.10.1/themes/base/jquery-ui.css" />
	<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
	<script src="http://code.jquery.com/ui/1.10.1/jquery-ui.js"></script>    
    <!-- fin fecha -->

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    
    
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
    
<!-- Incluye las bibliotecas necesarias -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->


	<link rel="stylesheet" href="../bootstrap/dist/awesome/css/font-awesome.min.css" 	crossorigin="anonymous">      	  
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>

    

    
</head>

<style>

.card-header input  {
    align-items: center;
}
.dt-buttons {
    float: none;  
    text-align: center;
}

.lineLabel{
display: inline-flex;
}

div.dataTables_wrapper div.dataTables_filter{
text-align:right;
}

table.dataTable td {
  font-size: 12px;

}

#tb_averia{
	 font-size: 12px;
}

#txt_fecha_inicio, #txt_fecha_fin, #btn_buscar {
	width: 200px;
}
body{
	
	background-color:#EAEAEA;
}

.card{
	 font-size: 14px;

}
#txt_codigo,#txt_descripcion,#txt_cantidad {
	 font-size: 14px;	
	}
.form-group.row > div {
	border: 1px solid black;
	margin-right: 5px;
	margin-top: 5px;
	margin-left:5px;
	padding-top: 5px;
padding-bottom: 5px;
	
}
.form-group.row > div:last-child {
	margin-right: 0;
}
.button-group button {
	display: block;
	width: 100%;
	margin-bottom: 5px;
}
.button-group button:last-child {
	margin-bottom: 0;
}


.circle {
		display: inline-block;
		width: 10px;
		height: 10px;
		border-radius: 50%;
		margin-right: 5px;
	}
	
        .Bred 	 { background-color: red; }
        .Bgreen  { background-color:: green; }
        .Bblue 	 { background-color: blue; }
        .Byellow { background-color:: yellow; }
        .Bgray 	 { background-color: gray; }	
		.BOrange { background-color: Orange; }	
	
        .red 	{ color: red; }
        .green 	{ color: green; }
        .blue 	{ color: blue; }
        .yellow { color: yellow; }
        .gray 	{ color: gray; }
		.Orange { color: Orange; }
		
		

		


.modal-body {
		border: 1px solid black;
		display: flex;
		flex-direction: column;
		align-items: center;
		padding: 20px;
}
textarea {
	width: 100%;
	max-width: 300px;
	height: 100px; /* Aproximadamente 4-5 líneas */
	margin-bottom: 20px;
}
 .modal-body select {
	width: 100%;
	max-width: 300px;
}

.alert-top {
		position: fixed;
		top: 0;
		left: 50%;
		transform: translateX(-50%);
		width: 100%;
		max-width: 600px;
		z-index: 1050;
	}
								

.dropdown-item:hover {
    background-color: #f8f9fa; /* Cambia el color de fondo al pasar el cursor */
    color: #343a40; /* Cambia el color del texto al pasar el cursor */
}


</style>
 <body>


<div class="col-9">

<header class="navbar sticky-top flex-md-nowrap p-0 shadow" style="background-color:#173F92" data-bs-theme="dark">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 sombra_texto " style="background-color:#173F92; color:#EBBD30;" href="#">Bahiasupermarket - Intranet</a>
</header>          
<div class="card">
  <div style="background-color:#CCC" class="card-header d-flex justify-content-between">
  	<div align="left">
  		<strong>OPERACIONES - AVERIAS - </strong>
	</div>
  	<div align="right">
  		<i class="fa fa-user" aria-hidden="true"></i> Usuario: <strong><?PHP echo $_SESSION['nombre'];?></strong>
	</div>

      
</div>

    <div class="container">
        <div class="form-group row">
            <!-- Primer div con elemento select -->
             <div class="col">

               Departamentos:
               
               <!-- onChange="javascript:busca_datos(this)" -->
                <select id="cbo_departamento" class="form-control form-control-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">
                    <option value=''>Todos...</option>
                    <?PHP 
						while( $val = sqlsrv_fetch_array($rstd)){ ?>							
							
                            <option value="<?PHP echo $val[2];?>"><?PHP echo $val[3];?></option>
					
					<?PHP 	
						}						
					?>
                </select>  						

            </div>
            <div class="col">
    

				<input 			name="Codigo" type="text" disabled  class="form-control mb-2"  id="txt_codigo" placeholder="<Codigo>" style="margin:4px;" size="10">
                <input  id="txt_descripcion" 		name="Codigo"  class="form-control mb-2" type="text" disabled size="50" placeholder="<Descricion>" style="margin:4px;">        			        
                <input  id="txt_cantidad" 			name="Codigo"  class="form-control mb-2" type="text" disabled size="10" placeholder="<Cantidad>" style="margin:4px;">        			        
                 <input id="txtobservacion_oculto" 	type="hidden" 	name="txtobservacion_oculto">

                

          </div>
            <!-- Tercer div con 3 botones uno debajo del otro -->
            <div class="col button-group">
              <button type="button" id="btn_cambiar" class="btn btn-primary btn-sm"><i class="fa fa-check-circle" aria-hidden="true"></i> Cambiar</button>
              <button type="button" id="btn_limpiar" onClick="javascript:limpia_datos()"  class="btn btn-secondary"><i class="fa fa-times-circle-o" aria-hidden="true"></i> Limpiar</button>
                
            </div>
        </div>
    </div>
       
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
			
            <span class="navbar-text">            
                Deposito de Averias 
            </span>
            
            <nav class="navbar navbar-expand-lg navbar-light bg-light p-0">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item active">
                            <a id="a_reporte0"  class="nav-link d-inline-flex focus-ring py-1 px-2 text-decoration-none border rounded-2" href="#">Reporte General</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-inline-flex focus-ring py-1 px-2 text-decoration-none border rounded-2" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Reportes Detallado
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                 <a id="a_reporte1"  class="dropdown-item  text-decoration-none border rounded-2" href="#">Productos x Proveedor</a>
                                 <a id="a_reporte2"  class="dropdown-item  text-decoration-none border rounded-2" href="#">Totales x Status</a>
                                 <a id="a_reporte3"	 class="dropdown-item  text-decoration-none border rounded-2" href="#">Totales x Dpto</a>
                                 <a id="a_reporte4"	 class="dropdown-item  text-decoration-none border rounded-2" href="#">Grafico x Status</a>
                                 
                            </div>
                        </li>
<!--                    <li class="nav-item">
                            <a class="nav-link" href="#">Opción 3</a>
                        </li> 
-->
                    </ul>
                </div>
            </nav>
        </div>
    </div>





        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">
           
        <div id="div_tab" style="padding-top:15px;">

          <table id="tb_averia"  class="table table-striped table-bordered dt-responsive nowrap table-sm table-hover" style="padding:5px;width: 98%;">
             <thead>
                    <tr>
                        <th style="text-align:center">Codigo/Prov.</th>
                        <th >Descripcion</th>
                        <th style="text-align:center">Cantidad</th>                        
                        <th>descripcion</th>
                        <th style="text-align:center">Estatus</th>
                        <th>Dpto</th>
                        <th>Fecha</th>
                        <th>Observacion</th>

                    </tr>

		    </thead>

        <tbody>
        </tbody>

            <tfoot>
            </tfoot> 
                
            
            </table>
          </div>
        </div>
  </div>
  </div>
  

<!-- 
MODAL modificar
-->
<div class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="miModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="background-color:#FFC;">
      <div class="modal-header">
        <h5 class="modal-title" id="miModalLabel">Modificar Estatus -</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
     <div class="modal-body">
            Observacion:
            <textarea id="txt_observacion"  placeholder="Escribe aquí..."></textarea>
            
            <select id="cbo_status" class="form-control form-control-sm" style="background-color:#EAEAEA"   onFocus="this.style.backgroundColor='white'" onBlur="this.style.backgroundColor='EAEAEA'">
                <option value=0>--</option>
                <?PHP 
				
                    while( $vals = sqlsrv_fetch_array($rsts)){ 							

						$colorClass = '';
							switch ($vals[0]) {
								case 10:
									$colorClass = 'yellow';
									break;
								case 20:
									$colorClass = 'blue';
									break;
								case 30:
									$colorClass = 'green';
									break;
								case 40:
									$colorClass = 'gray';
									break;
								case 50:
									$colorClass = 'red';
									break;
								case 60:
									$colorClass = 'Orange';
									break;
	
									
							}                    
                    ?>    

					<option value="<?php echo $vals[0];?>" class="<?php echo $colorClass; ?>"> &#9679; <?php echo $vals[1];?></option>
			
                <?PHP 	    
                    }						
                ?>
            </select>  

    </div>
    
      <div class="modal-footer">
        <button type="button" id="id_cerrar"class="btn btn-primary btn-sm" data-dismiss="modal">Cerrar</button>
        <button type="button" id="id_guardar_status" class="btn btn-primary">Guardar cambios</button>
      </div>
    </div>
  </div>
</div>

 <!-- Contenedor del alert -->
    <div id="alertPlaceholder"></div>


<script>


$(document).ready(function() {



   $("#btn_cambiar").click(function(){
		
		var txt_codigo = document.getElementById('txt_codigo').value;
		
		var txt_observacion = document.getElementById('txtobservacion_oculto').value;
		
		
		
		//alert(txt_observacion);
		
		//txt_observacion
		
		if(txt_codigo == ''){
		
			var alertHtml = '<div class="alert alert-warning alert-dismissible fade show alert-top" role="alert">' +
                                'Mensaje de error: -> Debe selecionar un codigo !!! ' +
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                                '<span aria-hidden="true">&times;</span>' +
                                '</button>' +
                                '</div>';
			$("#alertPlaceholder").html(alertHtml);

			// Desaparecer el alert después de 5 segundos (5000 milisegundos)
			setTimeout(function(){
				$(".alert").alert('close');
			}, 2000);	
			return	
	
		}else{

		    var inputText 		= document.getElementById('txt_codigo').value;
		    var modalTitle 		= document.getElementById('miModalLabel');
		    var txt_observacion	= document.getElementById('txtobservacion_oculto').val;
			$('#txt_observacion').val(txt_observacion);
			modalTitle.textContent = 'Modificar Estatus - ' + inputText;
			

			$("#miModal").modal('show');
		}
				

	});

	  	
    function getColor(status) {
        switch(status) {
            case 10: return 'yellow';    
            case 20: return 'blue';
            case 30: return 'green';
            case 40: return 'gray';
            case 50: return 'red';
			case 60: return 'Orange';
			case 70: return 'violet';
            default: return 'black';
        }
    }



		

    var table = $('#tb_averia').DataTable({
		
		responsive: true,
        order: [[5, 'asc']],
        columnDefs: [
            { width: '5%', targets: '_all' }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.1.4/i18n/es-ES.json'
        },
        dom: '<"top"Bfrt>l<"bottom"ip><"clear">',
        buttons: [
            {
                extend: 'excelHtml5'
            },
            {
                extend: 'pdfHtml5'
            },
            'print'
        ],
        data: [], // Inicializa sin datos

        columns: [

		 { 
            data: 'codigopro',
			defaultContent: '',            

			render: function(data, type, row) {
				if (data != undefined && data != null  && data.length != 0 ) {
                return '<div style="display: flex; align-items: center; justify-content: space-between;">' +
                       '<span>' + data + '</span>' +
                       '<button class="icon-btn" onclick="busca_proverdor(\'' + data + '\')" style="margin-left:3px;">' +
                       '<i class="fa fa-user" aria-hidden="true"></i>' + // Aquí puedes usar cualquier icono de FontAwesome
                       '</button>' +
                       '</div>';
				}else{
					return '';
				}
            }
        },
            
			{ data: 'descripcion', defaultContent: '' },			
			{ data: 'cantidad', defaultContent: '' },
            { 
                data: 'status_averia',
				defaultContent: '', 
                visible: false
            },
			{
				data: 'id_status_averia',
			    defaultContent: '',
				className: 'dt-center',
				render: function(data, type, row) {
					if (data != undefined && data != null  && data.length != 0 ) {
					var colorClass = '';
						if ([10, 20, 30, 40, 50, 60,70].includes(data)) {
							colorClass = getColor(data);
							return '<div style="display: flex; align-items: center; justify-content: center; width: 10rem; height: auto; background-color: ' + colorClass + '; padding: 5px; border-radius: 5px;" data-toggle="tooltip" title="Status: ' + row.status_averia + '">' +
								   '<span style="color: black; font-size: 9px;">' + row.status_averia +'</span>' +
								   '</div>';
						}
						return '<div data-toggle="tooltip" title="Status: ' + row.status_averia + '">' + data + '</div>';
					}else{
						return '';
					}
				}
			
			},
			{ data: 'DPTO', defaultContent: '' },			
			{ data: 'fecha_staus', defaultContent: '' },
			
			{
				data: 'observacion',
				render: function(data, type, row) {
					//console.log("Data:", data); // Depuración
					if (data != undefined && data != null  && data.length != 0 ) {
						//return data.length > 20 ? data.substring(0, 20) + '...' : data;
						var truncatedData = data.length > 20 ? data.substring(0, 20) + '...' : data;
						return '<span data-toggle="tooltip" title="' + data + '">' + truncatedData + '</span>';						
					} else {
						return ''; // O cualquier valor por defecto
					}
				}
			}
 
        ],
        language: {
            emptyTable: "No se encontró ningún valor"
        },
        "createdRow": function(row, data, dataIndex) {
            $(row).find('td:eq(0)').css('font-weight', 'bold');
            $(row).find('td:eq(0)').css('text-align', 'center');
            $(row).find('td:eq(2)').css('font-weight', 'bold');
            $(row).find('td:eq(2)').css('text-align', 'center');
            $(row).find('td:eq(3)').css('text-align', 'center');
        }
    });
	
	$('#tb_averia tbody').on('mouseenter', 'span[data-toggle="tooltip"]', function() { 
		$(this).tooltip({ container: 'body' }).tooltip('show'); 
	});


    // Ejecutar al abrir el documento
    $.ajax({
        url: "../datos/pro_bus_averia_pro2.php",
        type: 'POST',
        dataType: 'json',
        data: {
            valorSolicitud: ''
        },
        success: function(result) {
            //console.log("Datos recibidos:", result); // Agrega esta línea para depuración
            // Verificar si la tabla ya está inicializada
            if ($.fn.DataTable.isDataTable('#tb_averia')) {
                var table = $('#tb_averia').DataTable();
                table.clear();
                table.rows.add(result.length ? result : []);
                table.draw();
            }
        }
    });


			//$('#btn_buscar').on('click', function() {				
			$('#cbo_departamento').on('change', function() {				

				var valorDepartamento = document.getElementById('cbo_departamento').value;
				
			 // Ejecutar al abrir el documento
				$.ajax({
					url: "../datos/pro_bus_averia_pro2.php",
					type: 'POST',
					dataType: 'json',
					data: {
						valorSolicitud: valorDepartamento
					},
					success: function(result) {
						//console.log("Datos recibidos:", result); // Agrega esta línea para depuración
						// Verificar si la tabla ya está inicializada
						if ($.fn.DataTable.isDataTable('#tb_averia')) {
							var table = $('#tb_averia').DataTable();
							table.clear();
							table.rows.add(result.length ? result : []);
							table.draw();
						}
					}
				});				
				
			   });	// fin buscar
			   

			   

		$('#tb_averia tbody').on('click', 'td:nth-child(1)', function() {
			
			var table = $('#tb_averia').DataTable();
			var data = table.row(this).data();
			
			
			
			$('#txt_codigo').val(data.codigopro);
			$('#txt_descripcion').val(data.descripcion);
			$('#txt_cantidad').val(data.cantidad);
			$('#cbo_status').val(data.id_status_averia);
			$('#txtobservacion_oculto').val(data.observacion);
			
		
			var v_status = data.id_status_averia;
		
			
		});			   

	$("#id_guardar_status").click(function(){
		
		
			/// insertar en bd ///
			var txt_codigo 		= document.getElementById('txt_codigo').value;
			var cbo_status 		= document.getElementById('cbo_status').value;			
			var txt_observacion	= document.getElementById('txt_observacion').value;
			
		//alert(txt_observacion);
		
		$.ajax({
		type: "POST",
		dataType:"html",
		url: '../datos/act_averia.php',
		data:"txt_codigo="+txt_codigo+
		     "&cbo_status="+cbo_status+
			 "&txt_observacion="+txt_observacion,
		cache: false,			
		success: function(result) {	
		resultado=result.split("/");

		//alert(resultado[0]);
		
			if(resultado[0] == 1){		
	
				// actualizar datatable ////////////////////////// ////////////////////////////////////////////////
				$.ajax({
					url: "../datos/pro_bus_averia_pro2.php",
					type: 'POST',
					dataType: 'json',
					data: {
						valorSolicitud: ''
					},
					success: function(result) {
						//console.log("Datos recibidos:", result); // Agrega esta línea para depuración
						// Verificar si la tabla ya está inicializada
						if ($.fn.DataTable.isDataTable('#tb_averia')) {
							var table = $('#tb_averia').DataTable();
							table.clear();
							table.rows.add(result.length ? result : []);
							table.draw();
						}
					}
				});				
				////////////////////////////////////////////////////////////////////////////////////////////////
			
				$("body").css("cursor", "progress");	
				setTimeout(function(){ }, 5000);
				$("body").css("cursor", "default");
									
	
				var alertHtml = '<div class="alert alert-info alert-dismissible fade show alert-top" role="alert">' +
				'Mensaje de Sistema: -> Datos Actualizados con Exito !!! ' +
				'<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
				'<span aria-hidden="true">&times;</span>' +
				'</button>' +
				'</div>';
				$("#alertPlaceholder").html(alertHtml);	
		
				setTimeout(function(){
					$(".alert").alert('close');
				}, 2000);	
					
				return		
			}else{

				var alertHtml = '<div class="alert alert-danger alert-dismissible fade show alert-top" role="alert">' +
				'Mensaje de Sistema: -> Error Actualizando Los datos  !!! ' +
				'<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
				'<span aria-hidden="true">&times;</span>' +
				'</button>' +
				'</div>';
				$("#alertPlaceholder").html(alertHtml);	
					setTimeout(function(){
					$(".alert").alert('close');
				}, 2000);	
					
				return false;			
			}		
		},			
		error: function(error) {				
			alert("Problemas con la Actualizacion de Averia ... comuniquese con el Personal de Sistemas !!!" + error);
			setTimeout(function(){ }, 2000);
			}		
		});	
			
			$("#miModal").modal('hide');
			$("body").css("cursor", "default");						
		
	});		   
	
	
	
	//ModalRerporte1	
	$("#a_reporte1").click(function(){
		
		//alert('pase');
		$("#ModalRerporte1").modal('show');
	});		   	
	
	//btn_reporte1
	//reporte avaria por proveedor	
	$("#btn_reporte1").click(function(){
	
		//SP_BUS_DETALLE_AVERIAXPROVEEDOR
		$("body").css("cursor", "progress");
		const codigopro = $('#cbo_averia_pro').val();
		
		$.ajax({
			url: '../datos/bus_averia_reporte_proveedor.php',
			method: 'GET',
			data: { codigopro: codigopro },
			dataType: 'json',
			success: function(data) {
				const { jsPDF } = window.jspdf;
				const doc = new jsPDF();
			
				// Cargar el logo desde la URL
				const logoUrl = '../imagenes/png/Logo_averia.png';
				const img = new Image();
				img.src = logoUrl;
				img.onload = function() {
					doc.addImage(img, 'PNG', 10, 10, 50, 20);
		
					// Título del reporte
					doc.text('Avería por Proveedor', 70, 30);
		
					// Formato de la tabla con colores alternos
					doc.autoTable({
						head: [[
								'Código', 
								'Descripción', 
								'RIF Proveedor', 
								'Nombre Proveedor', 
								'Total Avería'
							   ]],
						body: data.map(
							   			item => [
									   item.codigopro, 
									   item.c_Descri, 
									   item.Rif_Proveedor, 
									   item.nombre_proveedor, 
									   item.TotalAveria
									   ]),
						startY: 40,
						theme: 'grid',
						styles: { fontSize: 10 },
					});
		
					const pageCount = doc.internal.getNumberOfPages();
					for (let i = 1; i <= pageCount; i++) {
						doc.setPage(i);
						const date = new Date().toLocaleString();
						doc.setFontSize(8); // Reducir tamaño de la fuente
						doc.text(`Hora de emisión: ${date}`, 14, doc.internal.pageSize.height - 10);
						doc.text(`Página ${i} de ${pageCount}`, doc.internal.pageSize.width - 40, doc.internal.pageSize.height - 10);
					}
		
					// Obtener la fecha y hora actual para el nombre del archivo
					const now = new Date();
					const formattedDate = now.toISOString().slice(0, 10).replace(/-/g, ''); // YYYY-MM-DD
					const formattedTime = now.toTimeString().slice(0, 8).replace(/:/g, ''); // HH-MM-SS
		
					// Guardar el PDF con la fecha y hora en el nombre del archivo
					doc.save(`reporte_averia_Proveedor_${formattedDate}_${formattedTime}.pdf`);
					$("body").css("cursor", "default");	
				};
			}
		});	
    });		

		//reporte avaria por status	
		$("#a_reporte2").click(function(){
			
			$("body").css("cursor", "progress");
			
			$.ajax({
				url: '../datos/bus_averia_reporte_status.php',
				method: 'GET',
				//data: { codigopro: codigopro }, // parametro de filtro en PHP 
				dataType: 'json',
				success: function(data) {
					const { jsPDF } = window.jspdf;
					const doc = new jsPDF();
			
					// Cargar el logo desde la URL
					const logoUrl = '../imagenes/png/Logo_averia.png';
					const img = new Image();
					img.src = logoUrl;
					img.onload = function() {
						doc.addImage(img, 'PNG', 10, 10, 50, 20);
			
						// Título del reporte
						doc.text('Avería por Estatus', 70, 30);
			
						// Formato de la tabla con colores alternos
						doc.autoTable({
							head: [[
									'Estatus', 
									'TotalXstatus' 
								   ]],
							body: data.map(
											item => [
										   item.Estatus, 
										   item.TotalXstatus 
										   ]),
							startY: 40,
							theme: 'grid',
							styles: { fontSize: 10 },
						});
			
						const pageCount = doc.internal.getNumberOfPages();
						for (let i = 1; i <= pageCount; i++) {
							doc.setPage(i);
							const date = new Date().toLocaleString();
							doc.setFontSize(8); // Reducir tamaño de la fuente
							doc.text(`Hora de emisión: ${date}`, 14, doc.internal.pageSize.height - 10);
							doc.text(`Página ${i} de ${pageCount}`, doc.internal.pageSize.width - 40, doc.internal.pageSize.height - 10);
						}
			
						// Obtener la fecha y hora actual para el nombre del archivo
						const now = new Date();
						const formattedDate = now.toISOString().slice(0, 10).replace(/-/g, ''); // YYYY-MM-DD
						const formattedTime = now.toTimeString().slice(0, 8).replace(/:/g, ''); // HH-MM-SS
			
						// Guardar el PDF con la fecha y hora en el nombre del archivo
						doc.save(`reporte_averia_Status_${formattedDate}_${formattedTime}.pdf`);
						$("body").css("cursor", "default");	
					};
				}
			});
					
		});
		

		$("#a_reporte3").click(function(){
			
			$("body").css("cursor", "progress");
			
			$.ajax({
				url: '../datos/bus_averia_reporte_dpto.php',
				method: 'GET',
				//data: { codigopro: codigopro }, // parametro de filtro en PHP 
				dataType: 'json',
				success: function(data) {
					const { jsPDF } = window.jspdf;
					const doc = new jsPDF();
			
					// Cargar el logo desde la URL
					const logoUrl = '../imagenes/png/Logo_averia.png';
					const img = new Image();
					img.src = logoUrl;
					img.onload = function() {
						doc.addImage(img, 'PNG', 10, 10, 50, 20);
			
						// Título del reporte
						doc.text('Avería por Dpto', 70, 30);
			
						// Formato de la tabla con colores alternos
						doc.autoTable({
							head: [[
									'Departamento', 
									'TotalProductos' 
								   ]],
							body: data.map(
											item => [
										   item.Departamento, 
										   item.TotalProductos 
										   ]),
							startY: 40,
							theme: 'grid',
							styles: { fontSize: 10 },
						});
			
						const pageCount = doc.internal.getNumberOfPages();
						for (let i = 1; i <= pageCount; i++) {
							doc.setPage(i);
							const date = new Date().toLocaleString();
							doc.setFontSize(8); // Reducir tamaño de la fuente
							doc.text(`Hora de emisión: ${date}`, 14, doc.internal.pageSize.height - 10);
							doc.text(`Página ${i} de ${pageCount}`, doc.internal.pageSize.width - 40, doc.internal.pageSize.height - 10);
						}
			
						// Obtener la fecha y hora actual para el nombre del archivo
						const now = new Date();
						const formattedDate = now.toISOString().slice(0, 10).replace(/-/g, ''); // YYYY-MM-DD
						const formattedTime = now.toTimeString().slice(0, 8).replace(/:/g, ''); // HH-MM-SS
			
						// Guardar el PDF con la fecha y hora en el nombre del archivo
						doc.save(`reporte_averia_Dpto_${formattedDate}_${formattedTime}.pdf`);
						$("body").css("cursor", "default");	
					};
				}
			});
					
		});
		
		$("#a_reporte4").click(function(){
			
			window.open('pro_averia_grafico.php', '_blank');
		});


		$("#a_reporte0").click(function(){
			
			$("body").css("cursor", "progress");
			
			$.ajax({
				url: '../datos/bus_averia_reporte_general.php',
				method: 'GET',
				//data: { codigopro: codigopro }, // parametro de filtro en PHP 
				dataType: 'json',
				success: function(data) {
					const { jsPDF } = window.jspdf;
					const doc = new jsPDF();
			
					// Cargar el logo desde la URL
					const logoUrl = '../imagenes/png/Logo_averia.png';
					const img = new Image();
					img.src = logoUrl;
					img.onload = function() {
						doc.addImage(img, 'PNG', 10, 10, 50, 20);
			
						// Título del reporte
						doc.text('Avería General', 70, 30);
			
						// Formato de la tabla con colores alternos
						doc.autoTable({
							head: [[
									'CodigoPro', 
									'Descripcion',
									'Status_Averia',
									'Producto'
								   ]],
							body: data.map(
											item => [
										   item.codigopro, 
										   item.descripcion, 
										   item.status_averia, 
										   item.C_DESCRIPCIO, 
										   ]),
							startY: 40,
							theme: 'grid',
							styles: { fontSize: 10 },
						});
			
						const pageCount = doc.internal.getNumberOfPages();
						for (let i = 1; i <= pageCount; i++) {
							doc.setPage(i);
							const date = new Date().toLocaleString();
							doc.setFontSize(8); // Reducir tamaño de la fuente
							doc.text(`Hora de emisión: ${date}`, 14, doc.internal.pageSize.height - 10);
							doc.text(`Página ${i} de ${pageCount}`, doc.internal.pageSize.width - 40, doc.internal.pageSize.height - 10);
						}
			
						// Obtener la fecha y hora actual para el nombre del archivo
						const now = new Date();
						const formattedDate = now.toISOString().slice(0, 10).replace(/-/g, ''); // YYYY-MM-DD
						const formattedTime = now.toTimeString().slice(0, 8).replace(/:/g, ''); // HH-MM-SS
			
						// Guardar el PDF con la fecha y hora en el nombre del archivo
						doc.save(`reporte_averia_General_${formattedDate}_${formattedTime}.pdf`);
						$("body").css("cursor", "default");	
					};
				}
			});
					
		});
		
		
		//$("#ModalRerporte1").modal('show');

}); // fin ready	



    

function limpia_datos(){
	//alert('pase')
	//$('#tb_averia').DataTable().clear().draw();
    $('#txt_codigo').val('');
	$('#txt_descripcion').val('');
	$('#txt_cantidad').val('');
	$('#txt_cantidad').val('');
	$('#cbo_status').val(0);


}
function busca_datos()
{	
	//var valorCedula = document.getElementById('cedula').value;		
	$('#tb_averia').DataTable().clear();
}

function busca_proverdor(codigoPro){

	//alert(codigoPro);
	//ajax que ELIMINA
	$.ajax({
	type: "POST",
	dataType:"html",
	url: "../datos/bus_pro_x_prod.php",
	data:"txt_codigo="+codigoPro,				 
    beforeSend: function(){    	    
    },	
	cache: false,			
	success: function(result) {	
		
		resultado=result.split("/");
		if(result !=  ''){
	
			//return '<div style="data-toggle="tooltip" title="Proveedor/es: ' + result + '"></div>';				
			alert('Codigo: ' + codigoPro + '\n' + 'Proveedor/es: '+ '\n' + resultado[0] + '\n' + resultado[1])
			
		}else{

			var alertHtml = '<div class="alert alert-danger alert-dismissible fade show alert-top" role="alert">' +
			'Mensaje de Sistema: -> Error buscando Proveedor  !!! ' +
			'<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
			'<span aria-hidden="true">&times;</span>' +
			'</button>' +
			'</div>';
			$("#alertPlaceholder").html(alertHtml);	
				setTimeout(function(){
				$(".alert").alert('close');
			}, 2000);	

			return false;			
		}
	},	
	error: function(error) {				
		alert("Problemas con la pagina alm_programa ... comuniquese con el Personal de Sistemas !!!" + error);
		}		
	});
}

function reporte_averia_x_prov()
{
	
		
}


</script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>



<div class="modal fade" id="ModalRerporte1" tabindex="-1" role="dialog" aria-labelledby="miModalLabelReporte" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="background-color:#E0E0E0;">
      <div class="modal-header">
        <h5 class="modal-title" id="miModalLabelReporte">Reporte Avaria x Proveedor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
     <div class="modal-body">
			Proveedor:
           
            <select id="cbo_averia_pro" class="form-control form-control-sm" >
                <option value=''>Todos...</option>
                <?PHP 				
                    while( $ap = sqlsrv_fetch_array($rstap)){ 							

                    ?>    

					<option value="<?php echo $ap[0];?>"><?php echo $ap[1];?></option>
			
                <?PHP 	    
                    }						
                ?>
            </select>  

    </div>
    
      <div class="modal-footer">
        <button type="button" id="btn_reporte1" class="btn btn-primary">Generar Reporte</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>