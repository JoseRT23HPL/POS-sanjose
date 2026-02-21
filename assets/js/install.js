// Inicializar AOS
AOS.init({
    once: true,
    duration: 600,
});

// Variables
let currentStep = 1;
let installationProgress = 0;
let formData = {
    admin: {},
    empresa: {},
    config: {}
};

// Elementos del DOM
const step1 = document.getElementById('step1');
const step2 = document.getElementById('step2');
const step3 = document.getElementById('step3');
const step4 = document.getElementById('step4');
const progressSteps = document.querySelectorAll('.progress-step');
const loadingOverlay = document.getElementById('loadingOverlay');
const loadingTitle = document.getElementById('loadingTitle');
const loadingText = document.getElementById('loadingText');
const loadingProgressBar = document.getElementById('loadingProgressBar');
const toastContainer = document.getElementById('toastContainer');

// ==================== VALIDACIONES EN TIEMPO REAL ====================

// Validación de nombre (solo letras y espacios)
document.getElementById('nombre')?.addEventListener('input', function(e) {
    this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    validateFieldRealTime(this, 'nombre');
});

// Validación de usuario (solo letras, números y guión bajo)
document.getElementById('usuario')?.addEventListener('input', function(e) {
    this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
    validateFieldRealTime(this, 'usuario');
});

// Validación de email
document.getElementById('email')?.addEventListener('input', function(e) {
    validateFieldRealTime(this, 'email');
});

// Validación de teléfono (solo números, +, -, espacios, paréntesis)
document.getElementById('telefono')?.addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9+\-\s()]/g, '');
    validateFieldRealTime(this, 'telefono');
});

// Validación de RFC (mayúsculas y números)
document.getElementById('rfc')?.addEventListener('input', function(e) {
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9&Ñ]/g, '');
    validateFieldRealTime(this, 'rfc');
});

// Validación de dirección (mínimo 3 caracteres)
document.getElementById('direccion')?.addEventListener('input', function(e) {
    validateFieldRealTime(this, 'direccion');
});

// Validación de nombre comercial
document.getElementById('nombre_comercial')?.addEventListener('input', function(e) {
    validateFieldRealTime(this, 'nombre_comercial');
});

// Validación de razón social
document.getElementById('razon_social')?.addEventListener('input', function(e) {
    validateFieldRealTime(this, 'razon_social');
});

// Validación de IVA
document.getElementById('iva')?.addEventListener('input', function(e) {
    validateFieldRealTime(this, 'iva');
});

// Validación de contraseña en tiempo real
document.getElementById('password')?.addEventListener('input', function() {
    validatePasswordRealTime();
    validatePasswordMatch();
});

document.getElementById('confirmPassword')?.addEventListener('input', function() {
    validatePasswordMatch();
});

// ==================== FUNCIÓN PRINCIPAL DE VALIDACIÓN EN TIEMPO REAL ====================

function validateFieldRealTime(field, type) {
    const value = field.value.trim();
    const formGroup = field.closest('.form-group');
    
    // Eliminar mensaje de error anterior si existe
    const oldMessage = formGroup.querySelector('.field-message');
    if (oldMessage) {
        oldMessage.remove();
    }
    
    // Quitar clases anteriores
    field.classList.remove('is-valid', 'is-invalid');
    
    // Si el campo está vacío, no mostrar nada (solo si no es obligatorio mostrar)
    if (value === '') {
        // Para campos obligatorios, mostrar advertencia suave
        if (isRequired(type)) {
            showFieldMessage(formGroup, 'Campo obligatorio', 'warning');
        }
        return;
    }
    
    // Validar según tipo
    const validation = validateByType(type, value);
    
    if (validation.valid) {
        field.classList.add('is-valid');
        showFieldMessage(formGroup, '✓ Correcto', 'success');
    } else {
        field.classList.add('is-invalid');
        showFieldMessage(formGroup, validation.message, 'error');
    }
}

function isRequired(type) {
    const requiredFields = ['nombre', 'usuario', 'email', 'password', 'nombre_comercial', 
                           'razon_social', 'rfc', 'direccion'];
    return requiredFields.includes(type);
}

