<?php
header("Content-Type: application/json");
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");

$conn = conectate();

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$currentYear = date('Y');  // Año actual
$rowsPerPage = 30;  // Número de registros por página
$offset = ($page - 1) * $rowsPerPage;

$sql = "SELECT 
            CONVERT(VARCHAR(10), d_FechaCambioActual, 103) AS ultima_fecha,
            DATENAME(dw, d_FechaCambioActual) AS DIA,
            MONTH(d_FechaCambioActual) AS Mes,
            YEAR(d_FechaCambioActual) AS Ano,
            c_Descripcion AS Moneda,
            n_FactorPeriodo AS Factor
        FROM 
            MA_HISTORICO_MONEDAS
        WHERE 
            YEAR(d_FechaCambioActual) = ?
        ORDER BY 
            MONTH(d_FechaCambioActual) DESC, d_FechaCambioActual DESC";

$params = array($currentYear, $offset, $rowsPerPage);
$stmt = sqlsrv_query($conn, $sql, $params);
if($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$monedas = array();
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $monedas[] = $row;
}

sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);

// Devolver los datos en formato JSON
echo json_encode($monedas);
?>