<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();

// Obtener los datos del formulario
$id_rol     = isset($_POST['id_rol'])   ? $_POST['id_rol']  : '';
$rol        = isset($_POST['rol'])      ? $_POST['rol']     : '';
$id_grupo   = isset($_POST['grupo'])    ? $_POST['grupo']   : '';
$action     = isset($_POST['action'])   ? $_POST['action']  : '';

// Variable para almacenar la consulta SQL
$sql = '';

// Verificar la acción a realizar
if ($action == 'crear') {
    $sql = "INSERT INTO OPE_ROL (rol, id_grupo) VALUES (?, ?)";
    $params = array($rol, $id_grupo);
} elseif ($action == 'modificar') {
    $sql = "UPDATE OPE_ROL SET rol = ?, id_grupo = ? WHERE id_rol = ?";
    $params = array($rol, $id_grupo, $id_rol);
} elseif ($action == 'eliminar') {
    $sql = "update OPE_ROL set [status] = 0 WHERE id_rol = ?";
    $params = array($id_rol);
}

// Ejecutar la consulta SQL
$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt === false) {
    echo "Error en la consulta SQL: $sql con parámetros: ";
    print_r($params);
} else {
    echo 1; // Éxito
}

// Cerrar la conexión
sqlsrv_close($conn);
?>
