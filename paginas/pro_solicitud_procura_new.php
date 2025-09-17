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


<!-- Bootstrap core CSS -->
<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">

<!-- DataTables 
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"></script>
-->

<!-- Bootstrap CSS 
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
-->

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
<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>
	
    <div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Solicitudes Procura</strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container">
        <div class="row">
          <div id="div1" class="column">
                <div class="input-group">
                    
                     <select id="cbo_area_solicita" onChange="javascript:llenar_cbo_solicitud(this)" onClick="javascript:llenar_cbo_solicitud(this)"  class="form-control-sm"  aria-label="Selecione la Gerencia" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">                            
                    <option value="<?PHP echo $cbo_area_solicita; ?>">Area Solicitante</option>
                    
                    <?PHP 
                    $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].SP_BUS_AREA_SOLICITANTE 0";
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
                    <option value="<?PHP echo $rowa[0];?>"><?PHP echo $rowa[1].'<strong> &rarr;  '.$rowa[3].'</strong>';?></option>
                    <?PHP }?>
                </select>                     

                </div>
                <div class="input-group">
                
                  <select name="cbo_solictud" onChange="javascript:busca_solicitud(this)" onClick="javascript:busca_solicitud(this)" class="form-control-sm"  id="cbo_solictud" aria-label="Solicitud" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">
                	<option value="<?PHP echo $cbo_solictud; ?>">Solicitud</option>
                </select>                
              </div>
            </div>
          <div id="div2" class="column">
                <div class="button-group">
                  <button  id="btn_aprobar" 	type="button" class="boton btn btn-primary btn-sm"  data-toggle="tooltip"><strong>Aprobar</strong></button>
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
        <th rowspan="2" scope="col"><button  id="btn_limpiar" 	type="button" class="btn btn-info"  title="Limpiar" ><i class="fa fa-eraser fa-2x" 	aria-hidden="true"></i></button></th>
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
<script>
$(document).ready(function(){	

	$("#btn_limpiar").click(function(){
		limpiar_elemento();
	});


	//btn_aprobar
	$("#btn_aprobar").click(function(){
		
		
		var cbo_area_solicita = $('#cbo_area_solicita').val();	
		var cbo_solictud = $('#cbo_solictud').val();
		
		var solicitud = $('#cbo_solictud').val();	
		
		
		if(cbo_area_solicita == 0 || cbo_solictud == 0){
			 toastr.error("Error debe  -- <b> Selecionar una  --  AREA / SOLICITUD   --  para poder  Modificar <b/> --", "Error !!!", {
			  "showDuration": "50",
			  "hideDuration": "500",
			  "timeOut": "2000",
			  "extendedTimeOut": "1000",
			  "preventDuplicates": true,
			  "onclick": null,
			  "progressBar": true,
			  "positionClass": "toast-top-full-width"
			});			
			setTimeout(function(){}, 2000);
			if(cbo_area_solicita == 0)
				$('#cbo_area_solicita').focus();
			else if(cbo_solictud == 0)
				$('#cbo_solictud').focus();
				
			return false;			
		}		
		
		
		
		////////////////////////////////
		// vantana modal para aprobar //
		///////////////////////////////
		
		bootbox.confirm({
				title: 'Mensaje de Advertencia !!!'  ,
				centerVertical: true,
				size: 'large',
				message: '<div style="border: 1px solid grey; padding: 10px; text-align: center; width: 100%;">Esta seguro de <strong> << Aprobar >> </strong> la Solicitud <strong>' + solicitud + ' </strong></div>',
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
						
							
							// ajax para aprobar solicitud cambio a STATUS 2
								
								$.ajax({
								type: "POST",
								dataType:"html",
								url: "../datos/act_solicitud_x_procura.php",
								data:"cbo_solictud="+$("#cbo_solictud").val()+
									 "&status_SP="+2, // solicitud aprobada
								cache: false,			
								success: function(result) {	
								//alert(result);
								
									if(result == 1){						
					
										toastr.success('Datos Aprobados con Exito !!!', "Mensaje !!!", {
										"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
										setTimeout(function(){}, 5000);
										
										// recargar pagina
									$("#main-content").empty();				
									$('#main-content').load("../paginas/pro_solicitud_procura_new.php");
					
										
									}		
								},			
								error: function(error) {				
									alert("Problemas con la pagina OPE_ACT_STATUS_SOLICITUD_PROCURA ... comuniquese con el Personal de Sistemas !!!" + error);
									}		
								});	
						}
				}
				});

	
	}); // fin btn_aprobar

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
			  "positionClass": "toast-top-full-width"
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
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
					setTimeout(function(){}, 5000);
					
					busca_solicitud();					
				}		
			},			
			error: function(error) {				
				alert("Problemas con la pagina act_solicitud_x_item ... comuniquese con el Personal de Sistemas !!!" + error);
				}		
			});	
			
			
		});	// fin boton aceptar
	

		
	}); //fin btn_modificar
	
	

}); // fin document.ready




//$('#myModal').on('show.bs.modal', function (e) {
//  var id = $(e.relatedTarget).data().id;
//  alert(id);
//  $(this).find('.modal-title').text(id);
//});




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