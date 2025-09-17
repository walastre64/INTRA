<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cumpleaños del Mes</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa; /* Color de fondo */
        }
        .carousel-item {
            transition: transform 0.5s ease, opacity 0.5s ease; /* Animación suave */
        }
        .carousel-item img {
            border: 5px solid #FFC107; /* Borde azul */
            margin-bottom: 15px; /* Espacio entre la imagen y el texto */
            width: 150px;
            height: 200px; /* Tamaño del rectángulo */
            transition: transform 0.3s ease, box-shadow 0.3s ease; /* Efecto de zoom y sombra */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra para efecto 3D */
        }
        .carousel-item img:hover {
            transform: scale(1.1); /* Zoom al pasar el mouse */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4); /* Sombra más intensa al pasar el mouse */
        }
        .carousel-caption {
            background-color: rgba(0, 0, 0, 0.5); /* Fondo semitransparente para el texto */
            color: #fff; /* Color de texto blanco */
            padding: 10px;
            border-radius: 10px;
            position: static; /* Posición estática para evitar superposición */
        }
        .carousel-inner {
            border: 5px solid #007bff; /* Borde azul para el div principal */
            border-radius: 10px;
            padding: 10px;
            position: relative; /* Para la marca de agua */
        }
        .watermark { 
            position: absolute; 
            top: 50%; 
            left: 50%; 
            transform: translate(-50%, -50%); 
            opacity: 0.1; /* Transparencia de la marca de agua */ 
            z-index: -1; /* Detrás del contenido */ 
            width: 180%; /* Ajustar el tamaño de la marca de agua */ 
            height: auto; /* Mantener la proporción */ 
        }
        .carousel-control-prev,
        .carousel-control-next {
            z-index: 1; /* Asegurarse de que los controles estén por encima del contenido */
        }
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: #FFC107; /* Color blanco para los controles */
        }
        .punto {
            font-size: 18px;
        }       
    </style>
</head>
<body>
    <div id="carruselCumpleanos" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner" id="carruselContenido">
            <!-- Aquí se insertarán dinámicamente los elementos del carrusel -->
            <img src="../imagenes/png/entrada.png" class="watermark" alt="Marca de Agua">
        </div>
        <a class="carousel-control-prev" href="#carruselCumpleanos" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carruselCumpleanos" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>

<!-- 
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
-->
    <script>
        $(document).ready(function() {
            $('#spinner').show(); // Mostrar el spinner

            $.ajax({
                url: '../datos/rrhh_bus_cumpleano.php', // Cambia esto por la ruta a tu API que ejecuta la consulta SQL
                method: 'GET',
                success: function(data) {
                    var carruselContenido = $('#carruselContenido');
                    data.forEach(function(item, index) {
                        var activeClass = index === 0 ? 'active' : '';
                        var carruselItem = `
                            <div class="carousel-item ${activeClass}">
                                <div class="d-block w-100 text-center">
                                    <img src="${item.Foto}" alt="${item.Nombre}">
                                    <div class="carousel-caption">
                                        <h3>${item.Nombre}</h3>
                                        <div class="punto"><p>&#183; Fecha Nac: ${item.Fecha_Nac}</p></div>
                                        <div class="punto"><p>&#183; Cargo: ${item.Cargo}</p></div>
                                        <div class="punto"><p>&#183; Gerencia: ${item.Gerencia}</p></div>
                                    </div>
                                </div>
                            </div>
                        `;
                        carruselContenido.append(carruselItem);
                    });
                    $('#carruselCumpleanos').carousel('cycle'); // Iniciar el carrusel automáticamente
                    setTimeout(function() {
                        $('#spinner').hide(); // Ocultar el spinner después de un retraso
                    }, 2000); // 2 segundos de retraso
                },
                error: function() {
                    setTimeout(function() {
                        $('#spinner').hide(); // Ocultar el spinner en caso de error después de un retraso
                    }, 2000); // 2 segundos de retraso
                }
            });
        });
    </script>
</body>
</html>
