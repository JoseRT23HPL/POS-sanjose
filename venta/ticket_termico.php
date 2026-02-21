<?php
/**
 * ticket_centrado.php - Ticket centrado con Dompdf (mismo diseño original)
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

use Dompdf\Dompdf;
use Dompdf\Options;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die('ID de venta no válido');
}

// ========== OBTENER DATOS DE LA VENTA ==========
$stmt = $mysqli->prepare("
    SELECT 
        v.*,
        u.nombre as cajero_nombre,
        u.usuario as cajero_usuario,
        c.nombre as cliente_nombre,
        c.rfc as cliente_rfc
    FROM ventas v
    LEFT JOIN usuarios u ON v.usuario_id = u.id
    LEFT JOIN clientes c ON v.cliente_id = c.id
    WHERE v.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$venta = $stmt->get_result()->fetch_assoc();

if (!$venta) {
    die('Venta no encontrada');
}

// ========== OBTENER DETALLE DE LA VENTA ==========
$detalle = $mysqli->prepare("
    SELECT 
        d.*,
        p.nombre as producto_nombre,
        p.codigo as producto_codigo
    FROM venta_detalle d
    LEFT JOIN productos p ON d.producto_id = p.id
    WHERE d.venta_id = ?
");
$detalle->bind_param("i", $id);
$detalle->execute();
$productos = $detalle->get_result();

$productos_array = [];
while ($row = $productos->fetch_assoc()) {
    $productos_array[] = $row;
}

// ========== OBTENER DATOS DE LA EMPRESA ==========
$empresa = $mysqli->query("SELECT * FROM empresa LIMIT 1")->fetch_assoc();

// ========== GENERAR HTML DEL TICKET (DISEÑO ORIGINAL PERO CENTRADO) ==========
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ticket de venta</title>
    <style>
        /* CONFIGURACIÓN PARA IMPRESORA TÉRMICA */
        @page {
            size: 80mm auto;
            margin: 2mm;
        }
        
        body {
            font-family: "Courier New", monospace;
            font-size: 11px;
            width: 74mm;
            margin: 0 auto;
            padding: 2mm;
            background: white;
            color: black;
            text-align: center; /* TODO CENTRADO */
        }
        
        /* Líneas separadoras */
        .linea {
            border-top: 1px dashed #000;
            margin: 5px auto;
            width: 100%;
        }
        
        .linea-doble {
            border-top: 3px double #000;
            margin: 5px auto;
        }
        
        /* Encabezado */
        .header {
            margin-bottom: 8px;
        }
        
        .header h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
        }
        
        .header p {
            font-size: 11px;
            margin: 1px 0;
        }
        
        /* Información */
        .info {
            margin: 5px 0;
            font-size: 11px;
        }
        
        .info p {
            margin: 2px 0;
        }
        
        /* Tabla de productos - SIN bordes visibles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
            font-size: 11px;
        }
        
        th {
            border-bottom: 1px solid #000;
            padding: 3px 0;
            text-align: left;
        }
        
        td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .col-cant {
            width: 12%;
            text-align: center;
        }
        
        .col-prod {
            width: 68%;
            text-align: left;
            padding-left: 2px;
        }
        
        .col-precio {
            width: 20%;
            text-align: right;
        }
        
        /* Totales */
        .totales {
            margin: 5px 0;
            font-size: 11px;
        }
        
        .fila-total {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        
        .total-final {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
            padding-top: 3px;
            border-top: 1px solid #000;
        }
        
        /* Método de pago */
        .pago {
            margin: 5px 0;
            font-size: 11px;
        }
        
        .fila-pago {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        
        /* Agradecimiento */
        .gracias {
            font-size: 14px;
            font-weight: bold;
            margin: 10px 0 5px;
        }
        
        /* Pie */
        .footer {
            font-size: 9px;
            margin-top: 10px;
        }
        
        .footer p {
            margin: 1px 0;
        }
        
        /* Para que todo respete el centrado */
        table, .fila-total, .fila-pago {
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<body>
    <!-- ENCABEZADO -->
    <div class="header">
        <h2>' . htmlspecialchars($empresa['nombre_comercial'] ?? 'Ferretería San José') . '</h2>
        <p>' . htmlspecialchars($empresa['rfc'] ?? 'RFC pendiente') . '</p>
        <p>' . htmlspecialchars($empresa['direccion'] ?? '') . '</p>
        <p>Tel: ' . htmlspecialchars($empresa['telefono'] ?? '') . '</p>
    </div>
    
    <div class="linea"></div>
    
    <!-- INFORMACIÓN DE LA VENTA -->
    <div class="info">
        <p><strong>TICKET DE VENTA</strong></p>
        <p>Folio: ' . htmlspecialchars($venta['folio']) . '</p>
        <p>Fecha: ' . date('d/m/Y H:i', strtotime($venta['created_at'])) . '</p>
        <p>Cajero: ' . htmlspecialchars($venta['cajero_nombre'] ?? $venta['cajero_usuario']) . '</p>
        <p>Cliente: ' . htmlspecialchars($venta['cliente_nombre'] ?? 'Mostrador (Público general)') . '</p>
    </div>
    
    <div class="linea"></div>
    
    <!-- TABLA DE PRODUCTOS -->
    <table>
        <thead>
            <tr>
                <th class="col-cant">Cant</th>
                <th class="col-prod">Producto</th>
                <th class="col-precio">Importe</th>
            </tr>
        </thead>
        <tbody>';

$total_productos = 0;
foreach ($productos_array as $prod) {
    $total_productos++;
    
    $nombre = $prod['producto_nombre'];
    if (strlen($nombre) > 25) {
        $nombre = substr($nombre, 0, 22) . '...';
    }
    
    $html .= '
            <tr>
                <td class="col-cant">' . $prod['cantidad'] . '</td>
                <td class="col-prod">' . htmlspecialchars($nombre) . '</td>
                <td class="col-precio">$' . number_format($prod['subtotal'], 2) . '</td>
            </tr>';
}

$html .= '
        </tbody>
    </table>
    
    <div class="linea"></div>
    
    <!-- TOTALES -->
    <div class="totales">
        <div class="fila-total">
            <span>Subtotal:</span>
            <span>$' . number_format($venta['subtotal'], 2) . '</span>
        </div>
        <div class="fila-total">
            <span>IVA (16%):</span>
            <span>$' . number_format($venta['iva'], 2) . '</span>
        </div>
        <div class="fila-total total-final">
            <span>TOTAL:</span>
            <span>$' . number_format($venta['total'], 2) . '</span>
        </div>
    </div>
    
    <div class="linea"></div>
    
    <!-- MÉTODO DE PAGO -->
    <div class="pago">';

if ($venta['metodo_pago'] == 'efectivo') {
    $html .= '
        <div class="fila-pago">
            <span>Método de pago:</span>
            <span>Efectivo</span>
        </div>
        <div class="fila-pago">
            <span>Efectivo:</span>
            <span>$' . number_format($venta['total'], 2) . '</span>
        </div>';
} else {
    $html .= '
        <div class="fila-pago">
            <span>Método de pago:</span>
            <span>' . ucfirst($venta['metodo_pago']) . '</span>
        </div>';
}

$html .= '
    </div>
    
    <div class="linea-doble"></div>
    
    <!-- AGRADECIMIENTO -->
    <div class="gracias">
        ¡Gracias por su compra!
    </div>
    
    <!-- PIE DE PÁGINA -->
    <div class="footer">
        <p>Artículos: ' . $total_productos . '</p>
        <p>' . date('d/m/Y H:i:s') . '</p>
        <p>Sistema POS Ferretería San José</p>
        <p>*** Comprobante de venta ***</p>
    </div>
</body>
</html>';

// ========== CONFIGURAR DOMPDF ==========
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'Courier');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper(array(0, 0, 226.77, 1000), 'portrait');
$dompdf->render();

// ========== MOSTRAR PDF ==========
$dompdf->stream("ticket_{$venta['folio']}.pdf", array("Attachment" => false));
?>