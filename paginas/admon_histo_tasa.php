<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historico de Monedas</title>
<!--
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap4.min.css" rel="stylesheet">
-->
    <style>
        .form-inline .form-control {
            width: auto;
        }

        .moneda-dolares {
            
			background: linear-gradient(to bottom, #eafaf1, #e2f5e8);
        }

        .moneda-euros {

			background: linear-gradient(to bottom, #f3faff, #edf9ff);
        }
		

        .factor {
			text-align:right;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }
    </style>

</head>
<body>
<div id="div_alerta"></div>
    
    <div class="content-wrapper">
        <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
            <h4 id="titulo_pantalla" class="text-light"><strong> Historico de Monedas </strong></h4>
            <span style="text-align:right" class="contorno fa fa-money fa-2x text-light"></span>
        </div>    
    
        <!-- Nuevo div para la tasa promedio en la parte superior -->
        <div class="container mt-3">
            <h4>Tasa Promedio</h4>
            <form id="formPromedio" class="form-inline">
                <div class="form-group mr-2">
                    <label for="mes" class="mr-2">Mes:</label>
                    <select id="mes" class="form-control">
                        <!-- Opciones para cada mes -->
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
                </div>
                <div class="form-group mr-2">
                    <label for="year" class="mr-2">Año:</label>
                    <input type="number" id="year" class="form-control" value="<?php echo date('Y'); ?>">
                </div>
                <button type="submit" class="btn btn-primary mr-2">Consultar</button>
                <div id="resultadoPromedio" class="ml-2">
                    <!-- Aquí se mostrará el resultado de la tasa promedio -->
                </div>
            </form>
        </div>


        <div id="contenedor_new" class="full-width-div border border-info">   
            <div class="container" style="margin-top:10px;">
                <table id="tablaMonedas" class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Ultima Fecha</th>
                            <th>Dia</th>
                            <th>Mes</th>
                            <th>Año</th>
                            <th>Moneda</th>
                            <th>Factor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se llenarán los datos dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<!--
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>
   
-->
     <script src="https://cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"></script>    
    <script>
        $(document).ready(function(){
            function cargarDatos(page) {
                $.getJSON('../datos/bus_historico_monedas.php?page=' + page, function(data) {
                    var filas = '';
                    $.each(data, function(key, moneda) {
                        var claseMoneda = (moneda.Moneda === 'DOLARES') ? 'moneda-dolares' : (moneda.Moneda === 'EUROS') ? 'moneda-euros' : '';
                        filas += '<tr>';
                        $.each(moneda, function(campo, valor) {
                            var claseCampo = '';
                            if (campo === 'Moneda') {
                                claseCampo = claseMoneda;
                            }
                            if (campo === 'Factor') {
                                claseCampo = 'factor';
                            }
                            filas += '<td class="' + claseCampo + '">' + valor + '</td>';
                        });
                        filas += '</tr>';
                    });
                    $('#tablaMonedas tbody').html(filas);
                    var daysInMonth = new Date(new Date().getFullYear(), new Date().getMonth() + 1, 0).getDate();
                    $('#tablaMonedas').DataTable({
                        "language": {
                            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
                        },
                        "paging": true,
                        "searching": true,
                        "pageLength": daysInMonth,
                        "lengthMenu": [daysInMonth],
                        "destroy": true,
                        "dom": 'Bfrtip',
                        "buttons": [
                            {
                                extend: 'excelHtml5',
                                text: 'Exportar a Excel'
                            },
                            {
                                extend: 'pdfHtml5',
                                text: 'Exportar a PDF'
                            },
                            {
                                extend: 'print',
                                text: 'Imprimir'
                            }
                        ]
                    });
                });
            }

			function cargarPromedio(mes, year) {
				$.getJSON('../datos/bus_promedio_tasa.php?month=' + mes + '&year=' + year, function(data) {
					var resultado = '';
					$.each(data, function(key, moneda) {
						resultado += '<strong>Tasa promedio para ' + moneda.c_CodMoneda + ' en ' + $('#mes option:selected').text() + ' ' + year + ': </strong>' + '<span class="factor">' + moneda.tasa_promedio.toFixed(4) + '</span><br>';
					});
					$('#resultadoPromedio').html(resultado);
				});
			}


            // Cargar la primera página de datos
            cargarDatos(1);

            // Cargar la tasa promedio del mes actual al cargar la página
            var mesActual = new Date().getMonth() + 1; // Los meses en JavaScript son 0-indexados, por lo que sumamos 1

            var yearActual = new Date().getFullYear();
            $('#mes').val(mesActual);
            $('#year').val(yearActual);
            cargarPromedio(mesActual, yearActual);

            // Manejar los clics en la paginación
            $(document).on('click', '.page-link', function(e) {
                e.preventDefault();
                var page = $(this).data('page');
                cargarDatos(page);
            });

            // Manejar la consulta de la tasa promedio
            $('#formPromedio').submit(function(e) {
                e.preventDefault();
                var mes = $('#mes').val();
                var year = $('#year').val();
                cargarPromedio(mes, year);
            });
        });
    </script>
</body>
</html>