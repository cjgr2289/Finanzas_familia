<?php
class ControlRecurrencia {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getUltimoMesGenerado($id_familia) {
        $sql = "SELECT ultimo_mes_generado FROM control_recurrencia WHERE id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? $res['ultimo_mes_generado'] : null;
    }

    public function setUltimoMesGenerado($id_familia, $fecha) {
        $sql = "INSERT INTO control_recurrencia (id_familia, ultimo_mes_generado) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE ultimo_mes_generado = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $fecha, $fecha]);
    }
}
?>