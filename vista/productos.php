<!-- inicio gabo -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="css/productos.css">
</head>
<body class="bg-light">

    <div id="pantalla-carga" class="pantalla-carga">
        <div class="text-center">
            <div class="spinner-border text-dark mb-3" role="status"></div>
            <p class="fw-bold text-uppercase small m-0">Cargando módulo de productos...</p>
        </div>
    </div>

    <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold text-uppercase fs-6">Sistema de Inventario · Productos</span>
            <div class="d-flex gap-2">
                <button type="button" id="btn-nav-catalogo" class="btn btn-light btn-sm fw-bold">Catálogo</button>
                <button type="button" id="btn-nav-registro" class="btn btn-outline-light btn-sm fw-bold">Registrar Producto</button>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        <div id="alerta-flotante" class="alert shadow-sm fw-semibold" role="alert" hidden></div>

        <section id="seccion-catalogo" class="seccion-modulo">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="fw-bold text-uppercase m-0 fs-6">Catálogo de Productos</h5>
                        <small id="estado-listado" class="text-muted">Listo</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" id="btn-actualizar" class="btn btn-outline-dark btn-sm fw-bold">Actualizar lista</button>
                        <button type="button" id="btn-ir-registro" class="btn btn-dark btn-sm fw-bold">+ Nuevo Producto</button>
                    </div>
                </div>

                <div class="card-body">
                    <div id="esqueleto-listado" class="py-2">
                        <div class="fila-esqueleto mb-3"></div>
                        <div class="fila-esqueleto mb-3"></div>
                        <div class="fila-esqueleto mb-3"></div>
                        <div class="fila-esqueleto mb-3"></div>
                        <div class="fila-esqueleto"></div>
                    </div>

                    <div id="contenedor-tabla" class="table-responsive" hidden>
                        <table id="tablaProductos" class="table table-hover align-middle w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Imagen</th>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <section id="seccion-registro" class="seccion-modulo" hidden>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-uppercase m-0 fs-6">Registrar Nuevo Producto</h5>
                            <button type="button" id="btn-volver-catalogo" class="btn btn-outline-secondary btn-sm fw-bold">Volver al catálogo</button>
                        </div>
                        <div class="card-body p-4">
                            <form id="formProducto" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="codigo" class="form-label small fw-bold">CÓDIGO</label>
                                        <input type="text" class="form-control" id="codigo" name="codigo" maxlength="20" placeholder="PRD-001" required>
                                    </div>
                                    <div class="col-md-8">
                                        <label for="nombre" class="form-label small fw-bold">NOMBRE DEL PRODUCTO</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" placeholder="Teclado Mecánico RGB" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="categoria" class="form-label small fw-bold">CATEGORÍA</label>
                                        <select class="form-select" id="categoria" name="categoria" required>
                                            <option value="" selected disabled>Seleccione...</option>
                                            <option value="Electrónica">Electrónica</option>
                                            <option value="Periféricos">Periféricos</option>
                                            <option value="Audio">Audio</option>
                                            <option value="Accesorios">Accesorios</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="precio" class="form-label small fw-bold">PRECIO ($)</label>
                                        <input type="number" step="0.01" min="0.01" class="form-control" id="precio" name="precio" placeholder="25.00" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="stock" class="form-label small fw-bold">STOCK</label>
                                        <input type="number" min="0" class="form-control" id="stock" name="stock" placeholder="10" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="imagen" class="form-label small fw-bold">IMAGEN DEL PRODUCTO (JPG, PNG, WebP · Máx 4 MB)</label>
                                        <input type="file" class="form-control" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp" required>
                                    </div>
                                </div>

                                <div id="caja-vista-previa" class="caja-vista-previa mt-3 p-3 border rounded bg-light" hidden>
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img id="img-vista-previa" src="" alt="Vista previa" class="miniatura-previa rounded border">
                                            <div>
                                                <p id="nombre-archivo-previa" class="fw-bold mb-1 small"></p>
                                                <span id="peso-archivo-previa" class="badge bg-dark"></span>
                                            </div>
                                        </div>
                                        <button type="button" id="btn-quitar-imagen" class="btn btn-outline-danger btn-sm fw-bold">Quitar imagen</button>
                                    </div>
                                </div>

                                <div id="contenedor-progreso" class="mt-3" hidden>
                                    <div class="progress" style="height: 18px;">
                                        <div id="barra-progreso" class="progress-bar progress-bar-striped progress-bar-animated bg-dark" style="width: 0%;">0%</div>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-end gap-2">
                                    <button type="reset" id="btn-limpiar-form" class="btn btn-outline-secondary fw-bold">Limpiar</button>
                                    <button type="submit" id="btn-guardar-producto" class="btn btn-dark fw-bold px-4">Guardar Producto</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="modalDetalleProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white py-2">
                    <h5 class="modal-title fs-6 fw-bold text-uppercase">Detalle del Producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div class="marco-zoom-modal mb-3 rounded border bg-light p-2">
                        <img id="detalle-imagen" src="" alt="Producto" class="imagen-modal-zoom img-fluid rounded">
                    </div>
                    <h5 id="detalle-nombre" class="fw-bold mb-1"></h5>
                    <p class="text-muted small mb-3">Código: <span id="detalle-codigo" class="fw-bold text-dark"></span> · Categoría: <span id="detalle-categoria" class="fw-bold text-dark"></span></p>
                    <div class="d-flex justify-content-center gap-4 border-top pt-3">
                        <div>
                            <small class="text-muted d-block">PRECIO</small>
                            <span id="detalle-precio" class="fw-bold fs-5 text-success"></span>
                        </div>
                        <div>
                            <small class="text-muted d-block">DISPONIBLE</small>
                            <span id="detalle-stock" class="fw-bold fs-5"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap5.min.js"></script>
    <script src="js/productos.js"></script>
</body>
</html>
<!-- fin gabo -->