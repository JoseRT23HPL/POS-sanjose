<?php
/**
 * eliminar_masivo.php - Eliminar múltiples usuarios seleccionados
 */

require_once __DIR__ . '/../config.php';
session_start();

header('Content-Type: application/json');

// ========== VERIFICACIONES DE SEGURIDAD ==========
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

if ($_SESSION['user_rol'] != 'super_admin') {
    echo json_encode(['success' => false, 'message' => 'No tienes permisos para esta acción']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// ========== OBTENER IDs SELECCIONADOS ==========
$ids = isset($_POST['ids']) ? $_POST['ids'] : '';

if (empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'No hay usuarios seleccionados']);
    exit;
}

// Convertir string "1,2,3" a array
$id_array = array_map('intval', explode(',', $ids));
$id_array = array_filter($id_array); // Eliminar vacíos

if (empty($id_array)) {
    echo json_encode(['success' => false, 'message' => 'IDs no válidos']);
    exit;
}

// ========== PROCESAR ELIMINACIÓN ==========
try {
    // Verificar que no se intente eliminar super_admins
    $placeholders = implode(',', array_fill(0, count($id_array), '?'));
    $types = str_repeat('i', count($id_array));
    
    $check = $mysqli->prepare("SELECT id, usuario, rol FROM usuarios WHERE id IN ($placeholders)");
    $check->bind_param($types, ...$id_array);
    $check->execute();
    $result = $check->get_result();
    
    $super_admins = [];
    $usuarios_a_eliminar = [];
    $mi_id = $_SESSION['user_id'];
    
    while ($row = $result->fetch_assoc()) {
        if ($row['rol'] == 'super_admin') {
            $super_admins[] = $row['usuario'];
        } elseif ($row['id'] == $mi_id) {
            echo json_encode(['success' => false, 'message' => 'No puedes eliminarte a ti mismo']);
            exit;
        } else {
            $usuarios_a_eliminar[] = $row['id'];
        }
    }
    
    if (!empty($super_admins)) {
        echo json_encode([
            'success' => false, 
            'message' => 'No se pueden eliminar Super Administradores: ' . implode(', ', $super_admins)
        ]);
        exit;
    }
    
    if (empty($usuarios_a_eliminar)) {
        echo json_encode(['success' => false, 'message' => 'No hay usuarios válidos para eliminar']);
        exit;
    }
    
    // Eliminar usuarios (con transacción)
    $mysqli->begin_transaction();
    
    $placeholders = implode(',', array_fill(0, count($usuarios_a_eliminar), '?'));
    $types = str_repeat('i', count($usuarios_a_eliminar));
    
    // Primero eliminar registros relacionados (ventas, etc.) si existen
    // Esto depende de tu estructura de BD
    
    // Eliminar usuarios
    $delete = $mysqli->prepare("DELETE FROM usuarios WHERE id IN ($placeholders)");
    $delete->bind_param($types, ...$usuarios_a_eliminar);
    $delete->execute();
    
    $eliminados = $delete->affected_rows;
    
    $mysqli->commit();
    
    echo json_encode([
        'success' => true,
        'message' => "$eliminados usuario(s) eliminado(s) correctamente",
        'eliminados' => $eliminados
    ]);
    
} catch (Exception $e) {
    $mysqli->rollback();
    error_log("Error en eliminar_masivo: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor']);
}
?>