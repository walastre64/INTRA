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
//session_start();
$conn = conectate();
ini_set('memory_limit','256M'); // This also needs to be increased in some cases. Can be changed to a higher value as per need)
ini_set('sqlsrv.ClientBufferMaxKBSize','524288'); // Setting to 512M
ini_set('pdo_sqlsrv.client_buffer_max_kb_size','524288');

//echo $_SESSION['nombre'];

$fecha_actual = date("Y-m-d H:i:s");
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<title>GRAFICOS - AVERIA -</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
    
    
    <title>Reporte Gráfico</title>
</head>
<body>
<div class="content-wrapper">
<div class="col-10">


<div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
    <h4 id="titulo_pantalla" class="text-light"><strong> CANTIDAD X STATUS </strong></h4>
    <span style="text-align:right" class="contorno fa fa-rss-square fa-2x text-light"></span>
</div>	<!-- fin div_totulo -->	 

<div class="container mt-5">
    <h2>Grafico Cantidad x Estatus</h2>
        <canvas id="myChart" width="400" height="200"></canvas>
    </div>
</div>
</div>
    <script>
        $(document).ready(function() {
            $.ajax({
                url: '../datos/pro_bus_averia_grafico_tienda.php',
                method: 'GET',
                success: function(response) {
                    var data = JSON.parse(response);
                    var labels = [];
                    var quantities = [];

                    data.forEach(function(item) {
                        labels.push(item.Estatus); // Ajusta esto según el nombre de tu campo
                        quantities.push(item.TotalXstatus); // Ajusta esto según el nombre de tu campo
                    });

                    var chartData = {
                        labels: labels,
                        datasets: [{
                            label: 'Cantidad',
                            data: quantities,
                            backgroundColor: [                                
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
								'rgba(255, 206, 86, 0.2)'
                            ],
                            borderColor: [

                                'rgba(255, 99, 132, 1)',
								'rgba(75, 192, 192, 1)',
                                'rgba(255, 206, 86, 1)'
                            ],
                            borderWidth: 1
                        }]
                    };
				
				/* grafico tipo pastel "pie" 
					
					var config = { 
						type: 'pie', 
						data: chartData, 
							options: { 
								plugins: { 
									tooltip: { 
										callbacks: { 
											label: function(context) { 
													var label = context.label || ''; if (label) { label += ': '; 
												} 
												if (context.raw !== null) 
												{ 	
													label += context.raw; 
												} 
													return label; 
												} 
											} 
										} 
									} 
								} 
							};	*/				

					
                    var config = {
                        type: 'bar',
                        data: chartData,
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    };
					
					
	// cambio de valores en el eje X y eje Y
	/*
	var config = { type: 'bar', data: chartData, options: { scales: { x: { ticks: { stepSize: 20 // Cambia el valor de los ticks en el eje X } }, y: { beginAtZero: true } } } };
	*/				

                    var myChart = new Chart(
                        document.getElementById('myChart'),
                        config
                    );
                }
            });
        });
    </script>
</body>
</html>
