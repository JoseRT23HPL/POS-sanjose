<?php
/**
 * ticket.php - Genera ticket de venta en PDF (VERSIÓN CORREGIDA)
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

use Dompdf\Dompdf;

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

// Calcular totales manualmente (por si acaso)
$subtotal_calculado = 0;
$productos_array = [];
while ($prod = $productos->fetch_assoc()) {
    $subtotal_calculado += $prod['subtotal'];
    $productos_array[] = $prod;
}

// ========== OBTENER DATOS DE LA EMPRESA ==========
$empresa = $mysqli->query("SELECT * FROM empresa LIMIT 1")->fetch_assoc();

// ========== GENERAR HTML DEL TICKET ==========
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ticket de venta</title>
    <style>
        body {
            font-family: "Courier New", monospace;
            font-size: 11px; /* Reducido para que quepa */
            line-height: 1.3;
            width: 280px; /* Ancho fijo para ticket de 80mm */
            margin: 0 auto;
            padding: 5px;
            word-wrap: break-word; /* Para que las palabras largas no se salgan */
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 3px 0;
            font-size: 14px;
            font-weight: bold;
            color: #1a2980;
            text-transform: uppercase;
            white-space: normal; /* Permite saltos de línea */
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            white-space: normal;
        }
        .info {
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }
        .info p {
            margin: 2px 0;
            font-size: 10px;
        }
        .productos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            table-layout: fixed; /* Fija el ancho de las columnas */
        }
        .productos th {
            border-bottom: 1px solid #000;
            padding: 3px 0;
            text-align: left;
            font-size: 10px;
        }
        .productos td {
            padding: 2px 0;
            font-size: 10px;
            word-break: break-word; /* Rompe palabras largas */
        }
        .productos .cantidad {
            text-align: center;
            width: 30px;
        }
        .productos .precio {
            text-align: right;
            width: 60px;
            font-weight: bold;
        }
        .totales {
            border-top: 1px dashed #000;
            padding-top: 8px;
            margin-bottom: 10px;
        }
        .totales table {
            width: 100%;
            border-collapse: collapse;
        }
        .totales td {
            padding: 2px 0;
            font-size: 10px;
        }
        .totales .label {
            text-align: left;
        }
        .totales .value {
            text-align: right;
            font-weight: bold;
        }
        .total-final {
            font-size: 12px;
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 4px;
            margin-top: 4px;
        }
        .total-final .value {
            font-size: 13px;
            color: #27ae60;
        }
        .pago {
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #000;
        }
        .pago p {
            margin: 2px 0;
            font-size: 10px;
        }
        .footer {
            text-align: center;
            font-size: 9px;
            margin-top: 15px;
        }
        .gracias {
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 5px;
        }
        .linea {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        
        /* Para evitar que el nombre del producto se corte mal */
        .productos td:not(.cantidad):not(.precio) {
            white-space: normal;
            word-break: break-word;
            padding-right: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2><?php echo htmlspecialchars($empresa['nombre_comercial'] ?? 'Ferretería San José'); ?></h2>
        <p><?php echo htmlspecialchars($empresa['rfc'] ?? 'RFC pendiente'); ?></p>
        <p><?php echo htmlspecialchars($empresa['direccion'] ?? 'Dirección no especificada'); ?></p>
        <p>Tel: <?php echo htmlspecialchars($empresa['telefono'] ?? 'Sin teléfono'); ?></p>
    </div>
    
    <div class="info">
        <p><strong>TICKET DE VENTA</strong></p>
        <p>Folio: <?php echo htmlspecialchars($venta['folio']); ?></p>
        <p>Fecha: <?php echo date('d/m/Y H:i', strtotime($venta['created_at'])); ?></p>
        <p>Cajero: <?php echo htmlspecialchars($venta['cajero_nombre'] ?? $venta['cajero_usuario']); ?></p>
        <p>Cliente: <?php echo htmlspecialchars($venta['cliente_nombre'] ?? 'Mostrador (Público general)'); ?></p>
        <?php if ($venta['cliente_rfc']): ?>
            <p>RFC: <?php echo htmlspecialchars($venta['cliente_rfc']); ?></p>
        <?php endif; ?>
    </div>
    
    <table class="productos">
        <thead>
            <tr>
                <th class="cantidad">Cant</th>
                <th>Producto</th>
                <th class="precio">Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_productos = 0;
            foreach ($productos_array as $prod): 
                $total_productos++;
                // Limitar nombre a 20 caracteres para que no se desborde
                $nombre_corto = strlen($prod['producto_nombre']) > 20 ? 
                            substr($prod['producto_nombre'], 0, 18) . '..' : 
                            $prod['producto_nombre'];
            ?>
            <tr>
                <td class="cantidad"><?php echo $prod['cantidad']; ?></td>
                <td><?php echo htmlspecialchars($nombre_corto); ?></td>
                <td class="precio">$<?php echo number_format($prod['subtotal'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="linea"></div>
    
    <div class="totales">
        <table>
            <tr>
                <td class="label">Subtotal:</td>
                <td class="value">$<?php echo number_format($venta['subtotal'], 2); ?></td>
            </tr>
            <tr>
                <td class="label">IVA (16%):</td>
                <td class="value">$<?php echo number_format($venta['iva'], 2); ?></td>
            </tr>
            <tr class="total-final">
                <td class="label">TOTAL:</td>
                <td class="value">$<?php echo number_format($venta['total'], 2); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="pago">
        <p><strong>Método de pago:</strong> <?php echo ucfirst($venta['metodo_pago']); ?></p>
        <?php if ($venta['metodo_pago'] == 'efectivo'): ?>
            <p>Efectivo: $<?php echo number_format($venta['total'], 2); ?></p>
        <?php endif; ?>
    </div>
    
    <div class="gracias">
        ¡Gracias por su compra!
    </div>
    
    <div class="footer">
        <p>Artículos: <?php echo $total_productos; ?></p>
        <p><?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Sistema POS Ferretería San José</p>
        <p>*** Este documento es un comprobante ***</p>
    </div>
</body>
</html>
<?php
$html = ob_get_clean();

// ========== GENERAR PDF ==========
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper(array(0, 0, 226.77, 841.89), 'portrait'); // 80mm de ancho
$dompdf->render();

// ========== MOSTRAR PDF ==========
$dompdf->stream("ticket_{$venta['folio']}.pdf", array("Attachment" => false));
?>