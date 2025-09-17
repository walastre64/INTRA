<?PHP
include('../restringir/restringir.ini.php');
session_valida();
?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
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

/* Mantén las otras clases que ya tienes */
body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0; /* Color de fondo */
    color: #333; /* Color del texto */
}

.navbar {
    background-color: #005f73; /* Color de la barra de navegación */
    color: white; /* Color del texto en la barra de navegación */
}

.navbar-brand {
    color: #00F;
    font-family: Tahoma, Geneva, sans-serif;
    font-weight: bold;
}

.nav-link {
    color: white; /* Color del texto en los enlaces de la barra de navegación */
}

.table {
    width: 100%; /* Asegura que la tabla ocupe el 100% del contenedor */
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
    background-color: #005f73; /* Color de fondo del pie de página */
    color: white; /* Color del texto en el pie de página */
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
    margin-right: 10px; /* Espacio entre los enlaces */
}

.action-buttons a:hover {
    text-decoration: underline;
}

.action-buttons i {
    margin-right: 5px; /* Espacio entre el ícono y el texto */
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

<div class="container mt-5">
    <h2>Gestión de Usuarios</h2>
    <div class="card p-4 shadow" style="border: 1px solid #EBBD30;">
        <div class="table-responsive-container">
            <table id="usersTable" class="table table-striped">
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
                                <td class='action-buttons'>
                                    <a href='#' onclick='editUser({$user['id_usuario']})' class='nav-link'><i class='fas fa-edit'></i> Editar</a>
                                    <a href='#' onclick='deleteUser({$user['id_usuario']})' class='nav-link'><i class='fas fa-trash'></i> Eliminar</a>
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
        "url": "https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
    }
});


});

function editUser(id) {

	//alert(id)
	// Redirige a la página de edición con el ID del usuario en la URL
	window.location.href = 'intra_usuario.php?id=' + id;
}

		

function deleteUser(id) {
	// Lógica para eliminar usuario
	window.location.href = 'intra_usuario_elimina.php?id=' + id;
	
}
 </script>
</body>
</html>