function validateByType(type, value) {
    switch(type) {
        case 'nombre':
        case 'nombre_comercial':
        case 'razon_social':
            if (value.length < 3) {
                return { valid: false, message: 'Mínimo 3 caracteres' };
            }
            if (value.length > 100) {
                return { valid: false, message: 'Máximo 100 caracteres' };
            }
            return { valid: true, message: 'Correcto' };
            
        case 'usuario':
            if (value.length < 4) {
                return { valid: false, message: 'Mínimo 4 caracteres' };
            }
            if (value.length > 20) {
                return { valid: false, message: 'Máximo 20 caracteres' };
            }
            if (!/^[a-zA-Z0-9_]+$/.test(value)) {
                return { valid: false, message: 'Solo letras, números y guión bajo' };
            }
            return { valid: true, message: 'Usuario disponible' };
            
        case 'email':
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                return { valid: false, message: 'Email no válido' };
            }
            return { valid: true, message: 'Email válido' };
            
        case 'telefono':
            if (value === '') return { valid: true, message: 'Opcional' };
            const phoneRegex = /^[0-9+\-\s()]{7,20}$/;
            if (!phoneRegex.test(value)) {
                return { valid: false, message: 'Formato: 10-20 dígitos' };
            }
            return { valid: true, message: 'Teléfono válido' };
            
        case 'rfc':
            if (value.length < 12) {
                return { valid: false, message: 'Faltan caracteres' };
            }
            if (value.length > 13) {
                return { valid: false, message: 'Excede 13 caracteres' };
            }
            if (!/^[A-Z0-9&Ñ]+$/.test(value)) {
                return { valid: false, message: 'Solo mayúsculas y números' };
            }
            return { valid: true, message: 'RFC válido' };
            
        case 'direccion':
            if (value.length < 3) {
                return { valid: false, message: 'Mínimo 3 caracteres' };
            }
            return { valid: true, message: 'Dirección válida' };
            
        case 'iva':
            if (value === '') return { valid: true, message: 'Se usará 16%' };
            const ivaNum = parseFloat(value.replace('%', ''));
            if (isNaN(ivaNum)) {
                return { valid: false, message: 'Debe ser un número' };
            }
            if (ivaNum < 0 || ivaNum > 100) {
                return { valid: false, message: 'Entre 0 y 100' };
            }
            return { valid: true, message: 'IVA válido' };
            
        default:
            return { valid: true, message: '' };
    }
}

function showFieldMessage(formGroup, message, type) {
    const messageDiv = document.createElement('small');
    messageDiv.className = `field-message field-${type}`;
    
    const icon = type === 'success' ? '✓' : type === 'error' ? '✗' : '⚠';
    messageDiv.innerHTML = `${icon} ${message}`;
    
    formGroup.appendChild(messageDiv);
}

// ==================== VALIDACIÓN DE CONTRASEÑA EN TIEMPO REAL ====================

