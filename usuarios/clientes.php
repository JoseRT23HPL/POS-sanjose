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
                    <i class="fas fa-users me-2"></i>Gestión de Clientes
                </h4>
                <p style="font-size: 0.8rem; color: #7f8c8d; margin: 5px 0 0 0;">
                    <i class="fas fa-user me-1"></i> <?= $usuario ?> | 
                    <i class="fas fa-calendar-alt me-1"></i> <?= $fecha_actual ?> - <?= $hora_actual ?>
                </p>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-add-user" onclick="nuevoCliente()">
                    <i class="fas fa-user-plus me-2"></i>Nuevo Cliente
                </button>
                <button class="btn-export" onclick="exportarClientes('excel')">
                    <i class="fas fa-file-excel me-2"></i>Exportar
                </button>
                <button class="btn-export" onclick="importarClientes()">
                    <i class="fas fa-file-import me-2"></i>Importar
                </button>
            </div>
        </div>
    </div>

    <!-- KPI Cards de clientes -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Total Clientes</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">1,245</p>
                </div>
                <div class="stat-icon" style="background: rgba(52,152,219,0.1);">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Activos</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">1,128</p>
                </div>
                <div class="stat-icon" style="background: rgba(46,204,113,0.1);">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Nuevos (este mes)</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12;">124</p>
                </div>
                <div class="stat-icon" style="background: rgba(243,156,18,0.1);">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Clientes Frecuentes</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #9b59b6;">342</p>
                </div>
                <div class="stat-icon" style="background: rgba(155,89,182,0.1);">
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros de búsqueda -->
    <div class="table-container card-container" style="margin-bottom: 20px; padding: 15px;">
        <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 2;">
                <label style="font-size: 0.75rem; font-weight: 600;">Buscar Cliente</label>
                <div class="search-input" style="position: relative;">
                    <i class="fas fa-search search-icon" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #7f8c8d;"></i>
                    <input type="text" class="form-control" placeholder="Nombre, RFC, teléfono o email..." style="padding-left: 35px;">
                </div>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Tipo</label>
                <select class="form-control" style="width: 150px;">
                    <option value="">Todos</option>
                    <option value="persona">Persona Física</option>
                    <option value="moral">Persona Moral</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Estado</label>
                <select class="form-control" style="width: 130px;">
                    <option value="">Todos</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Crédito</label>
                <select class="form-control" style="width: 140px;">
                    <option value="">Todos</option>
                    <option value="con_credito">Con crédito</option>
                    <option value="sin_credito">Sin crédito</option>
                </select>
            </div>
            <div style="flex: 1; text-align: right;">
                <button class="btn-search" onclick="buscarClientes()">
                    <i class="fas fa-search me-1"></i>Buscar
                </button>
                <button class="btn-export" style="margin-left: 5px;" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>
        </div>
        
        <!-- Filtros rápidos -->
        <div style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">
            <span class="badge badge-cashier" style="cursor: pointer;" onclick="filtrarRapido('hoy')">Cumpleaños hoy</span>
            <span class="badge badge-cashier" style="cursor: pointer;" onclick="filtrarRapido('semana')">Cumpleaños esta semana</span>
            <span class="badge badge-cashier" style="cursor: pointer;" onclick="filtrarRapido('compras')">Mayores compradores</span>
            <span class="badge badge-cashier" style="cursor: pointer;" onclick="filtrarRapido('inactivos')">Inactivos > 3 meses</span>
        </div>
    </div>

    <!-- Tabla de clientes -->
    <div class="table-container card-container" style="padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;">
                <i class="fas fa-list me-2" style="color: var(--primary);"></i>
                Listado de Clientes
            </h3>
            <div>
                <span class="badge badge-cashier">1,245 registros</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th style="width: 30px;">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>Cliente</th>
                        <th>RFC</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Crédito</th>
                        <th class="text-center">Compras</th>
                        <th class="text-right">Saldo</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Cliente 1 - Persona Física -->
                    <tr>
                        <td>
                            <input type="checkbox" class="cliente-checkbox" value="1">
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar" style="background: rgba(52,152,219,0.1); color: #3498db;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <strong>Juan Pérez Gómez</strong><br>
                                    <small style="font-size: 0.65rem;">ID: CL-001</small>
                                </div>
                            </div>
                        </td>
                        <td>JPG-850101</td>
                        <td>555-123-4567</td>
                        <td>juan.perez@email.com</td>
                        <td>
                            <span class="badge badge-cashier">Física</span>
                        </td>
                        <td>
                            <span class="badge badge-cashier">$5,000</span>
                        </td>
                        <td class="text-center">15</td>
                        <td class="text-right" style="color: #27ae60;">$0.00</td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i> Activo
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCliente('CL-001')" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCliente('CL-001')" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="historialCliente('CL-001')" title="Historial">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Cliente 2 - Persona Moral -->
                    <tr>
                        <td>
                            <input type="checkbox" class="cliente-checkbox" value="2">
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar" style="background: rgba(46,204,113,0.1); color: #27ae60;">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <strong>Constructora del Norte S.A.</strong><br>
                                    <small style="font-size: 0.65rem;">ID: CL-045</small>
                                </div>
                            </div>
                        </td>
                        <td>CDN-890123</td>
                        <td>555-987-6543</td>
                        <td>ventas@constructora.com</td>
                        <td>
                            <span class="badge badge-admin">Moral</span>
                        </td>
                        <td>
                            <span class="badge badge-admin">$50,000</span>
                        </td>
                        <td class="text-center">42</td>
                        <td class="text-right" style="color: #e74c3c;">$12,450.00</td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i> Activo
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCliente('CL-045')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCliente('CL-045')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="historialCliente('CL-045')">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Cliente 3 - Persona Física con crédito -->
                    <tr>
                        <td>
                            <input type="checkbox" class="cliente-checkbox" value="3">
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar" style="background: rgba(155,89,182,0.1); color: #9b59b6;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <strong>María García López</strong><br>
                                    <small style="font-size: 0.65rem;">ID: CL-023</small>
                                </div>
                            </div>
                        </td>
                        <td>MGL-920315</td>
                        <td>555-234-5678</td>
                        <td>maria.garcia@email.com</td>
                        <td>
                            <span class="badge badge-cashier">Física</span>
                        </td>
                        <td>
                            <span class="badge badge-cashier">$10,000</span>
                        </td>
                        <td class="text-center">12</td>
                        <td class="text-right" style="color: #e74c3c;">$3,250.00</td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i> Activo
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCliente('CL-023')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCliente('CL-023')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="historialCliente('CL-023')">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Cliente 4 - Inactivo -->
                    <tr>
                        <td>
                            <input type="checkbox" class="cliente-checkbox" value="4">
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar" style="background: rgba(231,76,60,0.1); color: #e74c3c;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <strong>Carlos Rodríguez</strong><br>
                                    <small style="font-size: 0.65rem;">ID: CL-067</small>
                                </div>
                            </div>
                        </td>
                        <td>CRL-780512</td>
                        <td>555-345-6789</td>
                        <td>carlos.r@email.com</td>
                        <td>
                            <span class="badge badge-cashier">Física</span>
                        </td>
                        <td>
                            <span class="badge badge-cashier">$0</span>
                        </td>
                        <td class="text-center">3</td>
                        <td class="text-right">$0.00</td>
                        <td>
                            <span class="status-badge status-inactive">
                                <i class="fas fa-circle"></i> Inactivo
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCliente('CL-067')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCliente('CL-067')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="historialCliente('CL-067')">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Cliente 5 - Mayor comprador -->
                    <tr>
                        <td>
                            <input type="checkbox" class="cliente-checkbox" value="5">
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar" style="background: rgba(243,156,18,0.1); color: #f39c12;">
                                    <i class="fas fa-crown"></i>
                                </div>
                                <div>
                                    <strong>Ana Martínez Ruiz</strong><br>
                                    <small style="font-size: 0.65rem;">ID: CL-089</small>
                                </div>
                            </div>
                        </td>
                        <td>AMR-890223</td>
                        <td>555-456-7890</td>
                        <td>ana.martinez@email.com</td>
                        <td>
                            <span class="badge badge-cashier">Física</span>
                        </td>
                        <td>
                            <span class="badge badge-admin">$20,000</span>
                        </td>
                        <td class="text-center">45</td>
                        <td class="text-right" style="color: #27ae60;">$0.00</td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i> Activo
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCliente('CL-089')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCliente('CL-089')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="historialCliente('CL-089')">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Acciones masivas -->
        <div class="bulk-actions" style="margin-top: 15px;">
            <div class="bulk-selection">
                <span id="selectedCount">0 clientes seleccionados</span>
            </div>
            <div class="bulk-buttons">
                <button class="btn-bulk btn-bulk-activate" disabled>
                    <i class="fas fa-user-check me-2"></i>Activar
                </button>
                <button class="btn-bulk btn-bulk-deactivate" disabled>
                    <i class="fas fa-user-slash me-2"></i>Desactivar
                </button>
                <button class="btn-bulk btn-bulk-delete" disabled>
                    <i class="fas fa-envelope me-2"></i>Enviar correo
                </button>
            </div>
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

    <!-- Sección de clientes destacados -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px;">
        <!-- Top 5 clientes por compras -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-trophy me-2" style="color: #f39c12;"></i>
                Top 5 Clientes por Compras
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #f39c12; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">1</span>
                        <span style="font-weight: 600;">Ana Martínez Ruiz</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">45 compras</span><br>
                        <small>$45,230.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #3498db; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">2</span>
                        <span style="font-weight: 600;">Constructora del Norte</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">42 compras</span><br>
                        <small>$38,450.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #27ae60; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">3</span>
                        <span style="font-weight: 600;">Juan Pérez Gómez</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">15 compras</span><br>
                        <small>$12,450.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #9b59b6; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">4</span>
                        <span style="font-weight: 600;">María García López</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">12 compras</span><br>
                        <small>$8,920.00</small>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 5px 0;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="badge" style="background: #e74c3c; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">5</span>
                        <span style="font-weight: 600;">Roberto Sánchez</span>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-weight: 700;">10 compras</span><br>
                        <small>$7,450.00</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cumpleaños del mes -->
        <div class="table-container card-container" style="padding: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-birthday-cake me-2" style="color: #e74c3c;"></i>
                Cumpleaños de Febrero
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 10px; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <span class="badge badge-cashier" style="font-size: 0.7rem;">Hoy</span>
                    <span style="font-weight: 600;">María García López</span>
                    <span style="margin-left: auto; color: #7f8c8d;">16 Feb</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <span class="badge badge-cashier" style="font-size: 0.7rem;">Mañana</span>
                    <span style="font-weight: 600;">Carlos Rodríguez</span>
                    <span style="margin-left: auto; color: #7f8c8d;">17 Feb</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <span></span>
                    <span style="font-weight: 600;">Ana Martínez Ruiz</span>
                    <span style="margin-left: auto; color: #7f8c8d;">20 Feb</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px; padding: 5px 0; border-bottom: 1px solid #eee;">
                    <span></span>
                    <span style="font-weight: 600;">Roberto Sánchez</span>
                    <span style="margin-left: auto; color: #7f8c8d;">25 Feb</span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px; padding: 5px 0;">
                    <span></span>
                    <span style="font-weight: 600;">Laura Fernández</span>
                    <span style="margin-left: auto; color: #7f8c8d;">28 Feb</span>
                </div>
            </div>
            
            <div style="margin-top: 15px;">
                <button class="btn-export" style="width: 100%;" onclick="enviarFelicitaciones()">
                    <i class="fas fa-gift me-2"></i>Enviar felicitaciones
                </button>
            </div>
        </div>
    </div>

    <!-- Modal para nuevo/editar cliente -->
    <div class="modal fade" id="modalCliente" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalClienteTitulo">
                        <i class="fas fa-user-plus me-2"></i>
                        Nuevo Cliente
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formCliente">
                        <!-- Tipo de cliente -->
                        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="radio" name="tipo_cliente" value="fisica" checked> 
                                <span>Persona Física</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="radio" name="tipo_cliente" value="moral"> 
                                <span>Persona Moral</span>
                            </label>
                        </div>

                        <!-- Datos personales -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label>Nombre/Razón Social</label>
                                <input type="text" class="form-control" value="Juan Pérez Gómez">
                            </div>
                            
                            <div class="form-group">
                                <label>RFC</label>
                                <input type="text" class="form-control" value="JPG-850101">
                            </div>
                            
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" value="555-123-4567">
                            </div>
                            
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" value="juan.perez@email.com">
                            </div>
                        </div>

                        <!-- Dirección -->
                        <div class="form-group" style="margin-top: 15px;">
                            <label>Dirección</label>
                            <input type="text" class="form-control" value="Av. Principal #123, Col. Centro">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-top: 15px;">
                            <div class="form-group">
                                <label>Ciudad</label>
                                <input type="text" class="form-control" value="Ciudad de México">
                            </div>
                            
                            <div class="form-group">
                                <label>Estado</label>
                                <input type="text" class="form-control" value="CDMX">
                            </div>
                            
                            <div class="form-group">
                                <label>Código Postal</label>
                                <input type="text" class="form-control" value="06000">
                            </div>
                        </div>

                        <!-- Información de crédito -->
                        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                            <h6 style="font-size: 0.85rem; margin-bottom: 15px;">Información de Crédito</h6>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label>Límite de Crédito</label>
                                    <input type="text" class="form-control" value="$5,000">
                                </div>
                                
                                <div class="form-group">
                                    <label>Días de Crédito</label>
                                    <input type="text" class="form-control" value="30">
                                </div>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                                <input type="checkbox" id="credito" checked>
                                <label for="credito">Otorgar crédito a este cliente</label>
                            </div>
                        </div>

                        <!-- Fecha de nacimiento (para personas físicas) -->
                        <div style="margin-top: 15px;">
                            <div class="form-group">
                                <label>Fecha de Nacimiento</label>
                                <input type="date" class="form-control" value="1985-01-01">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" onclick="guardarCliente()">
                        <i class="fas fa-save me-1"></i>Guardar Cliente
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
let clientesSeleccionados = [];

