<?php
class Familia {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($nombre_familia, $cantidad_integrantes, $responsable_nombre, $identificacion_responsable, $saldo_inicial = 0) {
        $sql = "INSERT INTO familias (nombre_familia, cantidad_integrantes, responsable_nombre, identificacion_responsable, saldo_inicial, saldo_actual)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nombre_familia, $cantidad_integrantes, $responsable_nombre, $identificacion_responsable, $saldo_inicial, $saldo_inicial]);
        return $this->db->lastInsertId();
    }

    public function getSaldoInicial($id_familia) {
        $sql = "SELECT saldo_inicial FROM familias WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (float)$result['saldo_inicial'] : 0.0;
    }

    public function getSaldoActual($id_familia) {
        $sql = "SELECT saldo_actual FROM familias WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (float)$result['saldo_actual'] : 0.0;
    }

    public function getNombreFamilia($id_familia) {
        $sql = "SELECT nombre_familia FROM familias WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_familia]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['nombre_familia'] : 'Familia';
    }

    public function updateSaldoInicial($id_familia, $monto) {
        $sql = "UPDATE familias SET saldo_inicial = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$monto, $id_familia]);
    }

    public function actualizarSaldo($id_familia, $diferencia) {
        $sql = "UPDATE familias SET saldo_actual = saldo_actual + ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$diferencia, $id_familia]);
    }

    public function setSaldoActual($id_familia, $nuevo_saldo) {
        $sql = "UPDATE familias SET saldo_actual = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nuevo_saldo, $id_familia]);
    }

    // Agrega este método al final de la clase Familia
    public function existeIdentificacion($identificacion) {
        $sql = "SELECT id FROM familias WHERE identificacion_responsable = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$identificacion]);
        return $stmt->fetch() !== false;
    }
}
?>