<?php
class Recuperacion {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function crearToken($email) {
        $token = bin2hex(random_bytes(50));
        $creado = date('Y-m-d H:i:s');
        $sql = "INSERT INTO recuperacion_passwords (email, token, creado, usado) VALUES (?, ?, ?, 0)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email, $token, $creado]);
        return $token;
    }

    public function validarToken($token) {
        $sql = "SELECT * FROM recuperacion_passwords WHERE token = ? AND usado = 0 AND creado > DATE_SUB(NOW(), INTERVAL 30 MINUTE)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function marcarUsado($token) {
        $sql = "UPDATE recuperacion_passwords SET usado = 1 WHERE token = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$token]);
    }
}
?>