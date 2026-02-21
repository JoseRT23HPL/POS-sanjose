<?php

$page_title = 'Lista de Usuarios';
$page_subtitle = 'Complete el formulario para agregar un nuevo usuario al sistema';
$page_icon = 'fas fa-user-plus';
$page_scripts = [
    'https://cdn.jsdelivr.net/npm/sweetalert2@11',
    '../assets/js/lista_usuarios.js'
];
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
?>

<!-- Contenido principal - VISTA DE INVENTARIO -->
<div class="content-wrapper">
    <!-- Barra de herramientas con estadísticas de inventario -->
    <div class="toolbar-section">
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Valor del Inventario</h3>
                    <p class="stat-value">$458,250</p>
                    <small style="color: #27ae60; font-size: 0.8rem;">↑ 12% vs mes anterior</small>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(46, 204, 113, 0.1) 0%, rgba(46, 204, 113, 0.2) 100%); color: #27ae60;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Productos en Stock</h3>
                    <p class="stat-value">1,245</p>
                    <small style="color: #e74c3c; font-size: 0.8rem;">128 productos bajo mínimo</small>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(52, 152, 219, 0.2) 100%); color: #3498db;">
                    <i class="fas fa-cubes"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Rotación de Inventario</h3>
                    <p class="stat-value">4.5</p>
                    <small style="color: #7f8c8d; font-size: 0.8rem;">veces por mes</small>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(243, 156, 18, 0.1) 0%, rgba(243, 156, 18, 0.2) 100%); color: #f39c12;">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="#" class="btn-add-user" style="background: linear-gradient(to right, #27ae60, #2ecc71);">
                <i class="fas fa-plus-circle me-2"></i>
                Nuevo Movimiento
            </a>
            <button class="btn-export">
                <i class="fas fa-file-export me-2"></i>
                Exportar Inventario
            </button>
        </div>
    </div>
    
    <!-- Filtros de inventario -->
    <div class="filters-section">
        <form method="GET">
            <div class="search-container">
                <div class="search-input position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text"
                        name="buscar"
                        id="searchInput"
                        value=""
                        placeholder="Buscar por código, descripción o ubicación..."
                        class="form-control pe-5">
                    <button type="button" id="clearSearch" class="clear-btn" style="display: none;">
                        &times;
                    </button>
                </div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-filter me-2"></i>
                    Filtrar
                </button>
            </div>
            
            <div class="filter-options">
                <div class="filter-group">
                    <label for="filterCategoria">Categoría:</label>
                    <select name="categoria" id="filterCategoria" class="form-select form-select-sm">
                        <option value="">Todas las categorías</option>
                        <option value="Herramientas">Herramientas</option>
                        <option value="Material Eléctrico">Material Eléctrico</option>
                        <option value="Pinturas">Pinturas</option>
                        <option value="Fontanería">Fontanería</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="filterStock">Estado de Stock:</label>
                    <select name="estado_stock" id="filterStock" class="form-select form-select-sm">
                        <option value="">Todos</option>
                        <option value="bajo">Stock Bajo (menor a mínimo)</option>
                        <option value="critico">Stock Crítico (menor a 3)</option>
                        <option value="agotado">Agotado</option>
                        <option value="normal">Stock Normal</option>
                        <option value="exceso">Exceso de Stock</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="filterUbicacion">Ubicación:</label>
                    <select name="ubicacion" id="filterUbicacion" class="form-select form-select-sm">
                        <option value="">Todas las ubicaciones</option>
                        <option value="A-01">A-01 (Herramientas)</option>
                        <option value="A-02">A-02 (Eléctrico)</option>
                        <option value="B-01">B-01 (Pinturas)</option>
                        <option value="B-02">B-02 (Fontanería)</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sortBy">Ordenar por:</label>
                    <select name="orden" id="sortBy" class="form-select form-select-sm">
                        <option value="stock">Stock (menor a mayor)</option>
                        <option value="valor">Valor en inventario</option>
                        <option value="rotacion">Rotación</option>
                        <option value="ubicacion">Ubicación</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Tabla de inventario -->
    <div class="table-container card-container">
        <div class="card-header">
            <h3><i class="fas fa-warehouse me-2"></i>Control de Inventario - Valor Total: $458,250.00</h3>
            <div class="pagination-info">
                <button class="pagination-btn" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <span class="page-number">
                    Página 1 de 25
                </span>
                <button class="pagination-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Acciones masivas de inventario -->
        <div class="bulk-actions">
            <div class="bulk-selection">
                <span id="selectedCount">0 productos seleccionados</span>
            </div>
            <div class="bulk-buttons">
                <button type="button" class="btn-bulk btn-bulk-activate" disabled>
                    <i class="fas fa-clipboard-list me-2"></i>
                    Realizar conteo
                </button>
                <button type="button" class="btn-bulk btn-bulk-deactivate" disabled>
                    <i class="fas fa-truck me-2"></i>
                    Generar orden de compra
                </button>
                <button type="button" class="btn-bulk btn-bulk-delete" disabled>
                    <i class="fas fa-chart-bar me-2"></i>
                    Ver movimientos
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>Ubicación</th>
                        <th>Costo</th>
                        <th>Precio Venta</th>
                        <th class="text-center">Stock Actual</th>
                        <th class="text-center">Stock Mínimo</th>
                        <th class="text-center">Stock Máximo</th>
                        <th>Valor Total</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Producto con stock normal -->
                    <tr class="inventory-row">
                        <td class="text-center">
                            <input type="checkbox" class="inventory-checkbox" value="1">
                        </td>
                        <td>
                            <div class="user-details-cell">
                                <strong>MART-001</strong>
                                <small>ID: 101</small>
                            </div>
                        </td>
                        <td>Martillo de uña 16oz Truper</td>
                        <td><span class="badge badge-cashier">A-12</span></td>
                        <td>$85.50</td>
                        <td>$120.00</td>
                        <td class="text-center">
                            <span class="badge badge-cashier">45</span>
                        </td>
                        <td class="text-center">10</td>
                        <td class="text-center">100</td>
                        <td><strong>$3,847.50</strong></td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Normal
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="#" class="btn-action btn-view" title="Ver movimientos">
                                    <i class="fas fa-history"></i>
                                </a>
                                <a href="#" class="btn-action btn-edit" title="Ajustar stock">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <button class="btn-action" style="background: rgba(46, 204, 113, 0.1); color: #27ae60;" title="Entrada">
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                                <button class="btn-action" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;" title="Salida">
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Producto con stock bajo -->
                    <tr class="inventory-row">
                        <td class="text-center">
                            <input type="checkbox" class="inventory-checkbox" value="2">
                        </td>
                        <td>
                            <div class="user-details-cell">
                                <strong>TAL-023</strong>
                                <small>ID: 102</small>
                            </div>
                        </td>
                        <td>Taladro percutor 1/2" 600W Volteck</td>
                        <td><span class="badge badge-cashier">B-03</span></td>
                        <td>$450.00</td>
                        <td>$850.00</td>
                        <td class="text-center">
                            <span class="badge badge-admin">3</span>
                        </td>
                        <td class="text-center">5</td>
                        <td class="text-center">20</td>
                        <td><strong>$1,350.00</strong></td>
                        <td>
                            <span class="status-badge" style="background: linear-gradient(135deg, rgba(243, 156, 18, 0.1) 0%, rgba(243, 156, 18, 0.2) 100%); color: #f39c12; border: 1px solid rgba(243, 156, 18, 0.3);">
                                <i class="fas fa-exclamation-triangle"></i>
                                Stock Bajo
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="#" class="btn-action btn-view" title="Ver movimientos">
                                    <i class="fas fa-history"></i>
                                </a>
                                <a href="#" class="btn-action btn-edit" title="Ajustar stock">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <button class="btn-action" style="background: rgba(46, 204, 113, 0.1); color: #27ae60;" title="Entrada">
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                                <button class="btn-action" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;" title="Salida">
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Producto agotado -->
                    <tr class="inventory-row">
                        <td class="text-center">
                            <input type="checkbox" class="inventory-checkbox" value="3">
                        </td>
                        <td>
                            <div class="user-details-cell">
                                <strong>PIN-089</strong>
                                <small>ID: 103</small>
                            </div>
                        </td>
                        <td>Pintura vinil acrílico blanco 19L Comex</td>
                        <td><span class="badge badge-cashier">C-08</span></td>
                        <td>$320.00</td>
                        <td>$580.00</td>
                        <td class="text-center">
                            <span class="badge" style="background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.2) 100%); color: #e74c3c;">0</span>
                        </td>
                        <td class="text-center">8</td>
                        <td class="text-center">30</td>
                        <td><strong style="color: #e74c3c;">$0.00</strong></td>
                        <td>
                            <span class="status-badge status-inactive">
                                <i class="fas fa-circle"></i>
                                Agotado
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="#" class="btn-action btn-view" title="Ver movimientos">
                                    <i class="fas fa-history"></i>
                                </a>
                                <a href="#" class="btn-action btn-edit" title="Ajustar stock">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <button class="btn-action" style="background: rgba(46, 204, 113, 0.1); color: #27ae60;" title="Entrada">
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                                <button class="btn-action" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;" disabled title="Salida (sin stock)">
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Producto con exceso de stock -->
                    <tr class="inventory-row">
                        <td class="text-center">
                            <input type="checkbox" class="inventory-checkbox" value="4">
                        </td>
                        <td>
                            <div class="user-details-cell">
                                <strong>DES-456</strong>
                                <small>ID: 104</small>
                            </div>
                        </td>
                        <td>Destornillador punta plana 6" Pretul</td>
                        <td><span class="badge badge-cashier">D-05</span></td>
                        <td>$18.50</td>
                        <td>$35.00</td>
                        <td class="text-center">
                            <span class="badge badge-cashier">250</span>
                        </td>
                        <td class="text-center">30</td>
                        <td class="text-center">150</td>
                        <td><strong>$4,625.00</strong></td>
                        <td>
                            <span class="status-badge" style="background: linear-gradient(135deg, rgba(155, 89, 182, 0.1) 0%, rgba(155, 89, 182, 0.2) 100%); color: #9b59b6; border: 1px solid rgba(155, 89, 182, 0.3);">
                                <i class="fas fa-arrow-up"></i>
                                Exceso
                            </span>
                        </td>
                        <td class="actions-cell">
                            <div class="action-buttons">
                                <a href="#" class="btn-action btn-view" title="Ver movimientos">
                                    <i class="fas fa-history"></i>
                                </a>
                                <a href="#" class="btn-action btn-edit" title="Ajustar stock">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>
                                <button class="btn-action" style="background: rgba(46, 204, 113, 0.1); color: #27ae60;" title="Entrada">
                                    <i class="fas fa-arrow-up"></i>
                                </button>
                                <button class="btn-action" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;" title="Salida">
                                    <i class="fas fa-arrow-down"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Información adicional y alertas de inventario -->
    <div class="additional-info">
        <div class="info-card">
            <div class="info-header">
                <h4><i class="fas fa-exclamation-circle me-2" style="color: #e74c3c;"></i>Alertas de Inventario</h4>
            </div>
            <div class="info-content">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; padding: 10px; background: rgba(231, 76, 60, 0.1); border-radius: 8px;">
                    <span><strong style="color: #e74c3c;">🔴 Críticos (stock 0):</strong></span>
                    <span style="font-weight: bold; color: #e74c3c;">12 productos</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; padding: 10px; background: rgba(243, 156, 18, 0.1); border-radius: 8px;">
                    <span><strong style="color: #f39c12;">🟡 Bajo stock:</strong></span>
                    <span style="font-weight: bold; color: #f39c12;">28 productos</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 10px; background: rgba(155, 89, 182, 0.1); border-radius: 8px;">
                    <span><strong style="color: #9b59b6;">🟣 Exceso de stock:</strong></span>
                    <span style="font-weight: bold; color: #9b59b6;">15 productos</span>
                </div>
            </div>
        </div>
        
        <div class="quick-stats">
            <div class="quick-stat">
                <div class="quick-stat-icon" style="background: linear-gradient(135deg, rgba(46, 204, 113, 0.1) 0%, rgba(46, 204, 113, 0.2) 100%); color: #27ae60;">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Entradas hoy</h4>
                    <p class="quick-stat-value">23</p>
                    <small style="color: #27ae60;">+345 unidades</small>
                </div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-icon" style="background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(231, 76, 60, 0.2) 100%); color: #e74c3c;">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Salidas hoy</h4>
                    <p class="quick-stat-value">156</p>
                    <small style="color: #e74c3c;">-234 unidades</small>
                </div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-icon" style="background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(52, 152, 219, 0.2) 100%); color: #3498db;">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Último conteo</h4>
                    <p class="quick-stat-value">15/01/2024</p>
                    <small style="color: #3498db;">Diferencia: +12 uds</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include BASE_PATH . 'layout/footer.php';
?>
