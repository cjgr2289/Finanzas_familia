<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <style>
        /* ===== ESTILOS MEJORADOS ===== */
        :root {
            --card-radius: 16px;
            --transition: all 0.2s ease;
        }
        .section {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: var(--transition);
        }
        .section h2 {
            font-size: 1.4rem;
            margin-top: 0;
            margin-bottom: 1.2rem;
            border-left: 4px solid var(--primary-color);
            padding-left: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cards-container {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-bottom: 0.5rem;
        }
        .card {
            background: var(--bg-color);
            border-radius: var(--card-radius);
            padding: 1.2rem;
            flex: 1;
            min-width: 180px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            transition: var(--transition);
            border-left: 4px solid;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .card.green { border-left-color: #27ae60; }
        .card.red { border-left-color: #e74c3c; }
        .card h3 {
            font-size: 0.9rem;
            margin: 0 0 8px 0;
            color: var(--text-color);
            opacity: 0.8;
        }
        .card p {
            font-size: 1.8rem;
            font-weight: bold;
            margin: 0;
            color: var(--text-color);
        }
        .alert-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 1rem 1.2rem;
            border-radius: var(--card-radius);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 4px 10px rgba(243,156,18,0.3);
        }
        .alert-warning a {
            background: rgba(255,255,255,0.2);
            padding: 6px 14px;
            border-radius: 30px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: var(--transition);
        }
        .alert-warning a:hover {
            background: rgba(255,255,255,0.35);
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-color);
            border-radius: 12px;
            overflow: hidden;
        }
        .data-table th, .data-table td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .data-table th {
            background: var(--table-header-bg);
            font-weight: 600;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        .badge.vencido { background: #e74c3c20; color: #e74c3c; }
        .badge.proximo { background: #f39c1220; color: #f39c12; }
        /* Calendario */
        .calendario-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-top: 1rem;
        }
        .calendario-dia {
            background: var(--bg-color);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px;
            min-height: 100px;
            transition: var(--transition);
        }
        .calendario-dia:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .dia-numero {
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 6px;
        }
        .evento {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.7rem;
            padding: 4px 6px;
            border-radius: 8px;
            margin-top: 4px;
            font-weight: 500;
            word-break: break-word;
            cursor: help;
            transition: transform 0.1s ease;
            color: white;
        }
        .evento:hover { transform: scale(1.02); }
        .evento.ingreso-recibido { background-color: #95a5a6; }
        .evento.ingreso-pendiente-vencido { background-color: #f39c12; }
        .evento.ingreso-pendiente-futuro { background-color: #27ae60; }
        .evento.servicio-pagado { background-color: #95a5a6; }
        .evento.servicio-pendiente { background-color: #e74c3c; }
        .evento.prestamo-pendiente { background-color: #8e44ad; }
        .evento.hipoteca-pendiente { background-color: #d35400; }
        .evento.tarjeta-pendiente { background-color: #e67e22; }
        .evento.gasto-pagado { background-color: #95a5a6; }
        .evento.gasto-pendiente { background-color: #e74c3c; }
        .leyenda-calendario {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }
        .leyenda-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
        }
        .leyenda-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }
        button.btn-pagar, button.btn-pagar-sugerido {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--primary-color);
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 20px;
            transition: var(--transition);
        }
        button.btn-pagar:hover, button.btn-pagar-sugerido:hover {
            background: var(--primary-color);
            color: white;
        }
        @media (max-width: 768px) {
            .section { padding: 1rem; }
            .card p { font-size: 1.4rem; }
            .calendario-dia { min-height: 70px; font-size: 0.7rem; }
            .evento { font-size: 0.6rem; }
        }

        /* Botones de navegación del calendario */
        .calendario-nav {
            display: flex;
            gap: 12px;
        }
        .calendario-nav a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 6px 14px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .calendario-nav a:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #2980b9, #1c6ea4);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .calendario-nav a:active {
            transform: translateY(1px);
        }
        /* Modo oscuro */
        body.dark-mode .calendario-nav a {
            background: linear-gradient(135deg, #2c3e50, #1a2a3a);
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        body.dark-mode .calendario-nav a:hover {
            background: linear-gradient(135deg, #1a2a3a, #0f1a24);
        }

        /* Estilos para metas de ahorro (tres por fila) */
        .ahorro-global {
            background: var(--bg-color);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .global-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            flex-wrap: wrap;
        }
        .ahorros-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }
        .ahorro-card {
            background: var(--bg-color);
            border-radius: 12px;
            padding: 0.8rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .ahorro-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .ahorro-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .ahorro-titulo i {
            margin-right: 6px;
            color: #f39c12;
        }
        .btn-agregar-ahorro {
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 4px 10px;
            cursor: pointer;
            font-size: 0.75rem;
        }
        .btn-agregar-ahorro:hover {
            background: #219a52;
        }
        .ahorro-monto {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .progress-bar-container {
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            height: 8px;
        }
        .progress-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.5s ease;
        }
        .ahorro-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
            font-size: 0.7rem;
            color: var(--text-color);
        }

        /* Estilos para gráficas (dos en fila) */
        .graficas-container {
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 20px;
            flex-wrap: wrap;
        }
        .grafica-box {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }
        .grafica-box canvas {
            max-width: 100%;
            max-height: 280px;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .ahorros-container {
                grid-template-columns: 1fr;
            }
            .grafica-box {
                min-width: 100%;
            }
        }
        /* Pestañas */
.tabs {
    display: flex;
    gap: 0;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 1rem;
}
.tab-btn {
    background: none;
    border: none;
    padding: 8px 16px;
    cursor: pointer;
    font-size: 0.9rem;
    color: var(--text-color);
    transition: all 0.2s;
    border-radius: 6px 6px 0 0;
}
.tab-btn.active {
    border-bottom: 2px solid var(--primary-color);
    font-weight: bold;
    background: rgba(52,152,219,0.1);
}
.tab-btn:hover:not(.active) {
    background: var(--table-hover-bg);
}
.tab-content {
    padding: 10px 0;
}
.form-rapido label {
    display: block;
    margin-top: 12px;
}
.form-rapido input, .form-rapido select {
    width: 100%;
    padding: 6px;
    border-radius: 6px;
    border: 1px solid var(--border-color);
    background: var(--bg-color);
}
.form-rapido button {
    margin-top: 15px;
    width: 100%;
}

.btn-accion-evento {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.2rem;
    color: var(--primary-color);
    transition: transform 0.1s ease;
    padding: 4px 8px;
    border-radius: 4px;
}
.btn-accion-evento:hover {
    transform: scale(1.1);
    background: rgba(52,152,219,0.1);
}
    </style>

    <header class="top-bar">
        <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
        <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
    </header>

    <!-- Alerta ingresos pendientes vencidos -->
    <?php if (!empty($ingresosPendientes)): ?>
    <div class="alert-warning">
        <span><i class="fas fa-exclamation-triangle"></i> <strong><?= count($ingresosPendientes) ?> ingreso(s) pendiente(s)</strong> que ya deberían haberse recibido.</span>
        <a href="index.php?action=ingresos"><i class="fas fa-check-circle"></i> Marcar como recibidos</a>
    </div>
    <?php endif; ?>

    <!-- Resumen del mes actual -->
    <div class="section">
        <h2><i class="fas fa-chart-pie"></i> Resumen del mes actual</h2>
        <div class="cards-container">
            <div class="card green">
                <h3><i class="fas fa-arrow-up"></i> Ingresos Recibidos</h3>
                <p>$<?= number_format($total_ingresos ?? 0, 2) ?></p>
            </div>
            <div class="card red">
                <h3><i class="fas fa-arrow-down"></i> Gastos Pagados</h3>
                <p>$<?= number_format($total_gastos ?? 0, 2) ?></p>
            </div>
            <div class="card <?= ($balance ?? 0) >= 0 ? 'green' : 'red' ?>">
                <h3><i class="fas fa-wallet"></i> Balance Disponible</h3>
                <p>$<?= number_format($balance ?? 0, 2) ?></p>
            </div>
        </div>
    </div>

    <!-- Metas de ahorro mejoradas (global arriba, tres por fila) -->
    <div class="section">
        <h2><i class="fas fa-piggy-bank"></i> Metas de Ahorro</h2>
        <?php if (empty($ahorros)): ?>
            <p>No hay metas de ahorro definidas. <a href="index.php?action=ahorros">Crea una aquí</a></p>
        <?php else: ?>
            <!-- Resumen global -->
            <div class="ahorro-global">
                <div class="global-stats">
                    <span><i class="fas fa-chart-line"></i> <strong>Progreso general:</strong> <?= number_format($porcentaje_global, 1) ?>%</span>
                    <span><strong>$<?= number_format($total_actual, 2) ?></strong> de <strong>$<?= number_format($total_meta, 2) ?></strong></span>
                </div>
                <div class="progress-bar-container global">
                    <div class="progress-bar-fill" style="width: <?= $porcentaje_global ?>%; background: linear-gradient(90deg, #27ae60, #2ecc71);"></div>
                </div>
            </div>

            <!-- Lista de metas individuales (tres por fila) -->
            <div class="ahorros-container">
                <?php foreach ($ahorros as $a): 
                    $color = ($a['porcentaje'] >= 70) ? '#27ae60' : (($a['porcentaje'] >= 30) ? '#f39c12' : '#e74c3c');
                    $dias_restantes = null;
                    if ($a['fecha_limite'] && $a['fecha_limite'] != '0000-00-00') {
                        $fecha_limite = new DateTime($a['fecha_limite']);
                        $hoy = new DateTime();
                        $dias_restantes = $hoy->diff($fecha_limite)->days;
                        if ($hoy > $fecha_limite) $dias_restantes = 0;
                    }
                ?>
                    <div class="ahorro-card">
                        <div class="ahorro-header">
                            <div class="ahorro-titulo">
                                <i class="fas fa-piggy-bank"></i>
                                <strong><?= htmlspecialchars($a['nombre_caja']) ?></strong>
                            </div>
                            <button class="btn-agregar-ahorro" data-id="<?= $a['id'] ?>" title="Agregar dinero">
                                <i class="fas fa-plus-circle"></i> Agregar
                            </button>
                        </div>
                        <div class="ahorro-monto">
                            <span>$<?= number_format($a['monto_actual'], 2) ?></span> / <span>$<?= number_format($a['meta'], 2) ?></span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" style="width: <?= $a['porcentaje'] ?>%; background: linear-gradient(90deg, <?= $color ?>, <?= $color ?>cc);"></div>
                        </div>
                        <div class="ahorro-footer">
                            <span class="porcentaje"><i class="fas fa-percent"></i> <?= $a['porcentaje'] ?>%</span>
                            <?php if ($dias_restantes !== null): ?>
                                <span class="dias-restantes">
                                    <i class="fas fa-calendar-alt"></i> 
                                    <?= $dias_restantes > 0 ? "$dias_restantes días restantes" : 'Fecha límite alcanzada' ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal para agregar dinero a ahorro (sin cambios) -->
    <div id="modalAgregarAhorro" class="modal">
        <div class="modal-content" style="max-width: 350px;">
            <span class="close">&times;</span>
            <h3><i class="fas fa-plus-circle"></i> Agregar dinero</h3>
            <form id="formAgregarAhorro">
                <input type="hidden" name="id" id="ahorro_id">
                <label>Monto a agregar:</label>
                <input type="number" step="0.01" name="monto" id="monto_ahorro" required>
                <button type="submit">Agregar</button>
            </form>
        </div>
    </div>

    <!-- Tarjetas de crédito -->
    <div class="section">
        <h2><i class="fas fa-credit-card"></i> Tarjetas de Crédito</h2>
        <?php if (empty($tarjetas_resumen)): ?>
            <p>No hay tarjetas registradas.</p>
        <?php else: ?>
            <div class="cards-container">
                <?php foreach ($tarjetas_resumen as $tc): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($tc['nombre']) ?></h3>
                    <p style="font-size:1rem;">Límite: $<?= number_format($tc['limite'],2) ?></p>
                    <p style="font-size:1rem;">Deuda: $<?= number_format($tc['deuda'],2) ?></p>
                    <p style="font-size:1rem;">Disponible: $<?= number_format($tc['disponible'],2) ?></p>
                    <p style="font-size:0.8rem;">Próximo pago: <?= $tc['proximo_pago'] ?? 'N/A' ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

<!-- Próximos pagos (7 días) -->
<div class="section">
    <h2><i class="fas fa-bell"></i> Próximos Pagos (7 días)</h2>
    <?php if (empty($proximos_pagos)): ?>
        <p class="empty-msg">No hay pagos próximos.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proximos_pagos as $pago):
                        $estado = strtotime($pago['fecha']) < strtotime(date('Y-m-d')) ? 'Vencido' : 'Próximo';
                        $claseBadge = $estado == 'Vencido' ? 'vencido' : 'proximo';
                    ?>
                    <tr>
                        <td data-label="Concepto">
                            <i class="fas <?= $pago['tipo'] == 'servicio' ? 'fa-bolt' : ($pago['tipo'] == 'tarjeta' ? 'fa-credit-card' : 'fa-hand-holding-usd') ?>"></i>
                            <?= htmlspecialchars($pago['nombre']) ?>
                        </td>
                        <td data-label="Monto">$<?= number_format($pago['monto'],2) ?></td>
                        <td data-label="Fecha"><?= $pago['fecha'] ?></td>
                        <td data-label="Estado"><span class="badge <?= $claseBadge ?>"><?= $estado ?></span></td>
                        <td data-label="Acción">
                            <button class="btn-pagar" data-tipo="<?= $pago['tipo'] ?>" data-id="<?= $pago['id'] ?>">
                                <i class="fas fa-money-bill-wave"></i> Pagar
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- CALENDARIO CON NAVEGACIÓN Y MODAL -->
<div class="section">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2><i class="fas fa-calendar-alt"></i> Calendario - <?= date('F Y', strtotime("$cal_year-$cal_month-01")) ?></h2>
        <div class="calendario-nav">
            <a href="?action=dashboard&cal_month=<?= $cal_month-1 < 1 ? 12 : $cal_month-1 ?>&cal_year=<?= $cal_month-1 < 1 ? $cal_year-1 : $cal_year ?>">
                <i class="fas fa-chevron-left"></i> Anterior
            </a>
            <a href="?action=dashboard&cal_month=<?= $cal_month+1 > 12 ? 1 : $cal_month+1 ?>&cal_year=<?= $cal_month+1 > 12 ? $cal_year+1 : $cal_year ?>">
                Siguiente <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>

    <div class="calendario-grid">
        <?php
        $primer_dia_semana = date('N', strtotime("$cal_year-$cal_month-01")) - 1;
        $total_dias = cal_days_in_month(CAL_GREGORIAN, $cal_month, $cal_year);
        $dias_semana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        foreach ($dias_semana as $dia_nombre) echo "<div class='calendario-dia' style='text-align:center; font-weight:bold;'>$dia_nombre</div>";
        for ($i = 0; $i < $primer_dia_semana; $i++) echo '<div class="calendario-dia"></div>';
        for ($dia = 1; $dia <= $total_dias; $dia++) {
            $fecha = sprintf("%04d-%02d-%02d", $cal_year, $cal_month, $dia);
            $es_hoy = ($fecha == date('Y-m-d'));
            ?>
            <div class="calendario-dia" data-fecha="<?= $fecha ?>" <?= $es_hoy ? 'style="border:2px solid #3498db;"' : '' ?>>
                <div class="dia-numero"><?= $dia ?></div>
                <?php if (isset($eventosMes[$fecha])): ?>
                    <?php foreach ($eventosMes[$fecha] as $evento): ?>
                        <div class="evento <?= $evento['colorBase'] ?>" title="<?= htmlspecialchars($evento['descripcion']) ?>: $<?= number_format($evento['monto'],2) ?>">
                            <?= $evento['icono'] ?> <?= htmlspecialchars(substr($evento['descripcion'],0,10)) ?>: $<?= number_format($evento['monto'],2) ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="font-size:0.6rem; color:#aaa;">-</div>
                <?php endif; ?>
            </div>
        <?php } ?>
    </div>

    <!-- Leyenda del calendario (igual que antes) -->
    <div class="leyenda-calendario">...</div>
</div>

    <!-- Análisis financiero del mes -->
<div class="section">
    <h2><i class="fas fa-chart-line"></i> Análisis Financiero del Mes</h2>
    <div class="analisis-container">
        <div class="analisis-totales">
            <div class="analisis-card ingresos">
                <h3><i class="fas fa-arrow-up"></i> Ingresos del mes</h3>
                <p>$<?= number_format($estadisticas['ingresos'], 2) ?></p>
            </div>
            <div class="analisis-card gastos">
                <h3><i class="fas fa-arrow-down"></i> Gastos del mes</h3>
                <p>$<?= number_format($estadisticas['gastos'], 2) ?></p>
            </div>
            <div class="analisis-card balance <?= $estadisticas['balance'] >= 0 ? 'positivo' : 'negativo' ?>">
                <h3><i class="fas fa-calculator"></i> Balance del mes</h3>
                <p>$<?= number_format($estadisticas['balance'], 2) ?></p>
                <span class="indicador">
                    <?= $estadisticas['balance'] >= 0 ? '✅ Ingresos mayores a gastos' : '⚠️ Gastos superan ingresos' ?>
                </span>
            </div>
        </div>
        <div class="analisis-detalle">
            <h3>📊 Desglose de gastos por tipo</h3>
            <div class="detalle-grid">
                <?php foreach ($estadisticas['detalle_gastos'] as $item): ?>
                <div class="detalle-item">
                    <span class="detalle-categoria"><?= htmlspecialchars($item['categoria']) ?></span>
                    <span class="detalle-monto">$<?= number_format($item['monto'], 2) ?></span>
                    <div class="detalle-barra">
                        <div class="detalle-barra-fill" style="width: <?= ($estadisticas['gastos'] > 0) ? ($item['monto'] / $estadisticas['gastos']) * 100 : 0 ?>%; background-color: #3498db;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

    <!-- Gráficas (dos en una fila) -->
    <div class="graficas-container">
        <div class="grafica-box">
            <h2><i class="fas fa-chart-pie"></i> Distribución de Gastos (mes actual)</h2>
            <canvas id="gastosCategoriaChart"></canvas>
        </div>
        <div class="grafica-box">
            <h2><i class="fas fa-chart-bar"></i> Evolución 6 meses</h2>
            <canvas id="finanzasChart"></canvas>
        </div>
    </div>

<!-- Sugerencias inteligentes -->


<!-- Modal con pestañas -->
<div id="modalDia" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h2 id="modalDiaFecha"></h2>
            <span class="closeModalDia">&times;</span>
        </div>
        <div class="tabs">
            <button class="tab-btn active" data-tab="detalles">📋 Detalles del día</button>
            <button class="tab-btn" data-tab="ingreso">💰 Agregar ingreso</button>
            <button class="tab-btn" data-tab="gasto">💸 Agregar gasto</button>
        </div>
        <!-- Pestaña Detalles -->
        <div id="tab-detalles" class="tab-content active">
            <div id="eventosDelDia"></div>
        </div>
        <!-- Pestaña Ingresos -->
        <div id="tab-ingreso" class="tab-content" style="display: none;">
            <form id="formIngresoRapido" class="form-rapido">
                <input type="hidden" name="fecha" id="ingresoFecha">
                <label>Monto:</label><input type="number" step="0.01" name="monto" required>
                <label>Descripción:</label><input type="text" name="descripcion" required>
                <label>Tipo:</label>
                <select name="tipo">
                    <option value="variable">Variable</option>
                    <option value="fijo">Fijo</option>
                </select>
                <label>Periodicidad:</label>
                <select name="periodicidad">
                    <option value="único">Único</option>
                    <option value="mensual">Mensual</option>
                </select>
                <button type="submit"><i class="fas fa-save"></i> Guardar ingreso</button>
            </form>
        </div>
        <!-- Pestaña Gastos -->
        <div id="tab-gasto" class="tab-content" style="display: none;">
            <form id="formGastoRapido" class="form-rapido">
                <input type="hidden" name="fecha" id="gastoFecha">
                <label>Monto:</label><input type="number" step="0.01" name="monto" required>
                <label>Descripción:</label><input type="text" name="descripcion" required>
                <label>Categoría:</label>
                <select name="categoria">
                    <option value="variable">Variable</option>
                    <option value="fijo">Fijo</option>
                    <option value="servicio">Servicio</option>
                    <option value="ahorro">Ahorro</option>
                </select>
                <label><input type="checkbox" name="pagado" value="1"> ¿Pagado?</label>
                <button type="submit"><i class="fas fa-save"></i> Guardar gasto</button>
            </form>
        </div>
    </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Gráfico de evolución (barras)
const ctx = document.getElementById('finanzasChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($datosGrafico['meses'] ?? []) ?>,
        datasets: [{
            label: 'Ingresos (recibidos)',
            data: <?= json_encode($datosGrafico['ingresos'] ?? []) ?>,
            backgroundColor: 'rgba(46,204,113,0.7)',
            borderRadius: 8,
        }, {
            label: 'Gastos (pagados)',
            data: <?= json_encode($datosGrafico['gastos'] ?? []) ?>,
            backgroundColor: 'rgba(231,76,60,0.7)',
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, title: { display: true, text: 'Monto ($)' } } }
    }
});

// Gráfico de gastos por categoría (dona)
const ctxGastos = document.getElementById('gastosCategoriaChart').getContext('2d');
new Chart(ctxGastos, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($gastosPorCategoria['labels'] ?? ['Sin datos']) ?>,
        datasets: [{
            data: <?= json_encode($gastosPorCategoria['data'] ?? [0]) ?>,
            backgroundColor: ['#e74c3c', '#f39c12', '#3498db', '#2ecc71', '#9b59b6'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Modal agregar dinero a ahorro
const modalAhorro = document.getElementById('modalAgregarAhorro');
const closeAhorro = modalAhorro.querySelector('.close');
const formAhorro = document.getElementById('formAgregarAhorro');
document.querySelectorAll('.btn-agregar-ahorro').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('ahorro_id').value = btn.dataset.id;
        modalAhorro.style.display = 'flex';
    });
});
if (closeAhorro) closeAhorro.onclick = () => modalAhorro.style.display = 'none';
window.onclick = (e) => { if (e.target == modalAhorro) modalAhorro.style.display = 'none'; };
formAhorro.onsubmit = async (e) => {
    e.preventDefault();
    const id = document.getElementById('ahorro_id').value;
    const monto = document.getElementById('monto_ahorro').value;
    const response = await fetch('index.php?action=ahorroAgregar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, monto })
    });
    const result = await response.json();
    if (result.success) {
        Swal.fire('Éxito', 'Dinero agregado correctamente', 'success').then(() => location.reload());
    } else {
        Swal.fire('Error', 'No se pudo agregar', 'error');
    }
};

// Función genérica para pagar (usada en botones de próximos pagos y sugerencias)
async function pagar(tipo, id) {
    let url = '';
    if (tipo === 'servicio') url = 'index.php?action=servicioPagar';
    else if (tipo === 'tarjeta') url = 'index.php?action=pagarCuota';
    else if (tipo === 'prestamo') url = 'index.php?action=pagarCuotaPrestamo';
    else if (tipo === 'hipoteca') url = 'index.php?action=pagarCuotaHipoteca';
    else return;
    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const result = await res.json();
        if (result.success) {
            Swal.fire('Pagado', result.message || 'Pago registrado', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', result.message || 'No se pudo pagar', 'error');
        }
    } catch (e) {
        Swal.fire('Error', 'Error de comunicación', 'error');
    }
}

document.querySelectorAll('.btn-pagar, .btn-pagar-sugerido').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        pagar(btn.dataset.tipo, btn.dataset.id);
    });
});

// ================== MODAL DETALLES DEL DÍA (con pestañas y acciones) ==================
const modalDia = document.getElementById('modalDia');
const closeModalDia = modalDia.querySelector('.closeModalDia');
const modalDiaFecha = document.getElementById('modalDiaFecha');
const eventosContainer = document.getElementById('eventosDelDia');
const formIngresoRapido = document.getElementById('formIngresoRapido');
const formGastoRapido = document.getElementById('formGastoRapido');

// Generar HTML de eventos para una fecha (desde PHP $eventosMes), incluyendo botones de acción si están pendientes
function generarHtmlEventos(fecha) {
    const eventos = <?= json_encode($eventosMes) ?>;
    if (eventos[fecha] && eventos[fecha].length > 0) {
        let html = '<ul style="list-style: none; padding: 0;">';
        eventos[fecha].forEach(ev => {
            // Determina si el evento ya está finalizado (pagado o recibido)
            const estaPagado = (ev.estado === 'pagado' || ev.estado === 'recibido');
            let botonHtml = '';
            if (!estaPagado) {
                let icono = '';
                let tooltip = '';
                if (ev.tipo === 'ingreso') {
                    icono = '<i class="fas fa-check-circle"></i>';
                    tooltip = 'Marcar recibido';
                } else if (ev.tipo === 'servicio') {
                    icono = '<i class="fas fa-money-bill-wave"></i>';
                    tooltip = 'Pagar servicio';
                } else if (ev.tipo === 'gasto') {
                    icono = '<i class="fas fa-hand-holding-usd"></i>';
                    tooltip = 'Pagar gasto';
                } else if (ev.tipo === 'prestamo') {
                    icono = '<i class="fas fa-hand-holding-usd"></i>';
                    tooltip = 'Pagar cuota préstamo';
                } else if (ev.tipo === 'hipoteca') {
                    icono = '<i class="fas fa-home"></i>';
                    tooltip = 'Pagar cuota hipoteca';
                } else if (ev.tipo === 'tarjeta') {
                    icono = '<i class="fas fa-credit-card"></i>';
                    tooltip = 'Pagar cuota tarjeta';
                }
                botonHtml = `<button class="btn-accion-evento" data-tipo="${ev.tipo}" data-id="${ev.id}" data-fecha="${fecha}" title="${tooltip}">${icono}</button>`;
            }
            html += `<li style="padding: 8px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>${ev.tipo.toUpperCase()}</strong> - ${ev.descripcion}: $${parseFloat(ev.monto).toFixed(2)}
                            <span style="display: block; font-size: 0.75rem; color: #666;">${ev.estado || ''}</span>
                        </div>
                        ${botonHtml}
                    </li>`;
        });
        html += '</ul>';
        return html;
    } else {
        return '<p>No hay eventos registrados este día.</p>';
    }
}

// Asignar clic a cada celda del calendario
document.querySelectorAll('.calendario-dia').forEach(diaDiv => {
    diaDiv.addEventListener('click', (e) => {
        if (e.target.classList.contains('evento')) return;
        const fecha = diaDiv.getAttribute('data-fecha');
        if (!fecha) return;
        modalDiaFecha.innerText = `Eventos del día ${fecha}`;
        document.getElementById('ingresoFecha').value = fecha;
        document.getElementById('gastoFecha').value = fecha;

        eventosContainer.innerHTML = generarHtmlEventos(fecha);
        modalDia.style.display = 'flex';
    });
});

// Cerrar modal
if (closeModalDia) closeModalDia.onclick = () => modalDia.style.display = 'none';
window.onclick = (e) => { if (e.target == modalDia) modalDia.style.display = 'none'; };

// Enviar ingreso rápido
formIngresoRapido.onsubmit = async (e) => {
    e.preventDefault();
    const formData = new FormData(formIngresoRapido);
    formData.append('recibido', '0');
    const response = await fetch('index.php?action=ingresoCreate', { method: 'POST', body: formData });
    const result = await response.json();
    if (result.success) {
        Swal.fire('Éxito', 'Ingreso agregado correctamente', 'success').then(() => location.reload());
    } else {
        Swal.fire('Error', 'No se pudo agregar', 'error');
    }
};

// Enviar gasto rápido
formGastoRapido.onsubmit = async (e) => {
    e.preventDefault();
    const formData = new FormData(formGastoRapido);
    if (!formData.get('pagado')) formData.append('pagado', '0');
    const response = await fetch('index.php?action=gastoCreate', { method: 'POST', body: formData });
    const result = await response.json();
    if (result.success) {
        Swal.fire('Éxito', 'Gasto agregado correctamente', 'success').then(() => location.reload());
    } else {
        Swal.fire('Error', 'No se pudo agregar', 'error');
    }
};

// Manejo de pestañas en el modal
const tabs = document.querySelectorAll('.tab-btn');
tabs.forEach(btn => {
    btn.addEventListener('click', () => {
        tabs.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.tab-content').forEach(content => content.style.display = 'none');
        const tabId = btn.getAttribute('data-tab');
        document.getElementById(`tab-${tabId}`).style.display = 'block';
    });
});

// ================== ACCIONES DESDE EL MODAL (marcar recibido / pagar) ==================
// Usamos delegación de eventos porque los botones se generan dinámicamente
document.getElementById('modalDia').addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-accion-evento');
    if (!btn) return;
    e.preventDefault();
    const tipo = btn.dataset.tipo;
    const id = btn.dataset.id;
    const fecha = btn.dataset.fecha;
    let url = '';
    if (tipo === 'ingreso') {
        url = 'index.php?action=ingresoRecibir';
    } else if (tipo === 'servicio') {
        url = 'index.php?action=servicioPagar';
    } else if (tipo === 'gasto') {
        url = 'index.php?action=gastoPagar';
    } else if (tipo === 'prestamo') {
        url = 'index.php?action=pagarCuotaPrestamo';
    } else if (tipo === 'hipoteca') {
        url = 'index.php?action=pagarCuotaHipoteca';
    } else if (tipo === 'tarjeta') {
        url = 'index.php?action=pagarCuota';
    } else {
        return;
    }
    const confirm = await Swal.fire({
        title: '¿Estás seguro?',
        text: `Marcar este ${tipo} como ${tipo === 'ingreso' ? 'recibido' : 'pagado'}`,
        icon: 'question',
        showCancelButton: true
    });
    if (confirm.isConfirmed) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Éxito', `El ${tipo} ha sido marcado como ${tipo === 'ingreso' ? 'recibido' : 'pagado'}`, 'success')
                .then(() => location.reload());
        } else {
            Swal.fire('Error', result.message || 'No se pudo procesar la acción', 'error');
        }
    }
});
</script>
<?php require_once 'views/layout/footer.php'; ?>