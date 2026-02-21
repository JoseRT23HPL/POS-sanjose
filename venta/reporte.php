<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';

// Datos de ejemplo
$fecha_actual = date('d/m/Y');
$hora_actual = date('H:i A');
$usuario = "Administrador";
?>

<!-- Contenido principal -->
<div class="content-wrapper" style="padding: 15px;">
    
    <!-- Barra superior de reportes -->
    <div class="filters-section" style="margin-bottom: 15px; padding: 12px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h4 style="color: var(--primary); margin: 0 0 5px 0;">
                    <i class="fas fa-chart-bar me-2"></i>Centro de Reportes
                </h4>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <span><i class="fas fa-calendar-alt me-1" style="color: var(--primary);"></i> <?= $fecha_actual ?> - <?= $hora_actual ?></span>
                    <span><i class="fas fa-user me-1" style="color: var(--primary);"></i> <?= $usuario ?></span>
                </div>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-add-user" onclick="generarReporte()">
                    <i class="fas fa-play me-2"></i>Generar Reporte
                </button>
                <button class="btn-export" onclick="programarReporte()">
                    <i class="fas fa-clock me-2"></i>Programar
                </button>
            </div>
        </div>
        
        <!-- Pestañas de tipos de reporte -->
        <ul class="nav nav-tabs" style="margin-top: 15px; border-bottom: 2px solid #e0e0e0;">
            <li class="nav-item">
                <a class="nav-link active" href="#" data-tab="ventas" onclick="cambiarTab(event, 'ventas')">
                    <i class="fas fa-shopping-cart me-1"></i>Ventas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-tab="inventario" onclick="cambiarTab(event, 'inventario')">
                    <i class="fas fa-box me-1"></i>Inventario
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-tab="productos" onclick="cambiarTab(event, 'productos')">
                    <i class="fas fa-cube me-1"></i>Productos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-tab="clientes" onclick="cambiarTab(event, 'clientes')">
                    <i class="fas fa-users me-1"></i>Clientes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-tab="financiero" onclick="cambiarTab(event, 'financiero')">
                    <i class="fas fa-money-bill-wave me-1"></i>Financiero
                </a>
            </li>
        </ul>
    </div>

    <!-- Panel de filtros (se mantiene para todos los tabs) -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div>
                <label style="font-size: 0.75rem; font-weight: 600; color: var(--secondary);">Desde</label>
                <input type="date" class="form-control" style="width: 140px; height: 32px;" value="2026-02-01">
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600; color: var(--secondary);">Hasta</label>
                <input type="date" class="form-control" style="width: 140px; height: 32px;" value="2026-02-16">
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600; color: var(--secondary);">Periodo</label>
                <select class="form-control" style="width: 120px; height: 32px;">
                    <option value="hoy">Hoy</option>
                    <option value="semana" selected>Esta semana</option>
                    <option value="mes">Este mes</option>
                    <option value="trimestre">Trimestre</option>
                    <option value="anio">Este año</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600; color: var(--secondary);">Formato</label>
                <select class="form-control" style="width: 100px; height: 32px;">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel</option>
                    <option value="csv">CSV</option>
                    <option value="html" selected>Vista previa</option>
                </select>
            </div>
            <div style="flex: 1; text-align: right;">
                <button class="btn-search" style="height: 32px;" onclick="aplicarFiltros()">
                    <i class="fas fa-filter me-1"></i>Aplicar Filtros
                </button>
                <button class="btn-export" style="height: 32px; margin-left: 5px;" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>
        </div>
    </div>

    <!-- ===== TAB DE VENTAS (ACTIVO POR DEFECTO) ===== -->
    <div id="tab-ventas" class="tab-content" style="display: block;">
        <!-- KPI Cards de Ventas -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Ventas Totales</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">$185,420</p>
                        <p style="font-size: 0.7rem; color: #2ecc71;"><i class="fas fa-arrow-up"></i> +12.5%</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(52,152,219,0.1); color: var(--primary);">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Número de Ventas</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">342</p>
                        <p style="font-size: 0.7rem; color: #2ecc71;"><i class="fas fa-arrow-up"></i> +8.3%</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(46,204,113,0.1); color: #27ae60;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Ticket Promedio</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12;">$542</p>
                        <p style="font-size: 0.7rem; color: #2ecc71;"><i class="fas fa-arrow-up"></i> +3.8%</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(243,156,18,0.1); color: #f39c12;">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Devoluciones</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: #e74c3c;">$3,450</p>
                        <p style="font-size: 0.7rem; color: #e74c3c;"><i class="fas fa-arrow-down"></i> -2.1%</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(231,76,60,0.1); color: #e74c3c;">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfica de ventas -->
        <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0;"><i class="fas fa-chart-line me-2" style="color: var(--primary);"></i>Ventas por Día - Últimos 7 días</h3>
                <select class="form-select form-select-sm" style="width: 120px;">
                    <option>Por día</option>
                    <option>Por semana</option>
                    <option>Por mes</option>
                </select>
            </div>
            <div style="display: flex; align-items: flex-end; justify-content: space-around; height: 180px;">
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 90px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Lun</span>
                    <span style="font-size: 0.65rem; display: block;">$18.2k</span>
                </div>
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 105px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Mar</span>
                    <span style="font-size: 0.65rem; display: block;">$21.5k</span>
                </div>
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 110px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Mié</span>
                    <span style="font-size: 0.65rem; display: block;">$22.8k</span>
                </div>
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 125px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Jue</span>
                    <span style="font-size: 0.65rem; display: block;">$25.2k</span>
                </div>
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 140px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Vie</span>
                    <span style="font-size: 0.65rem; display: block;">$28.5k</span>
                </div>
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 150px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Sáb</span>
                    <span style="font-size: 0.65rem; display: block;">$31.2k</span>
                </div>
                <div style="text-align: center;">
                    <div style="width: 30px; background: var(--primary); height: 70px; border-radius: 4px 4px 0 0;"></div>
                    <span style="font-size: 0.7rem;">Dom</span>
                    <span style="font-size: 0.65rem; display: block;">$14.3k</span>
                </div>
            </div>
        </div>

        <!-- Tabla de ventas recientes -->
        <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0;"><i class="fas fa-list me-2" style="color: var(--primary);"></i>Ventas Recientes</h3>
                <a href="#" style="font-size: 0.75rem;">Ver todas →</a>
            </div>
            <div class="table-responsive">
                <table class="users-table" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>Ticket #</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Productos</th>
                            <th>Método Pago</th>
                            <th class="text-right">Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="badge badge-cashier">#00125</span></td>
                            <td>16/02/2026 10:30</td>
                            <td>Juan Pérez</td>
                            <td>3</td>
                            <td>Efectivo</td>
                            <td class="text-right">$450.00</td>
                            <td><span class="status-badge status-active"><i class="fas fa-circle"></i> Completado</span></td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-cashier">#00124</span></td>
                            <td>16/02/2026 09:45</td>
                            <td>María García</td>
                            <td>5</td>
                            <td>Transferencia</td>
                            <td class="text-right">$890.00</td>
                            <td><span class="status-badge status-active"><i class="fas fa-circle"></i> Completado</span></td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-cashier">#00123</span></td>
                            <td>16/02/2026 09:12</td>
                            <td>Carlos López</td>
                            <td>2</td>
                            <td>Efectivo</td>
                            <td class="text-right">$230.00</td>
                            <td><span class="status-badge status-active"><i class="fas fa-circle"></i> Completado</span></td>
                        </tr>
                        <tr>
                            <td><span class="badge badge-cashier">#00122</span></td>
                            <td>15/02/2026 18:20</td>
                            <td>Ana Martínez</td>
                            <td>7</td>
                            <td>Transferencia</td>
                            <td class="text-right">$1,250.00</td>
                            <td><span class="status-badge status-active"><i class="fas fa-circle"></i> Completado</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===== TAB DE INVENTARIO (OCULTO INICIALMENTE) ===== -->
    <div id="tab-inventario" class="tab-content" style="display: none;">
        <!-- KPI Cards de Inventario -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Total Productos</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">1,245</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(52,152,219,0.1); color: var(--primary);">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Con Stock</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">892</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(46,204,113,0.1); color: #27ae60;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Stock Bajo</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12;">124</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(243,156,18,0.1); color: #f39c12;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 0.8rem; color: #7f8c8d;">Agotados</h3>
                        <p style="font-size: 1.5rem; font-weight: 700; color: #e74c3c;">229</p>
                    </div>
                    <div class="stat-icon" style="background: rgba(231,76,60,0.1); color: #e74c3c;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de inventario -->
        <div class="table-container card-container" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0;"><i class="fas fa-clipboard-list me-2" style="color: var(--primary);"></i>Estado del Inventario</h3>
                <div>
                    <select class="form-select form-select-sm" style="width: 150px;">
                        <option>Todos los productos</option>
                        <option>Stock bajo</option>
                        <option>Agotados</option>
                        <option>Con stock</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="users-table" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th class="text-center">Stock Actual</th>
                            <th class="text-center">Stock Mínimo</th>
                            <th class="text-center">Estado</th>
                            <th>Último Movimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>MART001</td>
                            <td>Martillo 16oz Truper</td>
                            <td>Herramientas</td>
                            <td class="text-center">45</td>
                            <td class="text-center">10</td>
                            <td class="text-center"><span class="status-badge status-active">Normal</span></td>
                            <td>16/02/2026</td>
                        </tr>
                        <tr>
                            <td>DEST002</td>
                            <td>Desarmador Phillips #2</td>
                            <td>Herramientas</td>
                            <td class="text-center">8</td>
                            <td class="text-center">15</td>
                            <td class="text-center"><span class="status-badge status-inactive" style="background: #f39c12;">Stock Bajo</span></td>
                            <td>15/02/2026</td>
                        </tr>
                        <tr>
                            <td>CEME001</td>
                            <td>Cemento Gris 50kg</td>
                            <td>Construcción</td>
                            <td class="text-center">0</td>
                            <td class="text-center">20</td>
                            <td class="text-center"><span class="status-badge status-inactive">Agotado</span></td>
                            <td>14/02/2026</td>
                        </tr>
                        <tr>
                            <td>PINT001</td>
                            <td>Pintura Blanca 4L</td>
                            <td>Pinturas</td>
                            <td class="text-center">12</td>
                            <td class="text-center">8</td>
                            <td class="text-center"><span class="status-badge status-active">Normal</span></td>
                            <td>16/02/2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===== TAB DE PRODUCTOS (OCULTO INICIALMENTE) ===== -->
    <div id="tab-productos" class="tab-content" style="display: none;">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
            <!-- Top productos más vendidos -->
            <div class="table-container card-container" style="padding: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-crown me-2" style="color: #f39c12;"></i>Más Vendidos</h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>1. Martillo 16oz</span>
                        <span style="font-weight: 600;">128 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>2. Cemento 50kg</span>
                        <span style="font-weight: 600;">95 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>3. Taladro Percutor</span>
                        <span style="font-weight: 600;">42 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>4. Cinta Aislante</span>
                        <span style="font-weight: 600;">38 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>5. Desarmador #2</span>
                        <span style="font-weight: 600;">35 uds</span>
                    </div>
                </div>
            </div>

            <!-- Top productos menos vendidos -->
            <div class="table-container card-container" style="padding: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-sad-tear me-2" style="color: #e74c3c;"></i>Menos Vendidos</h3>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>1. Sierra de Arco</span>
                        <span style="font-weight: 600;">3 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>2. Bomba de Agua</span>
                        <span style="font-weight: 600;">5 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>3. Llave Stillson</span>
                        <span style="font-weight: 600;">8 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>4. Multímetro</span>
                        <span style="font-weight: 600;">9 uds</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>5. Brocha 4"</span>
                        <span style="font-weight: 600;">12 uds</span>
                    </div>
                </div>
            </div>

            <!-- Productos por categoría -->
            <div class="table-container card-container" style="padding: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-chart-pie me-2" style="color: var(--primary);"></i>Distribución por Categoría</h3>
                <div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                        <span style="width: 80px;">Herramientas</span>
                        <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                            <div style="width: 35%; height: 8px; background: #3498db; border-radius: 4px;"></div>
                        </div>
                        <span>35%</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                        <span style="width: 80px;">Construcción</span>
                        <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                            <div style="width: 28%; height: 8px; background: #27ae60; border-radius: 4px;"></div>
                        </div>
                        <span>28%</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                        <span style="width: 80px;">Eléctrico</span>
                        <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                            <div style="width: 18%; height: 8px; background: #f39c12; border-radius: 4px;"></div>
                        </div>
                        <span>18%</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px; margin-bottom: 5px;">
                        <span style="width: 80px;">Pinturas</span>
                        <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                            <div style="width: 12%; height: 8px; background: #e74c3c; border-radius: 4px;"></div>
                        </div>
                        <span>12%</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 5px;">
                        <span style="width: 80px;">Fontanería</span>
                        <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                            <div style="width: 7%; height: 8px; background: #9b59b6; border-radius: 4px;"></div>
                        </div>
                        <span>7%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de productos -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-cubes me-2" style="color: var(--primary);"></i>Listado General de Productos</h3>
            <div class="table-responsive">
                <table class="users-table" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th class="text-center">Stock</th>
                            <th>Alta Rotación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>MART001</td>
                            <td>Martillo 16oz Truper</td>
                            <td>Herramientas</td>
                            <td>$289.50</td>
                            <td class="text-center">45</td>
                            <td><span class="status-badge status-active"><i class="fas fa-check"></i> Sí</span></td>
                        </tr>
                        <tr>
                            <td>DEST002</td>
                            <td>Desarmador Phillips #2</td>
                            <td>Herramientas</td>
                            <td>$42.50</td>
                            <td class="text-center">8</td>
                            <td><span class="status-badge status-inactive">No</span></td>
                        </tr>
                        <tr>
                            <td>CEME001</td>
                            <td>Cemento Gris 50kg</td>
                            <td>Construcción</td>
                            <td>$285.00</td>
                            <td class="text-center">0</td>
                            <td><span class="status-badge status-active"><i class="fas fa-check"></i> Sí</span></td>
                        </tr>
                        <tr>
                            <td>PINT001</td>
                            <td>Pintura Blanca 4L</td>
                            <td>Pinturas</td>
                            <td>$325.00</td>
                            <td class="text-center">12</td>
                            <td><span class="status-badge status-inactive">No</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===== TAB DE CLIENTES (OCULTO INICIALMENTE) ===== -->
    <div id="tab-clientes" class="tab-content" style="display: none;">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
            <div class="stat-card" style="padding: 15px;">
                <h3 style="font-size: 0.8rem; color: #7f8c8d;">Total Clientes</h3>
                <p style="font-size: 1.8rem; font-weight: 700; color: var(--primary);">1,245</p>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <h3 style="font-size: 0.8rem; color: #7f8c8d;">Clientes Activos</h3>
                <p style="font-size: 1.8rem; font-weight: 700; color: #27ae60;">892</p>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <h3 style="font-size: 0.8rem; color: #7f8c8d;">Nuevos (este mes)</h3>
                <p style="font-size: 1.8rem; font-weight: 700; color: #f39c12;">124</p>
            </div>
        </div>

        <!-- Top clientes -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-trophy me-2" style="color: #f39c12;"></i>Top 5 Clientes por Compras</h3>
            <div class="table-responsive">
                <table class="users-table" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>RFC</th>
                            <th>Compras</th>
                            <th>Total Gastado</th>
                            <th>Última Compra</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Juan Pérez Gómez</td>
                            <td>JPG-850101</td>
                            <td>15</td>
                            <td>$12,450</td>
                            <td>16/02/2026</td>
                        </tr>
                        <tr>
                            <td>María García López</td>
                            <td>MGL-920315</td>
                            <td>12</td>
                            <td>$9,820</td>
                            <td>15/02/2026</td>
                        </tr>
                        <tr>
                            <td>Carlos Rodríguez</td>
                            <td>CRL-780512</td>
                            <td>10</td>
                            <td>$8,340</td>
                            <td>14/02/2026</td>
                        </tr>
                        <tr>
                            <td>Ana Martínez Ruiz</td>
                            <td>AMR-890223</td>
                            <td>9</td>
                            <td>$7,250</td>
                            <td>16/02/2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===== TAB FINANCIERO (OCULTO INICIALMENTE) ===== -->
    <div id="tab-financiero" class="tab-content" style="display: none;">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
            <div class="stat-card" style="padding: 15px;">
                <h3 style="font-size: 0.8rem; color: #7f8c8d;">Ingresos</h3>
                <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">$185,420</p>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <h3 style="font-size: 0.8rem; color: #7f8c8d;">Egresos</h3>
                <p style="font-size: 1.5rem; font-weight: 700; color: #e74c3c;">$112,450</p>
            </div>
            <div class="stat-card" style="padding: 15px;">
                <h3 style="font-size: 0.8rem; color: #7f8c8d;">Utilidad Neta</h3>
                <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">$72,970</p>
            </div>
        </div>

        <!-- Resumen financiero -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-chart-line me-2" style="color: var(--primary);"></i>Resumen Financiero por Mes</h3>
            <div class="table-responsive">
                <table class="users-table" style="font-size: 0.75rem;">
                    <thead>
                        <tr>
                            <th>Mes</th>
                            <th class="text-right">Ingresos</th>
                            <th class="text-right">Egresos</th>
                            <th class="text-right">Utilidad</th>
                            <th class="text-center">Margen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Febrero 2026</td>
                            <td class="text-right">$185,420</td>
                            <td class="text-right">$112,450</td>
                            <td class="text-right" style="color: #27ae60;">$72,970</td>
                            <td class="text-center">39.4%</td>
                        </tr>
                        <tr>
                            <td>Enero 2026</td>
                            <td class="text-right">$164,850</td>
                            <td class="text-right">$102,300</td>
                            <td class="text-right" style="color: #27ae60;">$62,550</td>
                            <td class="text-center">37.9%</td>
                        </tr>
                        <tr>
                            <td>Diciembre 2025</td>
                            <td class="text-right">$152,200</td>
                            <td class="text-right">$95,800</td>
                            <td class="text-right" style="color: #27ae60;">$56,400</td>
                            <td class="text-center">37.1%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Botones de exportación rápida -->
    <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
        <button class="btn-export" onclick="exportarReporte('pdf')">
            <i class="fas fa-file-pdf me-2"></i>Exportar PDF
        </button>
        <button class="btn-export" onclick="exportarReporte('excel')">
            <i class="fas fa-file-excel me-2"></i>Exportar Excel
        </button>
        <button class="btn-add-user" onclick="enviarCorreo()">
            <i class="fas fa-envelope me-2"></i>Enviar por Correo
        </button>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
