<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';

// Datos de ejemplo para el corte de caja
$fecha_corte = date('d/m/Y H:i:s');
$usuario = "Administrador";
$turno = "Matutino (06:00 - 14:00)";
?>

<!-- Contenido principal -->
<div class="content-wrapper">
    <!-- Barra de herramientas -->
    <div class="toolbar-section">
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Ventas del Día</h3>
                    <p class="stat-value">$12,450</p>
                    <p class="kpi-change"><i class="fas fa-arrow-up text-success"></i> 32 tickets</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Efectivo</h3>
                    <p class="stat-value">$8,970</p>
                    <p class="kpi-change">72% de ventas</p>
                </div>
                <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #27ae60;">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-content">
                    <h3>Transferencias</h3>
                    <p class="stat-value">$3,480</p>
                    <p class="kpi-change">28% de ventas</p>
                </div>
                <div class="stat-icon" style="background: rgba(155, 89, 182, 0.1); color: #9b59b6;">
                    <i class="fas fa-mobile-alt"></i>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <button class="btn-add-user" onclick="imprimirCorte()">
                <i class="fas fa-print me-2"></i>
                Imprimir Corte
            </button>
            <button class="btn-export" onclick="exportarCorte()">
                <i class="fas fa-file-pdf me-2"></i>
                Exportar PDF
            </button>
        </div>
    </div>

    <!-- Información del Corte -->
    <div class="filters-section" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h4 style="color: var(--primary); margin-bottom: 10px;">
                    <i class="fas fa-cash-register me-2"></i>Corte de Caja
                </h4>
                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    <div>
                        <small class="text-muted">Fecha y Hora</small>
                        <p style="font-weight: 600;"><?= $fecha_corte ?></p>
                    </div>
                    <div>
                        <small class="text-muted">Usuario</small>
                        <p style="font-weight: 600;"><?= $usuario ?></p>
                    </div>
                    <div>
                        <small class="text-muted">Turno</small>
                        <p style="font-weight: 600;"><?= $turno ?></p>
                    </div>
                </div>
            </div>
            <div>
                <span class="status-badge status-active" style="font-size: 1rem; padding: 8px 20px;">
                    <i class="fas fa-check-circle"></i>
                    Corte Realizado
                </span>
            </div>
        </div>
    </div>

    <!-- Resumen de Ventas -->
    <div class="table-container card-container" style="margin-bottom: 20px;">
        <div class="card-header">
            <h3><i class="fas fa-chart-pie me-2"></i>Resumen de Ventas por Método de Pago</h3>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 20px;">
            <!-- Efectivo -->
            <div style="background: linear-gradient(135deg, #f8f9fa, #fff); border-radius: 12px; padding: 20px; text-align: center; border: 1px solid #e0e0e0;">
                <div style="font-size: 2.5rem; color: #27ae60; margin-bottom: 10px;">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h4 style="color: #2c3e50; margin-bottom: 5px;">Efectivo</h4>
                <p style="font-size: 1.8rem; font-weight: 700; color: #2c3e50;">$8,970</p>
                <p style="color: #27ae60; font-weight: 600;">23 tickets</p>
            </div>
            
            <!-- Transferencia -->
            <div style="background: linear-gradient(135deg, #f8f9fa, #fff); border-radius: 12px; padding: 20px; text-align: center; border: 1px solid #e0e0e0;">
                <div style="font-size: 2.5rem; color: #9b59b6; margin-bottom: 10px;">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h4 style="color: #2c3e50; margin-bottom: 5px;">Transferencia</h4>
                <p style="font-size: 1.8rem; font-weight: 700; color: #2c3e50;">$3,480</p>
                <p style="color: #9b59b6; font-weight: 600;">9 tickets</p>
            </div>
            
            <!-- Totales -->
            <div style="background: linear-gradient(135deg, #1a2980, #26d0ce); border-radius: 12px; padding: 20px; text-align: center; color: white;">
                <div style="font-size: 2.5rem; margin-bottom: 10px;">
                    <i class="fas fa-calculator"></i>
                </div>
                <h4 style="color: white; margin-bottom: 5px;">Total General</h4>
                <p style="font-size: 1.8rem; font-weight: 700;">$12,450</p>
                <p style="opacity: 0.9; font-weight: 600;">32 tickets</p>
            </div>
        </div>
    </div>

    <!-- Detalle de Ventas -->
    <div class="table-container card-container" style="margin-bottom: 20px;">
        <div class="card-header">
            <h3><i class="fas fa-list me-2"></i>Detalle de Ventas del Día</h3>
            <div class="table-info">
                <span class="user-count">Mostrando 10 de 32 ventas</span>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Productos</th>
                        <th>Método de Pago</th>
                        <th class="text-center">Estado</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="product-row">
                        <td><strong>#00125</strong></td>
                        <td>09:15</td>
                        <td>Juan Pérez</td>
                        <td>3 productos</td>
                        <td><span class="badge badge-cashier">Efectivo</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$450</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00126</strong></td>
                        <td>09:32</td>
                        <td>María García</td>
                        <td>5 productos</td>
                        <td><span class="badge badge-admin">Transferencia</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$890</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00127</strong></td>
                        <td>09:48</td>
                        <td>Carlos López</td>
                        <td>2 productos</td>
                        <td><span class="badge badge-cashier">Efectivo</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$230</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00128</strong></td>
                        <td>10:05</td>
                        <td>Ana Martínez</td>
                        <td>7 productos</td>
                        <td><span class="badge badge-admin">Transferencia</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$1,250</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00129</strong></td>
                        <td>10:22</td>
                        <td>Roberto Sánchez</td>
                        <td>4 productos</td>
                        <td><span class="badge badge-cashier">Efectivo</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$540</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00130</strong></td>
                        <td>10:37</td>
                        <td>Laura Fernández</td>
                        <td>1 producto</td>
                        <td><span class="badge badge-cashier">Efectivo</span></td>
                        <td class="text-center">
                            <span class="status-badge status-inactive">
                                <i class="fas fa-circle"></i>
                                Cancelado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600; color: #e74c3c;">$0</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00131</strong></td>
                        <td>10:54</td>
                        <td>Pedro Ramírez</td>
                        <td>6 productos</td>
                        <td><span class="badge badge-cashier">Efectivo</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$780</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00132</strong></td>
                        <td>11:12</td>
                        <td>Sofía Torres</td>
                        <td>3 productos</td>
                        <td><span class="badge badge-admin">Transferencia</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$320</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00133</strong></td>
                        <td>11:28</td>
                        <td>Miguel Ángel</td>
                        <td>2 productos</td>
                        <td><span class="badge badge-cashier">Efectivo</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$190</td>
                    </tr>
                    <tr class="product-row">
                        <td><strong>#00134</strong></td>
                        <td>11:45</td>
                        <td>Patricia Díaz</td>
                        <td>8 productos</td>
                        <td><span class="badge badge-admin">Transferencia</span></td>
                        <td class="text-center">
                            <span class="status-badge status-active">
                                <i class="fas fa-circle"></i>
                                Completado
                            </span>
                        </td>
                        <td class="text-right" style="font-weight: 600;">$1,450</td>
                    </tr>
                </tbody>
                <tfoot style="background: #f8f9fa; font-weight: 700;">
                    <tr>
                        <td colspan="6" class="text-right">Totales (mostrados):</td>
                        <td class="text-right" style="color: var(--primary);">$6,100</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="pagination-info" style="justify-content: center; margin-top: 20px;">
            <button class="pagination-btn" disabled>
                <i class="fas fa-chevron-left"></i>
            </button>
            <span class="page-number">Página 1 de 4</span>
            <button class="pagination-btn">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <!-- Información adicional del corte -->
    <div class="additional-info">
        <div class="info-card">
            <div class="info-header">
                <h4><i class="fas fa-calculator me-2"></i>Resumen de Corte</h4>
            </div>
            <div class="info-content">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Total de ventas:</span>
                    <span style="font-weight: 700;">$12,450</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Devoluciones del día:</span>
                    <span style="font-weight: 700; color: #e74c3c;">-$450</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Gastos del día:</span>
                    <span style="font-weight: 700; color: #e74c3c;">-$200</span>
                </div>
                <div style="border-top: 2px dashed #e0e0e0; margin: 15px 0; padding: 10px 0;">
                    <div style="display: flex; justify-content: space-between; font-size: 1.2rem;">
                        <span>Total neto:</span>
                        <span style="font-weight: 700; color: var(--primary);">$11,800</span>
                    </div>
                </div>
                <p style="color: #7f8c8d; font-size: 0.9rem; margin-top: 10px;">
                    <i class="fas fa-info-circle me-2"></i>
                    Corte realizado al cierre del turno matutino
                </p>
            </div>
        </div>
        
        <div class="quick-stats">
            <div class="quick-stat">
                <div class="quick-stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Ticket promedio</h4>
                    <p class="quick-stat-value">$389</p>
                </div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Devoluciones</h4>
                    <p class="quick-stat-value">3</p>
                </div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Hora pico</h4>
                    <p class="quick-stat-value">11:00 - 12:00</p>
                </div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="quick-stat-content">
                    <h4>Efectivo en caja</h4>
                    <p class="quick-stat-value">$8,970</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para acciones de corte -->
<script>
function imprimirCorte() {
    showToast('Generando vista previa de impresión...', 'info');
    setTimeout(() => {
        showToast('Corte enviado a impresora', 'success');
    }, 1500);
}

function exportarCorte() {
    showToast('Exportando corte a PDF...', 'info');
    setTimeout(() => {
        showToast('PDF generado exitosamente', 'success');
    }, 2000);
}

// Función para mostrar toasts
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
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();
    toastElement.addEventListener('hidden.bs.toast', function() { this.remove(); });
}
</script>

<?php
include BASE_PATH . 'layout/footer.php';
?>