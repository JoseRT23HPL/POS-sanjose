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
                    <i class="fas fa-truck me-2"></i>Servicios de Transporte
                </h4>
                <p style="font-size: 0.8rem; color: #7f8c8d; margin: 5px 0 0 0;">
                    <i class="fas fa-user me-1"></i> <?= $usuario ?> | 
                    <i class="fas fa-calendar-alt me-1"></i> <?= $fecha_actual ?> - <?= $hora_actual ?>
                </p>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-add-user" onclick="nuevoServicio()">
                    <i class="fas fa-plus-circle me-2"></i>Nuevo Servicio
                </button>
                <button class="btn-export" onclick="exportarServicios('excel')">
                    <i class="fas fa-file-excel me-2"></i>Exportar
                </button>
                <button class="btn-export" onclick="programarRuta()">
                    <i class="fas fa-route me-2"></i>Programar Ruta
                </button>
            </div>
        </div>
    </div>

    <!-- KPI Cards de transporte -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Servicios del Día</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">12</p>
                    <p style="font-size: 0.7rem;">+3 vs ayer</p>
                </div>
                <div class="stat-icon" style="background: rgba(52,152,219,0.1);">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Pendientes</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12;">5</p>
                    <p style="font-size: 0.7rem;">Por programar</p>
                </div>
                <div class="stat-icon" style="background: rgba(243,156,18,0.1);">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">En Progreso</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #3498db;">4</p>
                    <p style="font-size: 0.7rem;">Vehículos en ruta</p>
                </div>
                <div class="stat-icon" style="background: rgba(52,152,219,0.1);">
                    <i class="fas fa-road"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Completados</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">8</p>
                    <p style="font-size: 0.7rem;">Hoy</p>
                </div>
                <div class="stat-icon" style="background: rgba(46,204,113,0.1);">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros de búsqueda -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Fecha</label>
                <input type="date" class="form-control" style="width: 140px;" value="2026-02-16">
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Estado</label>
                <select class="form-control" style="width: 130px;">
                    <option value="">Todos</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="en_progreso">En Progreso</option>
                    <option value="completado">Completado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Vehículo</label>
                <select class="form-control" style="width: 150px;">
                    <option value="">Todos</option>
                    <option value="1">Revolution 001</option>
                    <option value="2">Revolution 002</option>
                    <option value="3">Volteo 001</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Chofer</label>
                <select class="form-control" style="width: 150px;">
                    <option value="">Todos</option>
                    <option value="1">Juan Pérez</option>
                    <option value="2">Carlos López</option>
                    <option value="3">Pedro Ramírez</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="font-size: 0.75rem; font-weight: 600;">Buscar</label>
                <div class="search-input" style="position: relative;">
                    <i class="fas fa-search search-icon" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #7f8c8d;"></i>
                    <input type="text" class="form-control" placeholder="Cliente, dirección o material..." style="padding-left: 35px;">
                </div>
            </div>
            <div>
                <button class="btn-search" onclick="buscarServicios()">
                    <i class="fas fa-search me-1"></i>Buscar
                </button>
                <button class="btn-export" style="margin-left: 5px;" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>
        </div>
    </div>

    <!-- Tabla de servicios -->
    <div class="table-container card-container" style="padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;">
                <i class="fas fa-list me-2" style="color: var(--primary);"></i>
                Servicios de Transporte
            </h3>
            <div>
                <span class="badge badge-cashier">12 servicios hoy</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th>ID Servicio</th>
                        <th>Cliente</th>
                        <th>Material</th>
                        <th>Cantidad</th>
                        <th>Dirección de Entrega</th>
                        <th>Vehículo</th>
                        <th>Chofer</th>
                        <th>Horario</th>
                        <th>Estado</th>
                        <th class="text-right">Costo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Servicio 1 - Pendiente -->
                    <tr>
                        <td><span class="badge badge-cashier">#TR-00125</span></td>
                        <td>
                            <div>
                                <strong>Constructora del Norte</strong>
                                <small style="display: block; color: #7f8c8d;">Tel: 555-1234</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: #d35400; color: white;">Grava 3/4"</span>
                        </td>
                        <td>7 m³</td>
                        <td>Av. Industrial #123, Parque Industrial</td>
                        <td>Revolution 001</td>
                        <td>Juan Pérez</td>
                        <td>
                            <div>
                                <span>14:30</span>
                                <small style="display: block; color: #7f8c8d;">16/02/2026</small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #f39c12; color: white;">
                                <i class="fas fa-clock"></i> Pendiente
                            </span>
                        </td>
                        <td class="text-right">$2,500.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verServicio('TR-00125')" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarServicio('TR-00125')" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="iniciarServicio('TR-00125')" title="Iniciar">
                                <i class="fas fa-play"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Servicio 2 - En Progreso -->
                    <tr>
                        <td><span class="badge badge-cashier">#TR-00124</span></td>
                        <td>
                            <div>
                                <strong>Materiales García</strong>
                                <small style="display: block; color: #7f8c8d;">Tel: 555-5678</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: #7f8c8d; color: white;">Arena</span>
                        </td>
                        <td>10 m³</td>
                        <td>Calle 5 #45, Col. Centro</td>
                        <td>Revolution 002</td>
                        <td>Carlos López</td>
                        <td>
                            <div>
                                <span>10:00</span>
                                <small style="display: block; color: #7f8c8d;">16/02/2026</small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #3498db; color: white;">
                                <i class="fas fa-truck"></i> En Progreso
                            </span>
                        </td>
                        <td class="text-right">$3,200.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verServicio('TR-00124')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarServicio('TR-00124')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="completarServicio('TR-00124')" title="Completar">
                                <i class="fas fa-check"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Servicio 3 - Pendiente (Cemento) -->
                    <tr>
                        <td><span class="badge badge-cashier">#TR-00123</span></td>
                        <td>
                            <div>
                                <strong>Inmobiliaria CDMX</strong>
                                <small style="display: block; color: #7f8c8d;">Tel: 555-9012</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: #95a5a6; color: white;">Cemento</span>
                        </td>
                        <td>50 bultos</td>
                        <td>Av. Reforma #789, Col. Juárez</td>
                        <td>Volteo 001</td>
                        <td>Pedro Ramírez</td>
                        <td>
                            <div>
                                <span>12:00</span>
                                <small style="display: block; color: #7f8c8d;">16/02/2026</small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #f39c12; color: white;">
                                <i class="fas fa-clock"></i> Pendiente
                            </span>
                        </td>
                        <td class="text-right">$1,800.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verServicio('TR-00123')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarServicio('TR-00123')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="iniciarServicio('TR-00123')">
                                <i class="fas fa-play"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Servicio 4 - Completado -->
                    <tr>
                        <td><span class="badge badge-cashier">#TR-00122</span></td>
                        <td>
                            <div>
                                <strong>Construrama</strong>
                                <small style="display: block; color: #7f8c8d;">Tel: 555-3456</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: #e67e22; color: white;">Varilla 3/8"</span>
                        </td>
                        <td>200 piezas</td>
                        <td>Periférico Sur #2345, Col. Del Valle</td>
                        <td>Revolution 001</td>
                        <td>Juan Pérez</td>
                        <td>
                            <div>
                                <span>09:00</span>
                                <small style="display: block; color: #7f8c8d;">16/02/2026</small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #27ae60; color: white;">
                                <i class="fas fa-check-circle"></i> Completado
                            </span>
                        </td>
                        <td class="text-right">$2,100.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verServicio('TR-00122')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirTicket('TR-00122')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Servicio 5 - Varilla y Cemento -->
                    <tr>
                        <td><span class="badge badge-cashier">#TR-00121</span></td>
                        <td>
                            <div>
                                <strong>Obras y Proyectos</strong>
                                <small style="display: block; color: #7f8c8d;">Tel: 555-7890</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background: #95a5a6; color: white;">Cemento</span>
                            <span class="badge" style="background: #e67e22; color: white;">Varilla</span>
                        </td>
                        <td>100 bultos<br>150 piezas</td>
                        <td>Carretera México-Toluca Km 15, Bodega 3</td>
                        <td>Volteo 001</td>
                        <td>Pedro Ramírez</td>
                        <td>
                            <div>
                                <span>16:00</span>
                                <small style="display: block; color: #7f8c8d;">16/02/2026</small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #f39c12; color: white;">
                                <i class="fas fa-clock"></i> Pendiente
                            </span>
                        </td>
                        <td class="text-right">$3,500.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verServicio('TR-00121')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarServicio('TR-00121')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="iniciarServicio('TR-00121')">
                                <i class="fas fa-play"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <div>
                <span class="badge badge-cashier">Mostrando 5 de 12 servicios</span>
            </div>
            <div class="pagination-info">
                <button class="pagination-btn" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <span class="page-number">Página 1 de 3</span>
                <button class="pagination-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Sección de vehículos y choferes -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px;">
        <!-- Vehículos disponibles -->
        <div class="table-container card-container" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="font-size: 0.9rem; margin: 0;">
                    <i class="fas fa-truck me-2" style="color: var(--primary);"></i>
                    Vehículos Disponibles
                </h3>
                <button class="btn-export" style="padding: 3px 10px;" onclick="agregarVehiculo()">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px; background: #f8f9fa; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: #27ae60; width: 8px; height: 8px; border-radius: 50%;"></div>
                        <div>
                            <span style="font-weight: 600;">Revolution 001</span>
                            <small style="display: block; color: #7f8c8d;">Capacidad: 7 m³</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem;">Chofer: Juan Pérez</span><br>
                        <small style="color: #27ae60;">Disponible</small>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px; background: #f8f9fa; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: #f39c12; width: 8px; height: 8px; border-radius: 50%;"></div>
                        <div>
                            <span style="font-weight: 600;">Revolution 002</span>
                            <small style="display: block; color: #7f8c8d;">Capacidad: 7 m³</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem;">Chofer: Carlos López</span><br>
                        <small style="color: #f39c12;">En ruta</small>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px; background: #f8f9fa; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: #27ae60; width: 8px; height: 8px; border-radius: 50%;"></div>
                        <div>
                            <span style="font-weight: 600;">Volteo 001</span>
                            <small style="display: block; color: #7f8c8d;">Capacidad: 14 m³</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem;">Chofer: Pedro Ramírez</span><br>
                        <small style="color: #27ae60;">Disponible</small>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px; background: #f8f9fa; border-radius: 5px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: #27ae60; width: 8px; height: 8px; border-radius: 50%;"></div>
                        <div>
                            <span style="font-weight: 600;">Volteo 002</span>
                            <small style="display: block; color: #7f8c8d;">Capacidad: 14 m³</small>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem;">Chofer: Luis Fernández</span><br>
                        <small style="color: #27ae60;">Disponible</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen de materiales transportados -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-chart-pie me-2" style="color: var(--primary);"></i>
                Materiales Transportados Hoy
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 80px;">Grava</span>
                    <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                        <div style="width: 45%; height: 8px; background: #d35400; border-radius: 4px;"></div>
                    </div>
                    <span>28 m³</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 80px;">Arena</span>
                    <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                        <div style="width: 35%; height: 8px; background: #7f8c8d; border-radius: 4px;"></div>
                    </div>
                    <span>22 m³</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 80px;">Cemento</span>
                    <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                        <div style="width: 60%; height: 8px; background: #95a5a6; border-radius: 4px;"></div>
                    </div>
                    <span>320 bultos</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="width: 80px;">Varilla</span>
                    <div style="flex: 1; height: 8px; background: #ecf0f1; border-radius: 4px;">
                        <div style="width: 40%; height: 8px; background: #e67e22; border-radius: 4px;"></div>
                    </div>
                    <span>580 piezas</span>
                </div>
            </div>
            
            <div style="margin-top: 20px;">
                <div class="quick-stat">
                    <div class="quick-stat-icon" style="background: rgba(52,152,219,0.1);">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4>Total en servicios</h4>
                        <p class="quick-stat-value">$13,100.00</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para nuevo servicio -->
    <div class="modal fade" id="modalServicio" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-truck me-2"></i>
                        Nuevo Servicio de Transporte
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formServicio">
                        <!-- Datos del cliente -->
                        <h6 style="font-size: 0.85rem; margin-bottom: 15px;">Datos del Cliente</h6>
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label>Cliente</label>
                                <select class="form-control">
                                    <option value="">Seleccionar cliente...</option>
                                    <option value="1">Constructora del Norte</option>
                                    <option value="2">Materiales García</option>
                                    <option value="3">Inmobiliaria CDMX</option>
                                    <option value="4">Construrama</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" value="555-1234">
                            </div>
                            <div class="form-group">
                                <label>Contacto</label>
                                <input type="text" class="form-control" value="Ing. Juan Pérez">
                            </div>
                        </div>

                        <!-- Dirección de entrega -->
                        <div class="form-group" style="margin-top: 15px;">
                            <label>Dirección de Entrega</label>
                            <input type="text" class="form-control" value="Av. Industrial #123, Parque Industrial">
                        </div>

                        <!-- Materiales -->
                        <h6 style="font-size: 0.85rem; margin: 20px 0 15px 0;">Materiales a Transportar</h6>
                        
                        <!-- Material 1 -->
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px;">
                            <select class="form-control">
                                <option value="grava">Grava 3/4"</option>
                                <option value="arena">Arena</option>
                                <option value="cemento">Cemento</option>
                                <option value="varilla">Varilla 3/8"</option>
                            </select>
                            <input type="text" class="form-control" placeholder="Cantidad" value="7">
                            <select class="form-control">
                                <option>m³</option>
                                <option>bultos</option>
                                <option>piezas</option>
                                <option>toneladas</option>
                            </select>
                            <input type="text" class="form-control" placeholder="Precio" value="2500">
                            <button class="btn-action btn-delete" style="width: 35px; height: 35px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                        <!-- Material 2 -->
                        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px;">
                            <select class="form-control">
                                <option value="grava">Grava 3/4"</option>
                                <option value="arena" selected>Arena</option>
                                <option value="cemento">Cemento</option>
                                <option value="varilla">Varilla 3/8"</option>
                            </select>
                            <input type="text" class="form-control" placeholder="Cantidad" value="10">
                            <select class="form-control">
                                <option>m³</option>
                                <option>bultos</option>
                                <option>piezas</option>
                                <option>toneladas</option>
                            </select>
                            <input type="text" class="form-control" placeholder="Precio" value="3200">
                            <button class="btn-action btn-delete" style="width: 35px; height: 35px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                        <button class="btn-export" style="margin-top: 10px;" onclick="agregarMaterial()">
                            <i class="fas fa-plus me-1"></i>Agregar otro material
                        </button>

                        <!-- Asignación de vehículo -->
                        <h6 style="font-size: 0.85rem; margin: 20px 0 15px 0;">Asignación de Transporte</h6>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label>Vehículo</label>
                                <select class="form-control">
                                    <option value="">Seleccionar...</option>
                                    <option value="1">Revolution 001 (7 m³)</option>
                                    <option value="2">Revolution 002 (7 m³)</option>
                                    <option value="3">Volteo 001 (14 m³)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Chofer</label>
                                <select class="form-control">
                                    <option value="">Seleccionar...</option>
                                    <option value="1">Juan Pérez</option>
                                    <option value="2">Carlos López</option>
                                    <option value="3">Pedro Ramírez</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Horario</label>
                                <input type="time" class="form-control" value="14:30">
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="form-group" style="margin-top: 15px;">
                            <label>Observaciones</label>
                            <textarea class="form-control" rows="2" placeholder="Instrucciones especiales para la entrega..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" onclick="guardarServicio()">
                        <i class="fas fa-save me-1"></i>Registrar Servicio
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
function nuevoServicio() {
    const modal = new bootstrap.Modal(document.getElementById('modalServicio'));
    modal.show();
}

