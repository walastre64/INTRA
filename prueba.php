<?php
// Cargar la librería Dompdf
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Configurar Dompdf para habilitar imágenes remotas y locales
$options = new Options();
$options->set('isRemoteEnabled', true);

// Crear una instancia de Dompdf con las opciones configuradas
$dompdf = new Dompdf($options);

// Asegurarse de usar una ruta absoluta para la imagen
$logoPath = __DIR__ . '\imagenes\png\logo.png';

// Comprobar si el archivo existe
if (!file_exists($logoPath)) {
    die("El archivo de la imagen no existe en la ruta especificada: $logoPath");
}

// Generar contenido HTML del reporte
$html = "
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { width: 155px; }
        .header h1 { margin: 0; font-size: 24px; color: #333; }
        .footer { text-align: center; position: fixed; bottom: -30px; width: 100%; font-size: 12px; color: #666; }
        .report-container { 
            border: 1px solid #ddd; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2); 
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f4f4f4; color: #333; }
        .summary { margin-top: 20px; font-weight: bold; }
    </style>
    <div class='header'>
        <img src='" . $logoPath . "'>
        <h1>Reporte Gerencial - Ventas Mensuales</h1>
    </div>
    <div class='report-container'>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad Vendida</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Producto A</td>
                    <td>120</td>
                    <td>$10.00</td>
                    <td>$1,200.00</td>
                </tr>
                <tr>
                    <td>Producto B</td>
                    <td>80</td>
                    <td>$15.00</td>
                    <td>$1,200.00</td>
                </tr>
                <tr>
                    <td>Producto C</td>
                    <td>50</td>
                    <td>$20.00</td>
                    <td>$1,000.00</td>
                </tr>
            </tbody>
        </table>
        <p class='summary'>Total de Ventas: $3,400.00</p>
    </div>
    <div class='footer'>
        Reporte generado el " . date('d/m/Y') . " - Empresa XYZ
    </div>
";

// Cargar el contenido HTML en Dompdf
$dompdf->loadHtml($html);

// Configurar tamaño de papel y orientación
$dompdf->setPaper('A4', 'portrait');

// Renderizar el PDF
$dompdf->render();

// Salida del PDF al navegador
$dompdf->stream("reporte_gerencial.pdf", ["Attachment" => false]);
?>