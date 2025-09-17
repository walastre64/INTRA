<?PHP
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");
//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv2.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate2();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

 

?>
<style>
.card-header input  {
    align-items: center;
}
.dt-buttons {
    float: none;  
    text-align: center;
}
.custom-header {
    background-color: #007bff; /* Azul personalizado */
    color: white;
    padding: 15px;
}

</style>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	   
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">    
	
    
<!-- Incluye las bibliotecas necesarias -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>

</head>

<style>

.lineLabel{
display: inline-flex;
}

div.dataTables_wrapper div.dataTables_filter{
text-align:right;
}

</style>
<body>


<div class="container">
  <button class="btn btn-primary" data-toggle="modal" data-target="#modalForm">Agregar</button>


<!-- Modal Mejorado -->
<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalTitle">
    <input type="hidden" id="recordId">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <div class="modal-header custom-header">
            <h4 class="modal-title" id="modalTitle">Registrar Nuevo</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
            <div class="modal-body">
                <div class="container">
                    <div class="form-group">
                        <label for="nombre">Nombre del Feriado/Bancario:</label>
                        <input type="text" class="form-control" id="nombre" placeholder="Ej: Día del Trabajador">
                    </div>

                    <div class="form-group mt-3">
                        <label for="fecha">Fecha:</label>
                        <input type="date" class="form-control" id="fecha">
                    </div>

                    <div class="form-group mt-3">
                        <label for="tipo">Tipo:</label>
                        <select id="tipo" class="form-control">
                            <option value="Nacional">Nacional</option>
                            <option value="Bancario">Bancario</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarBtn">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmación Eliminación -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Confirmar Eliminación</h5>
	            <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                ¿Está seguro que desea eliminar este registro?
                <input type="hidden" id="deleteId">
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" id="confirmDelete">Eliminar</button>
            </div>
        </div>
    </div>
</div>
          
<div class="card">
  <div class="card-header d-flex justify-content-between"><strong>Feridos - Bancarios</strong></div>
        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">           
        <div id="div_tab" style="padding:15px;">
       	  <table id="tb_fb"  class="table table-striped table-bordered dt-responsive nowrap" style="padding:5px;">
             <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Descripcion</th>
                        <th>Tipo</th>
                        <th>-</th>
                    </tr>
			</thead>

        <tbody>
            <!-- Los datos se cargarán aquí -->
        </tbody>

            <tfoot>
            </tfoot> 
                
            
            </table>
          </div>
        </div>
    </div>
  </div>
</div>


<script>

$(document).ready(function() {
let table = $('#tb_fb').DataTable({
    ajax: {
        url: "../datos/admon_bus_feriado.php",
        type: "POST",
        dataType: "json",
        dataSrc: "" 
    },
    columns: [
        { 
            data: "ID", 
            className: "text-center", // Centrar el ID
            render: function(data, type, row) {
                return `<a href="#" class="editLink" data-id="${data}">${data}</a>`;
            }
        },
        { data: "fecha" },
        { data: "descripcion" },
        { data: "tipo" },
        {  
            data: null,
            render: function(data, type, row) {
                return `<button class="btn btn-danger btn-sm deleteBtn" data-id="${row.ID}">Eliminar</button>`;
            }
        }			  
    ]
});


$('#tb_fb tbody').on('click', '.editLink', function() {
    let id = $(this).data('id');
    let data = table.row($(this).closest('tr')).data();

    console.log(data); // Verifica la estructura en la consola

    if (data) {
        $('#recordId').val(id);
        $('#nombre').val(data.descripcion);
        $('#tipo').val(data.tipo);

        // Convertir la fecha si viene en formato DD/MM/YYYY
        let fechaOriginal = data.fecha;
        let partes = fechaOriginal.split('/'); // Divide la fecha por "/"
        
        if (partes.length === 3) {
            let fechaFormateada = `${partes[2]}-${partes[1]}-${partes[0]}`; // Formato YYYY-MM-DD
            $('#fecha').val(fechaFormateada);
        } else {
            console.error("Formato de fecha inesperado:", fechaOriginal);
        }

        $('#modalTitle').text("Editar Feriado/Bancario");
        $('#modalForm').modal('show');
    } else {
        console.error("No se encontraron los datos para el registro seleccionado.");
    }
});


   // Guardar cambios
    $('#saveBtn').click(function() {
        let id = $('#recordId').val();
        let fecha = $('#fecha').val();
        let descripcion = $('#descripcion').val();
        let tipo = $('#tipo').val();

        $.post("../datos/save_feriado.php", { id, fecha, descripcion, tipo }, function() {
            $('#modalForm').modal('hide');
            table.ajax.reload();
        });
    });

	$('#tb_fb tbody').on('click', '.deleteBtn', function() {
		let id = $(this).data('id');
		
		$('#deleteId').val(id);
		$('#deleteModal .modal-body').html(`¿Está seguro que desea eliminar el registro <strong>${id}</strong>?`);
		
		$('#deleteModal').modal('show');
	});
});
</script>

</body>
</html>