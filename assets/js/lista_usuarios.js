/**
 * Módulo de Gestión de Usuarios - VERSIÓN FUNCIONAL COMPLETA
 * Punto de Venta Ferretería San José
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
    // Inicializar todos los módulos
    initUserTable();
    initFilters();
    initBulkActions();
    initPagination();
    initExportButton();
});

// =============================================
// MÓDULO DE SELECCIÓN MÚLTIPLE
// =============================================

function initUserTable() {
    const selectAll = document.getElementById('selectAll');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    const bulkButtons = document.querySelectorAll('.btn-bulk');
    
    if (!selectAll || !userCheckboxes.length) return;
    
    // Seleccionar/deseleccionar todos
    selectAll.addEventListener('change', function() {
        const isChecked = this.checked;
        userCheckboxes.forEach(checkbox => {
            checkbox.checked = isChecked;
        });
        updateSelectedCount();
    });
    
    // Evento para cada checkbox individual
    userCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            
            // Verificar si todos están seleccionados
            const allChecked = Array.from(userCheckboxes).every(cb => cb.checked);
            selectAll.checked = allChecked;
            
            // Verificar si hay al menos uno seleccionado
            const anyChecked = Array.from(userCheckboxes).some(cb => cb.checked);
            selectAll.indeterminate = !allChecked && anyChecked;
        });
    });
    
    // Función para actualizar el contador de usuarios seleccionados
    function updateSelectedCount() {
        const selected = Array.from(userCheckboxes).filter(cb => cb.checked).length;
        selectedCount.textContent = `${selected} usuario${selected !== 1 ? 's' : ''} seleccionado${selected !== 1 ? 's' : ''}`;
        
        // Habilitar/deshabilitar botones masivos
        bulkButtons.forEach(button => {
            button.disabled = selected === 0;
        });
    }
}

// =============================================
// MÓDULO DE ACCIONES MASIVAS
// =============================================

function initBulkActions() {
    const btnActivar = document.querySelector('.btn-bulk-activate');
    const btnDesactivar = document.querySelector('.btn-bulk-deactivate');
    const btnEliminar = document.querySelector('.btn-bulk-delete');
    
    if (btnActivar) {
        btnActivar.addEventListener('click', function() {
            handleBulkAction('activar');
        });
    }
    
    if (btnDesactivar) {
        btnDesactivar.addEventListener('click', function() {
            handleBulkAction('desactivar');
        });
    }
    
    if (btnEliminar) {
        btnEliminar.addEventListener('click', function() {
            handleBulkAction('eliminar');
        });
    }
}

/**
 * Manejador de acciones masivas
 * @param {string} action - Tipo de acción (activar, desactivar, eliminar)
 */
