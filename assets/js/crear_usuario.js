/**
 * Módulo de Creación de Usuarios
 * Punto de Venta Ferretería San José
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    // Inicializar todos los módulos
    initPasswordToggles();
    initPasswordValidation();
    initDateTimeFields();
    initFormHandlers();
    initCancelButton();
});

/**
 * Módulo para mostrar/ocultar contraseñas
 */
function initPasswordToggles() {
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (passwordInput) {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        });
    });
}

/**
 * Módulo de validación de contraseñas
 */
function initPasswordValidation() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmar-password');
    const cambiarPass = document.getElementById('cambiar_password');
    
    // Si estamos en modo edición, manejar el checkbox
    if (cambiarPass) {
        const passwordFields = document.getElementById('password-fields');
        
        cambiarPass.addEventListener('change', function() {
            if (passwordFields) {
                passwordFields.style.display = this.checked ? 'block' : 'none';
                // Quitar/poner required
                if (password) password.required = this.checked;
                if (confirmPassword) confirmPassword.required = this.checked;
            }
        });
    }
    
    if (!password || !confirmPassword) return;
    
    // Función para validar que las contraseñas coincidan
    function validatePasswords() {
        if (password.value && confirmPassword.value) {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Las contraseñas no coinciden');
                document.getElementById('password-match').innerHTML = 
                    '<span style="color:#e74c3c;"><i class="fas fa-times-circle"></i> Las contraseñas no coinciden</span>';
            } else {
                confirmPassword.setCustomValidity('');
                document.getElementById('password-match').innerHTML = 
                    '<span style="color:#27ae60;"><i class="fas fa-check-circle"></i> Las contraseñas coinciden</span>';
                showPasswordStrength(password.value);
            }
        } else {
            document.getElementById('password-match').innerHTML = '';
        }
    }
    
    // Función para mostrar fortaleza de la contraseña
    function showPasswordStrength(passwordValue) {
        const strengthIndicator = document.getElementById('password-strength');
        if (!strengthIndicator) return;
        
        let strength = 0;
        let message = '';
        let color = '';
        
        if (passwordValue.length >= 8) strength++;
        if (passwordValue.match(/[a-z]+/)) strength++;
        if (passwordValue.match(/[A-Z]+/)) strength++;
        if (passwordValue.match(/[0-9]+/)) strength++;
        if (passwordValue.match(/[$@#&!]+/)) strength++;
        
        switch(strength) {
            case 0:
            case 1:
                message = 'Muy débil';
                color = '#e74c3c';
                break;
            case 2:
                message = 'Débil';
                color = '#f39c12';
                break;
            case 3:
                message = 'Moderada';
                color = '#f1c40f';
                break;
            case 4:
                message = 'Fuerte';
                color = '#27ae60';
                break;
            case 5:
                message = 'Muy fuerte';
                color = '#2ecc71';
                break;
        }
        
        strengthIndicator.textContent = message;
        strengthIndicator.style.color = color;
    }
    
    password.addEventListener('input', validatePasswords);
    confirmPassword.addEventListener('input', validatePasswords);
}

/**
 * Módulo para establecer fechas automáticas
 */
function initDateTimeFields() {
    const fechaCreacion = document.getElementById('fecha-creacion');
    const ultimoAcceso = document.getElementById('ultimo-acceso');
    
    if (fechaCreacion) {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        fechaCreacion.value = `${year}-${month}-${day}`;
    }
    
    if (ultimoAcceso) {
        ultimoAcceso.value = new Date().toISOString();
    }
}

/**
 * Módulo de manejo del formulario - VERSIÓN REAL (NO SIMULACIÓN)
 */
function initFormHandlers() {
    const form = document.getElementById('form-crear-usuario');
    
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Validar contraseñas si existen
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmar-password');
        const cambiarPass = document.getElementById('cambiar_password');
        
        // Si estamos en modo edición y el checkbox NO está marcado, no validar contraseñas
        const debeValidarPass = !cambiarPass || (cambiarPass && cambiarPass.checked) || !document.getElementById('id')?.value;
        
        if (debeValidarPass && password && confirmPassword) {
            if (password.value !== confirmPassword.value) {
                showNotification('Las contraseñas no coinciden. Por favor, verifique.', 'error');
                return;
            }
            
            if (password.value.length > 0 && password.value.length < 8) {
                showNotification('La contraseña debe tener al menos 8 caracteres', 'error');
                return;
            }
        }
        
        // Validar campos requeridos
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        // Mostrar estado de carga
        const submitBtn = form.querySelector('.btn-submit');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';
        submitBtn.disabled = true;
        
        try {
            // ===== ENVÍO REAL CON FETCH =====
            const formData = new FormData(form);
            
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            
            // Verificar si la respuesta es JSON
            const contentType = response.headers.get('content-type');
            
            if (contentType && contentType.includes('application/json')) {
                // Respuesta JSON
                const data = await response.json();
                
                if (data.success) {
                    // Mostrar mensaje de éxito
                    showNotification(data.message || 'Operación exitosa', 'success');
                    
                    // Redirigir después de 1.5 segundos
                    setTimeout(() => {
                        window.location.href = data.redirect || 'lista_usuarios.php';
                    }, 1500);
                    
                } else {
                    // Mostrar error
                    showNotification(data.message || 'Error al guardar usuario', 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
                
            } else {
                // Respuesta HTML (probablemente una redirección o error)
                const text = await response.text();
                
                // Si hay una redirección, seguirla
                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    // Si es HTML de error, mostrarlo
                    console.error('Respuesta no JSON:', text);
                    
                    // Intentar extraer mensaje de error del HTML
                    const errorMatch = text.match(/<div class="alert alert-danger">(.*?)<\/div>/);
                    const errorMsg = errorMatch ? errorMatch[1] : 'Error en el servidor';
                    
                    showNotification(errorMsg, 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }
            
        } catch (error) {
            console.error('Error detallado:', error);
            showNotification('Error: ' + error.message, 'error');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

/**
 * Módulo del botón cancelar
 */
function initCancelButton() {
    const btnCancelar = document.getElementById('btnCancelar');
    const form = document.getElementById('form-crear-usuario');

    if (!btnCancelar || !form) return;

    // Verifica si hay datos escritos
    function hayDatosEnFormulario() {
        const campos = form.querySelectorAll('input, select, textarea');
        
        for (let campo of campos) {
            if (campo.type === 'radio' || campo.type === 'checkbox') continue;
            if (campo.value.trim() !== '' && campo.id !== 'password' && campo.id !== 'confirmar-password') {
                return true;
            }
        }
        return false;
    }

    btnCancelar.addEventListener('click', function (e) {
        e.preventDefault();

        // Si está vacío → salir directo
        if (!hayDatosEnFormulario()) {
            window.location.href = 'lista_usuarios.php';
            return;
        }

        // Configurar modal de confirmación
        const modalTitulo = document.getElementById('modalTitulo');
        const modalMensaje = document.getElementById('modalMensaje');
        
        if (modalTitulo) modalTitulo.textContent = '¿Estás seguro?';
        if (modalMensaje) modalMensaje.textContent = 'Los datos no guardados se perderán.';

        const modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));

        // Configurar botón confirmar
        const btnConfirmar = document.getElementById('btnConfirmarAccion');
        
        // Clonar para eliminar eventos anteriores
        const nuevoBtnConfirmar = btnConfirmar.cloneNode(true);
        btnConfirmar.parentNode.replaceChild(nuevoBtnConfirmar, btnConfirmar);
        nuevoBtnConfirmar.id = 'btnConfirmarAccion';

        nuevoBtnConfirmar.addEventListener('click', function () {
            window.location.href = 'lista_usuarios.php';
        });

        modal.show();
    });
}

/**
 * Muestra notificaciones usando SweetAlert2
 */
function showNotification(message, type = 'success') {
    if (typeof Swal !== 'undefined') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        Toast.fire({
            icon: type,
            title: message
        });
    } else {
        // Fallback si SweetAlert no está disponible
        alert(message);
    }
}
/**
 * Activar/Desactivar usuario
 * @param {number} userId - ID del usuario
 * @param {number} estadoActual - 1 activo, 0 inactivo
 */
function toggleEstado(userId, estadoActual) {
    const nuevoEstado = estadoActual === 1 ? 0 : 1;
    const accion = nuevoEstado === 1 ? 'activar' : 'desactivar';
    const usuario = event.target.closest('tr').querySelector('td:nth-child(2) strong').textContent;
    
    // Configurar modal de confirmación
    document.getElementById('modalTitulo').textContent = 
        `¿${accion === 'activar' ? 'Activar' : 'Desactivar'} usuario?`;
    
    document.getElementById('modalMensaje').textContent = 
        `¿Estás seguro que deseas ${accion} al usuario "${usuario}"?`;
    
    const modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
    
    // Configurar botón confirmar
    const btnConfirmar = document.getElementById('btnConfirmarAccion');
    
    // Clonar para eliminar eventos anteriores
    const nuevoBtnConfirmar = btnConfirmar.cloneNode(true);
    btnConfirmar.parentNode.replaceChild(nuevoBtnConfirmar, btnConfirmar);
    nuevoBtnConfirmar.id = 'btnConfirmarAccion';
    
    nuevoBtnConfirmar.addEventListener('click', async function() {
        // Mostrar loading
        Swal.fire({
            title: 'Procesando...',
            text: 'Por favor espere',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        try {
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('estado', nuevoEstado);
            
            const response = await fetch('toggle_estado.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            Swal.close();
            modal.hide();
            
            if (data.success) {
                // Actualizar la fila en la tabla
                actualizarEstadoEnTabla(userId, nuevoEstado);
                
                Swal.fire({
                    icon: 'success',
                    title: '¡Listo!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message
                });
            }
            
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión'
            });
        }
    });
    
    modal.show();
}

/**
 * Actualizar el estado visual en la tabla después del cambio
 */
function actualizarEstadoEnTabla(userId, nuevoEstado) {
    const fila = document.querySelector(`tr[data-id="${userId}"]`);
    if (!fila) return;
    
    const celdaEstado = fila.querySelector('.status-badge');
    const boton = fila.querySelector('.btn-action:last-child');
    
    if (nuevoEstado === 1) {
        // Activo
        celdaEstado.className = 'status-badge status-active';
        celdaEstado.innerHTML = '<i class="fas fa-circle"></i> Activo';
        
        boton.className = 'btn-action btn-deactivate';
        boton.innerHTML = '<i class="fas fa-ban"></i>';
        boton.setAttribute('onclick', `toggleEstado(${userId}, 1)`);
    } else {
        // Inactivo
        celdaEstado.className = 'status-badge status-inactive';
        celdaEstado.innerHTML = '<i class="fas fa-circle"></i> Inactivo';
        
        boton.className = 'btn-action btn-activate';
        boton.innerHTML = '<i class="fas fa-check"></i>';
        boton.setAttribute('onclick', `toggleEstado(${userId}, 0)`);
    }
}