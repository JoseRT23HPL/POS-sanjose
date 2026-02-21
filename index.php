<?php
session_start();

// Verificar si ya está logueado
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard/dashboard.php");
    exit;
}

// Verificar si existe configuración
if(!file_exists("config.php")){
    header("Location: install/install.php");
    exit;
}

// Obtener mensaje de error si existe
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS Ferretería San José</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="assets/css/index.css">
    
    <style>
        /* Estilos adicionales para mensajes de error */
        .alert-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideInRight 0.3s ease;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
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
        
        /* Mejoras para el formulario */
        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .form-control {
            padding: 1rem 1.5rem;
            border-radius: 50px;
            border: 2px solid #e0e0e0;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        
        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            z-index: 3;
            transition: color 0.3s ease;
        }
        
        .form-control:focus + .input-icon {
            color: #3498db;
        }
        
        .btn-login {
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: white;
            padding: 1rem;
            border-radius: 50px;
            border: none;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 1rem;
            letter-spacing: 1px;
        }
        
        .btn-login:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        /* Efecto de carga */
        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            display: inline-block;
            margin-right: 10px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Validación visual */
        .form-control.is-valid {
            border-color: #28a745;
            background-image: none;
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
            background-image: none;
        }
        
        .field-message {
            font-size: 0.8rem;
            margin-top: 5px;
            margin-left: 15px;
            display: block;
        }
        
        .field-success {
            color: #28a745;
        }
        
        .field-error {
            color: #dc3545;
        }
        
        .field-warning {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <!-- Partículas decorativas -->
    <div class="particles" id="particles"></div>
    
    <!-- Mensaje de error flotante -->
    <?php if ($error): ?>
    <div class="alert-custom">
        <div class="alert alert-<?php echo isset($_SESSION['error_type']) && $_SESSION['error_type'] == 'inactivo' ? 'warning' : 'danger'; ?> alert-dismissible fade show mb-0" role="alert">
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['error_type']) && $_SESSION['error_type'] == 'inactivo'): ?>
                    <i class="fas fa-user-lock me-2" style="font-size: 1.2rem; color: #f39c12;"></i>
                <?php else: ?>
                    <i class="fas fa-exclamation-circle me-2" style="font-size: 1.2rem;"></i>
                <?php endif; ?>
                
                <div>
                    <strong>
                        <?php if (isset($_SESSION['error_type']) && $_SESSION['error_type'] == 'inactivo'): ?>
                            ⛔ Usuario inactivo
                        <?php else: ?>
                            Error
                        <?php endif; ?>
                    </strong><br>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<?php // Limpiar el tipo de error después de mostrarlo
