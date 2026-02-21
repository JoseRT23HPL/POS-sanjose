<?php
/**
 * cambiar_estado_masivo.php - Activar/Desactivar múltiples usuarios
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

// ========== OBTENER DATOS ==========
$ids = isset($_POST['ids']) ? $_POST['ids'] : '';
$nuevo_estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 0;

if (empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'No hay usuarios seleccionados']);
    exit;
}

// Convertir string "1,2,3" a array
$id_array = array_map('intval', explode(',', $ids));
$id_array = array_filter($id_array);

if (empty($id_array)) {
    echo json_encode(['success' => false, 'message' => 'IDs no válidos']);
    exit;
}

// ========== PROCESAR CAMBIO DE ESTADO ==========
try {
    // Verificar que no se intenten modificar super_admins
    $placeholders = implode(',', array_fill(0, count($id_array), '?'));
    $types = str_repeat('i', count($id_array));
    
    $check = $mysqli->prepare("SELECT id, usuario, rol FROM usuarios WHERE id IN ($placeholders)");
    $check->bind_param($types, ...$id_array);
    $check->execute();
    $result = $check->get_result();
    
    $super_admins = [];
    $ids_validos = [];
    $mi_id = $_SESSION['user_id'];
    
    while ($row = $result->fetch_assoc()) {
        if ($row['rol'] == 'super_admin') {
            $super_admins[] = $row['usuario'];
        } else {
            $ids_validos[] = $row['id'];
        }
    }
    
    if (!empty($super_admins)) {
        echo json_encode([
            'success' => false, 
            'message' => 'No se pueden modificar Super Administradores: ' . implode(', ', $super_admins)
        ]);
        exit;
    }
    
    if (empty($ids_validos)) {
        echo json_encode(['success' => false, 'message' => 'No hay usuarios válidos para modificar']);
        exit;
    }
    
    // Actualizar estado
    $placeholders = implode(',', array_fill(0, count($ids_validos), '?'));
    $types = str_repeat('i', count($ids_validos) + 1); // +1 para el nuevo_estado
    
    $update = $mysqli->prepare("UPDATE usuarios SET estado = ? WHERE id IN ($placeholders)");
    
    // Crear array de parámetros: [nuevo_estado, id1, id2, id3...]
    $params = array_merge([$nuevo_estado], $ids_validos);
    
    // Construir string de tipos: i + (tantos i como ids)
    $bind_types = 'i' . str_repeat('i', count($ids_validos));
    
    $update->bind_param($bind_types, ...$params);
    $update->execute();
    
    $actualizados = $update->affected_rows;
    
    $accion = $nuevo_estado == 1 ? 'activados' : 'desactivados';
    
    echo json_encode([
        'success' => true,
        'message' => "$actualizados usuario(s) $accion correctamente",
        'actualizados' => $actualizados
    ]);
    
} catch (Exception $e) {
    error_log("Error en cambiar_estado_masivo: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error en el servidor']);
}
?>