<!doctype html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo ?? 'Inventario') ?> · StoreMVC</title>
    <link rel="stylesheet" href="assets/lib/bootstrap.min.css">
    <link rel="stylesheet" href="assets/lib/dataTables.bootstrap5.min.css">
</head>
<body>

    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- sidebar -->
            <aside class="col-md-3 col-lg-2 bg-body-tertiary border-end p-3 d-flex flex-column">
                <a href="?url=inventario" class="fs-5 fw-bold text-decoration-none text-white pb-3 mb-3 border-bottom">
                    Store<span class="text-primary">MVC</span>
                </a>

                <ul class="nav nav-pills flex-column gap-1 mb-auto">
                    <li class="nav-item">
                        <a href="?url=inventario"
                           class="nav-link <?= ($paginaActiva ?? '') === 'inventario' ? 'active' : 'link-body-emphasis' ?>">
                            Inventario
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="?url=catalogo"
                           class="nav-link <?= ($paginaActiva ?? '') === 'catalogo' ? 'active' : 'link-body-emphasis' ?>">
                            Catálogo
                        </a>
                    </li>
                </ul>

                <small class="text-body-secondary pt-3 border-top">Electiva II · MVC</small>
            </aside>

            <!-- contenido principal -->
            <main class="col-md-9 col-lg-10 p-4">
                <?php require $vista; ?>
            </main>
        </div>
    </div>

    <script src="assets/lib/jquery-3.7.1.min.js"></script>
    <script src="assets/lib/bootstrap.bundle.min.js"></script>
    <script src="assets/lib/dataTables.min.js"></script>
    <script src="assets/lib/dataTables.bootstrap5.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>