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

$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON SELECT year(GETDATE()) as ano ";
$rst1 = sqlsrv_query( $conn, $qry1, array(), array("Scrollable"=>"buffered"));
if (! $rst1) {  
   echo "Error en la ejecución de la instrucción ".$qry1.".\n";
   die( print_r2( sqlsrv_errors(), true));
   $ano = 0;
   exit;
}else{
	while( $rowa = sqlsrv_fetch_array($rst1)){
		
		$ano = $rowa[0]; // 0 error de conexion - 1 nuevo - 2 actualizo
	}
} 

$cbo_ano =$ano;
if(isset($_POST['cbo_ano'])){
	$cbo_ano = $_POST['cbo_ano'];}

$cbo_mes = 0;
if(isset($_POST['cbo_mes'])){
	$cbo_mes = $_POST['cbo_mes'];}
	
	
$chk_fecha = 0;
if(isset($_POST['chk_fecha'])){
	$chk_fecha = $_POST['chk_fecha'];}

	
$txt_fecha1 = '';
if(isset($_POST['txt_fecha1'])){
	$txt_fecha1 = $_POST['txt_fecha1'];}

$txt_fecha2 = '';
if(isset($_POST['txt_fecha2'])){
	$txt_fecha2 = $_POST['txt_fecha2'];}

$opcion1 = 0;
if(isset($_POST['opcion1'])){
	$opcion1 = $_POST['opcion1'];}

$opcion2 = 0;
if(isset($_POST['opcion2'])){
	$opcion2 = $_POST['opcion2'];}


$txt_codigo = '';
if(isset($_POST['txt_codigo'])){
	$txt_codigo = $_POST['txt_codigo'];}


$txt_descripcion = '';
if(isset($_POST['txt_descripcion'])){
	$txt_descripcion = $_POST['txt_descripcion'];}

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
    
	<script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">
    
 
    <!-- Incluye las librerías -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    
    <!--MODAL-->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!--FIN MODAL-->   
    
    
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
<style type="text/css">

#nro1{
	padding-top:5px;	
	height: 50px;
	padding-bottom:20px;
}

#nro2,#nro3 { 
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

#txt_fecha1,#txt_fecha2{
  width: 150px;
  height: 30p;
  font-size:10px;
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
.input_busca
 {
  width: 80px;  
}

</style>
<body>
    
<div id="1"> <!-- inicio -->
 
	 <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
		<!--<h3 class="h3 text-dark">Base de Datos </h3><span class="fa-twitter fa"></span> -->
		<h4 id="titulo_pantalla" class="text-light"><strong>Estadistica x Producto </strong></h4>
		<span style="text-align:right" class="contorno fa fa-book fa-2x text-light"></span>
	 </div>	<!-- fin div_totulo -->    
 
 
 <div class="container">

    <!-- Caja de texto para el datepicker 
    <input type="text" class="datepicker">
	-->

    <div id="top">
            <table width="841" border="0" cellspacing="3" cellpadding="3" style="background-color:#CCC">
      <tr>
        <th colspan="2" style="padding:10px;" scope="col">Unidad 
          <select name="cbo_area_solicita"  class="form-control form-control-sm" id="cbo_area_solicita" onChange="" aria-label="Areas Solicitante">
            <option value=0>--</option>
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
          </select></th>
        <th align="left" style="padding:10px;" scope="col">Mes
          <select  name="cbo_mes"  class="form-control form-control-sm" id="cbo_mes" onChange="" aria-label="Mes">
            <option value="0">--</option>
            <option value="1">Enero</option>
            <option value="2">Febrero</option>
            <option value="3">Marzo</option>
            <option value="4">Abril</option>
            <option value="5">Mayo</option>
            <option value="6">Junio</option>
            <option value="7">Julio</option>
            <option value="8">Agosto</option>
            <option value="9">Septiembre</option>
            <option value="10">Octubre</option>
            <option value="11">Noviembre</option>
            <option value="12">Diciembre</option>
          </select> 
          
          <!-- otro select -->
          
		 <select  name="cbo_ano"  class="form-control form-control-sm" id="cbo_ano" onChange="" aria-label="Ano">
            <option selected value="<?PHP echo $cbo_ano;?>"><?PHP echo $cbo_ano;?></option>
            <option value="<?PHP echo $cbo_ano + 1 ;?>"><?PHP echo $cbo_ano + 1;?></option>
            <option value="<?PHP echo $cbo_ano + 2 ;?>"><?PHP echo $cbo_ano + 2;?></option>
            <option value="<?PHP echo $cbo_ano + 3 ;?>"><?PHP echo $cbo_ano + 3;?></option>
          </select>          
          
          </th>
        <th width="61" align="center"  valign="middle" style="padding:10px;" scope="col"><label for="txt_fecha1" class="form-label">Fecha</label><br>
          <input  value="1" type="checkbox" name="chk_fecha" id="chk_fecha">
        <label for="checkbox"></label></th>
        <th width="330" align="left" style="padding:10px;" scope="col">
        <div class="mb-3">
          
		  <input type="date"  class="form-control" disabled id="txt_fecha1">&nbsp;
		  <input type="date"  class="form-control" disabled id="txt_fecha2">
        </div>
        </th>
        
        
        <th align="left" style="padding:10px;" scope="col">&nbsp;</th>
        <th align="left" style="padding:10px;" scope="col">&nbsp;</th>
        <th width="60" align="right" scope="col">&nbsp;</th>
        <th width="1" colspan="4" align="left" scope="col">&nbsp;</th>
      </tr>
      <tr>
        <th width="89">   
        </th>
        <th width="126">
            <div class="form-check">
            <input class="form-check-input" value="1" tabindex="1"  type="radio" name="opcion" id="opcion1" checked>Codigo
            </div>
            <div class="form-check">
            <input class="form-check-input" value="2" tabindex="2" type="radio" name="opcion" id="opcion2" >Descip.
            </div>  
        </th>
        <td width="134">
          <input class="input_busca"  onFocus="this.style.backgroundColor='#DDFEDA'"  onBlur="this.style.backgroundColor='white'" maxlength="6" type="text" name="txt_codigo" id="txt_codigo" onKeyPress="return solonumeros(event)">    
    
          </td>
        <td colspan="2">
                            <input style="width:400px; background:#DDFEDA" list="Lis_stellar" disabled onChange="javascript:getVal()" type="text" name="txt_descripcion" id="txt_descripcion">
    <datalist id="Lis_stellar">
        <select id="cbo_descripcion" name="cbo_descripcion">
            <?PHP 
            $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC SP_BUS_CODIGO_STELLAR 2,''";
            //echo $qry;
            $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
            if (! $rst) {  
                echo "Error en la ejecución de la instrucción ".$qry.".\n";
                die( print_r2( sqlsrv_errors(), true));  
                exit;
            }
            while( $rowg = sqlsrv_fetch_array($rst)) {	?> 
                 <option value="<?PHP echo $rowg[0];?>" ><?PHP echo $rowg[1];?></option>
            <?PHP }
    

            
            ?>
            
        </select>
    </datalist>                        
          
          </td>
        <td width="15">&nbsp;</td>
        <td width="15">&nbsp;</td>
        <td><button  id="btn_buscar" name="btn_buscar"   type="button" class="btn btn-success">Buscar</button> </td>
        <td>&nbsp;</td>
      </tr>
      </table>  	  
	<div>
 </div> 
