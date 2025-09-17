<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

$cbo_solictud = 0;
if(isset($_POST['cbo_solictud'])){
	$cbo_solictud = $_POST['cbo_solictud'];}

$txt_id_item = '';
if(isset($_POST['txt_id_item'])){
	$txt_id_item = $_POST['txt_id_item'];}

$cbo_area_solicita = 0;
if(isset($_POST['cbo_area_solicita'])){
	$cbo_area_solicita = $_POST['cbo_area_solicita'];}


$qryt = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [OPE_CANTIDA_SOLICITUD_APROBADA] ";
$rstt = sqlsrv_query( $conn, $qryt, array(), array("Scrollable"=>"buffered"));
if (! $rstt) {  
   echo "Error en la ejecución de la instrucción ".$qryt.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}
	while( $rowt = sqlsrv_fetch_array( $rstt) ){
		$cantidadTotal = $rowt['CANTIDAD'];
	} 

?>
<style>
	.container {
		display: flex;
		flex-direction: column;
		align-items: center;
		margin: 10px;
	}
	.row { 
		display: flex;
		width: 100%;
		justify-content: space-between;
	}
	.column {
		display: flex;
		flex-direction: column;
		width: 48%;
	}
	.full-width {
		width: 100%;
	}
	.input-group {
		margin-bottom: 10px;
	}
	.button-group {
		margin-bottom: 10px;
	}


	.table {
	  border-collapse: collapse; border: 1px solid #ccc;
	  margin-top: 25px;
	}
	.table thead th {
	  background-color: #f2f2f2;
	  font-weight: 500;
	}
	.table thead th,
	.table tbody td {
	  color: #333;
	  font-family: 'segoe ui';
	  font-size: 14px;
	  padding: .5rem .65rem;
	}
	.table thead th:not(:last-of-type),
	.table tbody td:not(:last-of-type) {
	  border-right: 1px solid #ccc;
	}
	.table thead tr,
	.table tbody tr:not(:last-of-type) {
	  border-bottom: 1px solid #ccc;
	}

	
	.table-responsive { 
		overflow-x: auto; 
	} 
	.table th, .table td { 
		white-space: nowrap; 
	}				

	.resaltar{
		font-weight: bold;	
		text-shadow: white 0.1em 0.1em 0.2em;
	}

	#div1{
		padding-top:25px;
		padding-left:25px;	
		padding-right:25px;
		background-color: #f0f0f0;
	}	

	#div2{
		padding-top:15px;
		padding-left:15px;	
		background-color: #f0f0f0;
	}
	#div_tabla{
		padding-top:15px;
		background-color: #f0f0f0;
	}		

	.boton {
		min-width: 200px;
		font-weight: bold;
		text-shadow: black 0.1em 0.1em 0.2em;
	}

	.boton_modificar {
		min-width: 100px;
		font-weight: bold;
		text-shadow: black 0.1em 0.1em 0.2em;
	}

.input {
  width: 50px;
  height: 30px;
  background:#FFF;
  text-align: center;
}

.input_c_codigo {
  width: 70px;
  height: 30px;
  background:#FFF;
}

.input_descrip {
  width:500px;
  height: 30px;
  background:#FFF;
}


.flex-container > div {
 
  margin: 10px;
  padding:5px;
  border: 1px solid black;
}

.contenedor_new {
	display: flex;  	
	width: 100%;
}

