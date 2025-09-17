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


$cbo_proveedor = '';
if(isset($_POST['cbo_proveedor'])){
	$cbo_proveedor = $_POST['cbo_proveedor'];}
	
	
$qryP = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_PROVEEDOR_FRUVER_TODOS]";
$rstP  = sqlsrv_query( $conn, $qryP, array(), array("Scrollable"=>"buffered"));

?>

<!DOCTYPE html>
<html>
<title>OPERACIONES - PROVEEDOR MERMA - </title>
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

#uno,#dos{
border: solid 1px black;
}
body{
	
	background-color:#EAEAEA;
}
</style>
 <body oncontextmenu="return false"  onLoad="ini()" onkeypress="parar()" onclick="parar()">


<div class="col-9">


<header class="navbar sticky-top flex-md-nowrap p-0 shadow" style="background-color:#173F92" data-bs-theme="dark">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 sombra_texto " style="background-color:#173F92; color:#EBBD30;" href="#">Bahiasupermarket - Intranet</a>
</header>
          
<div class="card">
  <div style="background-color:#CCC" class="card-header d-flex justify-content-between"><strong>FRUVER - Proveedores - </strong></div>



  <div class="card-body" >

        <!-- Segundo div con 3 input de texto -->
	<div class="form-group row">
		<div class="col-4">
			<div class="col-2">
            <table width="631" border="0" cellspacing="2" cellpadding="1">
              <tr>
                <td width="367"><select name="cbo_proveedor"  class="form-control form-control-sm" id="cbo_proveedor" aria-label="Selecione la Gerencia">
                  <option value="<?PHP echo $cbo_proveedor; ?>">--</option>
                  <?PHP                             							
							$qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_PROVEEDOR_FRUVER_TODOS] ";
							//echo $qry;
                            $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
                            if (! $rst) {  
                                echo "Error en la ejecución de la instrucción ".$qry.".\n";
                                die( print_r2( sqlsrv_errors(), true));  
                                exit;
                            }
                            while( $rowg = sqlsrv_fetch_array($rst)) {                             
                                //$gerencia = $gerencia."/". $rowg[3]; 
                            
                            ?>
                  <option value="<?PHP echo $rowg[0];?>"><?PHP echo $rowg[1];?></option>
                  <?PHP }?>
                </select>
                </td>
                <td  width="9" rowspan="3" align="center" valign="middle">&nbsp;</td>
                <td id="uno" width="119" rowspan="3" align="center" valign="middle"><button type="button" id="btn_agregar" class="btn btn-success">Agregar</button></td>
                <td id="dos" width="118" rowspan="3" align="center" valign="middle"><button type="button" id="btn_eliminar" class="btn btn-danger">Eliminar</button></td>
              </tr>
              <tr>
                <td><hr></td>                
              </tr>
            </table>
            <br>
            
        </div>
            	
       

        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">
          <div class="card-header d-flex justify-content-between" style="background-color:#E9ECEF; color:#039"; >
            <strong>Proveedores &not;</strong>
            
          </div>
           
        <div id="div_tab" style="padding-top:15px;">



          <table id="tb_merma"  class="table table-striped table-bordered dt-responsive nowrap table-sm table-hover" style="padding:5px;width: 98%;">
             <thead>
                    <tr>
                        <th width="26%">Codigo</th>
                        <th width="74%">Proveedor</th>
                    </tr>

		    </thead>

        <tbody>
            <!-- Los datos se cargarán aquí -->
            
					 <tr>
                    <?php
                    // Consulta SQL para obtener los registros
                    $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_PROVEEDOR_FRUVER] ";
                    $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
                    if (! $rst) {  
                        echo "Error en la ejecución de la instrucción ".$qry.".\n";
                        die( print_r2( sqlsrv_errors(), true));  
                        exit;
                    }
                    
        
                    // Itera sobre los resultados y crea las filas de la tabla
                    while ($fila = sqlsrv_fetch_array($rst)) {
                        echo '<tr>';
                        echo '<td onClick="javascript:bus_pro('."'".$fila[0]."'".')"><a href="#">'.$fila['c_codproveed'].'</a></td>';
                        echo '<td>'.$fila['c_descripcio'].'</td>';                        
                        // Agrega más columnas según tus necesidades
                        echo '</tr>';
                    }
        
        
                    ?>
            
            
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

function bus_pro(id){

	$("#cbo_proveedor").val(id);
	
		
}	
$(document).ready(function() {


		$('#tb_merma').DataTable();		   

			
			$('#btn_eliminar').on('click', function() {	

				var cbo_proveedor = document.getElementById('cbo_proveedor').value;	
				if(cbo_proveedor == '' ){
					
					alert('Debe selecionar Un < - Proveedor - >')
					return;
				}			

			
			
			var text;
			if (confirm("Esta seguro de Eliminar el Proveedor para la Merma de Fruver !!!") == true) {						

					$.ajax({
					type: "POST",
					dataType:"html",
					url: "../datos/eli_proveedor.php",
					data:"cbo_proveedor="+cbo_proveedor,
					cache: false,			
					success: function(result) {	
					resultado=result.split("/");
					//alert(result);
										
						if(resultado[0] > 0){		
			
							alert('Datos ELIMINADOS con Exito !!!', "Informacion !!!");
							location.reload();
										
						}else{
							alert ('Datos No Encontrados !!!', "Error !!!");
							return false;
						}		
					},			
					error: function(error) {				
						alert("Problemas con actualizacon de Proveedor ... comuniquese con el Personal de Sistemas !!!" + error);
						setTimeout(function(){ }, 2000);
						}		
					});	
				} else {
					text = "Se Cancelo la Eliminacion !!!!";
				}	
				
			}); //  FIN ELIMINA
			
			$('#btn_agregar').on('click', function() {
								
				var cbo_proveedor = document.getElementById('cbo_proveedor').value;				
				if(cbo_proveedor == '' ){
					
					alert('Debe selecionar Un < - Proveedor - >')
					return;
				}
				
		// agregar provvedor //		
		$.ajax({
		type: "POST",
		dataType:"html",
		url: "../datos/act_proveedor.php",
		data:"cbo_proveedor="+cbo_proveedor,
		cache: false,			
		success: function(result) {	
		resultado=result.split("/");
		//alert(result);
		
			if(resultado[0] > 0){		

				alert('Datos Actualizados con Exito !!!', "Informacion !!!");
				location.reload();
							
			}else{
			    alert ('Datos No Encontrados !!!', "Error !!!");
				return false;
			}		
		},			
		error: function(error) {				
			alert("Problemas con actualizacon de Proveedor ... comuniquese con el Personal de Sistemas !!!" + error);
			setTimeout(function(){ }, 2000);
			}		
		});	
					

   });	// fin btn_agregar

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