</div>   


			<div style="background-color:#FFF; padding:10px; margin-top:15px;" class="table-responsive">
			<table id="tb_estadistica" class=" ui celled table table-bordered table-hover table-sm display compact " style="width:100%">
                <thead>
                    <tr>
                        <th>Area</th>
                        <th>Mes</th>
                        <th>Fecha Ini.</th>
                        <th>Fecha Fin</th>
                        <th>Codigo</th>
                        <th>Descripcion</th>
                        <th>Bulto</th>
                        <th>CtxEmp</th>
                        <th style="">Unidad</th>
                    </tr>
                </thead>
				<!-- aqui va los datos de la tabla que vienen de una funcion -->

            </table>
            </div>


<script>

function busca_estadistica(){
	
		
		var tb_datos = $('#tb_estadistica');
		
		var cbo_area_solicita 	=  $("#cbo_area_solicita").val();
		var cbo_mes				=  $("#cbo_mes").val();
		var cbo_ano				=  $("#cbo_ano").val();	
	
		var estaSeleccionado 	= $('#chk_fecha').is(":checked");
		if(estaSeleccionado)
			estaSeleccionado = 2
		else
			estaSeleccionado = 1
		
		var	txt_fecha1			= $("#txt_fecha1").val();
		var	txt_fecha2			= $("#txt_fecha2").val();

		var valor_accion 		= $('input:radio[name=opcion]:checked').val();
		
		var txt_codigo			= $("#txt_codigo").val();
		var txt_descripcion		= $("#txt_descripcion").val();
		
		
		if(txt_fecha1 === ""){
			txt_fecha1 = '01/01/1900';
		}

		if(txt_fecha2 === ""){
			txt_fecha2 = '01/01/1900';
		}
		alert(txt_fecha1 + ' ' + txt_fecha2)
			
	
		
		//ajax que busca solicitudes x areas
		$.ajax({
		type: "POST",
		dataType:"html",
		url: "../datos/bus_estadistica.php",
		
		data:"opcion="+estaSeleccionado+
			 "&area="+cbo_area_solicita+
			 "&mes="+cbo_mes+
			 "&f1="+txt_fecha1+
			 "&f2="+txt_fecha2+
			 "&codigo="+txt_codigo+
			 "&descrip="+txt_descripcion,		
		
		cache: false,			
		success: function(result) {
		datos = JSON.parse(result) 	
			alert(result)	
			///if(datos != 0){								
				
			$("#tb_estadistica").html(datos.datos)	
				
				
			//}else{
				//return false;			
			//}		
		},			
		error: function(error) {				
			alert("Problemas con la pagina Bus_solicitud_x_area ... comuniquese con el Personal de Sistemas !!!" + error);
			}		
		});	// fin ajax  solicitudes x areas
	
}

