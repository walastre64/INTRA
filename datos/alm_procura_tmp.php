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

$datos			= ($_POST['tuArrJson']);
$array = json_decode($datos,true);

$id_usuario 		= $_SESSION['id'];
$status				= 1;
$codigo_c 			= $array[0];
$nombre_prod 		= $array[1];
$bulto				= $array[2];
$paquete			= $array[3];
$unidad				= $array[4];
$correlativo		= $array[5];
$item				= $array[6];
$cbo_area_solicita	= $array[7];

//echo $valor = "bulto ".$bulto."-"."paquete ".$paquete."-"."unidad ".$unidad

$observacion = "";

$valor_consulta = 0;

$qry  =  "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_ALM_SOLICITUDP_TMP] ";
$qry .=    "".$correlativo."";
$qry .=    ",".$item."";
$qry .=    ",'".$codigo_c."'";
$qry .=    ",'".$nombre_prod."'";
$qry .=    ",".$bulto."";
$qry .=    ",".$paquete."";
$qry .=    ",".$unidad."";
$qry .=    ",'".$observacion."'";
$qry .=    ",".$id_usuario."";
$qry .=    ",".$status."";
$qry .=    ",".$cbo_area_solicita."";

$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));

if (! $rst) {  
   echo "Error en la ejecución de la instrucción ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}else{

	//$valor_consulta = "1".$qry;// [c_Codigo]
	$valor_consulta = "1";// [c_Codigo]

} // fin if rs

sqlsrv_free_stmt( $rst );  
sqlsrv_close( $conn );  

echo $valor_consulta;

?>
