<?php
class IngresoController {
    private $model;
    private $familiaModel;

    public function __construct() {
        $this->model = new Ingreso();
        $this->familiaModel = new Familia();
    }

    public function index() {
        $todos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        $ingresos_pendientes_mes_actual = [];
        $ingresos_pendientes_futuros = [];
        $ingresos_recibidos = [];

        $hoy = new DateTime();
        $anio_actual = $hoy->format('Y');
        $mes_actual = $hoy->format('m');

        foreach ($todos as $i) {
            if ($i['recibido']) {
                $ingresos_recibidos[] = $i;
            } else {
                $fecha_ingreso = new DateTime($i['fecha']);
                if ($fecha_ingreso->format('Y') == $anio_actual && $fecha_ingreso->format('m') == $mes_actual) {
                    $ingresos_pendientes_mes_actual[] = $i;
                } elseif ($fecha_ingreso > $hoy) {
                    $ingresos_pendientes_futuros[] = $i;
                } else {
                    $ingresos_pendientes_mes_actual[] = $i;
                }
            }
        }

        require_once 'views/ingresos/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = $_POST['tipo'];
            $meses = isset($_POST['meses']) ? (int)$_POST['meses'] : 1;
            $recibido = isset($_POST['recibido']) ? 1 : 0;

            if ($tipo == 'fijo' && $meses > 1) {
                $result = $this->model->createRecurrente(
                    $_SESSION['id_familia'],
                    $_POST['monto'],
                    $_POST['fecha'],
                    $tipo,
                    $_POST['descripcion'],
                    $_POST['periodicidad'],
                    $recibido,
                    $meses
                );
            } else {
                $result = $this->model->create(
                    $_SESSION['id_familia'],
                    $_POST['monto'],
                    $_POST['fecha'],
                    $tipo,
                    $_POST['descripcion'],
                    $_POST['periodicidad'],
                    $recibido
                );
            }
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
                $_POST['monto'],
                $_POST['fecha'],
                $_POST['tipo'],
                $_POST['descripcion'],
                $_POST['periodicidad'],
                isset($_POST['recibido']) ? 1 : 0,
                $_SESSION['id_familia']
            );
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        } else {
            http_response_code(405);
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

    public function marcarRecibido() {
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

        // Obtener el ingreso para saber el monto y si ya está recibido
        $ingreso = $this->model->getById($id, $_SESSION['id_familia']);
        if (!$ingreso) {
            echo json_encode(['success' => false, 'message' => 'Ingreso no encontrado']);
            return;
        }
        if ($ingreso['recibido']) {
            echo json_encode(['success' => false, 'message' => 'El ingreso ya está marcado como recibido']);
            return;
        }

        $monto = (float)$ingreso['monto'];
        $id_familia = $_SESSION['id_familia'];

        // Iniciar transacción
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            // 1. Actualizar el saldo actual de la familia (sumar el monto)
            $actualizado = $this->familiaModel->actualizarSaldo($id_familia, $monto);
            if (!$actualizado) {
                throw new Exception('Error al actualizar el saldo de la familia');
            }

            // 2. Marcar el ingreso como recibido
            $result = $this->model->marcarRecibido($id, $id_familia);
            if (!$result) {
                throw new Exception('Error al marcar el ingreso como recibido');
            }

            $db->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function exportCSV() {
        $ingresos = $this->model->getAllByFamilia($_SESSION['id_familia']);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=ingresos.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Monto', 'Fecha', 'Tipo', 'Descripción', 'Periodicidad', 'Recibido']);
        foreach ($ingresos as $row) {
            fputcsv($output, [$row['id'], $row['monto'], $row['fecha'], $row['tipo'], $row['descripcion'], $row['periodicidad'], $row['recibido'] ? 'Sí' : 'No']);
        }
        fclose($output);
        exit;
    }
}
?>