/**
 * venta-nuevo.js - Punto de venta con diseño mejorado
 */

console.log('✅ venta-nuevo.js cargado correctamente');

// =============================================
// VARIABLES GLOBALES
// =============================================
let carrito = [];
let currentPaymentMethod = 'efectivo';

// Elementos del DOM - PRINCIPALES
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const cartItems = document.getElementById('cartItems');
const cartCount = document.getElementById('cartCount');
const subtotalSpan = document.getElementById('subtotal');
const ivaSpan = document.getElementById('iva');
const totalSpan = document.getElementById('total');
const btnCobrar = document.getElementById('btnCobrar');
const btnCancelar = document.getElementById('btnCancelar');
const ticketNumber = document.getElementById('ticketNumber');

// Elementos del MODAL DE PAGO
const modalPago = document.getElementById('modalPago');
const modalEfectivo = document.getElementById('modalEfectivo');
const modalTransferencia = document.getElementById('modalTransferencia');
const efectivoFields = document.getElementById('efectivoFields');
const transferenciaMessage = document.getElementById('transferenciaMessage');
const modalEfectivoRecibido = document.getElementById('modalEfectivoRecibido');
const modalChange = document.getElementById('modalChange');
const btnConfirmarPago = document.getElementById('btnConfirmarPago');
const modalTotal = document.getElementById('modalTotal');

// Elementos del MODAL DE CANCELAR
const modalCancelar = document.getElementById('modalCancelar');
const cancelPassword = document.getElementById('cancelPassword');
const btnConfirmarCancelar = document.getElementById('btnConfirmarCancelar');

// =============================================
// INICIALIZACIÓN
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Módulo de venta nueva inicializado');
    
    updateTime();
    setInterval(updateTime, 60000);
    
    setupEventListeners();
    updateCartUI();
    
    // Foco inicial para la pistola
    mantenerFocoEnBusqueda();
    refocarDespuesEscaneo();
    
    if (searchInput) {
        searchInput.focus();
        searchInput.select();
    }
});

// =============================================
// CONFIGURAR EVENTOS
// =============================================
function setupEventListeners() {
    // Búsqueda con Enter (para pistola)
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscarProductoPorCodigo(this.value.trim());
                this.value = '';
            }
        });
    }
    
    // Botón de búsqueda
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            if (searchInput.value.trim()) {
                buscarProductoPorCodigo(searchInput.value.trim());
                searchInput.value = '';
                searchInput.focus();
            }
        });
    }
    
    // Botón COBRAR
    if (btnCobrar) {
        btnCobrar.addEventListener('click', abrirModalPago);
    }
    
    // Botón CANCELAR
    if (btnCancelar) {
        btnCancelar.addEventListener('click', abrirModalCancelar);
    }
    
    // Eventos del modal de pago
    if (modalEfectivo) {
        modalEfectivo.addEventListener('click', () => seleccionarMetodoPago('efectivo'));
    }
    if (modalTransferencia) {
        modalTransferencia.addEventListener('click', () => seleccionarMetodoPago('transferencia'));
    }
    
    if (modalEfectivoRecibido) {
        modalEfectivoRecibido.addEventListener('input', calcularCambioModal);
    }
    
    if (btnConfirmarPago) {
        btnConfirmarPago.addEventListener('click', confirmarPago);
    }
    
    // Botón confirmar cancelar
    if (btnConfirmarCancelar) {
        btnConfirmarCancelar.addEventListener('click', cancelarVenta);
    }
}

