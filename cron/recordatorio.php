<?php
// cron/recordatorios.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/phpmailer_config.php';
spl_autoload_register(function ($class) {
    $paths = [__DIR__ . '/../models/', __DIR__ . '/../controllers/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) require_once $file;
    }
});

$configModel = new ConfiguracionCorreo();
$config = $configModel->getConfig();
if (!$config) {
    error_log("No hay configuración SMTP. No se enviarán recordatorios.");
    exit;
}

$mailer = new PHPMailerConfig($config);
$fecha = date('Y-m-d');
$fecha_limite = date('Y-m-d', strtotime('+3 days')); // A 3 días vista

// Obtener todos los pagos que vencen exactamente en 3 días
$db = Database::getInstance()->getConnection();
$pagos = [];

// Servicios
$stmt = $db->prepare("SELECT s.*, u.email FROM servicios s JOIN familias f ON s.id_familia = f.id JOIN usuarios u ON u.id_familia = f.id WHERE u.rol = 'admin' AND s.pagado = 0 AND s.fecha_vencimiento = ?");
$stmt->execute([$fecha_limite]);
$pagos = array_merge($pagos, $stmt->fetchAll(PDO::FETCH_ASSOC));

// Préstamos
$stmt = $db->prepare("SELECT p.*, u.email FROM prestamos p JOIN familias f ON p.id_familia = f.id JOIN usuarios u ON u.id_familia = f.id WHERE u.rol = 'admin' AND p.cuotas_restantes > 0 AND p.fecha_proximo_pago = ?");
$stmt->execute([$fecha_limite]);
$pagos = array_merge($pagos, $stmt->fetchAll(PDO::FETCH_ASSOC));

// Hipotecas (similar)
$stmt = $db->prepare("SELECT h.*, u.email FROM hipotecas h JOIN familias f ON h.id_familia = f.id JOIN usuarios u ON u.id_familia = f.id WHERE u.rol = 'admin' AND h.cuotas_restantes > 0 AND h.fecha_proximo_pago = ?");
$stmt->execute([$fecha_limite]);
$pagos = array_merge($pagos, $stmt->fetchAll(PDO::FETCH_ASSOC));

// Tarjetas: cuotas que vencen en esa fecha (cálculo complejo, lo simplificamos asumiendo que `fecha_pago` es el día del mes y la cuota vence ese día)
$stmt = $db->prepare("SELECT tc.id, tc.nombre_banco, tc.fecha_pago, tc.id_familia, u.email,
    (SELECT SUM(c.monto_total / c.cuotas_totales) FROM compras_tdc c WHERE c.id_tarjeta = tc.id AND c.cuotas_pagadas < c.cuotas_totales) as monto_cuota
    FROM tarjetas_credito tc
    JOIN familias f ON tc.id_familia = f.id
    JOIN usuarios u ON u.id_familia = f.id
    WHERE u.rol = 'admin' AND tc.deuda_actual > 0 AND tc.fecha_pago = DAY(?)");
$stmt->execute([$fecha_limite]);
$tarjetas = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($tarjetas as $t) {
    if ($t['monto_cuota'] > 0) {
        $pagos[] = [
            'nombre' => 'Tarjeta ' . $t['nombre_banco'],
            'monto' => $t['monto_cuota'],
            'email' => $t['email'],
            'fecha_vencimiento' => $fecha_limite
        ];
    }
}

// Enviar correos
$sent = 0;
foreach ($pagos as $pago) {
    $subject = "Recordatorio: {$pago['nombre']} vence en 3 días";
    $body = "<p>Hola,</p><p>El pago de <strong>{$pago['nombre']}</strong> por <strong>\${$pago['monto']}</strong> vence el día {$pago['fecha_vencimiento']}.</p><p>Por favor, ingresa al sistema para realizarlo.</p><p><a href='http://tusitio.com/index.php?action=dashboard'>Ir al panel</a></p>";
    if ($mailer->sendMail($pago['email'], $subject, $body)) $sent++;
}
error_log("Recordatorios enviados: $sent de " . count($pagos));
?>