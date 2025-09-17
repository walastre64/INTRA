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
    <title>Gestión de Roles</title>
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
        <a class="navbar-brand" href="gestionar_roles.php">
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
        <h2>Gestión de Roles</h2>
        <div class="card p-4 shadow" style="border: 1px solid #EBBD30;">
            <form id="createRoleForm">
                <input type="hidden" id="id_rol" name="id_rol">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="rol">Rol</label>
                        <input name="rol" type="text" required class="form-control" id="rol">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="grupo">Grupo</label>
                        <select class="form-control" id="grupo" name="grupo" required>
                            <option value="">Seleccione un grupo</option>
                            <?php 
                            // Consulta para obtener los grupos
                            $consultaGrupos = "SELECT id_grupo, nombre_grupo FROM OPE_GRUPO";
                            $resultGrupos = sqlsrv_query($conn, $consultaGrupos);
                            while ($rowGRP = sqlsrv_fetch_array($resultGrupos)) {
                                echo "<option value='{$rowGRP['id_grupo']}'>{$rowGRP['nombre_grupo']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

<!-- Botones de rol alineados horizontalmente y más cercanos entre ellos -->
<div class="btn-group" role="group">
  <button id="btn_crea_rol" type="button" class="btn btn-outline-primary btn-sm">
    <i class="bi bi-plus-circle"></i> Crear
  </button>
  <button id="btn_modifica_rol" type="button" class="btn btn-outline-warning btn-sm">
    <i class="bi bi-pencil-square"></i> Modificar
  </button>
  <button id="btn_elimina_rol" type="button" class="btn btn-outline-danger btn-sm">
    <i class="bi bi-trash"></i> Eliminar
  </button>
</div>

</form>


<div class="table-responsive-container mt-5">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID Rol</th>
                <th>Rol</th>
                <th>Grupo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consulta para obtener los roles
            $consultaRoles = "SELECT r.id_rol, r.rol, g.nombre_grupo,g.id_grupo FROM OPE_ROL r INNER JOIN [OPE_GRUPO] g ON r.id_grupo = g.id_grupo where r.status = 1";
            $resultRoles = sqlsrv_query($conn, $consultaRoles);
            while ($rowROL = sqlsrv_fetch_array($resultRoles)) {
                echo "<tr>";
                echo "<td>{$rowROL['id_rol']}</td>";
                echo "<td>{$rowROL['rol']}</td>";
                echo "<td>{$rowROL['nombre_grupo']}</td>";
                echo "<td class='action-buttons'>";
                echo "<a href='javascript:void(0);' onclick='editarRol({$rowROL['id_rol']}, \"{$rowROL['rol']}\", {$rowROL['id_grupo']});'><i class='fa fa-edit'></i> Editar</a>";
                echo "<a href='javascript:void(0);' onclick='eliminarRol({$rowROL['id_rol']});'><i class='fa fa-trash'></i> Eliminar</a>";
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
            © 2025 Gestión de Roles
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // Enviar datos del formulario y manejar la respuesta
    $(document).ready(function() {
        $("#btn_crea_rol").click(function() {
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "../datos/intra_alm_rol.php",
                data: $("#createRoleForm").serialize() + "&action=crear",
                cache: false,
                success: function(result) {
                    if(result == 1) {
                        toastr.success('Rol creado con éxito!', "Éxito!", {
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
                        toastr.error('Error al crear el rol!', "Error!", {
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
                error: function(error) {
                    alert("Problemas con la página Roles ... comuníquese con el Personal de Sistemas!!! " + error);
                }
            });
        });

        $("#btn_modifica_rol").click(function() {
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "../datos/intra_alm_rol.php",
                data: $("#createRoleForm").serialize() + "&action=modificar",
                cache: false,
                success: function(result) {
                    if(result == 1) {
                        toastr.success('Rol modificado con éxito!', "Éxito!", {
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
                        toastr.error('Error al modificar el rol!', "Error!", {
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
                error: function(error) {
                    alert("Problemas con la página Roles ... comuníquese con el Personal de Sistemas!!! " + error);
                }
            });
        });

        $("#btn_elimina_rol").click(function() {
            $.ajax({
                type: "POST",
                dataType: "html",
                url: "../datos/intra_alm_rol.php",
                data: $("#createRoleForm").serialize() + "&action=eliminar",
                cache: false,
                success: function(result) {
                    if(result == 1) {
                        toastr.success('Rol eliminado con éxito!', "Éxito!", {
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
                        toastr.error('Error al eliminar el rol!', "Error!", {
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
                error: function(error) {
                    alert("Problemas con la página Roles ... comuníquese con el Personal de Sistemas!!! " + error);
                }
            });
        });
    });

    // Función para editar el rol
    function editarRol(id_rol, rol, id_grupo) {
        // Rellenar el formulario con los datos del rol
        $("#id_rol").val(id_rol);
        $("#rol").val(rol);
        $("#grupo").val(id_grupo);

        // Cambiar el texto del botón de crear rol a "Modificar Rol"
        $("#btn_crea_rol").hide();
        $("#btn_modifica_rol").show();
        $("#btn_elimina_rol").hide();
    }
	
	// Función para eliminar el rol
// Función para eliminar el rol
function eliminarRol(id_rol) {
    if (confirm("¿Estás seguro de que deseas eliminar este rol?")) {
        $.ajax({
            type: "POST",
            dataType: "html",
            url: "../datos/intra_alm_rol.php",
            data: { id_rol: id_rol, action: 'eliminar' },
            cache: false,
            success: function(result) {
                alert(result);
                if(result == 1) {
                    toastr.success('Rol eliminado con éxito!', "Éxito!", {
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
                    toastr.error('Error al eliminar el rol!', "Error!", {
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
                alert("Problemas con la página Roles ... comuníquese con el Personal de Sistemas!!! " + xhr.responseText);
            }
        });
    }
}
</script>
