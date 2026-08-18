<?php
// controllers/DashboardController.php
class DashboardController {
    private $usuarioModel;
    private $familiaModel;
    private $ingresoModel;
    private $gastoModel;
    private $servicioModel;
    private $tarjetaModel;
    private $prestamoModel;
    private $hipotecaModel;

    public function __construct() {
        $this->usuarioModel   = new Usuario();
        $this->familiaModel   = new Familia();
        $this->ingresoModel   = new Ingreso();
        $this->gastoModel     = new Gasto();
        $this->servicioModel  = new Servicio();
        $this->tarjetaModel   = new TarjetaCredito();
        $this->prestamoModel  = new Prestamo();
        $this->hipotecaModel  = new Hipoteca();
    }

    // ============================================================
    //  BALANCE REAL ACUMULATIVO (ingresos recibidos - gastos pagados - deudas pendientes)
    // ============================================================
    public function calcularBalanceActual($id_familia) {
        $saldo_inicial = $this->familiaModel->getSaldoInicial($id_familia);
        $total_ingresos = $this->ingresoModel->getSumHastaFecha($id_familia, true) ?: 0;
        $total_gastos   = $this->gastoModel->getSumPagadosHastaFecha($id_familia) ?: 0;

        // Deudas pendientes (cuotas futuras no pagadas)
        $deudas_prestamos = $this->prestamoModel->getCuotasPendientesTotales($id_familia);
        $deudas_hipotecas = $this->hipotecaModel->getCuotasPendientesTotales($id_familia);
        $deudas_servicios = $this->servicioModel->getServiciosPendientesTotales($id_familia);
        $deudas_tarjetas  = $this->tarjetaModel->getCuotasPendientesTotales($id_familia);

        $total_deudas = $deudas_prestamos + $deudas_hipotecas + $deudas_servicios + $deudas_tarjetas;
        $balance = $saldo_inicial + $total_ingresos - ($total_gastos + $total_deudas);
        return max(0, $balance);
    }

