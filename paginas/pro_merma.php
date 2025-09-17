<?PHP
header('Access-Control-Allow-Origin: *');
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");

//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

$fecha_actual = date("Y-m-d H:i:s");


$txt_fecha_inicio = '';
if(isset($_POST['txt_fecha_inicio'])){
	$txt_fecha_inicio = $_POST['txt_fecha_inicio'];}
	
$txt_fecha_fin = '';
if(isset($_POST['txt_fecha_fin'])){
	$txt_fecha_fin = $_POST['txt_fecha_fin'];}

$cbo_proveedor = '';
if(isset($_POST['cbo_proveedor'])){
	$cbo_proveedor = $_POST['cbo_proveedor'];}
	
	
$qryP = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_PROVEEDOR_FRUVER]";
$rstP  = sqlsrv_query( $conn, $qryP, array(), array("Scrollable"=>"buffered"));

?>

<!DOCTYPE html>
<html>
<title>OPERACIONES - MERMA - <?PHP echo $fecha_actual;?></title>
<head>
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

	<!-- fecha -->
	<link rel="stylesheet" href="http://code.jquery.com/ui/1.10.1/themes/base/jquery-ui.css" />
	<script src="http://code.jquery.com/jquery-1.9.1.js"></script>
	<script src="http://code.jquery.com/ui/1.10.1/jquery-ui.js"></script>
    <script src="../bootstrap/bootstrap-datepicker.es.js" charset="UTF-8"></script>
    <!-- fin fecha -->

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
    
<!-- Incluye las bibliotecas necesarias -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->

    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>


<script>
  $( function() {
	
	$( "#txt_fecha_inicio" ).datepicker({
       dateFormat: 'dd/mm/yy',
	   language: 'es'
    });

	$( "#txt_fecha_fin" ).datepicker({
       dateFormat: 'dd/mm/yy',
	   language: 'es'
    });
	
 });
 

</script>
</head>

<style>

.card-header input  {
    align-items: center;
}
.dt-buttons {
    float: none;  
    text-align: center;
}

.lineLabel{
display: inline-flex;
}

div.dataTables_wrapper div.dataTables_filter{
text-align:right;
}

table.dataTable td {
  font-size: 12px;

}

#tb_merma{
	 font-size: 12px;
}

#txt_fecha_inicio, #txt_fecha_fin {
	width: 200px;
}
body{
	
	background-color:#EAEAEA;
}

</style>
 <body  oncontextmenu="return false"  onLoad="ini()" onkeypress="parar()" onclick="parar()">


<div class="col-9">

<header class="navbar sticky-top flex-md-nowrap p-0 shadow" style="background-color:#173F92" data-bs-theme="dark">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 sombra_texto " style="background-color:#173F92; color:#EBBD30;" href="#">Bahiasupermarket - Intranet</a>
</header>          
<div class="card">
  <div style="background-color:#CCC" class="card-header d-flex justify-content-between"><strong>FRUVER - MERMA - </strong></div>



  <div class="card-body" >

        <!-- Segundo div con 3 input de texto -->
      <div class="form-group row">
            <div class="col-2">
                <label for="actualizacion">Fecha Inicio:</label>
                <input id="txt_fecha_inicio"  placeholder="dd/mm/yyyy" value="<?php echo $txt_fecha_inicio;?>" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" type="text" class="form-control form-control-sm">
            </div>
            <div class="col-2">
                <label for="nombre">Fecha Fin:</label>
                <input id="txt_fecha_fin"  placeholder="dd/mm/yyyy" value="<?php echo $txt_fecha_fin;?>" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" type="text"  class="form-control form-control-sm">                
            </div>
            <div class="col-4">
                 <div class="form-group form-check">    	
                    Proveedores: 
                    
                    <!-- depende el campo [c_fax] de la tabla MA_PROVEEDORES marcados como 1 ojo strin -->
                    <br>        
                    
                    <!-- SP BUSCA PROVEEDORES -->
                    <?php
                        while( $rowP = sqlsrv_fetch_array($rstP)){		
                    ?>
                        

                        <input type="checkbox" disabled="disabled"  name="opcion[]" checked class="form-check-input" value="<?PHP echo $rowP[0];?>" id="<?PHP echo $rowP[0];?>">
                        <label class="form-check-label" for="<?PHP echo $rowP[0];?>"><?PHP echo $rowP[1];?></label>
                    <br>
                    <?PHP 	
                     }						
                    ?>            
                 </div>
                 
            </div>
			<div class="col-2">
            <button type="button" id="btn_buscar" class="btn btn-success">Buscar</button>
            </div>
            	
      </div>
       

        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">
          <div class="card-header d-flex justify-content-between" style="background-color:#E9ECEF; color:#039"; >
            <strong>Merma &not;</strong>
            
          </div>
           
        <div id="div_tab" style="padding-top:15px;">



          <table id="tb_merma"  class="table table-striped table-bordered dt-responsive nowrap table-sm table-hover" style="padding:5px;width: 98%;">
             <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>Documento</th>
                        <th>Fecha</th>
                        <th>Articulo</th>
                        <th>Costo</th>
                        <th>Descripcion</th>
                        <th>Cantidad</th>
                        <th>T.Cantidad</th>
                        <th>%.Proveedor</th>
                        <th>T.Merma</th>
                        <th>Nc.Kg</th>
                        <th>Nc.$</th> 
                    </tr>

		    </thead>

        <tbody>
            <!-- Los datos se cargarán aquí 
                    <tr>
                      <td>INVERSIONES CASTHENN, C.A.</td>
                      <td align="center">20</td>
                      <td>16/08/2024</td>
                      <td align="center">000205</td>
                      <td align="right">7.50</td>
                      <td>Harina pan con arepa y jamon</td>
                      <td align="right">70</td>
                      <td align="right">80</td>
                      <td align="right">90</td>
                      <td align="right">100</td>
                      <td align="right">110</td>
                      <td align="right">120</td>
                    </tr>
                    <tr>
                      <td>AVIER MOISES ZIEGLER BLANCO</td>
                      <td align="center">40</td>
                      <td>18/08/2024</td>
                      <td align="center">000206</td>
                      <td align="right">8.80</td>
                      <td>Harina amarilla con papas</td>
                      <td align="right">100</td>
                      <td align="right">50</td>
                      <td align="right">60</td>
                      <td align="right">100</td>
                      <td align="right">50</td>
                      <td align="right">40</td>
                    </tr>    
                    -->        
        </tbody>

            <tfoot>
            </tfoot> 
                
            
            </table>
          </div>
        </div>
    </div>
  </div>
