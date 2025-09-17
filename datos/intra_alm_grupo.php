<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();

// Obtener los datos del formulario
$id_grupo      = isset($_POST['id_grupo']) 		? $_POST['id_grupo'] : '';
$nombre_grupo  = isset($_POST['nombre_grupo']) 	? $_POST['nombre_grupo'] : '';
$status        = isset($_POST['status']) 		? $_POST['status'] : '';
$action        = isset($_POST['action']) 		? $_POST['action'] : '';

// Variable para almacenar la consulta SQL
$sql = '';

// Verificar la acción a realizar
if ($action == 'crear') {
    $sql = "INSERT INTO OPE_GRUPO (nombre_grupo, status) VALUES (?, ?)";
    $params = array($nombre_grupo, $status);
} elseif ($action == 'modificar') {
    $sql = "UPDATE OPE_GRUPO SET nombre_grupo = ?, status = ? WHERE id_grupo = ?";
    $params = array($nombre_grupo, $status, $id_grupo);
} elseif ($action == 'eliminar') {
    $sql = "UPDATE OPE_GRUPO SET status = 0 WHERE id_grupo = ?";
    $params = array($id_grupo);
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
