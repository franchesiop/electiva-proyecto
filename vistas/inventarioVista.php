<h1 class="h3 fw-bold mb-4"><?= htmlspecialchars($titulo ?? 'Inventario de Productos') ?></h1>

<div class="row g-4 align-items-start">
    <!-- form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3">Registrar producto</h2>
                <form id="formulario-producto" enctype="multipart/form-data" novalidate>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select class="form-select" id="categoria" name="categoria">
                                <option value="Electrónica">Electrónica</option>
                                <option value="Accesorios">Accesorios</option>
                                <option value="Hogar">Hogar</option>
                                <option value="Otros">Otros</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <label for="precio" class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="imagen-producto" class="form-label">Imagen</label>
                        <input class="form-control" type="file" id="imagen-producto" name="imagen" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <!-- preview -->
                    <div id="vista-previa" class="d-none mb-3 text-center">
                        <img id="imagen-vista-previa" src="" alt="Vista previa" class="img-fluid rounded border">
                        <small id="nombre-vista-previa" class="d-block text-body-secondary mt-1"></small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar producto</button>

                    <!-- barra de progreso ajax -->
                    <div id="contenedor-progreso" class="d-none mt-3">
                        <div class="progress">
                            <div id="barra-progreso" class="progress-bar" role="progressbar">0%</div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- tabla xd-->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Productos registrados</h2>
                    <button type="button" id="boton-actualizar" class="btn btn-outline-secondary btn-sm">Actualizar</button>
                </div>

                <div class="table-responsive">
                    <table id="tabla-productos" class="table table-striped table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal para editar o ver -->
<div class="modal fade" id="modal-producto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="form-editar-producto">
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit-nombre" name="nombre">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Categoría</label>
                            <input type="text" class="form-control" id="edit-categoria" name="categoria">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" class="form-control" id="edit-precio" name="precio">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>