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
if(isset($_GET['cbo_solictud'])){
	$cbo_solictud = $_GET['cbo_solictud'];}


$cbo_area_solicita = 0; 
if(isset($_GET['cbo_area_solicita'])){
	$cbo_area_solicita = $_GET['cbo_area_solicita'];}
	
$status = 0; 
if(isset($_GET['status'])){
	$status = $_GET['status'];}
	
	
if($status == 0){
	$ststus_texto = '';
}else if($status == 2){
	$ststus_texto = 'Solicituda Aprobada';
}
	


//$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].SP_BUS_AREA_SOLICITANTE ".$cbo_area_solicita;
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_AREA_SOLICITANTE_x_SOLICITUD] ".$cbo_area_solicita;
//echo $qry.'<br>';
$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
if (! $rst) {  
	echo "Error en la ejecución de la instrucción ".$qry.".\n";
	die( print_r2( sqlsrv_errors(), true));  
	exit;
}

// verifico que el usuario exista con esa cedula
$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_SOLICITUD_X_CODIGOSP] ".$cbo_solictud;
//echo $qry1;
$rst1 = sqlsrv_query( $conn, $qry1, array(), array("Scrollable"=>"buffered"));
if (! $rst1) {  
   echo "Error en la ejecuci�n de la instrucci�n ".$qry1.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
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

 .blink {
	animation: blinker 1s linear infinite;
	color: red;
	font-size: 20px;
}

@keyframes blinker
{
  50% {
	  opacity: 0;
	}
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

<!-- Bootstrap core CSS -->
<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">

<!-- DataTables -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">


    
</head>
<script>




$(document).ready(function(){	
	// limpiar

	// envia datos a la funcion ///////////////////////////
		var solictud =  $('#cbo_solictud').val()
		busca_solicitud(solictud)	
	//////////////////////////////////////////////////////
	
	
	//btn_modificar
	$("#btn_modificar").click(function(){

				
		var cbo_solictud = $('#cbo_solictud').val();	
		var txt_id_item = $('#txt_id_item').val();		
		if(txt_id_item == ''){
			 toastr.error("Error debe  -- <b> Selecionar un  --  ITEM --  para poder  Modificar <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-bottom-full-width"
        	});			
			setTimeout(function(){}, 2000);
			$('#cbo_area_solicita').focus();
			return false;						
		}
		

	 $('#div_alerta').prepend(ventana_modal(cbo_solictud,txt_id_item,'MODIFICAR','Desea realmente Modificar el ITEM <'+ txt_id_item + '> para la Solicitud <'+ cbo_solictud + '>',1));	
		 

		//btn_modal_aceptar
		$('#btn_modal_aceptar').on('click', function(){
			
			//ajax que guarda y modifica
			$.ajax({
			type: "POST",
			dataType:"html",
			url: "../datos/act_solicitud_x_item.php",
			data:"txt_id_item="+$("#txt_id_item").val()+
			 	 "&cbo_solictud="+$("#cbo_solictud").val()+
			 	 "&txt_bulto="+$("#txt_bulto").val()+
			 	 "&txt_paquete="+$("#txt_paquete").val()+
			 	 "&txt_unidad="+$("#txt_unidad").val()+
				 "&status="+1,
			 //"&txt_tipo="+$("#txt_tipo").val(),
			cache: false,			
			success: function(result) {	
			resultado=result.split("/");
			//alert(result);
			
				if(result == 1){						

					toastr.success('Datos Modificados con Exito !!!', "Mensaje !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
					setTimeout(function(){}, 5000);
					
					busca_solicitud(solictud);					
				}		
			},			
			error: function(error) {				
				alert("Problemas con la pagina act_solicitud_x_item ... comuniquese con el Personal de Sistemas !!!" + error);
				}		
			});	
			
			
		});	// fin boton aceptar
	

		
	}); //fin btn_modificar
	
	

}); // fin document.ready




function ventana_modal(valor1,valor2,titulo,mensaje,boton)
{		
	var vmodal;		
	vmodal = '';
	vmodal +='<div id="myModal" data-backdrop="static" data-keyboard="false" style="margin-top: 200px; margin-left:350px" class="modal modal-lg modal-centered">';
	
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




function PaseValor(items,c_codigo,descrip,bulto,paquete,unidad){	
	
	$('#txt_id_item').val(items);
	$('#txt_c_codigo').val(c_codigo);
	$('#txt_descripcion').val(descrip);
	$('#txt_bulto').val(bulto);
	$('#txt_paquete').val(paquete);
	$('#txt_unidad').val(unidad);
	
}

function busca_solicitud(valorSolicitud){
	
		limpia_solicitud();		
		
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

<body>
<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>
	
    <div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Modifica  Solicitudes Procura</strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container">
        <div class="row">
          <div id="div1" class="column">
                <div class="input-group">
                    <select id="cbo_area_solicita" disabled="true"  class="form-control form-control-sm" aria-label="Selecione la Gerencia">                            
                    <?PHP 
                        while( $rowa = sqlsrv_fetch_array($rst)) {  ?>                    
                    <option value="<?PHP echo $rowa[0];?>"><?PHP echo $rowa[1];?></option>
                    <?PHP }?>
                    </select>                
                </div>
                <div class="input-group">
                
                <select name="cbo_solictud" disabled="true" class="form-control form-control-sm" id="cbo_solictud" aria-label="Selecione la Gerencia">
          	       <?PHP
            		    while( $rowa1 = sqlsrv_fetch_array($rst1)) {  ?>                    
            		    <option value="<?PHP echo $rowa1['codigo_SP'];?>"><?PHP echo $rowa1['codigo_SP'];?></option>
             	   <?PHP }?>
                
                
                </select>             
              </div>
          </div>
          <div id="div2" class="column">
                <div class="button-group">
					<div style="" class="blink"><?PHP echo $ststus_texto;?></div>
                </div>
          </div> 

  <div  id="nro2" class="full-width table-responsive">
  
    <!-- Segundo div interno con 6 inputs uno al lado del otro -->
	<table width="200" border="0" cellspacing="1" cellpadding="1">
      <tr>
        <th scope="col"><span class="badge badge-primary">Item</span></th>
        <th scope="col"><span class="badge badge-primary">Codigo</span></th>
        <th scope="col"><span class="badge badge-primary">Descrip.</span></th>
        <th scope="col"><span class="badge badge-primary">Uni.xEmp</span></th>
        <th scope="col"><span class="badge badge-primary">Cant.Emp.</span></th>
        <th scope="col"><span class="badge badge-primary">Can.Und.</span></th>
        <th rowspan="2" scope="col">&nbsp;&nbsp;&nbsp;</th>
        <th rowspan="2" scope="col">        
        <button  id="btn_modificar" type="button" class="boton_modificar btn btn-success btn-sm" 	data-toggle="modal" data-target="#myModal"  title="Modificar"><strong>Modificar</strong></button></th>
        <th rowspan="2" scope="col">&nbsp;&nbsp;&nbsp;</th>        
      </tr>
      <tr>
        <td><input id="txt_id_item" 	class="input" 			disabled type="text"></td>
        <td><input id="txt_c_codigo" 	class="input_c_codigo"  disabled type="text"></td>
        <td><input id="txt_descripcion" class="input_descrip"	disabled type="text"></td>
        <td><input id="txt_bulto"  	onClick="inputCharacters()" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" onKeyPress="return solonumeros(event)" class="input" type="number" step="1" min="1" max="99" maxlength="2" onFocus="this.style.backgroundColor='#DDFEDA'" onBlur="this.style.backgroundColor='white'"></td>
        <td><input id="txt_paquete" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" onKeyPress="return solonumeros(event)" class="input" type="number" step="1" min="1" max="99" maxlength="2" onFocus="this.style.backgroundColor='#DDFEDA'" onBlur="this.style.backgroundColor='white'"></td>
        <td><input id="txt_unidad"  oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" onKeyPress="return solonumeros(event)" class="input" type="number" step="1" min="1" max="99" maxlength="2" onFocus="this.style.backgroundColor='#DDFEDA'" onBlur="this.style.backgroundColor='white'"></td>
        </tr>
	</table>
        
		
		
  </div>

<div id="nro3" class="card border-secondary mb-3 full-width table-responsive">
  <div class="card-header">SOLICITUD</div>
  <div class="card-body text-secondary">
      <table  id="tb_datos" class="display compact table table-hover table-striped" style="width:100%">
            
          
      </table>
  </div>
</div>

</div>
</div>

<script src="//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"></script>
<!--MODAL-->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!--FIN MODAL-->

<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 

</body>
</html>