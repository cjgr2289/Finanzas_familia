<?php
class ConfiguracionController {
    private $familiaModel;
    private $configCorreoModel;

    public function __construct() {
        if ($_SESSION['rol'] !== 'admin') {
            header('Location: index.php?action=dashboard');
            exit;
        }
        $this->familiaModel = new Familia();
        $this->configCorreoModel = new ConfiguracionCorreo();
    }

    public function index() {
        $id_familia = $_SESSION['id_familia'];
        $saldo_inicial = $this->familiaModel->getSaldoInicial($id_familia);
        $config = $this->configCorreoModel->getConfig();
        if (!$config) {
            $config = [
                'smtp_host' => '',
                'smtp_port' => 587,
                'smtp_user' => '',
                'smtp_password' => '',
                'smtp_encryption' => 'tls',
                'email_from' => '',
                'nombre_from' => 'Finanzas Familiares'
            ];
        }
        require_once 'views/configuracion/index.php';
    }

    public function updateSaldoInicial() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }

        $id_familia = $_SESSION['id_familia'];
        $nuevo_saldo = floatval($_POST['saldo_inicial'] ?? 0);
        if ($nuevo_saldo < 0) {
            echo json_encode(['success' => false, 'message' => 'El saldo no puede ser negativo']);
            return;
        }

        $result = $this->familiaModel->updateSaldoInicial($id_familia, $nuevo_saldo);
        echo json_encode(['success' => $result, 'message' => $result ? 'Saldo inicial actualizado' : 'Error al actualizar']);
    }

    public function updateConfigCorreo() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false]);
            return;
        }
        $data = [
            'smtp_host' => $_POST['smtp_host'],
            'smtp_port' => $_POST['smtp_port'],
            'smtp_user' => $_POST['smtp_user'],
            'smtp_password' => $_POST['smtp_password'],
            'smtp_encryption' => $_POST['smtp_encryption'],
            'email_from' => $_POST['email_from'],
            'nombre_from' => $_POST['nombre_from']
        ];
        $result = $this->configCorreoModel->updateConfig($data);
        echo json_encode(['success' => $result]);
    }

    public function testEmail() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false]);
            return;
        }
        require_once 'config/phpmailer_config.php';
        $config = $this->configCorreoModel->getConfig();
        if (!$config || empty($config['smtp_host'])) {
            echo json_encode(['success' => false, 'message' => 'Configuración SMTP incompleta']);
            return;
        }
        $mailer = new PHPMailerConfig($config);
        $result = $mailer->sendTest($_SESSION['usuario_email'] ?? $_SESSION['email']);
        echo json_encode(['success' => $result]);
    }
}
?>