document.addEventListener('DOMContentLoaded', function() {
    // Selector múltiple
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.cliente-checkbox').forEach(cb => {
                cb.checked = this.checked;
            });
            actualizarSeleccion();
        });
    }

    // Checkboxes individuales
    document.querySelectorAll('.cliente-checkbox').forEach(cb => {
        cb.addEventListener('change', actualizarSeleccion);
    });
});

function actualizarSeleccion() {
    const checkboxes = document.querySelectorAll('.cliente-checkbox:checked');
    clientesSeleccionados = Array.from(checkboxes).map(cb => cb.value);
    
    document.getElementById('selectedCount').textContent = 
        `${clientesSeleccionados.length} cliente${clientesSeleccionados.length !== 1 ? 's' : ''} seleccionado${clientesSeleccionados.length !== 1 ? 's' : ''}`;
    
    // Habilitar/deshabilitar botones masivos
    const bulkButtons = document.querySelectorAll('.btn-bulk');
    bulkButtons.forEach(btn => {
        btn.disabled = clientesSeleccionados.length === 0;
    });
}

function nuevoCliente() {
    document.getElementById('modalClienteTitulo').innerHTML = '<i class="fas fa-user-plus me-2"></i>Nuevo Cliente';
    const modal = new bootstrap.Modal(document.getElementById('modalCliente'));
    modal.show();
}

