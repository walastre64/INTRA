<?PHP
header('Access-Control-Allow-Origin: *');
header("Content-Type: text/html;charset=utf-8");
ini_set("memory_limit","-1");

//include_once("../MPDF52/mpdf.php");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
include('../restringir/restringir.ini.php');
session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');
//session_start();

//echo $_SESSION['nombre'];



$fecha_actual = date("Y-m-d H:i:s");

$txt_departamento = '';
if(isset($_POST['txt_departamento'])){
	$txt_departamento = $_POST['txt_departamento'];}
	
$qry1 = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON SELECT year(GETDATE()) as ano ";
$rst1 = sqlsrv_query( $conn, $qry1, array(), array("Scrollable"=>"buffered"));
if (! $rst1) {  
   echo "Error en la ejecución de la instrucción ".$qry1.".\n";
   die( print_r2( sqlsrv_errors(), true));
   $ano = 0;
   exit;
}else{
	while( $rowa = sqlsrv_fetch_array($rst1)){
		
		$ano = $rowa[0]; // 0 error de conexion - 1 nuevo - 2 actualizo
	}
} 

$cbo_ano =$ano;
if(isset($_POST['cbo_ano'])){
	$cbo_ano = $_POST['cbo_ano'];}
	
$qryd = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_AREA_SOLICITANTE] 0";
$rstd  = sqlsrv_query( $conn, $qryd, array(), array("Scrollable"=>"buffered"));


?>

<!DOCTYPE html>
<html>
<title>OPERACIONES - PROCURA NDE -</title>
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
    <!-- fin fecha -->

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    
    
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/datatables.min.css"/>
    
<!-- Incluye las bibliotecas necesarias -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->


	<link rel="stylesheet" href="../bootstrap/dist/awesome/css/font-awesome.min.css" 	crossorigin="anonymous">      	  
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
    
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

#tb_nde{
	 font-size: 12px;
}

#cbo_departamento, #cbo_ano{
	 font-size: 14px;	
}

body{
	
	background-color:#EAEAEA;
}

.card{
	 font-size: 14px;

}

.form-group.row > div {
	border: 1px solid black;
	margin-right: 5px;
	margin-top: 5px;
	margin-left:5px;
	
	padding-top: 5px;
	padding-bottom: 5px;
	
}
.form-group.row > div:last-child {
	margin-right: 0;
}

.select-container { 
	display: flex; gap: 25px; /* Espacio entre los selects */ 
	justify-content: flex-start; /* Alinea el contenido a la izquierda */ 
}

</style>
 <body>


<div  class="col-9">

<header class="navbar sticky-top flex-md-nowrap p-0 shadow" style="background-color:#173F92" data-bs-theme="dark">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 sombra_texto " style="background-color:#173F92; color:#EBBD30;" href="#">Bahiasupermarket - Intranet</a>
</header>          
<div class="card">
  <div style="background-color:#CCC" class="card-header d-flex justify-content-between">
  	<div align="left">
  		<strong>OPERACIONES - PROCURA NDE - </strong>
	</div>
  	<div align="right">
  		<i class="fa fa-user" aria-hidden="true"></i> Usuario: <strong><?PHP echo $_SESSION['nombre'];?></strong>
	</div>

      
