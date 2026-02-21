<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$codigo_directo = isset($_GET['codigo']) ? $_GET['codigo'] : '';
$nombre_directo = isset($_GET['nombre']) ? $_GET['nombre'] : '';
$precio_directo = isset($_GET['precio']) ? (float)$_GET['precio'] : 0;
$marca_directo = isset($_GET['marca']) ? $_GET['marca'] : '';
$categoria_directo = isset($_GET['categoria']) ? $_GET['categoria'] : '';
$descripcion_directo = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';

if (!$id && empty($codigo_directo)) {
    die('ID de producto o código no válido');
}

// Si viene un código directo, usamos los datos recibidos
if (!empty($codigo_directo)) {
    $producto = [
        'ean' => $codigo_directo,
        'nombre' => $nombre_directo ?: 'Producto sin nombre',
        'nombre_corto' => strlen($nombre_directo) > 40 ? substr($nombre_directo, 0, 40) . '...' : $nombre_directo,
        'marca' => $marca_directo,
        'categoria' => $categoria_directo,
        'descripcion' => $descripcion_directo,
        'precio_venta' => $precio_directo ?: 0,
        'id' => 0
    ];
} else {
    // Obtener datos del producto por ID
    $stmt = $mysqli->prepare("
        SELECT p.*, c.nombre as categoria, m.nombre as marca 
        FROM productos p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        LEFT JOIN marcas m ON p.marca_id = m.id 
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die('Producto no encontrado');
    }

    $producto = $result->fetch_assoc();
}

// Generar código de barras
$ean = $producto['ean'];
$generator = new BarcodeGeneratorPNG();
$barcode = $generator->getBarcode($ean, $generator::TYPE_CODE_128, 2, 50);

// Obtener datos de la empresa
$empresa = $mysqli->query("SELECT nombre_comercial, logo FROM empresa LIMIT 1")->fetch_assoc();
$nombre_empresa = $empresa['nombre_comercial'] ?? 'Ferretería San José';

// Nombre corto para mostrar
$nombre_corto = !empty($producto['nombre_corto']) ? $producto['nombre_corto'] : 
               (strlen($producto['nombre']) > 40 ? substr($producto['nombre'], 0, 40) . '...' : $producto['nombre']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Letrero - <?php echo htmlspecialchars($nombre_corto); ?></title>
    <style>
        /* Tus estilos (mantén los que ya tienes) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .letrero { width: 380px; background: white; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); overflow: hidden; border: 1px solid #e0e0e0; transition: transform 0.3s ease; }
        .letrero:hover { transform: translateY(-5px); box-shadow: 0 25px 50px rgba(26,41,128,0.2); }
        .header { background: linear-gradient(135deg, #1a2980, #26d0ce); color: white; padding: 25px 20px; text-align: center; position: relative; overflow: hidden; }
        .header::before { content: ''; position: absolute; top: -50%; right: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%); animation: rotate 30s linear infinite; }
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .header h1 { position: relative; z-index: 2; font-size: 1.8rem; font-weight: 800; margin-bottom: 5px; letter-spacing: 1px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
        .header p { position: relative; z-index: 2; opacity: 0.9; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 2px; }
        .producto-info { padding: 25px; text-align: center; border-bottom: 2px dashed #e0e0e0; background: #fafafa; }
        .producto-info h2 { color: #2c3e50; font-size: 1.6rem; font-weight: 700; margin-bottom: 10px; line-height: 1.3; }
        .producto-info .marca { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; gap: 5px; }
        .producto-info .marca i { color: #1a2980; }
        .precio { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; display: inline-block; padding: 15px 30px; border-radius: 60px; font-size: 2.5rem; font-weight: 800; letter-spacing: 1px; box-shadow: 0 10px 20px rgba(39,174,96,0.3); margin: 10px 0; }
        .precio small { font-size: 1rem; font-weight: 400; opacity: 0.9; }
        .barcode-section { padding: 25px; text-align: center; background: white; }
        .barcode-section img { max-width: 100%; height: auto; background: white; padding: 10px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .barcode-number { font-family: 'Courier New', monospace; font-size: 1.1rem; font-weight: 600; letter-spacing: 2px; color: #2c3e50; margin-top: 15px; padding: 8px; background: #f8f9fa; border-radius: 30px; display: inline-block; }
        .instrucciones { background: #f1c40f; color: #2c3e50; padding: 12px; text-align: center; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 0.8rem; color: #7f8c8d; border-top: 1px solid #e0e0e0; }
        .footer p { margin: 2px 0; }
        .acciones { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
        .btn-print { background: linear-gradient(135deg, #1a2980, #26d0ce); color: white; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 0.95rem; }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26,41,128,0.3); }
        @media print { body { background: white; padding: 0; } .letrero { box-shadow: none; border: 1px solid #ddd; } .acciones { display: none; } }
    </style>
</head>
<body>
    <div class="letrero">
        <div class="header">
            <h1><?php echo htmlspecialchars($nombre_empresa); ?></h1>
            <p>SISTEMA DE PUNTO DE VENTA</p>
        </div>
        
        <div class="producto-info">
            <h2><?php echo htmlspecialchars($nombre_corto); ?></h2>
            
            <?php if (!empty($producto['marca'])): ?>
                <div class="marca">
                    <i class="fas fa-tag"></i>
                    <span><?php echo htmlspecialchars($producto['marca']); ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($producto['categoria'])): ?>
                <div style="color: #95a5a6; font-size: 0.9rem; margin-top: 5px;">
                    <?php echo htmlspecialchars($producto['categoria']); ?>
                </div>
            <?php endif; ?>
            
            <div class="precio">
                $<?php echo number_format($producto['precio_venta'], 2); ?>
                <small>MXN</small>
            </div>
            
            <?php if (!empty($producto['descripcion'])): ?>
                <p style="font-size: 0.8rem; color: #7f8c8d; margin-top: 10px;">
                    <?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)) . (strlen($producto['descripcion']) > 100 ? '...' : ''); ?>
                </p>
            <?php endif; ?>
        </div>
        
        <div class="barcode-section">
            <img src="data:image/png;base64,<?php echo base64_encode($barcode); ?>" alt="Código de barras">
            <div class="barcode-number"><?php echo $ean; ?></div>
        </div>
        
        <div class="instrucciones">
            <i class="fas fa-info-circle"></i>
            MUESTRA ESTE CÓDIGO AL PAGAR EN CAJA
        </div>
        
        <div class="footer">
            <p><?php echo htmlspecialchars($nombre_corto); ?></p>
            <p>Precio válido hasta agotar existencias • <?php echo date('d/m/Y'); ?></p>
        </div>
        
        <div class="acciones">
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> Imprimir letrero
            </button>
            <button class="btn-print" onclick="window.close()">
                <i class="fas fa-times"></i> Cerrar
            </button>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>