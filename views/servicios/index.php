<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-bolt"></i> Servicios</h1>
            <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
            <div style="display: inline-block; margin: 0 5px;">
                <button id="toggleFuturosBtn" class="btn-export" style="background:#6c757d;"><i class="fas fa-eye-slash"></i> Mostrar futuros</button>
                <button id="togglePagadosBtn" class="btn-export" style="background:#6c757d;"><i class="fas fa-eye-slash"></i> Mostrar pagados</button>
            </div>
            <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nuevo Servicio</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <!-- Tabla de servicios PENDIENTES DEL MES ACTUAL (siempre visible) -->
    <div class="section">
        <h3><i class="fas fa-hourglass-half"></i> Servicios pendientes del mes actual</h3>
        <table class="data-table" id="serviciosPendientesMesActualTable">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Monto</th><th>Fecha Vencimiento</th><th>Acciones</th><tr>
            </thead>
            <tbody>
                <?php if (empty($servicios_pendientes_mes_actual)): ?>
                    <tr><td colspan="5" style="text-align:center;">No hay servicios pendientes este mes</td><tr>
                <?php else: ?>
                    <?php foreach ($servicios_pendientes_mes_actual as $s): ?>
                    <tr data-id="<?= $s['id'] ?>">
                        <td><?= $s['id'] ?></td>
                        <td><?= htmlspecialchars($s['nombre']) ?></td>
                        <td>$<?= number_format($s['monto'], 2) ?></td>
                        <td><?= $s['fecha_vencimiento'] ?></td>
                        <td>
                            <button class="pagarServicioBtn" data-id="<?= $s['id'] ?>" title="Pagar"><i class="fas fa-money-bill-wave"></i></button>
                            <button class="editBtn" data-id="<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="deleteBtn" data-id="<?= $s['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Tabla de servicios PENDIENTES FUTUROS (oculta) -->
    <div id="futurosContainer" style="display: none;">
        <div class="section">
            <h3><i class="fas fa-calendar-alt"></i> Servicios pendientes de meses futuros</h3>
            <table class="data-table" id="serviciosPendientesFuturosTable">
                <thead>
                    <tr><th>ID</th><th>Nombre</th><th>Monto</th><th>Fecha Vencimiento</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($servicios_pendientes_futuros)): ?>
                        <tr><td colspan="5" style="text-align:center;">No hay servicios pendientes en meses futuros</td></tr>
                    <?php else: ?>
                        <?php foreach ($servicios_pendientes_futuros as $s): ?>
                        <tr data-id="<?= $s['id'] ?>">
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['nombre']) ?></td>
                            <td class="monto">$<?= number_format($s['monto'], 2) ?></td>
                            <td class="fecha_vencimiento"><?= $s['fecha_vencimiento'] ?></td>
                            <td>
                                <button class="pagarServicioBtn" data-id="<?= $s['id'] ?>" title="Pagar"><i class="fas fa-money-bill-wave"></i></button>
                                <button class="editBtn" data-id="<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $s['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabla de servicios YA PAGADOS (oculta) -->
    <div id="pagadosContainer" style="display: none;">
        <div class="section">
            <h3><i class="fas fa-check-circle"></i> Servicios ya pagados</h3>
            <table class="data-table" id="serviciosPagadosTable">
                <thead>
                    <tr><th>ID</th><th>Nombre</th><th>Monto</th><th>Fecha Vencimiento</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($servicios_pagados)): ?>
                        <tr><td colspan="5" style="text-align:center;">No hay servicios pagados</td></tr>
                    <?php else: ?>
                        <?php foreach ($servicios_pagados as $s): ?>
                        <tr data-id="<?= $s['id'] ?>">
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['nombre']) ?></td>
                            <td>$<?= number_format($s['monto'], 2) ?></td>
                            <td><?= $s['fecha_vencimiento'] ?></td>
                            <td>
                                <button class="editBtn" data-id="<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $s['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal para crear/editar servicio (centrado) -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle"><i class="fas fa-plus-circle"></i> Nuevo Servicio</h2>
        <form id="servicioForm">
            <input type="hidden" name="id" id="id">
            <label>Nombre:</label><input type="text" name="nombre" id="nombre" required>
            <label>Monto:</label><input type="number" step="0.01" name="monto" id="monto" required>
            <label>Fecha Vencimiento:</label><input type="date" name="fecha_vencimiento" id="fecha_vencimiento" required>
            <div id="mesesContainer" style="display: block;">
                <label>Número de meses (recurrente):</label>
                <input type="number" name="meses" id="meses" min="1" max="60" value="1">
                <small>Para un solo servicio, dejar 1</small>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<!-- Modal para pagar servicio con caja de ahorro -->
