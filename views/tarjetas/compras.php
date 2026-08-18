<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-shopping-cart"></i> Compras de la Tarjeta</h1>
            <button id="backBtn" class="btn-export"><i class="fas fa-arrow-left"></i> Volver</button>
            <button id="newCompraBtn" class="btn-primary"><i class="fas fa-plus"></i> Nueva Compra</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Monto Total</th>
                <th>Valor Cuota</th>
                <th>Cuotas</th>
                <th>Cuotas Pagadas</th>
                <th>Fecha Compra</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($compras as $c): 
                $valor_cuota = $c['cuotas_totales'] > 0 ? $c['monto_total'] / $c['cuotas_totales'] : 0;
            ?>
            <tr data-id="<?= $c['id'] ?>" data-total-cuotas="<?= $c['cuotas_totales'] ?>" data-pagadas="<?= $c['cuotas_pagadas'] ?>">
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['descripcion']) ?></td>
                <td>$<?= number_format($c['monto_total'], 2) ?></td>
                <td>$<?= number_format($valor_cuota, 2) ?></td>
                <td><?= $c['cuotas_totales'] ?></td>
                <td><?= $c['cuotas_pagadas'] ?></td>
                <td><?= $c['fecha_compra'] ?></td>
                <td>
                    <?php if ($c['cuotas_pagadas'] < $c['cuotas_totales']): ?>
                        <button class="pagarCuotaBtn" data-id="<?= $c['id_tarjeta'] ?>" title="Pagar cuota">
                            <i class="fas fa-money-bill-wave"></i>
                        </button>
                    <?php else: ?>
                        <span class="pagado-label">✓ Pagado</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<!-- Modal para nueva compra -->
<div id="modalCompra" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-plus-circle"></i> Nueva Compra en Cuotas</h2>
            <span class="close">&times;</span>
        </div>
        <form id="compraForm">
            <input type="hidden" name="id_tarjeta" id="id_tarjeta" value="<?= $_GET['id'] ?>">
            <label>Descripción:</label><input type="text" name="descripcion" required>
            <label>Monto total:</label><input type="number" step="0.01" name="monto_total" required>
            <label>Número de cuotas:</label><input type="number" name="cuotas" min="1" required>
            <label>Fecha de compra:</label><input type="date" name="fecha_compra" required>
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<!-- Modal para pagar cuota con caja de ahorro -->
<div id="modalPagarConAhorro" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-piggy-bank"></i> Pagar cuota de tarjeta</h2>
            <span class="closePagarModal">&times;</span>
        </div>
        <form id="formPagarConAhorro">
            <input type="hidden" name="id_tarjeta" id="id_tarjeta_pago">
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
    const modalCompra = document.getElementById('modalCompra');
    const modalPagar = document.getElementById('modalPagarConAhorro');
    const newBtn = document.getElementById('newCompraBtn');
    const closeBtnCompra = modalCompra.querySelector('.close');
    const closePagar = modalPagar.querySelector('.closePagarModal');
    const formCompra = document.getElementById('compraForm');
    const formPagar = document.getElementById('formPagarConAhorro');
    const backBtn = document.getElementById('backBtn');

    backBtn.onclick = () => window.location.href = 'index.php?action=tarjetas';
    newBtn.onclick = () => modalCompra.style.display = 'flex';
    closeBtnCompra.onclick = () => modalCompra.style.display = 'none';
    window.onclick = (e) => {
        if (e.target == modalCompra) modalCompra.style.display = 'none';
        if (e.target == modalPagar) modalPagar.style.display = 'none';
    };

    formCompra.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(formCompra);
        const response = await fetch('index.php?action=compraCreate', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Éxito', 'Compra registrada', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', 'No se pudo guardar', 'error');
        }
    };

    document.querySelectorAll('.pagarCuotaBtn').forEach(btn => {
        btn.onclick = () => {
            document.getElementById('id_tarjeta_pago').value = btn.dataset.id;
            modalPagar.style.display = 'flex';
        };
    });

    if (closePagar) closePagar.onclick = () => modalPagar.style.display = 'none';

    formPagar.onsubmit = async (e) => {
        e.preventDefault();
        const id_tarjeta = document.getElementById('id_tarjeta_pago').value;
        const id_ahorro = document.getElementById('id_ahorro_pago').value;
        const response = await fetch('index.php?action=pagarCuota', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id_tarjeta, id_ahorro: id_ahorro || null })
        });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Pagado', result.message, 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    };
});
</script>

<?php require_once 'views/layout/footer.php'; ?>