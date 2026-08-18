<?php
// scripts/migrar_cuotas.php
require_once '../config/db.php';
$db = Database::getInstance()->getConnection();

// Obtener todos los préstamos con cuotas restantes > 0
$stmt = $db->prepare("SELECT * FROM prestamos WHERE cuotas_restantes > 0");
$stmt->execute();
$prestamos = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($prestamos as $p) {
    $fecha = new DateTime($p['fecha_proximo_pago']);
    for ($i = 0; $i < $p['cuotas_restantes']; $i++) {
        $fecha_vencimiento = $fecha->format('Y-m-d');
        $stmt2 = $db->prepare("INSERT INTO cuotas_prestamo (id_prestamo, fecha_vencimiento, monto, pagado) VALUES (?, ?, ?, 0)");
        $stmt2->execute([$p['id'], $fecha_vencimiento, $p['valor_cuota']]);
        $fecha->modify('+1 month'); // asumimos mensual para préstamos antiguos
    }
}
echo "Migración completada. Se generaron cuotas para " . count($prestamos) . " préstamos.";
?>