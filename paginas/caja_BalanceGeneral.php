<?PHP
header('Access-Control-Allow-Origin: *');
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");

//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
//session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

$fecha_actual = date("Y-m-d H:i:s");
$fecha = date("d/m/Y");


$tipo_moneda = 1;
if(isset($_POST['tipo_moneda'])){
	$tipo_moneda = $_POST['tipo_moneda'];}
	
	
$valortab = 1;	

$saldo = 0;
if(isset($_POST['saldo'])){
	$saldo = $_POST['saldo'];}

$fsaldo = 0;
if(isset($_POST['fsaldo'])){
	$fsaldo = $_POST['fsaldo'];}	


$txt_observacion = '';
if(isset($_POST['txt_observacion'])){
	$txt_observacion = $_POST['txt_observacion'];}	
	


$qryBs  = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC SP_BUS_CONCEPTOXMONEDA 1";
$qryEur = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC SP_BUS_CONCEPTOXMONEDA 2";
$qryDol = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC SP_BUS_CONCEPTOXMONEDA 3";

$rstBs  = sqlsrv_query( $conn, $qryBs, array(), array("Scrollable"=>"buffered"));
$rstEur = sqlsrv_query( $conn, $qryEur, array(), array("Scrollable"=>"buffered"));
$rstDol = sqlsrv_query( $conn, $qryDol, array(), array("Scrollable"=>"buffered"));


$fecha		= '07/01/2025';
$qryS = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_SALDOXFECHA] '".$fecha."',".$tipo_moneda;
$rstS = sqlsrv_query( $conn, $qryS, array(), array("Scrollable"=>"buffered"));

$dtsbus = sqlsrv_fetch_array($rstS);


if(isset($dtsbus[2])){
	$saldo = $dtsbus[2];
}	
else
	$saldo = 0; 


function formatCurrency($amount) {
    // Formatear el número con dos decimales, coma como separador de miles y punto como separador de decimales
    $formatted = number_format($amount, 2, ',', '.');
    // Agregar el símbolo de moneda al principio
    $formatted = 'Bs ' . $formatted;
    return $formatted;
}

$saldoFormatted = formatCurrency($saldo);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
	<!--
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap5.min.css" rel="stylesheet">    
     -->
     
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">    

    <link rel="stylesheet" href="../bootstrap/dist/toastr/toastr.min.css" 			crossorigin="anonymous">	    
    
    
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
    
	<!-- Incluye las bibliotecas necesarias -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>     
     
<style> 
	.dataTables_wrapper .dataTables_paginate .paginate_button { 
		border: 1px solid grey; /* Borde gris para el paginador */ 
	} 
	
	table.dataTable { 
		border: 1px solid grey; /* Borde gris para la tabla */ 
	} 
	
	.tab-content .tab-pane { 
		border: 1px solid; /* Borde general para todas las pestañas */ 
		padding: 15px; 
	} 
	
	#bolivares, #bolivares-tab { 
		border-color: blue; /* Borde azul para la pestaña Bolívares */ 
	} 
	
	#euros, #euros-tab { 
		border-color: red; /* Borde rojo para la pestaña Euros */ 
	} 
	
	#dolares, #dolares-tab { 
		border-color: green; /* Borde verde para la pestaña Dólares */ 
	} 
	
	input, select{
		width: 200px;	
	} 
	#montoBolivares,#montoEuros,#montoDolares{
		width: 100px;
		text-align: right;
	}
	

.div-saldo-fecha {
    margin-bottom: 0; /* Reduce el margen inferior del div que contiene el saldo y la fecha */
}

.div-tabs {
    margin-top: 0; /* Reduce el margen superior del div que contiene las pestañas */
}

	
#div_saldo{
	border: 1px solid grey; /* Borde gris para el paginador */ 
	padding: 5px 5px;
}
	
