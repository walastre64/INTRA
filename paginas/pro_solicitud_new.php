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

$txt_solicitud = 0;
if(isset($_POST['txt_solicitud'])){
	$txt_solicitud = $_POST['txt_solicitud'];}

$cbo_area_solicita = 0;
if(isset($_POST['cbo_area_solicita'])){
	$cbo_area_solicita = $_POST['cbo_area_solicita'];}	

$txt_codigo_interno = "";
if(isset($_POST['txt_codigo_interno'])){
	$txt_codigo_interno = $_POST['txt_codigo_interno'];}

$txt_status = "";
if(isset($_POST['txt_status'])){
	$txt_status = $_POST['txt_status'];}
	
//////////////////////////////////////////////////////	
// traer el usuario para saber q area hay q cargar //	
//////////////////////////////////////////////////////

$id_usuario =  $_SESSION['id'];
	
$fecha 	= date("d/m/Y"); 
$nombre = $_SESSION['nombre'];
$rol 	= $_SESSION['rol'];


	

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

	.boton {
		min-width: 200px;
		font-weight: bold;
		text-shadow: black 0.1em 0.1em 0.2em;
	}
	.resaltar{
		font-weight: bold;	
		text-shadow: white 0.1em 0.1em 0.2em;
	}
	
	::placeholder {
		color:#007BFF;			
	}	

.celdademarcada{
	border: 1px #666666 solid;
	background-color:#D6D6D6;

}
.celdaAsignado{
word-break: break-all !important;
white-space: nowrap !important;
width : 150px !important;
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
	
	.input {
	  width: 50px;
	  height: 30px;
	}	
	
	.input_busca
	{
		width: 80px;  
	}

	#tb_elemento td {
		border: 1px solid black; 	
	}
	
	.table-responsive { 
		overflow-x: auto; 
	} 
	.table th, .table td { 
		white-space: nowrap; 
	}				

