<?php
// inicio franchesco
$pagina = $_GET['pagina'] ?? 'productos';
$archivo = 'controlador/' . basename($pagina) . '.php';

if (is_file($archivo)) {
    require_once($archivo);
} else {
    require_once('controlador/productos.php');
}
// fin franchesco