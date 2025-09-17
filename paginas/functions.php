<?php
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
$conn = conectate();


// Crear usuario
function createUser($data) {
    global $conn;
    $sql = "INSERT INTO OPE_USUARIO (cedula, password, nombre, apellido, cargo, email, status, fecha_crea, id_rol, id_grupo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params = array($data['cedula'], $data['password'], $data['nombre'], $data['apellido'], $data['cargo'], $data['email'], $data['status'], $data['fecha_crea'], $data['id_rol'], $data['id_grupo']);
    $stmt = sqlsrv_query($conn, $sql, $params);
    if($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
}

// Actualizar usuario
function updateUser($data) {
    global $conn;
    $sql = "UPDATE OPE_USUARIO SET cedula=?, password=?, nombre=?, apellido=?, cargo=?, email=?, status=?, fecha_mod=?, id_rol=?, id_grupo=? WHERE id_usuario=?";
    $params = array($data['cedula'], $data['password'], $data['nombre'], $data['apellido'], $data['cargo'], $data['email'], $data['status'], $data['fecha_mod'], $data['id_rol'], $data['id_grupo'], $data['id_usuario']);
    $stmt = sqlsrv_query($conn, $sql, $params);
    if($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
}

// Eliminar usuario
function deleteUser($id_usuario) {
    global $conn;
    $sql = "DELETE FROM OPE_USUARIO WHERE id_usuario=?";
    $params = array($id_usuario);
    $stmt = sqlsrv_query($conn, $sql, $params);
    if($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
}

// Obtener usuarios
function getUsers() {
    global $conn;
    $sql = "SELECT * FROM OPE_USUARIO where status = 1";
    $stmt = sqlsrv_query($conn, $sql);
    if($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

	$users = array();
	
    while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $users[] = $row;
    }
    return $users;
}
?>
