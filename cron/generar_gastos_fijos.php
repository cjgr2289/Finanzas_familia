<?php
// cron/generar_gastos_fijos.php
require_once '../config/db.php';
spl_autoload_register(function ($class) {
    $paths = ['../models/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$gastoFijoModel = new GastoFijo();
$familiaModel = new Familia(); // necesitas un método para obtener todas las familias

// Obtener todas las familias
$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT id FROM familias");
$familias = $stmt->fetchAll(PDO::FETCH_ASSOC);

$mes_actual = date('m');
$anio_actual = date('Y');
$primer_dia_mes = date('Y-m-01');

foreach ($familias as $familia) {
    // Verificar si ya se generaron este mes (usando tabla control_recurrencia)
    $stmt2 = $db->prepare("SELECT ultimo_mes_generado FROM control_recurrencia WHERE id_familia = ?");
    $stmt2->execute([$familia['id']]);
    $control = $stmt2->fetch(PDO::FETCH_ASSOC);
    if ($control && $control['ultimo_mes_generado'] == $primer_dia_mes) {
        continue; // ya se generó este mes
    }
    // Generar gastos fijos para esta familia
    $creados = $gastoFijoModel->generarGastosMensuales($familia['id'], $mes_actual, $anio_actual);
    // Actualizar control
    if ($control) {
        $stmt3 = $db->prepare("UPDATE control_recurrencia SET ultimo_mes_generado = ? WHERE id_familia = ?");
        $stmt3->execute([$primer_dia_mes, $familia['id']]);
    } else {
        $stmt3 = $db->prepare("INSERT INTO control_recurrencia (id_familia, ultimo_mes_generado) VALUES (?, ?)");
        $stmt3->execute([$familia['id'], $primer_dia_mes]);
    }
    echo "Generados $creados gastos fijos para familia {$familia['id']}\n";
}