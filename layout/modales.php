<!-- MODAL SESIÓN (por expirar) -->
<div class="modal fade" id="modalSesion" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-danger text-white">
                <h5 class="modal-title">⚠️ Sesión por expirar</h5>
            </div>

            <div class="modal-body text-center">
                <p class="modal-question mb-2">
                    Tu sesión se cerrará automáticamente en
                </p>
                <h2 id="contadorSesion" class="text-danger fw-bold">60</h2>
                <p>segundos</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button class="btn btn-danger" id="seguirSesion" data-bs-dismiss="modal">
                    Seguir trabajando
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CONFIRMACIÓN GLOBAL -->
<div class="modal fade" id="modalConfirmacion" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalTitulo">Confirmación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-question-circle fa-3x text-warning"></i>
                </div>
                <p id="modalMensaje" class="fw-semibold">¿Está seguro de realizar esta acción?</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary" id="btnCancelarAccion" data-bs-dismiss="modal">
                    ✖ Cancelar
                </button>
                <button class="btn btn-danger" id="btnConfirmarAccion" data-bs-dismiss="modal">
                    ✔ Sí, confirmar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL ALERTA GLOBAL -->
<div class="modal fade" id="modalAlertaGlobal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white bg-primary" id="alertaHeader">
                <h5 class="modal-title" id="alertaTitulo">Notificación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <div class="mb-3">
                    <i id="alertaIcono" class="fas fa-info-circle fa-3x text-primary"></i>
                </div>
                <p id="alertaMensaje" class="fw-semibold">Mensaje de alerta</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button class="btn btn-primary" data-bs-dismiss="modal">
                    ✔ Aceptar
                </button>
            </div>
        </div>
    </div>
</div>
<!-- MODAL LOGOUT SEGURO (confirmar cierre de sesión) -->
<div class="modal fade" id="modalLogout" tabindex="-1" aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="modalLogoutLabel">
                    <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="fas fa-sign-out-alt fa-4x text-warning"></i>
                </div>
                <h4 class="mb-3">¿Estás seguro que deseas cerrar la sesión?</h4>
                
                <!-- Información del usuario actual -->
                <?php if (isset($_SESSION['user_usuario'])): ?>
                <div class="alert alert-info d-flex align-items-center mt-3 text-start" style="background-color: #e3f2fd; border: none;">
                    <i class="fas fa-user-circle me-3" style="font-size: 2rem; color: #2196f3;"></i>
                    <div>
                        <strong>Sesión activa:</strong><br>
                        <span class="fw-bold"><?php echo htmlspecialchars($_SESSION['user_nombre'] ?? $_SESSION['user_usuario']); ?></span><br>
                        <small class="text-muted">Rol: <?php echo htmlspecialchars($_SESSION['user_rol'] ?? 'Usuario'); ?></small>
                    </div>
                </div>
                <?php endif; ?>
                
                <p class="text-muted mt-2">
                    <i class="fas fa-clock me-1"></i>
                    Último acceso: <?php echo date('d/m/Y H:i:s', $_SESSION['login_time'] ?? time()); ?>
                </p>
            </div>

            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                
                <!-- FORMULARIO SEGURO DE LOGOUT -->
                <form action="../logout.php" method="POST" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    <button type="submit" class="btn btn-warning px-4">
                        <i class="fas fa-sign-out-alt me-2"></i>Sí, cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>




<!-- Modal para importar Excel -->
<div class="modal fade" id="modalImportar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a2980, #26d0ce); color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-file-excel me-2"></i>Importar Productos desde Excel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-cloud-upload-alt fa-4x" style="color: #1a2980;"></i>
                </div>
                
                <p class="text-center">Selecciona un archivo de Excel con tus productos.</p>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Formato requerido:</strong> El Excel debe tener las columnas en este orden:
                </div>
                
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead style="background: #f8f9fa;">
                            <tr>
                                <th>A</th>
                                <th>B</th>
                                <th>C</th>
                                <th>D</th>
                                <th>E</th>
                                <th>F</th>
                                <th>G</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Código</strong></td>
                                <td><strong>Nombre</strong></td>
                                <td><strong>Descripción</strong></td>
                                <td><strong>Categoría</strong></td>
                                <td><strong>Marca</strong></td>
                                <td><strong>Precio</strong></td>
                                <td><strong>Stock</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <a href="descargar_plantilla.php" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-download me-1"></i>Descargar plantilla
                    </a>
                </div>
                
                <hr>
                
                <form id="formImportar" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Seleccionar archivo:</label>
                        <input type="file" 
                               class="form-control" 
                               name="excel_file" 
                               id="excelFile"
                               accept=".xlsx, .xls, .csv"
                               required>
                        <div class="form-text">Formatos permitidos: .xlsx, .xls, .csv</div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="primeraFilaEncabezados" checked>
                        <label class="form-check-label" for="primeraFilaEncabezados">
                            La primera fila contiene encabezados
                        </label>
                    </div>
                </form>
                
                <!-- Barra de progreso (se muestra al importar) -->
                <div id="progresoImportacion" style="display: none;">
                    <div class="progress mb-2">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             id="barraProgreso" 
                             style="width: 0%; background: linear-gradient(90deg, #1a2980, #26d0ce);">
                            0%
                        </div>
                    </div>
                    <p class="text-center" id="mensajeProgreso">Procesando...</p>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="btnImportar" style="background: linear-gradient(135deg, #1a2980, #26d0ce); border: none;">
                    <i class="fas fa-cloud-upload-alt me-2"></i>Importar productos
                </button>
            </div>
        </div>
    </div>
</div>