#div_saldo .form-label {
    width: 40px; /* Establece un ancho fijo para las etiquetas */
    text-align: right; /* Alinea el texto de las etiquetas a la derecha */
	
}

#div_saldo .form-control {
    width: auto; /* Ajusta el tamaño del input de acuerdo a su contenido */
    display: inline-block;
	
}

#saldo, #fsaldo,#nuevoSaldo{
	text-align:right;
	
}
	
	
</style>
</head>
<body>
<div class="content-wrapper">

    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong> BALANCE GENERAL </strong></h4>
      <span style="text-align:right" class="contorno fa fa-balance-scale fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	
    


<div class="container mt-5">    

<div id="div_saldo" class="mb-3"> 
    <input type="hidden" name="tipo_moneda" id="tipo_moneda" value="<?php echo $tipo_moneda;?>">
    <input type="hidden" name="fecha" id="fecha" value="<?php echo $fecha;?>">
    <input type="hidden" name="valortab" id="valortab" value="<?php echo $valortab;?>">
    
    <div class="row mb-2 align-items-center"> 
        <div class="col-auto">
            <label for="saldo" class="form-label fw-bold">Saldo</label>

        </div>
        <div class="col">
            <input id="saldo" disabled value="<?php echo $saldoFormatted;?>" name="Saldo" type="text" class="form-control text-end" maxlength="12">
            <button id="btn_saldo" class="btn btn-outline-info ms-2" type="button" data-bs-toggle="modal" data-bs-target="#nuevoSaldoModal" title="Agregar nuevo Saldo">+</button>
        </div>

        <div class="col-auto ms-auto">
            <label for="fsaldo" class="form-label">Fecha</label>
            <input id="fsaldo" disabled value="<?php echo $fecha;?>" name="fsaldo" type="text" class="form-control text-end ms-2" maxlength="10">
        </div>
    </div>
