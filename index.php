<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'config/db.php';

spl_autoload_register(function ($class) {
    $paths = ['models/', 'controllers/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$action = $_GET['action'] ?? 'login';

// Si el usuario ya está logueado, no puede acceder a login/register
if (isset($_SESSION['usuario_id']) && in_array($action, ['login', 'register'])) {
    header('Location: index.php?action=dashboard');
    exit;
}

// Si no está logueado y la acción no es pública, redirigir a login
$publicActions = ['login', 'register', 'doLogin', 'doRegister', 'recuperar', 'solicitarRecuperacion', 'restablecer', 'restablecerPassword'];
if (!isset($_SESSION['usuario_id']) && !in_array($action, $publicActions)) {
    header('Location: index.php?action=login');
    exit;
}

// Enrutamiento
switch ($action) {
    // Autenticación
    case 'login': (new AuthController())->showLogin(); break;
    case 'register': (new AuthController())->showRegister(); break;
    case 'doLogin': (new AuthController())->login(); break;
    case 'doRegister': (new AuthController())->register(); break;
    case 'logout': (new AuthController())->logout(); break;

    // Recuperación de contraseña
    case 'recuperar': (new RecuperacionController())->showRecuperar(); break;
    case 'solicitarRecuperacion': (new RecuperacionController())->solicitarRecuperacion(); break;
    case 'restablecer': (new RecuperacionController())->showRestablecer(); break;
    case 'restablecerPassword': (new RecuperacionController())->restablecerPassword(); break;

    // Dashboard
    case 'dashboard': (new DashboardController())->index(); break;
    case 'toggleDarkMode': (new DashboardController())->toggleDarkMode(); break;
    
    // Ingresos
    case 'ingresos': (new IngresoController())->index(); break;
    case 'ingresoCreate': (new IngresoController())->create(); break;
    case 'ingresoEdit': (new IngresoController())->edit(); break;
    case 'ingresoDelete': (new IngresoController())->delete(); break;
    case 'ingresoExport': (new IngresoController())->exportCSV(); break;
    case 'ingresoRecibir': $controller = new IngresoController(); $controller->marcarRecibido(); break;
    
    // Gastos
    case 'gastos': (new GastoController())->index(); break;
    case 'gastoCreate': (new GastoController())->create(); break;
    case 'gastoEdit': (new GastoController())->edit(); break;
    case 'gastoDelete': (new GastoController())->delete(); break;
    case 'gastoExport': (new GastoController())->exportCSV(); break;
   /*  case 'gastoPagar':$controller = new GastoController();$controller->pagar();break; */
    case 'gastoPagar': (new GastoController())->marcarPagado(); break;
    case 'gastoPagarConAhorro': (new GastoController())->pagarGastoConAhorro(); break;

    // Servicios
    case 'servicios': (new ServicioController())->index(); break;
    case 'servicioCreate': (new ServicioController())->create(); break;
    case 'servicioEdit': (new ServicioController())->edit(); break;
    case 'servicioDelete': (new ServicioController())->delete(); break;
    case 'servicioExport': (new ServicioController())->exportCSV(); break;
    case 'servicioPagar': (new ServicioController())->marcarPagado(); break;
    
    // Tarjetas de Crédito
    case 'tarjetas': (new TarjetaController())->index(); break;
    case 'tarjetaCreate': (new TarjetaController())->create(); break;
    case 'tarjetaEdit': (new TarjetaController())->edit(); break;
    case 'tarjetaDelete': (new TarjetaController())->delete(); break;
    case 'tarjetaExport': (new TarjetaController())->exportCSV(); break;
    case 'compras': (new TarjetaController())->verCompras(); break;
    case 'compraCreate': (new TarjetaController())->agregarCompra(); break;
    case 'pagarCuota': (new TarjetaController())->pagarCuota(); break;
    
    // Préstamos
    case 'prestamos': (new PrestamoController())->index(); break;
    case 'prestamoCreate': (new PrestamoController())->create(); break;
    case 'prestamoEdit': (new PrestamoController())->edit(); break;
    case 'prestamoDelete': (new PrestamoController())->delete(); break;
    case 'prestamoExport': (new PrestamoController())->exportCSV(); break;
    case 'pagarCuotaPrestamo': (new PrestamoController())->pagarCuota(); break;
    case 'getPrestamo': $controller = new PrestamoController(); $controller->getPrestamo(); break;
    // Hipotecas (similar a préstamos)
    case 'hipotecas': (new HipotecaController())->index(); break;
    case 'hipotecaCreate': (new HipotecaController())->create(); break;
    case 'hipotecaEdit': (new HipotecaController())->edit(); break;
    case 'hipotecaDelete': (new HipotecaController())->delete(); break;
    case 'hipotecaExport': (new HipotecaController())->exportCSV(); break;
    case 'pagarCuotaHipoteca': (new HipotecaController())->pagarCuota(); break;
    
    // Ahorros
    case 'ahorros': (new AhorroController())->index(); break;
    case 'ahorroCreate': (new AhorroController())->create(); break;
    case 'ahorroEdit': (new AhorroController())->edit(); break;
    case 'ahorroDelete': (new AhorroController())->delete(); break;
    case 'ahorroExport': (new AhorroController())->exportCSV(); break;
    case 'ahorroAgregar': (new AhorroController())->agregarDinero(); break;
    case 'ahorroRetirar': (new AhorroController())->retirarDinero(); break;

    // configuración
case 'configuracion':
    $controller = new ConfiguracionController();
    $controller->index();
    break;
case 'configUpdate':
    $controller = new ConfiguracionController();
    $controller->update();
    break;
case 'testEmail':
    $controller = new ConfiguracionController();
    $controller->testEmail();
    break;
case 'updateSaldoInicial':
    $controller = new ConfiguracionController();
    $controller->updateSaldoInicial();
    break;
    
    default: header('Location: index.php?action=dashboard'); break;


}
?>