let tabActivo = 'ventas';

function cambiarTab(event, tab) {
    event.preventDefault();
    
    // Actualizar clases de los tabs
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Ocultar todos los contenidos
    document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
    });
    
    // Mostrar el tab seleccionado
    document.getElementById(`tab-${tab}`).style.display = 'block';
    tabActivo = tab;
    
    showToast(`Mostrando reporte de ${tab}`, 'info');
}

function aplicarFiltros() {
    showToast('Aplicando filtros...', 'info');
    setTimeout(() => {
        showToast('Reporte actualizado', 'success');
    }, 1000);
}

function limpiarFiltros() {
    showToast('Filtros limpiados', 'info');
}

function generarReporte() {
    showToast(`Generando reporte de ${tabActivo}...`, 'info');
    setTimeout(() => {
        showToast('Reporte generado exitosamente', 'success');
    }, 1500);
}

function programarReporte() {
    showToast('Programando reporte automático...', 'info');
    setTimeout(() => {
        showToast('Reporte programado para enviarse cada semana', 'success');
    }, 1000);
}

function exportarReporte(tipo) {
    showToast(`Exportando a ${tipo.toUpperCase()}...`, 'info');
    setTimeout(() => {
        showToast(`Reporte exportado a ${tipo.toUpperCase()}`, 'success');
    }, 1500);
}

