
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // 1. INICIALIZAR GRID.JS
    // ==========================================

    const contenedor = document.getElementById('tabla-permisos');

    if (!contenedor) {
        console.error('No existe el contenedor tabla-permisos');
        return;
    }

    // Obtener registros enviados desde Eloquent
    const permisos = JSON.parse(contenedor.dataset.permisos || '[]');
    const rutaMostrar = contenedor.dataset.rutaMostrar;
    const rutaEditar = contenedor.dataset.rutaEditar;
    const rutaEliminar = contenedor.dataset.rutaEliminar;
    // Preparar los registros para Grid.js
    const registros = permisos.map(permiso => [
        permiso.id,
        permiso.name,
        permiso.id
    ]);

    // Limpiar contenedor de Grid.js
    contenedor.replaceChildren();

    // Crear Grid.js
    new gridjs.Grid({
        columns: [
            {
                name: 'ID',
                width: '100px'
            },
            {
                name: 'Permiso'
            },

            {
                name: 'Acciones',
                width: '150px',
                sort: false,

                formatter: (id) => {

                    // ==================================
                    // ENLACE EDITAR
                    // ==================================

                    const urlEditar = rutaEditar.replace('__ID__', encodeURIComponent(id));

                    const editar = document.createElement('a');

                    editar.href = urlEditar;
                    editar.className = 'bi bi-pencil-fill editar-permiso me-3';
                    editar.title = 'Editar permiso';
                    editar.setAttribute('aria-label', 'Editar permiso');


                    // ==========================================
                    // ENLACE MOSTRAR DETALLE
                    // ==========================================

                    const urlMostrar = rutaMostrar.replace('__ID__', encodeURIComponent(id));

                    const mostrar = document.createElement('a');

                    mostrar.href = urlMostrar;
                    mostrar.className = 'bi bi-eye-fill mostrar-permiso me-3';
                    mostrar.title = 'Ver detalle del permiso';
                    mostrar.setAttribute('aria-label', 'Ver detalle del permiso');


                    // ==================================
                    // ENLACE ELIMINAR
                    // ==================================

                    const urlEliminar = rutaEliminar.replace('__ID__', encodeURIComponent(id));

                    const eliminar = document.createElement('a');

                    eliminar.href = urlEliminar;
                    eliminar.className = 'bi bi-trash3-fill eliminar-permiso text-danger';
                    eliminar.dataset.id = String(id);
                    eliminar.title = 'Eliminar permiso';
                    eliminar.setAttribute('aria-label', 'Eliminar permiso');


                    // ==================================
                    // MOSTRAR AMBOS ENLACES
                    // ==================================

                    return gridjs.html(
                        mostrar.outerHTML + editar.outerHTML + eliminar.outerHTML
                    );
                }
            }
        ],

        data: registros,

        search: true,
        sort: true,

        pagination: {
            enabled: true,
            limit: 10
        },

        language: {
            search: {
                placeholder: 'Buscar permiso...'
            },
            pagination: {
                previous: 'Anterior',
                next: 'Siguiente'
            },
            noRecordsFound: 'No se encontraron registros'
        }

    }).render(contenedor);


    // ==========================================
    // 2. MODAL DE CREACIÓN
    // ==========================================

    const configuracion = document.getElementById('configuracionPermiso');

    if (configuracion?.dataset.abrirModal === '1') {

        const elemento = document.getElementById('AgregarPermisoModal');

        if (elemento) {
            bootstrap.Modal.getOrCreateInstance(elemento).show();
        }
    }

    // ==========================================
    // 3. MODAL DE EDICIÓN
    // ==========================================

    const contenedorEditar = document.getElementById(
        'contenedor-modal-editar'
    );

    contenedor.addEventListener('click', async function (evento) {

        const enlace = evento.target.closest('.editar-permiso');

        if (!enlace) return;

        // Evitar navegar a otra página
        evento.preventDefault();

        if (!contenedorEditar) {
            console.error('No existe contenedor-modal-editar');
            return;
        }

        try {

            // Ejecutar PermisosController@edit
            const respuesta = await fetch(enlace.href);

            if (!respuesta.ok) {
                throw new Error(`Error HTTP: ${respuesta.status}`);
            }

            // Recibir el HTML de edit.blade.php
            contenedorEditar.innerHTML = await respuesta.text();

            // Abrir modal Bootstrap
            const elemento = contenedorEditar.querySelector('#EditarPermisoModal');

            if (!elemento) {
                throw new Error('No se encontró EditarPermisoModal');
            }

            const modal = bootstrap.Modal.getOrCreateInstance(elemento);

            // Limpiar el modal cuando se cierre
            elemento.addEventListener('hidden.bs.modal', function () {
                modal.dispose();
                contenedorEditar.replaceChildren();
            }, { once: true });

            modal.show();

        } catch (error) {
            console.error('Error al cargar el formulario:', error);
            alert('No fue posible abrir el formulario de edición.');
        }

    });


    // ==========================================
    // 4. ELIMINAR ROL
    // ==========================================

    const formularioEliminar = document.getElementById(
        'formEliminarPermiso'
    );

    if (!formularioEliminar) {
        console.error('No existe el formulario formEliminarPermiso');
        return;
    }

    // Capturar clic en el icono Eliminar de Grid.js
    contenedor.addEventListener('click', async function (evento) {

        const enlace = evento.target.closest('.eliminar-permiso');

        if (!enlace) return;

        // Evitar la navegación GET de la etiqueta <a>
        evento.preventDefault();

        // Obtener el identificador del permiso
        const id = enlace.dataset.id;

        // Buscar el permiso seleccionado
        const permiso = permisos.find(
            registro => String(registro.id) === String(id)
        );

        if (!permiso) {
            console.error('No se encontró el permiso:', id);
            return;
        }

        // ==========================================
        // CONFIRMACIÓN CON SWEETALERT2
        // ==========================================

        const resultado = await Swal.fire({
            title: '¿Eliminar permiso?',
            text: `¿Estás seguro de eliminar el permiso "${permiso.name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            focusCancel: true
        });

        // Si el usuario cancela, no eliminar
        if (!resultado.isConfirmed) {
            return;
        }

        // ==========================================
        // EJECUTAR DESTROY()
        // ==========================================

        // Asignar la ruta de eliminación
        formularioEliminar.action = enlace.href;

        // Enviar formulario al Controller
        formularioEliminar.requestSubmit();
    });


    // ==========================================
    // 5. MOSTRAR DETALLE DEL ROL
    // ==========================================

    const contenedorMostrar = document.getElementById(
        'contenedor-modal-mostrar'
    );

    contenedor.addEventListener('click', async function (evento) {

        const enlace = evento.target.closest('.mostrar-permiso');

        if (!enlace) return;

        // Evitar navegación GET a otra página
        evento.preventDefault();

        if (!contenedorMostrar) {
            console.error('No existe contenedor-modal-mostrar');
            return;
        }

        try {
            // Ejecutar PermisosController@show
            const respuesta = await fetch(enlace.href, {
                method: 'GET',
                headers: {
                    'Accept': 'text/html'
                }
            });

            if (!respuesta.ok) {
                throw new Error(`Error HTTP: ${respuesta.status}`);
            }

            // Obtener HTML de show.blade.php
            contenedorMostrar.innerHTML = await respuesta.text();

            // Buscar modal de detalle
            const elemento = contenedorMostrar.querySelector(
                '#MostrarPermisoModal'
            );

            if (!elemento) {
                throw new Error('No se encontró MostrarPermisoModal');
            }

            // Inicializar y abrir modal
            const modal = bootstrap.Modal.getOrCreateInstance(
                elemento
            );

            elemento.addEventListener('hidden.bs.modal', function () {
                modal.dispose();
                contenedorMostrar.replaceChildren();
            }, { once: true });

            modal.show();

        } catch (error) {
            console.error('Error al consultar el permiso:', error);
            alert('No fue posible mostrar el detalle del permiso.');
        }

    });

});