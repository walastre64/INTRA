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


<style type="text/css">
.container{
	padding:15px;
	
}	

</style>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	<meta http-equiv="Content-type" content="text/html"; charset="UTF-8"/>
	<meta http-equiv="content-type" content="text/html"; charset="ISO-8859-1"/>
	<meta http-equiv="Content-Type" content="text/html;" charset="utf-8"/>
    
	
    <!-- Required meta tags -->
    <meta charset="utf-8">	
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no, user-scalable=no">
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Pragma"  content="no-cache" />
    
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">    
    
    <!-- Bootstrap core CSS -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">


</head>
<body>

<div id="1"> <!-- inicio -->
 
	 <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
		<!--<h3 class="h3 text-dark">Base de Datos </h3><span class="fa-twitter fa"></span> -->
		<h4 id="titulo_pantalla" class="text-light"><strong>Solicitudes - NDE </strong></h4>
		<span style="text-align:right" class="contorno fa fa-book fa-2x text-light"></span>
	 </div>	<!-- fin div_totulo -->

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
                      					&nbsp;&nbsp;  <button  id="btn_editar" 		onClick="javascript:enviarPagina('<?PHP echo $rowusu['codigo_SP'];?>','<?PHP echo $rowusu['id_area_solicita'];?>','<?PHP echo $rowusu['status'];?>')" 	type="button" class="btn btn-info btn-sm" 	data-toggle="tooltip" title="Editar" 	<?PHP echo $valorstatus?> >	<i class="fa fa-file-zip-o fa-1x" 			aria-hidden="true"></i></button> 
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
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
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
		url: "../datos/pro_solicitud_procura_get.php",
	
		success: function() {
		 //window.location.href = "../datos/pro_solicitud_procura_get.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita;
		$("#contenedor").empty();				
		$('#contenedor').load("../datos/pro_solicitud_procura_get.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita+"&status="+status);		  
		  
		  
		}
	  });
	}else{
		toastr.error('Debe Selecionar un Area ' , "Error !!!", {
		"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
		return false;
	
			
	}

}


$('#tb_solicitudesxNDE').DataTable({
    language: {
        url: '//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json'
    }	
});


$(document).ready(function () {

	new DataTable('#tb_solicitudesxNDE');

	new DataTable('#tb_solicitudesxNDE', { order: [[0, 'asc']] // Ordena por la primera columna (índice 0) en orden ascendente	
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
							"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				

							// RECARGAR LA PAGINA !!!						
							$("#contenedor").empty();
							$('#contenedor').load('../paginas/pro_analisis_nde.php');
							
									
						}else{
							toastr.error('Error Eliminando la Solicitud !!!' , "Error !!!", {
							"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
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


<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 

<!--MODAL-->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!--FIN MODAL-->

</body>
</html>
