<?php
class Gasto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM gastos WHERE id_familia = ? ORDER BY fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id, $id_familia) {
        $sql = "SELECT * FROM gastos WHERE id = ? AND id_familia = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id_familia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $monto, $fecha, $categoria, $descripcion, $pagado, $id_ahorro = null) {
        $sql = "INSERT INTO gastos (id_familia, monto, fecha, categoria, descripcion, pagado, id_ahorro) VALUES (?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $monto, $fecha, $categoria, $descripcion, $pagado, $id_ahorro]);
    }

    public function createRecurrente($id_familia, $monto, $fecha_inicio, $categoria, $descripcion, $pagado, $id_ahorro, $meses) {
        $fecha_obj = new DateTime($fecha_inicio);
        $serie_id = uniqid();
        for ($i = 0; $i < $meses; $i++) {
            $fecha_actual = $fecha_obj->format('Y-m-d');
            $sql = "INSERT INTO gastos (id_familia, monto, fecha, categoria, descripcion, pagado, id_ahorro, serie_id) 
                    VALUES (?,?,?,?,?,?,?,?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_familia, $monto, $fecha_actual, $categoria, $descripcion, $pagado, $id_ahorro, $serie_id]);
            $fecha_obj->modify('+1 month');
        }
        return true;
    }

    public function update($id, $monto, $fecha, $categoria, $descripcion, $pagado, $id_familia) {
        $sql = "UPDATE gastos SET monto=?, fecha=?, categoria=?, descripcion=?, pagado=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$monto, $fecha, $categoria, $descripcion, $pagado, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM gastos WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function getSumPaidByMonth($id_familia, $year, $month) {
        $sql = "SELECT SUM(monto) as total FROM gastos WHERE id_familia=? AND pagado=1 AND YEAR(fecha)=? AND MONTH(fecha)=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $year, $month]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getSumPagadosHastaFecha($id_familia) {
        $hoy = date('Y-m-d');
        $sql = "SELECT SUM(monto) as total FROM gastos WHERE id_familia=? AND pagado=1 AND fecha <= ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $hoy]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    public function getGastosPorMes($id_familia, $year, $month) {
        $primer_dia = "$year-$month-01";
        $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
        $sql = "SELECT * FROM gastos 
                WHERE id_familia = ? AND fecha BETWEEN ? AND ? AND categoria != 'servicio'
                ORDER BY fecha";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marcarPagado($id, $id_familia) {
    $this->db->beginTransaction();
    try {
        // Obtener el gasto (verificar que exista y no esté pagado)
        $stmt = $this->db->prepare("SELECT monto, id_ahorro, categoria FROM gastos WHERE id = ? AND id_familia = ? AND pagado = 0");
        $stmt->execute([$id, $id_familia]);
        $gasto = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$gasto) {
            $this->db->rollBack();
            return false;
        }

        // 1. Marcar gasto como pagado
        $stmt2 = $this->db->prepare("UPDATE gastos SET pagado = 1 WHERE id = ?");
        $stmt2->execute([$id]);

        // 2. Si el gasto es de tipo ahorro, agregar el dinero a la caja correspondiente
        if (!empty($gasto['id_ahorro'])) {
            $ahorroModel = new Ahorro();
            $actualizado = $ahorroModel->agregarDinero($gasto['id_ahorro'], $gasto['monto'], $id_familia);
            if (!$actualizado) {
                throw new Exception('Error al actualizar la caja de ahorro');
            }
        } else {
            // 3. Si NO es ahorro, restar del saldo actual de la familia (dinero que sale del disponible)
            $familiaModel = new Familia();
            $saldoActualizado = $familiaModel->actualizarSaldo($id_familia, -$gasto['monto']);
            if (!$saldoActualizado) {
                throw new Exception('Error al actualizar el saldo de la familia');
            }
        }

        $this->db->commit();
        return true;
    } catch (Exception $e) {
        $this->db->rollBack();
        error_log("Error en Gasto::marcarPagado: " . $e->getMessage());
        return false;
    }
}
}
?>