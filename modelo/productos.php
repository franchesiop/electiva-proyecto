<?php
// inicio franchesco
require_once('modelo/datos.php');

class productos extends datos {
    private $id;
    private $codigo;
    private $nombre;
    private $categoria;
    private $precio;
    private $stock;

    private const TAMANO_MAXIMO = 4 * 1024 * 1024;
    private const FORMATOS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    public function set_id($v) { $this->id = (int) $v; }
    public function set_codigo($v) { $this->codigo = trim($v); }
    public function set_nombre($v) { $this->nombre = trim($v); }
    public function set_categoria($v) { $this->categoria = trim($v); }
    public function set_precio($v) { $this->precio = (float) $v; }
    public function set_stock($v) { $this->stock = (int) $v; }

    public function incluir(array $archivo) {
        if ($this->codigo === '' || $this->nombre === '' || $this->categoria === '' || $this->precio <= 0 || $this->stock < 0) {
            return ['resultado' => 'error', 'mensaje' => 'Completa todos los campos correctamente.'];
        }

        if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['resultado' => 'error', 'mensaje' => 'Selecciona una imagen válida para el producto.'];
        }

        if (($archivo['size'] ?? 0) <= 0 || $archivo['size'] > self::TAMANO_MAXIMO) {
            return ['resultado' => 'error', 'mensaje' => 'La imagen supera el límite de 4 MB.'];
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
        if (!isset(self::FORMATOS[$mime])) {
            return ['resultado' => 'error', 'mensaje' => 'Formato no permitido. Usa JPG, PNG o WebP.'];
        }

        if ($this->existeCodigo($this->codigo)) {
            return ['resultado' => 'error', 'mensaje' => 'Ya existe un producto activo con ese código.'];
        }

        $nombreArchivo = bin2hex(om_byterands(12)) . '.' . self::FORMATOS[$mime];
        $rutaDestino = 'uploads/' . $nombreArchivo;

        if (!is_uploaded_file($archivo['tmp_name']) || !move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            return ['resultado' => 'error', 'mensaje' => 'No se pudo guardar la imagen en el servidor.'];
        }

        try {
            $co = $this->conecta();
            $sql = "INSERT INTO productos (codigo, nombre, categoria, precio, stock, imagen)
                    VALUES (:codigo, :nombre, :categoria, :precio, :stock, :imagen)";
            $stmt = $co->prepare($sql);
            $stmt->bindParam(':codigo', $this->codigo);
            $stmt->bindParam(':nombre', $this->nombre);
            $stmt->bindParam(':categoria', $this->categoria);
            $stmt->bindParam(':precio', $this->precio);
            $stmt->bindParam(':stock', $this->stock, PDO::PARAM_INT);
            $stmt->bindParam(':imagen', $nombreArchivo);
            $stmt->execute();

            return ['resultado' => 'incluir', 'mensaje' => 'Producto registrado correctamente.'];
        } catch (Exception $e) {
            if (is_file($rutaDestino)) {
                unlink($rutaDestino);
            }
            return ['resultado' => 'error', 'mensaje' => 'Error al registrar el producto.'];
        }
    }

    public function consultar() {
        try {
            $co = $this->conecta();
            $stmt = $co->query("SELECT id, codigo, nombre, categoria, precio, stock, imagen, creado_en FROM productos WHERE estado = 1 ORDER BY id DESC");
            return ['resultado' => 'consultar', 'datos' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
        } catch (Exception $e) {
            return ['resultado' => 'error', 'mensaje' => 'No se pudo consultar el catálogo.'];
        }
    }

    public function consultarUno() {
        try {
            $co = $this->conecta();
            $stmt = $co->prepare("SELECT id, codigo, nombre, categoria, precio, stock, imagen, creado_en FROM productos WHERE id = :id AND estado = 1");
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->execute();
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$producto) {
                return ['resultado' => 'error', 'mensaje' => 'Producto no encontrado.'];
            }

            return ['resultado' => 'detalle', 'producto' => $producto];
        } catch (Exception $e) {
            return ['resultado' => 'error', 'mensaje' => 'Error al obtener el detalle.'];
        }
    }

    public function eliminar() {
        try {
            $co = $this->conecta();
            $stmt = $co->prepare("UPDATE productos SET estado = 0 WHERE id = :id AND estado = 1");
            $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                return ['resultado' => 'error', 'mensaje' => 'El producto no existe o ya fue eliminado.'];
            }

            return ['resultado' => 'eliminar', 'mensaje' => 'Producto eliminado del catálogo.'];
        } catch (Exception $e) {
            return ['resultado' => 'error', 'mensaje' => 'No se pudo eliminar el producto.'];
        }
    }

    private function existeCodigo(string $codigo): bool {
        $co = $this->conecta();
        $stmt = $co->prepare("SELECT id FROM productos WHERE codigo = :codigo AND estado = 1");
        $stmt->bindParam(':codigo', $codigo);
        $stmt->execute();
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
// fin franchesco