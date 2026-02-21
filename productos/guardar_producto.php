<?php
/**
 * guardar_producto.php - Procesador para crear/editar productos
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
session_start();

// ========== FUNCIONES DE RESPUESTA ==========
function jsonResponse($success, $message, $redirect = null) {
    $response = ['success' => $success, 'message' => $message];
    if ($redirect) $response['redirect'] = $redirect;
    echo json_encode($response);
    exit;
}

// ========== VERIFICACIONES DE SEGURIDAD ==========
if (!isset($_SESSION['user_id'])) {
    jsonResponse(false, 'No has iniciado sesión');
}

if (!in_array($_SESSION['user_rol'], ['super_admin', 'admin'])) {
    jsonResponse(false, 'No tienes permisos para gestionar productos');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Método no permitido');
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    jsonResponse(false, 'Error de seguridad. Intente nuevamente.');
}

// ========== OBTENER DATOS ==========
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$codigo = trim($_POST['codigo'] ?? '');
$ean = trim($_POST['ean'] ?? '');
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$categoria_id = isset($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : 0;
$marca_id = isset($_POST['marca_id']) ? (int)$_POST['marca_id'] : 0;
$unidad_id = isset($_POST['unidad_id']) ? (int)$_POST['unidad_id'] : 0;
$precio_compra = isset($_POST['precio_compra']) ? (float)$_POST['precio_compra'] : 0;
$precio_venta = isset($_POST['precio_venta']) ? (float)$_POST['precio_venta'] : 0;
$precio_minimo = isset($_POST['precio_minimo']) ? (float)$_POST['precio_minimo'] : null;
$aplica_iva = isset($_POST['aplica_iva']) ? 1 : 0;
$stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 0;
$stock_minimo = isset($_POST['stock_minimo']) ? (int)$_POST['stock_minimo'] : 5;
$ubicacion = trim($_POST['ubicacion'] ?? '');

$modo_edicion = $id > 0;

// ========== VALIDACIONES ==========
$errores = [];

// Campos obligatorios
if (empty($ean)) $errores[] = "El código de barras EAN es obligatorio";
if (empty($nombre)) $errores[] = "El nombre del producto es obligatorio";
if ($precio_venta <= 0) $errores[] = "El precio de venta debe ser mayor a 0";
if ($stock < 0) $errores[] = "El stock no puede ser negativo";
if ($stock_minimo < 0) $errores[] = "El stock mínimo no puede ser negativo";

// Validar que el precio mínimo no sea mayor al precio de venta
if ($precio_minimo !== null && $precio_minimo > 0 && $precio_minimo > $precio_venta) {
    $errores[] = "El precio mínimo no puede ser mayor al precio de venta";
}

// Validar EAN (acepta 8 dígitos EAN-8 o 13 dígitos EAN-13)
if (!empty($ean) && !preg_match('/^[0-9]{8}$|^[0-9]{13}$/', $ean) && strpos($ean, 'NA') !== 0) {
    $errores[] = "El EAN debe ser de 8 dígitos (EAN-8), 13 dígitos (EAN-13) o comenzar con NA si es generado";
}

// Validar código único (si se proporcionó)
if (!empty($codigo)) {
    $check_sql = "SELECT id FROM productos WHERE codigo = ?";
    $check_params = [$codigo];
    $check_types = "s";

    if ($modo_edicion) {
        $check_sql .= " AND id != ?";
        $check_params[] = $id;
        $check_types .= "i";
    }

    $check = $mysqli->prepare($check_sql);
    $check->bind_param($check_types, ...$check_params);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $errores[] = "Ya existe un producto con ese código SKU";
    }
}

// Validar EAN único
if (!empty($ean)) {
    $check_sql = "SELECT id FROM productos WHERE ean = ?";
    $check_params = [$ean];
    $check_types = "s";

    if ($modo_edicion) {
        $check_sql .= " AND id != ?";
        $check_params[] = $id;
        $check_types .= "i";
    }

    $check = $mysqli->prepare($check_sql);
    $check->bind_param($check_types, ...$check_params);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $errores[] = "Ya existe un producto con ese código EAN";
    }
}

if (!empty($errores)) {
    jsonResponse(false, implode("\n", $errores));
}

// ========== PROCESAR EN BASE DE DATOS ==========
try {
    // ===== SI EL CÓDIGO ESTÁ VACÍO, GENERARLO AUTOMÁTICAMENTE =====
    if (empty($codigo)) {
        // Obtener prefijos de categoría y marca
        $cat_prefijo = 'GEN';
        $mar_prefijo = 'GEN';
        
        if ($categoria_id > 0) {
            $res = $mysqli->query("SELECT UPPER(LEFT(nombre, 4)) as prefijo FROM categorias WHERE id = $categoria_id");
            if ($res && $res->num_rows > 0) {
                $cat_prefijo = $res->fetch_assoc()['prefijo'];
            }
        }
        
        if ($marca_id > 0) {
            $res = $mysqli->query("SELECT UPPER(LEFT(nombre, 5)) as prefijo FROM marcas WHERE id = $marca_id");
            if ($res && $res->num_rows > 0) {
                $mar_prefijo = $res->fetch_assoc()['prefijo'];
            }
        }
        
        // Buscar el último correlativo
        $patron = $cat_prefijo . '-' . $mar_prefijo . '-%';
        $res = $mysqli->prepare("SELECT COUNT(*) as total FROM productos WHERE codigo LIKE ?");
        $res->bind_param("s", $patron);
        $res->execute();
        $result = $res->get_result();
        $row = $result->fetch_assoc();
        $correlativo = str_pad($row['total'] + 1, 3, '0', STR_PAD_LEFT);
        
        $codigo = $cat_prefijo . '-' . $mar_prefijo . '-' . $correlativo;
    }

    if ($modo_edicion) {
        // ===== ACTUALIZAR PRODUCTO =====
        $sql = "UPDATE productos SET 
                codigo = ?, 
                ean = ?, 
                nombre = ?, 
                descripcion = ?, 
                categoria_id = ?, 
                marca_id = ?, 
                unidad_id = ?, 
                precio_compra = ?, 
                precio_venta = ?, 
                precio_minimo = ?, 
                aplica_iva = ?, 
                stock = ?, 
                stock_minimo = ?, 
                ubicacion = ? 
                WHERE id = ?";

        $stmt = $mysqli->prepare($sql);
        
        // Variables auxiliares para valores nulos
        $cat = $categoria_id > 0 ? $categoria_id : null;
        $mar = $marca_id > 0 ? $marca_id : null;
        $uni = $unidad_id > 0 ? $unidad_id : null;
        $precio_min = ($precio_minimo !== null && $precio_minimo > 0) ? $precio_minimo : null;

        $stmt->bind_param(
            "ssssiiidddiiisi",
            $codigo,
            $ean,
            $nombre,
            $descripcion,
            $cat,
            $mar,
            $uni,
            $precio_compra,
            $precio_venta,
            $precio_min,
            $aplica_iva,
            $stock,
            $stock_minimo,
            $ubicacion,
            $id
        );
        
        $stmt->execute();
        $mensaje = "Producto actualizado correctamente";
        
    } else {
        // ===== CREAR NUEVO PRODUCTO =====
        $sql = "INSERT INTO productos (
                codigo, ean, nombre, descripcion, categoria_id, marca_id, 
                unidad_id, precio_compra, precio_venta, precio_minimo, 
                aplica_iva, stock, stock_minimo, ubicacion
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $mysqli->prepare($sql);
        
        $cat = $categoria_id > 0 ? $categoria_id : null;
        $mar = $marca_id > 0 ? $marca_id : null;
        $uni = $unidad_id > 0 ? $unidad_id : null;
        $precio_min = ($precio_minimo !== null && $precio_minimo > 0) ? $precio_minimo : null;

        $stmt->bind_param(
            "ssssiiidddiiis",
            $codigo,
            $ean,
            $nombre,
            $descripcion,
            $cat,
            $mar,
            $uni,
            $precio_compra,
            $precio_venta,
            $precio_min,
            $aplica_iva,
            $stock,
            $stock_minimo,
            $ubicacion
        );
        
        $stmt->execute();
        $mensaje = "Producto creado correctamente";
    }
    
    jsonResponse(true, $mensaje, 'lista_productos.php');
    
} catch (Exception $e) {
    error_log("Error en guardar_producto: " . $e->getMessage());
    jsonResponse(false, "Error en el servidor: " . $e->getMessage());
}
?>