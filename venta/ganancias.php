<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';

// Datos de ejemplo para ganancias
$fecha_actual = date('d/m/Y');
$hora_actual = date('H:i A');
$usuario = "Administrador";
?>

<!-- Contenido principal -->
<div class="content-wrapper" style="padding: 15px;">
    
    <!-- Barra superior de filtros -->
    <div class="filters-section" style="margin-bottom: 15px; padding: 12px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h4 style="color: var(--primary); margin: 0 0 5px 0;">
                    <i class="fas fa-chart-line me-2"></i>Reporte de Ganancias
                </h4>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <span><i class="fas fa-calendar-alt me-1" style="color: var(--primary);"></i> <?= $fecha_actual ?> - <?= $hora_actual ?></span>
                    <span><i class="fas fa-user me-1" style="color: var(--primary);"></i> <?= $usuario ?></span>
                </div>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-export" onclick="exportarReporte('pdf')">
                    <i class="fas fa-file-pdf me-2"></i>PDF
                </button>
                <button class="btn-export" onclick="exportarReporte('excel')">
                    <i class="fas fa-file-excel me-2"></i>Excel
                </button>
                <button class="btn-add-user" onclick="imprimirReporte()">
                    <i class="fas fa-print me-2"></i>Imprimir
                </button>
            </div>
        </div>
        
        <!-- Filtros de fecha -->
        <div style="display: flex; gap: 15px; margin-top: 15px; flex-wrap: wrap;">
            <div style="display: flex; gap: 5px; align-items: center;">
                <label style="font-weight: 600; font-size: 0.8rem;">Desde:</label>
                <input type="date" class="form-control" style="width: 140px; height: 32px; font-size: 0.8rem;" value="2026-02-01">
            </div>
            <div style="display: flex; gap: 5px; align-items: center;">
                <label style="font-weight: 600; font-size: 0.8rem;">Hasta:</label>
                <input type="date" class="form-control" style="width: 140px; height: 32px; font-size: 0.8rem;" value="2026-02-16">
            </div>
            <div style="display: flex; gap: 5px; align-items: center;">
                <select class="form-control" style="width: 140px; height: 32px; font-size: 0.8rem;">
                    <option value="diario">Diario</option>
                    <option value="semanal" selected>Semanal</option>
                    <option value="mensual">Mensual</option>
                    <option value="anual">Anual</option>
                </select>
            </div>
            <button class="btn-search" style="height: 32px; padding: 0 15px;" onclick="filtrarGanancias()">
                <i class="fas fa-filter me-1"></i>Filtrar
            </button>
        </div>
    </div>

    <!-- KPI Cards de Ganancias -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
        <!-- Ventas Totales -->
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d; margin-bottom: 5px;">Ventas Totales</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin: 0;">$185,420</p>
                    <p style="font-size: 0.7rem; color: #2ecc71; margin-top: 5px;">
                        <i class="fas fa-arrow-up"></i> +12.5% vs período anterior
                    </p>
                </div>
                <div class="stat-icon" style="background: rgba(52, 152, 219, 0.1); color: var(--primary);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
        
        <!-- Costo de Ventas -->
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d; margin-bottom: 5px;">Costo de Ventas</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #e74c3c; margin: 0;">$112,450</p>
                    <p style="font-size: 0.7rem; color: #e74c3c; margin-top: 5px;">
                        <i class="fas fa-arrow-down"></i> -8.3% vs período anterior
                    </p>
                </div>
                <div class="stat-icon" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
        </div>
        
        <!-- Ganancia Bruta -->
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d; margin-bottom: 5px;">Ganancia Bruta</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60; margin: 0;">$72,970</p>
                    <p style="font-size: 0.7rem; color: #2ecc71; margin-top: 5px;">
                        <i class="fas fa-arrow-up"></i> +15.2% vs período anterior
                    </p>
                </div>
                <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #27ae60;">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>
        </div>
        
        <!-- Margen de Ganancia -->
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d; margin-bottom: 5px;">Margen de Ganancia</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12; margin: 0;">39.4%</p>
                    <p style="font-size: 0.7rem; color: #2ecc71; margin-top: 5px;">
                        <i class="fas fa-arrow-up"></i> +2.7% vs período anterior
                    </p>
                </div>
                <div class="stat-icon" style="background: rgba(243, 156, 18, 0.1); color: #f39c12;">
                    <i class="fas fa-percent"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfica de Ganancias (simulada) -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;"><i class="fas fa-chart-bar me-2" style="color: var(--primary);"></i>Evolución de Ganancias - Últimos 7 días</h3>
            <div>
                <span class="badge badge-cashier" style="font-size: 0.7rem;">Ventas</span>
                <span class="badge badge-admin" style="font-size: 0.7rem;">Ganancias</span>
            </div>
        </div>
        
        <!-- Gráfica de barras simulada -->
        <div style="display: flex; align-items: flex-end; justify-content: space-around; height: 180px; padding: 10px 0;">
            <!-- Lunes -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 120px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 45px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Lun</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$18.2k</span>
            </div>
            
            <!-- Martes -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 135px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 52px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Mar</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$20.5k</span>
            </div>
            
            <!-- Miércoles -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 140px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 55px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Mié</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$21.2k</span>
            </div>
            
            <!-- Jueves -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 148px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 58px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Jue</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$22.5k</span>
            </div>
            
            <!-- Viernes -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 155px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 62px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Vie</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$23.8k</span>
            </div>
            
            <!-- Sábado -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 165px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 68px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Sáb</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$25.1k</span>
            </div>
            
            <!-- Domingo -->
            <div style="display: flex; flex-direction: column; align-items: center; width: 60px;">
                <div style="display: flex; gap: 5px; align-items: flex-end; height: 150px;">
                    <div style="width: 20px; background: var(--primary); height: 90px; border-radius: 4px 4px 0 0;"></div>
                    <div style="width: 20px; background: #27ae60; height: 35px; border-radius: 4px 4px 0 0;"></div>
                </div>
                <span style="font-size: 0.7rem; margin-top: 5px;">Dom</span>
                <span style="font-size: 0.65rem; color: #7f8c8d;">$13.7k</span>
            </div>
        </div>
        
        <!-- Leyenda -->
        <div style="display: flex; justify-content: center; gap: 20px; margin-top: 10px;">
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 12px; height: 12px; background: var(--primary); border-radius: 2px;"></div>
                <span style="font-size: 0.7rem;">Ventas</span>
            </div>
            <div style="display: flex; align-items: center; gap: 5px;">
                <div style="width: 12px; height: 12px; background: #27ae60; border-radius: 2px;"></div>
                <span style="font-size: 0.7rem;">Ganancias</span>
            </div>
        </div>
    </div>

    <!-- Tabla de Ganancias por Producto/Categoría -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;"><i class="fas fa-table me-2" style="color: var(--primary);"></i>Ganancias por Categoría</h3>
            <div>
                <select class="form-select form-select-sm" style="width: 150px;">
                    <option>Por categoría</option>
                    <option>Por producto</option>
                    <option>Por marca</option>
                </select>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th class="text-right">Ventas</th>
                        <th class="text-right">Costo</th>
                        <th class="text-right">Ganancia</th>
                        <th class="text-center">Margen</th>
                        <th class="text-center">% Participación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge badge-cashier" style="font-size: 0.7rem;">Herramientas</span></td>
                        <td class="text-right">$45,280</td>
                        <td class="text-right">$28,150</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$17,130</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">37.8%</span>
                        </td>
                        <td class="text-center">24.5%</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-cashier" style="font-size: 0.7rem;">Material Eléctrico</span></td>
                        <td class="text-right">$38,450</td>
                        <td class="text-right">$24,320</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$14,130</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">36.7%</span>
                        </td>
                        <td class="text-center">20.8%</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-cashier" style="font-size: 0.7rem;">Construcción</span></td>
                        <td class="text-right">$52,890</td>
                        <td class="text-right">$32,450</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$20,440</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">38.6%</span>
                        </td>
                        <td class="text-center">28.5%</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-cashier" style="font-size: 0.7rem;">Pinturas</span></td>
                        <td class="text-right">$22,450</td>
                        <td class="text-right">$14,230</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$8,220</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">36.6%</span>
                        </td>
                        <td class="text-center">12.1%</td>
                    </tr>
                    <tr>
                        <td><span class="badge badge-cashier" style="font-size: 0.7rem;">Fontanería</span></td>
                        <td class="text-right">$26,350</td>
                        <td class="text-right">$17,300</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$9,050</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">34.4%</span>
                        </td>
                        <td class="text-center">14.1%</td>
                    </tr>
                </tbody>
                <tfoot style="background: #f8f9fa; font-weight: 700;">
                    <tr>
                        <td><strong>TOTALES</strong></td>
                        <td class="text-right"><strong>$185,420</strong></td>
                        <td class="text-right"><strong>$112,450</strong></td>
                        <td class="text-right" style="color: #27ae60;"><strong>$72,970</strong></td>
                        <td class="text-center"><strong>39.4%</strong></td>
                        <td class="text-center"><strong>100%</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Productos más rentables -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
        <!-- Top 5 productos por ganancia -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-trophy me-2" style="color: #f39c12;"></i>Top 5 Productos más Rentables</h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #f39c12; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">1</span>
                        <div>
                            <p style="font-weight: 600; margin: 0; font-size: 0.8rem;">Taladro Percutor 1/2"</p>
                            <small style="font-size: 0.65rem;">Volteck - 45 unidades</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 700; color: #27ae60; margin: 0; font-size: 0.8rem;">$18,450</p>
                        <small style="font-size: 0.65rem;">Margen: 42.5%</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #3498db; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">2</span>
                        <div>
                            <p style="font-weight: 600; margin: 0; font-size: 0.8rem;">Cemento Gris 50kg</p>
                            <small style="font-size: 0.65rem;">Cruz Azul - 128 unidades</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 700; color: #27ae60; margin: 0; font-size: 0.8rem;">$15,320</p>
                        <small style="font-size: 0.65rem;">Margen: 38.2%</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">3</span>
                        <div>
                            <p style="font-weight: 600; margin: 0; font-size: 0.8rem;">Juego de Llaves Allen</p>
                            <small style="font-size: 0.65rem;">Urrea - 36 juegos</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 700; color: #27ae60; margin: 0; font-size: 0.8rem;">$12,850</p>
                        <small style="font-size: 0.65rem;">Margen: 44.8%</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #9b59b6; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">4</span>
                        <div>
                            <p style="font-weight: 600; margin: 0; font-size: 0.8rem;">Pintura Blanca 4L</p>
                            <small style="font-size: 0.65rem;">Comex - 52 botes</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 700; color: #27ae60; margin: 0; font-size: 0.8rem;">$10,230</p>
                        <small style="font-size: 0.65rem;">Margen: 41.3%</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">5</span>
                        <div>
                            <p style="font-weight: 600; margin: 0; font-size: 0.8rem;">Multímetro Digital</p>
                            <small style="font-size: 0.65rem;">Volteck - 28 unidades</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-weight: 700; color: #27ae60; margin: 0; font-size: 0.8rem;">$8,920</p>
                        <small style="font-size: 0.65rem;">Margen: 47.2%</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gráfica de pastel (simulada) -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-chart-pie me-2" style="color: var(--primary);"></i>Distribución de Ganancias por Categoría</h3>
            
            <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
                <!-- Pastel simulado -->
                <div style="position: relative; width: 120px; height: 120px;">
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: conic-gradient(#3498db 0deg 88deg, #27ae60 88deg 173deg, #f39c12 173deg 245deg, #e74c3c 245deg 300deg, #9b59b6 300deg 360deg);"></div>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 50px; height: 50px; background: white; border-radius: 50%;"></div>
                </div>
                
                <!-- Leyenda -->
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                        <div style="width: 10px; height: 10px; background: #3498db; border-radius: 2px;"></div>
                        <span style="font-size: 0.7rem;">Herramientas (24.5%)</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                        <div style="width: 10px; height: 10px; background: #27ae60; border-radius: 2px;"></div>
                        <span style="font-size: 0.7rem;">Construcción (28.5%)</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                        <div style="width: 10px; height: 10px; background: #f39c12; border-radius: 2px;"></div>
                        <span style="font-size: 0.7rem;">Mat. Eléctrico (20.8%)</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                        <div style="width: 10px; height: 10px; background: #e74c3c; border-radius: 2px;"></div>
                        <span style="font-size: 0.7rem;">Pinturas (12.1%)</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 10px; height: 10px; background: #9b59b6; border-radius: 2px;"></div>
                        <span style="font-size: 0.7rem;">Fontanería (14.1%)</span>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 15px; text-align: center;">
                <p style="font-size: 0.75rem; margin: 0;">Ganancia total: <strong>$72,970</strong></p>
            </div>
        </div>
    </div>

    <!-- Comparativa mensual -->
    <div class="table-container card-container" style="padding: 15px;">
        <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;"><i class="fas fa-calendar-alt me-2" style="color: var(--primary);"></i>Comparativa Mensual</h3>
        
        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th class="text-right">Ventas</th>
                        <th class="text-right">Costo</th>
                        <th class="text-right">Ganancia</th>
                        <th class="text-center">Margen</th>
                        <th class="text-center">Variación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Febrero 2026</td>
                        <td class="text-right">$185,420</td>
                        <td class="text-right">$112,450</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$72,970</td>
                        <td class="text-center">39.4%</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">
                                <i class="fas fa-arrow-up"></i> +12.5%
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Enero 2026</td>
                        <td class="text-right">$164,850</td>
                        <td class="text-right">$102,300</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$62,550</td>
                        <td class="text-center">37.9%</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">
                                <i class="fas fa-arrow-up"></i> +8.3%
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Diciembre 2025</td>
                        <td class="text-right">$152,200</td>
                        <td class="text-right">$95,800</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$56,400</td>
                        <td class="text-center">37.1%</td>
                        <td class="text-center">
                            <span class="status-badge status-active" style="padding: 2px 8px;">
                                <i class="fas fa-arrow-up"></i> +5.2%
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Noviembre 2025</td>
                        <td class="text-right">$144,680</td>
                        <td class="text-right">$92,100</td>
                        <td class="text-right" style="font-weight: 600; color: #27ae60;">$52,580</td>
                        <td class="text-center">36.3%</td>
                        <td class="text-center">
                            <span class="status-badge status-inactive" style="padding: 2px 8px;">
                                <i class="fas fa-arrow-down"></i> -2.1%
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
function filtrarGanancias() {
    showToast('Filtrando datos de ganancias...', 'info');
    setTimeout(() => {
        showToast('Datos actualizados', 'success');
    }, 1000);
}

function exportarReporte(tipo) {
    if (tipo === 'pdf') {
        showToast('Generando reporte PDF...', 'info');
        setTimeout(() => {
            showToast('PDF generado exitosamente', 'success');
        }, 1500);
    } else if (tipo === 'excel') {
        showToast('Generando reporte Excel...', 'info');
        setTimeout(() => {
            showToast('Excel generado exitosamente', 'success');
        }, 1500);
    }
}

function imprimirReporte() {
    showToast('Preparando impresión...', 'info');
    setTimeout(() => {
        showToast('Reporte enviado a impresora', 'success');
    }, 1000);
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
    if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        imprimirReporte();
    } else if (e.ctrlKey && e.key === 'e') {
        e.preventDefault();
        exportarReporte('excel');
    } else if (e.ctrlKey && e.key === 'f') {
        e.preventDefault();
        filtrarGanancias();
    }
});
</script>

<style>
.text-right {
    text-align: right;
}

/* Ajustes para la gráfica de pastel */
.conic-gradient {
    background: conic-gradient(from 0deg, #3498db 0deg 88deg, #27ae60 88deg 173deg, #f39c12 173deg 245deg, #e74c3c 245deg 300deg, #9b59b6 300deg 360deg);
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>