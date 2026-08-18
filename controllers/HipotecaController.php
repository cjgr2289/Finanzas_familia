<?php
class HipotecaController {
    private $model;
    private $familiaModel;

    public function __construct() {
        $this->model = new Hipoteca();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $hipotecas = $this->model->getAllByFamilia($_SESSION['id_familia']);
        require_once 'views/hipotecas/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model->create(
                $_SESSION['id_familia'],
                $_POST['acreedor'],
                $_POST['monto_total'],
                $_POST['monto_restante'],
                $_POST['cuotas_totales'],
                $_POST['cuotas_restantes'],
                $_POST['valor_cuota'],
                $_POST['fecha_proximo_pago']
            );
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        } else {
            http_response_code(405);
        }
    }

    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->model->update(
                $_POST['id'],
                $_POST['acreedor'],
                $_POST['monto_total'],
                $_POST['monto_restante'],
                $_POST['cuotas_totales'],
                $_POST['cuotas_restantes'],
                $_POST['valor_cuota'],
                $_POST['fecha_proximo_pago'],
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
        } else {
            http_response_code(405);
        }
    }

    public function pagarCuota() {
        ob_clean();
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id_hipoteca = $data['id'] ?? null;
        $id_ahorro = $data['id_ahorro'] ?? null;
        if (!$id_hipoteca) {
            echo json_encode(['success' => false, 'message' => 'ID de hipoteca no proporcionado']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $db = Database::getInstance()->getConnection();

        try {
            // Obtener datos de la hipoteca
            $hipoteca = $this->model->getById($id_hipoteca, $id_familia);
            if (!$hipoteca || $hipoteca['cuotas_restantes'] <= 0) {
                throw new Exception('Hipoteca no encontrada o sin cuotas pendientes');
            }
            $monto_cuota = (float)$hipoteca['valor_cuota'];

            // ------------------------------
            // Pago con caja de ahorro
            // ------------------------------
            if ($id_ahorro) {
                $ahorroModel = new Ahorro();
                $ahorro = $ahorroModel->getById($id_ahorro, $id_familia);
                if (!$ahorro || $ahorro['monto_actual'] < $monto_cuota) {
                    throw new Exception('Saldo insuficiente en la caja de ahorro seleccionada');
                }
                $retiro = $ahorroModel->retirarDinero($id_ahorro, $monto_cuota, $id_familia);
                if (!$retiro) {
                    throw new Exception('Error al retirar dinero de la caja');
                }
                // Pagar cuota sin crear gasto
                $result = $this->model->pagarCuota($id_hipoteca, $id_familia, false);
                if (!$result) throw new Exception('Error al marcar la cuota como pagada');
                echo json_encode(['success' => true, 'message' => 'Cuota pagada con caja de ahorro']);
                return;
            }

            // ------------------------------
            // Pago con saldo disponible
            // ------------------------------
            $saldo_actual = $this->familiaModel->getSaldoActual($id_familia);
            if ($saldo_actual < $monto_cuota) {
                throw new Exception("Saldo insuficiente. Saldo actual: $" . number_format($saldo_actual, 2));
            }

            $db->beginTransaction();
            try {
                // 1. Actualizar saldo de la familia (restar el monto)
                $actualizado = $this->familiaModel->actualizarSaldo($id_familia, -$monto_cuota);
                if (!$actualizado) {
                    throw new Exception('Error al actualizar el saldo');
                }

                // 2. Pagar cuota sin crear gasto (ya descontamos manualmente)
                $result = $this->model->pagarCuota($id_hipoteca, $id_familia, false);
                if (!$result) {
                    throw new Exception('Error al marcar la cuota como pagada');
                }

                // 3. Registrar el gasto correspondiente
                $gastoModel = new Gasto();
                $gastoId = $gastoModel->create(
                    $id_familia,
                    $monto_cuota,
                    date('Y-m-d'),
                    'variable',
                    'Cuota hipoteca ' . $id_hipoteca,
                    1,   // pagado
                    null // id_ahorro
                );
                if (!$gastoId) {
                    throw new Exception('Error al registrar el gasto');
                }

                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Cuota pagada correctamente']);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function exportCSV() {
        $hipotecas = $this->model->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=hipotecas.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Acreedor', 'Monto Total', 'Monto Restante', 'Cuotas Totales', 'Cuotas Restantes', 'Valor Cuota', 'Próximo Pago']);
        foreach ($hipotecas as $row) {
            fputcsv($output, [$row['id'], $row['acreedor'], $row['monto_total'], $row['monto_restante'], $row['cuotas_totales'], $row['cuotas_restantes'], $row['valor_cuota'], $row['fecha_proximo_pago']]);
        }
        fclose($output);
        exit;
    }
}
?>