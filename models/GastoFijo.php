<?php
class GastoFijo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllByFamilia($id_familia) {
        $sql = "SELECT * FROM gastos_fijos WHERE id_familia = ? AND activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($id_familia, $nombre, $monto, $dia_mes) {
        $sql = "INSERT INTO gastos_fijos (id_familia, nombre, monto, dia_mes) VALUES (?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id_familia, $nombre, $monto, $dia_mes]);
    }

    public function update($id, $nombre, $monto, $dia_mes, $activo, $id_familia) {
        $sql = "UPDATE gastos_fijos SET nombre=?, monto=?, dia_mes=?, activo=? WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nombre, $monto, $dia_mes, $activo, $id, $id_familia]);
    }

    public function delete($id, $id_familia) {
        $sql = "DELETE FROM gastos_fijos WHERE id=? AND id_familia=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id_familia]);
    }

    public function generarGastosMensuales($id_familia, $mes, $anio) {
        $gastosFijos = $this->getAllByFamilia($id_familia);
        $gastoModel = new Gasto();
        $creados = 0;
        foreach ($gastosFijos as $gf) {
            $dia = str_pad($gf['dia_mes'], 2, '0', STR_PAD_LEFT);
            $fecha = "$anio-$mes-$dia";
            if (!$this->gastoYaExiste($id_familia, $gf['nombre'], $fecha)) {
                $gastoModel->create($id_familia, $gf['monto'], $fecha, 'fijo', $gf['nombre'], 0);
                $creados++;
            }
        }
        return $creados;
    }

    private function gastoYaExiste($id_familia, $nombre, $fecha) {
        $sql = "SELECT id FROM gastos WHERE id_familia=? AND descripcion=? AND fecha=? AND categoria='fijo'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia, $nombre, $fecha]);
        return $stmt->fetch() !== false;
    }
}
?>