$(document).ready(function () {

	//new DataTable('#tb_estadistica');
	

	new DataTable('#tb_estadistica', {
		layout: {
			topStart: {
				buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
			}
		}//,

		//language: {
		//	url: '//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json'
		//}	
		
	});




 $('#btn_buscar').on('click', function() {
	
	var cbo_area_solicita =  $("#cbo_area_solicita").val(); 
	
	/*
	if( cbo_area_solicita == 0 ){

		toastr.error('Debe selecionar una Unidad ' , "Error !!!", {
		"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});						
		$("#cbo_area_solicita").focus();
		return false;
	}*/	
	
	var fecha1 = $("#txt_fecha1").val();
	var fecha2 = $("#txt_fecha2").val();
	
 	var estaSeleccionado = $('#chk_fecha').is(":checked");
	
	if(estaSeleccionado){	 
		
		
		if(fecha1 == ''){
			toastr.error('La Primera fecha no debe ser vacia  ' , "Error !!!", {
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});						
			$("#txt_fecha1").focus();
			return false;	
			
		}
		
		
		if (fecha2 < fecha1) {
			toastr.error('La Primera fecha debe ser menor a la Segunda  ' , "Error !!!", {
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});						
			$("#txt_fecha1").focus();
			return false;	
		}
	}else{
		
		var cbo_mes =  $("#cbo_mes").val(); 
	
		if( cbo_mes == 0 ){
			toastr.error('Debe selecionar un Mes ' , "Error !!!", {
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});						
			$("#cbo_mes").focus();
			return false;
		}
	
	}
	
	/// busqueda segun filtros llenado de la tabla
	busca_estadistica()
	
	
	

 });



    $("input[name=opcion").click(function () {
		var valor_accion
		valor_accion = $('input:radio[name=opcion]:checked').val();
				
		//alert(valor_accion);
				
		if(valor_accion == 1){
			
			
			document.getElementById('txt_descripcion').disabled = true;
			document.getElementById('txt_codigo').disabled = false;
			document.getElementById('txt_codigo').focus();
			
			$('#txt_codigo').val('');
			$('#txt_descripcion').val('');	
			
		}else{
			document.getElementById('txt_descripcion').disabled = false;
			document.getElementById('txt_codigo').disabled = true;
			document.getElementById('txt_descripcion').focus();
			
			$('#txt_codigo').val('');
			$('#txt_descripcion').val('');	
		}
		
	});







 $('#chk_fecha').on('click', function() {
            
	 var estaSeleccionado = $(this).is(":checked");
	 
 
	 if(estaSeleccionado){
		 $('#txt_fecha1').prop('disabled', false);
		 $('#txt_fecha2').prop('disabled', false);			 
 		 $('#cbo_mes').prop('disabled', true);
		 $('#cbo_ano').prop('disabled', true);
		 
	     $('#cbo_mes').val(0);
		 
		$('#txt_fecha1').focus();
		//$('#txt_fecha2').focus();
		 	
		 	 
	}else{
		 $('#txt_fecha1').prop('disabled', true);
		 $('#txt_fecha2').prop('disabled', true);
		 $('#cbo_mes').prop('disabled', false);	
		 $('#cbo_ano').prop('disabled', false);	
		 $('#txt_fecha1').val('');
		 $('#txt_fecha2').val('');
	
	}
            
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


	
	
});


 $('#txt_codigo').on('change', function() {
	 
	 $('#txt_descripcion').val('');
});
</script>

    
<script>

	$("#txt_codigo").keypress(function(event) {
		if (event.which == 13) {
		   
			var valor = $("#txt_codigo").val();	
			
			alert(valor);
			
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
					  "positionClass": "toast-bottom-full-width"
					});	
					 
				}else{
					//valor, opcion
					buscar(valor,$('input:radio[name=opcion]:checked').val())
				}
		 }
	});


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
		alert(result);
		
			if(resultado[0] > 0){		

				
				alert(resultado[0]);
				
				$('#txt_codigo').val('');
				$('#txt_codigo').val(resultado[0]);
				$('#txt_descripcion').val(resultado[1]);				
			  //$('#txt_bulto').val(resultado[2]);
			  //$('#txt_paquete').focus();
							
			}else{
			    toastr.error('Datos No Encontrados !!!', "Error !!!", {
				"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"        		});	
			    $("#txt_codigo").focus();					
				setTimeout(function(){}, 2000);
				return false;			
			}		
		},			
		error: function(error) {				
			alert("Problemas con la Busqueda... comuniquese con el Personal de Sistemas !!!" + error);
			setTimeout(function(){ }, 2000);
			}		
		});	

} // fin function buscar(valor) {
	
	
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




</script>
</body>



<!-- Bootstrap CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css"/>


<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 



</html>
