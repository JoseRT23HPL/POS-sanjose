<?php
require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';

// Datos de ejemplo
$usuario = "Administrador";
$version_sistema = "2.5.0";
$fecha_actualizacion = "15/02/2026";
?>

<!-- Contenido principal -->
<div class="content-wrapper" style="padding: 15px;">
    
    <!-- Barra superior de configuración -->
    <div class="filters-section" style="margin-bottom: 15px; padding: 12px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h4 style="color: var(--primary); margin: 0;">
                    <i class="fas fa-cog me-2"></i>Configuración del Sistema
                </h4>
                <p style="font-size: 0.8rem; color: #7f8c8d; margin: 5px 0 0 0;">
                    <i class="fas fa-user me-1"></i> <?= $usuario ?> | 
                    <i class="fas fa-code-branch me-1"></i> Versión <?= $version_sistema ?> | 
                    <i class="fas fa-calendar-alt me-1"></i> Última actualización: <?= $fecha_actualizacion ?>
                </p>
            </div>
            <div>
                <button class="btn-add-user" onclick="guardarConfiguracion()">
                    <i class="fas fa-save me-2"></i>Guardar Cambios
                </button>
                <button class="btn-export" onclick="resetearConfiguracion()">
                    <i class="fas fa-undo me-2"></i>Restablecer
                </button>
            </div>
        </div>
    </div>

    <!-- Pestañas de configuración -->
    <ul class="nav nav-tabs" style="margin-bottom: 15px; border-bottom: 2px solid #e0e0e0;">
        <li class="nav-item">
            <a class="nav-link active" href="#" data-tab="general" onclick="cambiarTabConfig(event, 'general')">
                <i class="fas fa-building me-1"></i>General
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="empresa" onclick="cambiarTabConfig(event, 'empresa')">
                <i class="fas fa-store me-1"></i>Empresa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="impuestos" onclick="cambiarTabConfig(event, 'impuestos')">
                <i class="fas fa-percent me-1"></i>Impuestos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="facturacion" onclick="cambiarTabConfig(event, 'facturacion')">
                <i class="fas fa-file-invoice me-1"></i>Facturación
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="usuarios" onclick="cambiarTabConfig(event, 'usuarios')">
                <i class="fas fa-users-cog me-1"></i>Usuarios y Roles
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="backup" onclick="cambiarTabConfig(event, 'backup')">
                <i class="fas fa-database me-1"></i>Backup
            </a>
        </li>
    </ul>

    <!-- ===== TAB GENERAL ===== -->
    <div id="tab-general" class="tab-content-config" style="display: block;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <!-- Configuración General -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-sliders-h me-2" style="color: var(--primary);"></i>Configuración General
                </h3>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Nombre del Sistema</label>
                    <input type="text" class="form-control" value="Ferretería San José POS" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Zona Horaria</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option value="America/Mexico_City" selected>Ciudad de México (GMT-6)</option>
                        <option value="America/Monterrey">Monterrey (GMT-6)</option>
                        <option value="America/Tijuana">Tijuana (GMT-8)</option>
                        <option value="America/Cancun">Cancún (GMT-5)</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Formato de Fecha</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option value="d/m/Y" selected>DD/MM/AAAA (31/12/2026)</option>
                        <option value="m/d/Y">MM/DD/AAAA (12/31/2026)</option>
                        <option value="Y-m-d">AAAA-MM-DD (2026-12-31)</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Formato de Hora</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option value="24h" selected>24 horas (14:30)</option>
                        <option value="12h">12 horas (02:30 PM)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Moneda</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option value="MXN" selected>Peso Mexicano (MXN)</option>
                        <option value="USD">Dólar Americano (USD)</option>
                        <option value="EUR">Euro (EUR)</option>
                    </select>
                </div>
            </div>

            <!-- Preferencias de Interfaz -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-palette me-2" style="color: var(--primary);"></i>Preferencias de Interfaz
                </h3>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Tema</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option value="light" selected>Claro</option>
                        <option value="dark">Oscuro</option>
                        <option value="system">Por defecto del sistema</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Color Principal</label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="color" class="form-control" style="width: 60px; height: 35px;" value="#1a2980">
                        <input type="text" class="form-control" value="#1a2980" style="flex: 1;">
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Tamaño de Fuente</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option value="small">Pequeño</option>
                        <option value="medium" selected>Mediano</option>
                        <option value="large">Grande</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 20px; margin-top: 15px;">
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Mostrar logo en encabezado</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Animaciones</span>
                    </label>
                </div>
                
                <div style="margin-top: 15px;">
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox"> <span style="font-size: 0.8rem;">Modo compacto (menos espacios)</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TAB EMPRESA ===== -->
    <div id="tab-empresa" class="tab-content-config" style="display: none;">
        <div class="table-container card-container" style="padding: 20px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-store me-2" style="color: var(--primary);"></i>Información de la Empresa
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Nombre Comercial</label>
                    <input type="text" class="form-control" value="Ferretería San José" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Razón Social</label>
                    <input type="text" class="form-control" value="San José Materiales S.A. de C.V." style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">RFC</label>
                    <input type="text" class="form-control" value="SJM-901123-ABC" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Régimen Fiscal</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option>Régimen General de Ley Personas Morales</option>
                        <option selected>Régimen de Actividades Empresariales</option>
                        <option>Régimen de Incorporación Fiscal</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Teléfono</label>
                    <input type="text" class="form-control" value="(55) 1234-5678" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Correo Electrónico</label>
                    <input type="email" class="form-control" value="contacto@ferreteriasanjose.com" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group" style="grid-column: span 2;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Dirección</label>
                    <textarea class="form-control" rows="2" style="font-size: 0.8rem;">Av. Principal #123, Col. Centro, Ciudad de México, CP 06000</textarea>
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Sitio Web</label>
                    <input type="url" class="form-control" value="www.ferreteriasanjose.com" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Logotipo</label>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn-export" style="padding: 5px 10px;">
                            <i class="fas fa-upload me-1"></i>Subir imagen
                        </button>
                        <button class="btn-export" style="padding: 5px 10px;">
                            <i class="fas fa-trash me-1"></i>Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TAB IMPUESTOS ===== -->
    <div id="tab-impuestos" class="tab-content-config" style="display: none;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <!-- Configuración de IVA -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-percent me-2" style="color: var(--primary);"></i>Configuración de IVA
                </h3>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Tasa de IVA General</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="number" class="form-control" value="16" style="width: 80px;">
                        <span style="line-height: 32px;">%</span>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Tasa de IVA Frontera</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="number" class="form-control" value="8" style="width: 80px;">
                        <span style="line-height: 32px;">%</span>
                    </div>
                </div>
                
                <div style="margin-top: 15px;">
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Incluir IVA en precios de productos</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; margin-top: 5px;">
                        <input type="checkbox"> <span style="font-size: 0.8rem;">Desglosar IVA en tickets</span>
                    </label>
                </div>
            </div>

            <!-- Otros impuestos -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-calculator me-2" style="color: var(--primary);"></i>Otros Impuestos
                </h3>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">IEPS</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="number" class="form-control" value="0" style="width: 80px;">
                        <span style="line-height: 32px;">%</span>
                    </div>
                    <small class="text-muted">Impuesto a productos específicos</small>
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Impuesto Local</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="number" class="form-control" value="0" style="width: 80px;">
                        <span style="line-height: 32px;">%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TAB FACTURACIÓN ===== -->
    <div id="tab-facturacion" class="tab-content-config" style="display: none;">
        <div class="table-container card-container" style="padding: 20px;">
            <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                <i class="fas fa-file-invoice me-2" style="color: var(--primary);"></i>Configuración de Facturación Electrónica
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Serie de Facturas</label>
                    <input type="text" class="form-control" value="F" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Número de Folio Inicial</label>
                    <input type="number" class="form-control" value="1000" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Certificado de Sello Digital (CSD)</label>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn-export" style="padding: 5px 10px;">
                            <i class="fas fa-upload me-1"></i>Subir .cer
                        </button>
                        <button class="btn-export" style="padding: 5px 10px;">
                            <i class="fas fa-key me-1"></i>Subir .key
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 600;">Contraseña de la Llave</label>
                    <input type="password" class="form-control" value="********" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group" style="grid-column: span 2;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Ambiente de Pruebas</label>
                    <div>
                        <label style="margin-right: 20px;">
                            <input type="radio" name="ambiente" checked> <span style="font-size: 0.8rem;">Producción</span>
                        </label>
                        <label>
                            <input type="radio" name="ambiente"> <span style="font-size: 0.8rem;">Pruebas</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TAB USUARIOS Y ROLES ===== -->
    <div id="tab-usuarios" class="tab-content-config" style="display: none;">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
            <!-- Lista de Roles -->
            <div class="table-container card-container" style="padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="font-size: 0.9rem; margin: 0;">
                        <i class="fas fa-user-tag me-2" style="color: var(--primary);"></i>Roles y Permisos
                    </h3>
                    <button class="btn-add-user" style="padding: 5px 10px;" onclick="agregarRol()">
                        <i class="fas fa-plus me-1"></i>Nuevo Rol
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="users-table" style="font-size: 0.75rem;">
                        <thead>
                            <tr>
                                <th>Rol</th>
                                <th>Descripción</th>
                                <th>Usuarios</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge badge-admin">Administrador</span></td>
                                <td>Acceso completo al sistema</td>
                                <td>3</td>
                                <td class="text-center">
                                    <button class="btn-action btn-edit" style="width: 25px; height: 25px;" onclick="editarRol('admin')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-cashier">Cajero</span></td>
                                <td>Ventas y consulta de inventario</td>
                                <td>5</td>
                                <td class="text-center">
                                    <button class="btn-action btn-edit" style="width: 25px; height: 25px;" onclick="editarRol('cajero')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge" style="background: #9b59b6; color: white;">Supervisor</span></td>
                                <td>Reportes y gestión de caja</td>
                                <td>2</td>
                                <td class="text-center">
                                    <button class="btn-action btn-edit" style="width: 25px; height: 25px;" onclick="editarRol('supervisor')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Permisos rápidos -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-check-circle me-2" style="color: var(--primary);"></i>Permisos Generales
                </h3>
                
                <div style="margin-bottom: 15px;">
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Acceso a ventas</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Acceso a inventario</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Acceso a reportes</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox"> <span style="font-size: 0.8rem;">Acceso a configuración</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox"> <span style="font-size: 0.8rem;">Gestión de usuarios</span>
                    </label>
                </div>
                
                <div class="info-box" style="margin-top: 15px;">
                    <i class="fas fa-info-circle me-2"></i>
                    <span style="font-size: 0.75rem;">Los cambios en permisos afectan a todos los usuarios con ese rol</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TAB BACKUP ===== -->
    <div id="tab-backup" class="tab-content-config" style="display: none;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <!-- Copias de seguridad -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-database me-2" style="color: var(--primary);"></i>Copias de Seguridad
                </h3>
                
                <div style="margin-bottom: 20px;">
                    <button class="btn-add-user" style="width: 100%;" onclick="crearBackup()">
                        <i class="fas fa-plus-circle me-2"></i>Crear Nueva Copia de Seguridad
                    </button>
                </div>
                
                <h4 style="font-size: 0.8rem; margin: 10px 0;">Copias Recientes</h4>
                
                <div class="table-responsive">
                    <table class="users-table" style="font-size: 0.7rem;">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tamaño</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>16/02/2026 10:30</td>
                                <td>245 MB</td>
                                <td class="text-center">
                                    <button class="btn-action btn-view" style="width: 20px; height: 20px;" onclick="descargarBackup()">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn-action btn-delete" style="width: 20px; height: 20px;" onclick="restaurarBackup()">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>15/02/2026 10:30</td>
                                <td>242 MB</td>
                                <td class="text-center">
                                    <button class="btn-action btn-view" style="width: 20px; height: 20px;" onclick="descargarBackup()">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn-action btn-delete" style="width: 20px; height: 20px;" onclick="restaurarBackup()">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>14/02/2026 10:30</td>
                                <td>241 MB</td>
                                <td class="text-center">
                                    <button class="btn-action btn-view" style="width: 20px; height: 20px;" onclick="descargarBackup()">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button class="btn-action btn-delete" style="width: 20px; height: 20px;" onclick="restaurarBackup()">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Programación de backups -->
            <div class="table-container card-container" style="padding: 20px;">
                <h3 style="font-size: 0.9rem; margin: 0 0 15px 0;">
                    <i class="fas fa-clock me-2" style="color: var(--primary);"></i>Programación Automática
                </h3>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Frecuencia</label>
                    <select class="form-control" style="font-size: 0.8rem;">
                        <option>Diario</option>
                        <option selected>Semanal</option>
                        <option>Mensual</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Hora</label>
                    <input type="time" class="form-control" value="23:00" style="font-size: 0.8rem;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 0.8rem; font-weight: 600;">Máximo de copias a conservar</label>
                    <input type="number" class="form-control" value="10" style="font-size: 0.8rem;">
                </div>
                
                <div style="margin-top: 15px;">
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Incluir base de datos</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" checked> <span style="font-size: 0.8rem;">Incluir archivos subidos</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
let tabConfigActivo = 'general';

