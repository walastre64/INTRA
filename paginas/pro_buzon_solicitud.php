<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();


$cbo_area_solicita = 0;
if(isset($_POST['cbo_area_solicita'])){
	$cbo_area_solicita = $_POST['cbo_area_solicita'];}

$id_usuario =  $_SESSION['id'];
	
	
//echo $id_usuario;

?>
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
    <!-- Bootstrap core CSS -->


    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">



<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script src="//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"></script>


<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

<style type="text/css">

#nro1{
	padding-top:5px;	
	height: 50px;
	padding-bottom:20px;
}

#nro2,nro3 { 
	display: block;
	height: 100px;
	padding-top:20px;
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

.pointer {cursor: pointer;}

.innerTable { display: none; }
.outerTable tr:hover .innerTable { display: table; }


#div_alert {
    display: grid; 
    justify-content: center;
    align-items: center;
}

#div_alert p {

    text-align: center;
	font-size: 18px;
}

</style>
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
							"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				

							// RECARGAR LA PAGINA !!!						
							$("#contenedor").empty();
							$('#contenedor').load('../paginas/pro_buzon_solicitud.php');
							
									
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
</head>

<body>
<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>

<div id="1"> <!-- inicio -->
 
	 <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
		<!--<h3 class="h3 text-dark">Base de Datos </h3><span class="fa-twitter fa"></span> -->
		<h4 id="titulo_pantalla" class="text-light"><strong>Listado de Solicitudes</strong></h4>
		<span style="text-align:right" class="contorno fa fa-book fa-2x text-light"></span>
	 </div>	<!-- fin div_totulo -->


<div id="contenedor_new" class="container border border-info">
   

    <div id="nro1" class="flex-container">
        <!-- Primer div interno con dos inputs tipo select -->



		<table width="651"  border="0" cellpadding="0" cellspacing="8">
  <tr>
    <td width="122">Area Solicitante</td>
    <td width="165">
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
    <td width="162" style="padding-left:20px;"><button  id="btn_buscar"  style="padding-bottom:10px;" type="submit" class="btn btn-success" data-toggle="tooltip" title="Buscar" ><i class="fa fa-search fa-2x" aria-hidden="true"></i></button></td>
       
  </tr>
  </table>
	  </div>

<div id="nro3" class="card border-secondary mb-3" style="max-width: 300rem;">
  <div class="card-header">SOLICITUDES</div>
      <div class="card-body text-secondary">
	<!--<table class="table table-sm table-bordered  table-hover"> -->
    <table id="tb_solicitudes" class="outerTable table table-sm table-bordered table-hover" border="1">
       

	 </table> 
      </div>
  </div>
</div>

<!-- FIN MODAL -->
<script>




function enviarPagina(solictud,area_solicita){

  //alert(area_solicita +' '+ solictud );
	
	if(area_solicita != 0){
	
	  $.ajax({
		type:"GET",
		url: "../datos/pro_solicitud_procura_get_new.php",
	
		success: function() {
		 //window.location.href = "../datos/pro_solicitud_procura_get.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita;
		
		//alert(area_solicita);
		$("#contenedor").empty();				
		$('#contenedor').load("../datos/pro_solicitud_procura_get_new.php?cbo_solictud="+solictud+"&cbo_area_solicita="+area_solicita);		  
		  
		  
		}
	  });
	}else{
		toastr.error('Debe Selecionar un Area ' , "Error !!!", {
		"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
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
	
			$("#contenedor").empty();				
			$('#contenedor').load("../paginas/pro_analisis_nde_new.php");		 
			// AQUI SE CREA EL PDF
			// window.open ("../datos/NDE_get.php?solicitud="+solicitud+"&tipo="+tipo, '_self'); 
			
			  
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
				"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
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