<?php
// includes/auth.php - Funciones de autenticación

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../index.php");
        exit;
    }
}

function requireRole($role) {
    if ($_SESSION['user_rol'] !== $role) {
        header("Location: ../dashboard.php?error=acceso");
        exit;
    }
}

function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit;
}
?>