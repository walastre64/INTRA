<?php
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); // Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");

$conn = conectate();
ini_set('memory_limit','256M');
ini_set('sqlsrv.ClientBufferMaxKBSize','524288');
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

$search = $_POST['search'];

$offset = isset($_POST['offset']) ? (int)$_POST['offset'] : 0;
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 250;

$sql = "{CALL sp_GetProductData(?, ?, ?)}";
$params = array("$search%", $offset, $limit);

$rst = sqlsrv_query($conn, $sql, $params);

if ($rst === false) {
    die(print_r(sqlsrv_errors(), true));
}

$datos = array();

while ($rowbus = sqlsrv_fetch_array($rst, SQLSRV_FETCH_ASSOC)) {
    $datos[] = $rowbus;
}

echo json_encode($datos);
?>
