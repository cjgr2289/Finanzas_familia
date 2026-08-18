<?php
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');
class PrestamoController {
    private $model;
    private $familiaModel;

    public function __construct() {
        $this->model = new Prestamo();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $prestamos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        $prestamos_con_cuota = [];
        foreach ($prestamos as $p) {
            $proxima = $this->model->getProximaCuota($p['id']);
            $p['proxima_fecha'] = $proxima ? $proxima['fecha_vencimiento'] : null;
            $p['proxima_monto'] = $proxima ? $proxima['monto'] : null;
            $p['proxima_id_cuota'] = $proxima ? $proxima['id'] : null;
            $prestamos_con_cuota[] = $p;
        }
        require_once 'views/prestamos/index.php';
    }

    public function getPrestamo() {
        $id = $_GET['id'] ?? 0;
        $prestamo = $this->model->getById($id, $_SESSION['id_familia']);
        if ($prestamo) {
            echo json_encode(['success' => true, 'prestamo' => $prestamo]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function create() {
        header('Content-Type: application/json');
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método no permitido');
            }
            $required = ['acreedor', 'monto_total', 'cuotas_totales', 'frecuencia', 'fecha_primer_pago'];
            foreach ($required as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("El campo $field es obligatorio");
                }
            }
            $monto_total = (float)$_POST['monto_total'];
            $cuotas_totales = (int)$_POST['cuotas_totales'];
            $cuotas_pagadas = isset($_POST['cuotas_pagadas']) ? (int)$_POST['cuotas_pagadas'] : 0;
            $cuotas_restantes = $cuotas_totales - $cuotas_pagadas;
            if ($cuotas_restantes < 0) $cuotas_restantes = 0;
            $valor_cuota = $monto_total / $cuotas_totales;

            $result = $this->model->create(
                $_SESSION['id_familia'],
                $_POST['acreedor'],
                $monto_total,
                $cuotas_totales,
                $cuotas_restantes,
                $valor_cuota,
                $_POST['frecuencia'],
                $_POST['fecha_primer_pago']
            );
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                throw new Exception('No se pudo crear el préstamo');
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function edit() {
        header('Content-Type: application/json');
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método no permitido');
            }
            $required = ['id', 'acreedor', 'monto_total', 'cuotas_totales', 'frecuencia', 'fecha_primer_pago'];
            foreach ($required as $field) {
                if (empty($_POST[$field])) {
                    throw new Exception("El campo $field es obligatorio");
                }
            }
            $monto_total = (float)$_POST['monto_total'];
            $cuotas_totales = (int)$_POST['cuotas_totales'];
            $valor_cuota = $monto_total / $cuotas_totales;
            $result = $this->model->update(
                $_POST['id'],
                $_POST['acreedor'],
                $monto_total,
                $cuotas_totales,
                $valor_cuota,
                $_POST['frecuencia'],
                $_POST['fecha_primer_pago'],
                $_SESSION['id_familia']
            );
            echo json_encode(['success' => $result]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false]);
            return;
        }
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }
        // Obtener el préstamo para saber si tiene cuotas pagadas que afecten el saldo
        // Al eliminar un préstamo, no modificamos el saldo porque las cuotas pagadas ya
        // fueron descontadas. Solo eliminamos registros.
        $result = $this->model->delete($id, $_SESSION['id_familia']);
        echo json_encode(['success' => $result]);
    }

    public function pagarCuota() {
        ob_clean();
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id_cuota = $data['id'] ?? null;
        $id_ahorro = $data['id_ahorro'] ?? null;
        if (!$id_cuota) {
            echo json_encode(['success' => false, 'message' => 'ID de cuota no proporcionado']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];

        try {
            // Obtener el monto de la cuota (necesario para ambos casos)
            $cuota = $this->model->getCuotaById($id_cuota, $id_familia);
            if (!$cuota) {
                throw new Exception('Cuota no encontrada o ya pagada');
            }
            $monto_cuota = (float)$cuota['monto'];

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
                if (!$retiro) throw new Exception('Error al retirar dinero de la caja');
                $result = $this->model->pagarCuota($id_cuota, $id_familia, false, false);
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

            $result = $this->model->pagarCuota($id_cuota, $id_familia, true, true);
            if (!$result) throw new Exception('Error al procesar el pago');
            echo json_encode(['success' => true, 'message' => 'Cuota pagada correctamente']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    // Método auxiliar para obtener el monto de una cuota (evita duplicar consultas)
    private function getMontoCuota($id_cuota, $id_familia) {
        $cuota = $this->model->getCuotaById($id_cuota, $id_familia);
        return $cuota ? (float)$cuota['monto'] : 0;
    }

    public function exportCSV() {
        $prestamos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=prestamos.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Acreedor', 'Monto Total', 'Monto Restante', 'Cuotas Totales', 'Cuotas Restantes', 'Valor Cuota', 'Próximo Pago']);
        foreach ($prestamos as $row) {
            $proxima = $this->model->getProximaCuota($row['id']);
            $fecha_prox = $proxima ? $proxima['fecha_vencimiento'] : '';
            fputcsv($output, [$row['id'], $row['acreedor'], $row['monto_total'], $row['monto_restante'], $row['cuotas_totales'], $row['cuotas_restantes'], $row['valor_cuota'], $fecha_prox]);
        }
        fclose($output);
        exit;
    }
}
?>