<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-arrow-down"></i> Gastos</h1>
            <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
            <div style="display: inline-block; margin: 0 5px;">
                <button id="toggleFuturosBtn" class="btn-export" style="background:#6c757d;"><i class="fas fa-eye-slash"></i> Mostrar futuros</button>
                <button id="togglePagadosBtn" class="btn-export" style="background:#6c757d;"><i class="fas fa-eye-slash"></i> Mostrar pagados</button>
            </div>
            <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nuevo Gasto</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <!-- Tabla de gastos PENDIENTES DEL MES ACTUAL (siempre visible) -->
    <div class="section">
        <h3><i class="fas fa-hourglass-half"></i> Gastos pendientes del mes actual</h3>
        <table class="data-table" id="gastosPendientesMesActualTable">
            <thead>
                <tr><th>ID</th><th>Monto</th><th>Fecha</th><th>Categoría</th><th>Descripción</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php if (empty($gastos_pendientes_mes_actual)): ?>
                    <tr><td colspan="6" style="text-align:center;">No hay gastos pendientes este mes</td></tr>
                <?php else: ?>
                    <?php foreach ($gastos_pendientes_mes_actual as $g): ?>
                    <tr data-id="<?= $g['id'] ?>">
                        <td><?= $g['id'] ?></td>
                        <td class="monto"><?= number_format($g['monto'], 2) ?></td>
                        <td class="fecha"><?= $g['fecha'] ?></td>
                        <td class="categoria"><?= $g['categoria'] ?></td>
                        <td class="descripcion"><?= htmlspecialchars($g['descripcion']) ?></td>
                        <td>
                            <button class="pagarGastoBtn" data-id="<?= $g['id'] ?>" title="Pagar"><i class="fas fa-money-bill-wave"></i></button>
                            <button class="editBtn" data-id="<?= $g['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="deleteBtn" data-id="<?= $g['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Tabla de gastos PENDIENTES FUTUROS (oculta) -->
    <div id="futurosContainer" style="display: none;">
        <div class="section">
            <h3><i class="fas fa-calendar-alt"></i> Gastos pendientes de meses futuros</h3>
            <table class="data-table" id="gastosPendientesFuturosTable">
                <thead>
                    <tr><th>ID</th><th>Monto</th><th>Fecha</th><th>Categoría</th><th>Descripción</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($gastos_pendientes_futuros)): ?>
                        <tr><td colspan="6" style="text-align:center;">No hay gastos pendientes en meses futuros</td></tr>
                    <?php else: ?>
                        <?php foreach ($gastos_pendientes_futuros as $g): ?>
                        <tr data-id="<?= $g['id'] ?>">
                            <td><?= $g['id'] ?></td>
                            <td class="monto"><?= number_format($g['monto'], 2) ?></td>
                            <td class="fecha"><?= $g['fecha'] ?></td>
                            <td class="categoria"><?= $g['categoria'] ?></td>
                            <td class="descripcion"><?= htmlspecialchars($g['descripcion']) ?></td>
                            <td>
                                <button class="pagarGastoBtn" data-id="<?= $g['id'] ?>" title="Pagar"><i class="fas fa-money-bill-wave"></i></button>
                                <button class="editBtn" data-id="<?= $g['id'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $g['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabla de gastos YA PAGADOS (oculta) -->
    <div id="pagadosContainer" style="display: none;">
        <div class="section">
            <h3><i class="fas fa-check-circle"></i> Gastos ya pagados</h3>
            <table class="data-table" id="gastosPagadosTable">
                <thead>
                    <tr><th>ID</th><th>Monto</th><th>Fecha</th><th>Categoría</th><th>Descripción</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($gastos_pagados)): ?>
                        <tr><td colspan="6" style="text-align:center;">No hay gastos pagados</td></tr>
                    <?php else: ?>
                        <?php foreach ($gastos_pagados as $g): ?>
                        <tr data-id="<?= $g['id'] ?>">
                            <td><?= $g['id'] ?></td>
                            <td class="monto"><?= number_format($g['monto'], 2) ?></td>
                            <td class="fecha"><?= $g['fecha'] ?></td>
                            <td class="categoria"><?= $g['categoria'] ?></td>
                            <td class="descripcion"><?= htmlspecialchars($g['descripcion']) ?></td>
                            <td>
                                <button class="editBtn" data-id="<?= $g['id'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $g['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal para crear/editar gasto (centrado) -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle">Nuevo Gasto</h2>
        <form id="gastoForm">
            <input type="hidden" name="id" id="id">
            <label>Monto:</label><input type="number" step="0.01" name="monto" id="monto" required>
            <label>Fecha:</label><input type="date" name="fecha" id="fecha" required>
            <label>Categoría:</label>
            <select name="categoria" id="categoria">
                <option value="fijo">Fijo</option><option value="variable">Variable</option><option value="servicio">Servicio</option>
                <option value="ahorro">Ahorro</option>
            </select>
            <label>Descripción:</label><input type="text" name="descripcion" id="descripcion">
            <label><input type="checkbox" name="pagado" id="pagado" value="1"> ¿Pagado?</label>
            <div id="ahorroContainer" style="display: none;">
                <label>Seleccionar caja de ahorro:</label>
                <select name="id_ahorro" id="id_ahorro">
                    <option value="">-- Seleccione --</option>
                    <?php 
                    $ahorros = (new Ahorro())->getAllByFamilia($_SESSION['id_familia']);
                    foreach ($ahorros as $a): ?>
                        <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre_caja']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div id="mesesContainer" style="display: none;">
                <label>Número de meses (para gastos fijos recurrentes):</label>
                <input type="number" name="meses" id="meses" min="1" max="60" value="1">
                <small>Dejar 1 para un solo gasto</small>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<!-- Modal para pagar gasto con caja de ahorro -->
