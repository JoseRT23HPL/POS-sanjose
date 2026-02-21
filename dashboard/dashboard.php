<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';
?>
  
        <!-- Contenido del dashboard -->
        <div class="content-wrapper">
            <!-- KPI Cards -->
            <section class="kpi-section">
                <div class="kpi-card">
                    <div class="kpi-content">
                        <h3>Ventas del día</h3>
                        <p class="kpi-value">$12,450</p>
                        <p class="kpi-change"><i class="fas fa-arrow-up text-success"></i> +5.2% vs ayer</p>
                    </div>
                    <div class="kpi-icon sales-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-content">
                        <h3>Ventas del mes</h3>
                        <p class="kpi-value">$184,320</p>
                        <p class="kpi-change"><i class="fas fa-arrow-up text-success"></i> +12.8% vs mes anterior</p>
                    </div>
                    <div class="kpi-icon sales-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-content">
                        <h3>Tickets del día</h3>
                        <p class="kpi-value">42</p>
                        <p class="kpi-change">Ticket promedio: $296</p>
                    </div>
                    <div class="kpi-icon ticket-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
                
                <div class="kpi-card">
                    <div class="kpi-content">
                        <h3>Ganancia estimada</h3>
                        <p class="kpi-value">$3,680</p>
                        <p class="kpi-change">Margen: 29.5%</p>
                    </div>
                    <div class="kpi-icon profit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </section>
            
            <!-- Charts & Top Products -->
            <section class="charts-section">
                <div class="chart-container card-container">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar me-2"></i>Ventas últimos 7 días</h3>
                        <div class="card-actions">
                            <select class="form-select form-select-sm">
                                <option>Últimos 7 días</option>
                                <option>Últimos 30 días</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="chart-placeholder">
                        <div class="chart-bar" style="height: 80%;">
                            <span class="chart-bar-value">$3.2k</span>
                            <span class="chart-bar-label">Lun</span>
                        </div>
                        <div class="chart-bar" style="height: 65%;">
                            <span class="chart-bar-value">$2.6k</span>
                            <span class="chart-bar-label">Mar</span>
                        </div>
                        <div class="chart-bar" style="height: 90%;">
                            <span class="chart-bar-value">$3.6k</span>
                            <span class="chart-bar-label">Mié</span>
                        </div>
                        <div class="chart-bar" style="height: 75%;">
                            <span class="chart-bar-value">$3.0k</span>
                            <span class="chart-bar-label">Jue</span>
                        </div>
                        <div class="chart-bar" style="height: 95%;">
                            <span class="chart-bar-value">$3.8k</span>
                            <span class="chart-bar-label">Vie</span>
                        </div>
                        <div class="chart-bar" style="height: 70%;">
                            <span class="chart-bar-value">$2.8k</span>
                            <span class="chart-bar-label">Sáb</span>
                        </div>
                        <div class="chart-bar" style="height: 40%;">
                            <span class="chart-bar-value">$1.6k</span>
                            <span class="chart-bar-label">Dom</span>
                        </div>
                    </div>
                </div>
                
                <div class="top-products card-container">
                    <div class="card-header">
                        <h3><i class="fas fa-star me-2"></i>Productos más vendidos</h3>
                        <div class="card-actions">
                            <select class="form-select form-select-sm">
                                <option>Hoy</option>
                                <option>Esta semana</option>
                                <option>Este mes</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="product-item">
                        <div class="product-info">
                            <h4>Cemento 50kg</h4>
                            <p class="product-category">Construcción</p>
                        </div>
                        <div class="product-stats">
                            <span class="product-quantity">42 uds</span>
                            <span class="product-total">$1,260</span>
                        </div>
                    </div>
                    
                    <div class="product-item">
                        <div class="product-info">
                            <h4>Pintura blanca 4L</h4>
                            <p class="product-category">Pinturas</p>
                        </div>
                        <div class="product-stats">
                            <span class="product-quantity">28 uds</span>
                            <span class="product-total">$1,120</span>
                        </div>
                    </div>
                    
                    <div class="product-item">
                        <div class="product-info">
                            <h4>Tornillos 2"</h4>
                            <p class="product-category">Fijaciones</p>
                        </div>
                        <div class="product-stats">
                            <span class="product-quantity">150 uds</span>
                            <span class="product-total">$750</span>
                        </div>
                    </div>
                    
                    <div class="product-item">
                        <div class="product-info">
                            <h4>Destornillador plano</h4>
                            <p class="product-category">Herramientas</p>
                        </div>
                        <div class="product-stats">
                            <span class="product-quantity">36 uds</span>
                            <span class="product-total">$720</span>
                        </div>
                    </div>
                    
                    <div class="product-item">
                        <div class="product-info">
                            <h4>Cable eléctrico 2.5mm</h4>
                            <p class="product-category">Electricidad</p>
                        </div>
                        <div class="product-stats">
                            <span class="product-quantity">25 uds</span>
                            <span class="product-total">$625</span>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Alerts & Cash Section -->
            <section class="alerts-cash-section">
                <div class="alerts-container card-container">
                    <div class="card-header">
                        <h3><i class="fas fa-exclamation-triangle me-2"></i>Alertas de inventario</h3>
                    </div>
                    
                    <div class="alert-item">
                        <div class="alert-icon alert-low">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Productos con stock bajo</h4>
                            <p class="alert-description">8 productos necesitan reposición</p>
                        </div>
                    </div>
                    
                    <div class="alert-item">
                        <div class="alert-icon alert-out">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Productos agotados</h4>
                            <p class="alert-description">3 productos sin stock</p>
                        </div>
                    </div>
                    
                    <div class="alert-item">
                        <div class="alert-icon alert-stale">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="alert-content">
                            <h4>Productos sin movimiento</h4>
                            <p class="alert-description">5 productos sin ventas en 60 días</p>
                        </div>
                    </div>
                </div>
                
                <div class="cash-container card-container">
                    <div class="card-header">
                        <h3><i class="fas fa-cash-register me-2"></i>Caja del día</h3>
                    </div>
                    
                    <div class="payment-methods">
                        <div class="payment-item">
                            <h4>Efectivo</h4>
                            <p class="payment-value">$7,850</p>
                        </div>
                        <div class="payment-item">
                            <h4>Tarjeta</h4>
                            <p class="payment-value">$3,220</p>
                        </div>
                        <div class="payment-item">
                            <h4>Transferencias</h4>
                            <p class="payment-value">$1,380</p>
                        </div>
                    </div>
                    
                    <button class="btn-cash-cut">
                        <i class="fas fa-calculator me-2"></i>
                        Hacer corte de caja
                    </button>
                </div>
            </section>
            
            <!-- Facturación Section -->
            <section class="billing-section">
                <div class="card-container">
                    <div class="card-header">
                        <h3><i class="fas fa-file-invoice-dollar me-2"></i>Facturación del día</h3>
                    </div>
                    
                    <div class="billing-stats">
                        <div class="billing-stat billing-emitted">
                            <h4>24</h4>
                            <p>Facturas emitidas</p>
                        </div>
                        
                        <div class="billing-stat billing-pending">
                            <h4>3</h4>
                            <p>Facturas pendientes</p>
                        </div>
                        
                        <div class="billing-stat billing-cancelled">
                            <h4>1</h4>
                            <p>Facturas canceladas</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

<?php include '../layout/footer.php'; ?>