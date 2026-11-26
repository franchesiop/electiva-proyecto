<?php
declare(strict_types=1);

namespace Electiva\helpers;

trait funciones
{
    private function e(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }

    private function responderJson(array $respuesta): void
    {
        http_response_code($respuesta['estado'] ?? 200);
        unset($respuesta['estado'], $respuesta['errorInfo']);
        if (isset($respuesta['error'])) {
            $respuesta['message'] = $respuesta['error'];
        }
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode($respuesta, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
