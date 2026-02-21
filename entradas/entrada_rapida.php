<?php
$page_title = 'Entrada por Escáner';
$page_subtitle = 'Recibe mercancía rápidamente';
$page_icon = 'fas fa-truck-loading';

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

// Generar folio único
$folio = 'E' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
$check = $mysqli->query("SELECT id FROM entradas WHERE folio = '$folio'");
while ($check->num_rows > 0) {
    $folio = 'E' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    $check = $mysqli->query("SELECT id FROM entradas WHERE folio = '$folio'");
}

// Obtener lista de proveedores (si tuvieras tabla)
// $proveedores = $mysqli->query("SELECT id, nombre FROM proveedores ORDER BY nombre");
?>

<!-- CSS específico -->
<style>
:root {
    --primary: #1a2980;
    --primary-light: #3498db;
    --success: #27ae60;
    --danger: #e74c3c;
    --warning: #f39c12;
    --light: #f8f9fa;
    --gray: #e0e0e0;
    --dark-gray: #7f8c8d;
    --dark: #2c3e50;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1a2980, #26d0ce);
    height: 100vh;
    overflow: hidden;
    font-size: 12px;
}

.main-container {
    margin-top: 50px;
    padding: 0.5rem;
    height: calc(100vh - 50px);
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.content-area {
    display: flex;
    flex: 1;
    gap: 0.6rem;
    overflow: hidden;
    min-height: 0;
}

/* PANEL IZQUIERDO - ENTRADA (60%) */
.entrada-section {
    flex: 2;
    background: white;
    border-radius: 10px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    overflow: hidden;
    min-width: 0;
    border: 1px solid var(--gray);
}

.entrada-header {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    flex-shrink: 0;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--gray);
}