function cambiarTabConfig(event, tab) {
    event.preventDefault();
    
    // Actualizar clases de los tabs
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Ocultar todos los contenidos
    document.querySelectorAll('.tab-content-config').forEach(content => {
        content.style.display = 'none';
    });
    
    // Mostrar el tab seleccionado
    document.getElementById(`tab-${tab}`).style.display = 'block';
    tabConfigActivo = tab;
}

function guardarConfiguracion() {
    showToast('Guardando configuración...', 'info');
    setTimeout(() => {
        showToast('Configuración guardada exitosamente', 'success');
    }, 1500);
}

function resetearConfiguracion() {
    if (confirm('¿Restablecer la configuración a valores por defecto?')) {
        showToast('Configuración restablecida', 'warning');
    }
}

function agregarRol() {
    showToast('Formulario para nuevo rol', 'info');
}

function editarRol(rol) {
    showToast(`Editando rol: ${rol}`, 'info');
}

function crearBackup() {
    showToast('Creando copia de seguridad...', 'info');
    setTimeout(() => {
        showToast('Copia de seguridad creada exitosamente', 'success');
    }, 2000);
}

function descargarBackup() {
    showToast('Descargando copia de seguridad...', 'info');
}

function restaurarBackup() {
    if (confirm('¿Restaurar esta copia de seguridad? Se perderán los cambios posteriores.')) {
        showToast('Restaurando copia de seguridad...', 'info');
        setTimeout(() => {
            showToast('Sistema restaurado exitosamente', 'success');
        }, 3000);
    }
}

