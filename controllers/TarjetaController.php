<?php
class TarjetaController {
    private $tarjetaModel;
    private $compraModel;
    private $familiaModel;

    public function __construct() {
        $this->tarjetaModel = new TarjetaCredito();
        $this->compraModel = new CompraTDC();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $tarjetas = $this->tarjetaModel->getAllByFamilia($_SESSION['id_familia']);
        require_once 'views/tarjetas/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->tarjetaModel->create(
                $_SESSION['id_familia'],
                $_POST['nombre_banco'],
                $_POST['limite_total'],
                $_POST['fecha_corte'],
                $_POST['fecha_pago']
            );
            echo json_encode(['success' => $result]);
        }
    }

    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->tarjetaModel->update(
                $_POST['id'],
                $_POST['nombre_banco'],
                $_POST['limite_total'],
                $_POST['fecha_corte'],
                $_POST['fecha_pago'],
                $_SESSION['id_familia']
            );
            echo json_encode(['success' => $result]);
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? null;
            $result = $this->tarjetaModel->delete($id, $_SESSION['id_familia']);
            echo json_encode(['success' => $result]);
        }
    }

    public function verCompras() {
        $id_tarjeta = $_GET['id'] ?? 0;
        $compras = $this->compraModel->getByTarjeta($id_tarjeta);
        require_once 'views/tarjetas/compras.php';
    }

    public function agregarCompra() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_tarjeta = $_POST['id_tarjeta'];
            $descripcion = $_POST['descripcion'];
            $monto_total = $_POST['monto_total'];
            $cuotas = $_POST['cuotas'];
            $fecha_compra = $_POST['fecha_compra'];

            $this->tarjetaModel->getConnection()->beginTransaction();
            try {
                $result = $this->compraModel->create($id_tarjeta, $descripcion, $monto_total, $cuotas, $fecha_compra);
                if ($result) {
                    $stmt = $this->tarjetaModel->getConnection()->prepare("UPDATE tarjetas_credito SET deuda_actual = deuda_actual + ?, cuotas_totales = cuotas_totales + ? WHERE id = ?");
                    $stmt->execute([$monto_total, $cuotas, $id_tarjeta]);
                    $this->tarjetaModel->getConnection()->commit();
                    echo json_encode(['success' => true]);
                } else {
                    throw new Exception('Error al crear compra');
                }
            } catch (Exception $e) {
                $this->tarjetaModel->getConnection()->rollBack();
                echo json_encode(['success' => false]);
            }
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
        $id_tarjeta = $data['id'] ?? null;
        $id_ahorro = $data['id_ahorro'] ?? null;
        if (!$id_tarjeta) {
            echo json_encode(['success' => false, 'message' => 'ID de tarjeta no proporcionado']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $db = $this->tarjetaModel->getConnection();

        try {
            // Obtener la primera cuota pendiente de esta tarjeta
            $stmt = $db->prepare("SELECT ct.*, tc.id_familia, tc.nombre_banco 
                                FROM cuotas_tarjeta ct
                                JOIN tarjetas_credito tc ON ct.id_tarjeta = tc.id
                                WHERE ct.id_tarjeta = ? AND ct.pagado = 0
                                ORDER BY ct.fecha_vencimiento ASC LIMIT 1");
            $stmt->execute([$id_tarjeta]);
            $cuota = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$cuota) {
                throw new Exception('No hay cuotas pendientes para esta tarjeta');
            }
            $monto_cuota = (float)$cuota['monto'];

            // ------------------------------ Pago con caja de ahorro ------------------------------
            if ($id_ahorro) {
                $ahorroModel = new Ahorro();
                $ahorro = $ahorroModel->getById($id_ahorro, $id_familia);
                if (!$ahorro || $ahorro['monto_actual'] < $monto_cuota) {
                    throw new Exception('Saldo insuficiente en la caja de ahorro');
                }
                $retiro = $ahorroModel->retirarDinero($id_ahorro, $monto_cuota, $id_familia);
                if (!$retiro) throw new Exception('Error al retirar dinero de la caja');
                // Marcar cuota como pagada sin afectar saldo familiar
                $db->beginTransaction();
                try {
                    $stmtUpd = $db->prepare("UPDATE cuotas_tarjeta SET pagado = 1 WHERE id = ?");
                    $stmtUpd->execute([$cuota['id']]);
                    // Actualizar compra y tarjeta (contador de cuotas pagadas)
                    $stmtUpd2 = $db->prepare("UPDATE compras_tdc SET cuotas_pagadas = cuotas_pagadas + 1 WHERE id = ?");
                    $stmtUpd2->execute([$cuota['id_compra']]);
                    $stmtUpd3 = $db->prepare("UPDATE tarjetas_credito SET deuda_actual = deuda_actual - ?, cuotas_pagadas = cuotas_pagadas + 1 WHERE id = ?");
                    $stmtUpd3->execute([$monto_cuota, $id_tarjeta]);
                    $db->commit();
                    echo json_encode(['success' => true, 'message' => 'Cuota pagada con caja de ahorro']);
                } catch (Exception $e) {
                    $db->rollBack();
                    throw $e;
                }
                return;
            }

            // ------------------------------ Pago con saldo disponible ------------------------------
            $saldo_actual = $this->familiaModel->getSaldoActual($id_familia);
            if ($saldo_actual < $monto_cuota) {
                throw new Exception("Saldo insuficiente. Saldo actual: $" . number_format($saldo_actual, 2));
            }

            $db->beginTransaction();
            try {
                // 1. Actualizar saldo familiar
                $this->familiaModel->actualizarSaldo($id_familia, -$monto_cuota);
                // 2. Marcar cuota como pagada
                $stmtUpd = $db->prepare("UPDATE cuotas_tarjeta SET pagado = 1 WHERE id = ?");
                $stmtUpd->execute([$cuota['id']]);
                // 3. Actualizar compra y tarjeta (contador de cuotas pagadas y deuda)
                $stmtUpd2 = $db->prepare("UPDATE compras_tdc SET cuotas_pagadas = cuotas_pagadas + 1 WHERE id = ?");
                $stmtUpd2->execute([$cuota['id_compra']]);
                $stmtUpd3 = $db->prepare("UPDATE tarjetas_credito SET deuda_actual = deuda_actual - ?, cuotas_pagadas = cuotas_pagadas + 1 WHERE id = ?");
                $stmtUpd3->execute([$monto_cuota, $id_tarjeta]);
                // 4. Registrar gasto
                $gastoModel = new Gasto();
                $gastoModel->create($id_familia, $monto_cuota, date('Y-m-d'), 'variable', 'Cuota tarjeta ' . $id_tarjeta, 1);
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
        $tarjetas = $this->tarjetaModel->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=tarjetas.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Banco', 'Límite', 'Deuda Actual', 'Corte', 'Pago']);
        foreach ($tarjetas as $row) {
            fputcsv($output, [$row['id'], $row['nombre_banco'], $row['limite_total'], $row['deuda_actual'], $row['fecha_corte'], $row['fecha_pago']]);
        }
        fclose($output);
        exit;
    }
}
?>