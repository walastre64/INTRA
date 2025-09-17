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

$cbo_proveedor = '';
if(isset($_POST['cbo_proveedor'])){
	$cbo_proveedor = $_POST['cbo_proveedor'];}
	
	
$qryP = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[SP_BUS_PROVEEDOR_FRUVER_TODOS]";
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
		width: 65%;		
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

	#cbo_proveedor{
		width: 300px;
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
        <h4 id="titulo_pantalla" class="text-light"><strong> PROVEEDOR MERMA </strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container col-10">
        <div class="row">
          <div id="div1" class="column" >
            <select name="cbo_proveedor"  class="form-control form-control-sm" id="cbo_proveedor" aria-label="Selecione la Gerencia">
              <option value="<?PHP echo $cbo_proveedor; ?>">Proveedores ...</option>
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
                    
          </div>
          <div id="div2" class="column2">
			<div class="form-group form-check">                     
                <button type="button" id="btn_agregar" class="btn btn-success">Agregar</button>
                <button type="button" id="btn_eliminar" class="btn btn-danger">Eliminar</button>
	
          
        	</div> 
          </div> 

         <div  id="nro2" class="full-width table-responsive" style="width:100%;">
            <!-- Tercer div con tabla dinámica -->
            <div class="form-group col-12">
              <div id="div_tab" style="padding-top:5px; width:100%;">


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
        </div><!-- fin  table-responsive -->

</div>
</div>

 <!-- Contenedor del alert -->
 <div id="alertPlaceholder"></div>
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
							//location.reload();
							$('#main-content').load('../paginas/pro_proveedor_merma_new.php');
										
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
				//location.reload();
				$('#main-content').load('../paginas/pro_proveedor_merma_new.php');
							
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