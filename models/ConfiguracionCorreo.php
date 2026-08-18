<?php
// models/ConfiguracionCorreo.php
class ConfiguracionCorreo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getConfig() {
        $stmt = $this->db->prepare("SELECT * FROM configuracion_correo WHERE id = 1");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateConfig($data) {
        $stmt = $this->db->prepare("UPDATE configuracion_correo SET 
            smtp_host = ?, smtp_port = ?, smtp_user = ?, smtp_password = ?, 
            smtp_encryption = ?, email_from = ?, nombre_from = ? WHERE id = 1");
        return $stmt->execute([
            $data['smtp_host'], $data['smtp_port'], $data['smtp_user'], 
            $data['smtp_password'], $data['smtp_encryption'], 
            $data['email_from'], $data['nombre_from']
        ]);
    }
}
?>