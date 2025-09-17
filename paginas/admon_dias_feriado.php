<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar Feriados</title>
    
	<!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    

    <style>
        table {
            table-layout: auto;
            width: 100%;
        }
        td, th {
            vertical-align: middle !important;
        }
        td {
            white-space: nowrap;
        }

        /* Ajustar el z-index de backdrop para evitar bloqueos */
    </style>
</head>
<body>

<div class="content-wrapper">
    <div class="container mt-3">
        <button class="btn btn-primary mb-3" id="btnAgregarFeriado">Agregar Feriado</button>

        <table class="table table-striped table-hover table-bordered border-dark">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Fecha</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="feriadosTable">
                <!-- Aquí se cargarán los datos -->
            </tbody>
        </table>
    </div>
    
    


    <!-- Modal Agregar/Editar -->
    <div class="modal" id="modalAgregar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Agregar Feriado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formFeriado">
                        <input type="hidden" id="feriadoId">
                        <div class="mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" id="fecha" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" id="nombre" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo</label>
                            <select id="tipo" class="form-select">
                                <option value="Nacional">Nacional</option>
                                <option value="Bancario">Bancario</option>
                            </select>
                        </div>
                        <button type="button" class="btn btn-success" id="guardarFeriado">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Confirmar Eliminación -->
    <div class="modal" id="modalConfirmarEliminar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que quieres eliminar este feriado?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmarEliminar">Eliminar</button>
                </div>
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


<script>
jQuery(document).ready(function($) {


	$(document).on("hidden.bs.modal", function () {
		$(".modal-backdrop").remove(); // Elimina el fondo bloqueador
		$("body").removeClass("modal-open"); // Evita que la página quede bloqueada
	});
	
	$(".modal").on("hidden.bs.modal", function () {
    	$("body").removeClass("modal-open");
	    $(".modal-backdrop").remove(); 
	});
	
	
	$('#modalAgregar').modal('hide');
	$('.modal-backdrop').remove();

    let idAEditar = null;
    let idAEliminar = null;

    function cargarFeriados() {
        $.get("../datos/admon_bus_feriado.php", function(data) {
            $("#feriadosTable").html(data);
        });
    }

    // Modal Agregar Feriado
    $("#btnAgregarFeriado").click(function () {
        
				
		idAEditar = null;
        $("#feriadoId").val("");
        $("#fecha").val("");
        $("#nombre").val("");
        $("#tipo").val("Nacional");

        $(".modal-title").text("Agregar Feriado");
        $("#modalAgregar").modal("show");
    });

    // Modal Editar Feriado
    $(document).on("click", ".editar", function () {
        idAEditar = $(this).data("id");
        let fechaRaw = $(this).data("fecha");
        let nombre = $(this).data("nombre");
        let tipo = $(this).data("tipo");

        let partesFecha = fechaRaw.split("/");
        if (partesFecha.length === 3) {
            fechaRaw = `${partesFecha[2]}-${partesFecha[1].padStart(2, '0')}-${partesFecha[0].padStart(2, '0')}`;
        }

        $("#feriadoId").val(idAEditar);
        $("#fecha").val(fechaRaw);
        $("#nombre").val(nombre);
        $("#tipo").val(tipo);

        $(".modal-title").text("Modificar Registro");
        $("#modalAgregar").modal("show");
    });

    // Guardar Registro (Nuevo o Modificado)
    $("#guardarFeriado").click(function () {
        let id = $("#feriadoId").val();
        let fecha = $("#fecha").val();
        let nombre = $("#nombre").val();
        let tipo = $("#tipo").val();

        if (id) {
            $.post("../datos/admon_act_feriado.php", { id, fecha, nombre, tipo }, function () {
                $("#modalAgregar").modal("hide");
                cargarFeriados();
            });
        } else {
            $.post("../datos/admon_alm_feriado.php", { fecha, nombre, tipo }, function () {
                $("#modalAgregar").modal("hide");
                cargarFeriados();
            });
        }
    });

    // Modal de Eliminación
    $(document).on("click", ".eliminar", function () {
        idAEliminar = $(this).data("id");
        $("#modalConfirmarEliminar").modal("show");
    });

    $("#confirmarEliminar").click(function () {
        if (idAEliminar) {
            $.post("../datos/admon_act_feriado.php", { id: idAEliminar }, function () {
                $("#modalConfirmarEliminar").modal("hide");
                cargarFeriados();
            });
        }
    });

    // Solución al bloqueo de pantalla
    $(document).on("hidden.bs.modal", function () {
          $("body").removeClass("modal-open");
    });

    cargarFeriados();
});
</script>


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