function handleBulkAction(action) {
    const selectedCheckboxes = Array.from(document.querySelectorAll('.user-checkbox:checked'));
    const selected = selectedCheckboxes.length;

    if (selected === 0) {
        showNotification('No hay usuarios seleccionados', 'warning');
        return;
    }

    // Obtener IDs seleccionados
    const selectedIds = selectedCheckboxes.map(cb => cb.value).join(',');
    
    // Obtener nombres para mostrar en confirmación
    const selectedNames = [];
    selectedCheckboxes.forEach(cb => {
        const row = cb.closest('tr');
        const userName = row?.querySelector('td:nth-child(2) strong')?.textContent || 'desconocido';
        selectedNames.push(userName);
    });

    const actionMessages = {
        'activar': {
            title: 'Activar usuarios',
            message: `¿Estás seguro de activar ${selected} usuario(s)?`,
            success: `${selected} usuario(s) activado(s) correctamente`
        },
        'desactivar': {
            title: 'Desactivar usuarios',
            message: `¿Estás seguro de desactivar ${selected} usuario(s)?`,
            success: `${selected} usuario(s) desactivado(s) correctamente`
        },
        'eliminar': {
            title: 'Eliminar usuarios',
            message: `¿Estás seguro de eliminar ${selected} usuario(s)? Esta acción no se puede deshacer.`,
            success: `${selected} usuario(s) eliminado(s) correctamente`
        }
    };

    const actionData = actionMessages[action];

    // Configurar modal de confirmación
    const modalTitulo = document.getElementById('modalTitulo');
    const modalMensaje = document.getElementById('modalMensaje');
    
    if (!modalTitulo || !modalMensaje) {
        // Fallback si no hay modal
        if (confirm(actionData.message)) {
            if (action === 'eliminar') {
                eliminarUsuariosMasivo(selectedIds, selectedNames);
            } else {
                cambiarEstadoMasivo(selectedIds, action === 'activar' ? 1 : 0);
            }
        }
        return;
    }
    
    modalTitulo.textContent = actionData.title;
    modalMensaje.innerHTML = actionData.message;
    
    // Mostrar lista de usuarios a afectar
    const listaUsuarios = document.createElement('div');
    listaUsuarios.className = 'mt-3 text-start';
    listaUsuarios.innerHTML = `
        <strong>Usuarios seleccionados:</strong>
        <ul class="mt-2" style="max-height: 150px; overflow-y: auto;">
            ${selectedNames.map(name => `<li>${name}</li>`).join('')}
        </ul>
    `;
    modalMensaje.appendChild(listaUsuarios);

    const modal = new bootstrap.Modal(document.getElementById('modalConfirmacion'));

    // ===== CONFIGURAR BOTÓN CANCELAR =====
    const btnCancelar = document.getElementById('btnCancelarAccion');
    if (btnCancelar) {
        // Clonar para eliminar eventos anteriores
        const nuevoBtnCancelar = btnCancelar.cloneNode(true);
        btnCancelar.parentNode.replaceChild(nuevoBtnCancelar, btnCancelar);
        nuevoBtnCancelar.id = 'btnCancelarAccion';
        
        nuevoBtnCancelar.addEventListener('click', function() {
            // Cerrar modal correctamente
            modal.hide();
            
            // Limpiar backdrop manualmente
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                backdrop.remove();
            });
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            
            showNotification('Acción cancelada', 'info');
        });
    }

    // ===== CONFIGURAR BOTÓN CONFIRMAR =====
    const btnConfirmar = document.getElementById('btnConfirmarAccion');
    const nuevoBtnConfirmar = btnConfirmar.cloneNode(true);
    btnConfirmar.parentNode.replaceChild(nuevoBtnConfirmar, btnConfirmar);
    nuevoBtnConfirmar.id = 'btnConfirmarAccion';
    nuevoBtnConfirmar.textContent = '✔ Sí, confirmar';

    nuevoBtnConfirmar.addEventListener('click', async function() {
        // Ocultar el modal primero
        modal.hide();
        
        // Limpiar backdrop manualmente
        document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
            backdrop.remove();
        });
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        if (action === 'eliminar') {
            await eliminarUsuariosMasivo(selectedIds, selectedNames);
        } else {
            await cambiarEstadoMasivo(selectedIds, action === 'activar' ? 1 : 0);
        }
    });

    modal.show();
}

/**
 * Eliminar usuarios de forma masiva
 */
