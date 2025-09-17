<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv2.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
// ------------------------------------------------->
//session_valida();
$conn = conectate2();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
session_start();


$valorCedula = ($_POST['valorCedula']);	
$valormes	 = ($_POST['valormes']);	
$valorano	 = ($_POST['valorano']);
$valorgen	 = ($_POST['valorgen']);


$valorSolicitud	= 0;	


// verifico que el usuario exista con esa cedula
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_DATA_ASISTENCIA] '".$valorCedula."',".$valorgen.",".$valormes.",".$valorano;
//$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_DATA_ASISTENCIA] 0,81,7,2024";


$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
if (! $rst) {  
   echo "Error en la ejecuci�n de la instrucci�n ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}else{
	$rowCount = sqlsrv_num_rows( $rst );		
	$datos = "";
	if($rowCount > 0)
	{		
		
		$datos = array();
		
		while( $rowbus = sqlsrv_fetch_array($rst)) 		
		{	
			
			 $datos[] = $rowbus;
		} // fin while
		
		
	}else{		
			// Datos no existente
			$datos.= "0";
			

	} //fin if rowCount	
	
} // fin if rs


//echo json_encode($qry);

//	if(sizeof($arrayVacio) == 0)
//		echo $datos[] = 0;
//	else
echo json_encode($datos);