function editarCliente(id) {
    document.getElementById('modalClienteTitulo').innerHTML = '<i class="fas fa-edit me-2"></i>Editar Cliente ' + id;
    const modal = new bootstrap.Modal(document.getElementById('modalCliente'));
    modal.show();
}

function verCliente(id) {
    showToast(`Viendo detalle del cliente ${id}`, 'info');
}

function historialCliente(id) {
    showToast(`Cargando historial de compras del cliente ${id}...`, 'info');
    setTimeout(() => {
        showToast('Historial cargado', 'success');
    }, 1000);
}

function buscarClientes() {
    showToast('Buscando clientes...', 'info');
    setTimeout(() => {
        showToast('Búsqueda completada', 'success');
    }, 1000);
}

function limpiarFiltros() {
    showToast('Filtros limpiados', 'info');
}

function filtrarRapido(tipo) {
    const mensajes = {
        'hoy': 'Mostrando clientes que cumplen años hoy',
        'semana': 'Mostrando clientes que cumplen años esta semana',
        'compras': 'Ordenando por mayores compradores',
        'inactivos': 'Mostrando clientes inactivos'
    };
    showToast(mensajes[tipo] || 'Aplicando filtro rápido', 'info');
}

function exportarClientes(tipo) {
    showToast(`Exportando clientes a ${tipo.toUpperCase()}...`, 'info');
    setTimeout(() => {
        showToast('Exportación completada', 'success');
    }, 1500);
}

function importarClientes() {
    showToast('Preparando importación de clientes...', 'info');
    setTimeout(() => {
        showToast('Clientes importados exitosamente', 'success');
    }, 2000);
}

function guardarCliente() {
    showToast('Guardando cliente...', 'info');
    setTimeout(() => {
        showToast('Cliente guardado exitosamente', 'success');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCliente'));
        if (modal) modal.hide();
    }, 1500);
}

function enviarFelicitaciones() {
    showToast('Enviando felicitaciones a los clientes...', 'info');
    setTimeout(() => {
        showToast('Felicitaciones enviadas', 'success');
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

.btn-bulk:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.table-avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>