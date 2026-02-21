/**
 * Sidebar POS Ferretería San José
 * Script de funcionalidades exclusivas del sidebar
 */

// ========== CONFIGURACIÓN DEL SIDEBAR ==========

/**
 * Configura el comportamiento del menú lateral
 */
function setupSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const menuToggle = document.getElementById('menuToggle');
    
    if (!sidebar || !menuToggle) return;
    
    let isExpanded = false;
    let hoverTimeout = null;
    let isMobile = window.innerWidth <= 992;
    
    // Cargar estado guardado del localStorage
    const savedState = localStorage.getItem('sidebarExpanded');
    if (savedState !== null) {
        isExpanded = savedState === 'true';
        updateSidebarState();
    }
    
    // Configurar clic en el botón hamburguesa
    menuToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleSidebar();
    });
    
    // Configurar hover para desktop
    if (!isMobile) {
        setupHoverBehavior();
    }
    
    /**
     * Alternar estado del sidebar
     */
    function toggleSidebar() {
        isExpanded = !isExpanded;
        updateSidebarState();
        saveSidebarPreferences();
    }
    
    /**
     * Actualizar estado visual del sidebar
     */
    function updateSidebarState() {
        if (isExpanded) {
            sidebar.classList.add('expanded');
            if (mainContent) {
                mainContent.classList.add('sidebar-expanded');
            }
            menuToggle.querySelector('i').className = 'fas fa-times';
            menuToggle.style.transform = 'rotate(180deg)';
        } else {
            sidebar.classList.remove('expanded');
            if (mainContent) {
                mainContent.classList.remove('sidebar-expanded');
            }
            menuToggle.querySelector('i').className = 'fas fa-bars';
            menuToggle.style.transform = 'rotate(0deg)';
        }
    }
    
    /**
     * Configurar comportamiento hover para desktop
     */
    function setupHoverBehavior() {
        // Solo aplicar hover cuando el sidebar está colapsado
        sidebar.addEventListener('mouseenter', function() {
            if (!isExpanded && !isMobile) {
                clearTimeout(hoverTimeout);
                sidebar.classList.add('expanded');
                if (mainContent) {
                    mainContent.classList.add('sidebar-expanded');
                }
            }
        });
        
        sidebar.addEventListener('mouseleave', function() {
            if (!isExpanded && !isMobile) {
                hoverTimeout = setTimeout(() => {
                    sidebar.classList.remove('expanded');
                    if (mainContent) {
                        mainContent.classList.remove('sidebar-expanded');
                    }
                }, 300);
            }
        });
        
        // Prevenir que el contenido principal active hover
        if (mainContent) {
            mainContent.addEventListener('mouseenter', function() {
                if (!isExpanded && !isMobile) {
                    clearTimeout(hoverTimeout);
                    sidebar.classList.remove('expanded');
                    if (mainContent) {
                        mainContent.classList.remove('sidebar-expanded');
                    }
                }
            });
        }
    }
    
    /**
     * Guardar preferencias del sidebar en localStorage
     */
    function saveSidebarPreferences() {
        localStorage.setItem('sidebarExpanded', isExpanded);
    }
    
    // Manejar redimensionamiento de ventana
    window.addEventListener('resize', function() {
        const newIsMobile = window.innerWidth <= 992;
        
        if (isMobile !== newIsMobile) {
            isMobile = newIsMobile;
            
            if (isMobile) {
                // En móvil, colapsar sidebar y desactivar hover
                sidebar.classList.remove('expanded');
                if (mainContent) {
                    mainContent.classList.remove('sidebar-expanded');
                }
                menuToggle.querySelector('i').className = 'fas fa-bars';
                menuToggle.style.transform = 'rotate(0deg)';
                sidebar.classList.remove('mobile-open');
            } else {
                // En desktop, restaurar estado guardado
                updateSidebarState();
            }
        }
    });
    
    // Cerrar sidebar en móvil al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (isMobile && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            sidebar.classList.remove('mobile-open');
        }
    });
}

/**
 * Configurar la opción de cerrar sesión en el menú
 */
function setupLogoutOption() {
    const logoutItem = document.getElementById('logoutMenuItem');
    
    if (logoutItem) {
        const logoutLink = logoutItem.querySelector('a');
        if (logoutLink) {
            logoutLink.addEventListener('click', function(e) {
                // Solo prevenir comportamiento si no hay modal configurado
                if (!this.getAttribute('data-bs-toggle')) {
                    e.preventDefault();
                }
                
                // Efecto visual en el item del menú
                logoutItem.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    logoutItem.style.transform = 'scale(1)';
                }, 150);
            });
        }
    }
}

/**
 * Configurar navegación del sidebar
 */
function setupSidebarNavigation() {
    const navItems = document.querySelectorAll('.sidebar .nav-item');
    
    navItems.forEach(item => {
        const link = item.querySelector('a');
        if (link) {
            link.addEventListener('click', function(e) {
                // Si es un enlace real (no #), permitir navegación
                if (this.getAttribute('href') !== '#') {
                    // Efecto visual
                    item.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        item.style.transform = 'scale(1)';
                    }, 150);
                    
                    // Cerrar sidebar en móvil
                    if (window.innerWidth <= 992) {
                        const sidebar = document.getElementById('sidebar');
                        sidebar.classList.remove('mobile-open');
                    }
                }
            });
        }
    });
}

// ========== INICIALIZACIÓN DEL SIDEBAR ==========

document.addEventListener('DOMContentLoaded', function() {
    // Configurar sidebar
    setupSidebar();
    
    // Configurar opción de cerrar sesión
    setupLogoutOption();
    
    // Configurar navegación
    setupSidebarNavigation();
});

// ========== EXPORTAR FUNCIONES ==========

window.sidebar = {
    setupSidebar,
    setupLogoutOption,
    setupSidebarNavigation
};