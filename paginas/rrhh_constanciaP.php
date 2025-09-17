<?php
//require_once __DIR__ . '/vendor/autoload.php';
require "../vendor/autoload.php";
include("../vendor/autoload.php");


$mpdf = new \Mpdf\Mpdf();

		$html= '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">';
		$html.= '<html xmlns="http://www.w3.org/1999/xhtml">';
		$html.= '<meta http-equiv="Content-type" content="text/html"; charset="UTF-8"/>';
		$html.= '<meta http-equiv="content-type" content="text/html"; charset="ISO-8859-1"/>';
		$html.= '<head>';
		$html.= '<title>Constancias Sueldo B&aacute;sico</title>';
		$html.= '</head>';
		$html.= '<body>';
		
		$header = '<table width="650" border="0" align="center" cellpadding="0">
					<tr>
					<th align="left" height="60" scope="col"><img  src="imagenes/5655/cintillo_izq_new.jpg"  /></th>
					<th align="justify" scope="col"><p  style="font-size:10px;font-family:Arial,Helvetica,sans-serif">Rif: J-40127282-7<br />
					Sv: 13/05/2024</p></th>					
					</tr>				
					<tr bordercolor="#999999">
					<th align="left" scope="col"><div align="left"><img src="imagenes/5655/HPlogo_new.jpg" width="103" height="61" /></div></th>
					<th scope="col">&nbsp;</th>
					</tr>
		</table>';
		
		
		  
		
		$html.= '<table width="650" border="0" align="center" cellpadding="0" bordercolor="#999999">'; 
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row"> <p align="center" style="font-size:18px;line-height:30px;font-family:Arial,Helvetica,sans-serif"> <u>TITULO</u> </p></th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row"></th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<td colspan="2" align="justify" scope="row"><p align="justify" style="FONT-SIZE:16px;LINE-HEIGHT:180%;FONT-FAMILY:Arial,Helvetica,sans-serif";>Quien suscribe, CARGO GERENTE de Fundacion Negra Hipolita, por medio de la presente hace constar que  LA PERSONA <strong>: WILMAR ALASTRE,</strong> titular de la  c&eacute;dula de identidad Nº<strong> '.number_format('13642131',0,",",".").',</strong> presta servicios en esta empresa desde el <strong>21/03/1977</strong> desempe&ntilde;ando el cargo de <strong>CARGO,</strong> devengando un sueldo b&aacute;sico mensual  de<strong> '.((1520)).' (Bs.'.number_format(1520,2,",",".").').</strong><br />';
		$html.= '<br>';	
		$html.= 'Constancia que expide a petici&oacute;n de la parte interesada a los 13 dias del mes de abril';
		$html.= '</p></td>';
		$html.= '</tr>';
		//lineas en blanco
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		
		//fin lineas en blanco 
		$html.= '<tr>';
		$html.= '<td align="center" colspan="2" scope="row"><span style="FONT-SIZE:16px;FONT-FAMILY:Arial,Helvetica,sans-serif">Atentamente<br />';
		//$html.= '<span style="font-size:10px;color:#FF0000;">'.substr($slogan,0,strpos($slogan,","))."<br>".substr($slogan,strpos($slogan,",")+1,strlen($slogan)-strpos($slogan,",")).'</span></span></td>';
		$html.= '<span style="font-size:10px;color:#FF0000;">'. htmlentities(substr('prueba',0,strpos('prueba',";")))."<br>".htmlentities(substr('prueba',strpos('prueba',";")+1,strlen('prueba')-strpos('prueba',","))).'</span></span></td>';
		$html.= '</tr>';
		
		$html.= '<tr>';
		$html.= '<td align="center" colspan="2" scope="row"><span id="foto" style="position:absolute; width:234px; height:138px; z-index:1; left: 197px; top: 513px;"> <img src=" FIRMA " alt="Foto" id="imagen_sinfoto" /></span></td>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row"><span style="FONT-SIZE:16px;FONT-FAMILY:Arial,Helvetica,sans-serif">NOMBRE DE GERENTE<br />';
		$html.= '<span style="FONT-SIZE:16px;LINE-HEIGHT:180%;FONT-FAMILY:Arial,Helvetica,sans-serif">'. htmlentities(strtoupper('CARGO GERENTE')).'</span><br />';
		$html.= 'FUNDACION NEGRA HIPOLITA - PUERTO';	
		$html.= ' </span></th>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		
		
		$html.= '<tr>';
		$html.= '<td align="left" colspan="2" scope="row"><p align="left" style="FONT-SIZE:10px;FONT-FAMILY:Arial,Helvetica,sans-serif";>'.strtoupper('WA')."/". strtolower(substr('WILMAR',0,1).substr('ALASTRE',0,1)).'</p></td>';
		$html.= '</tr>';
		$html.= '<tr>';
		$html.= '<td align="justify" colspan="2" scope="row">';
		$html.= '<p align="justify" style="FONT-SIZE:10px;FONT-FAMILY:Arial,Helvetica,sans-serif";>Observaciones: <br> Va sin enmienda, cualquier alteraci&oacute;n anula su validez. Para confirmar los datos suministrados favor comunicarse a los siguientes tel&eacute;fonos 04166339620 Gerencia de Gesti&oacute;n Humana, Fundacion Negra Hipolita La presente constancia tiene vigencia de <strong> Tres (03) meses </strong>, a partir de la fecha de emisi&oacute;n.  </p>   </td><br />';
		$html.= '</tr>';  
		//espacios
		$html.= '<tr>';
		$html.= '<th colspan="2" scope="row">&nbsp;</th>';
		$html.= '</tr>';
		//fin espacios
		$html.= '<tr>';
		$html.= '<td align="center" colspan="2" scope="row"><p align="center" style="FONT-SIZE:10px;FONT-FAMILY:Arial,Helvetica,sans-serif";>'.substr(('DIRECCION'),0,strpos(('DIRECCION'),";"))."<br>".substr(('DIRECCION'),strpos(('DIRECCION'),";")+1,strlen(('DIRECCION'))-strpos(('DIRECCION'),";")).'</p></td>';
		$html.= '</tr>';
		$html.= '</table>';
		$html.= '</body>';
		$html.= '</html>';
		//echo $html;		
				
			//$mpdf=new mPDF('UTF-8//IGNORE','LETTER','','',15,10,20,10,5,5);
			$mpdf = new \Mpdf\Mpdf();
			$mpdf->SetHTMLHeader($header);
			$mpdf->ignore_invalid_utf8 = true;
			$mpdf->SetMargins(30, 25 , 30);
			//$mpdf->SetWatermarkText('CONFIDENCIAL');
			$mpdf->SetWatermarkImage('imagenes/5655/Mision-Negra-Hipolita_fondo.jpg');			
			$mpdf->watermarkTextAlpha = 0.1;
			//$mpdf->watermarkImageAlpha = 0.3;
			//$mpdf->showWatermarkText = true;
			$mpdf->showWatermarkImage = true;
			$mpdf->SetAutoPageBreak(true,25);  
			//$t = iconv("UTF-8","UTF-8//IGNORE",$t);
			$mpdf->SetFooter('Nota: Este documento no tiene validez sin el sello humedo ORIGINAL.');
			$mpdf->WriteHTML($html);
			$mpdf->Output('constancia_sueldo_basico.pdf','D');
			exit;	


?>
