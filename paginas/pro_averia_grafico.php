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
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="col-8">
<header class="navbar sticky-top flex-md-nowrap p-0 shadow" style="background-color:#173F92" data-bs-theme="dark">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 sombra_texto " style="background-color:#173F92; color:#EBBD30;" href="#">Bahiasupermarket - Intranet</a>
</header>          
<div class="card">
  <div style="background-color:#CCC" class="card-header d-flex justify-content-between">
  	<div align="left">
  		<strong>OPERACIONES - AVERIAS - </strong>
	</div>
  	<div align="right">
  		<i class="fa fa-user" aria-hidden="true"></i> Usuario: <strong><?PHP echo $_SESSION['nombre'];?></strong>
	</div>

      
  </div>
</div>

    <div class="container mt-5">
        <h2>Grafico Cantidad x Estatus</h2>
        <canvas id="myChart" width="400" height="200"></canvas>
    </div>
</div>
    <script>
        $(document).ready(function() {
            $.ajax({
                url: '../datos/pro_bus_averia_grafico.php',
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
