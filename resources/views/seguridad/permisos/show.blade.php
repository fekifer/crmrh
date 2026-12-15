
<div class="modal fade"
     id="MostrarPermisoModal"
     tabindex="-1"
     aria-labelledby="MostrarPermisoModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header p-4 pb-0 m-2">
                <h1 class="modal-title fs-5 fw-bold"
                    id="MostrarPermisoModalLabel">
                    Detalle del Permiso
                </h1>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>
            </div>

            <div class="modal-body pt-0 p-4">

                <div class="d-flex flex-column gap-3 p-2">

                    <div>
                        <label class="form-label">ID del Permiso</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $permiso->id }}"
                               readonly>
                    </div>

                    <div>
                        <label class="form-label">Nombre del Permiso</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $permiso->name }}"
                               readonly>
                    </div>

                    <div>
                        <label class="form-label">Tipo de Sesión</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $permiso->guard_name }}"
                               readonly>
                    </div>

                    <div>
                        <label class="form-label">Estado</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $permiso->status == 1 ? 'Activo' : 'Inactivo' }}"
                               readonly>
                    </div>

                    <div class="text-end">
                        <button type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal">
                            Cerrar
                        </button>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
