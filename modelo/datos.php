<?php
// inicio franchesco
class datos {
    private $host = "localhost";
    private $db = "electiva_productos";
    private $user = "root";
    private $pass = "";

    public function conecta() {
        $pdo = new PDO(
            "mysql:host=" . $this->host . ";dbname=" . $this->db . ";charset=utf8mb4",
            $this->user,
            $this->pass
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }
}
// fin franchesco