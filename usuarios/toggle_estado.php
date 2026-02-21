<?php
/**
 * toggle_estado.php - Activar/Desactivar usuarios
 * Solo super_admin puede ejecutar esta acción
 */

require_once __DIR__ . '/../config.php';
session_start();

// ========== CONFIGURACIÓN INICIAL ==========
header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

// Solo super_admin puede cambiar estados
if ($_SESSION['user_rol'] != 'super_admin') {
    echo json_encode(['success' => false, 'message' => 'No tienes permisos para esta acción']);
    exit;
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Obtener datos
$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$nuevo_estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 0;

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'ID de usuario no válido']);
    exit;
}

try {
    // Verificar que el usuario existe y obtener su rol
    $stmt = $mysqli->prepare("SELECT id, usuario, rol FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        exit;
    }
    
    $usuario = $result->fetch_assoc();
    
    // ===== PROTECCIÓN: No permitir desactivar Super Admin =====
    if ($usuario['rol'] == 'super_admin') {
        echo json_encode([
            'success' => false, 
            'message' => 'No puedes desactivar un Super Administrador'
        ]);
        exit;
    }
    
    // Actualizar estado
    $update = $mysqli->prepare("UPDATE usuarios SET estado = ? WHERE id = ?");
    $update->bind_param("ii", $nuevo_estado, $user_id);
    
    if ($update->execute()) {
        $accion = $nuevo_estado == 1 ? 'activado' : 'desactivado';
        echo json_encode([
            'success' => true,
            'message' => "Usuario {$usuario['usuario']} {$accion} correctamente",
            'nuevo_estado' => $nuevo_estado
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar estado']);
    }
    
} catch (Exception $e) {
    error_log("Error en toggle_estado: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor']);
}
?>