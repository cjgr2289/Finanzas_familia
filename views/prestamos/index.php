<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content" style="min-height: 800px; display: flex; flex-direction: column; justify-content: space-between;">
    <div>
        <div class="top-bar">
            <div>
                <h1><i class="fas fa-hand-holding-usd"></i> Préstamos</h1>
                <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
                <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nuevo Préstamo</button>
            </div>
            <div>
                <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
            </div>
        </div>

        <?php if (empty($prestamos_con_cuota)): ?>
            <div class="section">
                <p class="empty-msg">No hay préstamos registrados. <a href="#" id="newBtnEmpty">Crea el primero aquí</a></p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Acreedor</th><th>Monto Total</th><th>Monto Restante</th>
                        <th>Cuotas Totales</th><th>Cuotas Restantes</th><th>Valor Cuota</th>
                        <th>Próxima Cuota</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamos_con_cuota as $p): ?>
                        <tr data-id="<?= $p['id'] ?>">
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['acreedor']) ?></td>
                            <td>$<?= number_format($p['monto_total'], 2) ?></td>
                            <td>$<?= number_format($p['monto_restante'], 2) ?></td>
                            <td><?= $p['cuotas_totales'] ?></td>
                            <td><?= $p['cuotas_restantes'] ?></td>
                            <td>$<?= number_format($p['valor_cuota'], 2) ?></td>
                            <td>
                                <?php if ($p['proxima_fecha']): ?>
                                    <?= $p['proxima_fecha'] ?> ($<?= number_format($p['proxima_monto'], 2) ?>)
                                <?php else: ?>
                                    Pagado
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="editBtn" data-id="<?= $p['id'] ?>" title="Editar"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $p['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                <?php if ($p['cuotas_restantes'] > 0 && $p['proxima_id_cuota']): ?>
                                <button class="pagarBtn" data-id="<?= $p['proxima_id_cuota'] ?>" title="Pagar cuota"><i class="fas fa-money-bill-wave"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <div style="clear: both; height: 20px;"></div>
</main>

<!-- Modal para crear/editar préstamo con cálculo automático -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle"><i class="fas fa-plus-circle"></i> Nuevo Préstamo</h2>
        <form id="prestamoForm">
            <input type="hidden" name="id" id="id">
            <label>Acreedor:</label>
            <input type="text" name="acreedor" id="acreedor" required>

            <label>Monto total del préstamo:</label>
            <input type="number" step="0.01" name="monto_total" id="monto_total" required>

            <label>Número total de cuotas:</label>
            <input type="number" name="cuotas_totales" id="cuotas_totales" required>

            <label>Cuotas ya pagadas (para préstamos existentes):</label>
            <input type="number" name="cuotas_pagadas" id="cuotas_pagadas" value="0" min="0">

            <label>Cuotas restantes (se calculará automáticamente):</label>
            <input type="number" name="cuotas_restantes" id="cuotas_restantes" readonly style="background:#f0f0f0;">
                        
            <label>Valor por cuota:</label>
            <input type="number" step="0.01" name="valor_cuota" id="valor_cuota" readonly style="background:#f0f0f0;">

            <label>Frecuencia de pago:</label>
            <select name="frecuencia" id="frecuencia" required>
                <option value="semanal">Semanal</option>
                <option value="quincenal">Quincenal</option>
                <option value="mensual" selected>Mensual</option>
                <option value="anual">Anual</option>
            </select>

            <label>Fecha del primer pago:</label>
            <input type="date" name="fecha_primer_pago" id="fecha_primer_pago" required>

            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<!-- Modal para pagar cuota con caja de ahorro -->
<div id="modalPagarConAhorro" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            
            <h2><i class="fas fa-piggy-bank"></i> Pagar cuota de préstamo</h2>
            <span class="closePagarModal">&times;</span>
        </div>
        <form id="formPagarConAhorro">
            <input type="hidden" name="id_cuota" id="id_cuota_pago">
            <label>Seleccionar caja de ahorro (opcional):</label>
            <select name="id_ahorro" id="id_ahorro_pago">
                <option value="">-- Usar saldo disponible --</option>
                <?php
                $ahorros = (new Ahorro())->getAllByFamilia($_SESSION['id_familia']);
                foreach ($ahorros as $a): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre_caja']) ?> (Saldo: $<?= number_format($a['monto_actual'], 2) ?>)</option>
                <?php endforeach; ?>
            </select>
            <button type="submit"><i class="fas fa-check-circle"></i> Confirmar pago</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalForm');
    const newBtn = document.getElementById('newBtn');
    const newBtnEmpty = document.getElementById('newBtnEmpty');
    const closeBtn = document.querySelector('.close');
    const form = document.getElementById('prestamoForm');

    // Cálculo automático del valor de la cuota
    const montoTotalInput = document.getElementById('monto_total');
    const cuotasTotalesInput = document.getElementById('cuotas_totales');
    const valorCuotaInput = document.getElementById('valor_cuota');

    function calcularValorCuota() {
        const total = parseFloat(montoTotalInput.value) || 0;
        const cuotas = parseInt(cuotasTotalesInput.value) || 1;
        const valor = total / cuotas;
        valorCuotaInput.value = valor.toFixed(2);
    }

    montoTotalInput.addEventListener('input', calcularValorCuota);
    cuotasTotalesInput.addEventListener('input', calcularValorCuota);

    const abrirModal = (titulo, limpiar = true) => {
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerHTML = titulo;
        if (limpiar) {
            form.reset();
            document.getElementById('id').value = '';
            document.getElementById('frecuencia').value = 'mensual';
            calcularValorCuota();
        }
    };

    const totalCuotas = document.getElementById('cuotas_totales');
    const pagadasCuotas = document.getElementById('cuotas_pagadas');
    const restantesCuotas = document.getElementById('cuotas_restantes');
    function calcularRestantes() {
        let total = parseInt(totalCuotas.value) || 0;
        let pagadas = parseInt(pagadasCuotas.value) || 0;
        restantesCuotas.value = total - pagadas;
    }
    totalCuotas.addEventListener('input', calcularRestantes);
    pagadasCuotas.addEventListener('input', calcularRestantes);

    if (newBtn) newBtn.onclick = () => abrirModal('<i class="fas fa-plus-circle"></i> Nuevo Préstamo', true);
    if (newBtnEmpty) newBtnEmpty.onclick = () => abrirModal('<i class="fas fa-plus-circle"></i> Nuevo Préstamo', true);
    if (closeBtn) closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (e) => { if (e.target == modal) modal.style.display = 'none'; };

    form.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const id = document.getElementById('id').value;
        const action = id ? 'prestamoEdit' : 'prestamoCreate';
        const response = await fetch(`index.php?action=${action}`, { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Éxito', 'Guardado correctamente', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', result.message || 'No se pudo guardar', 'error');
        }
    };

    // Editar préstamo (carga los datos existentes)
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const response = await fetch(`index.php?action=getPrestamo&id=${id}`);
            const data = await response.json();
            if (data.success) {
                document.getElementById('id').value = data.prestamo.id;
                document.getElementById('acreedor').value = data.prestamo.acreedor;
                document.getElementById('monto_total').value = data.prestamo.monto_total;
                document.getElementById('cuotas_totales').value = data.prestamo.cuotas_totales;
                calcularValorCuota(); // recalcula el valor cuota
                document.getElementById('frecuencia').value = data.prestamo.frecuencia;
                document.getElementById('fecha_primer_pago').value = data.prestamo.fecha_proximo_pago;
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Préstamo';
                modal.style.display = 'flex';
            } else {
                Swal.fire('Error', 'No se pudieron cargar los datos', 'error');
            }
        };
    });

    // Eliminar préstamo
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({
                title: '¿Eliminar préstamo?',
                text: 'Se eliminarán todas las cuotas asociadas',
                icon: 'warning',
                showCancelButton: true
            });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=prestamoDelete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                const result = await response.json();
                if (result.success) {
                    Swal.fire('Eliminado', '', 'success').then(() => location.reload());
                } else {
                    Swal.fire('Error', 'No se pudo eliminar', 'error');
                }
            }
        };
    });


