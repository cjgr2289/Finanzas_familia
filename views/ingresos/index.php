<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-arrow-up"></i> Ingresos</h1>
            <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
            <div style="display: inline-block; margin: 0 5px;">
                <button id="toggleFuturosBtn" class="btn-export" style="background:#6c757d;"><i class="fas fa-eye-slash"></i> Mostrar futuros</button>
                <button id="toggleRecibidosBtn" class="btn-export" style="background:#6c757d;"><i class="fas fa-eye-slash"></i> Mostrar recibidos</button>
            </div>
            <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nuevo Ingreso</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <!-- Tabla de ingresos PENDIENTES DEL MES ACTUAL (siempre visible) -->
    <div class="section">
        <h3><i class="fas fa-clock"></i> Ingresos pendientes del mes actual</h3>
        <table class="data-table" id="ingresosPendientesMesActualTable">
            <thead>
                <tr><th>ID</th><th>Monto</th><th>Fecha</th><th>Tipo</th><th>Descripción</th><th>Periodicidad</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php if (empty($ingresos_pendientes_mes_actual)): ?>
                    <tr><td colspan="7" style="text-align:center;">No hay ingresos pendientes este mes</td></tr>
                <?php else: ?>
                    <?php foreach ($ingresos_pendientes_mes_actual as $i): ?>
                    <tr data-id="<?= $i['id'] ?>">
                        <td><?= $i['id'] ?></td>
                        <td class="monto"><?= number_format($i['monto'], 2) ?></td>
                        <td class="fecha"><?= $i['fecha'] ?></td>
                        <td class="tipo"><?= $i['tipo'] ?></td>
                        <td class="descripcion"><?= htmlspecialchars($i['descripcion']) ?></td>
                        <td class="periodicidad"><?= $i['periodicidad'] ?></td>
                        <td>
                            <button class="marcarRecibido" data-id="<?= $i['id'] ?>" title="Marcar como recibido"><i class="fas fa-check-double"></i></button>
                            <button class="editBtn" data-id="<?= $i['id'] ?>"><i class="fas fa-edit"></i></button>
                            <button class="deleteBtn" data-id="<?= $i['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Tabla de ingresos PENDIENTES FUTUROS (oculta inicialmente) -->
    <div id="futurosContainer" style="display: none;">
        <div class="section">
            <h3><i class="fas fa-calendar-alt"></i> Ingresos pendientes de meses futuros</h3>
            <table class="data-table" id="ingresosPendientesFuturosTable">
                <thead>
                    <tr><th>ID</th><th>Monto</th><th>Fecha</th><th>Tipo</th><th>Descripción</th><th>Periodicidad</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($ingresos_pendientes_futuros)): ?>
                        <tr><td colspan="7" style="text-align:center;">No hay ingresos pendientes en meses futuros</td></tr>
                    <?php else: ?>
                        <?php foreach ($ingresos_pendientes_futuros as $i): ?>
                        <tr data-id="<?= $i['id'] ?>">
                            <td><?= $i['id'] ?></td>
                            <td class="monto"><?= number_format($i['monto'], 2) ?></td>
                            <td class="fecha"><?= $i['fecha'] ?></td>
                            <td class="tipo"><?= $i['tipo'] ?></td>
                            <td class="descripcion"><?= htmlspecialchars($i['descripcion']) ?></td>
                            <td class="periodicidad"><?= $i['periodicidad'] ?></td>
                            <td>
                                <button class="marcarRecibido" data-id="<?= $i['id'] ?>" title="Marcar como recibido"><i class="fas fa-check-double"></i></button>
                                <button class="editBtn" data-id="<?= $i['id'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $i['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabla de ingresos YA RECIBIDOS (oculta inicialmente) -->
    <div id="recibidosContainer" style="display: none;">
        <div class="section">
            <h3><i class="fas fa-check-circle"></i> Ingresos ya recibidos</h3>
            <table class="data-table" id="ingresosRecibidosTable">
                <thead>
                    <tr><th>ID</th><th>Monto</th><th>Fecha</th><th>Tipo</th><th>Descripción</th><th>Periodicidad</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($ingresos_recibidos)): ?>
                        <tr><td colspan="7" style="text-align:center;">No hay ingresos recibidos</td></tr>
                    <?php else: ?>
                        <?php foreach ($ingresos_recibidos as $i): ?>
                        <tr data-id="<?= $i['id'] ?>">
                            <td><?= $i['id'] ?></td>
                            <td class="monto"><?= number_format($i['monto'], 2) ?></td>
                            <td class="fecha"><?= $i['fecha'] ?></td>
                            <td class="tipo"><?= $i['tipo'] ?></td>
                            <td class="descripcion"><?= htmlspecialchars($i['descripcion']) ?></td>
                            <td class="periodicidad"><?= $i['periodicidad'] ?></td>
                            <td>
                                <button class="editBtn" data-id="<?= $i['id'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="deleteBtn" data-id="<?= $i['id'] ?>"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal (centrado) - mismo de antes -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle">Nuevo Ingreso</h2>
        <form id="ingresoForm">
            <input type="hidden" name="id" id="id">
            <label>Monto:</label><input type="number" step="0.01" name="monto" id="monto" required>
            <label>Fecha:</label><input type="date" name="fecha" id="fecha" required>
            <label>Tipo:</label>
            <select name="tipo" id="tipo">
                <option value="fijo">Fijo</option><option value="variable">Variable</option>
            </select>
            <label>Descripción:</label><input type="text" name="descripcion" id="descripcion">
            <label>Periodicidad:</label>
            <select name="periodicidad" id="periodicidad">
                <option value="único">Único</option><option value="mensual">Mensual</option><option value="anual">Anual</option>
            </select>
            <label><input type="checkbox" name="recibido" id="recibido" value="1"> ¿Recibido?</label>
            <div id="mesesContainer" style="display: none;">
                <label>Número de meses (para ingresos fijos recurrentes):</label>
                <input type="number" name="meses" id="meses" min="1" max="60" value="1">
                <small>Dejar 1 para un solo ingreso</small>
            </div>
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalForm');
    const newBtn = document.getElementById('newBtn');
    const closeBtn = document.querySelector('.close');
    const form = document.getElementById('ingresoForm');
    const exportBtn = document.getElementById('exportBtn');
    const futurosContainer = document.getElementById('futurosContainer');
    const recibidosContainer = document.getElementById('recibidosContainer');
    const toggleFuturosBtn = document.getElementById('toggleFuturosBtn');
    const toggleRecibidosBtn = document.getElementById('toggleRecibidosBtn');
    const tipoSelect = document.getElementById('tipo');
    const mesesContainer = document.getElementById('mesesContainer');

    let futurosVisible = false;
    let recibidosVisible = false;

    // Mostrar/ocultar futuros
    if (toggleFuturosBtn) {
        toggleFuturosBtn.addEventListener('click', () => {
            futurosVisible = !futurosVisible;
            futurosContainer.style.display = futurosVisible ? 'block' : 'none';
            toggleFuturosBtn.innerHTML = futurosVisible ? '<i class="fas fa-eye"></i> Ocultar futuros' : '<i class="fas fa-eye-slash"></i> Mostrar futuros';
        });
    }
    // Mostrar/ocultar recibidos
    if (toggleRecibidosBtn) {
        toggleRecibidosBtn.addEventListener('click', () => {
            recibidosVisible = !recibidosVisible;
            recibidosContainer.style.display = recibidosVisible ? 'block' : 'none';
            toggleRecibidosBtn.innerHTML = recibidosVisible ? '<i class="fas fa-eye"></i> Ocultar recibidos' : '<i class="fas fa-eye-slash"></i> Mostrar recibidos';
        });
    }

    // Control del campo meses para ingresos fijos recurrentes
    if (tipoSelect) {
        tipoSelect.addEventListener('change', function() {
            mesesContainer.style.display = (this.value === 'fijo') ? 'block' : 'none';
        });
        mesesContainer.style.display = (tipoSelect.value === 'fijo') ? 'block' : 'none';
    }

    // CRUD (igual que antes)
    if (newBtn) newBtn.onclick = () => {
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Nuevo Ingreso';
        form.reset();
        document.getElementById('id').value = '';
        document.getElementById('recibido').checked = false;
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
            document.getElementById('tipo').value = row.querySelector('.tipo').innerText;
            document.getElementById('descripcion').value = row.querySelector('.descripcion').innerText;
            document.getElementById('periodicidad').value = row.querySelector('.periodicidad').innerText;
            document.getElementById('recibido').checked = false;
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Ingreso';
            modal.style.display = 'flex';
        };
    });

    // Marcar recibido
    document.querySelectorAll('.marcarRecibido').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const result = await Swal.fire({ title: '¿Marcar como recibido?', text: 'Este ingreso pasará a la lista de recibidos', icon: 'question', showCancelButton: true });
            if (result.isConfirmed) {
                const response = await fetch('index.php?action=ingresoRecibir', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                const data = await response.json();
                if (data.success) Swal.fire('Éxito', 'Ingreso marcado como recibido', 'success').then(() => location.reload());
                else Swal.fire('Error', 'No se pudo marcar', 'error');
            }
        };
    });

    // Eliminar
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({ title: '¿Eliminar?', text: 'No se podrá revertir', icon: 'warning', showCancelButton: true });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=ingresoDelete', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                const result = await response.json();
                if (result.success) Swal.fire('Eliminado', '', 'success').then(() => location.reload());
                else Swal.fire('Error', 'No se pudo eliminar', 'error');
            }
        };
    });

    // Enviar formulario
    form.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const id = document.getElementById('id').value;
        const action = id ? 'ingresoEdit' : 'ingresoCreate';
        const response = await fetch(`index.php?action=${action}`, { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) Swal.fire('Éxito', 'Guardado correctamente', 'success').then(() => location.reload());
        else Swal.fire('Error', 'No se pudo guardar', 'error');
    };

    if (exportBtn) exportBtn.onclick = () => window.location.href = 'index.php?action=ingresoExport';
});
</script>
<?php require_once 'views/layout/footer.php'; ?>