<?php
/**
 * logout.php - Cierre de sesión seguro
 * Ferretería San José - Punto de Venta
 */

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si hay sesión activa
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Verificar método POST (seguridad)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard/dashboard.php");
    exit;
}

// Verificar token CSRF (protección extra)
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    // Registrar intento sospechoso
    error_log("Intento de logout sin CSRF válido - IP: " . $_SERVER['REMOTE_ADDR']);
    header("Location: dashboard/dashboard.php?error=csrf");
    exit;
}

// Registrar el logout en logs (opcional)
$usuario = $_SESSION['user_usuario'] ?? 'Desconocido';
error_log("Logout exitoso - Usuario: $usuario - IP: " . $_SERVER['REMOTE_ADDR']);

// Destruir todas las variables de sesión
$_SESSION = array();

// Destruir la cookie de sesión si existe
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Pequeña pausa de seguridad (evitar fuerza bruta)
usleep(500000); // 0.5 segundos

// Redirigir al login con mensaje
header("Location: index.php?logout=success");     // ✅ CORRECTO
exit;
?>