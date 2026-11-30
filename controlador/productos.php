<?php
// inicio franchesco
require_once('modelo/productos.php');

$producto = new productos();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $accion = $_POST['accion'] ?? '';

    switch ($accion) {
        case 'consultar':
            echo json_encode($producto->consultar());
            break;

        case 'incluir':
            $producto->set_codigo($_POST['codigo'] ?? '');
            $producto->set_nombre($_POST['nombre'] ?? '');
            $producto->set_categoria($_POST['categoria'] ?? '');
            $producto->set_precio($_POST['precio'] ?? 0);
            $producto->set_stock($_POST['stock'] ?? 0);
            echo json_encode($producto->incluir($_FILES['imagen'] ?? []));
            break;

        case 'detalle':
            $producto->set_id($_POST['id'] ?? 0);
            echo json_encode($producto->consultarUno());
            break;

        case 'eliminar':
            $producto->set_id($_POST['id'] ?? 0);
            echo json_encode($producto->eliminar());
            break;

        default:
            echo json_encode(['resultado' => 'error', 'mensaje' => 'Acción no válida.']);
            break;
    }
    exit;
}

require_once('vista/productos.php');
// fin franchesco