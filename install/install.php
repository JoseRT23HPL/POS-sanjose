<?php
$conn = new mysqli("localhost","root","");

if($conn->connect_error){
    die("No se pudo conectar a MySQL");
}

// revisar si ya existe la base
$check = $conn->query("SHOW DATABASES LIKE 'pos_ferreteria'");

if($check->num_rows > 0){
    header("Location: ../index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - Ferretería San José</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="../assets/css/install.css">
    
<body>
    <div class="main-container">
        <!-- Lado izquierdo: Header con logo centrado -->
        <div class="left-header">
            <!-- Elementos decorativos -->
            <div class="decorative-circles">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <!-- Contenido centrado del header -->
            <div class="header-content" data-aos="fade-right" data-aos-duration="800">
                <div class="logo-wrapper">
                    <div class="logo-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                </div>
                <h1>Ferretería<br>San José</h1>
                <p>Sistema de Punto de Venta</p>
                
                <!-- Línea decorativa -->
                <div style="width: 80px; height: 3px; background: rgba(255,255,255,0.3); margin: 30px auto;"></div>
                
                <!-- Versión -->
                <small style="opacity: 0.7; letter-spacing: 1px;">
                    <i class="fas fa-cog me-2"></i>Versión 2.0
                </small>
            </div>
        </div>

        <!-- Lado derecho: Progress + Formulario -->
        <div class="right-content">
             <!-- Título de bienvenida arriba de la barra de progreso -->
            <div class="welcome-header" data-aos="fade-down" data-aos-duration="600">
                <h2 class="welcome-title">
                    <i class="fas fa-hand-peace me-2" style="color: var(--primary);"></i>
                    ¡Bienvenido al Sistema POS!
                </h2>
                <p class="welcome-subtitle">
                    Estás a punto de configurar tu punto de venta. Primero, creemos el Super Administrador.
                </p>
            </div>
            <!-- Barra de progreso arriba -->
            <div class="progress-wrapper" data-aos="fade-down" data-aos-duration="600">
                <div class="progress-steps">
                    <div class="progress-step active" id="step1-progress">
                        <div class="step-indicator">
                            <span class="step-number">1</span>
                        </div>
                        <span class="step-label">Super Admin</span>
                    </div>
                    <div class="progress-step" id="step2-progress">
                        <div class="step-indicator">
                            <span class="step-number">2</span>
                        </div>
                        <span class="step-label">Empresa</span>
                    </div>
                    <div class="progress-step" id="step3-progress">
                        <div class="step-indicator">
                            <span class="step-number">3</span>
                        </div>
                        <span class="step-label">Configuración</span>
                    </div>
                    <div class="progress-step" id="step4-progress">
                        <div class="step-indicator">
                            <span class="step-number">4</span>
                        </div>
                        <span class="step-label">¡Listo!</span>
                    </div>
                </div>
            </div>

            <!-- Contenedor del formulario (install-body) -->
            <div class="install-body">
                <!-- Paso 1: Crear Super Administrador -->
                <div class="step-content" id="step1">
                    <div class="section-title">
                        <div class="section-title-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <h3>Crear Super Administrador</h3>
                            <p>El primer usuario será el Super Admin, único con permisos totales</p>
                        </div>
                    </div>

                    <form id="installForm" onsubmit="return false;">
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label class="form-label">
                                    <i class="fas fa-user"></i>
                                    Nombre Completo
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="nombre" 
                                           placeholder="Ej: Juan Carlos Pérez" 
                                           
                                           data-tooltip="Nombre completo del administrador">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user-circle"></i>
                                    Usuario
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="usuario" 
                                           placeholder="Ej: admin" 
                                           
                                           data-tooltip="Nombre de usuario para iniciar sesión">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Correo Electrónico
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" class="form-control" id="email" 
                                           placeholder="Ej: admin@ferreteria.com"
                                          
                                           data-tooltip="Correo para notificaciones y recuperación">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Contraseña
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password" 
                                           placeholder="Mínimo 8 caracteres" 
                                          
                                           data-tooltip="Usa una contraseña segura">
                                </div>                                                                                 
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Confirmar Contraseña
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="confirmPassword" 
                                           placeholder="Repite la contraseña"
                                           
                                           data-tooltip="Debe coincidir con la contraseña">
                                </div>
                                <small id="passwordMatch" style="color: #10b981; font-size: 0.8rem; margin-top: 5px; display: block;">
                                    <i class="fas fa-check-circle"></i> Las contraseñas coinciden
                                </small>
                            </div>
                        </div>

                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="sendEmail" checked>
                                <label for="sendEmail">
                                    <strong>Recibir notificaciones por correo</strong>
                                    <small>Alertas del sistema y reportes automáticos</small>
                                </label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="twoFactor">
                                <label for="twoFactor">
                                    <strong>Autenticación de dos factores</strong>
                                    <small>Mayor seguridad para tu cuenta (recomendado)</small>
                                </label>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-title">Primer usuario del sistema</div>
                                <p class="info-text">
                                    Este usuario será el Super Administrador y tendrá acceso completo 
                                    a todas las funciones del sistema. Podrá crear usuarios con roles 
                                    de Administrador o Cajero posteriormente.
                                </p>
                            </div>
                        </div>

                        <div class="button-group">
                            <button class="btn btn-secondary" onclick="cancelarInstalacion()">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </button>
                            <button class="btn btn-primary" onclick="siguientePaso()">
                                Continuar
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Paso 2: Datos de empresa (mejorado) -->
                <div class="step-content" id="step2" style="display: none;">
                    <div class="section-title">
                        <div class="section-title-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <div>
                            <h3>Datos de la Empresa</h3>
                            <p>Información comercial para tu facturación</p>
                        </div>
                    </div>

                    <form id="empresaForm" onsubmit="return false;">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-building"></i>
                                    Nombre Comercial
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-store input-icon"></i>
                                    <input type="text" class="form-control" id="nombre_comercial"
                                            placeholder="Ej: Ferretería San José">

                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-file-signature"></i>
                                    Razón Social
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-file input-icon"></i>
                                    <input type="text" class="form-control" id="razon_social"
                                            placeholder="Ej: San José Materiales S.A. de C.V.">

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-id-card"></i>
                                    RFC/NIT
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-id-card input-icon"></i>
                                    <input type="text" class="form-control" id="rfc"
                                            placeholder="Ej: SJM901123ABC">

                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Teléfono
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-phone input-icon"></i>
                                    <input type="text" class="form-control" id="telefono" placeholder="Ej: 55 1234 5678">
                                                     

                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label class="form-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Dirección
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-map-marker-alt input-icon"></i>
                                    <textarea class="form-control" id="direccion" rows="2"
                                                placeholder="Ej: Av. Principal #123, Col Centro"></textarea>

                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-globe"></i>
                                    Sitio Web
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-globe input-icon"></i>
                                    <input type="text" class="form-control" id="sitio_web"
                                            placeholder="Ej: www.miferreteria.com">

                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-percent"></i>
                                    IVA/Impuestos
                                </label>
                                <div class="input-wrapper">
                                    <i class="fas fa-percent input-icon"></i>
                                    <input type="text" class="form-control" id="iva"
                                            placeholder="Ej: 16%">

                                </div>
                            </div>
                        </div>

                        <div class="button-group">
                            <button class="btn btn-secondary" onclick="anteriorPaso()">
                                <i class="fas fa-arrow-left"></i>
                                Anterior
                            </button>
                            <button type="button" class="btn btn-primary" onclick="siguientePasoEmpresa()">
                                Continuar
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Paso 3: Configuración inicial (mejorado) -->
                <div class="step-content" id="step3" style="display: none;">
                    <div class="section-title">
                        <div class="section-title-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div>
                            <h3>Configuración Inicial</h3>
                            <p>Personaliza el sistema según tu región</p>
                        </div>
                    </div>

                    <form id="configForm" onsubmit="return false;">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-calendar"></i>
                                    Formato de Fecha
                                </label>
                                <select class="form-control" id="formato_fecha">

                                    <option value="d/m/Y" selected>DD/MM/AAAA (31/12/2026)</option>
                                    <option value="m/d/Y">MM/DD/AAAA (12/31/2026)</option>
                                    <option value="Y-m-d">AAAA-MM-DD (2026-12-31)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Moneda
                                </label>
                                <select class="form-control" id="moneda">
                                    <option value="MXN" selected>Peso Mexicano (MXN)</option>
                                    <option value="USD">Dólar Americano (USD)</option>
                                    <option value="EUR">Euro (EUR)</option>
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label class="form-label">
                                    <i class="fas fa-clock"></i>
                                    Zona Horaria
                                </label>
                                    <select class="form-control" id="zona_horaria">
                                    <option value="America/Mexico_City" selected>Ciudad de México (GMT-6)</option>
                                    <option value="America/Monterrey">Monterrey (GMT-6)</option>
                                    <option value="America/Tijuana">Tijuana (GMT-8)</option>
                                    <option value="America/Guadalajara">Guadalajara (GMT-6)</option>
                                </select>
                            </div>
                        </div>

                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="demoData" checked>
                                <label for="demoData">
                                    <strong>Cargar datos de demostración</strong>
                                    <small>Productos, categorías y clientes de ejemplo para empezar</small>
                                </label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="backupAuto">
                                <label for="backupAuto">
                                    <strong>Activar respaldos automáticos</strong>
                                    <small>Respaldo diario de tu base de datos</small>
                                </label>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-title">Listo para comenzar</div>
                                <p class="info-text">
                                    Después de la instalación podrás ajustar más configuraciones 
                                    desde el panel de administración.
                                </p>
                            </div>
                        </div>

                        <div class="button-group">
                            <button class="btn btn-secondary" onclick="anteriorPaso2()">
                                <i class="fas fa-arrow-left"></i>
                                Anterior
                            </button>
                            <button class="btn btn-primary" onclick="completarInstalacion()">
                                <i class="fas fa-check-circle"></i>
                                Completar Instalación
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Paso 4: Instalación completada (mejorado) -->
                <div class="step-content" id="step4" style="display: none;">
                    <div class="success-screen">
                        <div class="success-animation">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        
                        <h2 class="success-title">¡Instalación Completada!</h2>
                        
                        <p class="success-message">
                            El sistema ha sido configurado exitosamente.<br>
                            Ahora puedes iniciar sesión con tu cuenta de Super Administrador.
                        </p>
                        
                        <div class="summary-card">
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <div class="summary-content">
                                    <div class="summary-label">Super Administrador</div>
                                    <div class="summary-value" id="summaryNombre">Administrador</div>
                                </div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-store"></i>
                                </div>
                                <div class="summary-content">
                                    <div class="summary-label">Empresa</div>
                                    <div class="summary-value" id="summaryEmpresa">Ferretería San José</div>
                                </div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div class="summary-content">
                                    <div class="summary-label">Fecha de instalación</div>
                                    <div class="summary-value" id="summaryFecha"><?php echo date('d/m/Y'); ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary" style="padding: 16px 50px;" onclick="irAlLogin()">
                            <i class="fas fa-sign-in-alt"></i>
                            Ir al Login
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer help mejorado -->
        <div class="footer-help" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
            <i class="fas fa-info-circle"></i>
            ¿Necesitas ayuda con la instalación?
            <a href="#">
                <i class="fas fa-book-open"></i>
                Ver documentación
            </a>
        </div>
    </div>

    <!-- Loading overlay mejorado -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-title" id="loadingTitle">Procesando...</div>
            <div class="loading-text" id="loadingText">Por favor espera un momento</div>
            <div class="loading-progress">
                <div class="loading-progress-bar" id="loadingProgressBar"></div>
            </div>
        </div>
    </div>

    <!-- Toast container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="../assets/js/install.js"></script>


    <!-- Estilo adicional para animaciones de salida -->
    <style>
        @keyframes slideOutRight {
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</body>
</html>