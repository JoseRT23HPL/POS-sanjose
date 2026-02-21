<?php
/**
 * buscar_producto_entrada.php - Busca productos para entrada
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($q)) {
    echo json_encode(['success' => false, 'message' => 'Código vacío']);
    exit;
}

$sql = "SELECT 
            p.id,
            p.codigo,
            p.ean,
            p.nombre,
            p.precio_compra,
            p.stock,
            u.abreviatura as unidad
        FROM productos p
        LEFT JOIN unidades u ON p.unidad_id = u.id
        WHERE p.activo = 1 
        AND (p.codigo = ? OR p.ean = ?)
        LIMIT 1";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $q, $q);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $producto = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'producto' => [
            'id' => $producto['id'],
            'codigo' => $producto['codigo'],
            'ean' => $producto['ean'],
            'nombre' => $producto['nombre'],
            'precio_compra' => floatval($producto['precio_compra']),
            'stock_actual' => intval($producto['stock']),
            'unidad' => $producto['unidad'] ?? ''
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
}

$stmt->close();
$mysqli->close();
?>