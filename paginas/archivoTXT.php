<?php
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
// ------------------------------------------------->


// Recibe los datos enviados por AJAX
$datos	= ($_POST['productos']);
$array 	= json_decode($datos,true);

$CodStellar			= $array[0];
$Bulto				= $array[1];
$CtxEmp				= $array[2];
$Unidad				= $array[3];

$valor_consulta = 0;


function guarda_data($codigostellar){
	
	$conn = conectate();
	$qry = "OPE_ACT_ITEM_TXT '".$codigostellar."'";
	$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));	
	if (! $rst) {  
		$valorqry = 0;
	}else{	
		$valorqry = sqlsrv_fetch_array($rst);
		$valorqry = $valorqry[0];
	}
	
	return $valorqry;
}

$carpeta 		= "../inventario/";
$nombre_archivo = date("dmY") . "_inventario.txt";
$rutaCompleta 	= $carpeta . $nombre_archivo;
$contenido 		= "$CodStellar;$Bulto;$CtxEmp;$Unidad\n";

$nombreArchivo = $rutaCompleta; 
file_put_contents($nombreArchivo, $contenido, FILE_APPEND | LOCK_EX);
$valor = guarda_data($CodStellar);
if($valor == 1)	
	$valor_consulta = 1;
else
	$valor_consulta = 0;

echo $valor_consulta;
?>