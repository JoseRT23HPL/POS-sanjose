<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config.php';

echo "<h1>🔍 DIAGNÓSTICO TOTAL DE USUARIOS</h1>";

// 1. Verificar conexión
echo "<h2>1. Estado de la conexión:</h2>";
if ($mysqli) {
    echo "✅ Conexión exitosa a la base de datos<br>";
    echo "Base de datos: " . $mysqli->query("SELECT DATABASE()")->fetch_row()[0] . "<br>";
} else {
    echo "❌ Error de conexión<br>";
}

// 2. Verificar que la tabla existe
echo "<h2>2. Verificando tabla 'usuarios':</h2>";
$tablas = $mysqli->query("SHOW TABLES LIKE 'usuarios'");
if ($tablas->num_rows > 0) {
    echo "✅ La tabla 'usuarios' existe<br>";
} else {
    echo "❌ La tabla 'usuarios' NO existe<br>";
}

// 3. Mostrar TODOS los usuarios sin filtros
echo "<h2>3. TODOS los usuarios en la tabla:</h2>";
$result = $mysqli->query("SELECT id, nombre, usuario, rol, estado FROM usuarios");

if ($result) {
    echo "Total de usuarios encontrados: " . $result->num_rows . "<br>";
    
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Estado</th></tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
            echo "<td>" . htmlspecialchars($row['usuario']) . "</td>";
            echo "<td>" . $row['rol'] . "</td>";
            echo "<td>" . $row['estado'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ No hay usuarios en la tabla<br>";
    }
} else {
    echo "❌ Error en consulta: " . $mysqli->error . "<br>";
}

// 4. Consulta SQL que se está usando
echo "<h2>4. Consulta SQL que debería funcionar:</h2>";
$sql = "SELECT id, nombre, usuario, email, rol, estado, created_at, ultimo_acceso FROM usuarios";
echo "<pre>" . $sql . "</pre>";

// Ejecutarla
$test = $mysqli->query($sql);
if ($test) {
    echo "✅ Consulta ejecutada correctamente<br>";
    echo "Resultados: " . $test->num_rows . "<br>";
} else {
    echo "❌ Error: " . $mysqli->error . "<br>";
}

echo "<h2>5. Recomendación:</h2>";
if ($result && $result->num_rows == 0) {
    echo "<p style='color:red;'>⚠️ No hay usuarios en la base de datos. Debes insertar al menos uno.</p>";
    echo "<p>Ejecuta este SQL en phpMyAdmin:</p>";
    echo "<pre style='background:#f4f4f4; padding:10px;'>";
    echo "INSERT INTO usuarios (nombre, usuario, email, password, rol, estado) VALUES 
    ('Administrador', 'admin', 'admin@ferreteria.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'super_admin', 1);";
    echo "</pre>";
}
?>