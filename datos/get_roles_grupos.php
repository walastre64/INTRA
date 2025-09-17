<?php
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
// ------------------------------------------------->
//session_valida();
$conn = conectate();

$queryRoles = "SELECT id_rol, rol FROM OPE_ROL";
$queryGrupos = "SELECT id_grupo, nombre_grupo FROM OPE_GRUPO";

$roles = array();
$grupos = array();

$stmtRoles = sqlsrv_query($conn, $queryRoles);
if ($stmtRoles === false) {
    die(print_r(sqlsrv_errors(), true));
}
while ($row = sqlsrv_fetch_array($stmtRoles, SQLSRV_FETCH_ASSOC)) {
    $roles[] = $row;
}

$stmtGrupos = sqlsrv_query($conn, $queryGrupos);
if ($stmtGrupos === false) {
    die(print_r(sqlsrv_errors(), true));
}
while ($row = sqlsrv_fetch_array($stmtGrupos, SQLSRV_FETCH_ASSOC)) {
    $grupos[] = $row;
}


echo json_encode(array("roles" => $roles, "grupos" => $grupos));

sqlsrv_free_stmt($stmtRoles);
sqlsrv_free_stmt($stmtGrupos);
sqlsrv_close($conn);


?>
