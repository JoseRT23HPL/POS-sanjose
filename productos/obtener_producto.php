<?php
/**
 * obtener_producto.php - Devuelve los datos de un producto en JSON
 */

require_once __DIR__ . '/../config.php';
session_start();

header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID no válido']);
    exit;
}

try {
    // Consultar datos del producto con sus relaciones
    $stmt = $mysqli->prepare("
        SELECT 
            p.*,
            c.nombre as categoria_nombre,
            m.nombre as marca_nombre,
            u.nombre as unidad_nombre,
            u.abreviatura as unidad_abreviatura
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        LEFT JOIN marcas m ON p.marca_id = m.id
        LEFT JOIN unidades u ON p.unidad_id = u.id
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        exit;
    }
    
    $producto = $result->fetch_assoc();
    
    // Formatear fechas
    $producto['created_at_formateada'] = date('d/m/Y H:i', strtotime($producto['created_at']));
    
    // Determinar estado de stock
    $stock_estado = '';
    $stock_color = '';
    
    if ($producto['stock'] == 0) {
        $stock_estado = 'Agotado';
        $stock_color = '#e74c3c';
    } elseif ($producto['stock'] <= $producto['stock_minimo']) {
        $stock_estado = 'Stock bajo';
        $stock_color = '#f39c12';
    } else {
        $stock_estado = 'Disponible';
        $stock_color = '#27ae60';
    }
    
    $producto['stock_estado'] = $stock_estado;
    $producto['stock_color'] = $stock_color;
    $producto['aplica_iva_texto'] = $producto['aplica_iva'] ? 'Sí' : 'No';
    
    echo json_encode(['success' => true, 'producto' => $producto]);
    
} catch (Exception $e) {
    error_log("Error en obtener_producto: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor']);
}
?>