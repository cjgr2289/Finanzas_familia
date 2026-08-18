<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-piggy-bank"></i> Cajas de Ahorro</h1>
            <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
            <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nueva Caja</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <?php if (empty($ahorros)): ?>
        <div class="section">
            <p class="empty-msg">No hay cajas de ahorro registradas. <a href="#" id="newBtnEmpty">Crea la primera aquí</a></p>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th><th>Nombre</th><th>Meta</th><th>Monto Actual</th><th>Progreso</th><th>Fecha Límite</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ahorros as $a): 
                    $progreso = $a['meta'] > 0 ? round(($a['monto_actual'] / $a['meta']) * 100, 2) : 0;
                ?>
                <tr data-id="<?= $a['id'] ?>">
                    <td><?= $a['id'] ?></td>
                    <td><?= htmlspecialchars($a['nombre_caja']) ?></td>
                    <td>$<?= number_format($a['meta'], 2) ?></td>
                    <td>$<?= number_format($a['monto_actual'], 2) ?></td>
                    <td>
                        <div class="progress-bar" style="background:#e0e0e0; border-radius:10px; overflow:hidden; width:100%;">
                            <div class="progress-fill" style="width: <?= $progreso ?>%; background:#27ae60; text-align:center; color:white; font-size:0.7rem;"><?= $progreso ?>%</div>
                        </div>
                    </td>
                    <td><?= $a['fecha_limite'] ?? 'Sin fecha' ?></td>
                    <td>
                        <button class="agregarBtn" data-id="<?= $a['id'] ?>" title="Agregar dinero"><i class="fas fa-plus-circle"></i></button>
                        <button class="editBtn" data-id="<?= $a['id'] ?>" title="Editar"><i class="fas fa-edit"></i></button>
                        <button class="deleteBtn" data-id="<?= $a['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        <button class="retirarBtn" data-id="<?= $a['id'] ?>" title="Retirar dinero"><i class="fas fa-arrow-down"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<!-- Modal para crear/editar ahorro (centrado) -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle"><i class="fas fa-plus-circle"></i> Nueva Caja de Ahorro</h2>
            <span class="close">&times;</span>
        </div>
        <form id="ahorroForm">
            <input type="hidden" name="id" id="id">
            <label>Nombre:</label>
            <input type="text" name="nombre_caja" id="nombre_caja" required>
            <label>Meta ($):</label>
            <input type="number" step="0.01" name="meta" id="meta" required>
            <label>Fecha límite (opcional):</label>
            <input type="date" name="fecha_limite" id="fecha_limite">
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<!-- Modal para agregar dinero (centrado) -->
<div id="modalAgregar" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-plus-circle"></i> Agregar Dinero</h2>
            <span class="closeAgregar">&times;</span>
        </div>
        <form id="agregarForm">
            <input type="hidden" name="id" id="agregarId">
            <label>Cantidad a agregar ($):</label>
            <input type="number" step="0.01" name="monto" id="monto" required>
            <button type="submit"><i class="fas fa-save"></i> Agregar</button>
        </form>
    </div>
</div>

<div id="modalRetirar" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-arrow-down"></i> Retirar Dinero</h2>
            <span class="closeRetirar">&times;</span>
        </div>
        <form id="retirarForm">
            <input type="hidden" name="id" id="retirarId">
            <label>Cantidad a retirar ($):</label>
            <input type="number" step="0.01" name="monto" required>
            <button type="submit">Retirar</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalForm');
    const modalAgregar = document.getElementById('modalAgregar');
    const newBtn = document.getElementById('newBtn');
    const newBtnEmpty = document.getElementById('newBtnEmpty');
    const closeBtn = modal.querySelector('.close');
    const closeAgregar = modalAgregar.querySelector('.closeAgregar');
    const form = document.getElementById('ahorroForm');
    const agregarForm = document.getElementById('agregarForm');

    const abrirModal = (titulo, limpiar = true) => {
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerHTML = titulo;
        if (limpiar) {
            form.reset();
            document.getElementById('id').value = '';
        }
    };

    if (newBtn) newBtn.onclick = () => abrirModal('<i class="fas fa-plus-circle"></i> Nueva Caja de Ahorro', true);
    if (newBtnEmpty) newBtnEmpty.onclick = () => abrirModal('<i class="fas fa-plus-circle"></i> Nueva Caja de Ahorro', true);
    if (closeBtn) closeBtn.onclick = () => modal.style.display = 'none';
    if (closeAgregar) closeAgregar.onclick = () => modalAgregar.style.display = 'none';
    window.onclick = (e) => { if (e.target == modal) modal.style.display = 'none'; if (e.target == modalAgregar) modalAgregar.style.display = 'none'; };

    form.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const id = document.getElementById('id').value;
        const action = id ? 'ahorroEdit' : 'ahorroCreate';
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
            document.getElementById('nombre_caja').value = row.cells[1].innerText;
            document.getElementById('meta').value = row.cells[2].innerText.replace(/[$,]/g, '');
            const fechaLimite = row.cells[5].innerText;
            document.getElementById('fecha_limite').value = (fechaLimite !== 'Sin fecha') ? fechaLimite : '';
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Editar Caja';
            modal.style.display = 'flex';
        };
    });

    // Eliminar
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({
                title: '¿Eliminar caja?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true
            });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=ahorroDelete', {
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

    // Abrir modal de agregar dinero
    document.querySelectorAll('.agregarBtn').forEach(btn => {
        btn.onclick = () => {
            document.getElementById('agregarId').value = btn.dataset.id;
            modalAgregar.style.display = 'flex';
        };
    });

    agregarForm.onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('agregarId').value;
        const monto = document.getElementById('monto').value;
        const response = await fetch('index.php?action=ahorroAgregar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, monto })
        });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Agregado', 'Dinero añadido correctamente', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', 'No se pudo agregar el dinero', 'error');
        }
    };

    // =================== RETIRAR DINERO ===================
    const modalRetirar = document.getElementById('modalRetirar');
    const closeRetirar = modalRetirar.querySelector('.closeRetirar');
    const retirarForm = document.getElementById('retirarForm');

    // Abrir modal de retirar
    document.querySelectorAll('.retirarBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('retirarId').value = btn.dataset.id;
            modalRetirar.style.display = 'flex';
        });
    });
    if (closeRetirar) closeRetirar.onclick = () => modalRetirar.style.display = 'none';
    window.onclick = (e) => { if (e.target == modalRetirar) modalRetirar.style.display = 'none'; };

    retirarForm.onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('retirarId').value;
        const monto = document.querySelector('#retirarForm input[name="monto"]').value;
        const response = await fetch('index.php?action=ahorroRetirar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, monto })
        });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Retirado', 'Dinero retirado correctamente', 'success').then(() => location.reload());
        } else {
            Swal.fire('Error', result.message || 'No se pudo retirar', 'error');
        }
    };

    // Exportar
    const exportBtn = document.getElementById('exportBtn');
    if (exportBtn) exportBtn.onclick = () => window.location.href = 'index.php?action=ahorroExport';
});
</script>

<?php require_once 'views/layout/footer.php'; ?>