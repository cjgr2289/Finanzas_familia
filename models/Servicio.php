<?php
class Servicio {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM servicios WHERE id_familia = ? ORDER BY fecha_vencimiento ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $nombre, $monto, $fecha_vencimiento) {
        $sql = "INSERT INTO servicios (id_familia, nombre, monto, fecha_vencimiento, pagado) VALUES (?,?,?,?,0)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $nombre, $monto, $fecha_vencimiento]);
    }

    public function update($id, $nombre, $monto, $fecha_vencimiento, $id_familia) {
        $sql = "UPDATE servicios SET nombre=?, monto=?, fecha_vencimiento=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $monto, $fecha_vencimiento, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM servicios WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM servicios WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function marcarPagado($id, $id_familia, $crearGasto = true) {
    $this->db->beginTransaction();
    try {
        $stmt = $this->db->prepare("SELECT monto, nombre FROM servicios WHERE id=? AND id_familia=? AND pagado=0");
        $stmt->execute([$id, $id_familia]);
        $servicio = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$servicio) {
            $this->db->rollBack();
            return false;
        }
        $stmt2 = $this->db->prepare("UPDATE servicios SET pagado=1 WHERE id=?");
        $stmt2->execute([$id]);

        if ($crearGasto) {
            $gasto = new Gasto();
            $gasto->create($id_familia, $servicio['monto'], date('Y-m-d'), 'servicio', 'Pago: '.$servicio['nombre'], 1);
        }

        $this->db->commit();
        return true;
    } catch (Exception $e) {
        $this->db->rollBack();
        return false;
    }
}

    public function getProximosVencimientos($id_familia, $dias = 7) {
        $fecha_limite = date('Y-m-d', strtotime("+$dias days"));
        $sql = "SELECT * FROM servicios WHERE id_familia=? AND pagado=0 AND fecha_vencimiento <= ? ORDER BY fecha_vencimiento ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $fecha_limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getServiciosPendientesMesActual($id_familia) {
        $primer_dia = date('Y-m-01');
        $ultimo_dia = date('Y-m-t');
        $sql = "SELECT SUM(monto) as total FROM servicios WHERE id_familia=? AND pagado=0 AND fecha_vencimiento BETWEEN ? AND ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    public function getServiciosPorMes($id_familia, $year, $month) {
        $primer_dia = "$year-$month-01";
        $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
        $sql = "SELECT * FROM servicios WHERE id_familia = ? AND fecha_vencimiento BETWEEN ? AND ? ORDER BY fecha_vencimiento";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createRecurrente($id_familia, $nombre, $monto, $fecha_inicio, $meses) {
        $fecha_obj = new DateTime($fecha_inicio);
        $serie_id = uniqid();
        for ($i = 0; $i < $meses; $i++) {
            $fecha_actual = $fecha_obj->format('Y-m-d');
            $sql = "INSERT INTO servicios (id_familia, nombre, monto, fecha_vencimiento, pagado, serie_id) 
                    VALUES (?,?,?,?,0,?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_familia, $nombre, $monto, $fecha_actual, $serie_id]);
            $fecha_obj->modify('+1 month');
        }
        return true;
    }

    // Método para el balance total (suma de servicios pendientes)
    public function getServiciosPendientesTotales($id_familia) {
        $sql = "SELECT SUM(monto) as total FROM servicios WHERE id_familia = ? AND pagado = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }
}
?>