</div>



        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="bolivares-tab"  onclick="cambiarMoneda('Bolivares', 'VES')" data-bs-toggle="tab" data-bs-target="#bolivares" type="button" role="tab" aria-controls="bolivares" aria-selected="true">Bolívares</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="euros-tab" onclick="cambiarMoneda('Euros', 'EUR')" data-bs-toggle="tab" data-bs-target="#euros" type="button" role="tab" aria-controls="euros" aria-selected="false">Euros</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="dolares-tab" onclick="cambiarMoneda('Dolares', 'USD')" data-bs-toggle="tab" data-bs-target="#dolares" type="button" role="tab" aria-controls="dolares" aria-selected="false">Dólares</button>
            </li>
        </ul>
        
         <!-- aqui -->
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="bolivares" role="tabpanel" aria-labelledby="bolivares-tab">
                <form id="bolivaresForm" class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="conceptoBolivares" class="form-label">Concepto</label>
                                <div class="input-group">

									<select id="conceptoBolivares" class="form-control form-select-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" required>
										<?PHP 
                                            while( $val = sqlsrv_fetch_array($rstBs)){ ?>							                                                
                                                <option value="<?PHP echo $val[1];?>"><?PHP echo $val[0];?></option>                                        
                                        <?PHP 	
                                            }						
                                        ?>
                                    </select>
									<button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#nuevoConceptoModal" title="Agregar nuevo concepto">+</button>
	
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="montoBolivares" class="form-label">Monto</label>
                                <div class="input-group">
                                    <input type="text" id="montoBolivares"  class="form-control" maxlength="25"  name="montoBolivares" required>

                                    <select class="form-select" id="tipoBolivares" required>
                                        <option value=1>Entrada</option>
                                        <option value=0>Salida</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btn_balance_bs" class="btn btn-primary">Agregar Balance</button>
                </form>
                  <hr>                
                <table id="bolivaresTable" class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Entrada Bs</th>
                            <th>Salida  Bs</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th></th>
                            <th id="totalBolivares"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
           <!-- fin aqui  -->
          <div class="tab-pane fade" id="euros" role="tabpanel" aria-labelledby="euros-tab">
                <form id="eurosForm" class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="conceptoEuros" class="form-label">Concepto</label>
                                <div class="input-group">
                                    <select id="conceptoEuros" class="form-control form-select-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" required>
										<?PHP 
                                            while( $val = sqlsrv_fetch_array($rstEur)){ ?>							                                                
                                                <option value="<?PHP echo $val[1];?>"><?PHP echo $val[0];?></option>                                        
                                        <?PHP 	
                                            }						
                                        ?>
                                    </select>
									<button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#nuevoConceptoModal" title="Agregar nuevo concepto">+</button>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="montoEuros" class="form-label">Monto</label>
                                <div class="input-group">
                                    <input type="text" id="montoEuros"  class="form-control" maxlength="25"  name="montoEuros" required>
                                    <select class="form-select" id="tipoEuros" required>
                                        <option value=1>Entrada</option>
                                        <option value=0>Salida</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btn_balance_eur" class="btn btn-danger">Agregar Balance</button>
                </form>
                  <hr>
                <table id="eurosTable" class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Entrada EUR</th>
                            <th>Salida  EUR</th>
                            <th>Saldo</th>

                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th></th>
                            <th id="totalEuros"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
          <div class="tab-pane fade" id="dolares" role="tabpanel" aria-labelledby="dolares-tab">
                <form id="dolaresForm" class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="conceptoDolares" class="form-label">Concepto</label>
                                <div class="input-group">
									<select id="conceptoDolares" class="form-control form-select-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" required>                                    
										<?PHP 
                                            while( $val = sqlsrv_fetch_array($rstDol)){ ?>							                                                
                                                <option value="<?PHP echo $val[1];?>"><?PHP echo $val[0];?></option>                                        
                                        <?PHP 	
                                            }						
                                        ?>
                                    </select>
                                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#nuevoConceptoModal" title="Agregar nuevo concepto">+</button>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="montoDolares" class="form-label">Monto</label>
                                <div class="input-group">                                    
                                    <input type="text" id="montoDolares"  class="form-control" maxlength="25"  name="montoDolares" required>
                                    <select class="form-select" id="tipoDolares" required>
                                        <option value=1>Entrada</option>
                                        <option value=0>Salida</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btn_balance_dol"  class="btn btn-success">Agregar Balance</button>
                </form>
                <hr>
                <table id="dolaresTable" class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Entrada USD</th>
                            <th>Salida  USD</th>
                            <th>Saldo</th>

                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th> 
                            <th></th>
                            <th></th>
                            <th id="totalDolares"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>    
<!-- Modal para agregar nuevo concepto -->
<div class="modal fade" id="nuevoConceptoModal" tabindex="-1" aria-labelledby="nuevoConceptoModalLabel">
	<div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="nuevoConceptoModalLabel">Agregar Nuevo Concepto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                	<i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="nuevoConceptoForm">
                    <div class="mb-3">
                        <label for="nuevoConcepto" class="form-label">Nombre del Concepto</label>
                        <input type="text" class="form-control" id="nuevoConcepto" style="width: 100%;" required>
                    </div>
                    <button type="button" id="btn_agrgar_concepto" class="btn btn-primary">Aceptar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para SALDO nuevo -->
<div class="modal fade" id="nuevoSaldoModal" tabindex="-1" aria-labelledby="nuevoSaldoModalLabel">
    <div class="modal-dialog modal-lg" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal">Colocar Saldo a </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">		
                		<i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <form id="nuevoSaldoForm">
                    <div class="mb-3">
                        <label for="Modal_fsaldo" class="form-label">Fecha</label>
                        <input type="text" disabled class="form-control" id="Modal_fsaldo" style="width: 150px;" required>
                    </div>
                    <div class="mb-3">
                        <label for="nuevoSaldo" class="form-label">Saldo</label>
                        <input type="text" class="form-control" id="nuevoSaldo" required>
                    </div>
                    <div class="mb-3">
                        <label for="observacion" class="form-label">Observación</label>
                        <textarea class="form-control" id="observacion" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>

        </div>
    </div>
