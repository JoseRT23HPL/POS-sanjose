<?php
/**
 * Archivo de configuración - Generado automáticamente
 * NO MODIFICAR DIRECTAMENTE
 */

// ==================== BASE DE DATOS ====================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pos_ferreteria');
define('DB_CHARSET', 'utf8mb4');

// ==================== SEGURIDAD ====================
define('BCRYPT_COST', 12);
define('SESSION_NAME', 'FERRETERIA_POS_' . md5(__DIR__));

// ==================== RUTAS ====================
define('BASE_URL', (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/');
define('BASE_PATH', __DIR__ . '/');

// ==================== ZONA HORARIA ====================
date_default_timezone_set('America/Mexico_City');

// ==================== CONEXIÓN SEGURA ====================
try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $mysqli->set_charset(DB_CHARSET);
    
    if ($mysqli->connect_error) {
        throw new Exception('Error de conexión');
    }
} catch (Exception $e) {
    die('Error: No se pudo conectar a la base de datos');
}

// ==================== FUNCIONES DE SEGURIDAD ====================
function escape($str) {
    global $mysqli;
    return $mysqli->real_escape_string($str);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
}
?>