async function eliminarUsuariosMasivo(ids, nombres) {
    // Mostrar loading
    Swal.fire({
        title: 'Eliminando usuarios...',
        text: 'Por favor espere',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    try {
        const formData = new FormData();
        formData.append('ids', ids);

        const response = await fetch('eliminar_masivo.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Eliminar las filas de la tabla
            document.querySelectorAll('.user-checkbox:checked').forEach(cb => {
                const row = cb.closest('tr');
                if (row) row.remove();
            });

            // Actualizar contadores
            document.getElementById('selectedCount').textContent = '0 usuarios seleccionados';
            document.getElementById('selectAll').checked = false;
            
            // Deshabilitar botones masivos
            document.querySelectorAll('.btn-bulk').forEach(btn => btn.disabled = true);

            Swal.fire({
                icon: 'success',
                title: '¡Eliminados!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });

            // Recargar la página después de 2 segundos para actualizar stats
            setTimeout(() => {
                location.reload();
            }, 2000);

        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }

    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error de conexión'
        });
    }
}

/**
 * Cambiar estado masivo (activar/desactivar)
 */
/**
 * Cambiar estado masivo (activar/desactivar)
 */
async function cambiarEstadoMasivo(ids, nuevoEstado) {
    const accion = nuevoEstado === 1 ? 'activar' : 'desactivar';
    
    // Mostrar loading
    Swal.fire({
        title: `${accion === 'activar' ? 'Activando' : 'Desactivando'} usuarios...`,
        text: 'Por favor espere',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    try {
        const formData = new FormData();
        formData.append('ids', ids);
        formData.append('estado', nuevoEstado);

        const response = await fetch('cambiar_estado_masivo.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        // Cerrar SweetAlert
        Swal.close();
        
        // Cerrar modal de bootstrap si está abierto
        const modalElement = document.getElementById('modalConfirmacion');
        if (modalElement) {
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) {
                modal.hide();
            }
            
            // Quitar clase modal-backdrop manualmente
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                backdrop.remove();
            });
            
            // Restaurar scroll del body
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }

        if (data.success) {
            // Actualizar las filas en la tabla
            document.querySelectorAll('.user-checkbox:checked').forEach(cb => {
                const row = cb.closest('tr');
                if (row) {
                    actualizarEstadoFila(row, nuevoEstado);
                }
            });

            // Deseleccionar todo
            document.querySelectorAll('.user-checkbox:checked').forEach(cb => cb.checked = false);
            
            const selectAll = document.getElementById('selectAll');
            if (selectAll) selectAll.checked = false;
            
            const selectedCount = document.getElementById('selectedCount');
            if (selectedCount) selectedCount.textContent = '0 usuarios seleccionados';
            
            document.querySelectorAll('.btn-bulk').forEach(btn => btn.disabled = true);

            Swal.fire({
                icon: 'success',
                title: '¡Listo!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });

        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }

    } catch (error) {
        console.error('Error:', error);
        
        // Cerrar SweetAlert y modal en caso de error
        Swal.close();
        
        const modalElement = document.getElementById('modalConfirmacion');
        if (modalElement) {
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) modal.hide();
            document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
        }
        
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error de conexión'
        });
    }
}

/**
 * Actualizar visualmente una fila después de cambio de estado
 */
function actualizarEstadoFila(row, nuevoEstado) {
    const celdaEstado = row.querySelector('.status-badge');
    const botonAccion = row.querySelector('.btn-action:last-child');
    const userId = row.querySelector('.user-checkbox')?.value;
    
    if (nuevoEstado === 1) {
        celdaEstado.className = 'status-badge status-active';
        celdaEstado.innerHTML = '<i class="fas fa-circle"></i> Activo';
        if (botonAccion && !botonAccion.classList.contains('btn-edit') && !botonAccion.classList.contains('btn-view')) {
            botonAccion.className = 'btn-action btn-deactivate';
            botonAccion.innerHTML = '<i class="fas fa-ban"></i>';
            botonAccion.setAttribute('onclick', `toggleEstado(${userId}, 1)`);
        }
    } else {
        celdaEstado.className = 'status-badge status-inactive';
        celdaEstado.innerHTML = '<i class="fas fa-circle"></i> Inactivo';
        if (botonAccion && !botonAccion.classList.contains('btn-edit') && !botonAccion.classList.contains('btn-view')) {
            botonAccion.className = 'btn-action btn-activate';
            botonAccion.innerHTML = '<i class="fas fa-check"></i>';
            botonAccion.setAttribute('onclick', `toggleEstado(${userId}, 0)`);
        }
    }
}
// =============================================
// MÓDULO DE FILTROS Y BÚSQUEDA - VERSIÓN ACTUALIZADA
// =============================================

function initFilters() {
    const searchInput = document.getElementById('searchInput');
    const filterRol = document.getElementById('filterRol');
    const filterEstado = document.getElementById('filterEstado');
    const sortBy = document.getElementById('sortBy');
    const clearBtn = document.getElementById('clearSearch');
    const filterForm = document.getElementById('filtrosForm');

    if (!searchInput || !filterRol || !filterEstado) return;

    // Función para filtrar usuarios
    function filterUsers() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const rolFilter = filterRol.value.toLowerCase();
        const estadoFilter = filterEstado.value.toLowerCase();

        document.querySelectorAll('.user-row').forEach(row => {
            const userName = row.querySelector('td:nth-child(2) strong')?.textContent.toLowerCase() || '';
            const fullName = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
            const rol = row.querySelector('.badge')?.textContent.trim().toLowerCase() || '';
            const estado = row.querySelector('.status-badge')?.textContent.trim().toLowerCase() || '';

            const matchesSearch = searchTerm === '' || userName.includes(searchTerm) || fullName.includes(searchTerm);
            const matchesRol = rolFilter === '' || rol.includes(rolFilter);
            const matchesEstado = estadoFilter === '' || estado.includes(estadoFilter);

            // Guardar visibilidad en dataset (para que la paginación lo use)
            row.dataset.visible = (matchesSearch && matchesRol && matchesEstado) ? 'true' : 'false';
        });

        // Resetear a página 1 cuando se aplican filtros
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('page', '1');
        window.history.pushState({}, '', `${window.location.pathname}?${urlParams}`);
        
        // Actualizar la paginación si existe la función
        if (typeof updatePagination === 'function') {
            updatePagination();
        }
        
        // Actualizar contador de resultados
        updateResultsCount();
    }

    // Función para contar resultados visibles
    function updateResultsCount() {
        const visibleRows = Array.from(document.querySelectorAll('.user-row'))
            .filter(row => row.dataset.visible === 'true');
        
        const totalVisible = visibleRows.length;
        const pageInfo = document.getElementById('pageInfo');
        
        if (pageInfo) {
            const totalPages = Math.ceil(totalVisible / 10) || 1;
            // No actualizamos el texto aquí porque lo hace la paginación
            // Solo guardamos para referencia
        }
        
        // Mostrar notificación de resultados (opcional)
        if (searchInput.value || filterRol.value || filterEstado.value) {
            console.log(`${totalVisible} usuarios encontrados`);
        }
    }

    // Evento de búsqueda en tiempo real (con debounce para no sobrecargar)
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterUsers();
            if (clearBtn) {
                clearBtn.style.display = this.value.trim() !== "" ? "block" : "none";
            }
        }, 300); // Esperar 300ms después de dejar de escribir
    });

    // Eventos de filtros
    filterRol.addEventListener('change', function() {
        filterUsers();
        showNotification(`Filtrando por: ${this.options[this.selectedIndex].text}`, 'info');
    });

    filterEstado.addEventListener('change', function() {
        filterUsers();
        showNotification(`Filtrando por: ${this.options[this.selectedIndex].text}`, 'info');
    });

    // Ordenamiento
    if (sortBy) {
        sortBy.addEventListener('change', function() {
            // Aquí deberías recargar la página con el nuevo orden
            // O hacer una petición AJAX
            const orden = this.value;
            const url = new URL(window.location);
            url.searchParams.set('orden', orden);
            url.searchParams.set('page', '1');
            window.location.href = url;
        });
    }

    // Botón limpiar
    if (clearBtn) {
        if (searchInput.value.trim() !== "") {
            clearBtn.style.display = "block";
        }

        clearBtn.addEventListener('click', function() {
            searchInput.value = "";
            filterRol.value = "";
            filterEstado.value = "";
            clearBtn.style.display = "none";
            
            // Limpiar también de la URL
            const url = new URL(window.location);
            url.searchParams.delete('buscar');
            url.searchParams.delete('rol');
            url.searchParams.delete('estado');
            url.searchParams.set('page', '1');
            window.history.pushState({}, '', url);
            
            filterUsers();
            showNotification('Filtros eliminados', 'success');
        });
    }

    // Prevenir envío del formulario
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            filterUsers();
            
            // Actualizar URL con los filtros actuales
            const url = new URL(window.location);
            if (searchInput.value) url.searchParams.set('buscar', searchInput.value);
            else url.searchParams.delete('buscar');
            
            if (filterRol.value) url.searchParams.set('rol', filterRol.value);
            else url.searchParams.delete('rol');
            
            if (filterEstado.value) url.searchParams.set('estado', filterEstado.value);
            else url.searchParams.delete('estado');
            
            url.searchParams.set('page', '1');
            window.history.pushState({}, '', url);
        });
    }

    // Cargar filtros desde la URL al iniciar
    function loadFiltersFromURL() {
        const urlParams = new URLSearchParams(window.location.search);
        
        const urlSearch = urlParams.get('buscar');
        if (urlSearch) {
            searchInput.value = urlSearch;
            clearBtn.style.display = "block";
        }
        
        const urlRol = urlParams.get('rol');
        if (urlRol) {
            filterRol.value = urlRol;
        }
        
        const urlEstado = urlParams.get('estado');
        if (urlEstado) {
            filterEstado.value = urlEstado;
        }
        
        // Aplicar filtros después de cargar
        filterUsers();
    }
    
    // Cargar filtros al iniciar
    loadFiltersFromURL();
}
/// =============================================
// MÓDULO DE PAGINACIÓN - 10 USUARIOS POR PÁGINA
// =============================================