</div>

    
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
<script>


  
function saldo(tipomoneda){	
	
	var vfecha = $("#fecha").val();
	
	//ajax busca saldo
	$.ajax({
	type: "POST",
	dataType:"html",
	url: "../datos/bus_saldo_x_tipomoneda.php",
	data:"tipomoneda="+tipomoneda+
	  	 "&fecha="+vfecha,
    beforeSend: function(){    	    
    },	
	cache: false,			
	success: function(result) {	
	
		resultado=result.split("-");
		//alert(result);
		if(resultado[0] == 1){	
		// Formatear el saldo y la fecha de saldo como moneda 
		
		if(resultado[2] == 1 )
			var saldoFormatted = new Intl.NumberFormat("es-VE", { style: "currency", currency: "VES", minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(resultado[3]); 		
		else if(resultado[2] == 2 )
			var saldoFormatted = new Intl.NumberFormat("es-ES", { style: "currency", currency: "EUR", minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(resultado[3]); 		
		else
			var saldoFormatted = new Intl.NumberFormat("es-US", { style: "currency", currency: "USD", minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(resultado[3]); 		
		
		$('#saldo').val(saldoFormatted); 
		$('#fsaldo').val(resultado[4]);
			
		}else{
			toastr.error('Error buscando el saldo en la  < Base_Datos > !!!', "Error !!!", {
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
			return false;			
		}
	},	
	error: function(error) {				
		alert("Problemas con la pagina bus_saldo_x_tipomoneda ... comuniquese con el Personal de Sistemas !!!" + error);
		}		
	});


	return;
}  

function limpiatxt(){
		$('#saldo').val('');
		$('#fsaldo').val('');			
}



function cambiarMoneda(tab, currency) {
  	
	if(tab == 'Bolivares')		
		document.getElementById('valortab').value = 1
				
	else if (tab == 'Euros')
			document.getElementById('valortab').value = 2
	else
		document.getElementById('valortab').value = 3		
	
	
	document.getElementById('nuevoSaldo').value = '';
	document.getElementById('tituloModal').innerText = "Colocar Saldo a " + tab;
    document.getElementById('nuevoSaldo').setAttribute('data-currency', currency);
}


document.getElementById('btn_saldo').addEventListener('click', function() {
	
	//alert(document.getElementById('valortab').value)
		document.getElementById('nuevoSaldo').focus();
	
	if (document.getElementById('valortab').value == 1)
		cambiarMoneda('Bolivares', 'VES');
	else if (document.getElementById('valortab').value == 2)	
			cambiarMoneda('Euros', 'EUR');
	else
		cambiarMoneda('Dolares', 'USD')
		
		
	var Vf = document.getElementById('fsaldo').value 	
	document.getElementById('Modal_fsaldo').value = Vf 	
});

document.getElementById('nuevoSaldo').addEventListener('input', function(event) {
    var value = event.target.value;
    value = value.replace(/[^0-9]/g, ''); // Remover cualquier carácter que no sea un número
    
    var currency = event.target.getAttribute('data-currency');
    value = new Intl.NumberFormat('es-VE', {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(value / 100);
    
    event.target.value = value.replace(currency, '').trim();
});



	

  
$(document).ready(function() {



    $('#btn_balance_bs').on('click', function() {

		
		var monto = $('#montoBolivares').val();
			// Eliminar cualquier símbolo de moneda y comas 
			monto = monto.replace(/[^0-9,-]/g, ""); // Reemplazar la coma por un punto decimal 
			monto = monto.replace(",", ".");
		
		
        var concepto 			= $('#conceptoBolivares').val();
        
		var tipo_moneda 		= document.getElementById('valortab').value;
		var tipo_valor 			= $('#conceptoBolivares').val();
		var fsaldo				= $('#fsaldo').val();
		var	id_concepto		 	= $('#conceptoBolivares').val();
		
		alert('monto:' + monto + '<BR>' + 'TIPOMONEDA:' + tipo_moneda);
		
        // Guardar en BD usando AJAX y enviar como formulario tradicional
        $.ajax({
            url: '../datos/caja_alm_balance.php',
            method: 'POST',			
			data: "id_concepto="	+ id_concepto + 
				  "&concepto=" 		+ concepto + 
				  "&monto="   		+ monto +
				  "&tipo_moneda=" 	+ tipo_moneda +
				  "&tipo_valor=" 	+ tipo_valor +
				  "&fsaldo="		+ fsaldo,
			cache: false,				
            success: function(result) {
                if (result) {					
					
						alert(result);
					
                    // Insertar datos en la tabla solo si la inserción en la BD fue exitosa
                    var table = $('#bolivaresTable tbody');
                    var newRow = $('<tr></tr>');

                    newRow.append('<td>${concepto}</td>');
                    if (tipo === 1) {
                        newRow.append('<td>${monto}</td>');
                        newRow.append('<td>0</td>');
                    } else {
                        newRow.append('<td>0</td>');
                        newRow.append('<td>${monto}</td>');
                    }

                    // Calcular nuevo saldo
                    var saldo = parseFloat($('#totalBolivares').text() || 0);
                    saldo += (tipo === 1) ? monto : -monto;
                    newRow.append('<td>${saldo.toFixed(2)}</td>');

                    table.append(newRow);

                    // Actualizar saldo total
                    $('#totalBolivares').text(saldo.toFixed(2));

                    console.log('Datos guardados correctamente');
                } else {
                    console.log('Error al guardar datos');
                }
            },
            error: function(error) {
                console.log('Error:', error);
            }
        });
    });


	
$('#btn_agrgar_concepto').on('click', function() {

    var tab 			= document.getElementById('valortab').value;
	var nuevoconcepto	= document.getElementById('nuevoConcepto').value;
	
	//alert(tab);
	// aqui ver como marcar el tb donde estoy
	

if(nuevoconcepto != '') {
	
	
    $.ajax({
        type: "POST",
        dataType: "html",
        url: '../datos/caja_alm_concepto.php',
        data: "nuevoConcepto=" + nuevoconcepto + 
		      "&tipo_moneda=" + tab,
        cache: false,
        success: function(result) {
            var resultado = result.split("/");
			
		    if (resultado[0] == 1) {				
	            
				setTimeout(function() { $('#main-content').load('../paginas/caja_BalanceGeneral.php');}, 1000);


				// FUNCIONES QUE CIERRA EL PUTO MODAL	
				$('#nuevoConceptoModal').on('hidden.bs.modal', function () {
					$(this).remove();
				});
				$('#nuevoConceptoModal').modal('hide');

				$('#nuevoConceptoModal').modal('hide').on('hidden.bs.modal', function (e) {
					$('body').removeClass('modal-open');
					$('.modal-backdrop').remove();
				});
				// -------- >

				
				
            } else {
                return false;
            }
        },
        error: function(error) {
            alert("Problemas con la Actualizacion de Concepto ... comuniquese con el Personal de Sistemas !!!" + error);
            setTimeout(function() {}, 2000);

        }		
		
    });
		
}else{
	
			toastr.error('Error en el Campo < Conecpto >  no puede estar vacio ...  !!!', "Error !!!", {
			"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
			return false;			
}

});


	
	
    $('#bolivares-tab').on('click', function() {
		limpiatxt();
        saldo(1);
    });

    $('#euros-tab').on('click', function() {
		limpiatxt();
        saldo(2);
    });

    $('#dolares-tab').on('click', function() {
		limpiatxt();
       saldo(3);
    });
	

	// formato en bolivares
	document.getElementById("montoBolivares").addEventListener("input", function(event) { 
		var value = event.target.value; // Remover cualquier carácter que no sea un número 
		value = value.replace(/[^0-9]/g, ""); // Convertir a formato de moneda 
		value = new Intl.NumberFormat("es-VE", { style: "currency", currency: "VES", minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value / 100);  
		event.target.value = value.replace("VES", "").trim(); 
	});
	

	//formato en Euros
	document.getElementById("montoEuros").addEventListener("input", function(event) { 
		var value = event.target.value; 
		value = value.replace(/[^0-9]/g, ""); 
		value = new Intl.NumberFormat("es-ES", { style: "currency", currency: "EUR", minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(value / 100); 
		event.target.value = value.replace("€", "").trim(); 
	});


	//formato en dolares
	document.getElementById("montoDolares").addEventListener("input", function(event) {
		var value = event.target.value; 
		value = value.replace(/[^0-9]/g, ""); 
		value = new Intl.NumberFormat("en-US", { 
			style: "currency", 
			currency: "USD", 
			minimumFractionDigits: 2, 
			maximumFractionDigits: 2 
		}).format(value / 100);  
		event.target.value = value.replace("$", "").trim();
	});


    $('#bolivaresTable, #eurosTable, #dolaresTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        }
    });

	
	
    // Inicializar DataTables
    var bolivaresTable = $('#bolivaresTable').DataTable();
    var eurosTable = $('#eurosTable').DataTable();
    var dolaresTable = $('#dolaresTable').DataTable();

    var totalBolivares = 0;
    var totalEuros = 0;
    var totalDolares = 0;

    // Poblar opciones de concepto desde la base de datos (suponiendo uso de AJAX)
  
  /*  $.ajax({
        url: 'get_conceptos.php',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            var options = '';
            data.forEach(function(concepto) {
                options += '<option value="${concepto.concepto}">${concepto.concepto}</option>';
            });
            $('#conceptoBolivares, #conceptoEuros, #conceptoDolares').append(options);
        }
    });
*/
    // Función para abrir el modal al hacer clic en el botón +
    $('#addConceptoBolivares, #addConceptoEuros, #addConceptoDolares').on('click', function() {
        $('#nuevoConceptoModal').modal('show');
    });

    // Función para agregar el nuevo concepto
    $('#nuevoConceptoForm').on('submit', function(e) {
        e.preventDefault();
        var nuevoConcepto = $('#nuevoConcepto').val();

        // Aquí puedes agregar el código para guardar el nuevo concepto en la base de datos
		////// VOY POR AQUI /////
		//////////////////////////////
		

        // Agregar la nueva opción al select
        $('#conceptoBolivares, #conceptoEuros, #conceptoDolares').append('<option value="${nuevoConcepto}">${nuevoConcepto}</option>');

        // Cerrar el modal
        $('#nuevoConceptoModal').modal('hide');
    });

    function agregarConcepto(form, table, total) {

        var concepto = form.find('select').val();
        var monto = parseFloat(form.find('input[type="number"]').val());
        var tipo = form.find('select[id^="tipo"]').val();
        var rowData = [concepto, monto.toFixed(2), tipo];
        
        table.row.add(rowData).draw(false);

        if (tipo === 'entrada') {
            total += monto;
        } else {
            total -= monto;
        }
        
        form.find('tfoot th:nth-child(2)').text(total.toFixed(2));

        // Reset the form
        form[0].reset();
    }

    $('#bolivaresForm').on('submit', function(e) {
        e.preventDefault();
        agregarConcepto($(this), bolivaresTable, totalBolivares);
    });

    $('#eurosForm').on('submit', function(e) {
        e.preventDefault();
        agregarConcepto($(this), eurosTable, totalEuros);
    });

    $('#dolaresForm').on('submit', function(e) {
        e.preventDefault();
        agregarConcepto($(this), dolaresTable, totalDolares);
    });
});

	</script>
</body>
</html>
