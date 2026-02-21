<?php
$page_title = 'Punto de Venta';
$page_subtitle = 'Ventas rápidas';
$page_icon = 'fas fa-shopping-cart';

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

// Generar folio único
$folio = 'V' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
$check = $mysqli->query("SELECT id FROM ventas WHERE folio = '$folio'");
while ($check->num_rows > 0) {
    $folio = 'V' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    $check = $mysqli->query("SELECT id FROM ventas WHERE folio = '$folio'");
}
?>

<div class="main-container">
    <div class="content-area">
        <!-- PANEL IZQUIERDO: PRODUCTOS (60%) -->
        <div class="cart-section">
            <div class="cart-header">
                <div class="cart-header-top">
                    <h2 class="cart-title"><i class="fas fa-boxes"></i> PRODUCTOS EN VENTA</h2>
                    <div class="cart-count" id="cartCount">0 items</div>
                </div>
                
                <div class="search-section">
                    <div class="search-input-group">
                        <input type="text" 
                               id="searchInput" 
                               class="search-input" 
                               placeholder="🔍 BUSCAR POR CÓDIGO O NOMBRE..."
                               autofocus>
                        <button id="searchBtn" class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div class="search-hint">
                        <i class="fas fa-lightbulb"></i> Escanea o escribe el código
                    </div>
                </div>
            </div>
            
            <div class="cart-items-container">
                <div class="cart-items" id="cartItems">
                    <div class="cart-empty">
                        <i class="fas fa-shopping-cart"></i>
                        <h4>Carrito Vacío</h4>
                        <p>Escanea productos para comenzar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL DERECHO: TOTALES Y ACCIONES (40%) -->
        <div class="summary-section">
            <div class="summary-header">
                <h2 class="summary-title"><i class="fas fa-calculator"></i> TOTAL A COBRAR</h2>
                <div class="sale-info">
                    <span><i class="fas fa-ticket-alt"></i> Ticket: <strong id="ticketNumber"><?php echo $folio; ?></strong></span>
                    <span><i class="fas fa-clock"></i> <span id="currentTime">--:--</span></span>
                </div>
            </div>
            
            <!-- SOLO TOTALES (sin métodos de pago) -->
            <div class="summary-details">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>IVA (16%):</span>
                    <span id="iva">$0.00</span>
                </div>
                <div class="summary-row summary-total">
                    <span>TOTAL:</span>
                    <span id="total">$0.00</span>
                </div>
            </div>
            
            <!-- BOTONES DE ACCIÓN -->
            <div class="action-buttons">
                <button id="btnCobrar" class="complete-sale-btn" disabled>
                    <i class="fas fa-check-circle"></i> COBRAR
                </button>
                
                <button id="btnCancelar" class="cancel-sale-btn">
                    <i class="fas fa-times-circle"></i> CANCELAR
                </button>
            </div>
            
            <!-- Atajos de teclado -->
            <div class="keyboard-shortcuts">
                <span class="keyboard-shortcut">F2: Cobrar</span>
                <span class="keyboard-shortcut">Esc: Cancelar</span>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE PAGO (aparece al hacer clic en COBRAR) -->
<div class="modal fade" id="modalPago" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a2980, #26d0ce); color: white;">
                <h5 class="modal-title"><i class="fas fa-money-bill-wave me-2"></i>Procesar Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h3 class="text-primary" id="modalTotal">$0.00</h3>
                    <p class="text-muted">Total a cobrar</p>
                </div>
                
                <!-- MÉTODOS DE PAGO -->
                <div class="payment-methods-modal">
                    <div class="payment-option-modal active" data-method="efectivo" id="modalEfectivo">
                        <i class="fas fa-money-bill-wave fa-2x"></i>
                        <span>Efectivo</span>
                    </div>
                    <div class="payment-option-modal" data-method="transferencia" id="modalTransferencia">
                        <i class="fas fa-university fa-2x"></i>
                        <span>Transferencia</span>
                    </div>
                </div>
                
                <!-- CAMPOS DE EFECTIVO (solo visibles cuando se selecciona efectivo) -->
                <div id="efectivoFields">
                    <div class="form-group mt-4">
                        <label class="form-label">Efectivo recibido</label>
                        <input type="number" id="modalEfectivoRecibido" class="form-control" placeholder="0.00" step="0.01" min="0">
                    </div>
                    
                    <div class="change-display mt-3" id="modalChangeDisplay">
                        <span>Cambio a entregar:</span>
                        <span class="change-amount" id="modalChange">$0.00</span>
                    </div>
                </div>
                
                <!-- MENSAJE PARA TRANSFERENCIA -->
                <div id="transferenciaMessage" style="display: none;" class="text-center p-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p>Confirma que has recibido la transferencia</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnConfirmarPago">
                    <i class="fas fa-check me-2"></i>Confirmar Pago
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE CONFIRMACIÓN PARA CANCELAR -->
<div class="modal fade" id="modalCancelar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: #e74c3c; color: white;">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Cancelar Venta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-lock fa-3x text-danger mb-3"></i>
                <h4>¿Estás seguro de cancelar?</h4>
                <p class="text-muted">Se requiere autorización de Super Administrador</p>
                <input type="password" id="cancelPassword" class="form-control mt-3" placeholder="Contraseña de Super Admin">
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

<script src="../assets/js/venta.js"></script>
<?php include BASE_PATH . 'layout/footer.php'; ?>