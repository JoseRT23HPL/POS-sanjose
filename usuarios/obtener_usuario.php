<?php
require_once __DIR__ . '/../config.php';
session_start();

header('Content-Type: application/json');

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
    $stmt = $mysqli->prepare("
        SELECT 
            id, nombre, usuario, email, telefono, rol, estado,
            DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as created_at,
            DATE_FORMAT(ultimo_acceso, '%d/%m/%Y %H:%i') as ultimo_acceso,
            intentos_fallidos,
            DATE_FORMAT(bloqueado_hasta, '%d/%m/%Y %H:%i') as bloqueado_hasta
        FROM usuarios 
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        exit;
    }
    
    $user = $result->fetch_assoc();
    
    $rol_texto = match($user['rol']) {
        'super_admin' => 'Super Admin',
        'admin' => 'Administrador',
        'cajero' => 'Cajero',
        default => 'Desconocido'
    };
    
    $user['rol_texto'] = $rol_texto;
    $user['success'] = true;
    
    echo json_encode($user);
    
} catch (Exception $e) {
    error_log("Error en obtener_usuario: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor']);
}
?>