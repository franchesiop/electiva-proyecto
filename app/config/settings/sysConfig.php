<?php
declare(strict_types=1);

namespace Electiva\config\settings;

class sysConfig
{
    protected const RAIZ = __DIR__ . '/../../..';
    protected const RUTA_INICIAL = 'inventario';
    protected const CONTROLADORES = [
        'inventario' => self::RAIZ . '/app/controladores/inventarioControlador.php',
        'catalogo' => self::RAIZ . '/app/controladores/catalogoControlador.php',
    ];
    protected const DIRECTORIO_VISTAS = self::RAIZ . '/vistas';
    protected const DIRECTORIO_ARCHIVOS = self::RAIZ . '/assets/uploads';
    protected const SERVIDOR = '127.0.0.1';
    protected const PUERTO = 3306;
    protected const BASE_DATOS = 'electiva_productos';
    protected const USUARIO = 'root';
    protected const CLAVE = '';

    public function existController(): void
    {
        if (!is_file(self::RAIZ . '/app/frontController.php')) {
            http_response_code(500);
            exit('Error: no se encontró el frontController.');
        }
    }
}
