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

$id_usuario 		= $_SESSION['id'];
$nuevoConcepto		= ($_POST['nuevoConcepto']);
$tipo_moneda		= ($_POST['tipo_moneda']);

$valor_consulta = 0;

$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_ALM_CONCEPTO_BALANCE] ";
$qry1 .=    "'".$nuevoConcepto."'";
$qry1 .=    ",".$tipo_moneda."";
$qry1 .=    ",".$id_usuario."";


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

//echo $qry1;
echo $valor_consulta;

?>
