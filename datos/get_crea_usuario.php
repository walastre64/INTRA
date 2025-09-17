<?php
header("Content-Type: application/json;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");

$conn = conectate();

$data = json_decode(file_get_contents('php://input'), true);

//{"cedula":"2124956","nombre":"MARGARITA","apellido":"LOPEZ"}


if (!isset($data['cedula']) || !isset($data['nombre']) || !isset($data['apellido'])) {
    echo json_encode(array("error" => "Faltan datos necesarios"));
    exit;
}
$cedula		= $data['cedula'];
$nombre 	= $data['nombre'];
$apellido 	= $data['apellido'];

$query = "INSERT INTO OPE_USUARIO (cedula,nombre, apellido) VALUES (?, ?, ?)";
$params = array($cedula,$nombre, $apellido);

$stmt = sqlsrv_query($conn, $query, $params);

if ($stmt === false) {
    echo json_encode(array("error" => sqlsrv_errors()));
    exit;
}

sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);

echo json_encode($data);

?>
