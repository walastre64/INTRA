<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Análisis de Compra</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

</head>
<style>
body {
    background-color: #f8f9fa;
    font-family: Arial, sans-serif;
}

h1 {
    /* color: #dc3545; */

}

.container {
    margin-top: 50px;
}

.bg-light {
    background-color: #f1f1f1 !important;
}

.logo {
	width: 100px;
}
.header {
	background-color: #0275d8; /* Azul del tema */
	color: white;
	padding: 10px;
	text-align: center;
	margin-bottom: 10px;
}

.icon-buttons {
    display: flex;
    justify-content: space-around;
    margin-top: 20px;
}

.icon-button {
    background-color: #0275d8;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 50%;
    font-size: 1.5em;
    cursor: pointer;
}
</style>
<body>
    <div class="container">
    
    <div class="row header">
        <div class="col-md-12 text-center">
            <img src="../imagenes/png/logo.png" alt="Logo de la Empresa" class="logo">
            <h1>Formulario de Análisis de Compra</h1>
        </div>
    </div>    
    

        <form id="analysisForm">
            <div class="form-group">
                <label for="product">Producto</label>
                <select class="form-control" id="product" name="product"></select>
            </div>
            <div class="form-group">
                <label for="proveedor">Proveedor</label>
                <select class="form-control" id="proveedor" name="proveedor"></select>
            </div>
            
            <div class="form-group bg-light p-3">
                <div class="row">
                    <div class="col-md-3">
                        <label for="n_CostoAct">Costo Actual</label>
                        <input type="number" class="form-control" id="n_CostoAct" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="n_CostoAnt">Costo Anterior</label>
                        <input type="number" class="form-control" id="n_CostoAnt" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="n_CostoPro">Costo Promedio</label>
                        <input type="number" class="form-control" id="n_CostoPro" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="n_CostoRep">Costo de Reposición</label>
                        <input type="number" class="form-control" id="n_CostoRep" readonly>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="newCost">Nuevo Costo</label>
                        <input type="number" class="form-control" id="newCost">
                    </div>
                    <div class="col-md-6">
                        <label for="profitPercentage">Porcentaje de Ganancia</label>
                        <input type="number" class="form-control" id="profitPercentage" readonly>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Calcular</button>
        </form>

		 <div class="icon-buttons">
            <button class="icon-button"><i class="fas fa-search"></i></button>
            <button class="icon-button"><i class="fas fa-edit"></i></button>
            <button class="icon-button"><i class="fas fa-trash"></i></button>
        </div>        
        
    </div>
<script>

$(document).ready(function() {
    // Simulando la carga de productos desde la base de datos
    var productos = [
        { c_Codigo: 'P001', c_Descri: 'Producto 1', n_CostoAct: 100, n_CostoAnt: 90, n_CostoPro: 95, n_CostoRep: 105 },
        { c_Codigo: 'P002', c_Descri: 'Producto 2', n_CostoAct: 200, n_CostoAnt: 180, n_CostoPro: 190, n_CostoRep: 210 },
		{ c_Codigo: 'P003', c_Descri: 'Producto 3', n_CostoAct: 300, n_CostoAnt: 250, n_CostoPro: 260, n_CostoRep: 280 }
    ];

    $.each(productos, function(index, producto) {
        $('#product').append(`<option value="${index}">${producto.c_Descri}</option>`);
    });

    $('#product').change(function() {
        var selectedIndex = $(this).val();
        var selectedProduct = productos[selectedIndex];
        $('#n_CostoAct').val(selectedProduct.n_CostoAct);
        $('#n_CostoAnt').val(selectedProduct.n_CostoAnt);
        $('#n_CostoPro').val(selectedProduct.n_CostoPro);
        $('#n_CostoRep').val(selectedProduct.n_CostoRep);
    });

    $('#analysisForm').submit(function(event) {
        event.preventDefault();
        var n_CostoAct = parseFloat($('#n_CostoAct').val());
        var newCost = parseFloat($('#newCost').val());
        var profitPercentage = ((newCost - n_CostoAct) / n_CostoAct) * 100;
        $('#profitPercentage').val(profitPercentage.toFixed(2));
    });
});

</script>    

    <script src="script.js"></script>
</body>
</html>
