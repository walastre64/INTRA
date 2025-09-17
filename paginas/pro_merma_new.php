<?PHP
header("Content-Type: text/html;charset=utf-8");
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
//echo $qryP;
$rstP  = sqlsrv_query( $conn, $qryP, array(), array("Scrollable"=>"buffered"));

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
	align-items: center;
	/* uno al aldo del otro */
	flex: 1;
	margin: 10px;
	width: 45%;
	} 
	.column2 { 
		display: flex; 
		align-items: center; 				
		margin: 10px;	
		width: 35%;			
	} 

	
	.column label { 
		margin-right: 10px; 
	} 
	
	.column input { 
		margin-right: 20px; 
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
		padding-bottom:25px;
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
	
	#txt_fecha_inicio, #txt_fecha_fin {
		width: 200px;
	}
	

</style>

<html lang="es"> 
<head> 
	<meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">     


    <!-- Incluye jQuery 
	<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>     
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> 
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> 
	--> 

    <!-- Incluye Bootstrap Datepicker --> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script> 
    <!-- Incluye el archivo de localización en español --> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.es.min.js"></script>
    <!-- Bootstrap core CSS -->  
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">

	<script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>


<script>
        // Verificar si jQuery ya está cargado
        if (!window.jQuery) {
            var script = document.createElement('script');
            script.src = 'https://code.jquery.com/jquery-3.5.1.min.js';
            document.head.appendChild(script);
        }
        
        // Verificar si Bootstrap ya está cargado
        if (!window.bootstrap) {
            var script = document.createElement('script');
            script.src = 'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js';
            document.head.appendChild(script);
        }
		
		       // Verificar si DataTables ya está cargado
        if (!$.fn.dataTable) {
            var script = document.createElement('script');
            script.src = 'https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js';
            document.head.appendChild(script);
        }
    </script>

</head>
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
<body>
<div id="div_alerta"></div>
	
    <div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>FRUVER - MERMA - </strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container col-10">
        <div class="row">
          <div id="div1" class="column" >

                
                    <label for="actualizacion">Fecha Inicio:</label>
                    <input id="txt_fecha_inicio"  placeholder="dd/mm/yyyy" value="<?php echo $txt_fecha_inicio;?>" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" type="text" class="form-control form-control-sm">
                
               
                    <label for="nombre">Fecha Fin:</label>
                    <input id="txt_fecha_fin"  placeholder="dd/mm/yyyy" value="<?php echo $txt_fecha_fin;?>" onFocus="this.style.backgroundColor='#FFECB3'" onBlur="this.style.backgroundColor='white'" type="text"  class="form-control form-control-sm">                
					
   		            <button type="button" id="btn_buscar" class="btn btn-success">Buscar</button>
          </div>
          <div id="div2" class="column2">
                 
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

         <div  id="nro2" class="full-width table-responsive" style="width:100%;">
            <!-- Tercer div con tabla dinámica -->
            <div class="form-group col-12">
              <div id="div_tab" style="padding-top:5px; width:100%;">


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
	

	var globalVar;


		//$('#tb_merma').DataTable();		   

			$('#btn_buscar').on('click', function() {
				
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

var today = new Date(); 
var dd = String(today.getDate()).padStart(2, '0'); 
var mm = String(today.getMonth() + 1).padStart(2, '0'); //Enero es 0! 
var yyyy = today.getFullYear();

var fechaActual = dd + mm + yyyy;

$('#tb_merma').DataTable({
	
	
	 order: [[5, 'asc']],
     columnDefs: [
        { width: '5%', targets: '_all' }, // Establece el ancho de la primera columna al 20%
		{ className: 'text-right', targets: [3,4,6, 7, 8] } // Alinea las columnas 6, 7 y 8 a la derecha
        // Agrega más definiciones de columnas según tus necesidades
    ],
    language: {
        url: '//cdn.datatables.net/plug-ins/2.1.4/i18n/es-ES.json',
    },
    dom: '<"top"Bfrt>l<"bottom"ip><"clear">',
    buttons: [
        {
            extend: 'excelHtml5',
			title:  'Merma_Excel_' + fechaActual

        },
        {
            extend: 'pdfHtml5',
			title:  'Merma_PDF_' + fechaActual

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