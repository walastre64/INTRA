<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
// ------------------------------------------------->
//session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
session_start();


$tipomoneda	= $_POST['tipomoneda'];
//$fecha		= $_POST['fecha'];

//$valorSolicitud	= '033';

//$tipomoneda	= 1;
$fecha		= '07/01/2025';

// verifico que el usuario exista con esa cedula
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_SALDOXFECHA] '".$fecha."',".$tipomoneda;
$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
if (! $rst) {
   echo "Error en la ejecución de la instrucción ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}else{
	$rowCount = sqlsrv_num_rows( $rst );	

	if($rowCount > 0)
	{		
		while( $rowusu = sqlsrv_fetch_array($rst)) 		
		{		
			$valor_consulta  = "1"."-";
			$valor_consulta .= $rowusu[0]."-"; // id 
			$valor_consulta .= $rowusu[1]."-"; // id_tipo_moneda 
			$valor_consulta .= $rowusu[2]."-"; // saldo 
			$valor_consulta .= $rowusu[3]."-"; // fecha
			$valor_consulta .= $rowusu[4]; 	   // id_usuario
			
		} // fin while
	
	}else{
		
			// usuario no existente
			$valor_consulta  = "2"."-";


	} //fin if rowCount	
	
} // fin if rs

sqlsrv_free_stmt( $rst );  
sqlsrv_close( $conn );

//echo $qry.'<br>'.$valor_consulta;
echo $valor_consulta;
?>