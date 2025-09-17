<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en español es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
// ------------------------------------------------->
session_valida();
$conn = conectate();

$id_usuario 		= $_SESSION['id'];

$txt_codigo			= ($_POST['txt_codigo']);
$cbo_status			= ($_POST['cbo_status']);

$txt_observacion	= ($_POST['txt_observacion']);


/*
$id_usuario 		= 150;
$txt_codigo			= '000932';
$cbo_status			= 10;
$txt_observacion	= 'prueba';
*/
$valor_consulta = 0;

$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_ACT_AVERIA_TIENDA] ";
$qry1 .=    "".$txt_codigo."";
$qry1 .=    ",".$cbo_status."";
$qry1 .=    ",".$id_usuario."";
$qry1 .=    ",'".htmlspecialchars($txt_observacion, ENT_QUOTES, 'UTF-8')."'";



/*
	@PRM_AVERIA			INT,
	@PRM_STATUS			INT,
	@PRM_USUARIO		INT,
	@PRM_OBSERVACION	VARCHAR(500)
*/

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

//echo $qry1;
echo $valor_consulta;

?>
