<?php
/**
 * login.php - Procesador de login seguro
 * Ferretería San José - Punto de Venta
 */

// ==================== CONFIGURACIÓN INICIAL ====================
require_once 'config.php';
session_start();

// Headers de seguridad
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// ==================== VERIFICACIONES ====================

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard/dashboard.php");
    exit;
}

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// ==================== OBTENER Y LIMPIAR DATOS ====================

$usuario = trim($_POST['usuario'] ?? '');
$password = $_POST['password'] ?? '';

// Validar campos vacíos
if (empty($usuario) || empty($password)) {
    $_SESSION['error'] = "Todos los campos son obligatorios";
    header("Location: index.php");
    exit;
}

// Limitar longitud para evitar ataques
if (strlen($usuario) > 50 || strlen($password) > 255) {
    $_SESSION['error'] = "Datos inválidos";
    header("Location: index.php");
    exit;
}

// ==================== PROCESAR LOGIN ====================

try {
    // Verificar conexión a BD
    if (!isset($mysqli) || $mysqli->connect_error) {
        throw new Exception("Error de conexión a la base de datos");
    }
    
    // ===== 1. BUSCAR USUARIO =====
    $stmt = $mysqli->prepare("SELECT id, nombre, usuario, password, rol, estado, intentos_fallidos, bloqueado_hasta FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Usuario no existe
    if ($result->num_rows === 0) {
        // Registrar intento fallido (usuario no existe, pero no revelamos eso)
        error_log("Intento de login - Usuario no encontrado: " . $usuario . " - IP: " . $_SERVER['REMOTE_ADDR']);
        
        // Pequeña pausa para evitar fuerza bruta
        usleep(500000); // 0.5 segundos
        
        $_SESSION['error'] = "Usuario o contraseña incorrectos";
        header("Location: index.php");
        exit;
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // ===== 2. VERIFICAR SI EL USUARIO ESTÁ ACTIVO =====
    if ($user['estado'] != 1) {
        // Mensaje específico para usuarios inactivos
        $_SESSION['error'] = "⛔ Usuario inactivo. Tu cuenta ha sido desactivada. Contacta al administrador.";
        $_SESSION['error_type'] = 'inactivo'; // Opcional, para estilos
        header("Location: index.php");
        exit;
    }
    
    // ===== 3. VERIFICAR SI ESTÁ BLOQUEADO =====
    if ($user['bloqueado_hasta'] && strtotime($user['bloqueado_hasta']) > time()) {
        $tiempo_restante = strtotime($user['bloqueado_hasta']) - time();
        $minutos = ceil($tiempo_restante / 60);
        
        error_log("Intento de login - Usuario bloqueado: " . $usuario . " - IP: " . $_SERVER['REMOTE_ADDR']);
        
        $_SESSION['error'] = "Usuario bloqueado por $minutos minutos. Demasiados intentos fallidos.";
        header("Location: index.php");
        exit;
    }
    
    // ===== 4. VERIFICAR CONTRASEÑA =====
    if (password_verify($password, $user['password'])) {
        // ===== LOGIN EXITOSO =====
        
        // Regenerar ID de sesión (prevenir session fixation)
        session_regenerate_id(true);
        
        // Guardar datos del usuario en sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nombre'] = $user['nombre'];
        $_SESSION['user_usuario'] = $user['usuario'];
        $_SESSION['user_rol'] = $user['rol'];
        $_SESSION['login_time'] = time();
        
        // Resetear intentos fallidos y actualizar último acceso
        $updateStmt = $mysqli->prepare("UPDATE usuarios SET intentos_fallidos = 0, ultimo_acceso = NOW() WHERE id = ?");
        $updateStmt->bind_param("i", $user['id']);
        $updateStmt->execute();
        $updateStmt->close();
        
        // Registrar login exitoso
        error_log("Login exitoso - Usuario: " . $usuario . " - Rol: " . $user['rol'] . " - IP: " . $_SERVER['REMOTE_ADDR']);
        
        // Redirigir al dashboard
        header("Location: dashboard/dashboard.php");
        exit;
        
    } else {
        // ===== CONTRASEÑA INCORRECTA =====
        
        // Incrementar contador de intentos fallidos
        $intentos = $user['intentos_fallidos'] + 1;
        
        // Determinar si debe bloquearse
        if ($intentos >= 5) {
            // Bloquear por 15 minutos
            $bloqueado_hasta = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            
            $updateStmt = $mysqli->prepare("UPDATE usuarios SET intentos_fallidos = ?, bloqueado_hasta = ? WHERE id = ?");
            $updateStmt->bind_param("isi", $intentos, $bloqueado_hasta, $user['id']);
            
            error_log("Usuario bloqueado por 15 min - Usuario: " . $usuario . " - IP: " . $_SERVER['REMOTE_ADDR']);
            
        } else {
            // Solo actualizar intentos fallidos
            $updateStmt = $mysqli->prepare("UPDATE usuarios SET intentos_fallidos = ? WHERE id = ?");
            $updateStmt->bind_param("ii", $intentos, $user['id']);
            
            error_log("Intento fallido " . $intentos . "/5 - Usuario: " . $usuario . " - IP: " . $_SERVER['REMOTE_ADDR']);
        }
        
        $updateStmt->execute();
        $updateStmt->close();
        
        // Pequeña pausa para evitar fuerza bruta
        usleep(500000); // 0.5 segundos
        
        // Mensaje genérico (no revelamos si el usuario existe o no)
        $_SESSION['error'] = "Usuario o contraseña incorrectos";
        header("Location: index.php");
        exit;
    }
    
} catch (Exception $e) {
    // MOSTRAR ERROR REAL (SOLO PARA DEPURAR)
    die("ERROR DETECTADO: " . $e->getMessage());
}
?>