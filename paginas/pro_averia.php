<?PHP
header('Access-Control-Allow-Origin: *');
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");

//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv3.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
//session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

$fecha_actual = date("Y-m-d H:i:s");

$namedapartamento = '';


$txt_departamento = '';
if(isset($_POST['txt_departamento'])){
	$txt_departamento = $_POST['txt_departamento'];}
	
	
$qryd = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_DEPARTAMENTO] 0";
$rstd  = sqlsrv_query( $conn, $qryd, array(), array("Scrollable"=>"buffered"));


$qryA = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_AVERIA_X_DPTO] '".$txt_departamento."'";
$rstA  = sqlsrv_query( $conn, $qryA, array(), array("Scrollable"=>"buffered"));

//echo $qryA;
?>

<!DOCTYPE html>
<html>
<title>OPERACIONES - AVERIAS - <?PHP echo $fecha_actual;?></title>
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

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">   
	<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <link rel="stylesheet" href="../bootstrap/dist/toastr/toastr.min.css" 			crossorigin="anonymous">	    
    
    
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
    
	<!-- Incluye las bibliotecas necesarias -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>


<script>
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


body{
	
	background-color:#EAEAEA;
}

div.dataTables_wrapper div.dataTables_filter{
text-align:right;
}

table.dataTable td {
  font-size: 12px;

}

#tb_averia{
	 font-size: 12px;
}

</style>
 <body  oncontextmenu="return false"  onLoad="ini()" onkeypress="parar()" onclick="parar()">


<div class="col-9">

<header class="navbar sticky-top flex-md-nowrap p-0 shadow" style="background-color:#173F92" data-bs-theme="dark">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 sombra_texto " style="background-color:#173F92; color:#EBBD30;" href="#">Bahiasupermarket - Intranet</a>
</header>          
<div class="card">
  <div style="background-color:#CCC" class="card-header d-flex justify-content-between"><strong>OPERACIONES - AVERIA - </strong></div>

  <div class="card-body" >

        <!-- Segundo div con 3 input de texto -->
      <div class="form-group row">
            <div class="col-2">
                Departamentos:
               
               <!-- onChange="javascript:busca_datos(this)" -->
                <select id="cbo_departamento" class="form-control form-control-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">
                    <option value="0">Todos...</option>
                    <?PHP 
						while( $val = sqlsrv_fetch_array($rstd)){ ?>							
							
                            <option value="<?PHP echo $val[2];?>"><?PHP echo $val[3];?></option>
					
					<?PHP 	
						}						
					?>
                </select>            
            </div>



            <div class="col-4">
            
            	aqui dato
                 
            </div>
			<div class="col-2">
            <button type="button" id="btn_buscar" class="btn btn-success">Buscar</button>
            </div>
            	
      </div>
       

        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">
          <div class="card-header d-flex justify-content-between" style="background-color:#E9ECEF; color:#039"; >
            <strong>Datos&not; <?PHP echo $namedapartamento;?></strong>
            
          </div>
           
        <div id="div_tab" style="padding-top:15px;">



          <table id="tb_averia"  class="table table-striped table-bordered dt-responsive nowrap table-sm table-hover" style="padding:5px;width: 98%;">
             <thead>
                    <tr>
                        <th>CodArtuculo</th>
                        <th>Descripcion</th>
                        <th>Cantidad</th>
                        <th>Status</th>
                        <th>Fecha</th>
                        <th>Dpto</th>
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

	$('#tb_averia').DataTable();	

	
	$('#cbo_departamento').change(function() {
       
	    var valorSeleccionado = $(this).val();
		var namedapartamento = $(this).find('option:selected').text();
		
		alert(namedapartamento);		
		alert(valorSeleccionado);				

		$("body").css("cursor", "progress");	
		
				$.ajax({
				url: "../datos/bus_averia_x_dpto.php", // Ruta a tu consulta SQL
				type: 'POST',
				dataType: 'json',
				data: {
					 cbo_departamento: 	valorSeleccionado					 
					 //valorProveedorMarcado:  JSON.stringify(valoresMarcados)
					
				},
					

					success: function(result) {					
						
						alert(result)
						//$('#tb_averia').DataTable().clear();
						//$('#tb_averia').DataTable().rows.add(result);
						//$('#tb_averia').DataTable().draw();
						
						$("body").css("cursor", "default");							
				
					}
				});
	
	});		
		
}); // fin ready	




</script>
</body>

<!--MODAL-->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!--FIN MODAL-->  

<script src="../bootstrap/dist/toastr/toastr.min.js"></script>
</html>