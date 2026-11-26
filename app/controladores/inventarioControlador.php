<?php
if (isset($_POST['ajax']) && ($_POST['accion'] ?? '') === 'listar') {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['productos' => []]);
    exit;
}

$titulo = 'Inventario de Productos';
$paginaActiva = 'inventario';
$vista = __DIR__ . '/../../vistas/inventarioVista.php';
require __DIR__ . '/../../vistas/plantilla/layout.php';
