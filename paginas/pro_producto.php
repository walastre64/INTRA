<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
    <title>Tienda - Productos</title>
    
  <!-- Incluir jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Incluir Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Incluir Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
    

<style>
    body {
        background-color: #f2f2f2; /* Fondo gris muy claro */
    }
    .product-card {
        border: 1px solid #ddd;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 5px;
        background-color: white;
        color: #333;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Añadir sombra */
    }
    .product-card p {
        border: 1px solid #ddd; /* Borde gris claro para cada elemento <p> */
        padding: 10px;
        border-radius: 3px;
        background-color: #f2f2f2; /* Fondo gris claro */
    }
    .product-card p.price {
        font-weight: bold; /* Montos en negrita */
    }
    .product-card .d-flex span {
        border-bottom: 1px solid #ddd; /* Borde solo en la parte inferior */
    }
    .product-title {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    }
    .product-title.long-title {
        font-size: 0.8em; /* Disminuir el tamaño de la letra si supera los 30 caracteres */
    }
    .logo {
        width: 100px;
    }
    .full-screen-div {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #f2f2f2; /* Fondo gris muy claro */
    }
    .header {
        background-color: #0275d8; /* Azul del tema */
        color: white;
        padding: 10px;
        text-align: center;
    }
    .form-control-container {
        margin-top: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        background-color: white;
        border-radius: 5px;
    }
    .form-control {
        border: 1px solid #0275d8; /* Azul del tema */
    }
    .spinner_producto {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
    }
    .spinner_producto img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
	
.icon-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-align: center;
            width: 50px;
            margin-right: 3px; /* Añadir margen derecho */
        }
        .icon-btn:last-child {
            margin-right: 0; /* Eliminar margen del último ítem */
        }
        .icon-btn i {
            font-size: 24px;
        }
        .icon-btn span {
            font-size: 8px;
            margin-top: 5px;
        }
        .icon-btn:hover {
            color: #0275d8;
        }
        .icon-btn:hover i {
            font-size: 26px; /* Aumenta el tamaño del icono al pasar el ratón */
        }

	
</style>
</head>
<body>
    <div class="full-screen-div">
        <div class="container">

    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong>Tienda - Productos </strong></h4>
        <span style="text-align:right" class="contorno fa fa fa-cart-plus fa-2x text-light"></span>
    </div>	<!-- fin div_totulo -->	 

            <div class="row">
                <div class="col-md-12 form-control-container">
                    <input type="text" id="search" class="form-control" placeholder="Buscar por código o descripción">
                </div>
            </div>
            <div class="row" id="product-list">
                <!-- Aquí se mostrarán las tarjetas de productos -->
            </div>
        </div>
    </div>
    <div id="spinner_producto" class="spinner_producto">
        <img src="../imagenes/png/logo.png" alt="Loading...">
    </div>


    <!-- Contenido de la página -->
    <div id="alertPlaceholder"></div>

<!-- Modal codigo de barras -->
    <div class="modal fade" id="barcodeModal" tabindex="-1" role="dialog" aria-labelledby="barcodeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barcodeModalLabel">Código de Barras</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <svg id="barcode"></svg>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
<script>



function busca_proverdor(codigoPro){

	//alert(codigoPro);
	//ajax que ELIMINA
	$.ajax({
	type: "POST",
	dataType:"html",
	url: "../datos/bus_pro_x_prod.php",
	data:"txt_codigo="+codigoPro,				 
    beforeSend: function(){    	    
    },	
	cache: false,			
	success: function(result) {	
		
		resultado=result.split("/");
		if(result !=  ''){
	
			//return '<div style="data-toggle="tooltip" title="Proveedor/es: ' + result + '"></div>';				
			alert('Codigo: ' + codigoPro + '\n' + 'Proveedor/es: '+ '\n' + resultado[0] + '\n' + resultado[1])
			
		}else{

			var alertHtml = '<div class="alert alert-danger alert-dismissible fade show alert-top" role="alert">' +
			'Mensaje de Sistema: -> Error buscando Proveedor  !!! ' +
			'<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
			'<span aria-hidden="true">&times;</span>' +
			'</button>' +
			'</div>';
			$("#alertPlaceholder").html(alertHtml);	
				setTimeout(function(){
				$(".alert").alert('close');
			}, 2000);	

			return false;			
		}
	},	
	error: function(error) {				
		alert("Problemas con la pagina alm_programa ... comuniquese con el Personal de Sistemas !!!" + error);
		}		
	});
}

