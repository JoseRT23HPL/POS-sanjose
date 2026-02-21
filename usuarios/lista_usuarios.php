<?php
$page_title = 'Lista de Usuarios';
$page_subtitle = 'Gestione los usuarios del sistema';
$page_icon = 'fas fa-users';
$page_scripts = [
    'https://cdn.jsdelivr.net/npm/sweetalert2@11',
    '../assets/js/lista_usuarios.js'
];

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

// ===== FILTROS =====
$search = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$rol_filter = isset($_GET['rol']) ? $_GET['rol'] : '';
$estado_filter = isset($_GET['estado']) ? $_GET['estado'] : '';
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'nombre';

// ===== PAGINACIÓN =====
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// ===== CONSTRUIR CONSULTA CON FILTROS =====
$sql = "SELECT id, nombre, usuario, email, rol, estado, created_at, ultimo_acceso FROM usuarios";
$where = [];
$params = [];
$types = "";

if (!empty($search)) {
    $where[] = "(nombre LIKE ? OR usuario LIKE ? OR email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "sss";
}

if (!empty($rol_filter)) {
    $where[] = "rol = ?";
    $params[] = $rol_filter;
    $types .= "s";
}

if ($estado_filter !== '') {
    $where[] = "estado = ?";
    $params[] = (int)$estado_filter;
    $types .= "i";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// ===== ORDENAMIENTO =====
switch($orden) {
    case 'fecha':
        $sql .= " ORDER BY created_at DESC";
        break;
    case 'rol':
        $sql .= " ORDER BY FIELD(rol, 'super_admin', 'admin', 'cajero'), nombre ASC";
        break;
    default:
        $sql .= " ORDER BY nombre ASC";
}

// ===== CONTAR TOTAL PARA PAGINACIÓN =====
$count_sql = "SELECT COUNT(*) as total FROM usuarios";
if (!empty($where)) {
    $count_sql .= " WHERE " . implode(" AND ", $where);
}

$count_stmt = $mysqli->prepare($count_sql);
if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$total_result = $count_stmt->get_result();
$total_rows = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// ===== CONSULTA PRINCIPAL CON PAGINACIÓN =====
$sql .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $mysqli->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// ===== ESTADÍSTICAS GENERALES =====
$stats_total = $mysqli->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$stats_activos = $mysqli->query("SELECT COUNT(*) as total FROM usuarios WHERE estado = 1")->fetch_assoc()['total'];
$stats_admins = $mysqli->query("SELECT COUNT(*) as total FROM usuarios WHERE rol IN ('admin', 'super_admin')")->fetch_assoc()['total'];

$hoy = date('Y-m-d');
$conectados_hoy = 0;
$conectados_result = $mysqli->query("SELECT COUNT(*) as total FROM usuarios WHERE DATE(ultimo_acceso) = '$hoy'");
if ($conectados_result) {
    $conectados_hoy = $conectados_result->fetch_assoc()['total'];
}

$ultimo_nombre = 'Ninguno';
$ultimo_result = $mysqli->query("SELECT nombre FROM usuarios ORDER BY created_at DESC LIMIT 1");
if ($ultimo_result && $ultimo_result->num_rows > 0) {
    $ultimo = $ultimo_result->fetch_assoc();
    $ultimo_nombre = $ultimo['nombre'];
}
?>

<!-- Contenido principal -->
<div class="content-wrapper">
    <!-- Barra de herramientas -->
    <div class="toolbar-section">
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Total de Usuarios</h3>
                    <p class="stat-value"><?php echo $stats_total; ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Usuarios Activos</h3>
                    <p class="stat-value"><?php echo $stats_activos; ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Administradores</h3>
                    <p class="stat-value"><?php echo $stats_admins; ?></p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </div>
        <div class="action-buttons">
            <a href="crear_usuario.php" class="btn-add-user">
                <i class="fas fa-user-plus me-2"></i> Nuevo Usuario
            </a>
            <button class="btn-export" onclick="exportarUsuarios()">
                <i class="fas fa-file-export me-2"></i> Exportar
            </button>
        </div>
    </div>

    <!-- Filtros de búsqueda -->
    <div class="filters-section">
        <form method="GET" id="filtrosForm">
            <div class="search-container">
                <div class="search-input position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="buscar" id="searchInput"
                           value="<?php echo htmlspecialchars($search); ?>"
                           placeholder="Buscar por nombre, usuario o email..."
                           class="form-control pe-5">
                    <button type="button" id="clearSearch" class="clear-btn"
                            style="display: <?php echo !empty($search) ? 'block' : 'none'; ?>;">
                        &times;
                    </button>
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-filter me-2"></i> Filtrar
                </button>
            </div>
            <div class="filter-options">
                <div class="filter-group">
                    <label for="filterRol">Filtrar por rol:</label>
                    <select name="rol" id="filterRol" class="form-select form-select-sm">
                        <option value="">Todos los roles</option>
                        <option value="super_admin" <?php echo $rol_filter == 'super_admin' ? 'selected' : ''; ?>>Super Administrador</option>
                        <option value="admin" <?php echo $rol_filter == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                        <option value="cajero" <?php echo $rol_filter == 'cajero' ? 'selected' : ''; ?>>Cajero</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="filterEstado">Filtrar por estado:</label>
                    <select name="estado" id="filterEstado" class="form-select form-select-sm">
                        <option value="">Todos los estados</option>
                        <option value="1" <?php echo $estado_filter === '1' ? 'selected' : ''; ?>>Activo</option>
                        <option value="0" <?php echo $estado_filter === '0' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="sortBy">Ordenar por:</label>
                    <select name="orden" id="sortBy" class="form-select form-select-sm">
                        <option value="nombre" <?php echo $orden == 'nombre' ? 'selected' : ''; ?>>Nombre</option>
                        <option value="fecha" <?php echo $orden == 'fecha' ? 'selected' : ''; ?>>Fecha de creación</option>
                        <option value="rol" <?php echo $orden == 'rol' ? 'selected' : ''; ?>>Rol</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabla de usuarios -->
    <div class="table-container card-container">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <h3 style="margin: 0;"><i class="fas fa-list me-2"></i>Lista de Usuarios del Sistema</h3>
            
            <div style="display: flex; align-items: center; gap: 15px;">
                <span class="page-number" style="margin: 0; white-space: nowrap;">Página <?php echo $page; ?> de <?php echo $total_pages; ?></span>
                
                <div style="display: flex; gap: 5px;">
                    <?php
                    $query_params = $_GET;
                    unset($query_params['page']);
                    $base_url = '?' . http_build_query($query_params);
                    ?>
                    
                    <a href="<?php echo $base_url . ($page > 1 ? '&page=' . ($page-1) : ''); ?>" 
                    class="pagination-btn" 
                    style="display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; <?php echo $page <= 1 ? 'opacity:0.4; pointer-events:none;' : ''; ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    
                    <a href="<?php echo $base_url . ($page < $total_pages ? '&page=' . ($page+1) : ''); ?>" 
                    class="pagination-btn" 
                    style="display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; <?php echo $page >= $total_pages ? 'opacity:0.4; pointer-events:none;' : ''; ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bulk-actions">
            <div class="bulk-selection">
                <span id="selectedCount">0 usuarios seleccionados</span>
            </div>
            <div class="bulk-buttons">
                <button type="button" class="btn-bulk btn-bulk-activate" disabled onclick="handleBulkAction('activar')">
                    <i class="fas fa-user-check me-2"></i> Activar seleccionados
                </button>
                <button type="button" class="btn-bulk btn-bulk-deactivate" disabled onclick="handleBulkAction('desactivar')">
                    <i class="fas fa-user-slash me-2"></i> Desactivar seleccionados
                </button>
                <button type="button" class="btn-bulk btn-bulk-delete" disabled onclick="handleBulkAction('eliminar')">
                    <i class="fas fa-trash me-2"></i> Eliminar seleccionados
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th class="text-center"><input type="checkbox" id="selectAll"></th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Email</th>
                        <th>Fecha Creación</th>
                        <th>Último Acceso</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaUsuarios">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($user = $result->fetch_assoc()): ?>
                            <tr class="user-row" data-id="<?php echo $user['id']; ?>">
                                <td class="text-center"><input type="checkbox" class="user-checkbox" value="<?php echo $user['id']; ?>"></td>
                                <td><strong><?php echo htmlspecialchars($user['usuario']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                                <td>
                                    <?php
                                    $rol_valor = $user['rol'] ?? '';
                                    $rol_texto = match($rol_valor) {
                                        'super_admin' => 'Super Admin',
                                        'admin' => 'Administrador',
                                        'cajero' => 'Cajero',
                                        default => 'Desconocido'
                                    };
                                    $rol_clase = match($rol_valor) {
                                        'super_admin' => 'badge-super-admin',
                                        'admin' => 'badge-admin',
                                        'cajero' => 'badge-cashier',
                                        default => 'badge'
                                    };
                                    ?>
                                    <span class="badge <?php echo $rol_clase; ?>"><?php echo $rol_texto; ?></span>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo $user['estado'] ? 'status-active' : 'status-inactive'; ?>">
                                        <i class="fas fa-circle"></i> <?php echo $user['estado'] ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                <td><?php echo $user['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($user['ultimo_acceso'])) : 'Nunca'; ?></td>
                                <td class="actions-cell">
                                    <div class="action-buttons">
                                        <a href="crear_usuario.php?id=<?php echo $user['id']; ?>" class="btn-action btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn-action btn-view" onclick="verUsuario(<?php echo $user['id']; ?>)"><i class="fas fa-eye"></i></button>
                                        <?php if ($user['rol'] != 'super_admin'): ?>
                                            <button class="btn-action <?php echo $user['estado'] ? 'btn-deactivate' : 'btn-activate'; ?>"
                                                    onclick="toggleEstado(<?php echo $user['id']; ?>, <?php echo $user['estado']; ?>)">
                                                <i class="fas fa-<?php echo $user['estado'] ? 'ban' : 'check'; ?>"></i>
                                            </button>
                                        <?php else: ?>
                                            <span class="btn-action btn-disabled" style="opacity:0.5; cursor:not-allowed;"><i class="fas fa-lock"></i></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center py-4">No se encontraron usuarios</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Información adicional -->
    <div class="additional-info">
        <div class="info-card">
            <div class="info-header"><h4><i class="fas fa-info-circle me-2"></i>Información de Usuarios</h4></div>
            <div class="info-content">
                <p>• Los usuarios <strong>Super Administradores</strong> tienen acceso completo al sistema.</p>
                <p>• Los usuarios <strong>Administradores</strong> pueden gestionar productos y ventas.</p>
                <p>• Los usuarios <strong>Cajeros</strong> solo pueden realizar ventas.</p>
                <p>• Los usuarios <strong>Inactivos</strong> no pueden iniciar sesión.</p>
            </div>
        </div>
        <div class="quick-stats">
            <div class="quick-stat">
                <div class="quick-stat-icon"><i class="fas fa-clock"></i></div>
                <div class="quick-stat-content"><h4>Usuarios conectados hoy</h4><p class="quick-stat-value"><?php echo $conectados_hoy; ?></p></div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-icon"><i class="fas fa-user-clock"></i></div>
                <div class="quick-stat-content"><h4>Último usuario creado</h4><p class="quick-stat-value"><?php echo htmlspecialchars($ultimo_nombre); ?></p></div>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/lista_usuarios.js"></script>
<!-- Script para filtros automáticos -->
<script>
    document.getElementById('filterRol').addEventListener('change', () => document.getElementById('filtrosForm').submit());
    document.getElementById('filterEstado').addEventListener('change', () => document.getElementById('filtrosForm').submit());
    document.getElementById('sortBy').addEventListener('change', () => document.getElementById('filtrosForm').submit());
    let timeout;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => document.getElementById('filtrosForm').submit(), 500);
    });
    document.getElementById('clearSearch')?.addEventListener('click', function() {
        window.location.href = 'lista_usuarios.php';
    });
</script>

<?php include BASE_PATH . 'layout/footer.php'; ?>