</div>
<script>
$(document).ready(function() {
	
	
	var globalVar = "This is a global variable";


		$('#tb_merma').DataTable();		   

			$('#btn_buscar').on('click', function() {
				
			
			 		
			//var checkboxes = document.querySelectorAll('input[name="opcion[]"]:checked');
			//var valoresMarcados = [];
			
			//checkboxes.forEach(function(checkbox) {
				//valoresMarcados.push(checkbox.value);
			//});
				
				// validacion de fechas  
				var txt_fecha_inicio	= $('#txt_fecha_inicio').val();
				var txt_fecha_fin		= $('#txt_fecha_fin').val();

				globalVar =  txt_fecha_inicio.replace('\/',"")
				globalVar = globalVar.replace('\/',"")
						
				if(txt_fecha_inicio == ''){
					alert("MENSAJE : La Fecha de Inicio no debe ser Vacio ...");
					document.getElementById('txt_fecha_inicio').focus();		
					return false;
				}

				if(txt_fecha_fin == ''){
					alert("MENSAJE : La Fecha de Fin no debe ser Vacio ...");
					document.getElementById('txt_fecha_fin').focus();		
					return false;
				}
				
				const date1 = new Date(txt_fecha_inicio.split('/').reverse().join('/'));
				const date2 = new Date(txt_fecha_fin.split('/').reverse().join('/'));
				
				// Compara las fechas
					if (date2 < date1) {
						alert("MENSAJE : La Fecha de Fin no debe ser MENOR A LA DE INICIO ...");
						document.getElementById('txt_fecha_fin').focus();		
						return false;
					}
					
				
				$("body").css("cursor", "progress");
				
				// consulta segun seleccion				
				$.ajax({
				url: "../datos/rrhh_bus_merma.php", // Ruta a tu consulta SQL
				type: 'POST',
				dataType: 'json',
				data: {
					 valorfecha_inicio: 	document.getElementById('txt_fecha_inicio').value,
					 valorfecha_fin:  		document.getElementById('txt_fecha_fin').value
					 //valorProveedorMarcado:  JSON.stringify(valoresMarcados)					
					
				},
					success: function(result) {					
						
							//alert(result)
							$('#tb_merma').DataTable().clear();
							$('#tb_merma').DataTable().rows.add(result);
							$('#tb_merma').DataTable().draw();
							
							$("body").css("cursor", "default");							
				
					}
				});
			
					

			   });	// fin buscar
			
		    }); // fin ready	
$('#tb_merma').DataTable({
	
	 order: [[5, 'asc']],
    columnDefs: [
        { width: '5%', targets: '_all' }, // Establece el ancho de la primera columna al 20%
        // Agrega más definiciones de columnas según tus necesidades
    ],
    language: {
        url: '//cdn.datatables.net/plug-ins/2.1.4/i18n/es-ES.json',
    },
    dom: '<"top"Bfrt>l<"bottom"ip><"clear">',
    buttons: [
        {
            extend: 'excelHtml5'

        },
        {
            extend: 'pdfHtml5'

        },
        'print'
        // Otros botones de exportación aquí...
    ]
	
});
    

function limpia_datos(){
	$('#tb_merma').DataTable().clear().draw();
	//$('#tb_merma').DataTable().clear();
	//$("#nombre").val('');
	//$("#mes").val(0);
	//$("#cedula").val(0);
}
function busca_datos()
{	
	//var valorCedula = document.getElementById('cedula').value;		
	$('#tb_merma').DataTable().clear();
}

</script>
</body>
</html>