.entrada-header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.entrada-title {
    color: var(--primary);
    font-size: 1rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.entrada-title i {
    color: var(--primary-light);
}

.entrada-count {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    padding: 0.2rem 0.8rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.search-section {
    background: var(--light);
    border-radius: 8px;
    padding: 0.5rem;
    border: 1px solid var(--gray);
}

.search-input-group {
    position: relative;
    width: 100%;
}

.search-input {
    padding: 0.6rem 0.8rem;
    font-size: 0.85rem;
    border-radius: 8px;
    border: 1px solid var(--gray);
    background: white;
    color: var(--dark);
    width: 100%;
    transition: all 0.2s ease;
}

.search-input:focus {
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
    outline: none;
}

.search-btn {
    position: absolute;
    right: 3px;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    border: none;
    border-radius: 6px;
    padding: 0.25rem 0.8rem;
    font-weight: 600;
    cursor: pointer;
    font-size: 0.7rem;
    transition: all 0.2s ease;
}

.search-hint {
    margin-top: 0.25rem;
    font-size: 0.7rem;
    color: var(--dark-gray);
    text-align: center;
}

/* Lista de productos a recibir */
.productos-lista {
    flex: 1;
    overflow-y: auto;
    padding-right: 0.25rem;
}

.producto-item {
    background: white;
    border-radius: 8px;
    padding: 0.6rem;
    margin-bottom: 0.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-left: 4px solid var(--primary-light);
    animation: slideIn 0.2s ease;
}

.producto-item:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateX(2px);
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-5px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.producto-info {
    flex: 1;
    min-width: 0;
}

.producto-nombre {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 0.1rem;
    font-size: 0.8rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.producto-detalles {
    display: flex;
    gap: 0.5rem;
    font-size: 0.7rem;
    color: var(--dark-gray);
}

.producto-codigo {
    background: var(--light);
    padding: 0.1rem 0.3rem;
    border-radius: 4px;
    font-family: monospace;
    color: var(--primary);
}

.producto-stock-actual {
    background: rgba(52,152,219,0.1);
    padding: 0.1rem 0.3rem;
    border-radius: 4px;
    color: var(--primary);
}

.producto-controls {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    flex-shrink: 0;
}

.producto-cantidad {
    width: 60px;
    text-align: center;
    border: 1px solid var(--gray);
    border-radius: 4px;
    padding: 0.2rem;
    font-size: 0.8rem;
    font-weight: 600;
}

.btn-remove {
    background: none;
    border: none;
    color: var(--danger);
    cursor: pointer;
    padding: 0.2rem;
    border-radius: 50%;
    transition: all 0.2s ease;
    font-size: 0.8rem;
}

.btn-remove:hover {
    background: rgba(231,76,60,0.1);
    transform: scale(1.1);
}

.entrada-empty {
    text-align: center;
    color: var(--dark-gray);
    padding: 2rem 0.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.entrada-empty i {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    color: var(--gray);
}

.entrada-empty h4 {
    font-weight: 600;
    margin-bottom: 0.25rem;
    font-size: 1rem;
    color: var(--dark);
}

/* PANEL DERECHO - RESUMEN (40%) */
.resumen-section {
    flex: 1;
    background: white;
    border-radius: 10px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    overflow: hidden;
    min-width: 280px;
    max-width: 300px;
    border: 1px solid var(--gray);
}

.resumen-header {
    margin-bottom: 0.6rem;
    flex-shrink: 0;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--gray);
}

.resumen-title {
    color: var(--primary);
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.resumen-title i {
    color: var(--primary-light);
}

.folio-info {
    color: var(--dark-gray);
    font-size: 0.75rem;
    display: flex;
    gap: 0.8rem;
    align-items: center;
    flex-wrap: wrap;
}

/* Info de la entrada */
.entrada-info {
    background: var(--light);
    border-radius: 8px;
    padding: 0.8rem;
    margin-bottom: 0.8rem;
    border: 1px solid var(--gray);
}

.info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    font-size: 0.8rem;
    padding-bottom: 0.3rem;
    border-bottom: 1px dashed var(--gray);
}

.info-total {
    font-size: 1rem;
    font-weight: 700;
    color: var(--primary);
    border-top: 2px solid var(--primary-light);
    padding-top: 0.4rem;
    margin-top: 0.3rem;
    border-bottom: none;
}

/* Observaciones */
.observaciones-group {
    margin-bottom: 0.8rem;
}

.observaciones-group label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 600;
    color: var(--dark);
    font-size: 0.8rem;
}

.observaciones-input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid var(--gray);
    border-radius: 6px;
    font-size: 0.8rem;
    resize: vertical;
}

.observaciones-input:focus {
    border-color: var(--primary-light);
    outline: none;
    box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
}

/* Botones de acción */
.action-buttons {
    margin-top: auto;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    flex-shrink: 0;
}

.btn-primary {
    padding: 0.8rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    border: none;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(26,41,128,0.3);
}

.btn-primary:disabled {
    background: var(--dark-gray);
    cursor: not-allowed;
    transform: none;
    opacity: 0.6;
}

.btn-secondary {
    padding: 0.7rem;
    background: white;
    color: var(--dark);
    border: 2px solid var(--gray);
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-weight: 600;
    font-size: 0.85rem;
}

.btn-secondary:hover {
    background: var(--light);
    border-color: var(--dark-gray);
    transform: translateY(-2px);
}

.keyboard-shortcuts {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 0.5rem;
    font-size: 0.7rem;
    color: var(--dark-gray);
    flex-wrap: wrap;
}

.keyboard-shortcut {
    background: var(--light);
    padding: 0.2rem 0.5rem;
    border-radius: 4px;
    border: 1px solid var(--gray);
    font-family: monospace;
    color: var(--primary);
}

#notification {
    display: none;
    position: fixed;
    top: 60px;
    right: 10px;
    background: var(--success);
    color: white;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
    font-size: 0.9rem;
    z-index: 2000;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

@media (max-width: 1200px) {
    .content-area {
        flex-direction: column;
    }
    .resumen-section {
        min-width: auto;
        max-width: none;
        max-height: 300px;
    }
}
</style>

<div class="main-container">
    <div class="content-area">
        <!-- PANEL IZQUIERDO: PRODUCTOS A RECIBIR -->
        <div class="entrada-section">
            <div class="entrada-header">
                <div class="entrada-header-top">
                    <h2 class="entrada-title">
                        <i class="fas fa-cubes"></i> PRODUCTOS A RECIBIR
                    </h2>
                    <div class="entrada-count" id="productosCount">0 items</div>
                </div>
                
                <div class="search-section">
                    <div class="search-input-group">
                        <input type="text" 
                               id="searchInput" 
                               class="search-input" 
                               placeholder="🔍 ESCANEAR CÓDIGO DE BARRAS..."
                               autofocus>
                        <button id="searchBtn" class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div class="search-hint">
                        <i class="fas fa-lightbulb"></i> Escanea el producto para agregarlo a la entrada
                    </div>
                </div>
            </div>
            
            <div class="productos-lista" id="productosLista">
                <div class="entrada-empty">
                    <i class="fas fa-box-open"></i>
                    <h4>Lista Vacía</h4>
                    <p>Escanea productos para comenzar la entrada</p>
                </div>
            </div>
        </div>

        <!-- PANEL DERECHO: RESUMEN DE ENTRADA -->
        <div class="resumen-section">
            <div class="resumen-header">
                <h2 class="resumen-title">
                    <i class="fas fa-clipboard-list"></i> RESUMEN DE ENTRADA
                </h2>
                <div class="folio-info">
                    <span><i class="fas fa-ticket-alt"></i> Folio: <strong id="folioNumber"><?php echo $folio; ?></strong></span>
                    <span><i class="fas fa-clock"></i> <span id="currentTime">--:--</span></span>
                </div>
            </div>
            
            <div class="entrada-info">
                <div class="info-row">
                    <span>Productos distintos:</span>
                    <span id="totalProductos">0</span>
                </div>
                <div class="info-row">
                    <span>Total unidades:</span>
                    <span id="totalUnidades">0</span>
                </div>
                <div class="info-row">
                    <span>Valor total compra:</span>
                    <span id="totalValor">$0.00</span>
                </div>
            </div>
            
            <div class="observaciones-group">
                <label for="observaciones">Observaciones (opcional)</label>
                <textarea id="observaciones" class="observaciones-input" rows="2" placeholder="Notas sobre esta entrada..."></textarea>
            </div>
            
            <div class="action-buttons">
                <button id="btnFinalizar" class="btn-primary" disabled>
                    <i class="fas fa-save"></i> FINALIZAR ENTRADA
                </button>
                
                <button id="btnCancelar" class="btn-secondary">
                    <i class="fas fa-times"></i> CANCELAR
                </button>
            </div>
            
            <div class="keyboard-shortcuts">
                <span class="keyboard-shortcut">F2: Finalizar</span>
                <span class="keyboard-shortcut">Esc: Cancelar</span>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE CONFIRMACIÓN -->
<div class="modal fade" id="modalConfirmar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a2980, #26d0ce); color: white;">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Confirmar Entrada</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-boxes fa-3x mb-3" style="color: #27ae60;"></i>
                <h4>¿Guardar esta entrada?</h4>
                <p class="text-muted mt-2" id="modalResumen">Se actualizará el stock de los productos</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnConfirmar">
                    <i class="fas fa-check me-2"></i>Sí, guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE CANCELACIÓN -->
<div class="modal fade" id="modalCancelar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: #e74c3c; color: white;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Cancelar Entrada</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-lock fa-3x mb-3" style="color: #e74c3c;"></i>
                <h4>¿Cancelar la entrada?</h4>
                <p class="text-muted mt-2">Se perderán los productos escaneados</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, continuar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarCancelar">
                    <i class="fas fa-check me-2"></i>Sí, cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="notification"></div>

<script src="../assets/js/entrada.js"></script>
<?php include BASE_PATH . 'layout/footer.php'; ?>