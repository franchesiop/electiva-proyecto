<?php

namespace Electiva\helpers;

trait fileTrait {
    private function loadImg(string $origen, string $ruta): bool {
        $datos = @getimagesize($origen);
        if (!$datos || $datos[0] < 1 || $datos[1] < 1 || $datos[0] * $datos[1] > 16_000_000) {
            return false;
        }

        switch ($datos[2]) {
            case IMAGETYPE_JPEG:
                $imagen = @imagecreatefromjpeg($origen);
                break;
            case IMAGETYPE_PNG:
                $imagen = @imagecreatefrompng($origen);
                break;
            case IMAGETYPE_WEBP:
                $imagen = @imagecreatefromwebp($origen);
                break;
            default:
                return false;
        }

        if (!$imagen) {
            return false;
        }
        if (!imageistruecolor($imagen)) {
            imagepalettetotruecolor($imagen);
        }
        imagealphablending($imagen, false);
        imagesavealpha($imagen, true);
        $guardado = @imagepng($imagen, $ruta);
        imagedestroy($imagen);

        if (!$guardado || !is_file($ruta) || filesize($ruta) === 0) {
            if (is_file($ruta)) {
                $this->deleteImagen($ruta);
            }
            return false;
        }

        return true;
    }

    private function deleteImagen(string $ruta): bool {
        return unlink($ruta);
    }
}
