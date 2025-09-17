<?PHP
header("Content-Type: text/html;charset=utf-8");
setlocale(LC_TIME, 'es_VE');
date_default_timezone_set('America/Caracas');
include("../conexion/conexionsqlsrv.php");
include("../validacion/validacion_general2.php");
//include('../restringir/restringir.ini.php');
//session_valida();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');



?>
<style type="text/css">
.container{
	padding:15px;
	
}	

</style>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	<meta http-equiv="Content-type" content="text/html"; charset="UTF-8"/>
	<meta http-equiv="content-type" content="text/html"; charset="ISO-8859-1"/>
	<meta http-equiv="Content-Type" content="text/html;" charset="utf-8"/>
    
	
    <!-- Required meta tags -->
    <meta charset="utf-8">	
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no, user-scalable=no">
    <meta http-equiv="Expires" content="0" />
    <meta http-equiv="Pragma"  content="no-cache" />
    
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">    
    
    <!-- Bootstrap core CSS -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<script src="../validacion/validacion_general.js"></script>
<link rel="stylesheet" type="text/css" href="../css/general.css">

<!--MODAL-->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!--FIN MODAL-->


<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script src="//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"></script>


<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

</head>
<body>

<div id="div_alerta"></div>

	<div id="divProceso" class="cCargando" style="visibility: hidden;"></div>
		<div style="text-align: center;" id="div_carga">
			<img id="cargador" src="../imagenes/GIF/loading2.gif"/>
		</div>
        

 
	 <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
		<!--<h3 class="h3 text-dark">Base de Datos </h3><span class="fa-twitter fa"></span> -->
		<h4 id="titulo_pantalla" class="text-light"><strong>Solicitud de Materiales de Procura</strong></h4>
		<span style="text-align:right" class="contorno fa fa-book fa-2x text-light"></span>
	 </div>	<!-- fin div_totulo -->	 	  

    		
<div class="container">
  
  <p>Cantidad de Ordenes creadas en Analisis para la creacion de Nota de Entrega: <strong>0</strong></p>  
  <button  id="enviarDatos"   type="button" class="btn btn-success">Archivo TXT</button>             

			<div style="background-color:#FFF; padding:10px;" class="table-responsive">
			<table id="tb_inventario" class="table-bordered table-hover table-sm display compact" style="width:90%">


                <thead>
                    <tr>
                        <th style="text-align: center;">Seleccion</th>
                        <th>SP</th>
                        <th>Codigo Stellar</th>
                        <th>Descripcion</th>
                        <th>Fecha NDE</th>
                        <th>Bulto</th>
                        <th>CtxEmp,</th>
                        <th>Unidad</th>
                
                        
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
                        echo '<td style="text-align: center;">'. $fila['c_codigo'] . '</td>';
                        echo '<td>' . $fila['c_descri'] . '</td>';
                        echo '<td>' . $fila['DIA_SEMANA'] . '</td>';
                        echo '<td style="text-align: center;">' . $fila['bulto'] . '</td>';
                        echo '<td style="text-align: center;">' . $fila['cantidadxemp'] . '</td>';
                        echo '<td style="text-align: center;">' . $fila['unidad'] . '</td>';			
                        
                        // Agrega más columnas según tus necesidades
                        echo '</tr>';
                    }
        
        
                    ?>
                </tbody>
            </table>
            </div>
		</div>
	</div>
    <!-- Agrega el script para manejar la selección con AJAX -->
    <script>
        $(document).ready(function () {
			
			
			$('#enviarDatos').click(function () {
				
				// Verifica si al menos un checkbox está seleccionado con la clase checkbox-seleccionado
				if ($('.checkbox-seleccionado:checked').length > 0) {
					Datos_enviar();	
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
			

			 function Datos_enviar() {
				// Obtén la tabla por su ID
				var table = document.getElementById('tb_inventario');

				// Obtiene la cantidad de productos en la tabla
			    var numProductos = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr').length;
		
				// Variables para guardar los datos
				var productos = [];
			    var cantProductos = [];
				var contador = 0
							
				for (var i = 1; i <= numProductos; i++) {
					// Obtén el checkbox y el td (campo siguiente) de cada fila
					var checkbox = table.rows[i].cells[0].querySelector('input[type="checkbox"]');
					
					var tdSP 		= table.rows[i].cells[1]; // Aquí obtenemos el td deseado
					var CodStellar 	= table.rows[i].cells[2]; // Aquí obtenemos el td deseado					
					var Bulto 		= table.rows[i].cells[5]; // Aquí obtenemos el td deseado
					var CtxEmp 		= table.rows[i].cells[6]; // Aquí obtenemos el td deseado
					var Unidad 		= table.rows[i].cells[7]; // Aquí obtenemos el td deseado										
			
					// Verifica si el checkbox está marcado
					if (checkbox.checked) {
						// Agrega la descripción del producto al arreglo
						var contador = contador + 1;
						
						productos.push(contador);
						productos.push(tdSP.textContent);						
						productos.push(CodStellar.textContent);
						productos.push(Bulto.textContent);
						productos.push(CtxEmp.textContent);
						productos.push(Unidad.textContent);												
						
						var valParam = JSON.stringify(productos);
						//console.log(valParam);
						
						
						$.ajax({
							//url: 'archivo2.php',
							url: 'archivo3.php',
							method: 'POST',
							data: {
								productos: valParam							
							},
							success: function(result) {	
								alert(result)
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
							},
							error: function(error) {
								console.error('Error al enviar datos:', error);
							}
						});						
						
						// Agrega la cantidad seleccionada al arreglo
						//var select = table.rows[i].cells[0].querySelector('select');
						//cantProductos.push(select.value);
						productos = []; // nueva instancia
						
					}
					
									
				}
			 }
			 ////
			 

				 
			});



    </script>
</body>
<!-- CAMBIAR PARA FORMA LOCAL ///////////////////////////////////////////////////////////////-->
<!-- ////////////////////////////////////////////////////////////////////////////////////////-->

<!-- bootbox code -->
<script src="../bootbox/bootbox.all.min.js"></script> 



<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    

    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script>window.jQuery || document.write('<script src="../bootstrap/assets/js/vendor/jquery-slim.min.js"><\/script>')</script>
    <script src="../bootstrap/assets/js/vendor/popper.min.js"></script>
    <script src="../bootstrap/dist/js/bootstrap.min.js"></script>
	<script src="../bootstrap/dist/toastr/toastr.min.js"></script>

    <!-- Icons -->
    <script src="../bootstrap/dist/js/feather.min.js"></script>
    <script>
      feather.replace()
    </script>

    <!-- Graphs -->
    <script src="../bootstrap/dist/js/Chart.min.js"></script>


</html>
