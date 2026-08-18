<?php
// models/Calendario.php
class Calendario {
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
     * Obtiene todos los eventos (ingresos y pagos) para un mes y año específicos
     * Retorna un array asociativo: [ 'YYYY-MM-DD' => [ eventos ] ]
     */
    public function getEventosMes($id_familia, $year, $month) {
        $eventos = [];
        $primer_dia = "$year-$month-01";
        $ultimo_dia = date('Y-m-t', strtotime($primer_dia));

        // 1. Ingresos (recibidos y por recibir)
        $ingresos = $this->ingresoModel->getByMonth($id_familia, $year, $month);
        foreach ($ingresos as $i) {
            $fecha = $i['fecha'];
            $estado = (strtotime($fecha) <= time()) ? 'recibido' : 'pendiente';
            $eventos[$fecha][] = [
                'tipo' => 'ingreso',
                'id' => $i['id'],
                'nombre' => $i['descripcion'],
                'monto' => $i['monto'],
                'estado' => $estado,
                'icono' => '💰'
            ];
        }

        // 2. Servicios (pagados o pendientes)
        $servicios = $this->servicioModel->getByMonth($id_familia, $year, $month);
        foreach ($servicios as $s) {
            $fecha = $s['fecha_vencimiento'];
            $estado = $s['pagado'] ? 'pagado' : 'pendiente';
            $eventos[$fecha][] = [
                'tipo' => 'servicio',
                'id' => $s['id'],
                'nombre' => $s['nombre'],
                'monto' => $s['monto'],
                'estado' => $estado,
                'icono' => '⚡'
            ];
        }

        // 3. Cuotas de préstamos (pagadas automáticamente al registrarse el gasto)
        $prestamos = $this->prestamoModel->getCuotasMes($id_familia, $year, $month);
        foreach ($prestamos as $p) {
            $fecha = $p['fecha_proximo_pago'];
            // Determinar si está pagado (existe gasto asociado)
            $pagado = $this->gastoYaExiste($id_familia, 'Cuota préstamo ' . $p['id'], $fecha);
            $estado = $pagado ? 'pagado' : 'pendiente';
            $eventos[$fecha][] = [
                'tipo' => 'prestamo',
                'id' => $p['id'],
                'nombre' => 'Préstamo: ' . $p['acreedor'],
                'monto' => $p['valor_cuota'],
                'estado' => $estado,
                'icono' => '🏦'
            ];
        }

        // 4. Cuotas de hipotecas
        $hipotecas = $this->hipotecaModel->getCuotasMes($id_familia, $year, $month);
        foreach ($hipotecas as $h) {
            $fecha = $h['fecha_proximo_pago'];
            $pagado = $this->gastoYaExiste($id_familia, 'Cuota hipoteca ' . $h['id'], $fecha);
            $estado = $pagado ? 'pagado' : 'pendiente';
            $eventos[$fecha][] = [
                'tipo' => 'hipoteca',
                'id' => $h['id'],
                'nombre' => 'Hipoteca: ' . $h['acreedor'],
                'monto' => $h['valor_cuota'],
                'estado' => $estado,
                'icono' => '🏠'
            ];
        }

        // 5. Cuotas de tarjetas de crédito
        $tarjetasCuotas = $this->tarjetaModel->getCuotasMes($id_familia, $year, $month);
        foreach ($tarjetasCuotas as $tc) {
            $fecha = $tc['fecha_pago'];
            $pagado = $this->gastoYaExiste($id_familia, 'Cuota tarjeta ' . $tc['id_tarjeta'], $fecha);
            $estado = $pagado ? 'pagado' : 'pendiente';
            $eventos[$fecha][] = [
                'tipo' => 'tarjeta',
                'id' => $tc['id_tarjeta'],
                'nombre' => 'Tarjeta ' . $tc['nombre_banco'],
                'monto' => $tc['monto_cuota'],
                'estado' => $estado,
                'icono' => '💳'
            ];
        }

        return $eventos;
    }

    private function gastoYaExiste($id_familia, $descripcion, $fecha) {
        $stmt = $this->db->prepare("SELECT id FROM gastos WHERE id_familia = ? AND descripcion = ? AND fecha = ? AND pagado = 1");
        $stmt->execute([$id_familia, $descripcion, $fecha]);
        return $stmt->fetch() !== false;
    }
}
?>