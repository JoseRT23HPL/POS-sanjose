<?php
// check_install.php
session_start();

// Verificar si ya existe config.php
if (!file_exists('../config.php')) {
    header("Location: install.php");
    exit();
}

// Cargar configuración
require_once '../config.php';

// Verificar conexión a BD
try {
    // Usar la conexión de config.php o crear una nueva
    if (!isset($mysqli)) {
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    }
    
    // Verificar si existe la tabla usuarios
    $result = $mysqli->query("SHOW TABLES LIKE 'usuarios'");
    
    if ($result->num_rows == 0) {
        // No hay tablas, redirigir a instalador
        header("Location: install.php");
        exit();
    }
    
    // Verificar si hay usuarios
    $result = $mysqli->query("SELECT COUNT(*) as total FROM usuarios");
    $row = $result->fetch_assoc();
    
    if ($row['total'] == 0) {
        // No hay usuarios, redirigir a instalador
        header("Location: install.php");
        exit();
    }
    
    // Todo está bien, redirigir al login
    header("Location: ../index.php");
    exit();
    
} catch (Exception $e) {
    // Error en BD, redirigir a instalador
    header("Location: install.php");
    exit();
}
?>