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

$qryt = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [OPE_CANTIDA_SOLICITUD_CON_NDE] ";
$rstt = sqlsrv_query( $conn, $qryt, array(), array("Scrollable"=>"buffered"));
if (! $rstt) {  
   echo "Error en la ejecución de la instrucción ".$qryt.".\n";
   die( print_r2( sqlsrv_errors(), true));  
   exit;
}
	while( $rowt = sqlsrv_fetch_array( $rstt) ){
		$cantidadTotal = $rowt['CANTIDAD'];
	} 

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

#contenedor_new { width: 100%; border: 1px solid #17a2b8; padding: 20px; box-sizing: border-box; } 
.table-responsive { width: 100%; overflow-x: auto; } 
table { width: 100%; border-collapse: collapse; }
</style>


<html lang="es"> 
<head> 
	<meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

	<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
	<!-- Incluye DataTables --> 

	<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>

    <!-- Bootstrap core CSS -->
    <script src="../validacion/validacion_general.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/general.css">




</head>
<script>


</script> 
<body>
<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>
	
    <div class="content-wrapper">


    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Productos  - INVETARIO - NDE</strong></h4>
        <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 	  
	<div id="contenedor_new" class="full-width-div border border-info">   
	   
       <div class="container">
        <div class="row">
          <div id="div1" style="padding:20px; width:50%;">

            <p id="titulo">Cantidad productos en Notas de Entrega: <strong><?php echo $cantidadTotal;?></strong></p>  
              <button  id="enviarDatos"   type="button" class="btn btn-success">Archivo TXT</button> 

          </div>
          <div id="div2" class="column">
          </div> 

         <div  id="nro2" class="full-width table-responsive" style="width:100%;">
            <!-- Tercer div con tabla dinámica -->
            <div class="form-group col-12">               
              <div id="div_tab" style="padding-top:15px; width:100%;">

                <table id="tb_inventario" class="table-bordered table-hover table-sm display compact" style="width:100%">
                
                                <thead>
                                    <tr>
                                        <th width="10%" style="text-align: center;">Select</th>
                                        <th width="4%">ND</th>
                                        <th width="8%" style='text-align: left;'>Unidad</th>
                                        <th width="11%" style='text-align: center;'>Codigo</th>                        
                                        <th width="29%" style='text-align: left;'>Descripcion</th>
                                        <th width="15%" style='text-align: left;'>Fecha NDE</th>
                                        <th width="6%" style='text-align: center;'>Bulto</th>
                                        <th width="9%" style='text-align: center;'>CtxEmp</th>
                                        <th width="8%" style='text-align: center;'>Unidad</th>                        
                                    </tr>
                                </thead>
                                
                                
                                <tbody>
                                    <?php
                                    // Consulta SQL para obtener los registros
                                    $qry = "SET ANSI_NULLS ON SET ANSI_WARNINGS ON EXEC [dbo].[OPE_INVENTARIO_ITEM] ";
                                    $rst = sqlsrv_query( $conn, $qry, array(), array("Scrollable"=>"buffered"));
                                    if (! $rst) {  
                                        echo "Error en la ejecución de la instrucción ".$qry.".\n";
                                        die( print_r2( sqlsrv_errors(), true));  
                                        exit;
                                    }
                                    
                        
                                    // Itera sobre los resultados y crea las filas de la tabla
                                    while ($fila = sqlsrv_fetch_array($rst)) {
                                        echo '<tr>';
                                        echo '<td style="text-align: center;"><input class="checkbox-seleccionado" type="checkbox" name="seleccion[]" value="' . $fila['c_codigo'] . '"></td>';
                                        echo '<td style="text-align: center;" id="codigo_SP">'. $fila['codigo_SP'] . '</td>';
                                        echo '<td style="text-align: left;" id="area_solicita">'. $fila['area_solicita'] . '</td>';
                                        echo '<td style="text-align: center;">'. $fila['c_codigo'] . '</td>';
                                        echo '<td>' . $fila['c_descri'] . '</td>';
                                        echo '<td>' . $fila['DIA_SEMANA'] . '</td>';
                                        echo '<td style="text-align: right;">' . $fila['bulto'] . '</td>';
                                        echo '<td style="text-align: right;">' . $fila['cantidadxemp'] . '</td>';
                                        echo '<td style="text-align: right;">' . $fila['unidad'] . '</td>';			
                                        
                                        // Agrega más columnas según tus necesidades
                                        echo '</tr>';
                                    }
                        
                        
                                    ?>
                                </tbody>
                
                        <tfoot>
                            <!--         
                             <table width="200" border="1" cellspacing="1" cellpadding="1">
                              <tr>
                                <th scope="col">1</th>
                                <th scope="col">2</th>
                                <th scope="col">3</th>
                              </tr>
                              <tr>
                                <td>V1</td>
                                <td>V1</td>
                                <td>V1</td>
                              </tr>
                              <tr>
                                <td>V2</td>
                                <td>V2</td>
                                <td>V2</td>
                              </tr>
                            </table>
                            -->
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

