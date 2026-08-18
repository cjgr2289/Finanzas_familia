<?php
class Hipoteca {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM hipotecas WHERE id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $acreedor, $monto_total, $monto_restante, $cuotas_totales, $cuotas_restantes, $valor_cuota, $fecha_proximo_pago) {
        $sql = "INSERT INTO hipotecas (id_familia, acreedor, monto_total, monto_restante, cuotas_totales, cuotas_restantes, valor_cuota, fecha_proximo_pago) VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $acreedor, $monto_total, $monto_restante, $cuotas_totales, $cuotas_restantes, $valor_cuota, $fecha_proximo_pago]);
    }

    public function update($id, $acreedor, $monto_total, $monto_restante, $cuotas_totales, $cuotas_restantes, $valor_cuota, $fecha_proximo_pago, $id_familia) {
        $sql = "UPDATE hipotecas SET acreedor=?, monto_total=?, monto_restante=?, cuotas_totales=?, cuotas_restantes=?, valor_cuota=?, fecha_proximo_pago=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$acreedor, $monto_total, $monto_restante, $cuotas_totales, $cuotas_restantes, $valor_cuota, $fecha_proximo_pago, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM hipotecas WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM hipotecas WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function pagarCuota($id, $id_familia, $crear_gasto = true) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT valor_cuota, monto_restante, cuotas_restantes, fecha_proximo_pago FROM hipotecas WHERE id=? AND id_familia=?");
            $stmt->execute([$id, $id_familia]);
            $hipoteca = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$hipoteca || $hipoteca['cuotas_restantes'] <= 0) {
                $this->db->rollBack();
                return false;
            }
            $nuevo_monto_restante = $hipoteca['monto_restante'] - $hipoteca['valor_cuota'];
            $nuevas_cuotas_restantes = $hipoteca['cuotas_restantes'] - 1;
            $nueva_fecha = date('Y-m-d', strtotime('+1 month', strtotime($hipoteca['fecha_proximo_pago'])));
            $stmt2 = $this->db->prepare("UPDATE hipotecas SET monto_restante=?, cuotas_restantes=?, fecha_proximo_pago=? WHERE id=?");
            $stmt2->execute([$nuevo_monto_restante, $nuevas_cuotas_restantes, $nueva_fecha, $id]);

            if ($crear_gasto) {
                $gastoModel = new Gasto();
                $gastoModel->create($id_familia, $hipoteca['valor_cuota'], date('Y-m-d'), 'variable', 'Cuota hipoteca ' . $id, 1);
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getProximosPagos($id_familia, $dias) {
        $fecha_limite = date('Y-m-d', strtotime("+$dias days"));
        $sql = "SELECT * FROM hipotecas WHERE id_familia=? AND cuotas_restantes > 0 AND fecha_proximo_pago <= ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $fecha_limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCuotasPendientesMesActual($id_familia) {
        $primer_dia = date('Y-m-01');
        $ultimo_dia = date('Y-m-t');
        $sql = "SELECT SUM(valor_cuota) as total FROM hipotecas WHERE id_familia=? AND cuotas_restantes > 0 AND fecha_proximo_pago BETWEEN ? AND ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }

    public function getCuotasPorMes($id_familia, $year, $month) {
        $primer_dia = "$year-$month-01";
        $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
        $sql = "SELECT * FROM hipotecas WHERE id_familia = ? AND cuotas_restantes > 0 AND fecha_proximo_pago BETWEEN ? AND ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para el balance total (suma de cuotas pendientes)
    public function getCuotasPendientesTotales($id_familia) {
        $sql = "SELECT SUM(valor_cuota) as total FROM hipotecas WHERE id_familia = ? AND cuotas_restantes > 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res['total'] ?? 0;
    }
}
?>