<div id="modalPagarGasto" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-piggy-bank"></i> Pagar gasto</h2>
            <span class="closePagarModal">&times;</span>
        </div>
        <form id="formPagarGasto">
            <input type="hidden" name="id_gasto" id="id_gasto_pago">
            <label>Seleccionar caja de ahorro (opcional):</label>
            <select name="id_ahorro" id="id_ahorro_pago_gasto">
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

</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalForm');
    const newBtn = document.getElementById('newBtn');
    const closeBtn = document.querySelector('.close');
    const form = document.getElementById('gastoForm');
    const exportBtn = document.getElementById('exportBtn');
    const futurosContainer = document.getElementById('futurosContainer');
    const pagadosContainer = document.getElementById('pagadosContainer');
    const toggleFuturosBtn = document.getElementById('toggleFuturosBtn');
    const togglePagadosBtn = document.getElementById('togglePagadosBtn');
    const categoriaSelect = document.getElementById('categoria');
    const mesesContainer = document.getElementById('mesesContainer');
    const ahorroContainer = document.getElementById('ahorroContainer');

    // Mostrar/ocultar futuros
    let futurosVisible = false;
    if (toggleFuturosBtn) {
        toggleFuturosBtn.addEventListener('click', () => {
            futurosVisible = !futurosVisible;
            futurosContainer.style.display = futurosVisible ? 'block' : 'none';
            toggleFuturosBtn.innerHTML = futurosVisible ? '<i class="fas fa-eye"></i> Ocultar futuros' : '<i class="fas fa-eye-slash"></i> Mostrar futuros';
        });
    }
    let pagadosVisible = false;
    if (togglePagadosBtn) {
        togglePagadosBtn.addEventListener('click', () => {
            pagadosVisible = !pagadosVisible;
            pagadosContainer.style.display = pagadosVisible ? 'block' : 'none';
            togglePagadosBtn.innerHTML = pagadosVisible ? '<i class="fas fa-eye"></i> Ocultar pagados' : '<i class="fas fa-eye-slash"></i> Mostrar pagados';
        });
    }

    // Mostrar/ocultar meses y selector de ahorro según categoría
    if (categoriaSelect) {
        categoriaSelect.addEventListener('change', function() {
            mesesContainer.style.display = (this.value === 'fijo') ? 'block' : 'none';
            ahorroContainer.style.display = (this.value === 'ahorro') ? 'block' : 'none';
        });
        mesesContainer.style.display = (categoriaSelect.value === 'fijo') ? 'block' : 'none';
        ahorroContainer.style.display = (categoriaSelect.value === 'ahorro') ? 'block' : 'none';
    }

    // CRUD (abrir modal, editar, eliminar, pagar)
    if (newBtn) newBtn.onclick = () => {
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Nuevo Gasto';
        form.reset();
        document.getElementById('id').value = '';
        document.getElementById('pagado').checked = false;
    };
    if (closeBtn) closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (e) => { if (e.target == modal) modal.style.display = 'none'; };

    // Editar
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.onclick = () => {
            const row = btn.closest('tr');
            const id = btn.dataset.id;
            document.getElementById('id').value = id;
            document.getElementById('monto').value = row.querySelector('.monto').innerText.replace(/[$,]/g, '');
            document.getElementById('fecha').value = row.querySelector('.fecha').innerText;
            document.getElementById('categoria').value = row.querySelector('.categoria').innerText;
            document.getElementById('descripcion').value = row.querySelector('.descripcion').innerText;
            document.getElementById('pagado').checked = false;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Gasto';
            modal.style.display = 'flex';
        };
    });

    // Eliminar
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({ title: '¿Eliminar?', text: 'No se podrá revertir', icon: 'warning', showCancelButton: true });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=gastoDelete', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                const result = await response.json();
                if (result.success) Swal.fire('Eliminado', '', 'success').then(() => location.reload());
                else Swal.fire('Error', 'No se pudo eliminar', 'error');
            }
        };
    });

    // Pagar gasto (marcarPagado)
    document.querySelectorAll('.pagarGastoBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({ title: 'Pagar gasto', text: '¿Marcar este gasto como pagado?', icon: 'question', showCancelButton: true });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=gastoPagar', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                const result = await response.json();
                if (result.success) Swal.fire('Pagado', 'Gasto marcado como pagado', 'success').then(() => location.reload());
                else Swal.fire('Error', 'No se pudo pagar', 'error');
            }
        };
    });

    // Dentro de DOMContentLoaded:
