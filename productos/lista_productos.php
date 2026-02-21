<?php
$page_title = 'Lista de Productos';
$page_subtitle = 'Gestione el inventario de la ferretería';
$page_icon = 'fas fa-boxes';
$page_scripts = [
    'https://cdn.jsdelivr.net/npm/sweetalert2@11',
    '../assets/js/productos.js'
];

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

// ===== FILTROS =====
$search = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$categoria_filter = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
$marca_filter = isset($_GET['marca']) ? (int)$_GET['marca'] : 0;
$stock_filter = isset($_GET['stock']) ? $_GET['stock'] : '';
$precio_min = isset($_GET['precio_min']) ? (float)$_GET['precio_min'] : 0;
$precio_max = isset($_GET['precio_max']) ? (float)$_GET['precio_max'] : 0;

// ===== PAGINACIÓN =====
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// ===== CONSTRUIR CONSULTA CON FILTROS =====
$sql = "SELECT p.*, c.nombre as categoria, m.nombre as marca, u.nombre as unidad, u.abreviatura 
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        LEFT JOIN marcas m ON p.marca_id = m.id
        LEFT JOIN unidades u ON p.unidad_id = u.id
        WHERE 1=1";

$count_sql = "SELECT COUNT(*) as total FROM productos p WHERE 1=1";

$conditions = [];

// Filtro de búsqueda (mejorado para incluir todos los códigos)
// Filtro de búsqueda
if (!empty($search)) {
    $search_escaped = $mysqli->real_escape_string($search);
    $conditions[] = "(p.nombre LIKE '%$search_escaped%' 
                     OR p.codigo LIKE '%$search_escaped%' 
                     OR p.ean LIKE '%$search_escaped%'
                     OR p.descripcion LIKE '%$search_escaped%')";
}

if ($categoria_filter > 0) {
    $conditions[] = "p.categoria_id = $categoria_filter";
}

if ($marca_filter > 0) {
    $conditions[] = "p.marca_id = $marca_filter";
}

if ($stock_filter == 'bajo') {
    $conditions[] = "p.stock <= p.stock_minimo AND p.stock > 0";
} elseif ($stock_filter == 'agotado') {
    $conditions[] = "p.stock = 0";
} elseif ($stock_filter == 'con_stock') {
    $conditions[] = "p.stock > 0";
}

if ($precio_min > 0) {
    $conditions[] = "p.precio_venta >= $precio_min";
}
if ($precio_max > 0) {
    $conditions[] = "p.precio_venta <= $precio_max";
}

