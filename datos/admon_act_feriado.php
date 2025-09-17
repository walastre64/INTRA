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
//$sql = "DELETE FROM OPE_FERIADO WHERE id=?";
$sql = "UPDATE SET STATUS = 0 WHERE id=?";
$params = array($id);
$stmt = sqlsrv_query($conn, $sql, $params);
?>