<div id="modalPagarConAhorro" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-piggy-bank"></i> Pagar servicio</h2>
            <span class="closePagarModal">&times;</span>
        </div>
        <form id="formPagarConAhorro">
            <input type="hidden" name="id_servicio" id="id_servicio_pago">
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
    const modalPagar = document.getElementById('modalPagarConAhorro');
    const newBtn = document.getElementById('newBtn');
    const closeBtn = document.querySelector('.close');
    const closePagar = modalPagar.querySelector('.closePagarModal');
    const form = document.getElementById('servicioForm');
    const exportBtn = document.getElementById('exportBtn');
    const futurosContainer = document.getElementById('futurosContainer');
    const pagadosContainer = document.getElementById('pagadosContainer');
    const toggleFuturosBtn = document.getElementById('toggleFuturosBtn');
    const togglePagadosBtn = document.getElementById('togglePagadosBtn');
    const formPagar = document.getElementById('formPagarConAhorro');

    let futurosVisible = false;
    let pagadosVisible = false;

    if (toggleFuturosBtn) {
        toggleFuturosBtn.addEventListener('click', () => {
            futurosVisible = !futurosVisible;
            futurosContainer.style.display = futurosVisible ? 'block' : 'none';
            toggleFuturosBtn.innerHTML = futurosVisible ? '<i class="fas fa-eye"></i> Ocultar futuros' : '<i class="fas fa-eye-slash"></i> Mostrar futuros';
        });
    }
    if (togglePagadosBtn) {
        togglePagadosBtn.addEventListener('click', () => {
            pagadosVisible = !pagadosVisible;
            pagadosContainer.style.display = pagadosVisible ? 'block' : 'none';
            togglePagadosBtn.innerHTML = pagadosVisible ? '<i class="fas fa-eye"></i> Ocultar pagados' : '<i class="fas fa-eye-slash"></i> Mostrar pagados';
        });
    }

    // CRUD
    if (newBtn) newBtn.onclick = () => {
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Nuevo Servicio';
        form.reset();
        document.getElementById('id').value = '';
        document.getElementById('meses').value = 1;
    };
    if (closeBtn) closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (e) => {
        if (e.target == modal) modal.style.display = 'none';
        if (e.target == modalPagar) modalPagar.style.display = 'none';
    };

    // Editar
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.onclick = () => {
            const row = btn.closest('tr');
            document.getElementById('id').value = btn.dataset.id;
            document.getElementById('nombre').value = row.cells[1].innerText;
            document.getElementById('monto').value = row.cells[2].innerText.replace(/[$,]/g, '');
            document.getElementById('fecha_vencimiento').value = row.cells[3].innerText;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Servicio';
            modal.style.display = 'flex';
        };
    });

    // Eliminar
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({ title: '¿Eliminar servicio?', icon: 'warning', showCancelButton: true });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=servicioDelete', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                const result = await response.json();
                if (result.success) Swal.fire('Eliminado', '', 'success').then(() => location.reload());
                else Swal.fire('Error', 'No se pudo eliminar', 'error');
            }
        };
    });

    // Abrir modal de pago (en lugar de pagar directamente)
    document.querySelectorAll('.pagarServicioBtn').forEach(btn => {
        btn.onclick = () => {
            document.getElementById('id_servicio_pago').value = btn.dataset.id;
            modalPagar.style.display = 'flex';
        };
    });

    // Cerrar modal de pago
    if (closePagar) closePagar.onclick = () => modalPagar.style.display = 'none';

    // Enviar pago con o sin caja de ahorro
    formPagar.onsubmit = async (e) => {
        e.preventDefault();
        const id_servicio = document.getElementById('id_servicio_pago').value;
        const id_ahorro = document.getElementById('id_ahorro_pago').value;
        const response = await fetch('index.php?action=servicioPagar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id_servicio, id_ahorro: id_ahorro || null })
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
        const action = id ? 'servicioEdit' : 'servicioCreate';
        const response = await fetch(`index.php?action=${action}`, { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) Swal.fire('Éxito', 'Guardado correctamente', 'success').then(() => location.reload());
        else Swal.fire('Error', 'No se pudo guardar', 'error');
    };

    if (exportBtn) exportBtn.onclick = () => window.location.href = 'index.php?action=servicioExport';
});
</script>
<?php require_once 'views/layout/footer.php'; ?>