.blinking{
    animation:blinkingText 1.2s infinite;
	 /*background-color:red;*/
}
@keyframes blinkingText{
    0%{     color: #000;    }
    49%{    color: #000; }
    60%{    color: transparent; }
    99%{    color:transparent;  }
    100%{   color: #000;    }
}

	
	.table-responsive { 
		overflow-x: auto; 
	} 
	.table th, .table td { 
		white-space: nowrap; 
	}

.input_descrip {
  width:350px;
  height: 30px;
  background:#FFF;
}

#nro3 { 
	margin-top:20px;
}
	
	
</style>
<html lang="es"> 
<head> 
	<meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

	<!-- Bootstrap CSS --> 
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> 
	 <!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <!-- Bootstrap JS --> 
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<!-- Bootstrap core CSS -->
<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">


<script>

function ventana_modal(valor1,valor2,titulo,mensaje,boton)
{		
	var vmodal;		
	vmodal = '';
	vmodal +='<div id="myModal" data-backdrop="static" data-keyboard="false" style="margin-top: 200px; margin-left:450px" class="modal modal-lg modal-centered">';
	
	vmodal +='	<div id="div_modal_content" class="modal-content" >';
	
	vmodal +='		<div id="14" class="modal-header" style="background-color:#F2BD47;">';
	vmodal +='			<h6 id="titulo" class="modal-title">'+titulo+'</h6>';
	vmodal +='			<button type="button" class="close" data-dismiss="modal">&times;</button>';
	vmodal +='		</div>';
	
	
	vmodal +='		<div id="div_cuerpo_modal" class="modal-body" style="align-items: center;">';
	vmodal +='			<p style="text-align: center;" id="mensaje">'+mensaje+'</p>';
	vmodal +='		</div>';
	
	
		vmodal +='	   <div id="15" class="modal-footer" style="background-color:#b1d8eb;">';
		vmodal +='   		<button id="btn_modal_aceptar"  type="button" class="btn btn-primary"   data-dismiss="modal" data-backdrop="false" >Aceptar</button>';
		vmodal +='			<button id="btn_modal_cancelar" type="button" class="btn btn-secondary" data-dismiss="modal" data-backdrop="false" >Cancelar</button>';
		vmodal +='	   </div>';
	
	
	vmodal +='</div>';
	vmodal +='</div>';
	vmodal +='</div>';		
	
	return vmodal
}


function limpiar_elemento(){

	$('#txt_id_item').val('');
	$('#txt_c_codigo').val('');
	$('#txt_descripcion').val('');
	$('#txt_bulto').val('');
	$('#txt_paquete').val('');
	$('#txt_unidad').val('');
	$('#cbo_area_solicita').val(0);
	$('#cbo_solictud').val(0);
	$("#tb_datos").html('');
	

}

function PaseValor(items,c_codigo,descrip,bulto,paquete,unidad){	
	
	$('#txt_id_item').val(items);
	$('#txt_c_codigo').val(c_codigo);
	$('#txt_descripcion').val(descrip);
	$('#txt_bulto').val(bulto);
	$('#txt_paquete').val(paquete);
	$('#txt_unidad').val(unidad);
	
}

function busca_solicitud(){
	
		limpia_solicitud();
		
		var valorSolicitud = document.getElementById('cbo_solictud').value;
			
		
		 var tb_datos = $('#tb_datos');
		
		if(valorSolicitud > 0){
			
		//ajax que busca solicitudes x areas
		$.ajax({
		type: "POST",
		dataType:"html",
		url: "../datos/bus_solicitd.php",
		data:"valorSolicitud="+ valorSolicitud,
		cache: false,			
		success: function(result) {
		datos = JSON.parse(result) 	
			//alert(result)	
			///if(datos != 0){								
				
			$("#tb_datos").html(datos.datos)	
				
				
			//}else{
				//return false;			
			//}		
		},			
		error: function(error) {				
			alert("Problemas con la pagina Bus_solicitud_x_area ... comuniquese con el Personal de Sistemas !!!" + error);
			}		
		});	// fin ajax  solicitudes x areas
					
			
			
		}else{
			
			
		
		}
	
}

function limpia_solicitud(){
	$('#txt_id_item').val('');
	$('#txt_c_codigo').val('');
	$('#txt_descripcion').val('');
	$('#txt_bulto').val('');
	$('#txt_paquete').val('');
	$('#txt_unidad').val('');
	$("#tb_datos").html('');
}

function limpiar(){

	$('#txt_id_item').val('');
	$('#txt_c_codigo').val('');
	$('#txt_descripcion').val('');
	$('#txt_bulto').val('');
	$('#txt_paquete').val('');
	$('#txt_unidad').val('');
	$('#cbo_solictud').val(0);
	$("#tb_datos").html('');
}

function llenar_cbo_solicitud()
{
	
	limpiar();
	var valorArea = document.getElementById('cbo_area_solicita').value;
	
	if(valorArea > 0)
	{
	
		//ajax que busca solicitudes x areas
		$.ajax({
		type: "POST",
		dataType:"html",
		url: "../datos/bus_solicitdxarea.php",
		data:"valorArea="+ valorArea,
		cache: false,			
		success: function(result) {
		datos = JSON.parse(result) 	
			//alert(result)	
			if(datos != 0){		
				//llena cbo con array
				$("#cbo_solictud").html(datos.datos)			
			}else{
				return false;			
			}		
		},			
		error: function(error) {				
			alert("Problemas con la pagina Bus_solicitud_x_area ... comuniquese con el Personal de Sistemas !!!" + error);
			}		
		});	// fin ajax  solicitudes x areas
		
	}	
}

</script>
    
</head>
<body>
<div id="1"> <!-- inicio -->
 
 <div class="content-wrapper">

	 <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
		<!--<h3 class="h3 text-dark">Base de Datos </h3><span class="fa-twitter fa"></span> -->
		<h4 id="titulo_pantalla" class="text-light"><strong>Solicitudes - NDE </strong></h4>
		<span style="text-align:right" class="contorno fa fa-book fa-2x text-light"></span>
	 </div>	<!-- fin div_totulo -->

<div id="contenedor_new" class="full-width-div border border-info"> 
    <div class="container">
      
      <p>Cantidad de Ordenes creadas en Analisis para la creacion de Nota de Entrega: <strong><?PHP echo $cantidadTotal;?></strong></p>  
           
    
    <div style="background-color:#FFF; padding:10px;" class="table-responsive">
    <table id="tb_solicitudesxNDE" class="table-bordered table-hover table-sm display compact" style="width:90%">
            <thead>
                <tr>
                    <th>Area</th>
                    <th>Solicitud</th>
                    <th>Items</th>
                    <th>FechaC</th>
                    <th>FechaM</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                    
                    <?PHP 
                    
                    
                    $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [OPE_SOLICITUD_STATUS_APROBADAS] ";
                    $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
                    if (! $rst) {  
                       echo "Error en la ejecución de la instrucción ".$qry.".\n";
                       die( print_r2( sqlsrv_errors(), true));  
                       exit;
                    }
                    
                    while( $rowusu = sqlsrv_fetch_array( $rst) ) 
                    {
                                    
                       if($rowusu['status'] == 3)
                            $valorstatus = "disabled";
                        else
                            $valorstatus = "";	
                    ?>   
                       <tr >
                         <th><?PHP echo $rowusu['area_solicita'];?></th>
                         <td  style="text-align: center;"><?PHP echo $rowusu['codigo_SP'];?></td>
                          <td style="text-align: center;"><?PHP echo $rowusu['items'];?></td>
                          
                          <td style="text-align: center;"><?PHP echo $rowusu['fecha_crea'];?></td>
                          <td style="text-align: center;"><?PHP echo $rowusu['fecha_mod'];?></td>
                          <td style="text-align: center;">
                                            <?PHP if($rowusu['status'] == 2) {?>
                                                          
                                                          <button  id="btn_nde" 		onClick="javascript:Modal_NDE('<?PHP echo $rowusu['codigo_SP'];?>')"																					type="button" class="btn btn-warning btn-sm" 	data-toggle="tooltip" title="NDE" 		<?PHP echo $valorstatus?> >	<i class="fa fa fa-check-square-o fa-1x" 	aria-hidden="true"></i> </button> 
                                            &nbsp;&nbsp;  <button  id="btn_editar" 		onClick="javascript:enviarPagina('<?PHP echo $rowusu['codigo_SP'];?>','<?PHP echo $rowusu['id_area_solicita'];?>','<?PHP echo $rowusu['status'];?>')" 	type="button" class="btn btn-info btn-sm" 		data-toggle="tooltip" title="Editar" 	<?PHP echo $valorstatus?> >	<i class="fa fa-file-zip-o fa-1x" 			aria-hidden="true"></i></button> 
                                            &nbsp;&nbsp;  <button  id="btn_eliminar" 	onClick="javascript:eliminar_solicitrud(<?PHP echo $rowusu['codigo_SP'];?>)"																		  	type="button" class="btn btn-danger btn-sm" 	data-toggle="tooltip" title="Eliminar" 	<?PHP echo $valorstatus?> >	<i class="fa fa-close fa-1x" 				aria-hidden="true"></i></button>
                                            <?PHP }else if($rowusu['status'] == 3){?>
                                            &nbsp;&nbsp;  <i id="btn_cerrarda" onClick="javascript:NDE('<?PHP echo $rowusu['codigo_SP'];?>',0);" class="fa fa-lock fa-2x" 	aria-hidden="true" title="NDE Cerrada"></i>
                                            <?PHP }else if($rowusu['status'] == 4){?>
                                                &nbsp;&nbsp;  <i class="fa fa-times-rectangle-o fa-2x" 	aria-hidden="true" title="Eliminada"></i>
                                            <?PHP }?>
              </tr>							</td>				
                    <?PHP
                    }	  
                    sqlsrv_free_stmt( $rst );  
                    sqlsrv_close( $conn );
                    ?>
    
            </tbody>
            <tfoot>
            </tfoot>
        </table>
       </div>
     </div>
    </div>
    </div>
</div>

<script>

function Modal_NDE(solicitud){

bootbox.confirm({
		title: 'Mensaje de Advertencia !!!'  ,
		centerVertical: true,
		size: 'large',
		message: 'Se Generara la NDE para la Solcitud Nro? ' + solicitud ,
		buttons: {
		cancel: {
		label: '<i class="fa fa-times"></i> Cancel'
		},
		confirm: {
		label: '<i class="fa fa-check"></i> Confirm'
		}
		},
		callback: function (result) { 
		
				// Confirm
				if(result){
					var status_SP = 3 // nde EMITIDA de aprobada
			
					$.ajax({
					type: "POST",
					dataType:"html",
					url: "../datos/eli_solicitud_procura.php",
					data:"codigo_SP="+solicitud+
							 "&status_SP="+status_SP,
					beforeSend: function(){
					setTimeout('',150);			
					},
					cache: false,			
					success: function(result) {	
						//alert(result);		
						if(result ==1)
						{
							NDE(solicitud,1);	
						}else{
							alert("Problemas con la pagina [NDE_GET] ... comuniquese con el Personal de Sistemas !!!" + error);	
						}
						
							
					
					},			
					error: function(error) {				
						alert("Problemas con la pagina [NDE_GET] ... comuniquese con el Personal de Sistemas !!!" + error);
						}		
					});	
					
					
				}
		}
		});


}


function eliminar_solicitrud(solicitud){
	//alert(solictud);

	abreventana_modal(solicitud);
	
}


function NDE(solicitud,tipo){
	
	
	//alert(solictud)
	if(tipo == 1){
		if(solicitud != 0){
		
		  $.ajax({
			type:"GET",
			url: "../datos/prueba_pdf.php",		
			success: function() {	
			$("#contenedor").empty();				
			$('#contenedor').load("../paginas/pro_analisis_nde.php");		 
			 window.open ("../datos/NDE_get.php?solicitud="+solicitud+"&tipo="+tipo, '_self'); 			  
			}
		  });
		}else{
			toastr.error('Debe Selecionar una solicitud ' , "Error !!!", {
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
			return false;
		}
	}else{
		
		 window.open ("../datos/NDE_get.php?solicitud="+solicitud+"&tipo="+tipo, '_blank'); 
	}
}

function enviarPagina(solictud,area_solicita,status){

  //alert(area_solicita +' '+ solictud +' '+ status);
	

	if(area_solicita != 0){
	
	  $.ajax({
		type:"GET",
		url: "../datos/pro_solicitud_procura_get_new.php",
	
		success: function() {
		 //window.location.href = "../datos/pro_solicitud_procura_get.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita;
		$("#main-content").empty();				
		$('#main-content').load("../datos/pro_solicitud_procura_get_new.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita+"&status="+status);		  
		  
		  
		}
	  });
	}else{
		toastr.error('Debe Selecionar un Area ' , "Error !!!", {
		"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
		return false;
	
			
	}

}





$(document).ready(function () {

	new DataTable('#tb_solicitudesxNDE');

	$('#tb_solicitudesxNDE').DataTable({
		language: {
			url: '//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json'
		},
		order: [[1, 'desc']] // Ordena por la segunda columna (índice 1) en orden descendente
	});
	
	
});


function abreventana_modal(solicitud){

bootbox.confirm({
		title: 'Mensaje de Advertencia !!!'  ,
		centerVertical: true,
		size: 'large',
		message: 'Desaa Realmente Eliminar la Solicitud con el Nro? <div id="div_alert"  style="align-items: center;"><p><b>' + solicitud + '<b></p>',
		buttons: {
		cancel: {
		label: '<i class="fa fa-times"></i> Cancel'
		},
		confirm: {
		label: '<i class="fa fa-check"></i> Confirm'
		}
		},
		callback: function (result) { 
		
				// Confirm
				if(result){
					var status_SP = 4 // elimnada luego de aprobada
			
					$.ajax({
					type: "POST",
					dataType:"html",
					url: "../datos/eli_solicitud_procura.php",
					data:"codigo_SP="+solicitud+
							 "&status_SP="+status_SP,
					beforeSend: function(){
					setTimeout('',150);			
					},
					cache: false,			
					success: function(result) {	
						//alert(result);		
						if(result ==1)
						{
							toastr.error('Datos Eliminados con Exito ' , "Informacion !!!", {
							"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				

							// RECARGAR LA PAGINA !!!						
							$("#contenedor").empty();
							$('#contenedor').load('../paginas/pro_analisis_nde.php');
							
									
						}else{
							toastr.error('Error Eliminando la Solicitud !!!' , "Error !!!", {
							"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
							return false;				
						}
							
					
					},			
					error: function(error) {				
						alert("Problemas con la pagina [OPE_ACT_STATUS_SOLICITUD_PROCURA] ... comuniquese con el Personal de Sistemas !!!" + error);
						}		
					});	
					
					
				}
		}
		});

}

</script>

 <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

<!--MODAL-->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!--FIN MODAL-->

<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 


</body>
</html>
