<?php
class GastoController {
    private $model;
    private $familiaModel;

    public function __construct() {
        $this->model = new Gasto();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $todos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        $gastos_pendientes_mes_actual = [];
        $gastos_pendientes_futuros = [];
        $gastos_pagados = [];

        $hoy = new DateTime();
        $anio_actual = $hoy->format('Y');
        $mes_actual = $hoy->format('m');

        foreach ($todos as $g) {
            if ($g['pagado']) {
                $gastos_pagados[] = $g;
            } else {
                $fecha_gasto = new DateTime($g['fecha']);
                if ($fecha_gasto->format('Y') == $anio_actual && $fecha_gasto->format('m') == $mes_actual) {
                    $gastos_pendientes_mes_actual[] = $g;
                } elseif ($fecha_gasto > $hoy) {
                    $gastos_pendientes_futuros[] = $g;
                } else {
                    $gastos_pendientes_mes_actual[] = $g;
                }
            }
        }

        require_once 'views/gastos/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $categoria = $_POST['categoria'];
        $id_ahorro = ($categoria == 'ahorro' && !empty($_POST['id_ahorro'])) ? $_POST['id_ahorro'] : null;
        $meses = isset($_POST['meses']) ? (int)$_POST['meses'] : 1;
        $pagado = isset($_POST['pagado']) ? 1 : 0;
        $monto = (float)$_POST['monto'];
        $id_familia = $_SESSION['id_familia'];

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            if ($categoria == 'fijo' && $meses > 1) {
                $result = $this->model->createRecurrente(
                    $id_familia,
                    $monto,
                    $_POST['fecha'],
                    $categoria,
                    $_POST['descripcion'],
                    $pagado,
                    $id_ahorro,
                    $meses
                );
            } else {
                $result = $this->model->create(
                    $id_familia,
                    $monto,
                    $_POST['fecha'],
                    $categoria,
                    $_POST['descripcion'],
                    $pagado,
                    $id_ahorro
                );
            }

            if (!$result) {
                throw new Exception('Error al crear el gasto');
            }

            // Si el gasto se crea como pagado, restar del saldo actual (aplica para cualquier categoría, incluyendo ahorro)
            if ($pagado == 1) {
                $actualizado = $this->familiaModel->actualizarSaldo($id_familia, -$monto);
                if (!$actualizado) {
                    throw new Exception('Error al actualizar el saldo');
                }
            }

            $db->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $id = $_POST['id'];
        $monto = (float)$_POST['monto'];
        $pagado_nuevo = isset($_POST['pagado']) ? 1 : 0;
        $id_familia = $_SESSION['id_familia'];

        // Obtener el estado actual del gasto (antes de editar)
        $gasto_actual = $this->model->getById($id, $id_familia);
        if (!$gasto_actual) {
            echo json_encode(['success' => false, 'message' => 'Gasto no encontrado']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            // Actualizar el gasto
            $result = $this->model->update(
                $id,
                $monto,
                $_POST['fecha'],
                $_POST['categoria'],
                $_POST['descripcion'],
                $pagado_nuevo,
                $id_familia
            );
            if (!$result) {
                throw new Exception('Error al actualizar el gasto');
            }

            // Ajustar el saldo según el cambio de estado pagado
            $pagado_anterior = $gasto_actual['pagado'];
            if ($pagado_anterior == 0 && $pagado_nuevo == 1) {
                // Se pagó ahora: restar del saldo
                $this->familiaModel->actualizarSaldo($id_familia, -$monto);
            } elseif ($pagado_anterior == 1 && $pagado_nuevo == 0) {
                // Se desmarcó como pagado: sumar al saldo (devolver dinero)
                $this->familiaModel->actualizarSaldo($id_familia, +$monto);
            } elseif ($pagado_anterior == 1 && $pagado_nuevo == 1 && $monto != $gasto_actual['monto']) {
                // Cambió el monto pero sigue pagado: ajustar la diferencia
                $diferencia = $gasto_actual['monto'] - $monto; // si el nuevo monto es menor, diferencia positiva (devolver)
                $this->familiaModel->actualizarSaldo($id_familia, $diferencia);
            }

            $db->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $db->rollBack();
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

        $id_familia = $_SESSION['id_familia'];
        $gasto = $this->model->getById($id, $id_familia);
        if (!$gasto) {
            echo json_encode(['success' => false, 'message' => 'Gasto no encontrado']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            // Si el gasto estaba pagado, devolver el dinero al saldo antes de eliminar
            if ($gasto['pagado'] == 1) {
                $this->familiaModel->actualizarSaldo($id_familia, +$gasto['monto']);
            }
            $result = $this->model->delete($id, $id_familia);
            if (!$result) {
                throw new Exception('Error al eliminar el gasto');
            }
            $db->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function marcarPagado() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $gasto = $this->model->getById($id, $id_familia);
        if (!$gasto) {
            echo json_encode(['success' => false, 'message' => 'Gasto no encontrado']);
            return;
        }
        if ($gasto['pagado'] == 1) {
            echo json_encode(['success' => false, 'message' => 'El gasto ya está pagado']);
            return;
        }

        // Llamar al modelo, que manejará toda la lógica (incluyendo saldo) dentro de una transacción
        $result = $this->model->marcarPagado($id, $id_familia);
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Gasto marcado como pagado']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo pagar el gasto']);
        }
    }

    public function pagarGastoConAhorro() {
        ob_clean();
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id_gasto = $data['id'] ?? null;
        $id_ahorro = $data['id_ahorro'] ?? null;
        if (!$id_gasto) {
            echo json_encode(['success' => false, 'message' => 'ID de gasto no proporcionado']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $gasto = $this->model->getById($id_gasto, $id_familia);
        if (!$gasto) {
            echo json_encode(['success' => false, 'message' => 'Gasto no encontrado']);
            return;
        }
        if ($gasto['pagado'] == 1) {
            echo json_encode(['success' => false, 'message' => 'El gasto ya está pagado']);
            return;
        }

        $monto = (float)$gasto['monto'];
        $categoria = $gasto['categoria'];
        $db = Database::getInstance()->getConnection();

        try {
            // ------------------------------ Pago con caja de ahorro ------------------------------
            if ($id_ahorro) {
                $ahorroModel = new Ahorro();
                $ahorro = $ahorroModel->getById($id_ahorro, $id_familia);
                if (!$ahorro || $ahorro['monto_actual'] < $monto) {
                    throw new Exception('Saldo insuficiente en la caja de ahorro seleccionada');
                }
                $retiro = $ahorroModel->retirarDinero($id_ahorro, $monto, $id_familia);
                if (!$retiro) throw new Exception('Error al retirar dinero de la caja');

                // Marcar gasto como pagado (no tocar saldo familiar porque el dinero ya estaba apartado)
                $db->beginTransaction();
                try {
                    $stmt = $db->prepare("UPDATE gastos SET pagado = 1 WHERE id = ?");
                    $stmt->execute([$id_gasto]);
                    // Si el gasto es de tipo ahorro, también debería actualizar la caja (ya se retiró, pero la lógica de ahorro no aplica aquí porque el gasto "ahorro" ya se crea con pagado=1)
                    $db->commit();
                } catch (Exception $e) {
                    $db->rollBack();
                    throw new Exception('Error al marcar el gasto como pagado');
                }
                echo json_encode(['success' => true, 'message' => 'Gasto pagado con caja de ahorro']);
                return;
            }

            // ------------------------------ Pago con saldo disponible ------------------------------
            $saldo_actual = $this->familiaModel->getSaldoActual($id_familia);
            if ($saldo_actual < $monto) {
                throw new Exception("Saldo insuficiente. Saldo actual: $" . number_format($saldo_actual, 2));
            }

            $db->beginTransaction();
            try {
                // 1. Actualizar saldo familiar
                $this->familiaModel->actualizarSaldo($id_familia, -$monto);
                // 2. Marcar gasto como pagado (sin volver a descontar saldo, porque ya lo hicimos)
                $stmt = $db->prepare("UPDATE gastos SET pagado = 1 WHERE id = ?");
                $stmt->execute([$id_gasto]);
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Gasto pagado correctamente']);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function exportCSV() {
        $gastos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=gastos.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Monto', 'Fecha', 'Categoría', 'Descripción', 'Pagado', 'ID Ahorro']);
        foreach ($gastos as $row) {
            fputcsv($output, [$row['id'], $row['monto'], $row['fecha'], $row['categoria'], $row['descripcion'], $row['pagado'] ? 'Sí' : 'No', $row['id_ahorro'] ?? '']);
        }
        fclose($output);
        exit;
    }
}
?>