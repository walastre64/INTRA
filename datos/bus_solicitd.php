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
session_start();


$valorSolicitud	= ($_POST['valorSolicitud']);	


// verifico que el usuario exista con esa cedula
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_SOLICITUD_X_CODIGOSP] ".$valorSolicitud;
//echo $qry;

$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
if (! $rst) {  
   echo "Error en la ejecuci�n de la instrucci�n ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}else{
	$rowCount = sqlsrv_num_rows( $rst );		
	$datos = "<tbody>";
	if($rowCount > 0)
	{		
		
		while( $rowbus = sqlsrv_fetch_array($rst)) 		
		{	
			$datos .= "<tr onclick=\"javascript:PaseValor(".$rowbus[1].",'".$rowbus[2]."','".$rowbus[3]."',".$rowbus[4].",".$rowbus[5].",".$rowbus[6].")\">";
			$datos .= "<td><strong>".$rowbus[1]."</strong></td>"; 	// [id_item]			
			$datos .= "<td><strong>".$rowbus[2]."</strong></td>"; 	// [c_codigo]
			$datos .= "<td><strong>".$rowbus[3]."</strong></td>"; 	// [c_descri]
			$datos .= "<td><strong>".$rowbus[8]."</strong></td>";	// [fecha_crea]
			$datos .= "<td><strong>".$rowbus[4]."</strong></td>"; 	// [bulto]	
			$datos .= "<td><strong>".$rowbus[5]."</strong></td>"; 	// [cantidadxemp]
			$datos .= "<td><strong>".$rowbus[6]."</strong></td>"; 	// [unidad]			
			$datos .= "</tr>";			
		} // fin while
		 $datos .= "</tbody>";
		
	}else{		
			// Datos no existente
			$datos.= "0";
			

	} //fin if rowCount	
	
} // fin if rs

sqlsrv_free_stmt( $rst );  
sqlsrv_close( $conn );  


//echo $qry.' - '.$datos;
$resp = array( "datos"=>$datos );
echo json_encode($resp);


?>