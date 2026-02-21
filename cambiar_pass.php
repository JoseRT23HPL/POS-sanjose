<?php
require_once 'config.php';

$usuario = 'admin'; // Cambia por tu usuario
$nueva_password = 'admin123'; // Cambia por la que quieras

$hash = password_hash($nueva_password, PASSWORD_BCRYPT, ['cost' => 12]);

$stmt = $mysqli->prepare("UPDATE usuarios SET password = ? WHERE usuario = ?");
$stmt->bind_param("ss", $hash, $usuario);

if ($stmt->execute()) {
    echo "✅ Contraseña actualizada para: $usuario<br>";
    echo "Nuevo hash: $hash";
} else {
    echo "❌ Error: " . $mysqli->error;
}
?>