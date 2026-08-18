<?php
class Ahorro {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM ahorros WHERE id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $nombre_caja, $meta, $fecha_limite) {
        $sql = "INSERT INTO ahorros (id_familia, nombre_caja, meta, monto_actual, fecha_limite) VALUES (?,?,?,0,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $nombre_caja, $meta, $fecha_limite]);
    }

    public function update($id, $nombre_caja, $meta, $fecha_limite, $id_familia) {
        $sql = "UPDATE ahorros SET nombre_caja=?, meta=?, fecha_limite=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre_caja, $meta, $fecha_limite, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM ahorros WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM ahorros WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function agregarDinero($id, $monto, $id_familia) {
        $sql = "UPDATE ahorros SET monto_actual = monto_actual + ? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$monto, $id, $id_familia]);
    }

    public function retirarDinero($id, $monto, $id_familia) {
        $sql = "UPDATE ahorros SET monto_actual = monto_actual - ? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$monto, $id, $id_familia]);
    }
}
?>