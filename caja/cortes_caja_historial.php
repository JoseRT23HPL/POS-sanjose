<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';

// Datos de ejemplo
$fecha_actual = date('d/m/Y');
$hora_actual = date('H:i A');
$usuario = "Super Administrador";
?>

<!-- Contenido principal -->
<div class="content-wrapper" style="padding: 15px;">
    
    <!-- Barra superior -->
    <div class="filters-section" style="margin-bottom: 15px; padding: 12px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h4 style="color: var(--primary); margin: 0;">
                    <i class="fas fa-cash-register me-2"></i>Historial de Cortes de Caja
                </h4>
                <p style="font-size: 0.8rem; color: #7f8c8d; margin: 5px 0 0 0;">
                    <i class="fas fa-user-shield me-1"></i> <?= $usuario ?> | 
                    <i class="fas fa-calendar-alt me-1"></i> <?= $fecha_actual ?> - <?= $hora_actual ?>
                </p>
            </div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-add-user" onclick="exportarReporte('pdf')">
                    <i class="fas fa-file-pdf me-2"></i>Exportar PDF
                </button>
                <button class="btn-export" onclick="exportarReporte('excel')">
                    <i class="fas fa-file-excel me-2"></i>Exportar Excel
                </button>
                <button class="btn-export" onclick="imprimirReporte()">
                    <i class="fas fa-print me-2"></i>Imprimir
                </button>
            </div>
        </div>
    </div>

    <!-- Filtros avanzados -->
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
                <label style="font-size: 0.75rem; font-weight: 600;">Cajero</label>
                <select class="form-control" style="width: 150px;">
                    <option value="">Todos los cajeros</option>
                    <option value="1">María García</option>
                    <option value="2">Juan Pérez</option>
                    <option value="3">Carlos López</option>
                    <option value="4">Ana Martínez</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Caja</label>
                <select class="form-control" style="width: 150px;">
                    <option value="">Todas las cajas</option>
                    <option value="1">Caja Principal #01</option>
                    <option value="2">Caja Secundaria #02</option>
                    <option value="3">Caja Rápida #03</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.75rem; font-weight: 600;">Estado</label>
                <select class="form-control" style="width: 120px;">
                    <option value="">Todos</option>
                    <option value="1">Verificados</option>
                    <option value="0">Pendientes</option>
                </select>
            </div>
            <div style="flex: 1; text-align: right;">
                <button class="btn-search" onclick="aplicarFiltros()">
                    <i class="fas fa-filter me-1"></i>Filtrar
                </button>
                <button class="btn-export" style="margin-left: 5px;" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser me-1"></i>Limpiar
                </button>
            </div>
        </div>
    </div>

    <!-- KPI Cards de resumen -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px;">
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Total Cortes</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">24</p>
                    <p style="font-size: 0.7rem;">Este período</p>
                </div>
                <div class="stat-icon" style="background: rgba(52,152,219,0.1);">
                    <i class="fas fa-cash-register"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Ventas Totales</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">$185,420</p>
                    <p style="font-size: 0.7rem;">Suma de cortes</p>
                </div>
                <div class="stat-icon" style="background: rgba(46,204,113,0.1);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Cortes Pendientes</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #f39c12;">3</p>
                    <p style="font-size: 0.7rem;">Por verificar</p>
                </div>
                <div class="stat-icon" style="background: rgba(243,156,18,0.1);">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card" style="padding: 15px;">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 0.8rem; color: #7f8c8d;">Diferencia Total</h3>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #e74c3c;">$450.00</p>
                    <p style="font-size: 0.7rem;">Faltantes/sobrantes</p>
                </div>
                <div class="stat-icon" style="background: rgba(231,76,60,0.1);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de cortes de caja -->
    <div class="table-container card-container" style="padding: 15px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="font-size: 0.9rem; margin: 0;">
                <i class="fas fa-list me-2" style="color: var(--primary);"></i>
                Listado de Cortes de Caja
            </h3>
            <div>
                <span class="badge badge-cashier">24 registros</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th>ID Corte</th>
                        <th>Fecha y Hora</th>
                        <th>Cajero</th>
                        <th>Caja</th>
                        <th>Turno</th>
                        <th class="text-right">Ventas</th>
                        <th class="text-right">Efectivo</th>
                        <th class="text-right">Transferencias</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Diferencia</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Corte 1 - Verificado -->
                    <tr>
                        <td><span class="badge badge-cashier">#C-00125</span></td>
                        <td>16/02/2026 14:30</td>
                        <td>María García</td>
                        <td>Caja Principal #01</td>
                        <td>Matutino</td>
                        <td class="text-right">32</td>
                        <td class="text-right">$8,970</td>
                        <td class="text-right">$3,480</td>
                        <td class="text-right" style="font-weight: 600;">$12,450</td>
                        <td class="text-center">
                            <span class="status-badge status-active">$0.00</span>
                        </td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-check-circle"></i> Verificado
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCorte('C-00125')" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCorte('C-00125')" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirCorte('C-00125')" title="Imprimir">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Corte 2 - Con diferencia -->
                    <tr>
                        <td><span class="badge badge-cashier">#C-00124</span></td>
                        <td>16/02/2026 14:15</td>
                        <td>Juan Pérez</td>
                        <td>Caja Secundaria #02</td>
                        <td>Matutino</td>
                        <td class="text-right">28</td>
                        <td class="text-right">$6,450</td>
                        <td class="text-right">$2,890</td>
                        <td class="text-right" style="font-weight: 600;">$9,340</td>
                        <td class="text-center">
                            <span class="status-badge status-inactive">-$150.00</span>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #f39c12; color: white;">
                                <i class="fas fa-exclamation-triangle"></i> Pendiente
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCorte('C-00124')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="ajustarCorte('C-00124')">
                                <i class="fas fa-tools"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirCorte('C-00124')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Corte 3 - Verificado -->
                    <tr>
                        <td><span class="badge badge-cashier">#C-00123</span></td>
                        <td>15/02/2026 20:30</td>
                        <td>Carlos López</td>
                        <td>Caja Principal #01</td>
                        <td>Vespertino</td>
                        <td class="text-right">41</td>
                        <td class="text-right">$11,230</td>
                        <td class="text-right">$4,520</td>
                        <td class="text-right" style="font-weight: 600;">$15,750</td>
                        <td class="text-center">
                            <span class="status-badge status-active">+$20.00</span>
                        </td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-check-circle"></i> Verificado
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCorte('C-00123')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCorte('C-00123')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirCorte('C-00123')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Corte 4 - Verificado -->
                    <tr>
                        <td><span class="badge badge-cashier">#C-00122</span></td>
                        <td>15/02/2026 14:30</td>
                        <td>Ana Martínez</td>
                        <td>Caja Rápida #03</td>
                        <td>Matutino</td>
                        <td class="text-right">25</td>
                        <td class="text-right">$5,890</td>
                        <td class="text-right">$2,340</td>
                        <td class="text-right" style="font-weight: 600;">$8,230</td>
                        <td class="text-center">
                            <span class="status-badge status-active">$0.00</span>
                        </td>
                        <td>
                            <span class="status-badge status-active">
                                <i class="fas fa-check-circle"></i> Verificado
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCorte('C-00122')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="editarCorte('C-00122')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirCorte('C-00122')">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Corte 5 - Pendiente -->
                    <tr>
                        <td><span class="badge badge-cashier">#C-00121</span></td>
                        <td>14/02/2026 20:30</td>
                        <td>María García</td>
                        <td>Caja Principal #01</td>
                        <td>Vespertino</td>
                        <td class="text-right">38</td>
                        <td class="text-right">$9,450</td>
                        <td class="text-right">$3,890</td>
                        <td class="text-right" style="font-weight: 600;">$13,340</td>
                        <td class="text-center">
                            <span class="status-badge status-inactive">+$280.00</span>
                        </td>
                        <td>
                            <span class="status-badge" style="background: #f39c12; color: white;">
                                <i class="fas fa-clock"></i> Pendiente
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCorte('C-00121')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-action btn-edit" onclick="ajustarCorte('C-00121')">
                                <i class="fas fa-tools"></i>
                            </button>
                            <button class="btn-action btn-export" onclick="imprimirCorte('C-00121')">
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
                <span class="badge badge-cashier">Mostrando 5 de 24 registros</span>
            </div>
            <div class="pagination-info">
                <button class="pagination-btn" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <span class="page-number">Página 1 de 5</span>
                <button class="pagination-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Resumen por cajero -->
    <div class="table-container card-container" style="margin-top: 20px; padding: 15px;">
        <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
            <i class="fas fa-chart-pie me-2" style="color: var(--primary);"></i>
            Resumen por Cajero
        </h3>

        <div class="table-responsive">
            <table class="users-table" style="font-size: 0.75rem;">
                <thead>
                    <tr>
                        <th>Cajero</th>
                        <th>Cortes Realizados</th>
                        <th class="text-right">Ventas Totales</th>
                        <th class="text-right">Promedio por Corte</th>
                        <th class="text-right">Diferencias</th>
                        <th class="text-center">Último Corte</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar cashier-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span>María García</span>
                            </div>
                        </td>
                        <td>8</td>
                        <td class="text-right">$45,230</td>
                        <td class="text-right">$5,653</td>
                        <td class="text-right" style="color: #e74c3c;">-$150.00</td>
                        <td class="text-center">16/02/2026</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCortesCajero('María García')">
                                <i class="fas fa-search"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar cashier-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span>Juan Pérez</span>
                            </div>
                        </td>
                        <td>6</td>
                        <td class="text-right">$32,450</td>
                        <td class="text-right">$5,408</td>
                        <td class="text-right" style="color: #27ae60;">+$20.00</td>
                        <td class="text-center">16/02/2026</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCortesCajero('Juan Pérez')">
                                <i class="fas fa-search"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="table-avatar cashier-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span>Carlos López</span>
                            </div>
                        </td>
                        <td>5</td>
                        <td class="text-right">$28,750</td>
                        <td class="text-right">$5,750</td>
                        <td class="text-right" style="color: #27ae60;">+$280.00</td>
                        <td class="text-center">15/02/2026</td>
                        <td class="text-center">
                            <button class="btn-action btn-view" onclick="verCortesCajero('Carlos López')">
                                <i class="fas fa-search"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para ver detalle del corte -->
    <div class="modal fade" id="modalDetalleCorte" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-cash-register me-2"></i>
                        Detalle del Corte #C-00125
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Información del corte -->
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px;">
                        <div>
                            <small>Fecha y Hora</small>
                            <p style="font-weight: 600;">16/02/2026 14:30</p>
                        </div>
                        <div>
                            <small>Cajero</small>
                            <p style="font-weight: 600;">María García</p>
                        </div>
                        <div>
                            <small>Caja</small>
                            <p style="font-weight: 600;">Caja Principal #01</p>
                        </div>
                    </div>

                    <!-- Ventas por método de pago -->
                    <h6 style="font-size: 0.85rem; margin-bottom: 10px;">Ventas por Método de Pago</h6>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                            <div>
                                <span>Efectivo</span>
                                <p style="font-size: 1.2rem; font-weight: 700; color: #27ae60;">$8,970</p>
                            </div>
                            <div>
                                <span>Transferencias</span>
                                <p style="font-size: 1.2rem; font-weight: 700; color: #3498db;">$3,480</p>
                            </div>
                            <div>
                                <span>Total</span>
                                <p style="font-size: 1.2rem; font-weight: 700; color: var(--primary);">$12,450</p>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen de ventas -->
                    <h6 style="font-size: 0.85rem; margin-bottom: 10px;">Resumen de Ventas</h6>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 20px;">
                        <div>
                            <span>Número de Tickets</span>
                            <p style="font-size: 1.2rem; font-weight: 700;">32</p>
                        </div>
                        <div>
                            <span>Ticket Promedio</span>
                            <p style="font-size: 1.2rem; font-weight: 700;">$389.06</p>
                        </div>
                    </div>

                    <!-- Diferencias -->
                    <div class="info-box" style="border-left-color: #27ae60;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong>Diferencia en caja</strong>
                                <p style="margin: 5px 0 0 0; font-size: 0.8rem;">Efectivo vs sistema</p>
                            </div>
                            <span style="font-size: 1.5rem; font-weight: 700; color: #27ae60;">$0.00</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button class="btn btn-primary" onclick="imprimirCorte('C-00125')">
                        <i class="fas fa-print me-1"></i>Imprimir
                    </button>
                    <button class="btn btn-success" onclick="verificarCorte('C-00125')">
                        <i class="fas fa-check-circle me-1"></i>Verificar Corte
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
function aplicarFiltros() {
    showToast('Aplicando filtros...', 'info');
    setTimeout(() => {
        showToast('Filtros aplicados', 'success');
    }, 1000);
}