document.querySelectorAll('.pagarGastoBtn').forEach(btn => {
    btn.onclick = () => {
        document.getElementById('id_gasto_pago').value = btn.dataset.id;
        modalPagarGasto.style.display = 'flex';
    };
});

const modalPagarGasto = document.getElementById('modalPagarGasto');
const closePagarGasto = modalPagarGasto.querySelector('.closePagarModal');
if (closePagarGasto) closePagarGasto.onclick = () => modalPagarGasto.style.display = 'none';
window.onclick = (e) => { if (e.target == modalPagarGasto) modalPagarGasto.style.display = 'none'; };

document.getElementById('formPagarGasto').onsubmit = async (e) => {
    e.preventDefault();
    const id_gasto = document.getElementById('id_gasto_pago').value;
    const id_ahorro = document.getElementById('id_ahorro_pago_gasto').value;
    const response = await fetch('index.php?action=gastoPagarConAhorro', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id_gasto, id_ahorro: id_ahorro || null })
    });
    const result = await response.json();
    if (result.success) {
        Swal.fire('Pagado', result.message, 'success').then(() => location.reload());
    } else {
        Swal.fire('Error', result.message, 'error');
    }
};

    // Enviar formulario
    form.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const id = document.getElementById('id').value;
        const action = id ? 'gastoEdit' : 'gastoCreate';
        const response = await fetch(`index.php?action=${action}`, { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) Swal.fire('Éxito', 'Guardado correctamente', 'success').then(() => location.reload());
        else Swal.fire('Error', 'No se pudo guardar', 'error');
    };

    if (exportBtn) exportBtn.onclick = () => window.location.href = 'index.php?action=gastoExport';
});
</script>
<?php require_once 'views/layout/footer.php'; ?>