    // ============================================================
    //  DATOS PARA EL GRÁFICO (6 meses)
    // ============================================================
    private function getDatosGrafico($id_familia) {
        $meses   = [];
        $ingresos_mensuales = [];
        $gastos_mensuales   = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = strtotime("-$i months");
            $year  = date('Y', $fecha);
            $month = date('m', $fecha);
            $meses[] = date('M Y', $fecha);
            $ingresos_mensuales[] = $this->ingresoModel->getSumByMonth($id_familia, $year, $month, true) ?: 0;
            $gastos_mensuales[]   = $this->gastoModel->getSumPaidByMonth($id_familia, $year, $month) ?: 0;
        }
        return ['meses' => $meses, 'ingresos' => $ingresos_mensuales, 'gastos' => $gastos_mensuales];
    }

    // ============================================================
    //  EVENTOS DEL CALENDARIO (mes seleccionado)
    // ============================================================
    private function getEventosMes($id_familia, $year, $month) {
        $eventos = [];
        $hoy = strtotime(date('Y-m-d'));

        // Ingresos
        $ingresos = $this->ingresoModel->getIngresosPorMes($id_familia, $year, $month);
        foreach ($ingresos as $i) {
            $fecha = $i['fecha'];
            $recibido = $i['recibido'];
            $fecha_ts = strtotime($fecha);
            if ($recibido) {
                $colorBase = 'ingreso-recibido';
            } elseif ($fecha_ts < $hoy) {
                $colorBase = 'ingreso-pendiente-vencido';
            } else {
                $colorBase = 'ingreso-pendiente-futuro';
            }
            $eventos[$fecha][] = [
                'tipo'        => 'ingreso',
                'descripcion' => $i['descripcion'],
                'monto'       => $i['monto'],
                'colorBase'   => $colorBase,
                'icono'       => '💰',
                'id'         => $i['id']
            ];
        }

        // Servicios
        $servicios = $this->servicioModel->getServiciosPorMes($id_familia, $year, $month);
        foreach ($servicios as $s) {
            $fecha = $s['fecha_vencimiento'];
            $pagado = $s['pagado'];
            $colorBase = $pagado ? 'servicio-pagado' : 'servicio-pendiente';
            $eventos[$fecha][] = [
                'tipo'        => 'servicio',
                'descripcion' => $s['nombre'],
                'monto'       => $s['monto'],
                'colorBase'   => $colorBase,
                'icono'       => '⚡',
                'id'         => $s['id']
            ];
        }

        // Gastos (no servicios)
        $gastos = $this->gastoModel->getGastosPorMes($id_familia, $year, $month);
        foreach ($gastos as $g) {
            $fecha = $g['fecha'];
            $pagado = $g['pagado'];
            $colorBase = $pagado ? 'gasto-pagado' : 'gasto-pendiente';
            $eventos[$fecha][] = [
                'tipo'        => 'gasto',
                'descripcion' => $g['descripcion'],
                'monto'       => $g['monto'],
                'colorBase'   => $colorBase,
                'icono'       => '📉',
                'id'         => $g['id']

            ];
        }

        // Cuotas de préstamos
        $cuotas_prestamo = $this->prestamoModel->getCuotasPorMes($id_familia, $year, $month);
        foreach ($cuotas_prestamo as $c) {
            $fecha = $c['fecha_vencimiento'] ?? '';
            if (empty($fecha)) continue;
            $eventos[$fecha][] = [
                'tipo'        => 'prestamo',
                'descripcion' => 'Préstamo: ' . ($c['acreedor'] ?? ''),
                'monto'       => $c['monto'] ?? 0,
                'estado'      => 'pendiente',
                'colorBase'   => 'prestamo-pendiente',
                'icono'       => '🏦',
                'id'         => $c['id']

            ];
        }

        // Hipotecas
        $hipotecas_eventos = $this->hipotecaModel->getCuotasPorMes($id_familia, $year, $month);
        foreach ($hipotecas_eventos as $h) {
            $fecha = $h['fecha_proximo_pago'] ?? '';
            if (empty($fecha)) continue;
            $eventos[$fecha][] = [
                'tipo'        => 'hipoteca',
                'descripcion' => 'Hipoteca: ' . ($h['acreedor'] ?? ''),
                'monto'       => $h['valor_cuota'] ?? 0,
                'estado'      => 'pendiente',
                'colorBase'   => 'hipoteca-pendiente',
                'icono'       => '🏠',
                'id'         => $h['id']

            ];
        }

        // Cuotas de tarjetas
    
        $cuotas_tarjeta = $this->tarjetaModel->getCuotasMes($id_familia, $year, $month);
        foreach ($cuotas_tarjeta as $c) {
            $fecha = $c['fecha_vencimiento'];
            $eventos[$fecha][] = [
                'tipo'        => 'tarjeta',
                'descripcion' => 'Tarjeta ' . $c['nombre_banco'],
                'monto'       => $c['monto'],
                'colorBase'   => 'tarjeta-pendiente',
                'icono'       => '💳',
                'id'         => $c['id']

            ];
        } 

        return $eventos;
    }

    // ============================================================
    //  PÁGINA PRINCIPAL (DASHBOARD)
    // ============================================================
    public function index() {
        $id_familia = $_SESSION['id_familia'];
        $year = date('Y');
        $month = date('m');
        $cal_month = isset($_GET['cal_month']) ? (int)$_GET['cal_month'] : (int)date('m');
        $cal_year  = isset($_GET['cal_year'])  ? (int)$_GET['cal_year']  : (int)date('Y');
        if ($cal_month < 1 || $cal_month > 12) $cal_month = (int)date('m');
        if ($cal_year < 2020 || $cal_year > 2100) $cal_year = (int)date('Y');

        // Obtener el saldo actual desde la tabla familias
        $saldo_actual = $this->familiaModel->getSaldoActual($id_familia);
        
        // Asignar a $balance para que la vista lo muestre
        $balance = $saldo_actual;

        // Totales de ingresos y gastos del mes (para gráficos y otras secciones)
        $total_ingresos = $this->ingresoModel->getSumByMonth($id_familia, $year, $month, true) ?: 0;
        $total_gastos   = $this->gastoModel->getSumPaidByMonth($id_familia, $year, $month) ?: 0;

        // Ingresos pendientes vencidos (alerta)
        $ingresosPendientes = $this->ingresoModel->getIngresosPendientesVencidos($id_familia);

        // Tarjetas resumen
        $tarjetas = $this->tarjetaModel->getAllByFamilia($id_familia);
        $tarjetas_resumen = [];
        foreach ($tarjetas as $t) {
            $disponible   = $t['limite_total'] - $t['deuda_actual'];
            $proximo_pago = $this->tarjetaModel->getProximoPago($t['id']);
            $cuota_actual = ($t['cuotas_totales'] > 0 && $t['cuotas_totales'] > $t['cuotas_pagadas']) ? $t['cuotas_pagadas'] + 1 : 0;
            $tarjetas_resumen[] = [
                'nombre'       => $t['nombre_banco'],
                'limite'       => $t['limite_total'],
                'deuda'        => $t['deuda_actual'],
                'disponible'   => $disponible,
                'proximo_pago' => $proximo_pago,
                'cuota_actual' => $cuota_actual,
                'estado'       => $t['deuda_actual'] > 0 ? 'pendiente' : 'pagada'
            ];
        }

        // Próximos pagos (7 días)
        $proximos_pagos = [];
        $servicios = $this->servicioModel->getProximosVencimientos($id_familia, 7);
        foreach ($servicios as $s) {
            $proximos_pagos[] = ['nombre' => $s['nombre'], 'monto' => $s['monto'], 'fecha' => $s['fecha_vencimiento'], 'tipo' => 'servicio', 'id' => $s['id']];
        }
        $cuotas_prestamo = $this->prestamoModel->getProximosPagos($id_familia, 7);
        foreach ($cuotas_prestamo as $c) {
            $proximos_pagos[] = ['nombre' => 'Préstamo: ' . $c['acreedor'], 'monto' => $c['monto'], 'fecha' => $c['fecha_vencimiento'], 'tipo' => 'prestamo', 'id' => $c['id']];
        }
        $cuotas_hipoteca = $this->hipotecaModel->getProximosPagos($id_familia, 7);
        foreach ($cuotas_hipoteca as $h) {
            $proximos_pagos[] = ['nombre' => 'Hipoteca: ' . $h['acreedor'], 'monto' => $h['monto'], 'fecha' => $h['fecha_vencimiento'], 'tipo' => 'hipoteca', 'id' => $h['id']];
        }
        $cuotas_tarjeta = $this->tarjetaModel->getCuotasPendientesProximas($id_familia, 7);
        foreach ($cuotas_tarjeta as $c) {
            $proximos_pagos[] = ['nombre' => 'Tarjeta ' . $c['nombre_banco'] . ' - cuota', 'monto' => $c['monto_cuota'], 'fecha' => $c['fecha_pago'], 'tipo' => 'tarjeta', 'id' => $c['id_tarjeta']];
        }
        usort($proximos_pagos, fn($a,$b) => strtotime($a['fecha']) - strtotime($b['fecha']));

        // Sugerencias inteligentes
        require_once 'models/Sugerencia.php';
        $sugerenciaModel = new Sugerencia();
        $sugerencias = $sugerenciaModel->getSugerencias($id_familia);

        // Datos gráfico
        $datosGrafico = $this->getDatosGrafico($id_familia);

        // Ahorros y gráfico de gastos por categoría
        $ahorros = $this->getAhorrosConProgreso($id_familia);
        $gastosPorCategoria = $this->getGastosPorCategoria($id_familia, $year, $month);
        $total_meta = 0;
        $total_actual = 0;
        foreach ($ahorros as $a) {
            $total_meta += $a['meta'];
            $total_actual += $a['monto_actual'];
        }
        $porcentaje_global = ($total_meta > 0) ? ($total_actual / $total_meta) * 100 : 0;

        // Eventos calendario
        $eventosMes = $this->getEventosMes($id_familia, $cal_year, $cal_month);

        // Modo oscuro
        $modo_oscuro = $this->usuarioModel->getPreferenciaModoOscuro($_SESSION['usuario_id']);

        $estadisticas = $this->getEstadisticasMensuales($id_familia);

        // Obtener nombre de familia (opcional, para usarlo en el sidebar ya está en sesión)
        $nombre_familia = $this->familiaModel->getNombreFamilia($id_familia);
        $_SESSION['nombre_familia'] = $nombre_familia; // para usar en sidebar

        // Cargar la vista
        require_once 'views/dashboard/index.php';
    }

    // ============================================================
    //  MÉTODOS AUXILIARES (ahorros, gráfico categorías)
    // ============================================================
    private function getAhorrosConProgreso($id_familia) {
        $ahorros = (new Ahorro())->getAllByFamilia($id_familia);
        foreach ($ahorros as &$a) {
            $a['porcentaje'] = ($a['meta'] > 0) ? round(($a['monto_actual'] / $a['meta']) * 100, 1) : 0;
        }
        return $ahorros;
    }

    private function getGastosPorCategoria($id_familia, $year, $month) {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT categoria, SUM(monto) as total 
                FROM gastos 
                WHERE id_familia = ? AND pagado = 1 AND YEAR(fecha) = ? AND MONTH(fecha) = ?
                GROUP BY categoria";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id_familia, $year, $month]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $categorias = [];
        $totales = [];
        foreach ($result as $row) {
            $categorias[] = ucfirst($row['categoria']);
            $totales[] = (float)$row['total'];
        }
        if (empty($categorias)) {
            $categorias = ['Sin datos'];
            $totales = [0];
        }
        return ['labels' => $categorias, 'data' => $totales];
    }

    // Dentro de DashboardController, añadir:

