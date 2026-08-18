<?php
class Prestamo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM prestamos WHERE id_familia = ? ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $acreedor, $monto_total, $cuotas_totales, $cuotas_restantes, $valor_cuota, $frecuencia, $fecha_primer_pago) {
        $sql = "INSERT INTO prestamos (id_familia, acreedor, monto_total, monto_restante, cuotas_totales, cuotas_restantes, valor_cuota, frecuencia, fecha_proximo_pago) 
                VALUES (?,?,?,?,?,?,?,?,?)";
        $monto_restante = $monto_total;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $acreedor, $monto_total, $monto_restante, $cuotas_totales, $cuotas_restantes, $valor_cuota, $frecuencia, $fecha_primer_pago]);
        $id_prestamo = $this->db->lastInsertId();
        // Generar solo las cuotas restantes (pendientes)
        $this->generarCuotas($id_prestamo, $fecha_primer_pago, $frecuencia, $cuotas_restantes, $valor_cuota, $cuotas_totales - $cuotas_restantes);
        return $id_prestamo;
    }

    private function generarCuotas($id_prestamo, $fecha_inicio, $frecuencia, $num_cuotas_a_generar, $monto_cuota, $cuotas_pagadas = 0) {
        $fecha = new DateTime($fecha_inicio);
        // Avanzar la fecha según las cuotas ya pagadas
        for ($i = 0; $i < $cuotas_pagadas; $i++) {
            switch ($frecuencia) {
                case 'semanal': $fecha->modify('+7 days'); break;
                case 'quincenal': $fecha->modify('+15 days'); break;
                case 'mensual': $fecha->modify('+1 month'); break;
                case 'anual': $fecha->modify('+1 year'); break;
            }
        }
        // Generar las siguientes cuotas
        for ($i = 0; $i < $num_cuotas_a_generar; $i++) {
            $sql = "INSERT INTO cuotas_prestamo (id_prestamo, fecha_vencimiento, monto, pagado) VALUES (?,?,?,0)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_prestamo, $fecha->format('Y-m-d'), $monto_cuota]);
            switch ($frecuencia) {
                case 'semanal': $fecha->modify('+7 days'); break;
                case 'quincenal': $fecha->modify('+15 days'); break;
                case 'mensual': $fecha->modify('+1 month'); break;
                case 'anual': $fecha->modify('+1 year'); break;
            }
        }
    }

    public function update($id, $acreedor, $monto_total, $cuotas_totales, $frecuencia, $fecha_primer_pago, $cuotas_restantes, $id_familia) {
        $valor_cuota = $monto_total / $cuotas_totales;
        $monto_restante = $valor_cuota * $cuotas_restantes;
        $sql = "UPDATE prestamos SET acreedor=?, monto_total=?, monto_restante=?, cuotas_totales=?, cuotas_restantes=?, valor_cuota=?, frecuencia=?, fecha_proximo_pago=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$acreedor, $monto_total, $monto_restante, $cuotas_totales, $cuotas_restantes, $valor_cuota, $frecuencia, $fecha_primer_pago, $id, $id_familia]);
        $stmt2 = $this->db->prepare("DELETE FROM cuotas_prestamo WHERE id_prestamo = ?");
        $stmt2->execute([$id]);
        $this->generarCuotas($id, $fecha_primer_pago, $frecuencia, $cuotas_restantes, $valor_cuota);
        return true;
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM prestamos WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM prestamos WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProximaCuota($id_prestamo) {
        $sql = "SELECT * FROM cuotas_prestamo WHERE id_prestamo = ? AND pagado = 0 ORDER BY fecha_vencimiento ASC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_prestamo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function pagarCuota($id_cuota, $id_familia, $actualizarSaldo = true, $crearGasto = true) {
        $this->db->beginTransaction();
        try {
            // Obtener datos de la cuota y del préstamo
            $stmt = $this->db->prepare("
                SELECT c.*, p.id as id_prestamo, p.monto_restante, p.cuotas_restantes, p.valor_cuota as valor_cuota_prestamo
                FROM cuotas_prestamo c
                JOIN prestamos p ON c.id_prestamo = p.id
                WHERE c.id = ? AND p.id_familia = ? AND c.pagado = 0
            ");
            $stmt->execute([$id_cuota, $id_familia]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$data) throw new Exception("Cuota no encontrada o ya pagada");

            // Marcar cuota como pagada
            $stmt2 = $this->db->prepare("UPDATE cuotas_prestamo SET pagado = 1 WHERE id = ?");
            $stmt2->execute([$id_cuota]);

            // Actualizar el préstamo
            $nuevo_monto_restante = $data['monto_restante'] - $data['monto'];
            $nuevas_cuotas_restantes = $data['cuotas_restantes'] - 1;
            $stmt3 = $this->db->prepare("UPDATE prestamos SET monto_restante = ?, cuotas_restantes = ? WHERE id = ?");
            $stmt3->execute([$nuevo_monto_restante, $nuevas_cuotas_restantes, $data['id_prestamo']]);

            // Actualizar fecha del próximo pago (si quedan cuotas)
            $proxima = $this->getProximaCuota($data['id_prestamo']);
            if ($proxima) {
                $stmt4 = $this->db->prepare("UPDATE prestamos SET fecha_proximo_pago = ? WHERE id = ?");
                $stmt4->execute([$proxima['fecha_vencimiento'], $data['id_prestamo']]);
            }

            // Actualizar saldo de la familia si se requiere
            if ($actualizarSaldo) {
                $familiaModel = new Familia();
                $result = $familiaModel->actualizarSaldo($id_familia, -$data['monto']);
                if (!$result) throw new Exception('Error al actualizar el saldo de la familia');
            }

            // Crear gasto si se requiere
            if ($crearGasto) {
                $gastoModel = new Gasto();
                $gastoId = $gastoModel->create(
                    $id_familia,
                    $data['monto'],
                    date('Y-m-d'),
                    'variable',
                    'Cuota préstamo ' . $data['id_prestamo'],
                    1,   // pagado
                    null
                );
                if (!$gastoId) throw new Exception('Error al crear el gasto');
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error en Prestamo::pagarCuota: " . $e->getMessage());
            return false;
        }
    }

    public function getCuotasPendientesTotales($id_familia) {
        $sql = "SELECT SUM(c.monto) as total 
                FROM cuotas_prestamo c 
                JOIN prestamos p ON c.id_prestamo = p.id 
                WHERE p.id_familia = ? AND c.pagado = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    public function getCuotaById($id_cuota, $id_familia) {
        $sql = "SELECT c.*, p.id_familia, p.monto_restante, p.cuotas_restantes 
                FROM cuotas_prestamo c 
                JOIN prestamos p ON c.id_prestamo = p.id 
                WHERE c.id = ? AND p.id_familia = ? AND c.pagado = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_cuota, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProximosPagos($id_familia, $dias) {
        $fecha_limite = date('Y-m-d', strtotime("+$dias days"));
        $sql = "SELECT c.*, p.acreedor 
                FROM cuotas_prestamo c 
                JOIN prestamos p ON c.id_prestamo = p.id 
                WHERE p.id_familia = ? AND c.pagado = 0 AND c.fecha_vencimiento <= ? 
                ORDER BY c.fecha_vencimiento ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $fecha_limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCuotasPendientesMesActual($id_familia) {
        $primer_dia = date('Y-m-01');
        $ultimo_dia = date('Y-m-t');
        $sql = "SELECT SUM(c.monto) as total 
                FROM cuotas_prestamo c 
                JOIN prestamos p ON c.id_prestamo = p.id 
                WHERE p.id_familia = ? AND c.pagado = 0 AND c.fecha_vencimiento BETWEEN ? AND ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    public function getCuotasPorMes($id_familia, $year, $month) {
        $primer_dia = "$year-$month-01";
        $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
        $sql = "SELECT c.*, p.acreedor 
                FROM cuotas_prestamo c 
                JOIN prestamos p ON c.id_prestamo = p.id 
                WHERE p.id_familia = ? AND c.pagado = 0 AND c.fecha_vencimiento BETWEEN ? AND ? 
                ORDER BY c.fecha_vencimiento";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>