function validatePasswordRealTime() {
    const password = document.getElementById('password').value;
    const formGroup = document.getElementById('password').closest('.form-group');
    
    // Eliminar mensaje anterior
    const oldMessage = formGroup.querySelector('.field-message');
    if (oldMessage) oldMessage.remove();
    
    if (password === '') {
        showFieldMessage(formGroup, 'Campo obligatorio', 'warning');
        return;
    }
    
    // Verificar requisitos
    const requirements = [
        { test: password.length >= 8, text: '8+ caracteres' },
        { test: /[A-Z]/.test(password), text: '1 mayúscula' },
        { test: /[a-z]/.test(password), text: '1 minúscula' },
        { test: /[0-9]/.test(password), text: '1 número' },
        { test: /[!@#$%^&*(),.?":{}|<>]/.test(password), text: '1 especial' }
    ];
    
    const passed = requirements.filter(r => r.test).length;
    const failed = requirements.filter(r => !r.test);
    
    // Crear contenedor de requisitos
    let reqContainer = formGroup.querySelector('.password-requirements');
    if (!reqContainer) {
        reqContainer = document.createElement('div');
        reqContainer.className = 'password-requirements';
        formGroup.appendChild(reqContainer);
    }
    
    // Mostrar requisitos
    reqContainer.innerHTML = '<small style="display:block; margin-top:8px; font-size:0.8rem;">Requisitos:</small>';
    requirements.forEach(req => {
        const reqDiv = document.createElement('div');
        reqDiv.style.cssText = 'font-size:0.75rem; margin:2px 0; display:flex; align-items:center; gap:4px;';
        
        if (req.test) {
            reqDiv.innerHTML = '<span style="color:#10b981;">✓</span> <span style="color:#10b981;">' + req.text + '</span>';
        } else {
            reqDiv.innerHTML = '<span style="color:#9ca3af;">○</span> <span style="color:#9ca3af;">' + req.text + '</span>';
        }
        
        reqContainer.appendChild(reqDiv);
    });
    
    // Mostrar fortaleza
    let strengthText = '';
    let strengthColor = '';
    
    if (passed <= 2) {
        strengthText = 'Contraseña débil';
        strengthColor = '#ef4444';
        document.getElementById('password').classList.add('is-invalid');
    } else if (passed <= 3) {
        strengthText = 'Contraseña regular';
        strengthColor = '#f59e0b';
        document.getElementById('password').classList.add('is-invalid');
    } else if (passed <= 4) {
        strengthText = 'Contraseña buena';
        strengthColor = '#3b82f6';
        document.getElementById('password').classList.remove('is-invalid', 'is-valid');
    } else {
        strengthText = 'Contraseña fuerte';
        strengthColor = '#10b981';
        document.getElementById('password').classList.add('is-valid');
        document.getElementById('password').classList.remove('is-invalid');
    }
    
    const strengthDiv = document.createElement('div');
    strengthDiv.style.cssText = `margin-top:8px; padding:4px 8px; background:${strengthColor}20; border-radius:4px; color:${strengthColor}; font-size:0.75rem; font-weight:600;`;
    strengthDiv.textContent = strengthText;
    reqContainer.appendChild(strengthDiv);
    
    // Si es débil, mostrar advertencia
    if (passed < 3) {
        showFieldMessage(formGroup, 'Contraseña muy débil. Agrega más variedad.', 'error');
    }
}

function validatePasswordMatch() {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirmPassword').value;
    const formGroup = document.getElementById('confirmPassword').closest('.form-group');
    
    // Eliminar mensaje anterior
    const oldMessage = formGroup.querySelector('.field-message');
    if (oldMessage) oldMessage.remove();
    
    if (confirm === '') {
        showFieldMessage(formGroup, 'Confirma tu contraseña', 'warning');
        return;
    }
    
    if (password === confirm) {
        document.getElementById('confirmPassword').classList.add('is-valid');
        document.getElementById('confirmPassword').classList.remove('is-invalid');
        showFieldMessage(formGroup, '✓ Contraseñas coinciden', 'success');
    } else {
        document.getElementById('confirmPassword').classList.add('is-invalid');
        document.getElementById('confirmPassword').classList.remove('is-valid');
        showFieldMessage(formGroup, '✗ Las contraseñas no coinciden', 'error');
    }
}

// ==================== FUNCIONES DE NAVEGACIÓN (con validación final) ====================

function siguientePaso() {
    console.log('Validando paso 1...');
    
    // Validar todos los campos del paso 1
    const campos = [
        { id: 'nombre', nombre: 'Nombre completo' },
        { id: 'usuario', nombre: 'Usuario' },
        { id: 'email', nombre: 'Email' },
        { id: 'password', nombre: 'Contraseña' },
        { id: 'confirmPassword', nombre: 'Confirmar contraseña' }
    ];
    
    for (let campo of campos) {
        const elemento = document.getElementById(campo.id);
        if (!elemento || !elemento.value.trim()) {
            showToast(`El campo ${campo.nombre} es obligatorio`, 'error', 'Campo requerido');
            elemento?.focus();
            return;
        }
    }
    
    // Validar contraseña específicamente
    const password = document.getElementById('password').value;
    const strength = [
        password.length >= 8,
        /[A-Z]/.test(password),
        /[a-z]/.test(password),
        /[0-9]/.test(password),
        /[!@#$%^&*(),.?":{}|<>]/.test(password)
    ].filter(Boolean).length;
    
    if (strength < 3) {
        showToast('La contraseña es muy débil. Debe tener mayúsculas, minúsculas, números y caracteres especiales', 'error', 'Seguridad');
        document.getElementById('password').focus();
        return;
    }
    
    if (document.getElementById('password').value !== document.getElementById('confirmPassword').value) {
        showToast('Las contraseñas no coinciden', 'error', 'Validación');
        document.getElementById('confirmPassword').focus();
        return;
    }
    
    // Guardar datos
    formData.admin = {
        nombre: document.getElementById('nombre').value,
        usuario: document.getElementById('usuario').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value
    };
    
    // Avanzar
    step1.style.display = 'none';
    step2.style.display = 'block';
    updateProgressSteps(2);
    currentStep = 2;
    showToast('Paso 1 completado', 'success', '¡Bien!');
}

function siguientePasoEmpresa() {
    console.log('Validando paso 2...');
    
    // Validar campos obligatorios
    const campos = [
        { id: 'nombre_comercial', nombre: 'Nombre comercial' },
        { id: 'razon_social', nombre: 'Razón social' },
        { id: 'rfc', nombre: 'RFC' },
        { id: 'direccion', nombre: 'Dirección' }
    ];
    
    for (let campo of campos) {
        const elemento = document.getElementById(campo.id);
        if (!elemento || !elemento.value.trim()) {
            showToast(`El campo ${campo.nombre} es obligatorio`, 'error', 'Campo requerido');
            elemento?.focus();
            return;
        }
    }
    
    // Validar RFC
    const rfc = document.getElementById('rfc').value;
    if (rfc.length < 12 || rfc.length > 13) {
        showToast('El RFC debe tener 12 o 13 caracteres', 'error', 'Validación');
        document.getElementById('rfc').focus();
        return;
    }
    
    // Guardar datos
    formData.empresa = {
        nombre_comercial: document.getElementById('nombre_comercial').value,
        razon_social: document.getElementById('razon_social').value,
        rfc: document.getElementById('rfc').value.toUpperCase(),
        telefono: document.getElementById('telefono').value || 'Sin teléfono',
        direccion: document.getElementById('direccion').value,
        iva: document.getElementById('iva').value || '16'
    };
    
    // Avanzar
    step2.style.display = 'none';
    step3.style.display = 'block';
    updateProgressSteps(3);
    currentStep = 3;
    showToast('Paso 2 completado', 'success', '¡Bien!');
}

function completarInstalacion() {
    console.log('=== INICIANDO INSTALACIÓN ===');
    
    // Validar configuración
    if (!document.getElementById('formato_fecha').value ||
        !document.getElementById('moneda').value ||
        !document.getElementById('zona_horaria').value) {
        showToast('Completa toda la configuración', 'error', 'Campos requeridos');
        return;
    }
    
    // Mostrar loading
    showLoading('Instalando sistema', 'Preparando datos...', 10);
    
    // Recopilar todos los datos
    const allData = {
        nombre: document.getElementById('nombre').value,
        usuario: document.getElementById('usuario').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        confirm_password: document.getElementById('confirmPassword').value,
        nombre_comercial: document.getElementById('nombre_comercial').value,
        razon_social: document.getElementById('razon_social').value,
        rfc: document.getElementById('rfc').value,
        telefono: document.getElementById('telefono').value || '',
        direccion: document.getElementById('direccion').value,
        iva: document.getElementById('iva').value || '16',
        formato_fecha: document.getElementById('formato_fecha').value,
        moneda: document.getElementById('moneda').value,
        zona_horaria: document.getElementById('zona_horaria').value,
        demo: document.getElementById('demoData').checked ? 1 : 0,
        backup: document.getElementById('backupAuto').checked ? 1 : 0
    };
    
    console.log('📤 Enviando datos:', allData);
    
    updateLoading('Conectando con el servidor...', 30);
    
    fetch('process_install.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(allData)
    })
    .then(response => response.json())
    .then(data => {
        console.log('📦 Respuesta:', data);
        
        if (data.status === 'ok') {
            updateLoading('Instalación completada', 100);
            setTimeout(() => {
                hideLoading();
                document.getElementById('summaryNombre').textContent = allData.nombre;
                document.getElementById('summaryEmpresa').textContent = allData.nombre_comercial;
                step3.style.display = 'none';
                step4.style.display = 'block';
                updateProgressSteps(4);
                currentStep = 4;
                showToast('¡Instalación completada!', 'success', 'Éxito');
            }, 1000);
        } else {
            hideLoading();
            if (data.errores) {
                data.errores.forEach(error => showToast(error, 'error', 'Error'));
            } else {
                showToast(data.message || 'Error en la instalación', 'error', 'Error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        hideLoading();
        showToast('Error de conexión', 'error', 'Error crítico');
    });
}

// ==================== FUNCIONES AUXILIARES ====================

function anteriorPaso() {
    step2.style.display = 'none';
    step1.style.display = 'block';
    updateProgressSteps(1);
    currentStep = 1;
}

function anteriorPaso2() {
    step3.style.display = 'none';
    step2.style.display = 'block';
    updateProgressSteps(2);
    currentStep = 2;
}

function updateLoading(message, progress) {
    loadingText.innerHTML = message;
    loadingProgressBar.style.width = progress + '%';
}

function irAlLogin() {
    showLoading('Redirigiendo', 'Preparando login...', 50);
    setTimeout(() => window.location.href = '../index.php', 1500);
}

function cancelarInstalacion() {
    if (confirm('¿Cancelar instalación? Se perderán todos los datos.')) {
        window.location.href = '../index.php';
    }
}

function updateProgressSteps(step) {
    progressSteps.forEach((progressStep, index) => {
        progressStep.classList.remove('active', 'completed');
        
        if (index + 1 < step) {
            progressStep.classList.add('completed');
            progressStep.querySelector('.step-indicator').innerHTML = '<i class="fas fa-check"></i>';
        } else if (index + 1 === step) {
            progressStep.classList.add('active');
            progressStep.querySelector('.step-indicator').innerHTML = `<span class="step-number">${step}</span>`;
        } else {
            progressStep.querySelector('.step-indicator').innerHTML = `<span class="step-number">${index + 1}</span>`;
        }
    });
}

function showLoading(title, message, progress) {
    loadingTitle.innerHTML = title;
    loadingText.innerHTML = message;
    loadingProgressBar.style.width = progress + '%';
    loadingOverlay.style.display = 'flex';
}

function hideLoading() {
    loadingOverlay.style.display = 'none';
    loadingProgressBar.style.width = '0%';
}

function showToast(message, type = 'info', title = '') {
    const toastId = 'toast-' + Date.now();
    const titles = { success: 'Éxito', error: 'Error', warning: 'Advertencia', info: 'Información' };
    const icons = {
        success: '<i class="fas fa-check-circle"></i>',
        error: '<i class="fas fa-exclamation-circle"></i>',
        warning: '<i class="fas fa-exclamation-triangle"></i>',
        info: '<i class="fas fa-info-circle"></i>'
    };
    const colors = { success: '#10b981', error: '#ef4444', warning: '#f59e0b', info: '#3b82f6' };
    
    const toastHtml = `
        <div class="toast ${type}" id="${toastId}" style="border-left: 4px solid ${colors[type]};">
            <div class="toast-icon" style="color: ${colors[type]};">${icons[type]}</div>
            <div class="toast-content">
                <div class="toast-title">${title || titles[type]}</div>
                <div class="toast-message">${message}</div>
            </div>
            <div class="toast-close" onclick="closeToast('${toastId}')"><i class="fas fa-times"></i></div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    setTimeout(() => closeToast(toastId), 4000);
}

function closeToast(toastId) {
    const toast = document.getElementById(toastId);
    if (toast) {
        toast.style.animation = 'slideOutRight 0.3s forwards';
        setTimeout(() => toast.remove(), 300);
    }
}

// Inicializar
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        switch(currentStep) {
            case 1: siguientePaso(); break;
            case 2: siguientePasoEmpresa(); break;
            case 3: completarInstalacion(); break;
        }
    }
});