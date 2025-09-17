<?php
header("Content-Type: application/json");
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");

$conn = conectate();

$month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

$sql = "SELECT 
            c_CodMoneda,
            AVG(n_FactorPeriodo) AS tasa_promedio
        FROM 
            MA_HISTORICO_MONEDAS
        WHERE 
            (c_CodMoneda = 'USD' OR c_CodMoneda = 'EUR')
            AND MONTH(d_FechaCambioActual) = ?
            AND YEAR(d_FechaCambioActual) = ?
        GROUP BY 
            c_CodMoneda";

$params = array($month, $year);
$stmt = sqlsrv_query($conn, $sql, $params);
if($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$tasas_promedio = array();
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $tasas_promedio[] = $row;
}

sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);

// Devolver los datos en formato JSON
echo json_encode($tasas_promedio);
?>
