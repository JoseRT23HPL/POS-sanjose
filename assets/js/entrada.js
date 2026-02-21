/**
 * entrada.js - Módulo de entrada por escáner
 */

console.log('✅ entrada.js cargado correctamente');

// =============================================
// VARIABLES GLOBALES
// =============================================
let productosEntrada = [];

// Elementos del DOM
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const productosLista = document.getElementById('productosLista');
const productosCount = document.getElementById('productosCount');
const totalProductos = document.getElementById('totalProductos');
const totalUnidades = document.getElementById('totalUnidades');
const totalValor = document.getElementById('totalValor');
const btnFinalizar = document.getElementById('btnFinalizar');
const btnCancelar = document.getElementById('btnCancelar');
const observaciones = document.getElementById('observaciones');
const folioNumber = document.getElementById('folioNumber');

// Modales
const modalConfirmar = document.getElementById('modalConfirmar');
const modalCancelar = document.getElementById('modalCancelar');
const btnConfirmar = document.getElementById('btnConfirmar');
const btnConfirmarCancelar = document.getElementById('btnConfirmarCancelar');

// =============================================
// INICIALIZACIÓN
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Módulo de entrada inicializado');
    
    updateTime();
    setInterval(updateTime, 60000);
    
    setupEventListeners();
    mantenerFocoEnBusqueda();
    
    if (searchInput) {
        searchInput.focus();
    }
});

// =============================================
// CONFIGURAR EVENTOS
// =============================================
function setupEventListeners() {
    // Escaneo con Enter
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscarProducto(this.value.trim());
                this.value = '';
            }
        });
    }
    
    // Botón buscar
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            if (searchInput.value.trim()) {
                buscarProducto(searchInput.value.trim());
                searchInput.value = '';
                searchInput.focus();
            }
        });
    }
    
    // Botón finalizar
    if (btnFinalizar) {
        btnFinalizar.addEventListener('click', mostrarConfirmacion);
    }
    
    // Botón cancelar
    if (btnCancelar) {
        btnCancelar.addEventListener('click', function() {
            if (productosEntrada.length > 0) {
                new bootstrap.Modal(modalCancelar).show();
            } else {
                window.location.href = 'historial_entradas.php';
            }
        });
    }
    
    // Confirmar cancelación
    if (btnConfirmarCancelar) {
        btnConfirmarCancelar.addEventListener('click', function() {
            bootstrap.Modal.getInstance(modalCancelar).hide();
            productosEntrada = [];
            actualizarLista();
            searchInput.focus();
        });
    }
    
    // Confirmar entrada
    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', procesarEntrada);
    }
}

// =============================================
// BUSCAR PRODUCTO POR CÓDIGO
// =============================================
function buscarProducto(codigo) {
    if (!codigo) return;
    
    playScanSound();
    
    fetch('/sanjose/entradas/buscar_producto_entrada.php?q=' + encodeURIComponent(codigo))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                agregarProducto(data.producto);
            } else {
                showNotification('Producto no encontrado', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión', 'error');
        });
}

// =============================================
// AGREGAR PRODUCTO A LA LISTA
// =============================================
function agregarProducto(producto) {
    const existente = productosEntrada.find(p => p.id === producto.id);
    
    if (existente) {
        // Si ya está, aumentar cantidad
        existente.cantidad = (existente.cantidad || 1) + 1;
    } else {
        // Si es nuevo, agregar
        productosEntrada.push({
            id: producto.id,
            codigo: producto.codigo,
            nombre: producto.nombre,
            precio_compra: producto.precio_compra || 0,
            stock_actual: producto.stock_actual,
            cantidad: 1,
            unidad: producto.unidad || ''
        });
    }
    
    actualizarLista();
    showNotification(`${producto.nombre} agregado`, 'success');
}

