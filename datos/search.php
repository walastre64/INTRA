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

$sql = "SELECT c_Codigo, c_Descri, n_Precio1, n_Precio2, n_Precio3 
        FROM MA_PRODUCTOS 
        WHERE (c_Codigo LIKE ? OR c_Descri LIKE ?) AND n_Activo = 1 
        ORDER BY c_Codigo
        OFFSET ? ROWS 
        FETCH NEXT ? ROWS ONLY";

//$params = array("%$search%", "%$search%", $offset, $limit);
$params = array("$search%", "$search%", $offset, $limit);
$options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);

$rst = sqlsrv_query($conn, $sql, $params, $options);

if (!$rst) {
    echo "Error en la ejecución de la instrucción.";
    die(print_r(sqlsrv_errors(), true));
}

$rowCount = sqlsrv_num_rows($rst);
$datos = array();

if ($rowCount > 0) {
    while ($rowbus = sqlsrv_fetch_array($rst, SQLSRV_FETCH_ASSOC)) {
        $datos[] = $rowbus;
    }
} else {
    $datos = "0";
}

echo json_encode($datos);
