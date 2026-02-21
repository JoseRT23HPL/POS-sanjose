/**
 * Módulo de Creación de Productos - Versión Completa
 */

document.addEventListener('DOMContentLoaded', function() {
    initNAButton();
    initViewBarcodeButton();
    initNuevaCategoria();
    initNuevaMarca();
    initPrecioMinimoValidation();
    initFormHandlers();
});

/**
 * Botón N/A para código de barras
 */
function initNAButton() {
    const btnNA = document.getElementById('btnNA');
    const inputEAN = document.getElementById('ean');
    const btnVerCodigo = document.getElementById('btnVerCodigo');
    
    if (!btnNA || !inputEAN) return;
    
    btnNA.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Generar código NA + timestamp + random
        const timestamp = Date.now().toString().slice(-8);
        const random = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
        const codigoGenerado = `NA${timestamp}${random}`.slice(0, 13); // Máximo 13 chars
        
        inputEAN.value = codigoGenerado;
        inputEAN.readOnly = true;
        
        if (btnVerCodigo) {
            btnVerCodigo.style.display = 'flex';
        }
        
        showNotification('Código NA generado automáticamente', 'success');
        generarCodigoBarras(codigoGenerado);
    });
}

/**
 * Botón Ver código de barras
 */
function initViewBarcodeButton() {
    const btnVerCodigo = document.getElementById('btnVerCodigo');
    const inputEAN = document.getElementById('ean');
    
    if (!btnVerCodigo || !inputEAN) return;
    
    btnVerCodigo.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (inputEAN.value) {
            generarCodigoBarras(inputEAN.value);
        }
    });
}

/**
 * Genera código de barras en modal
 */
function generarCodigoBarras(codigo) {
    // Crear modal dinámico si no existe
    let modal = document.getElementById('modalCodigoBarras');
    
    if (!modal) {
        modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'modalCodigoBarras';
        modal.setAttribute('tabindex', '-1');
        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-barcode me-2"></i>Código de Barras</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="barcode-container" style="padding: 20px;">
                            <svg id="barcode-svg"></svg>
                        </div>
                        <div class="codigo-generado mt-3" style="font-family: monospace; font-size: 1.2rem; color: var(--primary);"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }
    
    const codigoSpan = modal.querySelector('.codigo-generado');
    if (codigoSpan) codigoSpan.textContent = `Código: ${codigo}`;
    
    try {
        JsBarcode("#barcode-svg", codigo, {
            format: "CODE128",
            lineColor: "#1a2980",
            width: 2,
            height: 80,
            displayValue: true,
            fontSize: 16,
            font: "monospace"
        });
    } catch (error) {
        console.error('Error generando código:', error);
    }
    
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();
}

/**
 * Modal nueva categoría
 */
function initNuevaCategoria() {
    const btnNueva = document.getElementById('btnNuevaCategoria');
    if (!btnNueva) return;
    
    btnNueva.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('modalNuevaCategoria'));
        
        document.getElementById('cat_nombre').value = '';
        document.getElementById('cat_descripcion').value = '';
        
        modal.show();
        
        const btnGuardar = document.getElementById('btnGuardarCategoria');
        const nuevoBtnGuardar = btnGuardar.cloneNode(true);
        btnGuardar.parentNode.replaceChild(nuevoBtnGuardar, btnGuardar);
        nuevoBtnGuardar.id = 'btnGuardarCategoria';
        
        nuevoBtnGuardar.addEventListener('click', async function() {
            const nombre = document.getElementById('cat_nombre').value;
            const descripcion = document.getElementById('cat_descripcion').value;
            
            if (!nombre) {
                showNotification('El nombre de la categoría es obligatorio', 'error');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('nombre', nombre);
                formData.append('descripcion', descripcion);
                
                const response = await fetch('guardar_categoria.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    const select = document.getElementById('categoria_id');
                    const option = document.createElement('option');
                    option.value = data.id;
                    option.text = nombre;
                    option.selected = true;
                    select.appendChild(option);
                    
                    bootstrap.Modal.getInstance(document.getElementById('modalNuevaCategoria')).hide();
                    showNotification('Categoría guardada', 'success');
                } else {
                    showNotification(data.message, 'error');
                }
                
            } catch (error) {
                console.error('Error:', error);
                showNotification('Error al guardar', 'error');
            }
        });
    });
}

/**
 * Modal nueva marca
 */
