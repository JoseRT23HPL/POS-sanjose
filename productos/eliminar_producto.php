<?php
/**
 * eliminar_producto.php - Elimina un producto
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
session_start();

// ========== VERIFICACIONES DE SEGURIDAD ==========
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

if (!in_array($_SESSION['user_rol'], ['super_admin', 'admin'])) {
    echo json_encode(['success' => false, 'message' => 'No tienes permisos para eliminar productos']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID de producto no válido']);
    exit;
}

try {
    // Verificar que el producto existe
    $check = $mysqli->prepare("SELECT id, nombre FROM productos WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        exit;
    }
    
    $producto = $result->fetch_assoc();
    
    // Eliminar el producto
    $stmt = $mysqli->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    echo json_encode([
        'success' => true,
        'message' => "Producto '{$producto['nombre']}' eliminado correctamente"
    ]);
    
} catch (Exception $e) {
    error_log("Error al eliminar producto: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error al eliminar el producto']);
}
?>