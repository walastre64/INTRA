<?php
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE'); # Localiza en espa�ol es_Venezuela
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
// ------------------------------------------------->
session_valida();
$conn = conectate();
//session_start();


$nombre 	= $_SESSION['nombre'];
$cargop 	= $_SESSION['CARGO'];	
$nombrep 	= $_SESSION['nombre'];
//$nombre = 'NATACHA GRANADO'; 
//$cargop = 'ANALISTA PROCURA'; 


require_once ('../vendor/autoload.php');


$qry = "select convert(varchar(10),getdate(),103) as fecha,convert(varchar(10),getdate(),108) as hora,day(getdate()) as dia,month(getdate()) as mes,year(GETDATE()) as ano";
$rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
if (! $rst) {  
   echo "Error en la ejecución de la instrucción ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}
$tiempo = sqlsrv_fetch_array( $rst, SQLSRV_FETCH_ASSOC);

function nombremes($mes){
 setlocale(LC_TIME, 'spanish');  
 $nombre=strftime("%B",mktime(0, 0, 0, $mes, 1, 2000)); 
 return $nombre;
}

$ano			= $tiempo['ano'];
$dia			= $tiempo['dia'];
$nombre_mes		= nombremes($tiempo['mes']);
$mesactual		= $tiempo['mes'];
$fecha			= $tiempo['fecha'];
$hora			= $tiempo['hora'];


// recibir por el get los valores de las ordenes y el relleno
//SP_BUS_SOLICITUD_X_CODIGOSP 126



$solicitud = 0;
if(isset($_GET['solicitud'])){
	$solicitud = $_GET['solicitud'];}


$tipo = '';
if(isset($_GET['tipo'])){
	$tipo = $_GET['tipo'];}


$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [SP_BUS_SOLICITUD_X_CODIGOSP] ".$solicitud;
echo $qry;
$rst 	= sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
$rst2 	= sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
//echo $qry;
if (! $rst) {  
   echo "Error en la ejecución de la instrucción ".$qry.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}
$rows2 = sqlsrv_fetch_array($rst2);
//$entregado = $rows2[];	


$fecha_crea = '';
if(isset($_POST['fecha_crea'])){
	$fecha_crea = $_POST['fecha_crea'];}


$recibido  		 = $rows2['NOMBRE_SOLICITA'];	
$cargo_recibido  = $rows2['CARGO_SOLICITA'];	
$areasolicitante = $rows2['area_solicita'];	


$fecha_crea = ($rows2['fecha_crea']);
//$fechaObjeto = new DateTime($fecha_crea);
// Formatear la fecha como "31-Dec-1969"
//$fechaFormateada = $fechaObjeto->format('d/m/Y');
// Imprimir la fecha formateada
//$fecha_crea = $fechaFormateada;


$html = '';
$html.= '<!DOCTYPE html>';
$html.= '<html lang="es">';
$html.= '<head>';
$html.= '<title>Notas de Entrega</title>';
    
    $html.= '<meta charset="utf-8">';
    $html.= '<meta http-equiv="X-UA-Compatible" content="IE=edge">';
    $html.= '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no, user-scalable=no">';
    $html.= '<meta http-equiv="Expires" content="0" />';
    $html.= '<meta http-equiv="Pragma"  content="no-cache" />';

    $html.= '<link rel="shortcut icon" type="image/x-icon" href="../paginas/imagenes/ICO/favicon.ico" />';
	$html.= '<link rel="stylesheet"  href="../paginas/css/style_login.css"/>'; 

$html.= '<style type="text/css">'; 
	$html.= '.rejilla {	';
		$html.= 'font-size:24px;';	
		$html.= 'font-family:Arial,Helvetica,sans-serif';
		$html.= '} ';
	$html.= '.rejilla_titulo {	';
		$html.= 'font-size: 12px;';	
		$html.= 'font-weight: bold;} ';
	$html.= '.Estilo1 {';
			$html.= 'font-size: 14px';
			$html.= '} ';
	$html.= '.Estilo2 {';
			$html.= 'font-size: 16px';
			$html.= '}';
$html.= '</style>';
$html.= '</head>';
$html.= '<body style="padding-top:10px;">';

$html.= '<table width="60%"  align="center" border="1" cellspacing="0" cellpadding="0">';
  $html.= '<tr>';
    $html.= '<td>';

        $html.= '<table class="rejilla_titulo" width="650" border="0" align="center" cellpadding="0">';
          $html.= '<tr>';
            $html.= '<th align="center" width="220" height="113" rowspan="3" bgcolor="#FFFFFF"  scope="col"><img src="../imagenes/JPG/bahia.jpg" width="220" height="81" /></th>';
            $html.= '<th width="282" rowspan="3"  scope="col"><span class="Estilo2">DPTO. DE ';
            $html.= 'PROCURA <br>';
            $html.= '</span></th>';
            $html.= '<th style="font-size:12px;" align="left" height="5" width="68" valign="top"  scope="col"><strong>Entrega:</strong>  </th>';
            $html.= '<th align="left" height="5" width="70" valign="top"  scope="col">'.$fecha.'</th>';
          $html.= '</tr>';
          $html.= '<tr>';
            $html.= '<th style="font-size:12px;" align="left" valign="top"  scope="col">Hora:</th>';
            $html.= '<th align="left" valign="top"  scope="col">'.$hora.'</th>';
          $html.= '</tr>';
          $html.= '<tr>';
            $html.= '<th colspan="2" align="center" valign="middle" class="Estilo2"  scope="col">Nro Orden: '.$solicitud.'</th>';
          $html.= '</tr>';
        $html.= '</table>';
        $html.= '<table class="rejilla" width="650" border="0" align="center" cellpadding="0" bgcolor="#CCCCCC">';
          $html.= '<tr>';
            $html.= '<td align="center"><span class="Estilo2"><strong>NOTA DE ENTREGA</strong></span></td>';
          $html.= '</tr>';
        $html.= '</table>';
        
        $html.= '<table class="rejilla_titulo" width="650" border="0" align="center" cellpadding="0">';
          $html.= '<tr>';
            $html.= '<th align="left" height="1" colspan="7" class="Estilo2"  scope="col"><hr></th>';
          $html.= '</tr>';
          $html.= '<tr>';
            $html.= '<th align="left" height="0" colspan="2" class="Estilo2"  scope="col">Area solicitante: </th>';
            $html.= '<th height="0" colspan="2" align="left" class="Estilo2"  scope="col">'.$areasolicitante.'</th>';
            $html.= '<th style="font-size:10px" height="0" colspan="3" align="left" class="Estilo2"  scope="col">Fecha Soli:<br>'.$fecha_crea.'</th>';
          $html.= '</tr>';
          $html.= '<tr>';
            $html.= '<th align="left" height="1" colspan="7" class="Estilo2"  scope="col"><hr></th>';
          $html.= '</tr>';
          $html.= '<tr>';
            $html.= '<th width="41" 	height="15" bgcolor="#CCCCCC"  scope="col">#item</th>';
            $html.= '<th width="84" bgcolor="#CCCCCC"  scope="col">Codigo</th>';
            $html.= '<th width="372" align="left"  	bgcolor="#CCCCCC"  scope="col">Descripcion</th>';
            $html.= '<th width="42" align="center" 	bgcolor="#CCCCCC"  scope="col">Bulto</th>';
            $html.= '<th width="58" align="center" 	bgcolor="#CCCCCC"  scope="col">Paquete</th>';
            $html.= '<th width="39" align="center" 	bgcolor="#CCCCCC"  scope="col">Unidad</th>';
          $html.= '</tr>';

			while( $rows = sqlsrv_fetch_array($rst)) { 
			 $html.= '<tr bgcolor="#CCCCCC">';
				$html.= '<th height="15"  		scope="col">'.$rows[1].'</th>';
				$html.= '<th height="15"  		scope="col">'.$rows[2].'</th>';
				$html.= '<th align="left" 		scope="col">'.$rows[3].'</th>';
				$html.= '<th align="center" 	scope="col">'.$rows[4].'</th>';
				$html.= '<th align="center" 	scope="col">'.$rows[5].'</th>';
				$html.= '<th align="center"		scope="col">'.$rows[6].'</th>';
			  $html.= '</tr>';
          
          }
          $html.= '<tr>';
            $html.= '<th height="15" colspan="7" align="left"  	scope="col"><hr></th> '; 
          $html.= '</tr>';
          
          $html.= '<tr>';
            $html.= '<th height="5" 	colspan="7" 	align="left" valign="middle" bgcolor="#CCCCCC"  	scope="col">&nbsp;</th>';
          $html.= '</tr>';
        $html.= '</table>';
          
        $html.= '<table class="rejilla_titulo"  width="650" border="0" align="center" cellpadding="0">';
        $html.= '<tr>';
        $html.= '<th height="10" colspan="2"  scope="col"><hr></th>';
        $html.= '</tr>';
        $html.= '<tr bgcolor="#CCCCCC">';
        $html.= '<th   height="25" align="left"  scope="col">&nbsp;&nbsp;Entregado Por:</th>';
        $html.= '<th align="left"  scope="col">Recibido Por:&nbsp;&nbsp;&nbsp;&nbsp; </th>';
        $html.= '</tr>';
        $html.= '<tr bgcolor="#FFFFFF">';
          $html.= '<th   height="25" align="center"  scope="col">'.$nombrep.'<br>'.$cargop.'</th>';
          $html.= '<th align="center"  scope="col">'.$recibido.'<br>'.$cargo_recibido.'</th>';
        $html.= '</tr>';
        $html.= '</table>';
  $html.= '</td>';
  $html.= '</tr>';
$html.= '</table>';

$html.= '</body>';
$html.= '</html>';

//$mpdf=new mPDF('UTF-8//IGNORE','LETTER','','',15,10,20,10,5,5);
//$mpdf = new \Mpdf\Mpdf();
//$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-L']);

//$mpdf = new \Mpdf\Mpdf('mode' => 'utf-8');
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_top' => 20,
    'margin_right' => 20,
    'margin_bottom' => 20,
    'margin_left' => 20
]);

$mpdf->SetAutoPageBreak(true,25);  

if($tipo == 1)
	$mpdf->SetFooter('Nota: Este documento no tiene validez sin el sello humedo ORIGINAL.');
else
	$mpdf->SetFooter('Nota: ESTA COPIA - documento no tiene validez sin el sello humedo ORIGINAL.');

$mpdf->WriteHTML($html);
$mpdf->Output('NDE'.$solicitud.'-'.$fecha.'.pdf','D');
$mpdf->Output();

echo $html;
exit;	

?>