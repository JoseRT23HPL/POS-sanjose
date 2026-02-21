<?php
$page_title = 'Crear Producto';
$page_subtitle = 'Complete los datos del nuevo producto';
$page_icon = 'fas fa-box';

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$modo_edicion = $id > 0;

$producto = [
    'id' => '',
    'codigo' => '',
    'ean' => '',
    'nombre' => '',
    'descripcion' => '',
    'categoria_id' => '',
    'marca_id' => '',
    'unidad_id' => '',
    'precio_compra' => '',
    'precio_venta' => '',
    'precio_minimo' => '',
    'aplica_iva' => 1,
    'stock' => 0,
    'stock_minimo' => 5,
    'ubicacion' => ''
];

if ($modo_edicion) {
    $stmt = $mysqli->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
        $page_title = 'Editar Producto';
        $page_subtitle = 'Modifique los datos del producto';
        $page_icon = 'fas fa-edit';
    } else {
        header("Location: lista_productos.php");
        exit;
    }
}

$categorias = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$marcas = $mysqli->query("SELECT id, nombre FROM marcas ORDER BY nombre");
$unidades = $mysqli->query("SELECT id, nombre, abreviatura FROM unidades ORDER BY nombre");

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>



<div class="content-wrapper">
    <section class="form-section">
        <!-- COLUMNA IZQUIERDA: FORMULARIO -->
        <div class="form-container card-container">
            <div class="card-header">
                <div>
                    <h3><i class="<?php echo $page_icon; ?> me-2"></i><?php echo $page_title; ?></h3>
                    <p class="card-subtitle"><?php echo $page_subtitle; ?></p>
                </div>
            </div>
            
            <form id="form-crear-producto" method="POST" action="guardar_producto.php">
                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <!-- ===== 1. DATOS GENERALES ===== -->
                <div class="form-section-title">
                    <i class="fas fa-cog"></i> Datos Generales
                </div>
                
                <div class="form-grid">
                    <!-- Código SKU -->
                    <div class="form-group">
                        <label for="codigo">
                            <i class="fas fa-hashtag"></i>
                            Código SKU
                        </label>
                        <input type="text" id="codigo" name="codigo"
                            value="<?php echo htmlspecialchars($producto['codigo']); ?>"
                            placeholder="Se generará automáticamente">
                        <div class="form-help">Si se deja vacío, el sistema lo genera automáticamente</div>
                    </div>
                    
                  
                    <!-- Código de barras EAN con botones N/A, Ver y X dentro del input -->
                    <div class="form-group required-field">
                        <label for="ean">
                            <i class="fas fa-barcode"></i>
                            Código de barras EAN <span class="required">*</span>
                        </label>
                        
                        <div class="barcode-container">
                            <!-- Contenedor del input con la X -->
                            <div class="barcode-input-wrapper">
                                <input type="text" id="ean" name="ean" class="form-control" required
                                    value="<?php echo htmlspecialchars($producto['ean']); ?>"
                                    maxlength="13" placeholder="Ej: 7501234567890">
                                <button type="button" class="barcode-clear-btn" id="btnLimpiarEan" 
                                        style="display: <?php echo !empty($producto['ean']) ? 'block' : 'none'; ?>;">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </div>
                            
                            <!-- Contenedor de botones -->
                            <div class="barcode-buttons">
                                <button type="button" class="btn-na" id="btnNA">
                                    <i class="fas fa-magic"></i> N/A
                                </button>
                                <button type="button" class="btn-view-barcode" id="btnVerCodigo" 
                                        style="display: <?php echo !empty($producto['ean']) && strpos($producto['ean'], 'NA') === 0 ? 'inline-block' : 'none'; ?>;">
                                    <i class="fas fa-barcode"></i> Ver
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-help">Código EAN-13 de 13 dígitos. Usa N/A si no tiene.</div>
                    </div>
                </div>
                
                <!-- Nombre del producto -->
                <div class="form-group full-width required-field">
                    <label for="nombre">
                        <i class="fas fa-box"></i>
                        Nombre del producto <span class="required">*</span>
                    </label>
                    <input type="text" id="nombre" name="nombre" required
                           value="<?php echo htmlspecialchars($producto['nombre']); ?>"
                           placeholder="Ej: Martillo 16oz Truper">
                    <div class="form-help">Nombre descriptivo del producto</div>
                </div>
                
                <!-- Descripción -->
                <div class="form-group full-width">
                    <label for="descripcion">
                        <i class="fas fa-align-left"></i>
                        Descripción
                    </label>
                    <textarea id="descripcion" name="descripcion" rows="2"
                              placeholder="Características, especificaciones, etc."><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                    <div class="form-help">Información adicional (opcional)</div>
                </div>
                
                <!-- ===== 2. CLASIFICACIÓN ===== -->
                <div class="form-section-title">
                    <i class="fas fa-tags"></i> Clasificación
                </div>
                
                <div class="form-grid">
                    <!-- Categoría -->
                    <div class="form-group">
                        <label for="categoria_id">
                            <i class="fas fa-folder"></i>
                            Categoría
                        </label>
                        <div class="select-with-button">
                            <select id="categoria_id" name="categoria_id">
                                <option value="">Seleccionar categoría</option>
                                <?php 
                                $categorias->data_seek(0); // Reiniciar puntero
                                while($cat = $categorias->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                        <?php echo $producto['categoria_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nombre']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <button type="button" class="btn-add" id="btnNuevaCategoria" title="Crear nueva categoría">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="form-help">Selecciona o crea una nueva categoría</div>
                    </div>
                    
                    <!-- Marca -->
                    <div class="form-group">
                        <label for="marca_id">
                            <i class="fas fa-trademark"></i>
                            Marca
                        </label>
                        <div class="select-with-button">
                            <select id="marca_id" name="marca_id">
                                <option value="">Seleccionar marca</option>
                                <?php 
                                $marcas->data_seek(0); // Reiniciar puntero
                                while($marca = $marcas->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $marca['id']; ?>"
                                        <?php echo $producto['marca_id'] == $marca['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($marca['nombre']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <button type="button" class="btn-add" id="btnNuevaMarca" title="Crear nueva marca">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="form-help">Selecciona o crea una nueva marca</div>
                    </div>
                    
                    <!-- Unidad de medida -->
                    <div class="form-group required-field">
                        <label for="unidad_id">
                            <i class="fas fa-weight"></i>
                            Unidad de medida <span class="required">*</span>
                        </label>
                        <select id="unidad_id" name="unidad_id" required>
                            <option value="">Seleccionar unidad</option>
                            <?php 
                            $unidades->data_seek(0); // Reiniciar puntero
                            while($uni = $unidades->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $uni['id']; ?>"
                                    <?php echo $producto['unidad_id'] == $uni['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($uni['nombre']); ?> (<?php echo $uni['abreviatura']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <div class="form-help">Unidad en la que se vende el producto</div>
                    </div>
                </div>
                
                <!-- ===== 3. PRECIOS E IMPUESTOS ===== -->
                <div class="form-section-title">
                    <i class="fas fa-dollar-sign"></i> Precios e Impuestos
                </div>
                
                <div class="form-grid">
                    <!-- Precio de compra -->
                    <div class="form-group">
                        <label for="precio_compra">
                            <i class="fas fa-shopping-cart"></i>
                            Precio de compra
                        </label>
                        <div class="currency-input">
                            <span class="currency-symbol">$</span>
                            <input type="number" step="0.01" id="precio_compra" name="precio_compra"
                                   value="<?php echo $producto['precio_compra']; ?>" placeholder="0.00">
                        </div>
                        <div class="form-help">Costo de adquisición</div>
                    </div>
                    
                    <!-- Precio de venta -->
                    <div class="form-group required-field">
                        <label for="precio_venta">
                            <i class="fas fa-tag"></i>
                            Precio de venta <span class="required">*</span>
                        </label>
                        <div class="currency-input">
                            <span class="currency-symbol">$</span>
                            <input type="number" step="0.01" id="precio_venta" name="precio_venta" required
                                   value="<?php echo $producto['precio_venta']; ?>" placeholder="0.00">
                        </div>
                        <div class="form-help">Precio al público</div>
                    </div>
                    
                    <!-- Precio mínimo -->
                    <div class="form-group">
                        <label for="precio_minimo">
                            <i class="fas fa-shield-alt"></i>
                            Precio mínimo
                        </label>
                        <div class="currency-input">
                            <span class="currency-symbol">$</span>
                            <input type="number" step="0.01" id="precio_minimo" name="precio_minimo"
                                   value="<?php echo $producto['precio_minimo'] ?? ''; ?>" placeholder="0.00">
                        </div>
                        <div class="form-help">Si se define, no se puede vender por debajo</div>
                    </div>
                    
                    <!-- Aplica IVA -->
                    <div class="form-group">
                        <label>
                            <i class="fas fa-percent"></i>
                            IVA
                        </label>
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="aplica_iva" value="1" <?php echo $producto['aplica_iva'] ? 'checked' : ''; ?>>
                                <span class="checkbox-custom"></span>
                                <span class="checkbox-text">Aplica IVA</span>
                            </label>
                        </div>
                        <div class="form-help">Marcar si el producto está sujeto a impuesto</div>
                    </div>
                </div>
                
                <!-- ===== 4. INVENTARIO ===== -->
                <div class="form-section-title">
                    <i class="fas fa-boxes"></i> Inventario
                </div>
                
                <div class="form-grid">
                    <!-- Stock inicial -->
                    <div class="form-group">
                        <label for="stock">
                            <i class="fas fa-boxes"></i>
                            Stock inicial
                        </label>
                        <input type="number" id="stock" name="stock"
                            value="<?php echo $producto['stock'] ?? 0; ?>" min="0">
                        <div class="form-help">Cantidad inicial en inventario</div>
                    </div>
                    
                    <!-- Stock mínimo -->
                    <div class="form-group">
                        <label for="stock_minimo">
                            <i class="fas fa-exclamation-triangle"></i>
                            Stock mínimo
                        </label>
                        <input type="number" id="stock_minimo" name="stock_minimo"
                               value="<?php echo $producto['stock_minimo']; ?>" min="0">
                        <div class="form-help">Alerta cuando el stock baje de esta cantidad</div>
                    </div>
                    
                    <!-- Ubicación -->
                    <div class="form-group">
                        <label for="ubicacion">
                            <i class="fas fa-map-marker-alt"></i>
                            Ubicación
                        </label>
                        <input type="text" id="ubicacion" name="ubicacion"
                               value="<?php echo htmlspecialchars($producto['ubicacion'] ?? ''); ?>"
                               placeholder="Ej: Estante A, Pasillo 3">
                        <div class="form-help">Ubicación física en el almacén</div>
                    </div>
                </div>
                
                <!-- Mensaje de información -->
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <p>
                        <strong>Importante:</strong> Si se define un <strong>precio mínimo</strong>, el sistema NO permitirá ventas por debajo de ese precio.
                    </p>
                </div>
                
                <!-- Botones de acción -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save me-2"></i> 
                        <?php echo $modo_edicion ? 'Actualizar Producto' : 'Guardar Producto'; ?>
                    </button>
                    <a href="lista_productos.php" class="btn-cancel">
                        <i class="fas fa-times me-2"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
        
        <!-- COLUMNA DERECHA: PANEL DE AYUDA -->
        <div class="help-container card-container">
            <div class="card-header">
                <h3><i class="fas fa-question-circle me-2"></i>Ayuda Rápida</h3>
            </div>
            
            <div class="help-items-compact">
                <div class="help-item-compact">
                    <i class="fas fa-barcode"></i>
                    <span><strong>EAN:</strong> 13 dígitos</span>
                </div>
                <div class="help-item-compact">
                    <i class="fas fa-hashtag"></i>
                    <span><strong>SKU:</strong> Se genera automático</span>
                </div>
                <div class="help-item-compact">
                    <i class="fas fa-shield-alt"></i>
                    <span><strong>Precio mínimo:</strong> Límite inferior</span>
                </div>
                <div class="help-item-compact">
                    <i class="fas fa-percent"></i>
                    <span><strong>IVA:</strong> Marcar si aplica</span>
                </div>
                <div class="help-item-compact">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><strong>Stock mínimo:</strong> Alerta</span>
                </div>
                <div class="help-item-compact">
                    <i class="fas fa-folder-plus"></i>
                    <span><strong>Categorías/Marcas:</strong> Botones "+" para crear</span>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- MODAL: Nueva Categoría -->
<div class="modal fade" id="modalNuevaCategoria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-folder-plus me-2"></i>Nueva Categoría
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formNuevaCategoria">
                    <div class="form-group">
                        <label for="cat_nombre">Nombre de la categoría <span class="required">*</span></label>
                        <input type="text" id="cat_nombre" name="nombre" class="form-control" required
                               placeholder="Ej: Herramientas Eléctricas">
                    </div>
                    <div class="form-group mt-3">
                        <label for="cat_descripcion">Descripción</label>
                        <textarea id="cat_descripcion" name="descripcion" class="form-control" rows="3"
                                  placeholder="Descripción de la categoría (opcional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarCategoria">
                    <i class="fas fa-save me-2"></i>Guardar Categoría
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Nueva Marca -->
<div class="modal fade" id="modalNuevaMarca" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-trademark me-2"></i>Nueva Marca
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formNuevaMarca">
                    <div class="form-group">
                        <label for="marca_nombre">Nombre de la marca <span class="required">*</span></label>
                        <input type="text" id="marca_nombre" name="nombre" class="form-control" required
                               placeholder="Ej: Truper, Stanley, Pretul">
                    </div>
                    <div class="form-group mt-3">
                        <label for="marca_descripcion">Descripción</label>
                        <textarea id="marca_descripcion" name="descripcion" class="form-control" rows="3"
                                  placeholder="Información adicional de la marca (opcional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarMarca">
                    <i class="fas fa-save me-2"></i>Guardar Marca
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script src="../assets/js/producto.js"></script>
<script>
// =============================================
// ENVÍO DEL FORMULARIO
// =============================================
document.getElementById('form-crear-producto').addEventListener('submit', async function(e) {
    e.preventDefault(); // ← Esto evita el envío normal
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('.btn-submit');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch(this.action, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Mostrar notificación de éxito
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                // Redirigir después de la notificación
                window.location.href = data.redirect || 'lista_productos.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error de conexión'
        });
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// =============================================
// FUNCIONES PARA EL CAMPO EAN
// =============================================

// Variables globales
const eanInput = document.getElementById('ean');
const btnLimpiar = document.getElementById('btnLimpiarEan');
const btnVerCodigo = document.getElementById('btnVerCodigo');
const btnNA = document.getElementById('btnNA');

/**
 * Actualiza la visibilidad del botón X según el contenido del campo
 */
function actualizarVisibilidadX() {
    if (!btnLimpiar || !eanInput) return;
    
    if (eanInput.value.trim() !== '') {
        btnLimpiar.style.display = 'block';
    } else {
        btnLimpiar.style.display = 'none';
        if (btnVerCodigo) btnVerCodigo.style.display = 'none';
    }
}

/**
 * Limpia el campo EAN
 */
function limpiarCampoEAN() {
    if (!eanInput) return;
    
    eanInput.value = '';
    eanInput.readOnly = false;
    
    if (btnLimpiar) btnLimpiar.style.display = 'none';
    if (btnVerCodigo) btnVerCodigo.style.display = 'none';
    
    eanInput.focus();
}

// =============================================
// EVENTOS
// =============================================

// Botón X para limpiar
if (btnLimpiar && eanInput) {
    btnLimpiar.addEventListener('click', function(e) {
        e.preventDefault();
        limpiarCampoEAN();
    });
}

// Detectar cambios en el input para mostrar/ocultar la X
if (eanInput) {
    eanInput.addEventListener('input', actualizarVisibilidadX);
    eanInput.addEventListener('keyup', actualizarVisibilidadX);
}

// =============================================
// BOTÓN N/A - Genera código y abre PDF
// =============================================
if (btnNA && eanInput && btnVerCodigo) {
    btnNA.addEventListener('click', function() {
        // Validar campos obligatorios
        const nombre = document.getElementById('nombre')?.value.trim();
        const precioVenta = document.getElementById('precio_venta')?.value.trim();
        
        if (!nombre) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Debes llenar el nombre del producto antes de generar el código'
            });
            document.getElementById('nombre')?.focus();
            return;
        }
        
        if (!precioVenta || parseFloat(precioVenta) <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Debes llenar el precio de venta antes de generar el código'
            });
            document.getElementById('precio_venta')?.focus();
            return;
        }
        
        // Generar código NA
        const timestamp = Date.now().toString().slice(-6);
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        const codigoGenerado = `NA${timestamp}${random}`;
        
        // Asignar al campo EAN
        eanInput.value = codigoGenerado;
        eanInput.readOnly = true;
        
        // Mostrar botón Ver código y X
        btnVerCodigo.style.display = 'inline-block';
        if (btnLimpiar) btnLimpiar.style.display = 'block';
        
        // Obtener datos para el PDF
        const marcaSelect = document.getElementById('marca_id');
        const marcaText = marcaSelect?.options[marcaSelect.selectedIndex]?.text || '';
        
        const categoriaSelect = document.getElementById('categoria_id');
        const categoriaText = categoriaSelect?.options[categoriaSelect.selectedIndex]?.text || '';
        
        const descripcion = document.getElementById('descripcion')?.value.trim() || '';
        
        // Construir URL con los datos del producto
        const params = new URLSearchParams({
            codigo: codigoGenerado,
            nombre: nombre,
            precio: precioVenta,
            marca: marcaText,
            categoria: categoriaText,
            descripcion: descripcion
        });
        
        // Abrir en nueva ventana
        window.open('generar_codigo.php?' + params.toString(), '_blank');
        
        // Notificación
        Swal.fire({
            icon: 'success',
            title: 'Código generado',
            text: 'Código: ' + codigoGenerado,
            timer: 2000,
            showConfirmButton: false
        });
    });
}

// =============================================
// BOTÓN VER CÓDIGO
// =============================================
if (btnVerCodigo && eanInput) {
    btnVerCodigo.addEventListener('click', function(e) {
        e.preventDefault();
        const codigo = eanInput.value;
        if (codigo) {
            window.open('generar_codigo.php?codigo=' + encodeURIComponent(codigo), '_blank');
        }
    });
}

// =============================================
// INICIALIZACIÓN AL CARGAR LA PÁGINA
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    // Si ya hay un código NA al cargar, mostrar los botones correspondientes
    if (eanInput && eanInput.value) {
        actualizarVisibilidadX();
        if (eanInput.value.startsWith('NA') && btnVerCodigo) {
            btnVerCodigo.style.display = 'inline-block';
        }
    }
});
</script>
<?php include BASE_PATH . 'layout/footer.php'; ?>