<?php
class ServicioController {
    private $model;
    private $familiaModel;

    public function __construct() {
        $this->model = new Servicio();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $todos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        $servicios_pendientes_mes_actual = [];
        $servicios_pendientes_futuros = [];
        $servicios_pagados = [];

        $hoy = new DateTime();
        $anio_actual = $hoy->format('Y');
        $mes_actual = $hoy->format('m');

        foreach ($todos as $s) {
            if ($s['pagado']) {
                $servicios_pagados[] = $s;
            } else {
                $fecha_vencimiento = new DateTime($s['fecha_vencimiento']);
                if ($fecha_vencimiento->format('Y') == $anio_actual && $fecha_vencimiento->format('m') == $mes_actual) {
                    $servicios_pendientes_mes_actual[] = $s;
                } elseif ($fecha_vencimiento > $hoy) {
                    $servicios_pendientes_futuros[] = $s;
                } else {
                    $servicios_pendientes_mes_actual[] = $s;
                }
            }
        }

        require_once 'views/servicios/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $meses = isset($_POST['meses']) ? (int)$_POST['meses'] : 1;
        if ($meses > 1) {
            $result = $this->model->createRecurrente(
                $_SESSION['id_familia'],
                $_POST['nombre'],
                $_POST['monto'],
                $_POST['fecha_vencimiento'],
                $meses
            );
        } else {
            $result = $this->model->create(
                $_SESSION['id_familia'],
                $_POST['nombre'],
                $_POST['monto'],
                $_POST['fecha_vencimiento']
            );
        }
        echo json_encode(['success' => $result]);
    }

    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $result = $this->model->update(
            $_POST['id'],
            $_POST['nombre'],
            $_POST['monto'],
            $_POST['fecha_vencimiento'],
            $_SESSION['id_familia']
        );
        echo json_encode(['success' => $result]);
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false]);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        $result = $this->model->delete($id, $_SESSION['id_familia']);
        echo json_encode(['success' => $result]);
    }

    public function marcarPagado() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? null;
    $id_ahorro = $data['id_ahorro'] ?? null;
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
        return;
    }

    $id_familia = $_SESSION['id_familia'];
    $servicio = $this->model->getById($id, $id_familia);
    if (!$servicio) {
        echo json_encode(['success' => false, 'message' => 'Servicio no encontrado']);
        return;
    }
    if ($servicio['pagado']) {
        echo json_encode(['success' => false, 'message' => 'El servicio ya está pagado']);
        return;
    }

    $monto = (float)$servicio['monto'];
    $nombre = $servicio['nombre'];

    $db = Database::getInstance()->getConnection();
    $db->beginTransaction();
    try {
        // ------------------------------
        // Pago con caja de ahorro
        // ------------------------------
        if ($id_ahorro) {
            $ahorroModel = new Ahorro();
            $ahorro = $ahorroModel->getById($id_ahorro, $id_familia);
            if (!$ahorro || $ahorro['monto_actual'] < $monto) {
                throw new Exception('Saldo insuficiente en la caja de ahorro seleccionada');
            }
            $retiro = $ahorroModel->retirarDinero($id_ahorro, $monto, $id_familia);
            if (!$retiro) {
                throw new Exception('Error al retirar dinero de la caja');
            }
            // Marcar servicio como pagado sin crear gasto (el dinero ya estaba apartado)
            $this->model->marcarPagado($id, $id_familia, false);
            $db->commit();
            echo json_encode(['success' => true, 'message' => 'Servicio pagado con caja de ahorro']);
            return;
        }

        // ------------------------------
        // Pago con saldo disponible
        // ------------------------------
        $saldo_actual = $this->familiaModel->getSaldoActual($id_familia);
        if ($saldo_actual < $monto) {
            throw new Exception("Saldo insuficiente. Saldo actual: $" . number_format($saldo_actual, 2));
        }

        // 1. Actualizar saldo familiar (restar monto)
        $actualizado = $this->familiaModel->actualizarSaldo($id_familia, -$monto);
        if (!$actualizado) {
            throw new Exception('Error al actualizar el saldo de la familia');
        }

        // 2. Marcar servicio como pagado y crear gasto (por defecto, el método lo hace)
        $result = $this->model->marcarPagado($id, $id_familia, true);
        if (!$result) {
            throw new Exception('Error al marcar el servicio como pagado');
        }

        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Servicio pagado correctamente']);
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

    public function exportCSV() {
        $servicios = $this->model->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=servicios.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nombre', 'Monto', 'Fecha Vencimiento', 'Pagado']);
        foreach ($servicios as $row) {
            fputcsv($output, [$row['id'], $row['nombre'], $row['monto'], $row['fecha_vencimiento'], $row['pagado'] ? 'Sí' : 'No']);
        }
        fclose($output);
        exit;
    }
}
?>