<aside class="sidebar" id="sidebar">
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <div class="logo-container">
        <div class="logo-icon"><i class="fas fa-tools"></i></div>
        <h1 class="logo-text">Ferretería<span class="logo-accent">San José</span></h1>
        <p class="logo-subtext">SISTEMA POS</p>
    </div>

    <ul class="nav-menu">
        <!-- Dashboard -->
        <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="../dashboard/dashboard.php">
                <i class="fas fa-chart-line"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </li>

        <!-- Ventas -->
        <li class="nav-item <?php echo strpos($_SERVER['PHP_SELF'], 'venta.php') !== false ? 'active' : ''; ?>">
            <a href="../venta/venta.php">
                <i class="fas fa-shopping-cart"></i>
                <span class="nav-text">Ventas</span>
            </a>
        </li>

        <!-- Productos -->
        <li class="nav-item <?php echo strpos($_SERVER['PHP_SELF'], 'productos/') !== false ? 'active' : ''; ?>">
            <a href="../productos/lista_productos.php">
                <i class="fas fa-box-open"></i>
                <span class="nav-text">Productos</span>
            </a>
        </li>

        <!-- Inventario -->
        <li class="nav-item">
            <a href="../productos/inventario.php">
                <i class="fas fa-clipboard-list"></i>
                <span class="nav-text">Inventario</span>
            </a>
        </li>

        <!-- Caja -->
        <li class="nav-item">
            <a href="../caja/corte_caja.php">
                <i class="fas fa-cash-register"></i>
                <span class="nav-text">Caja</span>
            </a>
        </li>

        <!-- Usuarios -->
        <li class="nav-item <?php echo strpos($_SERVER['PHP_SELF'], 'usuarios/') !== false ? 'active' : ''; ?>">
            <a href="../usuarios/lista_usuarios.php">
                <i class="fas fa-users"></i>
                <span class="nav-text">Usuarios</span>
            </a>
        </li>

        <!-- Facturación -->
        <li class="nav-item">
            <a href="../facturacion/facturacion.php">
                <i class="fas fa-file-invoice-dollar"></i>
                <span class="nav-text">Facturación</span>
            </a>
        </li>

        <!-- Ganancias -->
        <li class="nav-item">
            <a href="../venta/ganancias.php">
                <i class="fas fa-chart-pie"></i>
                <span class="nav-text">Ganancias</span>
            </a>
        </li>

        <!-- Reportes -->
        <li class="nav-item">
            <a href="../venta/reporte.php">
                <i class="fas fa-chart-bar"></i>
                <span class="nav-text">Reportes</span>
            </a>
        </li>

        <!-- Configuración -->
        <li class="nav-item">
            <a href="../configuracion/configuracion.php">
                <i class="fas fa-cog"></i>
                <span class="nav-text">Configuración</span>
            </a>
        </li>

        <!-- Cerrar sesión -->
        <li class="nav-item logout-item" id="logoutMenuItem">
            <a href="#" data-bs-toggle="modal" data-bs-target="#modalLogout">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-text">Cerrar sesión</span>
            </a>
        </li>
    </ul>
</aside>