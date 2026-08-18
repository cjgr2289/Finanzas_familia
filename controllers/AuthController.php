<?php
class AuthController {
    private $usuarioModel;
    private $familiaModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->familiaModel = new Familia();
    }

    public function showLogin() {
        require_once 'views/auth/login.php';
    }

    public function showRegister() {
        require_once 'views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Todos los campos son obligatorios';
            header('Location: index.php?action=login');
            return;
        }

        $usuario = $this->usuarioModel->findByEmail($email);
        if (!$usuario || !password_verify($password, $usuario['password_hash'])) {
            $_SESSION['error'] = 'Email o contraseña incorrectos';
            header('Location: index.php?action=login');
            return;
        }

        $familiaModel = new Familia();
        $nombre_familia = $familiaModel->getNombreFamilia($usuario['id_familia']);
        $_SESSION['nombre_familia'] = $nombre_familia;

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['id_familia'] = $usuario['id_familia'];
        $_SESSION['rol'] = $usuario['rol'];

        header('Location: index.php?action=dashboard');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=register');
            return;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $nombre_familia = trim($_POST['nombre_familia'] ?? '');
        $cantidad_integrantes = (int)($_POST['cantidad_integrantes'] ?? 1);
        $responsable_nombre = trim($_POST['responsable_nombre'] ?? '');
        $identificacion = trim($_POST['identificacion_responsable'] ?? '');

        // Validar campos vacíos
        if (empty($nombre) || empty($email) || empty($password) || empty($nombre_familia) || empty($responsable_nombre) || empty($identificacion)) {
            $_SESSION['error'] = 'Todos los campos son obligatorios';
            header('Location: index.php?action=register');
            return;
        }

        // Validar longitud contraseña
        if (strlen($password) < 6) {
            $_SESSION['error'] = 'La contraseña debe tener al menos 6 caracteres';
            header('Location: index.php?action=register');
            return;
        }

        // Validar coincidencia de contraseñas
        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Las contraseñas no coinciden';
            header('Location: index.php?action=register');
            return;
        }

        // Validar email único
        if ($this->usuarioModel->findByEmail($email)) {
            $_SESSION['error'] = 'El correo electrónico ya está registrado. <a href="index.php?action=login">Inicia sesión aquí</a>';
            header('Location: index.php?action=register');
            return;
        }

        // Validar identificación única (nueva mejora)
        if ($this->familiaModel->existeIdentificacion($identificacion)) {
            $_SESSION['error'] = 'La identificación del responsable ya está asociada a una familia. Si crees que es un error, contacta al administrador.';
            header('Location: index.php?action=register');
            return;
        }

        // Crear familia y usuario
        $id_familia = $this->familiaModel->create($nombre_familia, $cantidad_integrantes, $responsable_nombre, $identificacion);
        $creado = $this->usuarioModel->create($id_familia, $nombre, $email, $password, 'admin');

        if ($creado) {
            $_SESSION['success'] = 'Registro exitoso. Ahora puedes iniciar sesión.';
            header('Location: index.php?action=login');
        } else {
            $_SESSION['error'] = 'Error al registrar. Intenta de nuevo.';
            header('Location: index.php?action=register');
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
    }
}
?>