// =============================================
// BUSCAR PRODUCTO POR CÓDIGO (PISTOLA)
// =============================================
function buscarProductoPorCodigo(codigo) {
    if (!codigo) return;
    
    console.log('Escaneando:', codigo);
    playScanSound();
    
    fetch('/sanjose/venta/buscar_producto.php?q=' + encodeURIComponent(codigo))
        .then(response => response.json())
        .then(data => {
            if (data.success && data.productos.length > 0) {
                const producto = data.productos[0];
                
                if (producto.stock <= 0) {
                    showNotification('Producto sin stock', 'error');
                    return;
                }
                
                agregarProductoAlCarrito(producto);
                showNotification(`${producto.nombre} agregado`, 'success');
                
                // Refocar después de agregar
                setTimeout(() => {
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }, 50);
                
            } else {
                showNotification('Producto no encontrado', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error al buscar producto', 'error');
        });
}

// =============================================
// AGREGAR PRODUCTO AL CARRITO
// =============================================
function agregarProductoAlCarrito(producto) {
    const existente = carrito.find(item => item.id === producto.id);
    
    if (existente) {
        existente.cantidad += 1;
    } else {
        carrito.push({
            id: producto.id,
            codigo: producto.codigo,
            nombre: producto.nombre,
            precio: producto.precio_venta,
            cantidad: 1,
            aplica_iva: producto.aplica_iva || false,
            unidad: producto.unidad || ''
        });
    }
    
    updateCartUI();
}

// =============================================
// ACTUALIZAR INTERFAZ DEL CARRITO
// =============================================
function updateCartUI() {
    if (!cartItems) return;
    
    const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
    cartCount.textContent = `${totalItems} item${totalItems !== 1 ? 's' : ''}`;
    
    if (carrito.length === 0) {
        cartItems.innerHTML = `
            <div class="cart-empty">
                <i class="fas fa-shopping-cart"></i>
                <h4>Carrito Vacío</h4>
                <p>Escanea productos para comenzar</p>
            </div>
        `;
        
        actualizarTotales(0, 0, 0);
        if (btnCobrar) btnCobrar.disabled = true;
        return;
    }
    
    let subtotal = 0;
    let html = '';
    
    carrito.forEach((item, index) => {
        const itemTotal = item.precio * item.cantidad;
        subtotal += itemTotal;
        
        html += `
            <div class="cart-item" data-index="${index}">
                <div class="cart-item-info">
                    <div class="cart-item-name">${item.nombre}</div>
                    <div class="cart-item-details">
                        <span>${item.unidad || ''}</span>
                        <span class="cart-item-code">${item.codigo}</span>
                    </div>
                </div>
                <div class="cart-item-controls">
                    <button class="quantity-btn" onclick="actualizarCantidad(${index}, -1)">-</button>
                    <input type="number" class="quantity-input" value="${item.cantidad}" min="1" onchange="cambiarCantidad(${index}, this.value)">
                    <button class="quantity-btn" onclick="actualizarCantidad(${index}, 1)">+</button>
                    <div class="cart-item-price">$${itemTotal.toFixed(2)}</div>
                    <button class="remove-item-btn" onclick="eliminarProducto(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    
    const iva = carrito.reduce((sum, item) => {
        if (item.aplica_iva) {
            return sum + (item.precio * item.cantidad * 0.16);
        }
        return sum;
    }, 0);
    
    const total = subtotal + iva;
    actualizarTotales(subtotal, iva, total);
    
    if (btnCobrar) btnCobrar.disabled = false;
}

// =============================================
// ACTUALIZAR CANTIDAD
// =============================================
function actualizarCantidad(index, delta) {
    if (index < 0 || index >= carrito.length) return;
    
    const item = carrito[index];
    const nuevaCantidad = Math.max(1, item.cantidad + delta);
    
    if (nuevaCantidad !== item.cantidad) {
        item.cantidad = nuevaCantidad;
        updateCartUI();
    }
}

function cambiarCantidad(index, valor) {
    if (index < 0 || index >= carrito.length) return;
    
    const nuevaCantidad = Math.max(1, parseInt(valor) || 1);
    carrito[index].cantidad = nuevaCantidad;
    updateCartUI();
}

// =============================================
// ELIMINAR PRODUCTO
// =============================================
function eliminarProducto(index) {
    if (index < 0 || index >= carrito.length) return;
    
    carrito.splice(index, 1);
    updateCartUI();
}

// =============================================
// ACTUALIZAR TOTALES
// =============================================
function actualizarTotales(subtotal, iva, total) {
    subtotalSpan.textContent = '$' + subtotal.toFixed(2);
    ivaSpan.textContent = '$' + iva.toFixed(2);
    totalSpan.textContent = '$' + total.toFixed(2);
}

// =============================================
// FUNCIONES DEL MODAL DE PAGO
// =============================================
function abrirModalPago() {
    if (carrito.length === 0) {
        showNotification('El carrito está vacío', 'warning');
        return;
    }
    
    const total = parseFloat(totalSpan.textContent.replace('$', ''));
    modalTotal.textContent = '$' + total.toFixed(2);
    
    // Resetear modal
    seleccionarMetodoPago('efectivo');
    modalEfectivoRecibido.value = '';
    modalChange.textContent = '$0.00';
    
    const modal = new bootstrap.Modal(modalPago);
    modal.show();
}

function seleccionarMetodoPago(metodo) {
    modalEfectivo.classList.remove('active');
    modalTransferencia.classList.remove('active');
    
    if (metodo === 'efectivo') {
        modalEfectivo.classList.add('active');
        efectivoFields.style.display = 'block';
        transferenciaMessage.style.display = 'none';
    } else {
        modalTransferencia.classList.add('active');
        efectivoFields.style.display = 'none';
        transferenciaMessage.style.display = 'block';
    }
    
    currentPaymentMethod = metodo;
}

function calcularCambioModal() {
    const total = parseFloat(totalSpan.textContent.replace('$', ''));
    const efectivo = parseFloat(modalEfectivoRecibido.value) || 0;
    const cambio = Math.max(0, efectivo - total);
    
    modalChange.textContent = '$' + cambio.toFixed(2);
}

function confirmarPago() {
    if (currentPaymentMethod === 'efectivo') {
        const efectivo = parseFloat(modalEfectivoRecibido.value) || 0;
        const total = parseFloat(totalSpan.textContent.replace('$', ''));
        
        if (efectivo < total) {
            showNotification('Efectivo insuficiente', 'error');
            return;
        }
    }
    
    bootstrap.Modal.getInstance(modalPago).hide();
    procesarVenta();
}

// =============================================
// PROCESAR VENTA
// =============================================
function procesarVenta() {
    const total = parseFloat(totalSpan.textContent.replace('$', '')) || 0;
    const efectivo = parseFloat(modalEfectivoRecibido.value) || 0;
    const cambio = efectivo - total;
    
    const datos = {
        cliente_id: null,
        metodo_pago: currentPaymentMethod,
        productos: carrito.map(item => ({
            id: item.id,
            cantidad: item.cantidad,
            precio: item.precio
        })),
        subtotal: parseFloat(subtotalSpan.textContent.replace('$', '')),
        iva: parseFloat(ivaSpan.textContent.replace('$', '')),
        total: total,
        efectivo_recibido: efectivo,
        cambio: cambio
    };
    
    fetch('/sanjose/venta/procesar_venta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('¡Venta completada!', 'success');
            
            // IMPRIMIR TICKET
            const ticketWindow = window.open('ticket.php?id=' + data.venta_id, '_blank');
            ticketWindow.onload = function() {
                ticketWindow.print();
                // Opcional: cerrar después de imprimir
                // ticketWindow.onafterprint = function() { ticketWindow.close(); };
            };
            
            // Limpiar carrito
            carrito = [];
            updateCartUI();
            
            // Actualizar folio
            if (data.folio) {
                ticketNumber.textContent = data.folio;
            }
            
            searchInput.focus();
        } else {
            showNotification(data.message || 'Error al procesar venta', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión', 'error');
    });
}

// =============================================
// CANCELAR VENTA
// =============================================
function abrirModalCancelar() {
    if (carrito.length === 0) {
        showNotification('El carrito está vacío', 'warning');
        return;
    }
    
    const modal = new bootstrap.Modal(modalCancelar);
    modal.show();
}

function cancelarVenta() {
    const password = cancelPassword.value;
    
    if (password === 'super123') {
        carrito = [];
        updateCartUI();
        
        bootstrap.Modal.getInstance(modalCancelar).hide();
        cancelPassword.value = '';
        showNotification('Venta cancelada', 'warning');
        searchInput.focus();
    } else {
        showNotification('Contraseña incorrecta', 'error');
    }
}

// =============================================
// FOCO AUTOMÁTICO PARA LA PISTOLA
// =============================================
function mantenerFocoEnBusqueda() {
    if (searchInput) {
        document.addEventListener('click', function(e) {
            if (e.target !== searchInput && 
                !e.target.classList.contains('quantity-btn') && 
                !e.target.classList.contains('remove-item-btn') &&
                !e.target.closest('.modal-content')) {
                setTimeout(() => {
                    searchInput.focus();
                }, 10);
            }
        });
    }
}

function refocarDespuesEscaneo() {
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                setTimeout(() => {
                    searchInput.focus();
                }, 100);
            }
        });
    }
}

function playScanSound() {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.1);
    } catch (e) {
        console.log('Audio no disponible');
    }
}

// =============================================
// NOTIFICACIONES
// =============================================
function showNotification(message, type = 'success') {
    let notification = document.getElementById('notification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'notification';
        document.body.appendChild(notification);
    }
    
    notification.textContent = message;
    notification.style.background = type === 'success' ? '#2ecc71' : 
                                   type === 'error' ? '#e74c3c' : 
                                   type === 'warning' ? '#f39c12' : '#3498db';
    notification.style.display = 'block';
    
    setTimeout(() => {
        notification.style.display = 'none';
    }, 2000);
}

// =============================================
// ACTUALIZAR HORA
// =============================================
function updateTime() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('currentTime').textContent = timeStr;
}

// =============================================
// ATAJOS DE TECLADO
// =============================================
document.addEventListener('keydown', function(e) {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
        return;
    }
    
    if (e.key === 'F2') {
        e.preventDefault();
        if (btnCobrar) btnCobrar.click();
    }
    
    if (e.key === 'Escape' && carrito.length > 0) {
        e.preventDefault();
        if (btnCancelar) btnCancelar.click();
    }
    
    if (e.ctrlKey && e.key === 'b') {
        e.preventDefault();
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    }
});