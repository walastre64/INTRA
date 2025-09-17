<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");


$conn = conectate();
ini_set('memory_limit', '512M');
ini_set('sqlsrv.ClientBufferMaxKBSize', '1048576'); // 1GB

session_start();

// verifico que el usuario exista con esa cedula
$qry = "
SELECT TOP 1 c_codigo, c_descri, CAST(c_FileImagen AS VARBINARY(MAX)) AS c_FileImagen
FROM ma_productos
WHERE c_FileImagen IS NOT NULL and c_Departamento not in ( '029','028','008','011')

";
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
		
/*
		while ($rowbus = sqlsrv_fetch_array($rst, SQLSRV_FETCH_ASSOC)) {
			$rowbus['c_FileImagen'] = base64_encode($rowbus['c_FileImagen']);
			$datos[] = $rowbus;
		}
*/
		while ($row = sqlsrv_fetch_array($rst, SQLSRV_FETCH_ASSOC)) {
			// Decodifica el binario si la imagen está almacenada como blob
			$imagen = base64_encode($row['c_FileImagen']);
				echo '<img src="data:image/jpeg;base64,' . base64_encode($row['c_FileImagen']) . '" alt="Test">';			
			
		}



	} //fin if rowCount	
	
	
} // fin if rs


//echo $rowCount;
//echo $qry.' - '.'<br>'.$datos;
//echo json_encode($datos);
//echo $imagen;

