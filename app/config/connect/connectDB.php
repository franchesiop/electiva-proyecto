<?php
declare(strict_types=1);

namespace Electiva\config\connect;

use Electiva\config\settings\sysConfig;
use PDO;

class connectDB extends sysConfig
{
    private static ?PDO $conexion = null;

    protected function activarDB(): PDO
    {
        if (self::$conexion === null) {
            $dsn = 'mysql:host=' . self::SERVIDOR . ';port=' . self::PUERTO;
            $dsn .= ';dbname=' . self::BASE_DATOS . ';charset=utf8mb4';

            self::$conexion = new PDO($dsn, self::USUARIO, self::CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$conexion;
    }
}