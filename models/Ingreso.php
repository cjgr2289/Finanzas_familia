<?php
class Ingreso {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM ingresos WHERE id_familia = ? ORDER BY fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $monto, $fecha, $tipo, $descripcion, $periodicidad, $recibido = 0) {
        $sql = "INSERT INTO ingresos (id_familia, monto, fecha, tipo, descripcion, periodicidad, recibido) VALUES (?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $monto, $fecha, $tipo, $descripcion, $periodicidad, $recibido]);
    }

    public function update($id, $monto, $fecha, $tipo, $descripcion, $periodicidad, $recibido, $id_familia) {
        $sql = "UPDATE ingresos SET monto=?, fecha=?, tipo=?, descripcion=?, periodicidad=?, recibido=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$monto, $fecha, $tipo, $descripcion, $periodicidad, $recibido, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM ingresos WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getSumByMonth($id_familia, $year, $month, $soloRecibidos = true) {
        $sql = "SELECT SUM(monto) as total FROM ingresos WHERE id_familia=? AND YEAR(fecha)=? AND MONTH(fecha)=?";
        if ($soloRecibidos) $sql .= " AND recibido = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $year, $month]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getIngresosPendientesVencidos($id_familia) {
        $hoy = date('Y-m-d');
        $sql = "SELECT * FROM ingresos WHERE id_familia = ? AND fecha <= ? AND recibido = 0 ORDER BY fecha ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $hoy]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getIngresosPorMes($id_familia, $year, $month) {
        $primer_dia = "$year-$month-01";
        $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
        $sql = "SELECT * FROM ingresos WHERE id_familia = ? AND fecha BETWEEN ? AND ? ORDER BY fecha";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM ingresos WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function marcarRecibido($id, $id_familia) {
        $sql = "UPDATE ingresos SET recibido = 1 WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getSumHastaFecha($id_familia, $soloRecibidos = true) {
        $sql = "SELECT SUM(monto) as total FROM ingresos WHERE id_familia = ?";
        if ($soloRecibidos) $sql .= " AND recibido = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function createRecurrente($id_familia, $monto, $fecha_inicio, $tipo, $descripcion, $periodicidad, $recibido, $meses) {
        $fecha_obj = new DateTime($fecha_inicio);
        $serie_id = uniqid();
        for ($i = 0; $i < $meses; $i++) {
            $fecha_actual = $fecha_obj->format('Y-m-d');
            $sql = "INSERT INTO ingresos (id_familia, monto, fecha, tipo, descripcion, periodicidad, recibido, serie_id) 
                    VALUES (?,?,?,?,?,?,?,?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_familia, $monto, $fecha_actual, $tipo, $descripcion, $periodicidad, $recibido, $serie_id]);
            $fecha_obj->modify('+1 month');
        }
        return true;
    }
}
?>