<?php
class RecuperacionController {
    private $usuarioModel;
    private $recuperacionModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->recuperacionModel = new Recuperacion();
    }

    public function showRecuperar() {
        require_once 'views/auth/recuperar.php';
    }

    public function solicitarRecuperacion() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=recuperar');
            return;
        }

        $email = trim($_POST['email'] ?? '');
        if (empty($email)) {
            $_SESSION['error'] = 'Ingresa tu correo electrónico';
            header('Location: index.php?action=recuperar');
            return;
        }

        $usuario = $this->usuarioModel->findByEmail($email);
        if (!$usuario) {
            $_SESSION['email_no_registrado'] = $email;
            header('Location: index.php?action=recuperar&error=no_registrado');
            return;
        }

        // Generar token usando el email
        $token = $this->recuperacionModel->crearToken($email);
        $enlace = "http://" . $_SERVER['HTTP_HOST'] . "/project/index.php?action=restablecer&token=" . $token;

        // Configuración de correo
        $config = require_once 'config/mail_config.php';
        require_once 'config/phpmailer_config.php';
        $mailer = new PHPMailerConfig($config);
        
        // En controllers/RecuperacionController.php, dentro de solicitarRecuperacion():
        $asunto = 'Restablece tu contraseña - Finanzas Familiares';
        $cuerpo = "<!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; color: #333;'>
            <div style='text-align: center; border-bottom: 2px solid #2a5298; padding-bottom: 10px;'>
                <h2 style='color: #2a5298;'>Finanzas Familiares</h2>
            </div>
            <p>Estimado/a <strong>{$usuario['nombre']}</strong>,</p>
            <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta.</p>
            <p>Si fuiste tú, haz clic en el siguiente botón para crear una nueva contraseña (válido por <strong>30 minutos</strong>):</p>
            <div style='text-align: center; margin: 30px 0;'>
                <a href='{$enlace}' style='background-color: #2a5298; color: white; padding: 12px 24px; text-decoration: none; border-radius: 40px; display: inline-block;'>Restablecer contraseña</a>
            </div>
            <p>Si el botón no funciona, copia y pega este enlace en tu navegador:<br>
            <a href='{$enlace}' style='color: #2a5298;'>{$enlace}</a></p>
            <hr style='margin: 20px 0;'>
            <p style='font-size: 12px; color: #999;'>Si no solicitaste este cambio, ignora este mensaje. Tu contraseña actual seguirá siendo válida.</p>
            <p style='font-size: 12px; color: #999;'>Este es un correo automático, por favor no respondas.</p>
        </body>
        </html>";

        if ($mailer->sendMail($email, $asunto, $cuerpo)) {
            $_SESSION['success'] = 'Te hemos enviado un correo con las instrucciones.';
        } else {
            $_SESSION['error'] = 'No se pudo enviar el correo. Intenta más tarde.';
        }
        header('Location: index.php?action=recuperar');
    }

    public function showRestablecer() {
        $token = $_GET['token'] ?? '';
        if (empty($token)) {
            $_SESSION['error'] = 'Token no válido';
            header('Location: index.php?action=login');
            return;
        }

        $valido = $this->recuperacionModel->validarToken($token);
        if (!$valido) {
            $_SESSION['error'] = 'El enlace ha expirado o ya fue utilizado. Solicita un nuevo restablecimiento.';
            header('Location: index.php?action=recuperar');
            return;
        }

        require_once 'views/auth/restablecer.php';
    }

    public function restablecerPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            return;
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        // Validar fortaleza de contraseña
        $pattern = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        if (!preg_match($pattern, $password)) {
            $_SESSION['error'] = 'La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un carácter especial.';
            header("Location: index.php?action=restablecer&token=$token");
            return;
        }
        if ($password !== $confirm) {
            $_SESSION['error'] = 'Las contraseñas no coinciden';
            header("Location: index.php?action=restablecer&token=$token");
            return;
        }

        $valido = $this->recuperacionModel->validarToken($token);
        if (!$valido) {
            $_SESSION['error'] = 'El enlace ha expirado o ya fue utilizado';
            header('Location: index.php?action=recuperar');
            return;
        }

        $email = $valido['email'];
        $usuario = $this->usuarioModel->findByEmail($email);
        if (!$usuario) {
            $_SESSION['error'] = 'Usuario no encontrado';
            header('Location: index.php?action=login');
            return;
        }

        $usuario_id = $usuario['id'];
        $actualizado = $this->usuarioModel->actualizarPassword($usuario_id, $password);
        if ($actualizado) {
            $this->recuperacionModel->marcarUsado($token);
            $_SESSION['success'] = 'Contraseña actualizada correctamente. Ahora puedes iniciar sesión.';
            header('Location: index.php?action=login');
        } else {
            $_SESSION['error'] = 'Error al actualizar la contraseña. Intenta de nuevo.';
            header("Location: index.php?action=restablecer&token=$token");
        }
    }
}
?>