</style>
<html lang="es"> 
<head> 
	<meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
	<!-- Bootstrap CSS
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> 
     --> 
    <!-- jQuery 
	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> 
    --> 
    <!-- Bootstrap JS 
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    --> 
</head>
<body>
	<div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Solicitud de Materiales de Procura</strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  

	<div id="contenedor_new" class="full-width-div border border-info">



    <div class="container">
        <div class="row">
            <div id="div1" class="column">
                <div class="input-group">
                    <input id="txt_solicitud"  value="<?PHP echo $txt_solicitud?>" name="txt_solicitud" type="text" disabled = "disabled" class="resaltar form-control-sm">
                </div>
                <div class="input-group">                	
                    <select id="cbo_area_solicita"  class="txt-sm form-control form-control-sm" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">                            
                    	<option style="color:#007BFF;" value="<?PHP echo $cbo_area_solicita; ?>">Selecione la Gerencia</option>
                        <?PHP                             							
                        $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_OPE_BUS_AREA] ".$id_usuario;
                        echo $qry;
                        $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
                        if (! $rst) {  
                            echo "Error en la ejecución de la instrucción ".$qry.".\n";
                            die( print_r2( sqlsrv_errors(), true));  
                            exit;
                        }
                        while( $rowg = sqlsrv_fetch_array($rst)) {                             
                            //$gerencia = $gerencia."/". $rowg[3]; 
                        
                        ?>                                               
                        <option value="<?PHP echo $rowg[2];?>"><?PHP echo $rowg[3];?></option>                            
                        <?PHP }?>
                    </select>                   
                </div>
            </div>



            
            <div id="div2" class="column">
                <div class="button-group">
                     <button  id="btn_nuevo" 	type="button" class="boton btn btn-primary btn-sm "><strong>Nuevo</strong></button>
                </div>
                <div class="button-group">
                      <button  id="btn_guardar"   type="button" class="boton btn btn-success btn-sm"><strong>Guardar</strong></button> 
                </div>
                <div class="button-group">
                    <button  id="btn_limpiar"   type="button" class="boton btn btn-dark btn-sm"><strong>Limpiar</strong></button>             
                </div>
            </div>

            <div style="flex-direction: column;">
                <?php if($rol == 100 || $rol == 300 ) {?>
                <h7> <br> <a onClick="javascript:verSolicitud()" href="#">>>>> Ver Solcitudes  <<<<</a> </h7>
                <?php }?> 
            </div>            
        </div>
        <div class="full-width table-responsive">

            <table border="0" id="tb_elemento" style="table table-sm table-bordered  table-hover display: inline-block;border-collapse: collapse; border: 1px solid #ccc;margin-top: 25px; margin-bottom:15px;">

                <thead class="table">
                  <tr>
                    <th width="9"   class="celdademarcada celdaAsignado" style="border: 1px #666666 solid">#</th>
                    <th width="85"  class="celdademarcada celdaAsignado" style="border: 1px #666666 solid"><i id="btn_img_busca" class="fa fa-search pointer"></i></th>
                    <th width="90"  class="celdademarcada celdaAsignado" style="border: 1px #666666 solid">Codigo</th>
                    <th width="471" class="celdademarcada celdaAsignado" style="border: 1px #666666 solid">Descripcion</th>
                    <th width="74"  class="celdademarcada celdaAsignado" style="border: 1px #666666 solid">Uni.xEmp</th>
                    <th width="200" class="celdademarcada celdaAsignado" style="border: 1px #666666 solid">Cant. Emp.</th>
                    <th width="71"  class="celdademarcada" style="border: 1px #666666 solid">Can.Und.</th>
                    <th width="80" rowspan="2">

                <button  id="txt_agregar" type="button" class="btn btn-primary btn-sm"  onclick="javascript:agregarFila()"><strong>Agregar</strong></button>
                  </tr>
                  <tr>
                    <th>&nbsp;</th>
                    <th>
                        <div class="form-check">
                          <input class="form-check-input" value="1" tabindex="1"  type="radio" name="opcion" id="opcion1" checked>Codigo
                        </div>
                        <div class="form-check">
                   
                          <input class="form-check-input" value="2" tabindex="2" type="radio" name="opcion" id="opcion2">Descip.
                        </div>                    
                    
                    </th>
                    
                    <th>
                    <input class="input_busca"  onFocus="this.style.backgroundColor='#DDFEDA'"  onBlur="this.style.backgroundColor='white'" maxlength="6" type="text" name="txt_codigo" id="txt_codigo" onKeyPress="return solonumeros(event)">
                    </th>
                    <th style="height:100px;">

           				<input style="width:400px; background:#DDFEDA" list="Lis_stellar" disabled onChange="javascript:getVal()" type="text" name="txt_descripcion" id="txt_descripcion">
                        <datalist id="Lis_stellar">
                            <select id="cbo_descripcion" name="cbo_descripcion">
                                <?PHP 
                                $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC SP_BUS_CODIGO_STELLAR 2,''";
                                $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
                                if (! $rst) {  
                                    echo "Error en la ejecución de la instrucción ".$qry.".\n";
                                    die( print_r2( sqlsrv_errors(), true));  
                                    exit;
                                }
                                while( $rowg = sqlsrv_fetch_array($rst)) {	?> 
                                     <option value="<?PHP echo $rowg[0];?>" ><?PHP echo $rowg[1];?></option>
                                <?PHP }
                        
                                sqlsrv_free_stmt( $rst );  
                                sqlsrv_close( $conn );		
                                
                                ?>
                                
                            </select>
                        </datalist>                        

                    
                    </th>
                    <th><input id="txt_bulto" tabindex="1" onClick="inputCharacters()" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" onKeyPress="return solonumeros(event)" class="input" type="number" step="1" min="1" max="1000" maxlength="4" onFocus="this.style.backgroundColor='#DDFEDA'" onBlur="this.style.backgroundColor='white'"></th>
                    <th><input id="txt_paquete" tabindex="2" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" onKeyPress="return solonumeros(event)" class="input" type="number" step="1" min="1" max="1000" maxlength="4" onFocus="this.style.backgroundColor='#DDFEDA'" onBlur="this.style.backgroundColor='white'"></th>
                    <th><input id="txt_unidad" tabindex="3" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" onKeyPress="return solonumeros(event)" class="input" type="number" step="1" min="1" max="1000" maxlength="4" onFocus="this.style.backgroundColor='#DDFEDA'" onBlur="this.style.backgroundColor='white'"></th>
                  </tr>
                </thead>


            </table>
        </div>
    </div>
</div>


<script>

function limpiar(){
	
	$('#txt_codigo').val('');
	$('#txt_descripcion').val('');				
	$('#txt_bulto').val('');
	$('#txt_paquete').val('');	
	$('#cbo_area_solicita').val(0);
}


function verSolicitud(){

	$("#main-content").empty();
	$('#main-content').load('../paginas/pro_solicitud_procura_new.php');	
}


