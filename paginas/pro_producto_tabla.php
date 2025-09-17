<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='shortcut icon' type='image/x-icon' href="../imagenes/ICO/favicon.ico"/>
    <title>Productos - Tabla</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Incluir Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>    
<style>
    body {
        background-color: #f2f2f2; /* Fondo gris muy claro */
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
    .table-responsive {
        margin-top: 20px;
    }


.table-bordered {
    border: 2px solid yellow; /* Borde amarillo */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra sutil */
}
.table-hover tbody tr:hover {
    background-color: #d4edda; /* Color de fondo para el hover */
}
.table-header {
    background-color: #0275d8; /* Fondo azul */
    color: white; /* Texto blanco */
    text-shadow: 1px 1px 2px black; /* Sombra para el texto */
}
.table thead th {
    border-bottom: 2px solid yellow; /* Borde inferior amarillo */
}
</style>


</head>
<body>
    <div class="full-screen-div">
        <div class="container">

    <div id="div_totulo" style="background:#EAEAEA; padding:15px;" class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">        
        <h4 id="titulo_pantalla" class="text-light"><strong> Productos - Tabla</strong></h4>
        <span style="text-align:right" class="contorno fa fa-bars fa-2x text-light"></span>
    </div>  <!-- fin div_totulo -->  

            <div class="row">
                <div class="col-md-12 form-control-container">
                    <input type="text" id="search" class="form-control" placeholder="Buscar por código o descripción">
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table  class="table table-bordered table-hover table-responsive">
                        <thead>
                            <tr class="table-header">
                                <th>Código</th>
                                <th>Descripción</th>                                
                                <th>CostoAct</th>
                                <th>Precio1</th>
                                <th>Almacen Ppal</th>
                                <th>Bahiasupermarket</th>
                            </tr>
                        </thead>
                        <tbody id="product-list" >
                            <!-- Aquí se mostrarán las filas de productos -->
                        </tbody>
                    </table>
                </div>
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
$(document).ready(function() {
    $('#spinner_producto').hide();
    $('#search').on('keyup', function() {
        var search = $(this).val();
        if (search.length > 0) {
            $('#spinner_producto').show();
            $.ajax({
                url: '../datos/search2.php',
                type: 'POST',
                data: { search: search },
                success: function(data) {
                    var products = JSON.parse(data);
                    $('#product-list').empty();
                    products.forEach(function(product) {
                        var titleClass = product.c_Descri.length > 30 ? 'long-title' : '';
                        var productRow = `
					         <tr>                                
                                <td>${product.c_Codigo}</td>
                                <td class="product-title ${titleClass}">${product.c_Descri}</td>
                                <td class="text-right">${parseFloat(product.n_CostoAct).toLocaleString('en-US', { style: 'currency', currency: 'USD' })}</td>
                                <td class="text-right">${parseFloat(product.n_Precio1).toLocaleString('en-US', { style: 'currency', currency: 'USD' })}</td>
                                <td class="text-right">${parseFloat(product.total_almacen0101).toLocaleString()}</td>
                                <td class="text-right">${parseFloat(product.total_almacen01S01).toLocaleString()}</td>
                            </tr>
                        `;
                        $('#product-list').append(productRow);
                    });
                },
                complete: function() {
                    $('#spinner_producto').hide();
                },
                error: function(xhr, status, error) {
                    console.error("Error: " + status + " - " + error);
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