function initNuevaMarca() {
    const btnNueva = document.getElementById('btnNuevaMarca');
    if (!btnNueva) return;
    
    btnNueva.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('modalNuevaMarca'));
        
        document.getElementById('marca_nombre').value = '';
        document.getElementById('marca_descripcion').value = '';
        
        modal.show();
        
        const btnGuardar = document.getElementById('btnGuardarMarca');
        const nuevoBtnGuardar = btnGuardar.cloneNode(true);
        btnGuardar.parentNode.replaceChild(nuevoBtnGuardar, btnGuardar);
        nuevoBtnGuardar.id = 'btnGuardarMarca';
        
        nuevoBtnGuardar.addEventListener('click', async function() {
            const nombre = document.getElementById('marca_nombre').value;
            const descripcion = document.getElementById('marca_descripcion').value;
            
            if (!nombre) {
                showNotification('El nombre de la marca es obligatorio', 'error');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('nombre', nombre);
                formData.append('descripcion', descripcion);
                
                const response = await fetch('guardar_marca.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    const select = document.getElementById('marca_id');
                    const option = document.createElement('option');
                    option.value = data.id;
                    option.text = nombre;
                    option.selected = true;
                    select.appendChild(option);
                    
                    bootstrap.Modal.getInstance(document.getElementById('modalNuevaMarca')).hide();
                    showNotification('Marca guardada', 'success');
                } else {
                    showNotification(data.message, 'error');
                }
                
            } catch (error) {
                console.error('Error:', error);
                showNotification('Error al guardar', 'error');
            }
        });
    });
}

/**
 * Validación de precio mínimo
 */
function initPrecioMinimoValidation() {
    const precioVenta = document.getElementById('precio_venta');
    const precioMinimo = document.getElementById('precio_minimo');
    
    if (!precioVenta || !precioMinimo) return;
    
    function validate() {
        if (precioMinimo.value && precioVenta.value) {
            if (parseFloat(precioMinimo.value) > parseFloat(precioVenta.value)) {
                precioMinimo.setCustomValidity('El precio mínimo no puede ser mayor al precio de venta');
                showFieldError(precioMinimo, 'El precio mínimo no puede ser mayor al precio de venta');
            } else {
                precioMinimo.setCustomValidity('');
                clearFieldError(precioMinimo);
            }
        } else {
            precioMinimo.setCustomValidity('');
            clearFieldError(precioMinimo);
        }
    }
    
    precioVenta.addEventListener('input', validate);
    precioMinimo.addEventListener('input', validate);
}

/**
 * Manejo del formulario
 */
