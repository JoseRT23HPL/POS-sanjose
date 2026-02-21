<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';

// Datos de ejemplo
$factura_numero = "F001-00001234";
$fecha_actual = date('d/m/Y');
$hora_actual = date('H:i A');
$vendedor = "Carlos Rodríguez";
?>

<!-- Contenido principal -->
<div class="content-wrapper">
    <!-- Cabecera de Facturación -->
    <div class="filters-section" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div>
                <h4 style="color: var(--primary); margin-bottom: 5px;">
                    <i class="fas fa-file-invoice me-2"></i>Facturación - Punto de Venta
                </h4>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div><small>NIT: <strong>901.123.456-7</strong></small></div>
                    <div><small>Régimen: <strong>Común</strong></small></div>
                    <div><small>Resolución DIAN: <strong>18760000001</strong></small></div>
                </div>
            </div>
            <div class="user-info" style="background: rgba(52, 152, 219, 0.1); padding: 10px 20px; border-radius: 50px;">
                <i class="fas fa-user-circle me-2" style="color: var(--primary);"></i>
                <span style="font-weight: 600;">Vendedor: <?= $vendedor ?></span>
            </div>
        </div>
    </div>

    <!-- Información de Factura -->
    <div class="table-container card-container" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; padding: 15px 20px;">
            <div>
                <span class="badge badge-admin" style="font-size: 1.2rem; padding: 8px 20px;">Factura No. <?= $factura_numero ?></span>
            </div>
            <div style="display: flex; gap: 30px;">
                <div>
                    <small class="text-muted">Fecha</small>
                    <p style="font-weight: 600; margin: 0;"><?= $fecha_actual ?></p>
                </div>
                <div>
                    <small class="text-muted">Hora</small>
                    <p style="font-weight: 600; margin: 0;"><?= $hora_actual ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Datos del Cliente -->
    <div class="table-container card-container" style="margin-bottom: 20px;">
        <div class="card-header">
            <h3><i class="fas fa-user me-2"></i>Datos del Cliente</h3>
            <button class="btn-export" style="padding: 8px 15px;" onclick="buscarCliente()">
                <i class="fas fa-search me-2"></i>Buscar Cliente
            </button>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 20px;">
            <div>
                <label style="font-size: 0.85rem; font-weight: 600; color: var(--secondary);">NIT/RFC</label>
                <input type="text" class="form-control" value="901.123.456-7" placeholder="NIT/RFC">
            </div>
            <div>
                <label style="font-size: 0.85rem; font-weight: 600; color: var(--secondary);">Nombre/Razón Social</label>
                <input type="text" class="form-control" value="Juan Pérez Gómez" placeholder="Nombre del cliente">
            </div>
            <div>
                <label style="font-size: 0.85rem; font-weight: 600; color: var(--secondary);">Teléfono</label>
                <input type="text" class="form-control" value="555-123-4567" placeholder="Teléfono">
            </div>
            <div>
                <label style="font-size: 0.85rem; font-weight: 600; color: var(--secondary);">Correo Electrónico</label>
                <input type="email" class="form-control" value="juan.perez@email.com" placeholder="Email">
            </div>
        </div>
        <div style="padding: 0 20px 20px 20px;">
            <label style="font-size: 0.85rem; font-weight: 600; color: var(--secondary);">Dirección</label>
            <input type="text" class="form-control" value="Calle 123 #45-67, Barrio Centro" placeholder="Dirección">
        </div>
    </div>

    <!-- Productos - Tabla de ítems -->
    <div class="table-container card-container" style="margin-bottom: 20px;">
        <div class="card-header">
            <h3><i class="fas fa-box me-2"></i>Detalle de Productos</h3>
            <div style="display: flex; gap: 10px;">
                <div class="search-input" style="width: 300px;">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="Buscar producto por código o nombre..." class="form-control" style="padding-left: 35px;">
                </div>
                <button class="btn-add-user" onclick="agregarProducto()">
                    <i class="fas fa-plus me-2"></i>Agregar
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-right">Precio Unit.</th>
                        <th class="text-center">Descuento</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaProductos">
                    <!-- Producto 1 -->
                    <tr class="product-row">
                        <td><strong>TRUP-001</strong></td>
                        <td>Martillo de bola 16oz - Truper</td>
                        <td class="text-center" style="width: 120px;">
                            <div style="display: flex; align-items: center; justify-content: center;">
                                <button class="btn-action btn-view" style="width: 25px; height: 25px;" onclick="cambiarCantidad(this, -1)">-</button>
                                <span style="margin: 0 10px; font-weight: 600;">2</span>
                                <button class="btn-action btn-view" style="width: 25px; height: 25px;" onclick="cambiarCantidad(this, 1)">+</button>
                            </div>
                        </td>
                        <td class="text-right">$32.50</td>
                        <td class="text-center" style="width: 100px;">
                            <input type="text" value="0%" style="width: 60px; text-align: center; border: 1px solid #e0e0e0; border-radius: 5px; padding: 3px;">
                        </td>
                        <td class="text-right" style="font-weight: 600;">$65.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-delete" onclick="eliminarProducto(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Producto 2 -->
                    <tr class="product-row">
                        <td><strong>PRE-202</strong></td>
                        <td>Desarmador plano 6" - Pretul</td>
                        <td class="text-center">
                            <div style="display: flex; align-items: center; justify-content: center;">
                                <button class="btn-action btn-view" style="width: 25px; height: 25px;" onclick="cambiarCantidad(this, -1)">-</button>
                                <span style="margin: 0 10px; font-weight: 600;">3</span>
                                <button class="btn-action btn-view" style="width: 25px; height: 25px;" onclick="cambiarCantidad(this, 1)">+</button>
                            </div>
                        </td>
                        <td class="text-right">$8.20</td>
                        <td class="text-center">
                            <input type="text" value="10%" style="width: 60px; text-align: center; border: 1px solid #e0e0e0; border-radius: 5px; padding: 3px;">
                        </td>
                        <td class="text-right" style="font-weight: 600;">$22.14</td>
                        <td class="text-center">
                            <button class="btn-action btn-delete" onclick="eliminarProducto(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Producto 3 -->
                    <tr class="product-row">
                        <td><strong>VOL-303</strong></td>
                        <td>Taladro percutor 1/2" 600W - Volteck</td>
                        <td class="text-center">
                            <div style="display: flex; align-items: center; justify-content: center;">
                                <button class="btn-action btn-view" style="width: 25px; height: 25px;" onclick="cambiarCantidad(this, -1)">-</button>
                                <span style="margin: 0 10px; font-weight: 600;">1</span>
                                <button class="btn-action btn-view" style="width: 25px; height: 25px;" onclick="cambiarCantidad(this, 1)">+</button>
                            </div>
                        </td>
                        <td class="text-right">$85.00</td>
                        <td class="text-center">
                            <input type="text" value="0%" style="width: 60px; text-align: center; border: 1px solid #e0e0e0; border-radius: 5px; padding: 3px;">
                        </td>
                        <td class="text-right" style="font-weight: 600;">$85.00</td>
                        <td class="text-center">
                            <button class="btn-action btn-delete" onclick="eliminarProducto(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Botón para agregar línea en blanco -->
        <div style="padding: 15px; text-align: center;">
            <button class="btn-export" onclick="agregarLineaVacia()">
                <i class="fas fa-plus-circle me-2"></i>Agregar producto manualmente
            </button>
        </div>
    </div>

    <!-- Totales y Métodos de Pago -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <!-- Métodos de Pago -->
        <div class="table-container card-container">
            <div class="card-header">
                <h3><i class="fas fa-credit-card me-2"></i>Método de Pago</h3>
            </div>
            
            <div style="padding: 20px;">
                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <label class="radio-label" style="margin-bottom: 0;">
                        <input type="radio" name="pago" value="efectivo" checked>
                        <span class="radio-custom"></span>
                        <span class="radio-text">Efectivo</span>
                    </label>
                    <label class="radio-label" style="margin-bottom: 0;">
                        <input type="radio" name="pago" value="transferencia">
                        <span class="radio-custom"></span>
                        <span class="radio-text">Transferencia</span>
                    </label>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Monto recibido (Efectivo)</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" class="form-control" value="$200.00" style="flex: 1;">
                        <button class="btn-add-user" style="padding: 8px 15px;" onclick="calcularCambio()">Calcular</button>
                    </div>
                </div>
                
                <div class="info-box" style="margin-top: 15px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Cambio a entregar:</span>
                        <span style="font-weight: 700; font-size: 1.2rem; color: var(--primary);">$27.86</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Totales -->
        <div class="table-container card-container">
            <div class="card-header">
                <h3><i class="fas fa-calculator me-2"></i>Resumen de Totales</h3>
            </div>
            
            <div style="padding: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Subtotal:</span>
                    <span style="font-weight: 600;">$172.14</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Descuentos:</span>
                    <span style="font-weight: 600; color: #e74c3c;">-$2.46</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>IVA (19%):</span>
                    <span style="font-weight: 600;">$32.32</span>
                </div>
                <div style="border-top: 2px dashed #e0e0e0; margin: 15px 0; padding: 10px 0;">
                    <div style="display: flex; justify-content: space-between; font-size: 1.3rem;">
                        <span style="font-weight: 700;">TOTAL:</span>
                        <span style="font-weight: 700; color: var(--primary);">$172.14</span>
                    </div>
                </div>
                
                <div class="quick-stat" style="margin-top: 15px;">
                    <div class="quick-stat-icon" style="background: rgba(52, 152, 219, 0.1);">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4>Artículos</h4>
                        <p class="quick-stat-value">6 unidades</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Observaciones -->
    <div class="table-container card-container" style="margin-bottom: 20px;">
        <div class="card-header">
            <h3><i class="fas fa-pen me-2"></i>Observaciones</h3>
        </div>
        <div style="padding: 20px;">
            <textarea class="form-control" rows="2" placeholder="Notas adicionales para la factura...">Entregar factura para garantía - Incluir manual de instrucciones</textarea>
        </div>
    </div>

    <!-- Botones de Acción -->
    <div style="display: flex; gap: 15px; justify-content: flex-end; margin-bottom: 30px;">
        <button class="btn-cancel" style="padding: 12px 30px;" onclick="cancelarFactura()">
            <i class="fas fa-times me-2"></i>Cancelar
        </button>
        <button class="btn-export" style="padding: 12px 30px;" onclick="guardarCotizacion()">
            <i class="fas fa-save me-2"></i>Guardar Cotización
        </button>
        <button class="btn-add-user" style="padding: 12px 40px;" onclick="procesarVenta()">
            <i class="fas fa-check-circle me-2"></i>Procesar Venta
        </button>
    </div>

    <!-- Últimas Facturas -->
    <div class="table-container card-container">
        <div class="card-header">
            <h3><i class="fas fa-history me-2"></i>Últimas Facturas</h3>
            <a href="historial_facturas.php" class="btn-export" style="padding: 5px 15px;">Ver todas →</a>
        </div>
        
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                <!-- Factura 1 -->
                <div class="quick-stat" style="margin-bottom: 0; cursor: pointer;" onclick="verFactura('F001-00001233')">
                    <div class="quick-stat-icon" style="background: rgba(46, 204, 113, 0.1);">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4>#00123 - 15/02/2026</h4>
                        <p class="quick-stat-value" style="font-size: 1rem;">Juan Díaz - $85.20</p>
                    </div>
                </div>
                
                <!-- Factura 2 -->
                <div class="quick-stat" style="margin-bottom: 0; cursor: pointer;" onclick="verFactura('F001-00001232')">
                    <div class="quick-stat-icon" style="background: rgba(52, 152, 219, 0.1);">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4>#00122 - 15/02/2026</h4>
                        <p class="quick-stat-value" style="font-size: 1rem;">María López - $210.50</p>
                    </div>
                </div>
                
                <!-- Factura 3 -->
                <div class="quick-stat" style="margin-bottom: 0; cursor: pointer;" onclick="verFactura('F001-00001231')">
                    <div class="quick-stat-icon" style="background: rgba(155, 89, 182, 0.1);">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="quick-stat-content">
                        <h4>#00121 - 14/02/2026</h4>
                        <p class="quick-stat-value" style="font-size: 1rem;">Carlos Ruiz - $45.30</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidades de facturación -->
<script>
function buscarCliente() {
    showToast('Buscador de clientes - Simulación', 'info');
}

function agregarProducto() {
    showToast('Buscador de productos - Simulación', 'info');
}

function cambiarCantidad(btn, delta) {
    const row = btn.closest('tr');
    const cantidadSpan = row.querySelector('span[style*="font-weight: 600"]');
    let cantidad = parseInt(cantidadSpan.textContent);
    cantidad = Math.max(1, cantidad + delta);
    cantidadSpan.textContent = cantidad;
    actualizarSubtotal(row);
    showToast(`Cantidad actualizada: ${cantidad}`, 'success');
}

function eliminarProducto(btn) {
    if(confirm('¿Eliminar este producto de la factura?')) {
        const row = btn.closest('tr');
        row.remove();
        actualizarTotales();
        showToast('Producto eliminado', 'success');
    }
}

function actualizarSubtotal(row) {
    const cantidad = parseInt(row.querySelector('span[style*="font-weight: 600"]').textContent);
    const precioText = row.querySelector('td:nth-child(4)').textContent.replace('$', '').trim();
    const precio = parseFloat(precioText);
    const descuentoInput = row.querySelector('input[type="text"]');
    let descuento = 0;
    
    if (descuentoInput.value.includes('%')) {
        const porcentaje = parseFloat(descuentoInput.value) / 100;
        descuento = precio * cantidad * porcentaje;
    } else {
        descuento = parseFloat(descuentoInput.value) || 0;
    }
    
    const subtotal = (precio * cantidad) - descuento;
    row.querySelector('td:nth-child(6)').textContent = '$' + subtotal.toFixed(2);
    actualizarTotales();
}

function actualizarTotales() {
    // Simulación de actualización de totales
    showToast('Totales actualizados', 'info');
}

function agregarLineaVacia() {
    showToast('Función para agregar producto manualmente', 'info');
}

function calcularCambio() {
    showToast('Cambio calculado: $27.86', 'success');
}

function cancelarFactura() {
    if(confirm('¿Cancelar la factura actual? Se perderán los datos ingresados.')) {
        showToast('Factura cancelada', 'warning');
    }
}

function guardarCotizacion() {
    showToast('Cotización guardada como #COT-00056', 'success');
}

function procesarVenta() {
    showToast('Procesando venta...', 'info');
    setTimeout(() => {
        showToast('Venta completada exitosamente', 'success');
    }, 1500);
}

function verFactura(numero) {
    showToast(`Viendo factura ${numero}`, 'info');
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

<!-- CSS adicional para facturación -->
<style>
.text-right {
    text-align: right;
}

.btn-delete {
    background: rgba(231, 76, 60, 0.1);
    color: #e74c3c;
}

.btn-delete:hover {
    background: #e74c3c;
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>