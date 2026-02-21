<?php
$page_title = 'Crear Usuario';
$page_subtitle = 'Complete el formulario para agregar un nuevo usuario al sistema';
$page_icon = 'fas fa-user-plus';

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

// Verificar si es edición (viene ID por URL)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$modo_edicion = $id > 0;

$usuario = [
    'nombre' => '',
    'usuario' => '',
    'email' => '',
    'rol' => 'cajero',
    'estado' => 1,
    'telefono' => ''
];

// Si es edición, cargar datos del usuario
if ($modo_edicion) {
    $stmt = $mysqli->prepare("SELECT id, nombre, usuario, email, rol, estado, telefono FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        $page_title = 'Editar Usuario';
        $page_subtitle = 'Modifique los datos del usuario';
        $page_icon = 'fas fa-user-edit';
    } else {
        // Si no existe, redirigir
        header("Location: lista_usuarios.php");
        exit;
    }
}

// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!-- Contenido principal -->
<div class="content-wrapper">
    <!-- Formulario de creación de usuario -->
    <section class="form-section">
        <div class="form-container card-container">
            <div class="card-header">
                <h3><i class="<?php echo $page_icon; ?> me-2"></i><?php echo $page_title; ?></h3>
                <p class="card-subtitle">Todos los campos marcados con <span class="required">*</span> son obligatorios</p>
            </div>
            
            <form id="form-crear-usuario" class="user-form" method="POST" action="guardar_usuario.php">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="modo_edicion" value="<?php echo $modo_edicion ? '1' : '0'; ?>">

                <!-- Primera fila de campos -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre completo <span class="required">*</span></label>
                        <input type="text" id="nombre" name="nombre" required
                               value="<?php echo htmlspecialchars($usuario['nombre']); ?>"
                               placeholder="Ej: María Rodríguez López"
                               maxlength="100">
                        <div class="form-help">Nombre y apellidos completos del usuario</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="usuario">Nombre de usuario <span class="required">*</span></label>
                        <input type="text" id="usuario" name="usuario" required
                               value="<?php echo htmlspecialchars($usuario['usuario']); ?>"
                               placeholder="Ej: mrodriguez"
                               maxlength="50"
                               pattern="[a-zA-Z0-9_]+"
                               title="Solo letras, números y guión bajo">
                        <div class="form-help">Identificador único para iniciar sesión</div>
                    </div>
                </div>
                
                <!-- Segunda fila - Email -->
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="email">Correo electrónico <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>"
                               placeholder="Ej: usuario@ejemplo.com"
                               maxlength="100">
                        <div class="form-help">Se usará para notificaciones y recuperación de contraseña</div>
                    </div>
                </div>
                
                <!-- Tercera fila - Contraseñas (solo en creación) -->
                <?php if (!$modo_edicion): ?>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Contraseña <span class="required">*</span></label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" required
                                   placeholder="Mínimo 8 caracteres" 
                                   minlength="8"
                                   maxlength="255">
                            <button type="button" class="toggle-password" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-help d-flex justify-content-between">
                            <span>Mínimo 8 caracteres con mayúsculas, números y caracteres especiales</span>
                            <span id="password-strength" style="font-weight: 600;"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmar-password">Confirmar contraseña <span class="required">*</span></label>
                        <div class="password-input">
                            <input type="password" id="confirmar-password" name="confirmar_password" required
                                   placeholder="Repita la contraseña" 
                                   minlength="8">
                            <button type="button" class="toggle-password" data-target="confirmar-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-help" id="password-match"></div>
                    </div>
                </div>
                <?php else: ?>
                <!-- En edición, mostrar opción de cambiar contraseña -->
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="cambiar_password">
                            <input type="checkbox" id="cambiar_password" name="cambiar_password" value="1">
                            ¿Cambiar contraseña?
                        </label>
                        <div id="password-fields" style="display: none; margin-top: 15px;">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="password">Nueva contraseña</label>
                                    <div class="password-input">
                                        <input type="password" id="password" name="password" 
                                               placeholder="Mínimo 8 caracteres" 
                                               minlength="8">
                                        <button type="button" class="toggle-password" data-target="password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="confirmar-password">Confirmar contraseña</label>
                                    <div class="password-input">
                                        <input type="password" id="confirmar-password" name="confirmar_password" 
                                               placeholder="Repita la contraseña" 
                                               minlength="8">
                                        <button type="button" class="toggle-password" data-target="confirmar-password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Cuarta fila - Rol y Estado -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="rol">Rol del usuario <span class="required">*</span></label>
                        <select id="rol" name="rol" required>
                            <option value="">Seleccione un rol</option>
                            <option value="admin" <?php echo $usuario['rol'] == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                            <option value="cajero" <?php echo $usuario['rol'] == 'cajero' ? 'selected' : ''; ?>>Cajero</option>
                            <?php if ($_SESSION['user_rol'] == 'super_admin'): ?>
                            <option value="super_admin" <?php echo $usuario['rol'] == 'super_admin' ? 'selected' : ''; ?>>Super Administrador</option>
                            <?php endif; ?>
                        </select>
                        <div class="form-help">Administrador: acceso completo, Cajero: solo ventas</div>
                    </div>
                    
                    <div class="form-group">
                        <label>Estado del usuario <span class="required">*</span></label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="estado" value="1" <?php echo $usuario['estado'] == 1 ? 'checked' : ''; ?>>
                                <span class="radio-custom"></span>
                                <span class="radio-text">Activo</span>
                                <span class="radio-description">Puede acceder al sistema</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="estado" value="0" <?php echo $usuario['estado'] == 0 ? 'checked' : ''; ?>>
                                <span class="radio-custom"></span>
                                <span class="radio-text">Inactivo</span>
                                <span class="radio-description">No puede iniciar sesión</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Quinta fila - teléfono -->
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono"
                               value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>"
                               placeholder="Ej: 555-123-4567"
                               maxlength="20">
                        <div class="form-help">Opcional - para contacto del usuario</div>
                    </div>
                </div>
                
                <!-- Mensaje de información -->
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <p>
                        <?php if ($modo_edicion): ?>
                            <strong>Modo edición:</strong> Los cambios se guardarán inmediatamente.
                            <?php if ($usuario['rol'] == 'super_admin' && $_SESSION['user_rol'] != 'super_admin'): ?>
                                <br><span class="text-danger">No puedes modificar un Super Administrador.</span>
                            <?php endif; ?>
                        <?php else: ?>
                            Los campos <strong>Fecha de creación</strong> y <strong>Último acceso</strong> se generarán automáticamente por el sistema.
                        <?php endif; ?>
                    </p>
                </div>
                
                <!-- Botones de acción -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-plus me-2"></i>
                        <?php echo $modo_edicion ? 'Actualizar Usuario' : 'Crear Usuario'; ?>
                    </button>
                    <button type="button" class="btn-cancel" id="btnCancelar">
                        <i class="fas fa-times me-2"></i>
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Panel de ayuda -->
        <div class="help-container card-container">
            <div class="card-header">
                <h3><i class="fas fa-question-circle me-2"></i>Información Importante</h3>
            </div>
            
            <div class="help-item">
                <div class="help-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="help-content">
                    <h4>Roles del Sistema</h4>
                    <p><strong>Super Admin:</strong> Acceso total, puede gestionar usuarios.</p>
                    <p><strong>Administrador:</strong> Gestión de productos y ventas.</p>
                    <p><strong>Cajero:</strong> Solo puede realizar ventas.</p>
                </div>
            </div>
            
            <div class="help-item">
                <div class="help-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="help-content">
                    <h4>Seguridad de Contraseñas</h4>
                    <p>Las contraseñas se almacenan encriptadas con bcrypt. Use contraseñas seguras.</p>
                </div>
            </div>
            
            <div class="help-item">
                <div class="help-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="help-content">
                    <h4>Registro Automático</h4>
                    <p>El sistema registrará automáticamente la fecha de creación y último acceso.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Scripts específicos de la página -->
<script>
// Script para mostrar/ocultar campos de contraseña en edición
document.addEventListener('DOMContentLoaded', function() {
    const cambiarPass = document.getElementById('cambiar_password');
    const passwordFields = document.getElementById('password-fields');
    
    if (cambiarPass && passwordFields) {
        cambiarPass.addEventListener('change', function() {
            passwordFields.style.display = this.checked ? 'block' : 'none';
            // Si se oculta, quitar el required
            document.getElementById('password').required = this.checked;
            document.getElementById('confirmar-password').required = this.checked;
        });
    }
});
</script>

<script src="../assets/js/crear_usuario.js"></script> 

<?php
include BASE_PATH . 'layout/footer.php';
?>