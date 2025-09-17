<?PHP
header("Content-Type: text/html;charset=utf-8");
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


$id_usuario =  $_SESSION['id'];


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
<style type="text/css">
	.container {
		display: flex;
		flex-direction: column;
		align-items: center;
		margin: 10px;
	}
	.row { 
		display: flex;
		width: 100%;
		justify-content: space-between;
	}
	.column {
		display: flex;
		flex-direction: column;
		width: 48%;
	}
	.full-width {
		width: 100%;
	}
	.input-group {
		margin-bottom: 10px;
	}
	.button-group {
		margin-bottom: 10px;
	}


	.table {
	  border-collapse: collapse; border: 1px solid #ccc;
	  margin-top: 25px;
	}
	.table thead th {
	  background-color: #f2f2f2;
	  font-weight: 500;
	}
	.table thead th,
	.table tbody td {
	  color: #333;
	  font-family: 'segoe ui';
	  font-size: 14px;
	  padding: .5rem .65rem;
	}
	.table thead th:not(:last-of-type),
	.table tbody td:not(:last-of-type) {
	  border-right: 1px solid #ccc;
	}
	.table thead tr,
	.table tbody tr:not(:last-of-type) {
	  border-bottom: 1px solid #ccc;
	}

	
	.table-responsive { 
		overflow-x: auto; 
	} 
	.table th, .table td { 
		white-space: nowrap; 
	}				

	.resaltar{
		font-weight: bold;	
		text-shadow: white 0.1em 0.1em 0.2em;
	}

	#div1{
		padding-top:25px;
		padding-left:25px;	
		padding-right:25px;
		background-color: #f0f0f0;
	}	

	#div2{
		padding-top:15px;
		padding-left:15px;	
		background-color: #f0f0f0;
	}
	#div_tabla{
		padding-top:15px;
		background-color: #f0f0f0;
	}		

	.boton {
		min-width: 200px;
		font-weight: bold;
		text-shadow: black 0.1em 0.1em 0.2em;
	}

	.boton_modificar {
		min-width: 100px;
		font-weight: bold;
		text-shadow: black 0.1em 0.1em 0.2em;
	}

.input {
  width: 50px;
  height: 30px;
  background:#FFF;
  text-align: center;
}

.input_c_codigo {
  width: 70px;
  height: 30px;
  background:#FFF;
}

.input_descrip {
  width:500px;
  height: 30px;
  background:#FFF;
}


.flex-container > div {
 
  margin: 10px;
  padding:5px;
  border: 1px solid black;
}

.contenedor_new {
	display: flex;  	
	width: 100%;
}

.blinking{
    animation:blinkingText 1.2s infinite;
	 /*background-color:red;*/
}
@keyframes blinkingText{
    0%{     color: #000;    }
    49%{    color: #000; }
    60%{    color: transparent; }
    99%{    color:transparent;  }
    100%{   color: #000;    }
}

	
	.table-responsive { 
		overflow-x: auto; 
	} 
	.table th, .table td { 
		white-space: nowrap; 
	}

.input_descrip {
  width:350px;
  height: 30px;
  background:#FFF;
}

#nro3 { 
	margin-top:20px;
}

#cbo_departamento {
	 font-size: 14px;
	 width: 60%;	
}
#cbo_ano{
	 font-size: 14px;
	 width: 30%;	

}

</style>


<html lang="es"> 
<head> 
	<meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 


<!-- Bootstrap core CSS -->
<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">




</head>
<body>
 
<body>
<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>
	
    <div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Listado de Solicitudes</strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container col-9">
        <div class="row">
          <div id="div1" style="padding:20px; width:50%;">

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
          	
          </div>
          <div id="div2" class="column">
          </div> 

         <div  id="nro2" class="full-width table-responsive" style="width:100%;">
          
            <div style="margin-top:20px;" class="card">
                <div class="card-header d-flex justify-content-between align-items-center"><strong>Notas de Entrega </strong>
                  <nav class="navbar navbar-expand-lg navbar-light bg-light p-0">
        
                    </nav>
                </div>
            </div>

            <!-- Tercer div con tabla dinámica -->
            <div class="form-group">
               
            <div id="div_tab" style="padding-top:15px; width:100%;" >
    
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
            
        </div><!-- fin  table-responsive -->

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
        //language: {
          //  url: 'https://cdn.datatables.net/plug-ins/2.1.4/i18n/es-ES.json'
        //},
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
            console.log("Datos recibidos:", result); // Agrega esta línea para depuración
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
				
				alert(valorDepartamento);
				
			 // Ejecutar al abrir el documento
				$.ajax({
					url: "../datos/pro_bus_nde.php",
					type: 'POST',
					dataType: 'json',
					data: {
						valDepartamento: valorDepartamento
					},
					success: function(result) {
						console.log("Datos recibidos:", result); // Agrega esta línea para depuración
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




<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 


</body>
</html>
