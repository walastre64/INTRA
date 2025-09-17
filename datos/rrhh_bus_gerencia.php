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
session_start();


$valorCedula	= ($_POST['valorCedula']);	


// verifico que el usuario exista con esa cedula
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_GERENCIA] ".$valorCedula;
$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
if (! $rst) {  
   echo "Error en la ejecuci�n de la instrucci�n ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}else{
	$rowCount = sqlsrv_num_rows( $rst );		
	$datos = "<option value=0>--</option>";
	if($rowCount > 0)
	{		
		
		while( $rowbus = sqlsrv_fetch_array($rst)) 		
		{		
			$datos .= "<option value=".$rowbus[0].">".$rowbus[1]."</option>";
		} // fin while
	
	}else{		
			// Datos no existente
			$datos.= "0";
			

	} //fin if rowCount	
	
} // fin if rs

sqlsrv_free_stmt( $rst );  
sqlsrv_close( $conn );  

echo $qry.' - '.$datos;
$resp = array( "datos"=>$datos );
echo json_encode($resp);


?>