$(document).ready(function () {

	

$('#enviarDatos').click(function () {

	alert('aqui');
		
		////////////////////////////////////////////////////////////////////////////////////////////			
				// Verifica si al menos un checkbox está seleccionado con la clase checkbox-seleccionado
				if ($('.checkbox-seleccionado:checked').length > 0) {
					// validacion de pregunta  //////////////////////////////////////////////////////////////////
					// DESEAS CREAR REALMENTE EL ARCHIVO TXT CON LOS SIGUIENTES ITEM
					bootbox.confirm({
					title: 'Mensaje de Advertencia !!!'  ,
					centerVertical: true,
					size: 'large',
					message: 'Esta seguro de generar con estos ITEM el TXT ?' ,
					buttons: {
					cancel: {
					label: '<i class="fa fa-times"></i> Cancel'
					},
					confirm: {
					label: '<i class="fa fa-check"></i> Confirm'
					}
					},
					callback: function (result) { 
					
							// Confirm
							if(result){
								Datos_enviar();	
							}
					}
					});					
					
					
					
					//alert('enviar');
				} else {

					  toastr.error("Debe selecionar al menos  -- <b> Una Casilla <b/> -- ", "Error !!!", {
					  "showDuration": "50",
					  "hideDuration": "500",
					  "timeOut": "2000",
					  "extendedTimeOut": "1000",
					  "preventDuplicates": true,
					  "onclick": null,
					  "progressBar": true,
					  "positionClass": "toast-bottom-full-width"
					});	
					return false;	
				}


	});	
				
new DataTable('#tb_inventario');
new DataTable('#tb_inventario2');


}); //// - fin ready


$('#tb_inventario').DataTable({
    language: {
        url: '//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json'
    }	
});

$('#tb_inventario2').DataTable({
    language: {
        url: '//cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json'
    }	
});





			 function Datos_enviar() {
				// Obtén la tabla por su ID
				var table = document.getElementById('tb_inventario');

				// Obtiene la cantidad de productos en la tabla
			    var numProductos = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr').length;
		
				// Variables para guardar los datos
				var productos = [];
			    var cantProductos = [];
				var contador = 0
				var valido = 0
							
				for (var i = 1; i <= numProductos; i++) {
					// Obtén el checkbox y el td (campo siguiente) de cada fila
					var checkbox = table.rows[i].cells[0].querySelector('input[type="checkbox"]');
					
					//var tdSP 		= table.rows[i].cells[1]; // 
					var CodStellar 	= table.rows[i].cells[3]; // 
					var Bulto 		= table.rows[i].cells[6]; // 
					var CtxEmp 		= table.rows[i].cells[7]; // 
					var Unidad 		= table.rows[i].cells[8]; // 
			
					// Verifica si el checkbox está marcado
					if (checkbox.checked) {
						// Agrega la descripción del producto al arreglo
						var contador = contador + 1;
						
					  //productos.push(contador);
					  //productos.push(tdSP.textContent);						
						productos.push(CodStellar.textContent);
						productos.push(Bulto.textContent);
						productos.push(CtxEmp.textContent);
						productos.push(Unidad.textContent);												
						
						var valParam = JSON.stringify(productos);
						console.log(valParam);
						
						
						$.ajax({
							//url: 'archivo2.php',
							url: "../paginas/archivoTXT.php",					
							method: 'POST',
							data: {
								productos: valParam							
							},
							success: function(result) {	
								//alert(result)
								if(result == 1){
									
									valido = valido + 1
								}
								if(result == 0) {
									  toastr.error("Error Insertando Datos en -- <b> TXT <b/> -- ", "Error !!!", {
									  "showDuration": "50",
									  "hideDuration": "500",
									  "timeOut": "2000",
									  "extendedTimeOut": "1000",
									  "preventDuplicates": true,
									  "onclick": null,
									  "progressBar": true,
									  "positionClass": "toast-bottom-full-width"
									});	
								return false;
								}	
								
								
								if(valido > 0){
									toastr.success('Archivo TXT generado con exito !!! \n En estas ruta: //192.168.30.88/inventario' , "Informacion !!!", {
									"showDuration": "50","hideDuration": "1000","timeOut": "5000","extendedTimeOut": "1000","preventDuplicates": true,"onclick": null,"progressBar": true,"positionClass": "toast-bottom-full-width"});				
								
								}
								
															
							},
							error: function(error) {
								console.error('Error al enviar datos:', error);
							}
						});						
						

						productos = []; // nueva instancia
						
					} /// - fin if									
	
				} /// - fin for
				
				
			 } /// - fin Datos_enviar


</script>







</body>
</html>
