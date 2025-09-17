<?PHP
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");
//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv2.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate2();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

 
$cedula = '';
if(isset($_POST['cedula'])){
	$cedula = $_POST['cedula'];}
	
$gerencia = 0;
if(isset($_POST['gerencia'])){
	$gerencia = $_POST['gerencia'];}

$mes = 0;
if(isset($_POST['mes'])){
	$mes = $_POST['mes'];}
	
$ano = 0;
if(isset($_POST['ano'])){
	$ano = $_POST['ano'];}	

$nombre = '';
if(isset($_POST['nombre'])){
	$nombre = $_POST['nombre'];}		

$gerencia = 0;
if(isset($_POST['gerencia'])){
	$gerencia = $_POST['gerencia'];}

$actualizacion = '';
if(isset($_POST['actualizacion'])){
	$actualizacion = $_POST['actualizacion'];}

	

$ano = date("Y"); 

$qryt = 'SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_FECHA_ACTUALIZA] ';
$rst = sqlsrv_query( $conn, $qryt, array(), array("Scrollable"=>"buffered"));
if (! $rst) {  
   echo "Error en la ejecución de la instrucción ".$qryt.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}else{
	while( $rowf = sqlsrv_fetch_array($rst)){
		
		$actualizacion = $rowf[1];
	}
}


$qrytf = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_CEDULA_NOMBRE] '','' ";
$rstf  = sqlsrv_query( $conn, $qrytf, array(), array("Scrollable"=>"buffered"));


$qryg = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_GERENCIA] 0";
$rsg  = sqlsrv_query( $conn, $qryg, array(), array("Scrollable"=>"buffered"));

?>
<style>
.card-header input  {
    align-items: center;
}
.dt-buttons {
    float: none;  
    text-align: center;
}

</style>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	   
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">    



    
<!-- Incluye las bibliotecas necesarias -->



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>

</head>

<style>

.lineLabel{
display: inline-flex;
}

div.dataTables_wrapper div.dataTables_filter{
text-align:right;
}

</style>
<body>


<div class="container">
          