function buscarServicios() {
    showToast('Buscando servicios...', 'info');
    setTimeout(() => {
        showToast('Búsqueda completada', 'success');
    }, 1000);
}

function limpiarFiltros() {
    showToast('Filtros limpiados', 'info');
}

function verServicio(id) {
    showToast(`Viendo detalle del servicio ${id}`, 'info');
}

function editarServicio(id) {
    showToast(`Editando servicio ${id}`, 'info');
}

function iniciarServicio(id) {
    if (confirm(`¿Iniciar el servicio ${id}?`)) {
        showToast(`Servicio ${id} iniciado`, 'success');
    }
}

function completarServicio(id) {
    if (confirm(`¿Marcar como completado el servicio ${id}?`)) {
        showToast(`Servicio ${id} completado`, 'success');
    }
}

function imprimirTicket(id) {
    showToast(`Imprimiendo ticket del servicio ${id}...`, 'info');
    setTimeout(() => {
        showToast('Ticket enviado a impresora', 'success');
    }, 1000);
}

function exportarServicios(tipo) {
    showToast(`Exportando servicios a ${tipo.toUpperCase()}...`, 'info');
    setTimeout(() => {
        showToast('Exportación completada', 'success');
    }, 1500);
}

function programarRuta() {
    showToast('Abriendo programador de rutas...', 'info');
    setTimeout(() => {
        showToast('Ruta programada exitosamente', 'success');
    }, 1500);
}

function agregarVehiculo() {
    showToast('Formulario para nuevo vehículo', 'info');
}

function agregarMaterial() {
    showToast('Nuevo material agregado', 'success');
}

function guardarServicio() {
    showToast('Registrando servicio...', 'info');
    setTimeout(() => {
        showToast('Servicio registrado exitosamente', 'success');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalServicio'));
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

.badge {
    padding: 3px 6px;
    border-radius: 4px;
    font-size: 0.7rem;
}

.quick-stat {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.quick-stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>