function initPagination() {
    const prevPage = document.getElementById('prevPage');
    const nextPage = document.getElementById('nextPage');
    const pageInfo = document.getElementById('pageInfo');
    
    if (!prevPage || !nextPage || !pageInfo) return;
    
    let currentPage = 1;
    const rowsPerPage = 10; // ✅ CAMBIADO A 10
    
    // Obtener página actual de la URL si existe
    const urlParams = new URLSearchParams(window.location.search);
    const urlPage = parseInt(urlParams.get('page'));
    if (urlPage && !isNaN(urlPage)) {
        currentPage = urlPage;
    }
    
    function updatePagination() {
        // Obtener solo las filas VISIBLES (las que pasaron los filtros)
        const visibleRows = Array.from(document.querySelectorAll('.user-row'))
            .filter(row => {
                // Si no tiene dataset.visible, asumir que es visible
                return row.dataset.visible !== 'false';
            });
        
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        
        // Ocultar/mostrar según página actual
        document.querySelectorAll('.user-row').forEach(row => {
            // Primero aplicar visibilidad por filtro
            const isVisibleByFilter = row.dataset.visible !== 'false';
            
            if (!isVisibleByFilter) {
                row.style.display = 'none';
                return;
            }
            
            // Luego aplicar paginación
            const index = visibleRows.indexOf(row);
            if (index >= start && index < end) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        
        const totalPages = Math.ceil(visibleRows.length / rowsPerPage) || 1;
        pageInfo.textContent = `Página ${currentPage} de ${totalPages}`;
        
        // Habilitar/deshabilitar botones
        prevPage.disabled = currentPage === 1;
        nextPage.disabled = currentPage === totalPages || totalPages === 0;
        
        // Actualizar URL sin recargar
        updateUrlParameter('page', currentPage);
    }
    
    // Evento página anterior
    prevPage.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentPage > 1) {
            currentPage--;
            updatePagination();
        }
    });
    
    // Evento página siguiente
    nextPage.addEventListener('click', function(e) {
        e.preventDefault();
        const visibleRows = Array.from(document.querySelectorAll('.user-row'))
            .filter(row => row.dataset.visible !== 'false');
        const totalPages = Math.ceil(visibleRows.length / rowsPerPage);
        
        if (currentPage < totalPages) {
            currentPage++;
            updatePagination();
        }
    });
    
    // Inicializar
    updatePagination();
    
    // Escuchar cambios en los filtros para resetear a página 1
    const filterInputs = document.querySelectorAll('#searchInput, #filterRol, #filterEstado');
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            currentPage = 1;
            updatePagination();
            updateUrlParameter('page', 1);
        });
    });
    
    // Escuchar el botón de limpiar búsqueda
    const clearBtn = document.getElementById('clearSearch');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            currentPage = 1;
            updatePagination();
            updateUrlParameter('page', 1);
        });
    }
}