function initFormHandlers() {
    const form = document.getElementById('form-crear-producto');
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Validar precio mínimo
        const precioVenta = document.getElementById('precio_venta');
        const precioMinimo = document.getElementById('precio_minimo');
        
        if (precioMinimo.value && precioVenta.value) {
            if (parseFloat(precioMinimo.value) > parseFloat(precioVenta.value)) {
                showNotification('El precio mínimo no puede ser mayor al precio de venta', 'error');
                return;
            }
        }
        
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        const submitBtn = form.querySelector('.btn-submit');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';
        submitBtn.disabled = true;
        
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification(data.message || 'Producto guardado', 'success');
                setTimeout(() => {
                    window.location.href = 'lista_productos.php';
                }, 1500);
            } else {
                showNotification(data.message || 'Error al guardar', 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
            
        } catch (error) {
            console.error('Error:', error);
            showNotification('Error de conexión', 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

// Utilidades
function showFieldError(field, message) {
    const formGroup = field.closest('.form-group');
    let errorDiv = formGroup.querySelector('.field-error');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = '#e74c3c';
        errorDiv.style.fontSize = '0.8rem';
        errorDiv.style.marginTop = '4px';
        formGroup.appendChild(errorDiv);
    }
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
}

function clearFieldError(field) {
    const formGroup = field.closest('.form-group');
    const errorDiv = formGroup.querySelector('.field-error');
    if (errorDiv) errorDiv.remove();
}
function showNotification(message, type = 'success') {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    } else {
        alert(message);
    }
} // ← ESTA LLAVE CIERRA showNotification

// =============================================
// FUNCIÓN PARA VER DETALLES DEL PRODUCTO
// =============================================
function verProducto(id) {
    // Mostrar loading
    Swal.fire({
        title: 'Cargando...',
        text: 'Obteniendo información del producto',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });


    // Petición AJAX
    fetch('obtener_producto.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            
            if (data.success) {
                const p = data.producto;
                
                // Formatear precios
                const precioVenta = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(p.precio_venta);
                const precioCompra = p.precio_compra ? new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(p.precio_compra) : '—';
                const precioMinimo = p.precio_minimo ? new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(p.precio_minimo) : '—';
                
                // Determinar ícono de stock
                const stockIcon = p.stock == 0 ? '🔴' : (p.stock <= p.stock_minimo ? '🟡' : '🟢');
                
                // Crear HTML del modal
                const html = `
                    <div style="text-align: left; font-family: 'Segoe UI', sans-serif;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f0f0f0;">
                            <div>
                                <h4 style="margin: 0; color: #1a2980;">${p.nombre}</h4>
                                <p style="margin: 5px 0 0; color: #7f8c8d; font-size: 0.9rem;">
                                    ${p.codigo} 
                                    ${p.ean ? `<span style="margin-left: 10px;">EAN: ${p.ean}</span>` : ''}
                                </p>
                            </div>
                            <div style="background: linear-gradient(135deg, #1a2980, #26d0ce); color: white; padding: 10px 20px; border-radius: 50px; text-align: center;">
                                <div style="font-size: 0.7rem;">PRECIO</div>
                                <div style="font-size: 1.3rem; font-weight: 700;">${precioVenta}</div>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                <div style="color: #7f8c8d; font-size: 0.8rem;">Categoría</div>
                                <div style="font-weight: 600;">${p.categoria_nombre || '—'}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                <div style="color: #7f8c8d; font-size: 0.8rem;">Marca</div>
                                <div style="font-weight: 600;">${p.marca_nombre || '—'}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                <div style="color: #7f8c8d; font-size: 0.8rem;">Unidad</div>
                                <div style="font-weight: 600;">${p.unidad_nombre || '—'} ${p.unidad_abreviatura ? '(' + p.unidad_abreviatura + ')' : ''}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                <div style="color: #7f8c8d; font-size: 0.8rem;">IVA</div>
                                <div style="font-weight: 600;">${p.aplica_iva ? 'Sí' : 'No'}</div>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 15px;">
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px; text-align: center;">
                                <div style="color: #7f8c8d; font-size: 0.75rem;">Compra</div>
                                <div style="font-weight: 600;">${precioCompra}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px; text-align: center;">
                                <div style="color: #7f8c8d; font-size: 0.75rem;">Mínimo</div>
                                <div style="font-weight: 600;">${precioMinimo}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px; text-align: center;">
                                <div style="color: #7f8c8d; font-size: 0.75rem;">Stock</div>
                                <div style="font-weight: 600; color: ${p.stock_color};">${stockIcon} ${p.stock} ${p.unidad_abreviatura || ''}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px; text-align: center;">
                                <div style="color: #7f8c8d; font-size: 0.75rem;">Mínimo</div>
                                <div style="font-weight: 600;">${p.stock_minimo} ${p.unidad_abreviatura || ''}</div>
                            </div>
                        </div>
                        
                        ${p.descripcion ? `
                        <div style="margin-bottom: 15px;">
                            <div style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">Descripción</div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px;">${p.descripcion}</div>
                        </div>
                        ` : ''}
                        
                        ${p.ubicacion ? `
                        <div style="margin-bottom: 15px;">
                            <div style="color: #7f8c8d; font-size: 0.8rem; margin-bottom: 5px;">Ubicación</div>
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 8px;">${p.ubicacion}</div>
                        </div>
                        ` : ''}
                        
                        <div style="font-size: 0.8rem; color: #95a5a6; text-align: right; margin-top: 10px;">
                            Registrado: ${p.created_at_formateada}
                        </div>
                    </div>
                `;
                
                Swal.fire({
                    title: '📦 Detalles del Producto',
                    html: html,
                    icon: 'info',
                    width: '700px',
                    confirmButtonText: 'Cerrar',
                    confirmButtonColor: '#1a2980',
                    showCloseButton: true
                });
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'No se pudo obtener la información'
                });
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión: ' + error.message
            });
        });
}
/**
 * Eliminar un producto
 */
function eliminarProducto(id) {
    // Obtener el nombre del producto de la fila (para mostrarlo en el modal)
    const row = event.target.closest('tr');
    const nombreProducto = row?.querySelector('td:nth-child(2) strong')?.textContent || 'este producto';
    
    // Mostrar confirmación
    Swal.fire({
        title: '¿Eliminar producto?',
        html: `¿Estás seguro de eliminar <strong>${nombreProducto}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#7f8c8d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar loading
            Swal.fire({
                title: 'Eliminando...',
                text: 'Por favor espera',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Petición AJAX
            const formData = new FormData();
            formData.append('id', id);
            
            fetch('eliminar_producto.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Eliminar la fila de la tabla
                    if (row) {
                        row.remove();
                    }
                    
                    // Mostrar éxito y recargar si es necesario
                    Swal.fire({
                        icon: 'success',
                        title: '¡Eliminado!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Opcional: recargar para actualizar contadores
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión'
                });
            });
        }
    });
}