</div>

    <div  class="col-12">
        <div  class="form-group row">
            <!-- Primer div con elemento select -->
            <div class=" col form-group row select-container"> 
 
                <select id="cbo_departamento" class="form-control-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'"> 

                    <option value=0>Todos...</option>
                    <?PHP 
						while( $val = sqlsrv_fetch_array($rstd)){ ?>							
							
                            <option value="<?PHP echo $val[0];?>"><?PHP echo $val[1];?></option>
					
					<?PHP 	
						}						
					?>
                </select> 
                
                <select id="cbo_ano" class="form-control-sm" style="background-color:#a3d7ff"   onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'"> 
                	 <option selected value="<?PHP echo $cbo_ano;?>"><?PHP echo $cbo_ano;?></option>
                     <option value="<?PHP echo $cbo_ano - 1 ;?>"><?PHP echo $cbo_ano - 1;?></option>
                     <option value="<?PHP echo $cbo_ano - 2 ;?>"><?PHP echo $cbo_ano - 2;?></option> 
                </select> 
                <br>
            </div>
			 <div  class=" col form-group row select-container">
              <!-- <button type="button" id="btn_buscar" class="btn btn-success btn-sm"><i class="fa fa-binoculars" aria-hidden="true"></i>&nbsp;&nbsp; <strong>Buscar</strong></button> -->
            
                
            </div>            
            
      </div>
    </div>
       
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center"><strong>Notas de Entrega </strong>
          <nav class="navbar navbar-expand-lg navbar-light bg-light p-0">

            </nav>
        </div>
    </div>

        <!-- Tercer div con tabla dinámica -->
        <div class="form-group">
           
        <div id="div_tab" style="padding-top:15px;">

          <table id="tb_nde"  class="table table-striped table-bordered dt-responsive nowrap table-sm table-hover" style="padding:5px;width: 98%;">
             <thead>
                    <tr>
                        <th style="text-align:center">Codigo</th>
                        <th >Descripcion</th>
                        <th style="text-align:center">NDE</th>
                        <th style="text-align:center">Bulto</th>
                        <th style="text-align:center">Cant.x.emp</th>                        
                        <th>unidad</th>
                        <th style="text-align:center">Estatus</th>
                        <th>Dpto</th>
                        <th>Fecha</th>
                    </tr>

		    </thead>

        <tbody>
        </tbody>

            <tfoot>
            </tfoot> 
                
            
            </table>
          </div>
        </div>
  </div>
  </div>
  
 <!-- Contenedor del alert -->
 <div id="alertPlaceholder"></div>


<script>


$(document).ready(function() {


    var table = $('#tb_nde').DataTable({
		
		responsive: true,
        order: [[5, 'asc']],
        columnDefs: [
            { width: '5%', targets: '_all' }
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.1.4/i18n/es-ES.json'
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
        ],
        language: {
            emptyTable: "No se encontró ningún valor"
        },
        "createdRow": function(row, data, dataIndex) {
            $(row).find('td:eq(0)').css('font-weight', 'bold');
            $(row).find('td:eq(0)').css('text-align', 'center');
            $(row).find('td:eq(2)').css('text-align', 'center');
            $(row).find('td:eq(3)').css('text-align', 'center');
			$(row).find('td:eq(4)').css('text-align', 'center');
			$(row).find('td:eq(5)').css('text-align', 'center');
			
        }		
	});
	


    // Ejecutar al abrir el documento
    $.ajax({
        url: "../datos/pro_bus_nde.php",
        type: 'POST',
        dataType: 'json',
        data: {
            valDepartamento: 0
        },
		success: function(result) {
	        //alert(result)
            //console.log("Datos recibidos:", result); // Agrega esta línea para depuración
            // Verificar si la tabla ya está inicializada
            if ($.fn.DataTable.isDataTable('#tb_nde')) {
                var table = $('#tb_nde').DataTable();
                table.clear();
                table.rows.add(result.length ? result : []);
                table.draw();
            }
        }
    });


			//$('#btn_buscar').on('click', function() {				
			$('#cbo_departamento').on('change', function() {				

				var valorDepartamento = document.getElementById('cbo_departamento').value;
				
				//alert(valorDepartamento);
				
			 // Ejecutar al abrir el documento
				$.ajax({
					url: "../datos/pro_bus_nde.php",
					type: 'POST',
					dataType: 'json',
					data: {
						valDepartamento: valorDepartamento
					},
					success: function(result) {
						//console.log("Datos recibidos:", result); // Agrega esta línea para depuración
						// Verificar si la tabla ya está inicializada
						if ($.fn.DataTable.isDataTable('#tb_nde')) {
							var table = $('#tb_nde').DataTable();
							table.clear();
							table.rows.add(result.length ? result : []);
							table.draw();
						}
					}
				});				
				
			   });	// fin buscar
			   
}); // fin ready	


</script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>

</body>
</html>