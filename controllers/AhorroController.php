<?php
// controllers/AhorroController.php
class AhorroController {
    private $model;
    private $gastoModel;
    private $familiaModel;

    public function __construct() {
        $this->model = new Ahorro();
        $this->gastoModel = new Gasto();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $ahorros = $this->model->getAllByFamilia($_SESSION['id_familia']);
        require_once 'views/ahorros/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model->create(
                $_SESSION['id_familia'],
                $_POST['nombre_caja'],
                $_POST['meta'],
                $_POST['fecha_limite'] ?? null
            );
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }

    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model->update(
                $_POST['id'],
                $_POST['nombre_caja'],
                $_POST['meta'],
                $_POST['fecha_limite'] ?? null,
                $_SESSION['id_familia']
            );
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            if (!$id) {
                echo json_encode(['success' => false]);
                return;
            }
            $result = $this->model->delete($id, $_SESSION['id_familia']);
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }

    /**
     * Agrega dinero a una caja de ahorro.
     * Crea un gasto pagado y descuenta el saldo actual de la familia.
     */
    public function agregarDinero() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        $monto = (float)($data['monto'] ?? 0);

        if (!$id || $monto <= 0) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            // 1. Crear gasto (pagado = 1)
            $descripcion = "Abono a caja de ahorro ID: $id";
            $gastoCreado = $this->gastoModel->create(
                $id_familia,
                $monto,
                date('Y-m-d'),
                'ahorro',
                $descripcion,
                1,     // pagado = 1
                null   // id_ahorro (no asociado a este gasto, pues ya se maneja aparte)
            );
            if (!$gastoCreado) {
                throw new Exception('Error al registrar el gasto');
            }

            // 2. Actualizar el saldo actual de la familia (restar el monto)
            $saldoActualizado = $this->familiaModel->actualizarSaldo($id_familia, -$monto);
            if (!$saldoActualizado) {
                throw new Exception('Error al actualizar el saldo de la familia');
            }

            // 3. Incrementar el monto de la caja de ahorro
            $result = $this->model->agregarDinero($id, $monto, $id_familia);
            if (!$result) {
                throw new Exception('Error al actualizar la caja de ahorro');
            }

            $db->commit();
            echo json_encode(['success' => true, 'message' => 'Dinero agregado correctamente']);
        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Retira dinero de una caja de ahorro.
     * Incrementa el saldo actual de la familia y registra un ingreso.
     */
    public function retirarDinero() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        $monto = (float)($data['monto'] ?? 0);

        if (!$id || $monto <= 0) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            // Verificar saldo en la caja
            $ahorro = $this->model->getById($id, $id_familia);
            if (!$ahorro || $ahorro['monto_actual'] < $monto) {
                throw new Exception('Saldo insuficiente en la caja de ahorro');
            }

            // 1. Retirar dinero de la caja
            $retirado = $this->model->retirarDinero($id, $monto, $id_familia);
            if (!$retirado) {
                throw new Exception('Error al retirar dinero de la caja');
            }

            // 2. Incrementar el saldo actual de la familia
            $saldoActualizado = $this->familiaModel->actualizarSaldo($id_familia, +$monto);
            if (!$saldoActualizado) {
                throw new Exception('Error al actualizar el saldo de la familia');
            }

            // 3. Registrar un ingreso como comprobante (recibido = 1)
            $ingresoModel = new Ingreso();
            $ingresoModel->create(
                $id_familia,
                $monto,
                date('Y-m-d'),
                'variable',
                'Retiro de caja de ahorro: ' . $ahorro['nombre_caja'],
                'único',
                1   // recibido
            );

            $db->commit();
            echo json_encode(['success' => true, 'message' => 'Dinero retirado correctamente']);
        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function exportCSV() {
        $ahorros = $this->model->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=ahorros.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nombre', 'Meta', 'Monto Actual', 'Fecha Límite', 'Progreso (%)']);
        foreach ($ahorros as $row) {
            $progreso = $row['meta'] > 0 ? ($row['monto_actual'] / $row['meta']) * 100 : 0;
            fputcsv($output, [$row['id'], $row['nombre_caja'], $row['meta'], $row['monto_actual'], $row['fecha_limite'], round($progreso, 2)]);
        }
        fclose($output);
        exit;
    }
}
?>