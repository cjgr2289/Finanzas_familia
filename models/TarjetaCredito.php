<?php
class TarjetaCredito {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getConnection() {
        return $this->db;
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM tarjetas_credito WHERE id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $nombre_banco, $limite_total, $fecha_corte, $fecha_pago) {
        $sql = "INSERT INTO tarjetas_credito (id_familia, nombre_banco, limite_total, fecha_corte, fecha_pago, deuda_actual, cuotas_totales, cuotas_pagadas) VALUES (?,?,?,?,?,0,0,0)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $nombre_banco, $limite_total, $fecha_corte, $fecha_pago]);
    }

    public function update($id, $nombre_banco, $limite_total, $fecha_corte, $fecha_pago, $id_familia) {
        $sql = "UPDATE tarjetas_credito SET nombre_banco=?, limite_total=?, fecha_corte=?, fecha_pago=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre_banco, $limite_total, $fecha_corte, $fecha_pago, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM tarjetas_credito WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM tarjetas_credito WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ============================================================
    // MÉTODOS PARA DASHBOARD Y CALENDARIO (usando cuotas_tarjeta)
    // ============================================================

    /**
     * Devuelve la fecha de la próxima cuota pendiente (la más cercana) para una tarjeta
     */
    public function getProximoPago($id_tarjeta) {
        $sql = "SELECT fecha_vencimiento FROM cuotas_tarjeta WHERE id_tarjeta = ? AND pagado = 0 ORDER BY fecha_vencimiento ASC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_tarjeta]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['fecha_vencimiento'] : null;
    }

    /**
     * Obtiene las cuotas pendientes de los próximos X días (para la tabla de próximos pagos)
     */
    public function getCuotasPendientesProximas($id_familia, $dias) {
        $fecha_limite = date('Y-m-d', strtotime("+$dias days"));
        $sql = "SELECT ct.*, tc.nombre_banco 
                FROM cuotas_tarjeta ct
                JOIN tarjetas_credito tc ON ct.id_tarjeta = tc.id
                WHERE tc.id_familia = ? AND ct.pagado = 0 AND ct.fecha_vencimiento <= ? 
                ORDER BY ct.fecha_vencimiento ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $fecha_limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Suma de cuotas pendientes del mes actual (para el balance)
     */
    public function getCuotasPendientesMesActual($id_familia) {
        $primer_dia = date('Y-m-01');
        $ultimo_dia = date('Y-m-t');
        $sql = "SELECT SUM(ct.monto) as total 
                FROM cuotas_tarjeta ct
                JOIN tarjetas_credito tc ON ct.id_tarjeta = tc.id
                WHERE tc.id_familia = ? AND ct.pagado = 0 AND ct.fecha_vencimiento BETWEEN ? AND ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    /**
     * Suma de todas las cuotas pendientes (para balance total)
     */
    public function getCuotasPendientesTotales($id_familia) {
        $sql = "SELECT SUM(ct.monto) as total 
                FROM cuotas_tarjeta ct
                JOIN tarjetas_credito tc ON ct.id_tarjeta = tc.id
                WHERE tc.id_familia = ? AND ct.pagado = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    /**
     * Obtiene el monto de la próxima cuota pendiente (para una tarjeta)
     */
    public function getMontoCuotaPendiente($id_tarjeta) {
        $sql = "SELECT monto FROM cuotas_tarjeta WHERE id_tarjeta = ? AND pagado = 0 ORDER BY fecha_vencimiento ASC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_tarjeta]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (float)$row['monto'] : 0;
    }

    /**
     * Obtiene las cuotas pendientes que caen en un mes específico (para el calendario)
     */
    public function getCuotasMes($id_familia, $year, $month) {
    $primer_dia = "$year-$month-01";
    $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
    $sql = "SELECT ct.id as id_cuota, ct.fecha_vencimiento as fecha_pago, ct.monto as monto_cuota, tc.nombre_banco 
            FROM cuotas_tarjeta ct
            JOIN tarjetas_credito tc ON ct.id_tarjeta = tc.id
            WHERE tc.id_familia = ? AND ct.pagado = 0 AND ct.fecha_vencimiento BETWEEN ? AND ?
            ORDER BY ct.fecha_vencimiento";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>