function buscar(valor,opcion) {
	
		var urls
			if(opcion == 1)
				urls = "../datos/bus_codigo_stellar.php";
			else
				urls = "../datos/bus_codigo_stellar_des.php";
		
	
		//alert(valor);
		$.ajax({
		type: "POST",
		dataType:"html",
		url: urls,
		data:"opcion="+opcion+
		     "&valor="+valor,
		cache: false,			
		success: function(result) {	
		resultado=result.split("/");
		//alert(result);
		
			if(resultado[0] > 0){		

				$('#txt_codigo').val(resultado[0]);
				$('#txt_descripcion').val(resultado[1]);				
				$('#txt_bulto').val(resultado[2]);
				$('#txt_paquete').focus();
							
			}else{
			    toastr.error('Datos No Encontrados !!!', "Error !!!", {
				"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"        		});	
			    $("#txt_codigo").focus();					
				setTimeout(function(){}, 2000);
				return false;			
			}		
		},			
		error: function(error) {				
			alert("Problemas con el Ingreso al Sistema ... comuniquese con el Personal de Sistemas !!!" + error);
			setTimeout(function(){ }, 2000);
			}		
		});	

} // fin function buscar(valor) {





function clean() {
  $('#txt_bulto').val('');
  $('#txt_paquete').val('');
  $('#txt_unidad').val('');
}

function Limpiar() {
//limpiar				
	
	$('#txt_codigo').val('');
	$('#txt_descripcion').val('');
	$('#txt_bulto').val('')
    $('#txt_bulto').val('');
    $('#txt_paquete').val('');
    $('#txt_unidad').val('');	
	
	$('#txt_codigo').focus();
}


function getVal(){
  //Obtener valor del input
   var val	= $('#txt_descripcion').val();
   var val1	= $('#txt_codigo').val(val)
   
	const inputValue = $('#txt_descripcion').val();
	var datalist_val = $("#Lis_stellar option[value='"+inputValue+"']").text();
	$('#txt_descripcion').val(datalist_val);
	
	if ( datalist_val === '' ) {
		$('#txt_codigo').val(val)
	}
	
	buscar(val,1)
}

function agregarFila() {
  	
  var prm_codigo 		= $('#txt_codigo').val(); 
  var prm_descripcion	= $('#txt_descripcion').val();
  var prm_bulto			= $('#txt_bulto').val();
  var prm_paquete		= $('#txt_paquete').val();
  var prm_unidad		= $('#txt_unidad').val();


///////////////////////////////////////////
// validacion de datos antes de agregar //
//////////////////////////////////////////

if(prm_codigo == '' || prm_descripcion == ''){
	

	toastr.error("Error -- El campo de Busqueda no puede ser vacio", "Error !!!", {
	  "showDuration": "50",
	  "hideDuration": "500",
	  "timeOut": "2000",
	  "extendedTimeOut": "1000",
	  "preventDuplicates": true,
	  "onclick": null,
	  "progressBar": true,
	  "positionClass": "toast-top-full-width"
	});	
	
	valor_accion = $('input:radio[name=opcion]:checked').val();
	
	if(valor_accion)
		$('#txt_codigo').focus();
	else
		('#txt_descripcion').focus();
	
	return
}


/////////////////////////////////////////


  var tabla 		= document.getElementById("tb_elemento");
  var fila 			= tabla.insertRow(-1);

  fila.style.backgroundColor = "white";

  var nroitem		= fila.insertCell(0);
  var vacio			= fila.insertCell(1);
  var codigo 		= fila.insertCell(2);
  var descripcion 	= fila.insertCell(3);
  var bulto 		= fila.insertCell(4);
  var paquete 		= fila.insertCell(5);
  var unidad 		= fila.insertCell(6);
  
  nroitem.innerHTML		= '';
  vacio.innerHTML		=  "<i onClick=\"javascript:eliminarFila()\" class=\"fa fa-trash fa-1x\" aria-hidden=\"true\"></i>"
  
   
  codigo.innerHTML 		= prm_codigo;
  descripcion.innerHTML = prm_descripcion;
  
  if(prm_bulto == ''){
	  bulto.innerHTML =	0;	  
  }else{
	  bulto.innerHTML = prm_bulto;
  }
 
 if(prm_paquete == ''){
  	paquete.innerHTML 	= 0;
  }else{
	paquete.innerHTML 	= prm_paquete;
  }
  

 if(prm_unidad == ''){
  	unidad.innerHTML 	= 0;
  }else{
	unidad.innerHTML 	= prm_unidad;
  }  
  
  vacio.style.textAlign 	= "center";
  bulto.style.textAlign 	= "center";
  paquete.style.textAlign 	= "center";
  unidad.style.textAlign 	= "center";


	Limpiar(); 
	actualizarNumeracion();  
	   
}

