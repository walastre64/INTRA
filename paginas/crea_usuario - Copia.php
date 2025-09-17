<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="shortcut icon" type="image/x-icon" href="../imagenes/ICO/favicon.ico"/>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        .table-responsive-container {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            margin-top: 25px;
        }

        .action-buttons a {
            margin: 0 5px;
            color: #3058A0;
        }

        .action-buttons a:hover {
            color: #24498D;
        }

        .center-text {
            text-align: center;
            vertical-align: middle;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0;
        }
    </style>
</head>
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

<div class="container mt-5">
    <h2>Gestión de Usuarios</h2>
    <div class="card p-4 shadow" style="border: 1px solid #EBBD30;">
        <div class="table-responsive-container">
            <table id="usersTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Cargo</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Contenido generado por PHP -->
                    <?php
                    include 'functions.php';
                    $users = getUsers();
                    foreach ($users as $user) {
                        echo "<tr>
                                <td class='center-text'>{$user['id_usuario']}</td>
                                <td class='center-text'>{$user['cedula']}</td>
                                <td class='center-text'>{$user['nombre']}</td>
                                <td class='center-text'>{$user['apellido']}</td>
                                <td class='center-text'>{$user['cargo']}</td>
                                <td class='center-text'>{$user['email']}</td>
                                <td class='action-buttons center-text'>
                                    <a href='#' onclick='editUser({$user['id_usuario']})' title='Editar'><i class='fas fa-edit'></i></a>
                                    <a href='#' onclick='deleteUser({$user['id_usuario']})' title='Eliminar'><i class='fas fa-trash'></i></a>
                                </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="bg-light text-center text-lg-start mt-4">
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
        © 2025 Gestión de Usuarios
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>  
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        },
        "pagingType": "full_numbers",
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
    });
});
</script>
</body>
</html>
