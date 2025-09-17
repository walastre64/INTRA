<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Grupos</title>
    <link rel="shortcut icon" type="image/x-icon" href="../imagenes/ICO/favicon.ico"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>
<style>
    .table-responsive-container {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        margin-top: 25px;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        color: #333;
    }

    .navbar {
        background-color: #005f73;
        color: white;
    }

    .navbar-brand {
        color: #00F;
        font-family: Tahoma, Geneva, sans-serif;
        font-weight: bold;
    }

    .nav-link {
        color: white;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #ccc;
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

    .card {
        background-color: white;
        border: 1px solid #ddd;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .footer {
        background-color: #005f73;
        color: white;
        padding: 20px;
        text-align: center;
    }

    .action-buttons img {
        width: 20px;
        height: 20px;
        cursor: pointer;
        margin-right: 5px;
    }

    .action-buttons {
        white-space: nowrap;
    }

    .action-buttons a {
        color: #3058A0;
        text-decoration: none;
        margin-right: 10px;
    }

    .action-buttons a:hover {
        text-decoration: underline;
    }

    .action-buttons i {
        margin-right: 5px;
    }

    .container.mt-5 h2 {
        color: #24498D;
    }

    .titulo_pagina {
        color: #24498D;
    }

    .center-text {
        text-align: center;
        vertical-align: middle;
        height: 100%;
        display: table-cell;
    }
</style>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <a class="navbar-brand" href="crea_usuario.php">
            <img src="../imagenes/ICO/favicon.ico" alt="Logo" style="width: 32px; height: 32px;">
            <span class="titulo_pagina">BAHIAWEB</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item active">
                    <a class="nav-link" href="../paginas/crea_usuario.php">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../paginas/intra_usuario.php">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../paginas/intra_grupos.php">Grupos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../paginas/intra_rol.php">Roles</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <h2>Gestión de Grupos</h2>
        <div class="card p-4 shadow" style="border: 1px solid #EBBD30;">
            <form id="createGroupForm">
                <input type="hidden" id="id_grupo" name="id_grupo">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nombre_grupo">Nombre del Grupo</label>
                        <input name="nombre_grupo" type="text" required class="form-control" id="nombre_grupo">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="status">status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="">Seleccione un status</option>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>
                <!-- Botones más estilizados --> 
                <!-- Botones alineados horizontalmente y más cercanos entre ellos -->
                <div class="btn-group" role="group">
                  <button id="btn_crea_grupo" type="button" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Crear
                  </button>
                  <button id="btn_modifica_grupo" type="button" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Modificar
                  </button>
                  <button id="btn_elimina_grupo" type="button" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i> Eliminar
                  </button>
                </div>

               
            </form>
        

        <div class="table-responsive-container mt-5">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Grupo</th>
                        <th>Nombre del Grupo</th>
                        <th>status</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Consulta para obtener los grupos
                    $consultaGrupos = "SELECT id_grupo, nombre_grupo, status FROM OPE_GRUPO WHERE status = 1";
                    $resultGrupos = sqlsrv_query($conn, $consultaGrupos);
                    while ($rowGRP = sqlsrv_fetch_array($resultGrupos)) {
                        echo "<tr>";
                        echo "<td>{$rowGRP['id_grupo']}</td>";
                        echo "<td>{$rowGRP['nombre_grupo']}</td>";
                        echo "<td>" . ($rowGRP['status'] == 1 ? 'Activo' : 'Inactivo') . "</td>";
                        echo "<td class='action-buttons'>";
                        echo "<a href='javascript:void(0);' onclick='editarGrupo({$rowGRP['id_grupo']}, \"{$rowGRP['nombre_grupo']}\", {$rowGRP['status']});'><i class='fa fa-edit'></i> Editar</a>";
                        echo "<a href='javascript:void(0);' onclick='eliminarGrupo({$rowGRP['id_grupo']});'><i class='fa fa-trash'></i> Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
    <footer class="bg-light text-center text-lg-start mt-4">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © 2025 Gestión de Grupos
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>  
<script>
function editarGrupo(id_grupo, nombre_grupo, status) {
    // Rellenar el formulario con los datos del grupo
    $("#id_grupo").val(id_grupo);
    $("#nombre_grupo").val(nombre_grupo);
    $("#status").val(status);

    // Cambiar el texto del botón de crear grupo a "Modificar Grupo"
    $("#btn_crea_grupo").hide();
    $("#btn_modifica_grupo").show();
    $("#btn_elimina_grupo").hide();
}

// Función para eliminar el grupo
function eliminarGrupo(id_grupo) {
    if (confirm("¿Estás seguro de que deseas eliminar este grupo?")) {
        $.ajax({
            type: "POST",
            dataType: "html",
            url: "../datos/intra_alm_grupo.php",
            data: { id_grupo: id_grupo, action: 'eliminar' },
            cache: false,
            success: function(result) {
                alert(result);
                if(result == 1) {
                    toastr.success('Grupo eliminado con éxito!', "Éxito!", {
                        "showDuration": "50",
                        "hideDuration": "500",
                        "timeOut": "2000",
                        "extendedTimeOut": "1000",
                        "preventDuplicates": true,
                        "progressBar": true,
                        "positionClass": "toast-top-full-width"
                    });
                    // Recargar la página para mostrar los datos actualizados
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000);
                } else {
                    toastr.error('Error al eliminar el grupo!', "Error!", {
                        "showDuration": "50",
                        "hideDuration": "500",
                        "timeOut": "2000",
                        "extendedTimeOut": "1000",
                        "preventDuplicates": true,
                        "progressBar": true,
                        "positionClass": "toast-top-full-width"
                    });
                }
            },
            error: function(xhr, status, error) {
                alert("Problemas con la página Grupos ... comuníquese con el Personal de Sistemas!!! " + xhr.responseText);
            }
        });
    }
}


// Llamar a esta función en el evento de clic en el botón "Modificar Grupo"
$(document).ready(function() {
    $("#btn_modifica_grupo").click(function() {
		
        // Validar que los campos no estén vacíos
        var nombreGrupo = $("#nombre_grupo").val();
        var status = $("#status").val();

        if (nombreGrupo === "" || status === "") {
            toastr.error('Por favor complete todos los campos.', "Error de Validación", {
                "showDuration": "50",
                "hideDuration": "500",
                "timeOut": "2000",
                "extendedTimeOut": "1000",
                "preventDuplicates": true,
                "progressBar": true,
                "positionClass": "toast-top-full-width"
            });
            $("#nombre_grupo").focus();
			return false; // No continuar si hay campos vacíos
			 
        }
		
		
        $.ajax({
            type: "POST",
            dataType: "html",
            url: "../datos/intra_alm_grupo.php",
            data: $("#createGroupForm").serialize() + "&action=modificar",
            cache: false,
            success: function(result) {
                alert(result);
                if(result == 1) {
                    toastr.success('Grupo modificado con éxito!', "Éxito!", {
                        "showDuration": "50",
                        "hideDuration": "500",
                        "timeOut": "2000",
                        "extendedTimeOut": "1000",
                        "preventDuplicates": true,
                        "progressBar": true,
                        "positionClass": "toast-top-full-width"
                    });
                } else {
                    toastr.error('Error al modificar el grupo!', "Error!", {
                        "showDuration": "50",
                        "hideDuration": "500",
                        "timeOut": "2000",
                        "extendedTimeOut": "1000",
                        "preventDuplicates": true,
                        "progressBar": true,
                        "positionClass": "toast-top-full-width"
                    });
                }
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            },
            error: function(error) {
                alert("Problemas con la página Grupos ... comuníquese con el Personal de Sistemas!!! " + error);
            }
        });
    });
	

    $("#btn_crea_grupo").click(function() {
        // Validar que los campos no estén vacíos
        var nombreGrupo = $("#nombre_grupo").val();
        var status = $("#status").val();

        if (nombreGrupo === "" || status === "") {
            toastr.error('Por favor complete todos los campos.', "Error de Validación", {
                "showDuration": "50",
                "hideDuration": "500",
                "timeOut": "2000",
                "extendedTimeOut": "1000",
                "preventDuplicates": true,
                "progressBar": true,
                "positionClass": "toast-top-full-width"
            });
            $("#nombre_grupo").focus();
			return false; // No continuar si hay campos vacíos
			 
        }

        $.ajax({
            type: "POST",
            dataType: "html",
            url: "../datos/intra_alm_grupo.php",
            data: $("#createGroupForm").serialize() + "&action=crear",
            cache: false,
            success: function(result) {
                alert(result);
                if(result == 1) {
                    toastr.success('Grupo creado con éxito!', "Éxito!", {
                        "showDuration": "50",
                        "hideDuration": "500",
                        "timeOut": "2000",
                        "extendedTimeOut": "1000",
                        "preventDuplicates": true,
                        "progressBar": true,
                        "positionClass": "toast-top-full-width"
                    });
                } else {
                    toastr.error('Error al crear el grupo!', "Error!", {
                        "showDuration": "50",
                        "hideDuration": "500",
                        "timeOut": "2000",
                        "extendedTimeOut": "1000",
                        "preventDuplicates": true,
                        "progressBar": true,
                        "positionClass": "toast-top-full-width"
                    });
                }
                // Recargar la página para mostrar los datos actualizados
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            },
            error: function(xhr, status, error) {
                alert("Problemas con la página Grupos ... comuníquese con el Personal de Sistemas!!! " + xhr.responseText);
            }
        });
    });



	
});
</script>