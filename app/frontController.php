<?php
declare(strict_types=1);

namespace Electiva;

use Electiva\config\settings\sysConfig;

final class frontController extends sysConfig
{
    public function __construct()
    {
        $ruta = $_GET['url'] ?? self::RUTA_INICIAL;
        $controlador = is_string($ruta) ? (self::CONTROLADORES[$ruta] ?? null) : null;

        if ($controlador === null || !is_file($controlador)) {
            http_response_code(404);
            $titulo = 'Página no encontrada';
            $vista = self::DIRECTORIO_VISTAS . '/404Vista.php';
            require self::DIRECTORIO_VISTAS . '/plantilla/layout.php';
            return;
        }

        require $controlador;
    }
}
