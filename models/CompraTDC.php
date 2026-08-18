<?php
class CompraTDC {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($id_tarjeta, $descripcion, $monto_total, $cuotas_totales, $fecha_compra) {
        $sql = "INSERT INTO compras_tdc (id_tarjeta, descripcion, monto_total, cuotas_totales, cuotas_pagadas, fecha_compra) VALUES (?,?,?,?,0,?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_tarjeta, $descripcion, $monto_total, $cuotas_totales, $fecha_compra]);
        $id_compra = $this->db->lastInsertId();

        // Generar las cuotas
        $this->generarCuotas($id_compra, $id_tarjeta, $monto_total, $cuotas_totales, $fecha_compra);
        return $id_compra;
    }

    private function generarCuotas($id_compra, $id_tarjeta, $monto_total, $num_cuotas, $fecha_compra) {
        // Obtener día de pago de la tarjeta
        $stmt = $this->db->prepare("SELECT fecha_pago FROM tarjetas_credito WHERE id = ?");
        $stmt->execute([$id_tarjeta]);
        $tarjeta = $stmt->fetch(PDO::FETCH_ASSOC);
        $dia_pago = $tarjeta ? (int)$tarjeta['fecha_pago'] : 1;

        $monto_cuota = $monto_total / $num_cuotas;
        $fecha_base = new DateTime($fecha_compra);
        for ($i = 1; $i <= $num_cuotas; $i++) {
            $fecha_vencimiento = clone $fecha_base;
            $fecha_vencimiento->modify("+$i months");
            $fecha_vencimiento->setDate($fecha_vencimiento->format('Y'), $fecha_vencimiento->format('m'), $dia_pago);
            $sql = "INSERT INTO cuotas_tarjeta (id_compra, id_tarjeta, numero_cuota, fecha_vencimiento, monto, pagado) VALUES (?,?,?,?,?,0)";
            $stmt2 = $this->db->prepare($sql);
            $stmt2->execute([$id_compra, $id_tarjeta, $i, $fecha_vencimiento->format('Y-m-d'), $monto_cuota]);
        }
    }

    public function getByTarjeta($id_tarjeta) {
        $sql = "SELECT * FROM compras_tdc WHERE id_tarjeta = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_tarjeta]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCompraPendiente($id_tarjeta) {
        // Ya no se usa directamente porque ahora se busca cuota pendiente
        $sql = "SELECT c.* FROM cuotas_tarjeta ct JOIN compras_tdc c ON ct.id_compra = c.id WHERE ct.id_tarjeta = ? AND ct.pagado = 0 ORDER BY ct.fecha_vencimiento ASC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_tarjeta]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateCuotasPagadas($id_compra, $nuevas_pagadas) {
        // Ya no se usa directamente; se actualiza desde la cuota
    }
}
?>