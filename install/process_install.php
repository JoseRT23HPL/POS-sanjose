<?php
// ==================== CONFIGURACIÓN DE SEGURIDAD ====================

// No mostrar errores en producción
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/install_errors.log');

error_reporting(E_ALL);

// Headers de seguridad
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// ==================== FUNCIONES DE SEGURIDAD ====================

/**
 * Responde con JSON y termina la ejecución
 */
function jsonResponse($status, $message, $data = []) {
    echo json_encode(array_merge(['status' => $status, 'message' => $message], $data));
    exit;
}

/**
 * Registra errores en archivo log
 */
function logError($message) {
    $logFile = __DIR__ . '/../logs/install_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'DESCONOCIDA';
    file_put_contents($logFile, "[$timestamp] [IP: $ip] $message\n", FILE_APPEND);
}

/**
 * Sanitiza inputs básicos
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// ==================== VERIFICACIONES INICIALES ====================

// Verificar si ya existe config.php (evitar reinstalación)
if (file_exists(__DIR__ . '/../config.php')) {
    logError("Intento de reinstalación detectado");
    jsonResponse("error", "El sistema ya está instalado. No puedes reinstalar.");
}

// Verificar método de petición
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    logError("Método no permitido: " . $_SERVER['REQUEST_METHOD']);
    jsonResponse("error", "Método no permitido");
}

// ==================== LEER Y SANITIZAR DATOS ====================

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    $data = $_POST;
}

// Sanitizar todos los inputs
$data = sanitizeInput($data);

// ==================== VALIDACIONES ESTRICTAS ====================

$errores = [];

// Validar campos obligatorios del Super Admin
if (empty($data['nombre'])) $errores[] = "El nombre es obligatorio";
if (empty($data['usuario'])) $errores[] = "El usuario es obligatorio";
if (empty($data['email'])) $errores[] = "El email es obligatorio";
if (empty($data['password'])) $errores[] = "La contraseña es obligatoria";

// Validar formato de email
if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El email no es válido";
}

// Validar contraseña segura
if (!empty($data['password'])) {
    $password = $data['password'];
    if (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = "La contraseña debe tener al menos una mayúscula";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = "La contraseña debe tener al menos una minúscula";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = "La contraseña debe tener al menos un número";
    }
}

// Validar empresa
if (empty($data['nombre_comercial'])) $errores[] = "El nombre comercial es obligatorio";
if (empty($data['razon_social'])) $errores[] = "La razón social es obligatoria";
if (empty($data['rfc'])) $errores[] = "El RFC es obligatorio";
if (empty($data['direccion'])) $errores[] = "La dirección es obligatoria";

// Validar RFC (formato básico)
if (!empty($data['rfc']) && !preg_match('/^[A-Z0-9&Ñ]{12,13}$/', strtoupper($data['rfc']))) {
    $errores[] = "El RFC no tiene un formato válido";
}

// Si hay errores, responder
if (count($errores) > 0) {
    logError("Errores de validación: " . implode(", ", $errores));
    jsonResponse("error", "Errores de validación", ["errores" => $errores]);
}

// ==================== CONEXIÓN SEGURA A MYSQL ====================

try {
    // Configurar MySQL para lanzar excepciones
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
    // Conectar sin seleccionar BD
    $conn = new mysqli("localhost", "root", "");
    
    if ($conn->connect_error) {
        throw new Exception("Error de conexión a MySQL");
    }
    
    // Crear BD con nombre seguro
    $dbname = "pos_ferreteria";
    $conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($dbname);
    
    // Verificar si ya hay tablas (evitar reinstalación)
    $result = $conn->query("SHOW TABLES LIKE 'usuarios'");
    if ($result->num_rows > 0) {
        $checkUsers = $conn->query("SELECT COUNT(*) as total FROM usuarios");
        $row = $checkUsers->fetch_assoc();
        if ($row['total'] > 0) {
            throw new Exception("Ya existe una instalación previa con datos");
        }
    }
    
    // ==================== CREAR TODAS LAS TABLAS ====================
    
    $conn->begin_transaction();
    

    // Tabla usuarios (VERSIÓN COMPLETA con teléfono)
    $conn->query("
    CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        usuario VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        telefono VARCHAR(20) NULL,
        rol ENUM('super_admin', 'admin', 'cajero') DEFAULT 'cajero',
        estado TINYINT DEFAULT 1,
        intentos_fallidos INT DEFAULT 0,
        bloqueado_hasta DATETIME NULL,
        ultimo_acceso DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_usuario (usuario),
        INDEX idx_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
    
    // Tabla productos (VERSIÓN OPTIMIZADA)
$conn->query("
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    ean VARCHAR(13) NOT NULL UNIQUE,
    ean_generado TINYINT DEFAULT 0,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    categoria_id INT,
    marca_id INT,
    unidad_id INT,
    precio_compra DECIMAL(10,2) DEFAULT 0.00,
    precio_venta DECIMAL(10,2) NOT NULL,
    precio_minimo DECIMAL(10,2) DEFAULT NULL,
    aplica_iva TINYINT DEFAULT 1,
    stock INT DEFAULT 0,
    stock_minimo INT DEFAULT 5,
    ubicacion VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo),
    INDEX idx_ean (ean),
    INDEX idx_nombre (nombre),
    INDEX idx_categoria (categoria_id),
    INDEX idx_marca (marca_id),
    INDEX idx_unidad (unidad_id),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE SET NULL,
    FOREIGN KEY (unidad_id) REFERENCES unidades(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
    
    // Tabla configuracion
    $conn->query("
    CREATE TABLE IF NOT EXISTS configuracion (
        id INT AUTO_INCREMENT PRIMARY KEY,
        clave VARCHAR(50) UNIQUE NOT NULL,
        valor TEXT,
        descripcion VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla categorias
    $conn->query("
    CREATE TABLE IF NOT EXISTS categorias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(150) UNIQUE NOT NULL,
        descripcion TEXT,
        activo TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_nombre (nombre)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla marcas
    $conn->query("
    CREATE TABLE IF NOT EXISTS marcas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(150) UNIQUE NOT NULL,
        descripcion TEXT,
        activo TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_nombre (nombre)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla unidades
    $conn->query("
    CREATE TABLE IF NOT EXISTS unidades (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(50) UNIQUE NOT NULL,
        abreviatura VARCHAR(10) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla clientes
    $conn->query("
    CREATE TABLE IF NOT EXISTS clientes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo VARCHAR(50) UNIQUE NULL,
        nombre VARCHAR(150) NOT NULL,
        telefono VARCHAR(30),
        email VARCHAR(100),
        direccion TEXT,
        rfc VARCHAR(50),
        credito_limite DECIMAL(10,2) DEFAULT 0,
        credito_disponible DECIMAL(10,2) DEFAULT 0,
        activo TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_nombre (nombre),
        INDEX idx_codigo (codigo)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla productos
    $conn->query("
    CREATE TABLE IF NOT EXISTS productos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo VARCHAR(50) UNIQUE NOT NULL,
        nombre VARCHAR(200) NOT NULL,
        descripcion TEXT,
        categoria_id INT,
        marca_id INT,
        unidad_id INT,
        precio_compra DECIMAL(10,2) DEFAULT 0,
        precio_venta DECIMAL(10,2) NOT NULL,
        stock INT DEFAULT 0,
        stock_minimo INT DEFAULT 5,
        stock_maximo INT NULL,
        ubicacion VARCHAR(100),
        activo TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
        FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE SET NULL,
        FOREIGN KEY (unidad_id) REFERENCES unidades(id) ON DELETE SET NULL,
        INDEX idx_codigo (codigo),
        INDEX idx_nombre (nombre),
        INDEX idx_categoria (categoria_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla ventas
    $conn->query("
    CREATE TABLE IF NOT EXISTS ventas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        folio VARCHAR(50) UNIQUE NOT NULL,
        usuario_id INT NOT NULL,
        cliente_id INT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        iva DECIMAL(10,2) NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        metodo_pago ENUM('efectivo', 'tarjeta', 'transferencia', 'credito') DEFAULT 'efectivo',
        estado ENUM('pendiente', 'completada', 'cancelada') DEFAULT 'completada',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
        FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
        INDEX idx_folio (folio),
        INDEX idx_fecha (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // Tabla venta_detalle
    $conn->query("
    CREATE TABLE IF NOT EXISTS venta_detalle (
        id INT AUTO_INCREMENT PRIMARY KEY,
        venta_id INT NOT NULL,
        producto_id INT NOT NULL,
        cantidad INT NOT NULL,
        precio_unitario DECIMAL(10,2) NOT NULL,
        descuento DECIMAL(10,2) DEFAULT 0,
        subtotal DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (venta_id) REFERENCES ventas(id) ON DELETE CASCADE,
        FOREIGN KEY (producto_id) REFERENCES productos(id),
        INDEX idx_venta (venta_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    // ==================== INSERTAR DATOS INICIALES ====================
    
    // Insertar empresa
    $stmt = $conn->prepare("INSERT INTO empresa (nombre_comercial, razon_social, rfc, telefono, direccion) VALUES (?, ?, ?, ?, ?)");
    $telefono = $data['telefono'] ?? '';
    $stmt->bind_param("sssss", 
        $data['nombre_comercial'], 
        $data['razon_social'], 
        strtoupper($data['rfc']), 
        $telefono, 
        $data['direccion']
    );
    $stmt->execute();
    $stmt->close();
    
    // Insertar configuraciones
    $configs = [
        ['formato_fecha', $data['formato_fecha'] ?? 'd/m/Y', 'Formato de fecha en el sistema'],
        ['moneda', $data['moneda'] ?? 'MXN', 'Moneda oficial'],
        ['zona_horaria', $data['zona_horaria'] ?? 'America/Mexico_City', 'Zona horaria del sistema'],
        ['iva_default', $data['iva'] ?? '16', 'IVA por defecto'],
        ['demo_data', $data['demo'] ?? '0', 'Cargar datos de demostración'],
        ['backup_auto', $data['backup'] ?? '0', 'Activar backups automáticos']
    ];
    
    $stmt = $conn->prepare("INSERT INTO configuracion (clave, valor, descripcion) VALUES (?, ?, ?)");
    foreach ($configs as $config) {
        $stmt->bind_param("sss", $config[0], $config[1], $config[2]);
        $stmt->execute();
    }
    $stmt->close();
    
    // Insertar unidades por defecto
    $unidades = [
        ['Pieza', 'pz'],
        ['Kilogramo', 'kg'],
        ['Gramo', 'g'],
        ['Litro', 'l'],
        ['Metro', 'm'],
        ['Caja', 'caja'],
        ['Paquete', 'pqt'],
        ['Docena', 'doc']
    ];
    
    $stmt = $conn->prepare("INSERT INTO unidades (nombre, abreviatura) VALUES (?, ?)");
    foreach ($unidades as $unidad) {
        $stmt->bind_param("ss", $unidad[0], $unidad[1]);
        $stmt->execute();
    }
    $stmt->close();
    
    // Insertar categorías por defecto
    $categorias = [
        'Herramientas Manuales',
        'Herramientas Eléctricas',
        'Materiales de Construcción',
        'Fontanería',
        'Electricidad',
        'Pinturas',
        'Ferretería General',
        'Seguridad Industrial'
    ];
    
    $stmt = $conn->prepare("INSERT INTO categorias (nombre) VALUES (?)");
    foreach ($categorias as $categoria) {
        $stmt->bind_param("s", $categoria);
        $stmt->execute();
    }
    $stmt->close();
    
    // Insertar marcas por defecto
    $marcas = [
        'Truper',
        'Pretul',
        'Stanley',
        'Black+Decker',
        'DeWalt',
        'Makita',
        'Bosch',
        'Urrea'
    ];
    
    $stmt = $conn->prepare("INSERT INTO marcas (nombre) VALUES (?)");
    foreach ($marcas as $marca) {
        $stmt->bind_param("s", $marca);
        $stmt->execute();
    }
    $stmt->close();
    
 
    // Insertar SUPER ADMIN con contraseña hasheada
    $password_hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
    $rol = 'super_admin';
    $estado = 1;
    $intentos = 0;
    $telefono = $data['telefono'] ?? ''; // <-- NUEVO

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, email, password, telefono, rol, estado, intentos_fallidos) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssii", 
        $data['nombre'], 
        $data['usuario'], 
        $data['email'], 
        $password_hash,
        $telefono, // <-- NUEVO
        $rol, 
        $estado,
        $intentos
    );
    $stmt->execute();
    $admin_id = $conn->insert_id;
    $stmt->close();
    
    // Si se seleccionó datos de demostración
    if (isset($data['demo']) && $data['demo'] == 1) {
        // Insertar algunos productos de demostración
        $productos_demo = [
            ['MARTILLO-001', 'Martillo de uña 16oz Truper', 120.50, 189.99, 10],
            ['DESTORN-001', 'Juego de destornilladores 6pzs Pretul', 85.00, 149.99, 15],
            ['PINZA-001', 'Pinza de corte 8" Stanley', 95.00, 179.99, 8],
            ['VARILLA-1/2', 'Aro de varilla 1/2" x 12m', 250.00, 389.99, 5],
            ['CEMENTO-001', 'Cemento Gris Tolteca 50kg', 180.00, 279.99, 20]
        ];
        
        $stmt = $conn->prepare("INSERT INTO productos (codigo, nombre, precio_compra, precio_venta, stock, categoria_id, marca_id, unidad_id) VALUES (?, ?, ?, ?, ?, 1, 1, 1)");
        foreach ($productos_demo as $producto) {
            $stmt->bind_param("ssddi", $producto[0], $producto[1], $producto[2], $producto[3], $producto[4]);
            $stmt->execute();
        }
        $stmt->close();
        
        // Insertar clientes demo
        $clientes_demo = [
            ['JUANP01', 'Juan Pérez', '5551234567', 'juan@email.com', 'Av Principal 123', 'JUPI830101'],
            ['MARIAG02', 'María García', '5559876543', 'maria@email.com', 'Calle Secundaria 456', 'MAGA850202'],
            ['CARLOSL03', 'Carlos López', '5554567890', 'carlos@email.com', 'Blvd Central 789', 'CALO870303']
        ];
        
        $stmt = $conn->prepare("INSERT INTO clientes (codigo, nombre, telefono, email, direccion, rfc) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($clientes_demo as $cliente) {
            $stmt->bind_param("ssssss", $cliente[0], $cliente[1], $cliente[2], $cliente[3], $cliente[4], $cliente[5]);
            $stmt->execute();
        }
        $stmt->close();
    }
    
    // Commit transacción
    $conn->commit();
    
    // ==================== CREAR ARCHIVO CONFIG.PHP SEGURO ====================
    
    $config_content = "<?php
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
define('BASE_URL', (isset(\$_SERVER['HTTPS']) ? 'https://' : 'http://') . \$_SERVER['HTTP_HOST'] . '/');
define('BASE_PATH', __DIR__ . '/');

// ==================== ZONA HORARIA ====================
date_default_timezone_set('" . ($data['zona_horaria'] ?? 'America/Mexico_City') . "');

// ==================== CONEXIÓN SEGURA ====================
try {
    \$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    \$mysqli->set_charset(DB_CHARSET);
    
    if (\$mysqli->connect_error) {
        throw new Exception('Error de conexión');
    }
} catch (Exception \$e) {
    die('Error: No se pudo conectar a la base de datos');
}

// ==================== FUNCIONES DE SEGURIDAD ====================
function escape(\$str) {
    global \$mysqli;
    return \$mysqli->real_escape_string(\$str);
}

function hashPassword(\$password) {
    return password_hash(\$password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
}
?>";
    
    // Guardar config.php con permisos seguros
    if (file_put_contents(__DIR__ . '/../config.php', $config_content)) {
        chmod(__DIR__ . '/../config.php', 0644);
    } else {
        throw new Exception("No se pudo crear el archivo de configuración");
    }
    
    // Crear archivo .htaccess para proteger archivos sensibles
    $htaccess_content = "# Proteger archivos sensibles
<FilesMatch \"^config\\.php$\">
    Order Allow,Deny
    Deny from all
</FilesMatch>

<FilesMatch \"^\\.(htaccess|htpasswd|ini|log|sh|sql|bak)$\">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Deshabilitar listado de directorios
Options -Indexes

# Seguridad de sesiones
php_value session.cookie_httponly 1
php_value session.use_only_cookies 1
php_value session.cookie_secure 1
php_value session.cookie_samesite \"Strict\"

# Headers de seguridad
<IfModule mod_headers.c>
    Header set X-Content-Type-Options \"nosniff\"
    Header set X-Frame-Options \"DENY\"
    Header set X-XSS-Protection \"1; mode=block\"
</IfModule>";
    
    file_put_contents(__DIR__ . '/../.htaccess', $htaccess_content);
    
    // Crear carpeta de logs si no existe
    if (!file_exists(__DIR__ . '/../logs')) {
        mkdir(__DIR__ . '/../logs', 0755, true);
        file_put_contents(__DIR__ . '/../logs/.htaccess', "Deny from all");
    }
    
    // Crear carpeta de uploads
    if (!file_exists(__DIR__ . '/../uploads')) {
        mkdir(__DIR__ . '/../uploads', 0755, true);
        mkdir(__DIR__ . '/../uploads/productos', 0755, true);
        mkdir(__DIR__ . '/../uploads/empresa', 0755, true);
    }
    
    // Registrar instalación exitosa
    logError("Instalación completada exitosamente - Admin ID: $admin_id");
    
    // ==================== RESPUESTA EXITOSA ====================
    jsonResponse("ok", "Instalación completada exitosamente", [
        "admin_id" => $admin_id,
        "empresa" => $data['nombre_comercial']
    ]);
    
} catch (mysqli_sql_exception $e) {
    // Error de MySQL
    if (isset($conn)) {
        $conn->rollback();
    }
    logError("Error SQL: " . $e->getMessage());
    jsonResponse("error", "Error en la base de datos. Por favor contacta al administrador.");
    
} catch (Exception $e) {
    // Error general
    if (isset($conn)) {
        $conn->rollback();
    }
    logError("Error general: " . $e->getMessage());
    jsonResponse("error", "Error durante la instalación. Por favor contacta al administrador.");
}
?>