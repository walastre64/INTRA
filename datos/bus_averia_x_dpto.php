<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
// ------------------------------------------------->
//session_valida();
$conn = conectate();
session_start();


$cbo_departamento	= ($_POST['cbo_departamento']);	
//$cbo_area_solicita	= 120;	

echo $cbo_departamento;

/*

$color = "blue";

$valor_consulta = '';
$v = 0;


	$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_AVERIA_X_DPTO] '".$cbo_departamento."'";
	$rst1 = sqlsrv_query( $conn, $qry1, array(), array("Scrollable"=>"buffered"));
	if (! $rst1) {  
	   echo "Error en la ejecución de la instrucción ".$qry1.".\n";
	   die( print_r2( sqlsrv_errors(), true));  
	   exit;
	}
	
	$rowCount1 = sqlsrv_num_rows( $rst1 );
	//echo $rowCount1;

	if($rowCount1  > 0){

		$datos = array();
		while( $rowbus = sqlsrv_fetch_array($rst)) 		
		{	
			
			 $datos[] = $rowbus;
		} // fin while
		
		$v = 1;
	
  }else{
		$v = 'Departamento sin Averias';	  
  }
	
	echo $v."|".json_encode($datos);
*/
?>