function enviarCorreo() {
    showToast('Preparando envío por correo...', 'info');
    setTimeout(() => {
        showToast('Reporte enviado a administrador@ferreteria.com', 'success');
    }, 1500);
}

function showToast(message, type = 'info') {
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }

    const toastId = 'toast-' + Date.now();
    const bgColor = {
        'success': 'bg-success',
        'error': 'bg-danger',
        'warning': 'bg-warning',
        'info': 'bg-info'
    }[type] || 'bg-info';

    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgColor} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 2000 });
    toast.show();
    toastElement.addEventListener('hidden.bs.toast', function() { this.remove(); });
}

// Atajos de teclado
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'g') {
        e.preventDefault();
        generarReporte();
    } else if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        exportarReporte('pdf');
    } else if (e.ctrlKey && e.key === 'e') {
        e.preventDefault();
        exportarReporte('excel');
    }
});
</script>

<style>
.text-right {
    text-align: right;
}

.nav-tabs .nav-link {
    font-size: 0.8rem;
    padding: 8px 15px;
    color: #7f8c8d;
    border: none;
    border-bottom: 2px solid transparent;
}

.nav-tabs .nav-link:hover {
    border-bottom-color: var(--primary-light);
    color: var(--primary);
}

.nav-tabs .nav-link.active {
    border-bottom-color: var(--primary);
    color: var(--primary);
    font-weight: 600;
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>