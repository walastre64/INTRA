<?php
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
$conn = conectate();

ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');


$id = $_POST['id'];
$fecha = $_POST['fecha'];
$nombre = $_POST['nombre'];
$tipo = $_POST['tipo'];

if ($id) {
    $sql = "UPDATE OPE_FERIADO SET fecha=?, nombre=?, tipo=? WHERE id=?";
    $params = array($fecha, $nombre, $tipo, $id);
} else {
    $sql = "INSERT INTO Feriados (fecha, nombre, tipo) VALUES (?, ?, ?)";
    $params = array($fecha, $nombre, $tipo);
}

$stmt = sqlsrv_query($conn, $sql, $params);
?>