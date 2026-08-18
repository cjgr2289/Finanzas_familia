<?php require_once 'views/layout/header.php'; ?>
<?php require_once 'views/layout/sidebar.php'; ?>
<main class="main-content">
    <style>
        .config-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }
        .config-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .config-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .config-card h2 {
            font-size: 1.3rem;
            margin-top: 0;
            margin-bottom: 1rem;
            border-left: 4px solid var(--primary-color);
            padding-left: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .config-card label {
            display: block;
            margin-top: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-color);
        }
        .config-card input, .config-card select {
            width: 100%;
            padding: 8px 12px;
            margin-top: 4px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-color);
            color: var(--text-color);
            transition: border 0.2s;
        }
        .config-card input:focus, .config-card select:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        .config-card button {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background: var(--success-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: opacity 0.2s;
        }
        .config-card button:hover {
            opacity: 0.9;
        }
        .btn-test {
            background: var(--info-color) !important;
            margin-top: 10px !important;
        }
        .success-message {
            color: green;
            font-size: 0.8rem;
            margin-top: 8px;
        }
    </style>

    <header class="top-bar">
        <h1><i class="fas fa-cog"></i> Configuración del Sistema</h1>
         <a href="index.php?action=logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
    </header>

    <div class="config-grid">
        <!-- Tarjeta: Saldo Inicial -->
        <div class="config-card">
            <h2><i class="fas fa-coins"></i> Saldo Inicial</h2>
            <p class="help-text">Define el dinero con el que empiezas (efectivo, cuentas, etc.)</p>
            <form id="saldoInicialForm">
                <label>Saldo inicial ($):</label>
                <input type="number" step="0.01" name="saldo_inicial" id="saldo_inicial" value="<?= number_format($saldo_inicial ?? 0, 2) ?>" required>
                <button type="submit"><i class="fas fa-save"></i> Actualizar Saldo</button>
            </form>
            <div id="saldoMessage" class="success-message"></div>
        </div>

        <!-- Tarjeta: Configuración de Correo -->
        <div class="config-card">
            <h2><i class="fas fa-envelope"></i> Correo Electrónico (SMTP)</h2>
            <form id="configForm">
                <label>Servidor SMTP:</label>
                <input type="text" name="smtp_host" value="<?= htmlspecialchars($config['smtp_host'] ?? '') ?>" required>
                <label>Puerto:</label>
                <input type="number" name="smtp_port" value="<?= $config['smtp_port'] ?? '' ?>" required>
                <label>Usuario SMTP:</label>
                <input type="text" name="smtp_user" value="<?= htmlspecialchars($config['smtp_user'] ?? '') ?>" required>
                <label>Contraseña:</label>
                <input type="password" name="smtp_password" value="<?= htmlspecialchars($config['smtp_password'] ?? '') ?>" required>
                <label>Encriptación:</label>
                <select name="smtp_encryption">
                    <option value="tls" <?= ($config['smtp_encryption'] ?? '') == 'tls' ? 'selected' : '' ?>>TLS</option>
                    <option value="ssl" <?= ($config['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' ?>>SSL</option>
                </select>
                <label>Correo remitente:</label>
                <input type="email" name="email_from" value="<?= htmlspecialchars($config['email_from'] ?? '') ?>" required>
                <label>Nombre remitente:</label>
                <input type="text" name="nombre_from" value="<?= htmlspecialchars($config['nombre_from'] ?? '') ?>" required>
                <button type="submit"><i class="fas fa-save"></i> Guardar configuración</button>
                <button type="button" id="testEmailBtn" class="btn-test"><i class="fas fa-paper-plane"></i> Enviar correo de prueba</button>
            </form>
            <div id="mailMessage" class="success-message"></div>
        </div>
    </div>
</main>

<script>
// Manejo del formulario de saldo inicial
const saldoForm = document.getElementById('saldoInicialForm');
if (saldoForm) {
    saldoForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(saldoForm);
        const response = await fetch('index.php?action=updateSaldoInicial', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        const msgDiv = document.getElementById('saldoMessage');
        if (result.success) {
            msgDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + result.message;
            msgDiv.style.color = 'green';
            setTimeout(() => { msgDiv.innerHTML = ''; }, 3000);
        } else {
            msgDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + (result.message || 'Error');
            msgDiv.style.color = 'red';
        }
    });
}

// Manejo del formulario de correo
const configForm = document.getElementById('configForm');
if (configForm) {
    configForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(configForm);
        const response = await fetch('index.php?action=configUpdate', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        const msgDiv = document.getElementById('mailMessage');
        if (result.success) {
            msgDiv.innerHTML = '<i class="fas fa-check-circle"></i> Configuración guardada';
            msgDiv.style.color = 'green';
            setTimeout(() => { msgDiv.innerHTML = ''; }, 3000);
        } else {
            msgDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error al guardar';
            msgDiv.style.color = 'red';
        }
    });
}

// Prueba de correo
const testBtn = document.getElementById('testEmailBtn');
if (testBtn) {
    testBtn.addEventListener('click', async () => {
        const response = await fetch('index.php?action=testEmail', { method: 'POST' });
        const result = await response.json();
        const msgDiv = document.getElementById('mailMessage');
        if (result.success) {
            msgDiv.innerHTML = '<i class="fas fa-check-circle"></i> Correo de prueba enviado';
            msgDiv.style.color = 'green';
        } else {
            msgDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error al enviar';
            msgDiv.style.color = 'red';
        }
        setTimeout(() => { msgDiv.innerHTML = ''; }, 3000);
    });
}
</script>
<?php require_once 'views/layout/footer.php'; ?>