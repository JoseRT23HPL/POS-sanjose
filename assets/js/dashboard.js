/**
 * Dashboard POS Ferretería San José
 * Script de funcionalidades generales del dashboard
 * (Sin lógica del sidebar - eso está en sidebar.js)
 */

// ========== INICIALIZACIÓN ==========
document.addEventListener('DOMContentLoaded', function() {
    // NOTA: La inicialización del sidebar se hace desde sidebar.js
    
    // Configurar selectores de período
    setupPeriodSelectors();
    
    // Configurar botón de corte de caja
    setupCashCutButton();
    
    // Configurar efectos visuales
    setupVisualEffects();
    
    // Verificar estado de conexión
    checkConnectionStatus();
    
    // Cargar datos del usuario actual
    loadCurrentUser();
});

// ========== SELECTORES DE PERÍODO ==========
function setupPeriodSelectors() {
    const periodSelects = document.querySelectorAll('select');
    
    periodSelects.forEach(select => {
        select.addEventListener('change', function() {
            const period = this.value;
            
            // Mostrar indicador de carga
            this.disabled = true;
            this.style.opacity = '0.7';
            
            // Simular carga de datos
            setTimeout(() => {
                this.disabled = false;
                this.style.opacity = '1';
                
                // Notificación de actualización
                showNotification(`Datos actualizados para: ${period}`, 'success');
            }, 800);
        });
    });
}

// ========== BOTÓN DE CORTE DE CAJA ==========
function setupCashCutButton() {
    const cashCutBtn = document.querySelector('.btn-cash-cut');
    
    if (cashCutBtn) {
        cashCutBtn.addEventListener('click', function() {
            // Mostrar modal de confirmación
            if (confirm('¿Está seguro de realizar el corte de caja?\n\nEsta acción generará un reporte y reiniciará los contadores del día.')) {
                // Mostrar estado de carga
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>PROCESANDO...';
                this.disabled = true;
                
                // Simular procesamiento
                setTimeout(() => {
                    // Mostrar mensaje de éxito
                    showNotification('Corte de caja realizado exitosamente. Reporte generado.', 'success');
                    
                    // Restaurar botón
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 1500);
            }
        });
    }
}

// ========== EFECTOS VISUALES ==========
function setupVisualEffects() {
    // Efecto hover en tarjetas KPI
    const kpiCards = document.querySelectorAll('.kpi-card');
    kpiCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'var(--shadow-md)';
        });
    });
    
    // Efecto hover en estadísticas de facturación
    const billingStats = document.querySelectorAll('.billing-stat');
    billingStats.forEach(stat => {
        stat.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = 'var(--shadow-md)';
        });
        
        stat.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
}

// ========== VERIFICAR ESTADO DE CONEXIÓN ==========
function checkConnectionStatus() {
    const statusElement = document.querySelector('.connection-status');
    
    if (!statusElement) return;
    
    function updateStatus() {
        const icon = statusElement.querySelector('i');
        const text = statusElement.querySelector('span');
        
        if (navigator.onLine) {
            icon.className = 'fas fa-wifi';
            icon.style.color = 'var(--accent-light)';
            text.textContent = 'Conectado';
            statusElement.style.background = 'rgba(46, 204, 113, 0.1)';
            statusElement.style.color = 'white';
        } else {
            icon.className = 'fas fa-wifi-slash';
            icon.style.color = 'var(--warning)';
            text.textContent = 'Modo Offline';
            statusElement.style.background = 'rgba(243, 156, 18, 0.1)';
            statusElement.style.color = 'white';
            
            // Mostrar advertencia
            showNotification('Sistema en modo offline. Algunas funciones pueden estar limitadas.', 'warning');
        }
    }
    
    // Estado inicial
    updateStatus();
    
    // Escuchar cambios en la conexión
    window.addEventListener('online', updateStatus);
    window.addEventListener('offline', updateStatus);
}

// ========== CARGAR DATOS DEL USUARIO ACTUAL ==========
function loadCurrentUser() {
    try {
        // Intentar cargar usuario de sessionStorage (simulación)
        const userData = JSON.parse(sessionStorage.getItem('currentUser')) || 
                        JSON.parse(localStorage.getItem('rememberedUser'));
        
        if (userData) {
            const userAvatar = document.querySelector('.user-avatar i');
            const userName = document.querySelector('.user-details h4');
            const userRole = document.querySelector('.user-details p');
            
            if (userAvatar && userName && userRole) {
                if (userData.role === 'superadmin') {
                    userAvatar.className = 'fas fa-user-shield';
                    userRole.textContent = 'Super Administrador';
                } else if (userData.role === 'admin') {
                    userAvatar.className = 'fas fa-user-tie';
                    userRole.textContent = 'Administrador';
                } else if (userData.role === 'vendedor') {
                    userAvatar.className = 'fas fa-user';
                    userRole.textContent = 'Vendedor';
                } else {
                    userAvatar.className = 'fas fa-user';
                    userRole.textContent = 'Usuario';
                }
                
                userName.textContent = userData.name || userData.username || 'Usuario';
            }
        }
    } catch (e) {
        console.error('Error al cargar datos del usuario:', e);
    }
}

// ========== MOSTRAR NOTIFICACIONES ==========
function showNotification(message, type = 'info') {
    // Crear elemento de notificación
    const notification = document.createElement('div');
    
    // Asignar clases según el tipo
    let bgColor, icon;
    switch (type) {
        case 'success':
            bgColor = 'var(--success)';
            icon = 'fa-check-circle';
            break;
        case 'warning':
            bgColor = 'var(--warning)';
            icon = 'fa-exclamation-triangle';
            break;
        case 'danger':
            bgColor = 'var(--danger)';
            icon = 'fa-times-circle';
            break;
        case 'info':
        default:
            bgColor = 'var(--primary-light)';
            icon = 'fa-info-circle';
    }
    
    notification.className = 'notification';
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: 350px;
        animation: slideInRight 0.3s ease-out;
    `;
    
    notification.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-eliminar después de 5 segundos
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 5000);
    
    // Agregar estilos de animación si no existen
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

// ========== FUNCIONES DE UTILIDAD ==========
function formatCurrency(amount) {
    return new Intl.NumberFormat('es-MX', {
        style: 'currency',
        currency: 'MXN'
    }).format(amount);
}

function getCurrentDate() {
    const now = new Date();
    return now.toLocaleDateString('es-MX', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// ========== EXPORTAR FUNCIONES ==========
window.dashboard = {
    showNotification,
    formatCurrency,
    getCurrentDate,
    setupPeriodSelectors,
    setupCashCutButton,
    setupVisualEffects,
    checkConnectionStatus,
    loadCurrentUser
};
// ================= BLOQUEO DE SALIDA DEL SISTEMA =================

window.allowExit = false;

// Bloquear flecha atrás
history.pushState(null, null, location.href);

window.addEventListener('popstate', function () {

    history.pushState(null, null, location.href);

    const modalEl = document.getElementById('modalLogout');

    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

});



