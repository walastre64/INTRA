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


//$valorSolicitud	= ($_POST['valorSolicitud']);	

$opcion		= ($_POST['opcion']);
$area		= ($_POST['area']);
$mes		= ($_POST['mes']);
$f1 		= ($_POST['f1']);
$f2 		= ($_POST['f1']);

$codigo		= ($_POST['codigo']);
$descrip	= ($_POST['descrip']);


if($f1 == '01/01/1900')
	$f1  = "''";

if($f2 == '01/01/1900')
	$f2  = "''";

if($codigo == '')
	$codigo	= 0;

if($descrip == '')
	$descrip = "''";

// Consulta SQL para obtener los registros
$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].SP_BUS_ESTADITICA ".$opcion.",".$area.",".$mes.",".$f1.",".$f2.",".$codigo.",".$descrip;
$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));

if (! $rst) {  
	echo "Error en la ejecución de la instrucción ".$qry.".\n";
	die( print_r2( sqlsrv_errors(), true));  
	exit;
}else{
	$rowCount = sqlsrv_num_rows( $rst );		

	$datos = "<thead>";
	$datos .="<th>Area</th>";
	$datos .="<th>Mes</th>";
	$datos .="<th>Fecha Ini.</th>";
	$datos .="<th>Fecha Fin</th>";
	$datos .="<th>Codigo</th>";
	$datos .="<th>Descripcion</th>";
	$datos .="<th>Bulto</th>";
	$datos .="<th>CtxEmp</th>";
	$datos .="<th>Unidad</th>";
	$datos .="</thead>";
		
	$datos .="<tbody>";
	if($rowCount > 0)
	{		
		
		while( $rowbus = sqlsrv_fetch_array($rst)) 		
		{	

			$datos .="<tr>";
			$datos .= "<td>".$rowbus['area_solicita']."</td>"; 	// [area_solicita]
			$datos .= "<td>".$rowbus['nombremes']."</td>"; 		// [area_solicita]
			$datos .= "<td>".$rowbus['fecha_crea']."</td>"; 		// [area_solicita]
			$datos .= "<td>".$rowbus['fecha_mod']."</td>"; 		// [area_solicita]
			$datos .= "<td>".$rowbus['c_codigo']."</td>"; 			// [area_solicita]
			$datos .= "<td>".$rowbus['c_descri']."</td>"; 			// [area_solicita]
			$datos .= "<td>".$rowbus['bulto']."</td>"; 			// [area_solicita]
			$datos .= "<td>".$rowbus['cantidadxemp']."</td>"; 		// [area_solicita]
			$datos .= "<td>".$rowbus['unidad']."</td>"; 			// [area_solicita]
			
			$datos .="</tr>";
        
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