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
    
    <!-- Barra superior -->
    <div class="filters-section" style="margin-bottom: 15px; padding: 12px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h4 style="color: var(--primary); margin: 0;">
                    <i class="fas fa-exchange-alt me-2"></i>Entradas y Salidas de Inventario
                </h4>
                <p style="font-size: 0.8rem; color: #7f8c8d; margin: 5px 0 0 0;">
                    <i class="fas fa-user me-1"></i> <?= $usuario ?> | 
                    <i class="fas fa-calendar-alt me-1"></i> <?= $fecha_actual ?> - <?= $hora_actual ?>
                </p>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-add-user" onclick="nuevoMovimiento('entrada')">
                    <i class="fas fa-arrow-down me-2"></i>Nueva Entrada
                </button>
                <button class="btn-export" onclick="nuevoMovimiento('salida')">
                    <i class="fas fa-arrow-up me-2"></i>Nueva Salida
                </button>
                <button class="btn-export" onclick="exportarMovimientos('excel')">
                    <i class="fas fa-file-excel me-2"></i>Exportar
                </button>
            </div>
        </div>
    </div>

    <!-- KPI Cards de movimientos -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Total Movimientos</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">1,245</p>
                    <p style="font-size: 0.7rem;">Este período</p>
                </div>
                <div class="stat-icon" style="background: rgba(52,152,219,0.1);">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Entradas</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">845</p>
                    <p style="font-size: 0.7rem;">68% del total</p>
                </div>
                <div class="stat-icon" style="background: rgba(46,204,113,0.1);">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Salidas</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #e74c3c;">400</p>
                    <p style="font-size: 0.7rem;">32% del total</p>
                </div>
                <div class="stat-icon" style="background: rgba(231,76,60,0.1);">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Productos Afectados</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12;">3,280</p>
                    <p style="font-size: 0.7rem;">Unidades totales</p>
                </div>
                <div class="stat-icon" style="background: rgba(243,156,18,0.1);">
                    <i class="fas fa-cubes"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros de búsqueda -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Desde</label>
                <input type="date" class="form-control" style="width: 140px;" value="2026-02-01">
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Hasta</label>
                <input type="date" class="form-control" style="width: 140px;" value="2026-02-16">
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Tipo</label>
                <select class="form-control" style="width: 120px;">
                    <option value="">Todos</option>
                    <option value="entrada">Entradas</option>
                    <option value="salida">Salidas</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Categoría</label>
                <select class="form-control" style="width: 150px;">
                    <option value="">Todas</option>
                    <option value="herramientas">Herramientas</option>
                    <option value="construccion">Construcción</option>
                    <option value="electrico">Material Eléctrico</option>
                    <option value="pinturas">Pinturas</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="font-size: 0.75rem; font-weight: 600;">Buscar producto</label>
                <div class="search-input" style="position: relative;">
                    <i class="fas fa-search search-icon" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #7f8c8d;"></i>
                    <input type="text" class="form-control" placeholder="Código o nombre del producto..." style="padding-left: 35px;">
                </div>
            </div>
            <div>
                <button class="btn-search" onclick="buscarMovimientos()">
                    <i class="fas fa-search me-1"></i>Buscar
                </button>
                <button class="btn-export" style="margin-left: 5px;" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>
        </div>
    </div>

    <!-- Gráfica de movimientos -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;">
                <i class="fas fa-chart-line me-2" style="color: var(--primary);"></i>
                Movimientos por Día - Últimos 7 días
            </h3>
            <div>
                <span class="badge badge-cashier" style="background: #27ae60;">Entradas</span>
                <span class="badge badge-cashier" style="background: #e74c3c;">Salidas</span>
            </div>
        </div>
        
        <div style="display: flex; align-items: flex-end; justify-content: space-around; height: 200px;">
            <!-- Lunes -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 90px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 45px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Lun</span>
                <span style="font-size: 0.65rem; display: block;">12/8</span>
            </div>
            
            <!-- Martes -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 105px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 55px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Mar</span>
                <span style="font-size: 0.65rem; display: block;">15/9</span>
            </div>
            
            <!-- Miércoles -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 120px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 65px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Mié</span>
                <span style="font-size: 0.65rem; display: block;">18/12</span>
            </div>
            
            <!-- Jueves -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 135px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 70px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Jue</span>
                <span style="font-size: 0.65rem; display: block;">22/14</span>
            </div>
            
            <!-- Viernes -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 150px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 85px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Vie</span>
                <span style="font-size: 0.65rem; display: block;">25/18</span>
            </div>
            
            <!-- Sábado -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 165px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 95px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Sáb</span>
                <span style="font-size: 0.65rem; display: block;">28/22</span>
            </div>
            
            <!-- Domingo -->
            <div style="text-align: center; width: 60px;">
                <div style="display: flex; gap: 5px; justify-content: center; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: #27ae60; height: 60px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #e74c3c; height: 25px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem;">Dom</span>
                <span style="font-size: 0.65rem; display: block;">8/3</span>
            </div>
        </div>
    </div>

    <!-- Tabla de movimientos -->
    <div class="table-container card-container" style="padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;">
                <i class="fas fa-list me-2" style="color: var(--primary);"></i>
                Historial de Movimientos
            </h3>
            <div>
                <span class="badge badge-cashier">1,245 registros</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha y Hora</th>
                        <th>Tipo</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="text-center">Cantidad</th>
                        <th>Unidad</th>
                        <th class="text-right">Precio Unit.</th>
                        <th class="text-right">Total</th>
                        <th>Usuario</th>
                        <th>Motivo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Movimiento 1 - Entrada -->
                    <tr>
                        <td><span class="badge badge-cashier">#MOV-00125</span></td>
                        <td>16/02/2026 10:30</td>
                        <td>
                            <span class="status-badge" style="background: #27ae60; color: white;">
                                <i class="fas fa-arrow-down"></i> Entrada
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>Martillo 16oz Truper</strong>
                                <small style="display: block; color: #7f8c8d;">MART001</small>
                            </div>
                        </td>
                        <td>Herramientas</td>
                        <td class="text-center">50</td>
                        <td>Piezas</td>
                        <td class="text-right">$289.50</td>
                        <td class="text-right" style="font-weight: 600;">$14,475.00</td>
                        <td>Admin</td>
                        <td>Compra a proveedor</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verMovimiento('MOV-00125')" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirMovimiento('MOV-00125')" title="Imprimir">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Movimiento 2 - Salida (Venta) -->
                    <tr>
                        <td><span class="badge badge-cashier">#MOV-00124</span></td>
                        <td>16/02/2026 11:45</td>
                        <td>
                            <span class="status-badge" style="background: #e74c3c; color: white;">
                                <i class="fas fa-arrow-up"></i> Salida
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>Desarmador Phillips #2</strong>
                                <small style="display: block; color: #7f8c8d;">DEST002</small>
                            </div>
                        </td>
                        <td>Herramientas</td>
                        <td class="text-center">3</td>
                        <td>Piezas</td>
                        <td class="text-right">$42.50</td>
                        <td class="text-right" style="font-weight: 600;">$127.50</td>
                        <td>Cajero</td>
                        <td>Venta #00125</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verMovimiento('MOV-00124')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirMovimiento('MOV-00124')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Movimiento 3 - Entrada -->
                    <tr>
                        <td><span class="badge badge-cashier">#MOV-00123</span></td>
                        <td>16/02/2026 09:15</td>
                        <td>
                            <span class="status-badge" style="background: #27ae60; color: white;">
                                <i class="fas fa-arrow-down"></i> Entrada
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>Cemento Gris 50kg</strong>
                                <small style="display: block; color: #7f8c8d;">CEME001</small>
                            </div>
                        </td>
                        <td>Construcción</td>
                        <td class="text-center">100</td>
                        <td>Bultos</td>
                        <td class="text-right">$285.00</td>
                        <td class="text-right" style="font-weight: 600;">$28,500.00</td>
                        <td>Admin</td>
                        <td>Reabastecimiento</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verMovimiento('MOV-00123')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirMovimiento('MOV-00123')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Movimiento 4 - Salida (Ajuste) -->
                    <tr>
                        <td><span class="badge badge-cashier">#MOV-00122</span></td>
                        <td>15/02/2026 16:20</td>
                        <td>
                            <span class="status-badge" style="background: #e74c3c; color: white;">
                                <i class="fas fa-arrow-up"></i> Salida
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>Pintura Blanca 4L</strong>
                                <small style="display: block; color: #7f8c8d;">PINT001</small>
                            </div>
                        </td>
                        <td>Pinturas</td>
                        <td class="text-center">2</td>
                        <td>Botes</td>
                        <td class="text-right">$325.00</td>
                        <td class="text-right" style="font-weight: 600;">$650.00</td>
                        <td>Admin</td>
                        <td>Ajuste por inventario</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verMovimiento('MOV-00122')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirMovimiento('MOV-00122')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Movimiento 5 - Entrada -->
                    <tr>
                        <td><span class="badge badge-cashier">#MOV-00121</span></td>
                        <td>15/02/2026 10:00</td>
                        <td>
                            <span class="status-badge" style="background: #27ae60; color: white;">
                                <i class="fas fa-arrow-down"></i> Entrada
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>Cinta Aislante</strong>
                                <small style="display: block; color: #7f8c8d;">CINT001</small>
                            </div>
                        </td>
                        <td>Eléctrico</td>
                        <td class="text-center">200</td>
                        <td>Piezas</td>
                        <td class="text-right">$22.50</td>
                        <td class="text-right" style="font-weight: 600;">$4,500.00</td>
                        <td>Admin</td>
                        <td>Compra a proveedor</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verMovimiento('MOV-00121')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirMovimiento('MOV-00121')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <div>
                <span class="badge badge-cashier">Mostrando 5 de 1,245 registros</span>
            </div>
            <div class="pagination-info">
                <button class="pagination-btn" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <span class="page-number">Página 1 de 249</span>
                <button class="pagination-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Resumen por tipo de movimiento -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px;">
        <!-- Top productos con más entradas -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-arrow-down me-2" style="color: #27ae60;"></i>
                Top 5 Productos con más Entradas
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">1</span>
                        <span style="font-weight: 600;">Cemento Gris 50kg</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">500 entradas</span><br>
                        <small>$142,500.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">2</span>
                        <span style="font-weight: 600;">Cinta Aislante</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">450 entradas</span><br>
                        <small>$10,125.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">3</span>
                        <span style="font-weight: 600;">Martillo 16oz</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">380 entradas</span><br>
                        <small>$110,010.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">4</span>
                        <span style="font-weight: 600;">Tubo PVC 1/2"</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">280 entradas</span><br>
                        <small>$23,800.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">5</span>
                        <span style="font-weight: 600;">Pintura Blanca 4L</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">200 entradas</span><br>
                        <small>$65,000.00</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top productos con más salidas -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-arrow-up me-2" style="color: #e74c3c;"></i>
                Top 5 Productos con más Salidas
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">1</span>
                        <span style="font-weight: 600;">Cemento Gris 50kg</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">320 salidas</span><br>
                        <small>$91,200.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">2</span>
                        <span style="font-weight: 600;">Martillo 16oz</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">280 salidas</span><br>
                        <small>$81,060.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">3</span>
                        <span style="font-weight: 600;">Cinta Aislante</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">250 salidas</span><br>
                        <small>$5,625.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">4</span>
                        <span style="font-weight: 600;">Desarmador #2</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">200 salidas</span><br>
                        <small>$8,500.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">5</span>
                        <span style="font-weight: 600;">Tubo PVC 1/2"</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">150 salidas</span><br>
                        <small>$12,750.00</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para nuevo movimiento -->
    <div class="modal fade" id="modalMovimiento" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" id="modalMovimientoHeader" style="background: #27ae60; color: white;">
                    <h5 class="modal-title" id="modalMovimientoTitulo">
                        <i class="fas fa-arrow-down me-2"></i>
                        Nueva Entrada de Inventario
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formMovimiento">
                        <!-- Selección de producto -->
                        <div class="form-group">
                            <label>Producto</label>
                            <div style="display: flex; gap: 10px;">
                                <select class="form-control" style="flex: 1;">
                                    <option value="">Buscar producto...</option>
                                    <option value="1">Martillo 16oz Truper</option>
                                    <option value="2">Desarmador Phillips #2</option>
                                    <option value="3">Cemento Gris 50kg</option>
                                    <option value="4">Pintura Blanca 4L</option>
                                </select>
                                <button class="btn-export" type="button">
                                    <i class="fas fa-barcode"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Detalles del movimiento -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-top: 15px;">
                            <div class="form-group">
                                <label>Cantidad</label>
                                <input type="number" class="form-control" value="1" min="1">
                            </div>
                            
                            <div class="form-group">
                                <label>Unidad</label>
                                <select class="form-control">
                                    <option>Piezas</option>
                                    <option>Bultos</option>
                                    <option>Botes</option>
                                    <option>Metros</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Precio Unitario</label>
                                <input type="text" class="form-control" value="$0.00">
                            </div>
                        </div>

                        <!-- Información adicional -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px;">
                            <div class="form-group">
                                <label>Proveedor (opcional)</label>
                                <select class="form-control">
                                    <option value="">Seleccionar proveedor...</option>
                                    <option value="1">Proveedor A</option>
                                    <option value="2">Proveedor B</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Fecha del movimiento</label>
                                <input type="date" class="form-control" value="2026-02-16">
                            </div>
                        </div>

                        <!-- Motivo -->
                        <div class="form-group" style="margin-top: 15px;">
                            <label>Motivo / Observaciones</label>
                            <textarea class="form-control" rows="2" placeholder="Ej: Compra a proveedor, ajuste de inventario, etc."></textarea>
                        </div>

                        <!-- Stock actual (solo lectura) -->
                        <div class="info-box" style="margin-top: 15px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span><i class="fas fa-info-circle"></i> Stock actual del producto:</span>
                                <span style="font-weight: 700;">45 unidades</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                                <span>Stock después del movimiento:</span>
                                <span style="font-weight: 700; color: #27ae60;" id="stockFinal">46 unidades</span>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" id="btnGuardarMovimiento" onclick="guardarMovimiento()">
                        <i class="fas fa-save me-1"></i>Registrar Movimiento
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
function nuevoMovimiento(tipo) {
    const modal = new bootstrap.Modal(document.getElementById('modalMovimiento'));
    const header = document.getElementById('modalMovimientoHeader');
    const titulo = document.getElementById('modalMovimientoTitulo');
    const btnGuardar = document.getElementById('btnGuardarMovimiento');
    
    if (tipo === 'entrada') {
        header.style.background = '#27ae60';
        titulo.innerHTML = '<i class="fas fa-arrow-down me-2"></i>Nueva Entrada de Inventario';
        btnGuardar.style.background = '#27ae60';
        btnGuardar.style.borderColor = '#27ae60';
    } else {
        header.style.background = '#e74c3c';
        titulo.innerHTML = '<i class="fas fa-arrow-up me-2"></i>Nueva Salida de Inventario';
        btnGuardar.style.background = '#e74c3c';
        btnGuardar.style.borderColor = '#e74c3c';
    }
    
    modal.show();
}

function buscarMovimientos() {
    showToast('Buscando movimientos...', 'info');
    setTimeout(() => {
        showToast('Búsqueda completada', 'success');
    }, 1000);
}

function limpiarFiltros() {
    showToast('Filtros limpiados', 'info');
}

function verMovimiento(id) {
    showToast(`Viendo detalle del movimiento ${id}`, 'info');
}

function imprimirMovimiento(id) {
    showToast(`Imprimiendo movimiento ${id}...`, 'info');
    setTimeout(() => {
        showToast('Movimiento enviado a impresora', 'success');
    }, 1000);
}

function exportarMovimientos(tipo) {
    showToast(`Exportando movimientos a ${tipo.toUpperCase()}...`, 'info');
    setTimeout(() => {
        showToast('Exportación completada', 'success');
    }, 1500);
}

function guardarMovimiento() {
    showToast('Registrando movimiento...', 'info');
    setTimeout(() => {
        showToast('Movimiento registrado exitosamente', 'success');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalMovimiento'));
        if (modal) modal.hide();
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
</script>

<style>
.text-right {
    text-align: right;
}

.status-badge {
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 3px;
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>