function ver_inventario(codigoPro) {
    //ajax que verifica inventario
    $.ajax({
        type: "POST",
        dataType: "html",
        url: "../datos/bus_inventario_xProd.php",
        data: "txt_codigo=" + codigoPro,
        cache: false,
        success: function(result) {
            
			if (result != '') {
                var resultado = result.split('/');
                var formattedResult = '';
                
				
				for (var i = 0; i < resultado.length; i++) {
                    if (resultado[i]) {
                        var parts = resultado[i].split(' Cantidad:');
						
						//alert(parts[1]);
						
                        if (result[0] == 0) {
                            formattedResult += '* ' + parts[0] + ' - sin inventario\n';
                        } else {
                            formattedResult += '* ' + parts[0] + ' - Cantidad: ' + parts[1] + '\n';
                        }
                    }
                }
                alert(formattedResult);
            } else {
                var alertHtml = '<div class="alert alert-danger alert-dismissible fade show alert-top" role="alert">' +
                'Mensaje de Sistema: -> Error buscando Inventario  !!! ' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
                $("#alertPlaceholder").html(alertHtml);
                setTimeout(function() {
                    $(".alert").alert('close');
                }, 2000);

                return false;
            }
        },
        error: function(error) {
            alert("Problemas con la pagina inventario ... comuniquese con el Personal de Sistemas !!!" + error);
        }
    });
}



function ver_codigobarra(codigoPro) {
	//ajax que verifica inventario
	$.ajax({
		type: "POST",
		dataType: "html",
		url: "../datos/bus_codigobarra_xProd.php",
		data: "txt_codigo=" + codigoPro,
		cache: false,
		success: function(result) {
			resultado = result.split(",");

			// Verificar que el valor del código de barras no esté vacío
			if (resultado.length > 0 && resultado[0].trim() !== "") {
				// Generar y mostrar el código de barras en la ventana modal
				JsBarcode("#barcode", resultado[0], {
					format: "CODE128",
					displayValue: true,
					width: 1, // Ajusta el ancho del código de barras
                    height: 80 					
				});
		

				// Mostrar la ventana modal
				$('#barcodeModal').modal('show');
			} else {
				var alertHtml = '<div class="alert alert-danger alert-dismissible fade show alert-top" role="alert">' +
					'Mensaje de Sistema: -> Error buscando Codigo de Barra  !!! ' +
					'<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
					'<span aria-hidden="true">&times;</span>' +
					'</button>' +
					'</div>';
				$("#alertPlaceholder").html(alertHtml);
				setTimeout(function() {
					$(".alert").alert('close');
				}, 2000);

				return false;
			}
		},
		error: function(error) {
			alert("Problemas con la pagina inventario ... comuniquese con el Personal de Sistemas !!!" + error);
		}
	});
}


$(document).ready(function() {
    $('#spinner_producto').hide();

    $('#search').on('keyup', function() {
        var search = $(this).val();
        if (search.length > 0) {
            $('#spinner_producto').show();

            $.ajax({
                url: '../datos/search.php',
                type: 'POST',
                data: { search: search },
                success: function(data) {
                    var products = JSON.parse(data);
                    $('#product-list').empty();
                    products.forEach(function(product) {
                        var titleClass = product.c_Descri.length > 30 ? 'long-title' : '';
                        var productCard = `
                        <div class="col-md-4 product-card">
						<h5 class="product-title ${titleClass}">${product.c_Descri}</h5>
						<p>Codigo: ${product.c_Codigo}</p>                          
						<div class="d-flex justify-content-between price" style="border-bottom: 1px solid gray;">
							<span>Precio 1:</span>
							<span>${product.n_Precio1.toLocaleString('en-US', { style: 'currency', currency: 'USD' })}</span>
						</div>
						<div class="d-flex justify-content-between price" style="border-bottom: 1px solid gray;">
							<span>Precio 2:</span>
							<span>${product.n_Precio2.toLocaleString('en-US', { style: 'currency', currency: 'USD' })}</span>
						</div>
						<div class="d-flex justify-content-between price" style="border-bottom: 1px solid gray;">
							<span>Precio 3:</span>
							<span>${product.n_Precio3.toLocaleString('en-US', { style: 'currency', currency: 'USD' })}</span>
						</div>
					
						<div class="d-flex justify-content-start mt-3">
							<div class="icon-btn" onclick="busca_proverdor('${product.c_Codigo}')">
								<i class="fa fa-user" aria-hidden="true" data-toggle="tooltip" title="Proveedor"></i>                                    
							</div>
							<div class="icon-btn" onclick="ver_inventario('${product.c_Codigo}')">
								<i class="fa fa-line-chart" aria-hidden="true" data-toggle="tooltip" title="Inventario"></i>                                    
							</div>
							<div class="icon-btn" onclick="ver_codigobarra('${product.c_Codigo}')">
								<i class="fa fa-bars" aria-hidden="true" data-toggle="tooltip" title="CodigoBarra"></i>                                    
							</div>
							
							
						</div>              
					</div>

                        `;
                        $('#product-list').append(productCard);
                    });
                },
                complete: function() {
                    $('#spinner_producto').hide();
                }
            });
        } else {
            $('#product-list').empty();
            $('#spinner_producto').hide();
        }
    });
});
</script>
