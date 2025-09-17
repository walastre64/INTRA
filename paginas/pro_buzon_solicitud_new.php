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

$cbo_area_solicita = 0;
if(isset($_POST['cbo_area_solicita'])){
	$cbo_area_solicita = $_POST['cbo_area_solicita'];}

$id_usuario =  $_SESSION['id'];

?>
<style type="text/css">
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

	<!-- Bootstrap CSS 
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> 
    --> 
	 <!-- jQuery 
	<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    -->
    <!-- Bootstrap JS 
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	--> 
	<!--
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
	--> 


<!-- Bootstrap core CSS -->
<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">


</head>
<body>
 
<body>
<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>
	
    <div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Listado de Solicitudes</strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container">
        <div class="row">
          <div id="div1" class="column">          
            <table width="651"  border="0" cellpadding="0" cellspacing="8">
              <tr>
                <td width="191">Area Solicitante</td>
                <td width="336">
                  <select id="cbo_area_solicita" onChange="javascript:limpiar_solicitud(this)"  class="form-control form-control-sm" aria-label="Areas Solicitante">                            <option value="<?PHP echo $cbo_area_solicita; ?>">--</option>
                    
                    <?PHP 
						//$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].SP_BUS_AREA_SOLICITANTE 0";
						$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_OPE_BUS_AREA] ".$id_usuario;
						//echo $qry;
						$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
						if (! $rst) {  
							echo "Error en la ejecución de la instrucción ".$qry.".\n";
							die( print_r2( sqlsrv_errors(), true));  
							exit;
						}
						while( $rowa = sqlsrv_fetch_array($rst)) {                             
							//$gerencia = $gerencia."/". $rowg[3]; 
                                                
                                                ?>                    
                    <option value="<?PHP echo $rowa[2];?>"><?PHP echo $rowa[3];?></option>
                    <?PHP }?>
                    </select>    
                  </td>
                <td width="92" style="padding-left:20px;"><button  id="btn_buscar"  style="padding-bottom:10px;" type="submit" class="btn btn-success" data-toggle="tooltip" title="Buscar" ><i class="fa fa-search fa-2x" aria-hidden="true"></i></button></td>
              </tr>
              </table>          
          
          </div>
          <div id="div2" class="column"></div> 

  <div  id="nro2" class="full-width table-responsive">
  
  </div>

<div id="nro3" class="card border-secondary mb-3 full-width table-responsive">
  <div class="card-header">SOLICITUDES</div>
  <div class="card-body text-secondary">
	  <table  id="tb_solicitudes" class="display compact table table-hover table-striped" style="width:100%">

          
      </table>
  </div>
</div>

</div>
</div>

<script>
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
					var status_SP = 0
			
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
							$("#main-content").empty();
							$('#main-content').load('../paginas/pro_buzon_solicitud_new.php');
							
									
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




function enviarPagina(solictud,area_solicita){

 // alert(area_solicita +' '+ solictud );
	
	if(area_solicita != 0){
	
	  $.ajax({
		type:"GET",
		url: "../datos/pro_solicitud_procura_get_new.php",
	
		success: function() {
		 //window.location.href = "../datos/pro_solicitud_procura_get.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita;
		
		//alert(area_solicita);
		$("#main-content").empty();				
		$('#main-content').load("../datos/pro_solicitud_procura_get_new.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita);		  
		  
		  
		}
	  });
	}else{
		toastr.error('Debe Selecionar un Area ' , "Error !!!", {
		"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
		return false;
	
			
	}
}


function limpiar_solicitud(){
	
	$("#tb_solicitudes").html('');	
}

function NDE(solicitud,tipo){
	
	
	//alert(solictud)
	if(tipo == 1){
		if(solicitud != 0){
		
		  $.ajax({
			type:"GET",
			url: "../datos/formato_solicitud_pdf",
		
			success: function() {
	
			$("#main-content").empty();				
			$('#main-content').load("../paginas/pro_analisis_nde_new.php");		 
			// AQUI SE CREA EL PDF
			// window.open ("../datos/NDE_get.php?solicitud="+solicitud+"&tipo="+tipo, '_self'); 
			
			  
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


$(document).ready(function(){	

//btn_buscar
	$("#btn_buscar").click(function(){
		
		//pasar valor area solicitante
		var cbo_area_solicita = document.getElementById('cbo_area_solicita').value;		
		var texto = $("#cbo_area_solicita").find('option:selected').text(); 

		$.ajax({
		type: "POST",
		dataType:"html",
		url: "../datos/bus_solicitud_x_area.php",
		data:"cbo_area_solicita="+cbo_area_solicita,
		beforeSend: function(){
		setTimeout('',50);
			$("#tb_solicitudes").html('');		
		},
		cache: false,			
		success: function(result) {	
			//alert(result);		
			if(result!=0)
			{
				$("#tb_solicitudes").append(result);	
			}else{
				toastr.error('Datos no Encontrados para el < Area Solicitada > ' + texto + ' !!!' , "Error !!!", {
				"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
				return false;				
			}
				
		
		},			
		error: function(error) {				
			alert("Problemas con la pagina [OPE_BUS_ITEM_X_SOLICITUD] ... comuniquese con el Personal de Sistemas !!!" + error);
			}		
		});	
		
		
		
	}); 

}); // fin document.ready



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