function eliminarFila() {
  var tabla = document.getElementById("tb_elemento");
  if (tabla.rows.length > 1) {
    tabla.deleteRow(-1);
  }  
   actualizarNumeracion();
}



function actualizarNumeracion() {
    var tabla = document.getElementById("tb_elemento");
    for (var i = 0; i < tabla.rows.length; i++) {
        y = i + 2;
		tabla.rows[y].cells[0].innerHTML = i + 1;
    }
}



$(document).ready(function(){ 

	$('#txt_codigo').focus();
	////////////////////////////////////
	// optener correlativo de procura //
	///////////////////////////////////
	var correlativo = 0;
	
			$.ajax({
			type: "POST",
			dataType:"html",
			url: "../datos/bus_correlativo_procura.php",
			data:"correlativo="+$("#txt_solicitud").val(),
			cache: false,			
			success: function(result) {	
		
				if(result > 0){		
						
					correlativo = result;					
					$("#txt_solicitud").val(result);					
				
				}else{
					toastr.error('Error Buscando correlativo < SOLICITUD CORRELATIVO > !!!', "Error !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"        		});	
					return false;			
				}		
			},			
			error: function(error) {				
				alert("Problemas con la pagina -- pro_bus_procura --  ... comuniquese con el Personal de Sistemas !!!" + error);
				}		
			});	




function validarTabla() {
    // Obtén la tabla por su ID
    var tabla = document.getElementById("tb_elemento");
	
	//alert(tabla.rows.length)

    // Verifica si la tabla tiene filas
    if (tabla.rows.length > 2) {
        alert("La tabla tiene filas agregadas.");
    } else {
        alert("La tabla no tiene filas agregadas.");
    }
}


	$("#btn_limpiar").click(function(){		
		limpiar();
	});
	
	$("#btn_guardar").click(function(){		
		
		var cbo_area_solicita = $('#cbo_area_solicita').val();		
		//alert(cbo_area_solicita);
		
		if(cbo_area_solicita == 0){
			 toastr.error("Error debe  -- <b> Selecionar un  -- Area Solicitante -- <b/> --", "Error !!!", {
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
		
		// validacion de datos en la TABLA
		tabla = document.getElementById("tb_elemento");
		if (tabla.rows.length < 3 ){
			 toastr.error("Error debe  -- <b>  Agregar Material de Procura <b/> --", "Error !!!", {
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
			valor_accion = $('input:radio[name=opcion]:checked').val();
			if(valor_accion == 1)
				document.getElementById('txt_codigo').focus();
			else
				document.getElementById('txt_descripcion').focus();
			return false;						
		}


	// PROCESO DE GUARDADO EN BD i = 2 para que tome desde la fila 3	 	
	  var datos = [];
	  var contador_elemanto = 0;
	  var contadotitem = 0;
	  var contador_item = 0;	
	  
	  for (var i = 2, fila; fila = tabla.rows[i]; i++) {		  
		 contador_item	  = contador_item + 1
		 for (var j = 2, celda; celda = fila.cells[j]; j++) {
		   //console.log(celda.innerHTML);		  
			
			contador_elemanto = contador_elemanto + 1;
			
			datos.push(celda.innerHTML);
			//datos.push(contador_item);
						
			if (contador_elemanto == 5){				
				
				datos.push($("#txt_solicitud").val());
				datos.push(contador_item);
				datos.push(cbo_area_solicita);				
				
				
				var valParam = JSON.stringify(datos);
												
				$.ajax({
					url: '../datos/alm_procura_tmp.php',
					type: 'POST',
					data: { tuArrJson: valParam} ,
					cache: false,			
					success: function(result) {					
					//alert(result)
					if(result == 0) {
						toastr.error("Error Insertando  -- <b> ITEM <b/> -- ", "Error !!!", {
						  "showDuration": "50",
						  "hideDuration": "500",
						  "timeOut": "2000",
						  "extendedTimeOut": "1000",
						  "preventDuplicates": true,
						  "onclick": null,
						  "progressBar": true,
						  "positionClass": "toast-top-full-width"
						});	
						return false;
					}
					setTimeout(function(){}, 5000);
				 },
					error: function(error) {
						// Maneja cualquier error aquí

						alert("Problemas con la pagina SP_ALM_SOLICITUDP_TMP ... comuniquese con el Personal de Sistemas !!!" + error);
					}
				
				});				
				contador_elemanto = 0;
				datos = [];				
				
			}

		 } // SEGUNDO FOR
		
	  } // PRIMER FOR
	  
	  	//alert(contador_item)
		//validar la cantidad de elementos y luego guardar en la tabla q es 
		
		
			//ajax que ACTULIAZA CORRELATIVO / y el area q solicita
			$.ajax({
			type: "POST",
			dataType:"html",
			url: "../datos/act_correlativo_procura.php",
			data:"correlativo="+$("#txt_solicitud").val()+
			 "&areasolicita="+$('#cbo_area_solicita').val(),		 
			cache: false,			
			success: function(result) {
				//alert(result)	
				if(result == 1){		
		
					toastr.success('Datos Almacenados con Éxito !!!', "Exito !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"});				
					setTimeout(function(){}, 5000);

					$("#main-content").empty();
					$('#main-content').load('../paginas/pro_solicitud_procura_new.php');							
				
				}else{
					toastr.error('Error Insertando los datos en  la tabla < [OPE_CORRELATIVO] > !!!', "Error !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-top-full-width"        		});	
					//$("#txt_password").focus();
					return false;			
				}		
			},			
			error: function(error) {				
				alert("Problemas con la pagina ACT_correlativo ... comuniquese con el Personal de Sistemas !!!" + error);
				}		
			});	// fin actualiza correlativo
				
	});	// FIN GUARDAR
		

	$('#txt_codigo').focus();

    $("input[name=opcion").click(function () {
		var valor_accion
		valor_accion = $('input:radio[name=opcion]:checked').val();
				
		if(valor_accion == 1){
			
			document.getElementById('txt_codigo').focus();
			document.getElementById('txt_descripcion').disabled = true;
			document.getElementById('txt_codigo').disabled = false;
			Limpiar();			

			
		}else{
			document.getElementById('txt_descripcion').disabled = false;
			document.getElementById('txt_codigo').disabled = true;
			Limpiar();
		}
		
	});


	$("#txt_descripcion").keypress(function(event) {
        if (event.which == 13) {
			
			var valordes = $('#txt_descripcion').val();				
			if(valordes == ''){
					toastr.error("Error en en Campo -- <b> DESCRIPCION <b/> -- El campo no puede ser vacio", "Error !!!", {
					  "showDuration": "50",
					  "hideDuration": "500",
					  "timeOut": "2000",
					  "extendedTimeOut": "1000",
					  "preventDuplicates": true,
					  "onclick": null,
					  "progressBar": true,
					  "positionClass": "toast-top-full-width"
					});	
			}else{			
				//buscar_des(valordes,$('input:radio[name=opcion]:checked').val())
			}
		}
		
      });



	$("#txt_codigo").keypress(function(event) {
		if (event.which == 13) {
		   
			var valor = $("#txt_codigo").val();		
				// validar que el campo cumpla 
				if(valor.length < 6 ) {
	
					toastr.error("Error en en Campo -- <b> CODIGO <b/> -- El campo no puede ser vacio, ni menor a 6 digitos", "Error !!!", {
					  "showDuration": "50",
					  "hideDuration": "500",
					  "timeOut": "2000",
					  "extendedTimeOut": "1000",
					  "preventDuplicates": true,
					  "onclick": null,
					  "progressBar": true,
					  "positionClass": "toast-top-full-width"
					});	
					 
				}else{
					//valor, opcion
					buscar(valor,$('input:radio[name=opcion]:checked').val())
				}
		 }
	});

	


	document.getElementById('txt_bulto').addEventListener('keydown', inputCharacters);	
	function inputCharacters(event) {
	 
	  if (event.keyCode == 13) {
		document.getElementById('txt_paquete').focus();
	  }
	
	}
	
	document.getElementById('txt_paquete').addEventListener('keydown', inputCharacters2);	
	function inputCharacters2(event) {
	 
	  if (event.keyCode == 13) {
		document.getElementById('txt_unidad').focus();
	  }
	
	}
	
	document.getElementById('txt_unidad').addEventListener('keydown', inputCharacters3);	
	function inputCharacters3(event) {
	 
	  if (event.keyCode == 13) {
		document.getElementById('txt_agregar').focus();
	  }
	
	}	
	
	
	document.getElementById('cbo_area_solicita').addEventListener('keydown', inputCharacters4);		
	function inputCharacters4(event) {
	 
	  if (event.keyCode == 13) {
		document.getElementById('txt_codigo').focus();
	  }
	}	

}); /* fin ready */

</script> 
<!--
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
-->
</body>
</html>