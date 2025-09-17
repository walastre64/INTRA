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

$fecha_actual = date("Y-m-d H:i:s");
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

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">   
	<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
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
</style>
</head>
<body>
<div class="content-wrapper">

    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong> BALANCE GENERAL </strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 

    <div class="container mt-5">    
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="bolivares-tab" data-bs-toggle="tab" data-bs-target="#bolivares" type="button" role="tab" aria-controls="bolivares" aria-selected="true">Bolívares</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="euros-tab" data-bs-toggle="tab" data-bs-target="#euros" type="button" role="tab" aria-controls="euros" aria-selected="false">Euros</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="dolares-tab" data-bs-toggle="tab" data-bs-target="#dolares" type="button" role="tab" aria-controls="dolares" aria-selected="false">Dólares</button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="bolivares" role="tabpanel" aria-labelledby="bolivares-tab">
                <form id="bolivaresForm" class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="conceptoBolivares" class="form-label">Concepto</label>
                                <div class="input-group">
                                    <select class="form-select" id="conceptoBolivares" required>
                                        <!-- Opciones poblarán dinámicamente desde la base de datos -->
                                    </select>
									<button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#nuevoConceptoModal" title="Agregar nuevo concepto">+</button>
	
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="montoBolivares" class="form-label">Monto</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" maxlength="25" class="form-control" id="montoBolivares" required>
                                    <select class="form-select" id="tipoBolivares" required>
                                        <option value="entrada">Entrada</option>
                                        <option value="salida">Salida</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
                  <hr>                
                <table id="bolivaresTable" class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Monto</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th id="totalBolivares">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
          <div class="tab-pane fade" id="euros" role="tabpanel" aria-labelledby="euros-tab">
                <form id="eurosForm" class="mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="conceptoEuros" class="form-label">Concepto</label>
                                <div class="input-group">
                                    <select class="form-select" id="conceptoEuros" required>
                                        <!-- Opciones poblarán dinámicamente desde la base de datos -->
                                    </select>
									<button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#nuevoConceptoModal" title="Agregar nuevo concepto">+</button>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="montoEuros" class="form-label">Monto</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" maxlength="25" class="form-control" id="montoEuros" required>
                                    <select class="form-select" id="tipoEuros" required>
                                        <option value="entrada">Entrada</option>
                                        <option value="salida">Salida</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger">Agregar</button>
                </form>
                  <hr>
                <table id="eurosTable" class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Monto</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th id="totalEuros">0</th>
                            <th></th>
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
                                    <select class="form-select" id="conceptoDolares" required>
                                        <!-- Opciones poblarán dinámicamente desde la base de datos -->
                                    </select>
                                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#nuevoConceptoModal" title="Agregar nuevo concepto">+</button>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="montoDolares" class="form-label">Monto</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" maxlength="25" class="form-control" id="montoDolares" required>
                                    <select class="form-select" id="tipoDolares" required>
                                        <option value="entrada">Entrada</option>
                                        <option value="salida">Salida</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">Agregar</button>
                </form>
                <hr>
                <table id="dolaresTable" class="table table-striped mt-4">
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Monto</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th> 
                            <th id="totalDolares">0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>    
<!-- Modal para agregar nuevo concepto -->
<div class="modal fade" id="nuevoConceptoModal" tabindex="-1" aria-labelledby="nuevoConceptoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="nuevoConceptoModalLabel">Agregar Nuevo Concepto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="nuevoConceptoForm">
                    <div class="mb-3">
                        <label for="nuevoConcepto" class="form-label">Nombre del Concepto</label>
                        <input type="text" class="form-control" id="nuevoConcepto" required>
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
$(document).ready(function() {
	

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
    $.ajax({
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

    // Función para abrir el modal al hacer clic en el botón +
    $('#addConceptoBolivares, #addConceptoEuros, #addConceptoDolares').on('click', function() {
        $('#nuevoConceptoModal').modal('show');
    });

    // Función para agregar el nuevo concepto
    $('#nuevoConceptoForm').on('submit', function(e) {
        e.preventDefault();
        var nuevoConcepto = $('#nuevoConcepto').val();

        // Aquí puedes agregar el código para guardar el nuevo concepto en la base de datos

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