// =============================================
// ACTUALIZAR LISTA DE PRODUCTOS
// =============================================
function actualizarLista() {
    if (productosEntrada.length === 0) {
        productosLista.innerHTML = `
            <div class="entrada-empty">
                <i class="fas fa-box-open"></i>
                <h4>Lista Vacía</h4>
                <p>Escanea productos para comenzar la entrada</p>
            </div>
        `;
        
        productosCount.textContent = '0 items';
        totalProductos.textContent = '0';
        totalUnidades.textContent = '0';
        totalValor.textContent = '$0.00';
        btnFinalizar.disabled = true;
        return;
    }
    
    let html = '';
    let totalUnidadesCalc = 0;
    let totalValorCalc = 0;
    
    productosEntrada.forEach((producto, index) => {
        const subtotal = (producto.precio_compra || 0) * (producto.cantidad || 1);
        totalUnidadesCalc += producto.cantidad || 1;
        totalValorCalc += subtotal;
        
        html += `
            <div class="producto-item">
                <div class="producto-info">
                    <div class="producto-nombre">${producto.nombre}</div>
                    <div class="producto-detalles">
                        <span class="producto-codigo">${producto.codigo}</span>
                        <span class="producto-stock-actual">Stock: ${producto.stock_actual}</span>
                    </div>
                </div>
                <div class="producto-controls">
                    <input type="number" class="producto-cantidad" 
                           value="${producto.cantidad || 1}" min="1"
                           data-index="${index}">
                    <span style="font-size:0.8rem;">${producto.unidad}</span>
                    <button class="btn-remove" onclick="eliminarProducto(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    productosLista.innerHTML = html;
    
    // Actualizar contadores
    productosCount.textContent = `${productosEntrada.length} item${productosEntrada.length !== 1 ? 's' : ''}`;
    totalProductos.textContent = productosEntrada.length;
    totalUnidades.textContent = totalUnidadesCalc;
    totalValor.textContent = '$' + totalValorCalc.toFixed(2);
    btnFinalizar.disabled = false;
    
    // Agregar eventos a los inputs de cantidad
    document.querySelectorAll('.producto-cantidad').forEach(input => {
        input.addEventListener('change', function() {
            const index = parseInt(this.dataset.index);
            const nuevaCantidad = parseInt(this.value) || 1;
            productosEntrada[index].cantidad = nuevaCantidad;
            actualizarLista();
        });
    });
}

// =============================================
// ELIMINAR PRODUCTO
// =============================================
function eliminarProducto(index) {
    productosEntrada.splice(index, 1);
    actualizarLista();
}

// =============================================
// MOSTRAR CONFIRMACIÓN
// =============================================
function mostrarConfirmacion() {
    const total = parseFloat(totalValor.textContent.replace('$', '')) || 0;
    document.getElementById('modalResumen').textContent = 
        `${productosEntrada.length} productos, total unidades: ${totalUnidades.textContent}`;
    
    new bootstrap.Modal(modalConfirmar).show();
}

// =============================================
// PROCESAR ENTRADA
// =============================================
function procesarEntrada() {
    const datos = {
        folio: folioNumber.textContent,
        productos: productosEntrada.map(p => ({
            id: p.id,
            cantidad: p.cantidad || 1,
            precio_compra: p.precio_compra || 0
        })),
        observaciones: observaciones.value
    };
    
    fetch('/sanjose/entradas/procesar_entrada.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(modalConfirmar).hide();
            showNotification('Entrada registrada correctamente', 'success');
            
            // Limpiar y redirigir
            setTimeout(() => {
                window.location.href = 'historial_entradas.php';
            }, 1500);
        } else {
            showNotification(data.message || 'Error al guardar', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión', 'error');
    });
}

// =============================================
// UTILIDADES
// =============================================
function mantenerFocoEnBusqueda() {
    if (searchInput) {
        document.addEventListener('click', function(e) {
            if (e.target !== searchInput && !e.target.closest('.modal-content')) {
                setTimeout(() => searchInput.focus(), 10);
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
    } catch (e) {}
}

function updateTime() {
    const now = new Date();
    document.getElementById('currentTime').textContent = 
        now.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
}

function showNotification(message, type = 'success') {
    let notification = document.getElementById('notification');
    notification.style.background = type === 'success' ? '#27ae60' : '#e74c3c';
    notification.textContent = message;
    notification.style.display = 'block';
    setTimeout(() => notification.style.display = 'none', 2000);
}

// Atajos de teclado
document.addEventListener('keydown', function(e) {
    if (e.target.tagName === 'INPUT') return;
    
    if (e.key === 'F2') {
        e.preventDefault();
        if (btnFinalizar) btnFinalizar.click();
    }
    
    if (e.key === 'Escape' && productosEntrada.length > 0) {
        e.preventDefault();
        if (btnCancelar) btnCancelar.click();
    }
});