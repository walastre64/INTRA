<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
// ------------------------------------------------->
session_valida();
$conn = conectate();


$id_usuario 	= $_SESSION['id'];

$txt_id_item	= ($_POST['txt_id_item']);
$txt_bulto		= ($_POST['txt_bulto']);
$txt_paquete	= ($_POST['txt_paquete']);
$txt_unidad		= ($_POST['txt_unidad']);
$cbo_solictud	= ($_POST['cbo_solictud']);
$status			= ($_POST['status']);


$valor_consulta = 0;

$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_ACT_SOLICITUD_X_ITEM] ";
$qry1 .=    "".$txt_id_item."";
$qry1 .=    ",".$cbo_solictud."";
$qry1 .=    ",".$txt_bulto."";
$qry1 .=    ",".$txt_paquete."";
$qry1 .=    ",".$txt_unidad."";
$qry1 .=    ",".$id_usuario."";
$qry1 .=    ",".$status."";
//echo $qry1;

$rst1 = sqlsrv_query( $conn, $qry1, array(), array("Scrollable"=>"buffered"));
if (! $rst1) {  
   echo "Error en la ejecuci?n de la instrucci?n ".$qry1.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   $valor_consulta  = "0"."/";
   exit;					   
}else{
	while( $row = sqlsrv_fetch_array( $rst1, SQLSRV_FETCH_NUMERIC) ) 
	{
		$valor_consulta = $row[0]; // valor 1 indica qe se ejecuto el SP
	}
}

sqlsrv_free_stmt( $rst1 );  
sqlsrv_close( $conn );  

echo $valor_consulta;

?>
