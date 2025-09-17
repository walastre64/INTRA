<?PHP
require "../vendor/autoload.php";
include("../vendor/autoload.php");
$mpdf = new \Mpdf\Mpdf();


		/*
							
			//$mpdf=new mPDF('UTF-8//IGNORE','LETTER','','',15,10,20,10,5,5);
			//$mpdf->SetHTMLHeader($header);
			$mpdf->ignore_invalid_utf8 = true;
			$mpdf->SetMargins(30, 25 , 30);
			//$mpdf->SetWatermarkText('CONFIDENCIAL');
			$mpdf->SetWatermarkImage('imagenes/JPG/bolilogonew.jpg');
			$mpdf->watermarkTextAlpha = 0.1;
			//$mpdf->watermarkImageAlpha = 0.3;
			//$mpdf->showWatermarkText = true;
			$mpdf->showWatermarkImage = true;
			$mpdf->SetAutoPageBreak(true,25);  
			//$t = iconv("UTF-8","UTF-8//IGNORE",$t);
			$mpdf->SetFooter('Nota: Este documento no tiene validez sin el sello humedo ORIGINAL.');
			$mpdf->WriteHTML($html);
			$mpdf->Output('constancia_sueldo_B_ticket.pdf','D');
			exit;
*/

?> 

    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <head>
    <title>Constancias Sueldo B&aacute;sico Ticket</title>
		
    <meta charset="UTF-8">
	<meta http-equiv="Content-type" content="text/html"; charset="UTF-8"/>
	<meta http-equiv="content-type" content="text/html"; charset="ISO-8859-1"/>
	<meta http-equiv="Content-Type" content="text/html;" charset="utf-8"/>
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
	
    <!-- Required meta tags -->
    <meta charset="utf-8">	
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no, user-scalable=no">
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Pragma"  content="no-cache" />
    <!-- Bootstrap core CSS -->


    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    

   
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">    

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
        
        
	</head>
<body>
		
		  
		<table width="650" border="0" align="center" cellpadding="0">
					<tr>
					<th width="220" height="81" align="left" scope="col"><img  src="../imagenes/JPG/logo_constancia_bahia.jpg" alt="" width="191" height="56" /><br />
					  <span style="font-size:10px;font-family:Arial,Helvetica,sans-serif">Rif: J-40127282-7</span></th>
					<th width="216" align="justify" scope="col"><p  style="font-size:10px;font-family:Arial,Helvetica,sans-serif"><br />
					Sv: '.$valorc.'</p></th>					
					</tr>
		</table>
		
		<table width="650" border="0" align="center" cellpadding="0" bordercolor="#999999"> 
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		<tr>
		<th colspan="2" scope="row"> <p align="center" style="font-size:18px;line-height:30px;font-family:Arial,Helvetica,sans-serif"> <u>'. $titulo .'</u> </p></th>
		</tr>
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		<tr>
		<th colspan="2" scope="row"></th>
		</tr>
		<tr>
		<td colspan="2" align="justify" scope="row"><p align="justify" style="FONT-SIZE:16px;LINE-HEIGHT:180%;FONT-FAMILY:Arial,Helvetica,sans-serif";>Quien suscribe, '.$cargo_gerente.' de Bahia Supermarket,C.A., RIF J-401272827, por medio de la presente hace constar que '.$sexo.'<strong>: '.$nombre_solicita.',</strong> titular de la  c&eacute;dula de identidad N?<strong> '.number_format($cedula,0,",",".").',</strong> presta servicios en esta empresa desde el <strong>'.$fecha_ingreso.'</strong> desempe&ntilde;ando el cargo de <strong>'.$cargo.',</strong> devengando un Salario  mensual  de<strong> '.numtoletras(quitapunto($sueldo_basico)).' (Bs.'.number_format($sueldo_basico,2,",",".").').</strong><br />
		    <br />
		Asimismo, percibe la cantidad de <strong>'.numtoletras(quitapunto($monto_ticket)).'</strong> (<strong>Bs.'.number_format($monto_ticket,2,",",".").'</strong>), por concepto de Ticket Alimentaci&oacute;n.<br /><br />
		Constancia que expide a petici&oacute;n de la parte interesada a los '.$tdia.' del mes de '.$nombre_mes.' de '.$ano;
		</p></td>
		</tr>
		<!--//lineas en blanco -->
		<tr>
		<th colspan="2" scope="row"></th>
		</tr>
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		
		<!--//fin lineas en blanco  -->
		<tr>
		<td align="center" colspan="2" scope="row"><span style="FONT-SIZE:16px;FONT-FAMILY:Arial,Helvetica,sans-serif">Atentamente<br />
		</span></td>
		</tr>
		
		<tr>
        <!-- FIRMA -->
		<td align="center" colspan="2" scope="row"><span id="foto" style="position:absolute; width:234px; height:138px; z-index:1; left: 197px; top: 513px;"> <img src="'.$rutafirma.'" alt="Foto" id="imagen_sinfoto" /></span></td>
		</tr>
		<tr>
		<th colspan="2" scope="row"><span style="FONT-SIZE:16px;FONT-FAMILY:Arial,Helvetica,sans-serif">'.$nombre_gerente.'<br />
		<span style="FONT-SIZE:16px;LINE-HEIGHT:180%;FONT-FAMILY:Arial,Helvetica,sans-serif">'.htmlentities(strtoupper($datos['cargo_gerente'])).'</span><br />
		BAHIASUPERMARKET, C.A	
 </span></th>
		</tr>
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		
		
		<tr>
		<td align="left" colspan="2" scope="row"><p align="left" style="FONT-SIZE:10px;FONT-FAMILY:Arial,Helvetica,sans-serif";>'.strtoupper($iniciales)."/". strtolower(substr($_SESSION["nombre"],0,1).substr($_SESSION["apellido"],0,1)).'</p></td>
		</tr>
		<tr>
		<td align="justify" colspan="2" scope="row">
		<p align="justify" style="FONT-SIZE:10px;FONT-FAMILY:Arial,Helvetica,sans-serif";>Observaciones: <br> 
		Va sin enmienda, cualquier alteraci&oacute;n anula su validez. Para confirmar los datos suministrados favor comunicarse a los siguientes tel&eacute;fonos '.$tlf_pie.'Gerencia de Gesti&oacute;n Humana, Bahiasupermarket, C.ALa presente constancia tiene vigencia de <strong> Tres(03)meses </strong>, a partir de la fecha de emisi&oacute;n.  </p></td>
		</tr>  
		<!--//espacios -->
		<tr>
		<th colspan="2" scope="row">&nbsp;</th>
		</tr>
		<!--//fin espacios -->
		<tr>
		<td align="center" colspan="2" scope="row"><p align="center" style="FONT-SIZE:10px;FONT-FAMILY:Arial,Helvetica,sans-serif";>'.substr($direccion,0,strpos($direccion,";"))."<br>".substr($direccion,strpos($direccion,";")+1,strlen($direccion)-strpos($direccion,";")).'</p></td>
		</tr>
</table>
</body>
</html>
		<!--//echo $html; -->		