unset($_SESSION['error_type']); ?>

    <div class="login-container">
        <!-- Lado izquierdo: Carrusel de imágenes -->
        <div class="carousel-side">
            <div id="loginCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#loginCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#loginCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#loginCarousel" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#loginCarousel" data-bs-slide-to="3"></button>
                </div>
                <div class="carousel-inner">
                    <!-- Imagen 1 -->
                    <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="carousel-overlay"></div>
                        <div class="carousel-caption animate__animated animate__fadeInLeft">
                            <h3>Ferretería San José</h3>
                            <p>Más de 10,000 productos en inventario para todas sus necesidades de construcción y hogar.</p>
                        </div>
                    </div>
                    <!-- Imagen 2 -->
                    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2073&q=80');">
                        <div class="carousel-overlay"></div>
                        <div class="carousel-caption animate__animated animate__fadeInLeft">
                            <h3>Sistema POS Moderno</h3>
                            <p>Control completo de ventas, inventario y reportes con funcionamiento online y offline.</p>
                        </div>
                    </div>
                    <!-- Imagen 3 -->
                    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="carousel-overlay"></div>
                        <div class="carousel-caption animate__animated animate__fadeInLeft">
                            <h3>Gestión de Inventario</h3>
                            <p>Alertas automáticas para productos con stock bajo y control detallado de entradas y salidas.</p>
                        </div>
                    </div>
                    <!-- Imagen 4 -->
                    <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1600585154340-043788447ebf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
                        <div class="carousel-overlay"></div>
                        <div class="carousel-caption animate__animated animate__fadeInLeft">
                            <h3>Reportes en Tiempo Real</h3>
                            <p>Genere reportes diarios, semanales y mensuales de ventas y ganancias.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#loginCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#loginCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <!-- Lado derecho: Formulario de login -->
        <div class="form-side">
            <div class="logo-container animate__animated animate__fadeInDown">
                <div class="logo animate-float">
                    <i class="fas fa-tools"></i>
                </div>
                <h1 class="logo-text">Ferretería San José</h1>
                <p class="logo-subtext">SISTEMA DE PUNTO DE VENTA</p>
            </div>

            <form action="login.php" method="POST" class="login-form animate__animated animate__fadeInUp" id="loginForm">
                <h3 class="mb-4 text-center">Iniciar Sesión</h3>
                
                <!-- Usuario -->
                <div class="input-group">
                    <input type="text" 
                           class="form-control" 
                           name="usuario" 
                           id="usuario"
                           placeholder="Usuario" 
                           required
                           autocomplete="username">
                    <span class="input-icon">
                        <i class="fas fa-user"></i>
                    </span>
                    <small class="field-message" id="usuarioMessage"></small>
                </div>
                
                <!-- Contraseña -->
                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           name="password" 
                           id="password"
                           placeholder="Contraseña" 
                           required
                           autocomplete="current-password">
                    <span class="input-icon">
                        <i class="fas fa-lock"></i>
                    </span>
                    <small class="field-message" id="passwordMessage"></small>
                </div>
                
                <!-- Recordarme -->
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">
                        Recordar mi usuario
                    </label>
                </div>
                
                <!-- Botón de login -->
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt me-2"></i>INGRESAR AL SISTEMA
                </button>
                
                <!-- Estado de conexión -->
                <div class="mt-3 text-center">
                    <small id="connectionStatus" class="text-success">
                        <i class="fas fa-wifi me-1"></i> Conectado
                    </small>
                </div>
            </form>
            
            <!-- Enlaces de pie -->
            <div class="footer-links animate__animated animate__fadeInUp">
                <small>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#helpModal">
                        <i class="fas fa-question-circle me-1"></i>Ayuda
                    </a> | 
                    <a href="#" data-bs-toggle="modal" data-bs-target="#aboutModal">
                        <i class="fas fa-info-circle me-1"></i>Acerca del Sistema
                    </a>
                </small>
                <p class="mt-2"><small>v1.0 - Sistema POS Seguro</small></p>
            </div>
        </div>
    </div>

    <!-- Modal de Ayuda -->
    <div class="modal fade" id="helpModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-question-circle me-2"></i>Ayuda - Acceso al Sistema</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Credenciales de prueba:</h6>
                    <ul>
                        <li><strong>Super Administrador:</strong> El que creaste en la instalación</li>
                        <li><strong>Administrador:</strong> admin / admin123</li>
                        <li><strong>Cajero:</strong> cajero / cajero123</li>
                    </ul>
                    <hr>
                    <h6>Funcionalidades por rol:</h6>
                    <p><strong>Cajero:</strong> Registrar ventas, consultar productos.</p>
                    <p><strong>Administrador:</strong> Todo lo del cajero más gestión de inventario.</p>
                    <p><strong>Super Administrador:</strong> Todas las funciones más gestión de usuarios y configuración.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Acerca del Sistema -->
    <div class="modal fade" id="aboutModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Acerca del Sistema POS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Sistema de Punto de Venta - Ferretería San José</h6>
                    <p>Sistema desarrollado para la gestión integral de una ferretería con las siguientes características:</p>
                    <ul>
                        <li>Ventas con control de inventario</li>
                        <li>Gestión de múltiples usuarios con roles</li>
                        <li>Reportes de ventas y ganancias</li>
                        <li>Corte de caja diario</li>
                        <li>Seguridad avanzada contra ataques</li>
                    </ul>
                    <p><strong>Versión:</strong> 2.0 - Segura</p>
                    <p><strong>Tecnologías:</strong> PHP, MySQL, HTML5, CSS3, JavaScript</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript personalizado -->
    <script src="assets/js/index.js"></script>
    
    <script>
        // Validaciones en tiempo real para el login
        document.addEventListener('DOMContentLoaded', function() {
            const usuarioInput = document.getElementById('usuario');
            const passwordInput = document.getElementById('password');
            const loginBtn = document.getElementById('loginBtn');
            const loginForm = document.getElementById('loginForm');
            
            // Validar usuario en tiempo real
            if (usuarioInput) {
                usuarioInput.addEventListener('input', function() {
                    const value = this.value.trim();
                    const message = document.getElementById('usuarioMessage');
                    
                    if (value.length === 0) {
                        this.classList.remove('is-valid', 'is-invalid');
                        message.innerHTML = '';
                    } else if (value.length < 3) {
                        this.classList.add('is-invalid');
                        this.classList.remove('is-valid');
                        message.innerHTML = '<i class="fas fa-exclamation-circle"></i> Mínimo 3 caracteres';
                        message.className = 'field-message field-error';
                    } else {
                        this.classList.add('is-valid');
                        this.classList.remove('is-invalid');
                        message.innerHTML = '<i class="fas fa-check-circle"></i> Usuario válido';
                        message.className = 'field-message field-success';
                    }
                });
            }
            
            // Validar contraseña en tiempo real
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const value = this.value.trim();
                    const message = document.getElementById('passwordMessage');
                    
                    if (value.length === 0) {
                        this.classList.remove('is-valid', 'is-invalid');
                        message.innerHTML = '';
                    } else if (value.length < 4) {
                        this.classList.add('is-invalid');
                        this.classList.remove('is-valid');
                        message.innerHTML = '<i class="fas fa-exclamation-circle"></i> Mínimo 4 caracteres';
                        message.className = 'field-message field-error';
                    } else {
                        this.classList.add('is-valid');
                        this.classList.remove('is-invalid');
                        message.innerHTML = '<i class="fas fa-check-circle"></i> Contraseña válida';
                        message.className = 'field-message field-success';
                    }
                });
            }
            
            // Efecto de carga al enviar
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    const usuario = usuarioInput.value.trim();
                    const password = passwordInput.value.trim();
                    
                    if (!usuario || !password) {
                        e.preventDefault();
                        alert('Por favor complete todos los campos');
                        return;
                    }
                    
                    // Deshabilitar botón y mostrar carga
                    loginBtn.disabled = true;
                    loginBtn.innerHTML = '<span class="spinner"></span>VERIFICANDO...';
                });
            }
            
            // Cargar usuario recordado si existe
            const remembered = localStorage.getItem('rememberedUser');
            if (remembered && usuarioInput) {
                try {
                    const user = JSON.parse(remembered);
                    usuarioInput.value = user.username || '';
                    document.getElementById('rememberMe').checked = true;
                } catch (e) {
                    console.error('Error cargando usuario recordado');
                }
            }
            
            // Guardar usuario si se marca "Recordarme"
            const rememberMe = document.getElementById('rememberMe');
            if (rememberMe && loginForm) {
                loginForm.addEventListener('submit', function() {
                    if (rememberMe.checked && usuarioInput.value) {
                        localStorage.setItem('rememberedUser', JSON.stringify({
                            username: usuarioInput.value
                        }));
                    } else if (!rememberMe.checked) {
                        localStorage.removeItem('rememberedUser');
                    }
                });
            }
        });
    </script>
</body>
</html>