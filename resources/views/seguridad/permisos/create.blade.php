<div class="modal fade" id="AgregarPermisoModal" tabindex="-1" aria-labelledby="addPermisoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header p-4 pb-0 m-2">
                <h1 class="modal-title fs-5 fw-bold" id="addPermisoModalLabel">
                    Agregar Permiso
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" id="addPermiso-btnClose" aria-label="Cerrar">
                </button>
            </div>
            <div class="modal-body pt-0 p-4">
                <form id="permisos-form" action="{{ route('seguridad.permisos.store') }}" method="POST" autocomplete="off" class="needs-validation p-2">
                    @csrf
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <label for="name" class="form-label"> Nombre del Permiso </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Ingrese el nombre del permiso" maxlength="255" required>
                            <div class="invalid-feedback">
                                @error('name')
                                    {{ $message }}
                                @else
                                    Ingrese el nombre del permiso.
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="guard_name" class="form-label"> Tipo de Sesión </label>
                            <select class="form-control table-bordered" name="guard_name" id="guard_name">
                                    <option value="0">Seleccione</option>
                                    @foreach ($tipoSesiones as $tipo)
                                        <option value="{{ $tipo->TIPO_SESION }}"
                                            {{ old('TIPO_SESION') == $tipo->TIPO_SESION ? 'selected' : '' }}>
                                            {{ $tipo->TIPO_SESION }}
                                        </option>
                                    @endforeach
                                </select>
                            <div class="invalid-feedback">
                                @error('guard_name')
                                    {{ $message }}
                                @else
                                    Seleccione el tipo de sesión.
                                @enderror
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal"> Cancelar </button>
                            <button type="submit" class="btn btn-secondary" id="addNewPermiso"> <i class="ri-save-line me-1"></i> Guardar Permiso </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