<div class="card">
  <div class="card-header d-flex justify-content-between"><strong>RRHH - ASISTENCIA</strong></div>



  <div class="card-body">
                   
      <div class="form-group row">
            <div class="col">
                <label for="cedula"></label>
                <select id="cedula" class="form-control form-control-sm" style="background-color:#a3d7ff" onChange="javascript:busca_datos(this)"  onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">
                    <option value="0">Cedula...</option>
                    <?PHP 
						while( $val = sqlsrv_fetch_array($rstf)){ ?>							
							
                            <option value="<?PHP echo $val[0];?>"><?PHP echo $val[0];?></option>
					
					<?PHP 	
						}						
					?>
                </select>
            </div>
            <!-- Repite el div con select según sea necesario -->
            <div class="col">
                <label for="mes"></label>
                <select id="mes" class="form-control form-control-sm" style="background-color:#a3d7ff" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">
                    <option value="0">Mes...</option>
					<option value="1">Enero</option>
                    <option value="2">Febrero</option>
                    <option value="3">Marzo</option>
                    <option value="4">Abril</option>
                    <option value="5">Mayo</option>
                    <option value="6">Junio</option>
                    <option value="7">Julio</option>
                    <option value="8">Agosto</option>
                    <option value="9">Septiembre</option>
                    <option value="10">Octubre</option>
                    <option value="11">Noviembre</option>
                    <option value="12">Diciembre</option>
                </select>
            </div> 
            <div class="col">
                <label for="ano"></label>
                <select id="ano" class="form-control form-control-sm" style="background-color:#a3d7ff" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'">
                    <option value="<?PHP echo $ano?>"><?PHP echo $ano?></option>
                    <?PHP
					for ($i = -1; $i <= 2; $i++) { ?>
					    <option value="<?PHP echo $ano + $i ?>"><?PHP echo $ano + $i ?></option> $i;
					<?PHP
					}
					?>
					
                </select>
            </div>                          
            
      </div>

        <!-- Segundo div con 3 input de texto -->
      <div class="form-group row">
            <div class="col">
                <label for="actualizacion">Actualizado:</label>
                <input id="actualizacion" disabled  value="<?PHP echo $actualizacion?>" style="text-align:center;font-weight: bold" type="text" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="nombre">Nombre:</label>
                <input id="nombre" disabled type="text" style="background-color:#E9E9E9" class="form-control form-control-sm">
            </div>
            <div class="col">
                <label for="gerencia">Gerencia:</label>
                <!--<input id="gerencia" disabled type="text" style="background-color:#E9E9E9" class="form-control form-control-sm"> -->
                <select id="gerencia" class="form-control form-control-sm" style="background-color:#a3d7ff" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" onChange="javascript:limpia_datos()">
                 <option value="0">--</option>
                    <?PHP 
						while( $valg = sqlsrv_fetch_array($rsg)){ ?>							
							
                            <option value="<?PHP echo $valg[0];?>"><?PHP echo $valg[1];?></option>
					
					<?PHP 	
						}						
					?>                 
                </select>
            </div>

      </div>
       

        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">
          <div class="card-header d-flex justify-content-between" style="background-color:#E9ECEF">
            <strong>Asistencia &not;</strong>
            <button type="button" id="btn_buscar" class="btn btn-success">Buscar</button>
          </div>
           
        <div id="div_tab" style="padding:15px;">
       	  <table id="tb_asistencia"  class="table table-striped table-bordered dt-responsive nowrap" style="padding:5px;">
             <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Dispositivo</th>
                        <th>Nombre</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                    </tr>
			</thead>

        <tbody>
            <!-- Los datos se cargarán aquí -->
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

		   $('#tb_asistencia').DataTable();

			$('#cedula').change(function() {
				$('#tb_asistencia').DataTable().clear().draw();
			});

			$('#btn_buscar').on('click', function() {
		
				
				
				
				var valorCedula = document.getElementById('cedula').value;	
				var valormes	= document.getElementById('mes').value;
				var valorano	= document.getElementById('ano').value;	
				var valgerencia = document.getElementById('gerencia').value; 
				

				if(valorCedula == 0 && valgerencia == 0  ){
					alert("Debe selecionar o una < Cedula o una Gerencia > para la Consulta ...")
					document.getElementById('cedula').focus();		
					return false;
				}

				if(valormes == 0){

					alert("Debe selecionar un < Mes >  para realizar la Consulta ...")
					document.getElementById('mes').focus();		
					return false;

				}
				
				$("body").css("cursor", "progress");

				// consulta segun seleccion				
				$.ajax({
				url: "../datos/rrhh_bus_asistencia.php", // Ruta a tu consulta SQL
				type: 'POST',
				dataType: 'json',
				data: {
					 valorCedula: 	document.getElementById('cedula').value,
					 valormes:  	document.getElementById('mes').value,
				     valorano: 		document.getElementById('ano').value, 
					 valorgen: 		document.getElementById('gerencia').value 
				},
					success: function(result) {					
						
							//alert(result);
							$('#tb_asistencia').DataTable().clear();
							$('#tb_asistencia').DataTable().rows.add(result);
							$('#tb_asistencia').DataTable().draw();
							
							$("body").css("cursor", "default");							
				
					}
				});
				
				
				// ----------------------------->
			});	
			
			// --------------------------------------#

					
        }); // fin ready
		
$('#tb_asistencia').DataTable({
   
 	 
	dom: '<"top"Bfrt>l<"bottom"ip><"clear">',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]  
  });
    


function limpia_datos(){
	$('#tb_asistencia').DataTable().clear().draw();
	//$('#tb_asistencia').DataTable().clear();
	$("#nombre").val('');
	$("#mes").val(0);
	$("#cedula").val(0);
	
	
}
function busca_datos()
{
	
	var valorCedula = document.getElementById('cedula').value;	
	
		$('#tb_asistencia').DataTable().clear();
	
	
	
	if(valorCedula > 0){

		
			$.ajax({
			type: "POST",
			dataType:"html",
			url: "../datos/rrhh_bus_dato.php",
			data:"valorCedula="+valorCedula,
			cache: false,			
			success: function(result) {	
			resultado=result.split("/");
			//alert(result);
				if(resultado[0] == 0){					

					$("#nombre").val(resultado[2]);
					$("#gerencia").val(resultado[3]);
				
				}else{
					toastr.error('Error Buscando Datos < Empleado > !!!', "Error !!!", {
					"showDuration": "50","hideDuration": "500","timeOut": "2000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"        		});	
					return false;			
				}		
			},			
			error: function(error) {				
				alert("Problemas con la pagina -- rrhh_asistencia --  ... comuniquese con el Personal de Sistemas !!!" + error);
				}		
			});	

			// limpiar datos //
		
	}

}


</script>
</body>
</html>