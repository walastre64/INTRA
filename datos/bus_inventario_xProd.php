<?php
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
// include('../restringir/restringir.ini.php');
// ------------------------------------------------->
ini_set('memory_limit', '256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need
ini_set('sqlsrv.ClientBufferMaxKBSize', '524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size', '524288');

// session_valida();
$conn = conectate();
session_start();

$txt_codigo = $_POST['txt_codigo'];
// $txt_codigo = '000205';

// verifico que el usuario exista con esa cedula
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_INVENTARIO_X_PROD] '" . $txt_codigo . "'";
// echo $qry.'<BR>';
$rst = sqlsrv_query($conn, $qry, array(), array("Scrollable" => "buffered"));
if (!$rst) {
    echo "Error en la ejecución de la instrucción " . $qry . ".\n";
    die(print_r2(sqlsrv_errors(), true));
    exit;
} else {
    $rowCount = sqlsrv_num_rows($rst);

    if ($rowCount > 0) {
        $valor_consulta = '';
        while ($rowusu = sqlsrv_fetch_array($rst)) {
            if ($rowusu[1] == 0) {
                $valor_consulta .= $rowusu[3] . ' - Sin Inventario/';
            } else {
                $valor_consulta .= $rowusu[3] . ' Cantidad:' . $rowusu[1] . "/";
            }
        } // fin while
    } else {
        // usuario no existente
        $valor_consulta = 0;
    } // fin if rowCount
} // fin if rs

sqlsrv_free_stmt($rst);
sqlsrv_close($conn);

echo $valor_consulta;
?>
