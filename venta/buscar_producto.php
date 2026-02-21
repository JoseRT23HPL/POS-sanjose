<?php
/**
 * buscar_producto.php - Busca productos para el punto de venta
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
session_start();

// ========== VERIFICACIONES DE SEGURIDAD ==========
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

// ========== OBTENER TÉRMINO DE BÚSQUEDA ==========
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($q)) {
    echo json_encode(['success' => false, 'message' => 'Término de búsqueda vacío']);
    exit;
}

// ========== CONSTRUIR CONSULTA ==========
$sql = "SELECT 
            p.id,
            p.codigo,
            p.ean,
            p.nombre,
            p.descripcion,
            p.precio_venta,
            p.stock,
            p.stock_minimo,
            p.aplica_iva,  /* ← CAMPO AGREGADO */
            c.nombre as categoria,
            m.nombre as marca,
            u.abreviatura as unidad
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        LEFT JOIN marcas m ON p.marca_id = m.id
        LEFT JOIN unidades u ON p.unidad_id = u.id
        WHERE p.activo = 1 
        AND (p.codigo LIKE ? 
             OR p.ean LIKE ? 
             OR p.nombre LIKE ? 
             OR p.descripcion LIKE ?)
        ORDER BY 
            CASE 
                WHEN p.codigo = ? THEN 1
                WHEN p.ean = ? THEN 2
                WHEN p.nombre LIKE ? THEN 3
                ELSE 4
            END,
            p.nombre ASC
        LIMIT 20";

$search_term = "%$q%";
$exact_term = $q;

$stmt = $mysqli->prepare($sql);
$stmt->bind_param(
    "sssssss", 
    $search_term,
    $search_term,
    $search_term,
    $search_term,
    $exact_term,
    $exact_term,
    $search_term
);
$stmt->execute();
$result = $stmt->get_result();

$productos = [];

while ($row = $result->fetch_assoc()) {
    $stock_status = 'normal';
    if ($row['stock'] == 0) {
        $stock_status = 'agotado';
    } elseif ($row['stock'] <= $row['stock_minimo']) {
        $stock_status = 'bajo';
    }
    
    $productos[] = [
        'id' => $row['id'],
        'codigo' => $row['codigo'],
        'ean' => $row['ean'],
        'nombre' => $row['nombre'],
        'descripcion' => $row['descripcion'],
        'precio_venta' => floatval($row['precio_venta']),
        'stock' => intval($row['stock']),
        'stock_minimo' => intval($row['stock_minimo']),
        'stock_status' => $stock_status,
        'aplica_iva' => intval($row['aplica_iva']),  /* ← NUEVO CAMPO */
        'categoria' => $row['categoria'],
        'marca' => $row['marca'],
        'unidad' => $row['unidad']
    ];
}

echo json_encode([
    'success' => true,
    'productos' => $productos,
    'total' => count($productos)
]);

$stmt->close();
$mysqli->close();
?>