<?php
/**
 * procesar_venta.php - Guarda la venta en la base de datos
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
session_start();

// ========== FUNCIONES DE RESPUESTA ==========
function jsonResponse($success, $message, $data = []) {
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

// ========== VERIFICACIONES DE SEGURIDAD ==========
if (!isset($_SESSION['user_id'])) {
    jsonResponse(false, 'No has iniciado sesión');
}

// ========== OBTENER DATOS DEL POST ==========
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    jsonResponse(false, 'Datos no válidos');
}

$cliente_id = isset($input['cliente_id']) ? (int)$input['cliente_id'] : null;
$metodo_pago = $input['metodo_pago'] ?? 'efectivo';
$productos = $input['productos'] ?? [];
$subtotal = $input['subtotal'] ?? 0;
$iva = $input['iva'] ?? 0;
$total = $input['total'] ?? 0;

// ========== VALIDACIONES ==========
if (empty($productos)) {
    jsonResponse(false, 'El carrito está vacío');
}

if ($total <= 0) {
    jsonResponse(false, 'El total debe ser mayor a 0');
}

// ========== GENERAR FOLIO ÚNICO ==========
$fecha = date('Ymd');
$folio = 'V' . $fecha . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

// Verificar que el folio no exista
$check = $mysqli->query("SELECT id FROM ventas WHERE folio = '$folio'");
while ($check->num_rows > 0) {
    $folio = 'V' . $fecha . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    $check = $mysqli->query("SELECT id FROM ventas WHERE folio = '$folio'");
}

// ========== INICIAR TRANSACCIÓN ==========
$mysqli->begin_transaction();

try {
    // ===== 1. INSERTAR VENTA =====
    $stmt = $mysqli->prepare("
        INSERT INTO ventas (
            folio, usuario_id, cliente_id, subtotal, iva, total, metodo_pago, estado
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'completada')
    ");
    
    $stmt->bind_param(
        "siiddds",
        $folio,
        $_SESSION['user_id'],
        $cliente_id,
        $subtotal,
        $iva,
        $total,
        $metodo_pago
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Error al guardar la venta: " . $stmt->error);
    }
    
    $venta_id = $stmt->insert_id;
    $stmt->close();
    
    // ===== 2. INSERTAR DETALLE DE VENTAS Y ACTUALIZAR STOCK =====
    foreach ($productos as $item) {
        $producto_id = $item['id'];
        $cantidad = $item['cantidad'];
        $precio = $item['precio'];
        $subtotal_item = $precio * $cantidad;
        $descuento = $item['descuento'] ?? 0;
        
        // Insertar detalle
        $stmt = $mysqli->prepare("
            INSERT INTO venta_detalle (
                venta_id, producto_id, cantidad, precio_unitario, descuento, subtotal
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param(
            "iiiddd",
            $venta_id,
            $producto_id,
            $cantidad,
            $precio,
            $descuento,
            $subtotal_item
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Error al guardar detalle: " . $stmt->error);
        }
        
        // Actualizar stock
        $update = $mysqli->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $update->bind_param("ii", $cantidad, $producto_id);
        
        if (!$update->execute()) {
            throw new Exception("Error al actualizar stock: " . $update->error);
        }
        
        $update->close();
    }
    
    // ===== 3. CONFIRMAR TRANSACCIÓN =====
    $mysqli->commit();
    
    // ===== 4. RESPUESTA EXITOSA =====
    jsonResponse(true, 'Venta registrada correctamente', [
    'venta_id' => $venta_id,
    'folio' => $folio,
    'redirect' => 'ticket_termico.php?id=' . $venta_id  // ← CAMBIO AQUÍ
]);
    
} catch (Exception $e) {
    // Revertir cambios en caso de error
    $mysqli->rollback();
    error_log("Error en venta: " . $e->getMessage());
    jsonResponse(false, "Error al procesar la venta: " . $e->getMessage());
}
?>