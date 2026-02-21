// ========== INICIALIZACIÓN ==========
document.addEventListener('DOMContentLoaded', function() {
    // Crear partículas decorativas
    createParticles();
    
    // Configurar formulario de login
    setupLoginForm();
    
    // Verificar estado de conexión
    checkConnectionStatus();
    
    // Cargar usuario recordado si existe
    loadRememberedUser();
    
    // Inicializar tooltips de Bootstrap
    initializeTooltips();
});

// ========== PARTÍCULAS DECORATIVAS ==========
function createParticles() {
    const particlesContainer = document.getElementById('particles');
    if (!particlesContainer) return;
    
    const particleCount = 50;
    
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        
        // Tamaño aleatorio
        const size = Math.random() * 5 + 2;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        
        // Posición aleatoria
        particle.style.left = `${Math.random() * 100}%`;
        particle.style.top = `${Math.random() * 100}%`;
        
        // Opacidad aleatoria
        particle.style.opacity = Math.random() * 0.5 + 0.2;
        
        // Duración de animación aleatoria
        const duration = Math.random() * 20 + 10;
        particle.style.animationDuration = `${duration}s`;
        particle.style.animationDelay = `${Math.random() * 5}s`;
        
        particlesContainer.appendChild(particle);
    }
}

// ========== FORMULARIO DE LOGIN ==========
function setupLoginForm() {
    const loginForm = document.querySelector('.login-form');
    
    if (!loginForm) return;
    
    // Configurar efectos visuales en los inputs
    setupInputEffects();
    
    // Configurar el envío del formulario
    loginForm.addEventListener('submit', function(e) {
        // Validación básica del lado del cliente
        const usuario = this.querySelector('input[name="usuario"]').value;
        const password = this.querySelector('input[name="password"]').value;
        
        if (!usuario || !password) {
            e.preventDefault();
            showAlert('Por favor complete todos los campos', 'danger');
            
            // Efecto de vibración en el formulario
            loginForm.classList.add('animate__animated', 'animate__shakeX');
            setTimeout(() => {
                loginForm.classList.remove('animate__animated', 'animate__shakeX');
            }, 1000);
            return;
        }
        
        // Guardar usuario si está marcado "Recordarme"
        handleRememberUser(usuario);
        
        // Efecto de carga
        const loginBtn = loginForm.querySelector('.btn-login');
        const originalText = loginBtn.innerHTML;
        
        loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>VERIFICANDO...';
        loginBtn.disabled = true;
        
        // Restaurar el botón después de 2 segundos (máximo)
        setTimeout(() => {
            loginBtn.innerHTML = originalText;
            loginBtn.disabled = false;
        }, 2000);
    });
}

// ========== EFECTOS EN INPUTS ==========
function setupInputEffects() {
    const inputs = document.querySelectorAll('.form-control');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            const icon = this.parentElement.querySelector('.input-icon');
            if (icon) icon.style.color = '#3498db';
        });
        
        input.addEventListener('blur', function() {
            const icon = this.parentElement.querySelector('.input-icon');
            if (icon) icon.style.color = '#7f8c8d';
        });
    });
}

// ========== MANEJAR RECORDAR USUARIO ==========
function handleRememberUser(usuario) {
    const rememberMe = document.getElementById('rememberMe');
    
    if (rememberMe && rememberMe.checked && usuario) {
        localStorage.setItem('rememberedUser', JSON.stringify({
            username: usuario
        }));
    } else if (rememberMe && !rememberMe.checked) {
        localStorage.removeItem('rememberedUser');
    }
}

// ========== CARGAR USUARIO RECORDADO ==========
function loadRememberedUser() {
    const remembered = localStorage.getItem('rememberedUser');
    if (remembered) {
        try {
            const user = JSON.parse(remembered);
            const usernameInput = document.querySelector('input[name="usuario"]');
            if (usernameInput) {
                usernameInput.value = user.username || '';
                document.getElementById('rememberMe').checked = true;
            }
        } catch (e) {
            console.error('Error al cargar usuario recordado:', e);
            localStorage.removeItem('rememberedUser');
        }
    }
}

// ========== VERIFICAR ESTADO DE CONEXIÓN ==========
function checkConnectionStatus() {
    const statusElement = document.getElementById('connectionStatus');
    if (!statusElement) return;
    
    function updateStatus() {
        if (navigator.onLine) {
            statusElement.innerHTML = '<i class="fas fa-wifi me-1"></i> Conectado';
            statusElement.className = 'text-success';
        } else {
            statusElement.innerHTML = '<i class="fas fa-wifi-slash me-1"></i> Modo Offline';
            statusElement.className = 'text-warning';
        }
    }
    
    // Estado inicial
    updateStatus();
    
    // Escuchar cambios en la conexión
    window.addEventListener('online', updateStatus);
    window.addEventListener('offline', updateStatus);
}

// ========== MOSTRAR ALERTAS ==========
function showAlert(message, type) {
    // Verificar si ya existe una alerta
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    // Crear elemento de alerta
    const alertDiv = document.createElement('div');
    alertDiv.className = `custom-alert alert alert-${type} alert-dismissible fade show`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    // Agregar al documento
    document.body.appendChild(alertDiv);
    
    // Auto-eliminar después de 5 segundos
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.classList.remove('show');
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 300);
        }
    }, 5000);
}

// ========== INICIALIZAR TOOLTIPS ==========
function initializeTooltips() {
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

// ========== FUNCIÓN PARA MOSTRAR AÑO ACTUAL ==========
function updateCurrentYear() {
    const yearElements = document.querySelectorAll('.current-year');
    const currentYear = new Date().getFullYear();
    
    yearElements.forEach(element => {
        element.textContent = currentYear;
    });
}

// Llamar a la función cuando cargue el documento
document.addEventListener('DOMContentLoaded', updateCurrentYear);