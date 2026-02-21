<?php
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\File;

// Configurar PhpSpreadsheet
File::setUseUploadTempDirectory(true);

function jsonResponse($success, $message, $data = []) {
    echo json_encode(['success' => $success, 'message' => $message] + $data);
    exit;
}

// Verificaciones
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_rol'], ['super_admin', 'admin'])) {
    jsonResponse(false, 'Sin permisos');
}

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] != UPLOAD_ERR_OK) {
    jsonResponse(false, 'Error al subir archivo');
}

$archivo = $_FILES['excel_file']['tmp_name'];
$primera_fila_encabezados = isset($_POST['primera_fila']) && $_POST['primera_fila'] == 'true';

// DEBUG
file_put_contents(__DIR__ . '/debug_import.txt', "=== INICIO ===\n", FILE_APPEND);
file_put_contents(__DIR__ . '/debug_import.txt', "Archivo: " . $_FILES['excel_file']['name'] . "\n", FILE_APPEND);
file_put_contents(__DIR__ . '/debug_import.txt', "Tamaño: " . $_FILES['excel_file']['size'] . " bytes\n", FILE_APPEND);

try {
    // Verificar que el archivo existe
    if (!file_exists($archivo)) {
        throw new Exception("El archivo temporal no existe");
    }
    
    file_put_contents(__DIR__ . '/debug_import.txt', "Cargando archivo con PhpSpreadsheet...\n", FILE_APPEND);
    
    // Cargar el archivo Excel
    $spreadsheet = IOFactory::load($archivo);
    $hoja = $spreadsheet->getActiveSheet();
    
    file_put_contents(__DIR__ . '/debug_import.txt', "Archivo cargado correctamente\n", FILE_APPEND);
    
    // Obtener todas las filas
    $datos = $hoja->toArray();
    
    file_put_contents(__DIR__ . '/debug_import.txt', "Total filas: " . count($datos) . "\n", FILE_APPEND);
    
    if (empty($datos)) {
        jsonResponse(false, 'El archivo Excel está vacío');
    }
    
    // Cargar categorías, marcas y unidades
    $categorias = [];
    $result = $mysqli->query("SELECT id, nombre FROM categorias");
    while ($row = $result->fetch_assoc()) {
        $categorias[strtolower(trim($row['nombre']))] = $row['id'];
    }
    
    $marcas = [];
    $result = $mysqli->query("SELECT id, nombre FROM marcas");
    while ($row = $result->fetch_assoc()) {
        $marcas[strtolower(trim($row['nombre']))] = $row['id'];
    }
    
    $unidades = [];
    $result = $mysqli->query("SELECT id, nombre FROM unidades");
    while ($row = $result->fetch_assoc()) {
        $unidades[strtolower(trim($row['nombre']))] = $row['id'];
    }
    
    $fila_inicio = $primera_fila_encabezados ? 1 : 0;
    $importados = 0;
    $duplicados = 0;
    $errores = [];
    
    $mysqli->begin_transaction();
    
    for ($i = $fila_inicio; $i < count($datos); $i++) {
    $fila = $datos[$i];
    $num_fila = $i + 1;
    
    if (empty(trim($fila[0] ?? '')) || empty(trim($fila[2] ?? ''))) {
        continue;
    }
    
    // MAPEO DE COLUMNAS
    $codigo_marca = trim($fila[0] ?? '');           // Columna A - código Truper/Expert
    $clave_interna = trim($fila[1] ?? '');           // Columna B - clave interna (PET-15X)
    $nombre_completo = trim($fila[2] ?? '');         // Columna C - descripción completa
    
    // Extraer nombre corto (primeros 50 caracteres o hasta coma)
    $nombre_corto = $nombre_completo;
    if (strpos($nombre_completo, ',') !== false) {
        $nombre_corto = trim(substr($nombre_completo, 0, strpos($nombre_completo, ',')));
    } else {
        $nombre_corto = substr($nombre_completo, 0, 50);
    }
    
    $ean = trim($fila[8] ?? '');                     // Columna I - EAN
    $precio_venta = floatval(str_replace([',', '$'], '', $fila[15] ?? 0));
    $precio_compra = floatval(str_replace([',', '$'], '', $fila[6] ?? 0));
    $marca_nombre = trim($fila[17] ?? '');            // Columna R - Marca
    $categoria_nombre = trim($fila[20] ?? '');        // Columna U - Familia
    $unidad_nombre = trim($fila[7] ?? '');            // Columna H - Unidad
    $peso = floatval(str_replace(',', '', $fila[25] ?? 0));
    $volumen = floatval(str_replace(',', '', $fila[26] ?? 0));
    
    // Validar que al menos un código exista
    if (empty($codigo_marca) && empty($clave_interna) && empty($ean)) {
        $errores[] = "Fila $num_fila: Se requiere al menos un código (EAN, clave o código de marca)";
        continue;
    }
    
    // Usar clave_interna como código principal si existe
    $codigo_principal = !empty($clave_interna) ? $clave_interna : 
                       (!empty($ean) ? $ean : $codigo_marca);
    
    // Validar código único
    $check = $mysqli->prepare("SELECT id FROM productos WHERE codigo = ?");
    $check->bind_param("s", $codigo_principal);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $duplicados++;
        continue;
    }
    
    // Buscar IDs
    $categoria_id = $categorias[strtolower($categoria_nombre)] ?? null;
    $marca_id = $marcas[strtolower($marca_nombre)] ?? null;
    $unidad_id = $unidades[strtolower($unidad_nombre)] ?? null;
    
    // Insertar con todos los códigos
    $stmt = $mysqli->prepare("
        INSERT INTO productos (
            codigo, ean, clave_interna, codigo_marca,
            nombre, nombre_corto, 
            precio_venta, precio_compra, 
            categoria_id, marca_id, unidad_id,
            peso, volumen
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param(
        "ssssssddiiidd",
        $codigo_principal,
        $ean,
        $clave_interna,
        $codigo_marca,
        $nombre_completo,
        $nombre_corto,
        $precio_venta,
        $precio_compra,
        $categoria_id,
        $marca_id,
        $unidad_id,
        $peso,
        $volumen
    );
    
    if ($stmt->execute()) {
        $importados++;
    } else {
        $errores[] = "Fila $num_fila: " . $stmt->error;
    }
}
    
    $mysqli->commit();
    
    file_put_contents(__DIR__ . '/debug_import.txt', "Importados: $importados\n", FILE_APPEND);
    
    $mensaje = "✅ Importados: $importados";
    if ($duplicados > 0) $mensaje .= ", omitidos: $duplicados duplicados";
    if (count($errores) > 0) $mensaje .= ", errores: " . count($errores);
    
    jsonResponse(true, $mensaje, [
        'importados' => $importados,
        'duplicados' => $duplicados,
        'errores' => $errores
    ]);
    
} catch (Exception $e) {
    if (isset($mysqli)) $mysqli->rollback();
    file_put_contents(__DIR__ . '/debug_import.txt', "ERROR: " . $e->getMessage() . "\n", FILE_APPEND);
    jsonResponse(false, "Error: " . $e->getMessage());
}
?>