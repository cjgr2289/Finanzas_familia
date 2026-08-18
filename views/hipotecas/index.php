<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-home"></i> Hipotecas</h1>
            <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
            <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nueva Hipoteca</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <?php if (empty($hipotecas)): ?>
        <div class="section">
            <p class="empty-msg">No hay hipotecas registradas. <a href="#" id="newBtnEmpty">Crea la primera aquí</a></p>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th><th>Acreedor</th><th>Monto Total</th><th>Monto Restante</th>
                    <th>Cuotas Totales</th><th>Cuotas Restantes</th><th>Valor Cuota</th><th>Próx. Pago</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hipotecas as $h): ?>
                <tr data-id="<?= $h['id'] ?>">
                    <td><?= $h['id'] ?></td>
                    <td><?= htmlspecialchars($h['acreedor']) ?></td>
                    <td>$<?= number_format($h['monto_total'], 2) ?></td>
                    <td>$<?= number_format($h['monto_restante'], 2) ?></td>
                    <td><?= $h['cuotas_totales'] ?></td>
                    <td><?= $h['cuotas_restantes'] ?></td>
                    <td>$<?= number_format($h['valor_cuota'], 2) ?></td>
                    <td><?= $h['fecha_proximo_pago'] ?></td>
                    <td>
                        <button class="editBtn" data-id="<?= $h['id'] ?>" title="Editar"><i class="fas fa-edit"></i></button>
                        <button class="deleteBtn" data-id="<?= $h['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        <?php if ($h['cuotas_restantes'] > 0): ?>
                        <button class="pagarBtn" data-id="<?= $h['id'] ?>" title="Pagar cuota"><i class="fas fa-money-bill-wave"></i></button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<!-- Modal para crear/editar hipoteca -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Nueva Hipoteca</h2>
            <span class="close">&times;</span>
        </div>
        <form id="hipotecaForm">
            <input type="hidden" name="id" id="id">
            <label>Acreedor:</label><input type="text" name="acreedor" id="acreedor" required>
            <label>Monto total:</label><input type="number" step="0.01" name="monto_total" id="monto_total" required>
            <label>Monto restante:</label><input type="number" step="0.01" name="monto_restante" id="monto_restante" required>
            <label>Cuotas totales:</label><input type="number" name="cuotas_totales" id="cuotas_totales" required>
            <label>Cuotas restantes:</label><input type="number" name="cuotas_restantes" id="cuotas_restantes" required>
            <label>Valor cuota:</label><input type="number" step="0.01" name="valor_cuota" id="valor_cuota" required>
            <label>Fecha próximo pago:</label><input type="date" name="fecha_proximo_pago" id="fecha_proximo_pago" required>
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<!-- Modal para pagar con caja de ahorro -->
<div id="modalPagarConAhorro" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-piggy-bank"></i> Pagar cuota de hipoteca</h2>
            <span class="closeAhorroModal">&times;</span>
        </div>
        <form id="formPagarConAhorro">
            <input type="hidden" name="id_hipoteca" id="id_hipoteca_pago">
            <label>Seleccionar caja de ahorro (opcional):</label>
            <select name="id_ahorro" id="id_ahorro_pago">
                <option value="">-- Usar saldo disponible (sin caja) --</option>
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
    const modalForm = document.getElementById('modalForm');
    const modalPagar = document.getElementById('modalPagarConAhorro');
    const newBtn = document.getElementById('newBtn');
    const newBtnEmpty = document.getElementById('newBtnEmpty');
    const closeBtn = modalForm.querySelector('.close');
    const closeAhorro = modalPagar.querySelector('.closeAhorroModal');
    const form = document.getElementById('hipotecaForm');
    const exportBtn = document.getElementById('exportBtn');

    // Abrir modal de pago con caja
    document.querySelectorAll('.pagarBtn').forEach(btn => {
        btn.onclick = () => {
            document.getElementById('id_hipoteca_pago').value = btn.dataset.id;
            modalPagar.style.display = 'flex';
        };
    });
    if (closeAhorro) closeAhorro.onclick = () => modalPagar.style.display = 'none';
    window.onclick = (e) => { if (e.target == modalPagar) modalPagar.style.display = 'none'; };

    // Enviar pago con opción de caja
    const formPagar = document.getElementById('formPagarConAhorro');
    formPagar.onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('id_hipoteca_pago').value;
        const id_ahorro = document.getElementById('id_ahorro_pago').value;
        const response = await fetch('index.php?action=pagarCuotaHipoteca', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, id_ahorro: id_ahorro || null })
        });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Pagado', 'Cuota registrada correctamente', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', result.message || 'No se pudo pagar', 'error');
        }
    };

    // CRUD de hipotecas (crear, editar, eliminar)
    const abrirModal = (titulo, limpiar = true) => {
        modalForm.style.display = 'flex';
        document.getElementById('modalTitle').innerHTML = titulo;
        if (limpiar) {
            form.reset();
            document.getElementById('id').value = '';
        }
    };
    if (newBtn) newBtn.onclick = () => abrirModal('<i class="fas fa-plus-circle"></i> Nueva Hipoteca', true);
    if (newBtnEmpty) newBtnEmpty.onclick = () => abrirModal('<i class="fas fa-plus-circle"></i> Nueva Hipoteca', true);
    if (closeBtn) closeBtn.onclick = () => modalForm.style.display = 'none';
    window.onclick = (e) => { if (e.target == modalForm) modalForm.style.display = 'none'; };

    form.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const id = document.getElementById('id').value;
        const action = id ? 'hipotecaEdit' : 'hipotecaCreate';
        const response = await fetch(`index.php?action=${action}`, { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Éxito', 'Guardado correctamente', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', 'No se pudo guardar', 'error');
        }
    };

    // Editar
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.onclick = () => {
            const row = btn.closest('tr');
            document.getElementById('id').value = btn.dataset.id;
            document.getElementById('acreedor').value = row.cells[1].innerText;
            document.getElementById('monto_total').value = row.cells[2].innerText.replace(/[$,]/g, '');
            document.getElementById('monto_restante').value = row.cells[3].innerText.replace(/[$,]/g, '');
            document.getElementById('cuotas_totales').value = row.cells[4].innerText;
            document.getElementById('cuotas_restantes').value = row.cells[5].innerText;
            document.getElementById('valor_cuota').value = row.cells[6].innerText.replace(/[$,]/g, '');
            document.getElementById('fecha_proximo_pago').value = row.cells[7].innerText;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Hipoteca';
            modalForm.style.display = 'flex';
        };
    });

    // Eliminar
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({ title: '¿Eliminar hipoteca?', icon: 'warning', showCancelButton: true });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=hipotecaDelete', {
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

    if (exportBtn) exportBtn.onclick = () => window.location.href = 'index.php?action=hipotecaExport';
});
</script>
<?php require_once 'views/layout/footer.php'; ?>