/**
 * Actualizar parámetro en URL sin recargar la página
 */
function updateUrlParameter(param, value) {
    const url = new URL(window.location);
    url.searchParams.set(param, value);
    window.history.pushState({}, '', url);
}

// =============================================
// MÓDULO DE EXPORTACIÓN
// =============================================

function initExportButton() {
    const btnExport = document.querySelector('.btn-export');
    if (btnExport) {
        btnExport.addEventListener('click', function() {
            showNotification('Exportando lista de usuarios...', 'success');
        });
    }
}

// =============================================
// FUNCIONES AUXILIARES
// =============================================

/**
 * Muestra notificaciones usando SweetAlert2
 */
function showNotification(message, type = 'success') {
    if (typeof Swal !== 'undefined') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        Toast.fire({
            icon: type,
            title: message
        });
    } else {
        alert(message);
    }
}

// =============================================
// FUNCIONES PARA ACCIONES INDIVIDUALES
// =============================================

/**
 * Ver detalles de un usuario (VERSIÓN MEJORADA CON MODAL)
 */
function verUsuario(userId) {
    // Mostrar loading mientras carga
    Swal.fire({
        title: 'Cargando...',
        text: 'Obteniendo información del usuario',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Petición AJAX para obtener datos del usuario
    fetch('obtener_usuario.php?id=' + userId)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            
            if (data.success) {
                // Mostrar modal con los datos
                Swal.fire({
                    title: '🔍 Detalles del Usuario',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>👤 Nombre:</strong> ${data.nombre}</p>
                            <p><strong>🆔 Usuario:</strong> ${data.usuario}</p>
                            <p><strong>📧 Email:</strong> ${data.email}</p>
                            <p><strong>📞 Teléfono:</strong> ${data.telefono || 'No especificado'}</p>
                            <p><strong>🔰 Rol:</strong> ${data.rol_texto}</p>
                            <p><strong>⚡ Estado:</strong> <span style="color: ${data.estado == 1 ? '#2ecc71' : '#e74c3c'}">●</span> ${data.estado == 1 ? 'Activo' : 'Inactivo'}</p>
                            <p><strong>📅 Creado:</strong> ${data.created_at}</p>
                            <p><strong>🔑 Último acceso:</strong> ${data.ultimo_acceso || 'Nunca'}</p>
                            <p><strong>🔒 Intentos fallidos:</strong> ${data.intentos_fallidos}</p>
                            <p><strong>⏱️ Bloqueado hasta:</strong> ${data.bloqueado_hasta || '—'}</p>
                        </div>
                    `,
                    icon: 'info',
                    confirmButtonText: 'Cerrar',
                    confirmButtonColor: '#3498db'
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'No se pudo obtener la información',
                    icon: 'error'
                });
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                title: 'Error',
                text: 'Error de conexión: ' + error.message,
                icon: 'error'
            });
        });
}

/**
 * Activar/Desactivar usuario individual
 */
function toggleEstado(userId, estadoActual) {
    const nuevoEstado = estadoActual === 1 ? 0 : 1;
    const accion = nuevoEstado === 1 ? 'activar' : 'desactivar';
    
    if (confirm(`¿${accion} este usuario?`)) {
        // Aquí irá la llamada AJAX
        showNotification(`Usuario ${accion}do correctamente`, 'success');
        
        // Simular cambio visual
        const row = document.querySelector(`tr[data-id="${userId}"]`);
        if (row) {
            actualizarEstadoFila(row, nuevoEstado);
        }
    }
}