/**
 * Obtiene estadísticas de ingresos y gastos del mes actual (sin importar pagado/recibido)
 */
private function getEstadisticasMensuales($id_familia) {
    $year = date('Y');
    $month = date('m');
    $primer_dia = "$year-$month-01";
    $ultimo_dia = date('Y-m-t', strtotime($primer_dia));

    $db = Database::getInstance()->getConnection();

    // Total ingresos del mes (todos, sin importar recibido)
    $sqlIngresos = "SELECT SUM(monto) as total FROM ingresos WHERE id_familia = ? AND fecha BETWEEN ? AND ?";
    $stmt = $db->prepare($sqlIngresos);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $total_ingresos = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Total gastos del mes (todos, sin importar pagado)
    $sqlGastos = "SELECT SUM(monto) as total FROM gastos WHERE id_familia = ? AND fecha BETWEEN ? AND ?";
    $stmt = $db->prepare($sqlGastos);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $total_gastos = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Desglose de gastos por categoría (gastos)
    $sqlCat = "SELECT categoria, SUM(monto) as total FROM gastos WHERE id_familia = ? AND fecha BETWEEN ? AND ? GROUP BY categoria";
    $stmt = $db->prepare($sqlCat);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $gastos_por_categoria = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Gastos de servicios (tabla servicios)
    $sqlServicios = "SELECT SUM(monto) as total FROM servicios WHERE id_familia = ? AND fecha_vencimiento BETWEEN ? AND ?";
    $stmt = $db->prepare($sqlServicios);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $total_servicios = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Cuotas de préstamos del mes (tabla cuotas_prestamo)
    $sqlPrestamos = "SELECT SUM(c.monto) as total FROM cuotas_prestamo c JOIN prestamos p ON c.id_prestamo = p.id WHERE p.id_familia = ? AND c.fecha_vencimiento BETWEEN ? AND ?";
    $stmt = $db->prepare($sqlPrestamos);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $total_prestamos = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Cuotas de hipotecas del mes
    $sqlHipotecas = "SELECT SUM(valor_cuota) as total FROM hipotecas WHERE id_familia = ? AND fecha_proximo_pago BETWEEN ? AND ?";
    $stmt = $db->prepare($sqlHipotecas);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $total_hipotecas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Cuotas de tarjetas del mes
    $sqlTarjetas = "SELECT SUM(ct.monto) as total FROM cuotas_tarjeta ct JOIN tarjetas_credito tc ON ct.id_tarjeta = tc.id WHERE tc.id_familia = ? AND ct.fecha_vencimiento BETWEEN ? AND ?";
    $stmt = $db->prepare($sqlTarjetas);
    $stmt->execute([$id_familia, $primer_dia, $ultimo_dia]);
    $total_tarjetas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Agrupar todos los gastos en un array para la vista
    $detalle_gastos = [
        ['categoria' => 'Gastos variables', 'monto' => 0],
        ['categoria' => 'Gastos fijos', 'monto' => 0],
        ['categoria' => 'Servicios', 'monto' => $total_servicios],
        ['categoria' => 'Préstamos', 'monto' => $total_prestamos],
        ['categoria' => 'Hipotecas', 'monto' => $total_hipotecas],
        ['categoria' => 'Tarjetas de crédito', 'monto' => $total_tarjetas]
    ];

    foreach ($gastos_por_categoria as $g) {
        if ($g['categoria'] == 'variable') $detalle_gastos[0]['monto'] += $g['total'];
        elseif ($g['categoria'] == 'fijo') $detalle_gastos[1]['monto'] += $g['total'];
        // 'servicio' ya se cubre en la tabla servicios, y 'ahorro' no se suma aquí porque es transferencia interna
    }

    // Eliminar categorías con monto 0
    $detalle_gastos = array_filter($detalle_gastos, fn($item) => $item['monto'] > 0);

    return [
        'ingresos' => $total_ingresos,
        'gastos' => $total_gastos + $total_servicios + $total_prestamos + $total_hipotecas + $total_tarjetas,
        'balance' => $total_ingresos - ($total_gastos + $total_servicios + $total_prestamos + $total_hipotecas + $total_tarjetas),
        'detalle_gastos' => array_values($detalle_gastos)
    ];
}

    public function toggleDarkMode() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $modo = $data['modo_oscuro'] ?? false;
            $this->usuarioModel->setPreferenciaModoOscuro($_SESSION['usuario_id'], $modo);
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
        } else {
            http_response_code(405);
        }
    }
}
?>