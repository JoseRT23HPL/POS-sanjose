<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
session_start();

// ========== VERIFICACIONES BÁSICAS ==========
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
    exit;
}

if ($_SESSION['user_rol'] != 'super_admin') {
    echo json_encode(['success' => false, 'message' => 'No tienes permisos']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// ========== OBTENER DATOS ==========
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nombre = trim($_POST['nombre'] ?? '');
$usuario = trim($_POST['usuario'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmar = $_POST['confirmar_password'] ?? '';
$rol = $_POST['rol'] ?? '';
$estado = isset($_POST['estado']) ? (int)$_POST['estado'] : 1;
$telefono = trim($_POST['telefono'] ?? '');
$cambiar_password = isset($_POST['cambiar_password']) && $_POST['cambiar_password'] == '1';

// ========== VALIDACIONES RÁPIDAS ==========
if (empty($nombre) || empty($usuario) || empty($email) || empty($rol)) {
    echo json_encode(['success' => false, 'message' => 'Faltan campos obligatorios']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email inválido']);
    exit;
}

try {
    if ($id > 0) {
        // ===== EDICIÓN =====
        
        // Verificar que el usuario existe
        $check = $mysqli->prepare("SELECT rol FROM usuarios WHERE id = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Usuario no existe']);
            exit;
        }
        
        if ($cambiar_password && !empty($password)) {
            if ($password !== $confirmar) {
                echo json_encode(['success' => false, 'message' => 'Contraseñas no coinciden']);
                exit;
            }
            if (strlen($password) < 8) {
                echo json_encode(['success' => false, 'message' => 'Contraseña muy corta']);
                exit;
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $mysqli->prepare("UPDATE usuarios SET nombre=?, usuario=?, email=?, password=?, rol=?, estado=?, telefono=? WHERE id=?");
            $stmt->bind_param("sssssisi", $nombre, $usuario, $email, $hash, $rol, $estado, $telefono, $id);
        } else {
            $stmt = $mysqli->prepare("UPDATE usuarios SET nombre=?, usuario=?, email=?, rol=?, estado=?, telefono=? WHERE id=?");
            $stmt->bind_param("ssssisi", $nombre, $usuario, $email, $rol, $estado, $telefono, $id);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Error SQL: " . $stmt->error);
        }
        
        echo json_encode(['success' => true, 'message' => 'Usuario actualizado', 'redirect' => 'lista_usuarios.php']);
        
    } else {
        // ===== CREACIÓN =====
        
        if (empty($password) || $password !== $confirmar) {
            echo json_encode(['success' => false, 'message' => 'Contraseñas no válidas']);
            exit;
        }
        
        if (strlen($password) < 8) {
            echo json_encode(['success' => false, 'message' => 'Contraseña debe tener 8+ caracteres']);
            exit;
        }
        
        // Verificar duplicados
        $check = $mysqli->prepare("SELECT id FROM usuarios WHERE usuario = ? OR email = ?");
        $check->bind_param("ss", $usuario, $email);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Usuario o email ya existe']);
            exit;
        }
        
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare("INSERT INTO usuarios (nombre, usuario, email, password, telefono, rol, estado, intentos_fallidos) VALUES (?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("ssssssi", $nombre, $usuario, $email, $hash, $telefono, $rol, $estado);
        
        if (!$stmt->execute()) {
            throw new Exception("Error SQL: " . $stmt->error);
        }
        
        echo json_encode(['success' => true, 'message' => 'Usuario creado', 'redirect' => 'lista_usuarios.php']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'ERROR: ' . $e->getMessage()]);
}
?>