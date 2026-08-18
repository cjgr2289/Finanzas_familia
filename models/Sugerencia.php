<?php
// models/Sugerencia.php
class Sugerencia {
    private $db;
    private $ingresoModel, $gastoModel, $servicioModel, $tarjetaModel, $prestamoModel, $hipotecaModel;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->ingresoModel = new Ingreso();
        $this->gastoModel = new Gasto();
        $this->servicioModel = new Servicio();
        $this->tarjetaModel = new TarjetaCredito();
        $this->prestamoModel = new Prestamo();
        $this->hipotecaModel = new Hipoteca();
    }

    /**
     * Obtiene el saldo líquido actual (ingresos del mes - gastos pagados del mes)
     */
    public function getSaldoLiquido($id_familia) {
        $year = date('Y');
        $month = date('m');
        // AHORA SOLO INGRESOS RECIBIDOS
        $total_ingresos = $this->ingresoModel->getSumByMonth($id_familia, $year, $month, true) ?: 0;
        $total_gastos_pagados = $this->gastoModel->getSumPaidByMonth($id_familia, $year, $month) ?: 0;
        return $total_ingresos - $total_gastos_pagados;
    }

    /**
     * Obtiene todos los pagos pendientes con vencimiento en los próximos 7 días
     * Retorna un array con cada elemento: ['tipo', 'id', 'nombre', 'monto', 'fecha']
     */
    public function getPagosPendientesProximos($id_familia, $dias = 7) {
        $pagos = [];
        $hoy = date('Y-m-d');
        $fecha_limite = date('Y-m-d', strtotime("+$dias days"));

        // Servicios
        $servicios = $this->servicioModel->getProximosVencimientos($id_familia, $dias);
        foreach ($servicios as $s) {
            $pagos[] = [
                'tipo' => 'servicio',
                'id' => $s['id'],
                'nombre' => $s['nombre'],
                'monto' => (float)$s['monto'],
                'fecha' => $s['fecha_vencimiento']
            ];
        }

        // Cuotas de tarjetas de crédito (próximas)
        $cuotasTarjeta = $this->tarjetaModel->getCuotasPendientesProximas($id_familia, $dias);
        foreach ($cuotasTarjeta as $c) {
            $pagos[] = [
                'tipo' => 'tarjeta',
                'id' => $c['id_tarjeta'],
                'nombre' => 'Tarjeta ' . $c['nombre_banco'],
                'monto' => (float)$c['monto_cuota'],
                'fecha' => $c['fecha_pago']
            ];
        }

        // Préstamos
        $prestamos = $this->prestamoModel->getProximosPagos($id_familia, $dias);
        foreach ($prestamos as $p) {
            $pagos[] = [
                'tipo'   => 'prestamo',
                'id'     => $p['id'],
                'nombre' => 'Préstamo: ' . $p['acreedor'],
                'monto'  => (float)$p['monto'],
                'fecha'  => $p['fecha_vencimiento']
            ];
        }

        // Hipotecas
        $hipotecas = $this->hipotecaModel->getProximosPagos($id_familia, $dias);
        foreach ($hipotecas as $h) {
            $pagos[] = [
                'tipo' => 'hipoteca',
                'id' => $h['id'],
                'nombre' => 'Hipoteca: ' . $h['acreedor'],
                'monto' => (float)$h['valor_cuota'],
                'fecha' => $h['fecha_proximo_pago']
            ];
        }

        // Ordenar: vencidos primero, luego próximos por fecha, luego monto mayor
        usort($pagos, function($a, $b) {
            $fechaA = strtotime($a['fecha']);
            $fechaB = strtotime($b['fecha']);
            $hoy = strtotime(date('Y-m-d'));
            $vencidoA = $fechaA < $hoy ? 0 : 1;
            $vencidoB = $fechaB < $hoy ? 0 : 1;
            if ($vencidoA != $vencidoB) return $vencidoA - $vencidoB;
            if ($fechaA != $fechaB) return $fechaA - $fechaB;
            return $b['monto'] <=> $a['monto'];
        });

        return $pagos;
    }

    /**
     * Devuelve un array con dos listas: 'recomendados' (pagos que caben en el 70% del saldo)
     * y 'otros' (el resto de pendientes)
     */
    public function getSugerencias($id_familia) {
        $saldo = $this->getSaldoLiquido($id_familia);
        $pagos = $this->getPagosPendientesProximos($id_familia, 7);
        $limite = $saldo * 0.7;
        $recomendados = [];
        $otros = [];
        $acumulado = 0;
        foreach ($pagos as $pago) {
            if ($acumulado + $pago['monto'] <= $limite) {
                $recomendados[] = $pago;
                $acumulado += $pago['monto'];
            } else {
                $otros[] = $pago;
            }
        }
        return ['recomendados' => $recomendados, 'otros' => $otros, 'saldo' => $saldo, 'limite' => $limite];
    }
}
?>