// Pagar cuota - abrir modal para elegir caja o saldo
document.querySelectorAll('.pagarBtn').forEach(btn => {
    btn.onclick = () => {
        document.getElementById('id_cuota_pago').value = btn.dataset.id;
        modalPagar.style.display = 'flex';
    };
});

// Cerrar modal y envío de formulario
const modalPagar = document.getElementById('modalPagarConAhorro');
const closePagar = modalPagar.querySelector('.closePagarModal');
const formPagar = document.getElementById('formPagarConAhorro');

if (closePagar) closePagar.onclick = () => modalPagar.style.display = 'none';
window.onclick = (e) => { if (e.target == modalPagar) modalPagar.style.display = 'none'; };

formPagar.onsubmit = async (e) => {
    e.preventDefault();
    const id_cuota = document.getElementById('id_cuota_pago').value;
    const id_ahorro = document.getElementById('id_ahorro_pago').value;

    const response = await fetch('index.php?action=pagarCuotaPrestamo', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id_cuota, id_ahorro: id_ahorro || null })
    });
    const result = await response.json();
    if (result.success) {
        Swal.fire('Pagado', result.message, 'success').then(() => location.reload());
    } else {
        Swal.fire('Error', result.message, 'error');
    }
};

    const exportBtn = document.getElementById('exportBtn');
    if (exportBtn) exportBtn.onclick = () => window.location.href = 'index.php?action=prestamoExport';
});
</script>
<?php require_once 'views/layout/footer.php'; ?>