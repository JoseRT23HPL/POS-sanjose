<?php
// ==================== INICIO DE SESIÓN Y SEGURIDAD ====================

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si hay sesión activa (protege todas las páginas que usan este header)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Generar token CSRF si no existe (para formularios seguros)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Variables del usuario para usar en el header
$user_nombre = $_SESSION['user_nombre'] ?? 'Administrador';
$user_usuario = $_SESSION['user_usuario'] ?? 'admin';
$user_rol = $_SESSION['user_rol'] ?? 'Admin';

// Capitalizar el rol para mostrarlo bonito
$rol_display = match($user_rol) {
    'super_admin' => 'Super Administrador',
    'admin' => 'Administrador',
    'cajero' => 'Cajero',
    default => ucfirst($user_rol)
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - POS Ferretería San José</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <link rel="stylesheet" href="../assets/css/00-variables.css">
    <link rel="stylesheet" href="../assets/css/layout/header.css">
    <link rel="stylesheet" href="../assets/css/layout/sidebar.css">
    <link rel="stylesheet" href="../assets/css/components/buttons.css">
    <link rel="stylesheet" href="../assets/css/components/tables.css">
    <link rel="stylesheet" href="../assets/css/components/search.css">
    
    <head>
    <!-- ... Bootstrap, Font Awesome, Animate ... -->
    
    <!-- ===== NUEVO SISTEMA ===== -->
    <link rel="stylesheet" href="../assets/css/00-variables.css">
    <link rel="stylesheet" href="../assets/css/layout/header.css">
    <link rel="stylesheet" href="../assets/css/layout/sidebar.css">
    <link rel="stylesheet" href="../assets/css/components/buttons.css">
    <link rel="stylesheet" href="../assets/css/components/tables.css">
    <link rel="stylesheet" href="../assets/css/components/search.css">
    
    <!-- ===== CSS ANTIGUOS (COMENTADOS POR AHORA) ===== -->
    <!-- <link rel="stylesheet" href="../assets/css/header.css"> -->
    <!-- <link rel="stylesheet" href="../assets/css/sidebar.css"> -->
    <link rel="stylesheet" href="../assets/css/pages/dashboard/dashboard.css">
    <!-- <link rel="stylesheet" href="../assets/css/modal.css"> -->
    <link rel="stylesheet" href="../assets/css/pages/usuarios/lista_usuarios.css">
    <link rel="stylesheet" href="../assets/css/pages/usuarios/crear_usuario.css"> 
    <link rel="stylesheet" href="../assets/css/pages/productos/productos.css">
    <link rel="stylesheet" href="../assets/css/pages/productos/crear_producto.css">      
    <link rel="stylesheet" href="../assets/css/pages/ventas/ventas.css">
</head>
</head>
<body>
   
    <!-- El sidebar se incluirá directamente en cada página -->
    <?php include 'sidebar.php'; ?>
    
    <!-- Contenedor principal -->
    <main class="main-content" id="mainContent">
        
        <!-- HEADER PRINCIPAL -->
        <header class="main-header">
    <div class="header-left">
        <div class="header-content">
            <h2>
                <i class="<?php echo $page_icon ?? 'fas fa-tachometer-alt'; ?> me-2"></i>
                <?php echo $page_title ?? 'Dashboard'; ?>
            </h2>
            <p class="header-subtitle">
                <?php echo $page_subtitle ?? 'Bienvenido al panel de control'; ?>
            </p>
        </div>
    </div>
    
    <div class="header-actions">
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="user-details">
                <h4><?php echo htmlspecialchars($_SESSION['user_nombre'] ?? 'Administrador'); ?></h4>
                <p><?php 
                    $rol = $_SESSION['user_rol'] ?? 'admin';
                    echo $rol == 'super_admin' ? 'Super Administrador' : ($rol == 'admin' ? 'Administrador' : 'Cajero');
                ?></p>
            </div>
        </div>
        
        <div class="connection-status">
            <i class="fas fa-wifi"></i>
            <span>Conectado</span>
            <small class="ms-2 text-muted"><?php echo date('H:i'); ?></small>
        </div>
    </div>
</header>
        
        <!-- El contenido específico de cada página irá después de este header -->