function limpiarFiltros() {
    showToast('Filtros limpiados', 'info');
}

function verCorte(id) {
    showToast(`Cargando detalle del corte ${id}...`, 'info');
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('modalDetalleCorte'));
        modal.show();
    }, 500);
}

function editarCorte(id) {
    showToast(`Editando corte ${id}`, 'info');
}

function ajustarCorte(id) {
    showToast(`Ajustando diferencia del corte ${id}`, 'warning');
}

function imprimirCorte(id) {
    showToast(`Imprimiendo corte ${id}...`, 'info');
    setTimeout(() => {
        showToast('Corte enviado a impresora', 'success');
    }, 1000);
}

function verificarCorte(id) {
    showToast(`Verificando corte ${id}...`, 'info');
    setTimeout(() => {
        showToast('Corte verificado exitosamente', 'success');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalDetalleCorte'));
        if (modal) modal.hide();
    }, 1500);
}

function verCortesCajero(cajero) {
    showToast(`Mostrando cortes de ${cajero}`, 'info');
}

function exportarReporte(tipo) {
    showToast(`Exportando a ${tipo.toUpperCase()}...`, 'info');
    setTimeout(() => {
        showToast(`Reporte exportado a ${tipo.toUpperCase()}`, 'success');
    }, 1500);
}

function imprimirReporte() {
    showToast('Preparando impresión del listado...', 'info');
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
</script>

<?php
include BASE_PATH . 'layout/footer.php';
?>