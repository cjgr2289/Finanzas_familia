<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <div class="top-bar">
        <div>
            <h1><i class="fas fa-credit-card"></i> Tarjetas de Crédito</h1>
            <button id="exportBtn" class="btn-export"><i class="fas fa-file-csv"></i> Exportar CSV</button>
            <button id="newBtn" class="btn-primary"><i class="fas fa-plus"></i> Nueva Tarjeta</button>
        </div>
        <div>
            <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
        </div>
    </div>

    <table class="data-table" id="tarjetasTable">
        <thead>
            <tr>
                <th>ID</th><th>Banco</th><th>Límite</th><th>Deuda Actual</th><th>Corte</th><th>Pago</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tarjetas as $t): ?>
            <tr data-id="<?= $t['id'] ?>">
                <td><?= $t['id'] ?></td>
                <td><?= htmlspecialchars($t['nombre_banco']) ?></td>
                <td>$<?= number_format($t['limite_total'], 2) ?></td>
                <td>$<?= number_format($t['deuda_actual'], 2) ?></td>
                <td><?= $t['fecha_corte'] ?></td>
                <td><?= $t['fecha_pago'] ?></td>
                <td>
                    <button class="comprasBtn" data-id="<?= $t['id'] ?>" title="Ver compras"><i class="fas fa-shopping-cart"></i></button>
                    <button class="editBtn" data-id="<?= $t['id'] ?>" title="Editar"><i class="fas fa-edit"></i></button>
                    <button class="deleteBtn" data-id="<?= $t['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<!-- Modal para crear/editar tarjeta -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalTitle">Nueva Tarjeta</h2>
        <form id="tarjetaForm">
            <input type="hidden" name="id" id="id">
            <label>Banco:</label><input type="text" name="nombre_banco" id="nombre_banco" required>
            <label>Límite total:</label><input type="number" step="0.01" name="limite_total" id="limite_total" required>
            <label>Día de corte (1-31):</label><input type="number" name="fecha_corte" id="fecha_corte" min="1" max="31" required>
            <label>Día de pago (1-31):</label><input type="number" name="fecha_pago" id="fecha_pago" min="1" max="31" required>
            <button type="submit"><i class="fas fa-save"></i> Guardar</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalForm');
    const newBtn = document.getElementById('newBtn');
    const closeBtn = document.querySelector('.close');
    const form = document.getElementById('tarjetaForm');

    newBtn.onclick = () => {
        modal.style.display = 'flex';
        form.reset();
        document.getElementById('id').value = '';
        document.getElementById('modalTitle').innerText = 'Nueva Tarjeta';
    };
    closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (e) => { if (e.target == modal) modal.style.display = 'none'; };

    form.onsubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const id = document.getElementById('id').value;
        const action = id ? 'tarjetaEdit' : 'tarjetaCreate';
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
            document.getElementById('nombre_banco').value = row.cells[1].innerText;
            document.getElementById('limite_total').value = row.cells[2].innerText.replace(/[$,]/g, '');
            document.getElementById('fecha_corte').value = row.cells[4].innerText;
            document.getElementById('fecha_pago').value = row.cells[5].innerText;
            document.getElementById('modalTitle').innerText = 'Editar Tarjeta';
            modal.style.display = 'flex';
        };
    });

    // Eliminar
    document.querySelectorAll('.deleteBtn').forEach(btn => {
        btn.onclick = async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({
                title: '¿Eliminar tarjeta?',
                text: 'Se eliminarán todas las compras asociadas',
                icon: 'warning',
                showCancelButton: true
            });
            if (confirm.isConfirmed) {
                const response = await fetch('index.php?action=tarjetaDelete', {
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

    // Ver compras
    document.querySelectorAll('.comprasBtn').forEach(btn => {
        btn.onclick = () => {
            const id = btn.dataset.id;
            window.location.href = `index.php?action=compras&id=${id}`;
        };
    });

    document.getElementById('exportBtn').onclick = () => window.location.href = 'index.php?action=tarjetaExport';
});
</script>
<?php require_once 'views/layout/footer.php'; ?>