function showToast(message, type = 'info') {
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }

    const toastId = 'toast-' + Date.now();
    const bgColor = {
        'success': 'bg-success',
        'error': 'bg-danger',
        'warning': 'bg-warning',
        'info': 'bg-info'
    }[type] || 'bg-info';

    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgColor} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 2000 });
    toast.show();
    toastElement.addEventListener('hidden.bs.toast', function() { this.remove(); });
}

// Atajos de teclado
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        guardarConfiguracion();
    }
});
</script>

<style>
.tab-content-config {
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.nav-tabs .nav-link {
    font-size: 0.8rem;
    padding: 8px 12px;
    color: #7f8c8d;
    border: none;
    border-bottom: 2px solid transparent;
}

.nav-tabs .nav-link:hover {
    border-bottom-color: var(--primary-light);
    color: var(--primary);
}

.nav-tabs .nav-link.active {
    border-bottom-color: var(--primary);
    color: var(--primary);
    font-weight: 600;
}

.form-group {
    margin-bottom: 12px;
}

.form-control {
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    padding: 6px 10px;
}

.form-control:focus {
    border-color: var(--primary-light);
    outline: none;
    box-shadow: 0 0 0 2px rgba(52,152,219,0.1);
}

.info-box {
    background: #f8f9fa;
    border-left: 3px solid var(--primary);
    padding: 10px;
    font-size: 0.75rem;
}
</style>

<?php
include BASE_PATH . 'layout/footer.php';
?>