if (!empty($conditions)) {
    $sql .= " AND " . implode(" AND ", $conditions);
    $count_sql .= " AND " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY p.nombre ASC";

// ===== CONTAR TOTAL PARA PAGINACIÓN =====
$total_result = $mysqli->query($count_sql);
$total_rows = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// ===== CONSULTA CON PAGINACIÓN =====
$sql .= " LIMIT $offset, $limit";
$result = $mysqli->query($sql);

// ===== ESTADÍSTICAS =====
$stats_total = $mysqli->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$stats_bajo = $mysqli->query("SELECT COUNT(*) as total FROM productos WHERE stock <= stock_minimo AND stock > 0")->fetch_assoc()['total'];
$stats_agotado = $mysqli->query("SELECT COUNT(*) as total FROM productos WHERE stock = 0")->fetch_assoc()['total'];

// ===== CATEGORÍAS Y MARCAS PARA FILTROS =====
$categorias = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$marcas = $mysqli->query("SELECT id, nombre FROM marcas ORDER BY nombre");
?>

<!-- Contenido principal -->
<div class="content-wrapper">
    <!-- Barra de herramientas -->
    <div class="toolbar-section">
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Total Productos</h3>
                    <p class="stat-value"><?php echo $stats_total; ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Stock Bajo</h3>
                    <p class="stat-value"><?php echo $stats_bajo; ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle" style="color: #f39c12;"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Agotados</h3>
                    <p class="stat-value"><?php echo $stats_agotado; ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-times-circle" style="color: #e74c3c;"></i>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="crear_producto.php" class="btn-add-user">
                <i class="fas fa-plus-circle me-2"></i> Nuevo Producto
            </a>
            <button class="btn-export" onclick="abrirModalImportar()" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; border: none;">
                <i class="fas fa-file-excel me-2"></i> Importar Excel
            </button>
            <button class="btn-export" onclick="exportarProductos()">
                <i class="fas fa-file-export me-2"></i> Exportar
            </button>
        </div>
    </div>

    <!-- FILTROS -->
    <div class="filters-section">
        <form method="GET" id="filtrosForm">
            <div class="search-container">
                <div class="search-input position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text"
                           name="buscar"
                           id="searchInput"
                           value="<?php echo htmlspecialchars($search); ?>"
                           placeholder="Buscar por nombre, código, EAN..."
                           class="form-control pe-5">
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-filter me-2"></i> Filtrar
                </button>
            </div>
            
            <div class="filter-options">
                <div class="filter-group">
                    <label>Categoría:</label>
                    <select name="categoria" class="form-select form-select-sm">
                        <option value="">Todas</option>
                        <?php while($cat = $categorias->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_filter == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo $cat['nombre']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>Marca:</label>
                    <select name="marca" class="form-select form-select-sm">
                        <option value="">Todas</option>
                        <?php while($marca = $marcas->fetch_assoc()): ?>
                            <option value="<?php echo $marca['id']; ?>" <?php echo $marca_filter == $marca['id'] ? 'selected' : ''; ?>>
                                <?php echo $marca['nombre']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>Stock:</label>
                    <select name="stock" class="form-select form-select-sm">
                        <option value="">Todos</option>
                        <option value="con_stock" <?php echo $stock_filter == 'con_stock' ? 'selected' : ''; ?>>Con stock</option>
                        <option value="bajo" <?php echo $stock_filter == 'bajo' ? 'selected' : ''; ?>>Stock bajo</option>
                        <option value="agotado" <?php echo $stock_filter == 'agotado' ? 'selected' : ''; ?>>Agotados</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>Precio min:</label>
                    <input type="number" name="precio_min" value="<?php echo $precio_min; ?>" class="form-control form-control-sm" placeholder="$0">
                </div>
                
                <div class="filter-group">
                    <label>Precio max:</label>
                    <input type="number" name="precio_max" value="<?php echo $precio_max; ?>" class="form-control form-control-sm" placeholder="$9999">
                </div>
            </div>
        </form>
    </div>

    <!-- Tabla de productos -->
    <div class="table-container card-container">
        <div class="card-header">
            <h3><i class="fas fa-list me-2"></i>Lista de Productos</h3>
            <div class="pagination-info">
                <span class="page-number">Página <?php echo $page; ?> de <?php echo $total_pages; ?></span>
                <div>
                    <?php
                    $query_params = $_GET;
                    unset($query_params['page']);
                    $base_url = '?' . http_build_query($query_params);
                    ?>
                    <a href="<?php echo $base_url . ($page > 1 ? '&page=' . ($page-1) : ''); ?>" 
                       class="pagination-btn <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <a href="<?php echo $base_url . ($page < $total_pages ? '&page=' . ($page+1) : ''); ?>" 
                       class="pagination-btn <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Códigos</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($p = $result->fetch_assoc()): 
                            // Determinar clase de stock
                            $stock_class = 'product-stock-high';
                            $stock_icon = '🟢';
                            
                            if ($p['stock'] == 0) {
                                $stock_class = 'product-stock-low';
                                $stock_icon = '🔴';
                            } elseif ($p['stock'] <= $p['stock_minimo']) {
                                $stock_class = 'product-stock-medium';
                                $stock_icon = '🟡';
                            }
                            
                            // SKU (código principal)
                            $sku = !empty($p['codigo']) ? $p['codigo'] : 'S/N';
                            
                            // EAN (código de barras)
                            $ean = !empty($p['ean']) ? $p['ean'] : '—';
                        ?>
                            <tr>
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <!-- ARRIBA: SKU (código principal) -->
                                        <strong><?php echo htmlspecialchars($sku); ?></strong>
                                        <!-- ABAJO: EAN -->
                                        <small style="color: #6c757d; font-size: 0.75rem;">
                                            EAN: <?php echo htmlspecialchars($ean); ?>
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-direction: column;">
                                        <strong><?php echo htmlspecialchars($p['nombre']); ?></strong>
                                        <?php if (!empty($p['descripcion'])): ?>
                                            <small style="color: #6c757d; font-size: 0.75rem;">
                                                <?php echo htmlspecialchars(substr($p['descripcion'], 0, 50)) . (strlen($p['descripcion']) > 50 ? '...' : ''); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($p['categoria'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($p['marca'] ?? '-'); ?></td>
                                <td>$<?php echo number_format($p['precio_venta'], 2); ?></td>
                                <td class="<?php echo $stock_class; ?>">
                                    <?php echo $stock_icon . ' ' . $p['stock']; ?> <?php echo $p['abreviatura'] ?? ''; ?>
                                </td>
                                <td class="actions-cell">
                                    <div class="action-buttons">
                                        <button class="btn-action btn-view" onclick="verProducto(<?php echo $p['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="crear_producto.php?id=<?php echo $p['id']; ?>" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn-action btn-delete" onclick="eliminarProducto(<?php echo $p['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-box-open fa-3x mb-3 text-muted"></i>
                                <p>No hay productos con esos filtros</p>
                                <a href="lista_productos.php" class="btn btn-primary">Limpiar filtros</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script para filtros automáticos -->
 <script src="../assets/js/productos.js"></script>
<script>console.log('JS cargado correctamente');</script>
<script>
    document.querySelectorAll('select[name="categoria"], select[name="marca"], select[name="stock"]').forEach(el => {
        el.addEventListener('change', () => document.getElementById('filtrosForm').submit());
    });
    
    let timeout;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => document.getElementById('filtrosForm').submit(), 500);
    });
    
    document.querySelectorAll('input[name="precio_min"], input[name="precio_max"]').forEach(el => {
        el.addEventListener('change', () => document.getElementById('filtrosForm').submit());
    });
</script>


<?php include BASE_PATH . 'layout/footer.php'; ?>