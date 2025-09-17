<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv4.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
// ------------------------------------------------->
//session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
session_start();

// Obtener el mes actual 
$mes = date('m'); // Consulta SQL 
$sql = "SP_BUS_CUMPLE ".$mes;
		
		$params = array($mes); 
		$stmt = sqlsrv_query($conn, $sql, $params); 
		
		if ($stmt === false) { 
			die(print_r(sqlsrv_errors(), true)); 
		} 
			$empleados = array(); 
		
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) 
		{ 
			$empleados[] = $row; 
		} 
		
		// Devolver los datos en formato JSON 
		header('Content-Type: application/json'); 
		echo json_encode($empleados); 
		sqlsrv_free_stmt($stmt); 
		sqlsrv_close($conn);
		
		