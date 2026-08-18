<?php
class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($id_familia, $nombre, $email, $password, $rol = 'miembro') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (id_familia, nombre, email, password_hash, rol) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $nombre, $email, $hash, $rol]);
    }

    public function findByEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPreferenciaModoOscuro($id_usuario) {
        $sql = "SELECT modo_oscuro FROM preferencias_usuario WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? (bool)$res['modo_oscuro'] : false;
    }

    public function setPreferenciaModoOscuro($id_usuario, $modo_oscuro) {
        $sql = "INSERT INTO preferencias_usuario (id_usuario, modo_oscuro) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE modo_oscuro = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_usuario, $modo_oscuro, $modo_oscuro]);
    }

   public function actualizarPassword($id, $nueva_password) {
        $hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password_hash = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$hash, $id]);
    }
}
?>