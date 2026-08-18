<?php require_once 'views/layout/header.php'; ?>
<div class="auth-container">
    <div class="auth-row">
        <div class="auth-brand">
            <div class="logo-wrapper">
                <img src="assets/img/LOGO.png" alt="Finanzas Familiares" class="auth-logo">
            </div>
            <h1>Finanzas Familiares</h1>
            <p>Únete a nuestra plataforma y toma el control de tus finanzas familiares.</p>
            <div class="brand-features">
                <span><i class="fas fa-chart-line"></i> Dashboards interactivos</span>
                <span><i class="fas fa-bell"></i> Recordatorios inteligentes</span>
                <span><i class="fas fa-lock"></i> Seguro y privado</span>
            </div>
        </div>
        <div class="auth-form">
            <div class="auth-card">
                <h2><i class="fas fa-user-plus"></i> Registro de Familia</h2>
                <?php if (isset($_SESSION['error'])): ?>
                    <script>Swal.fire('Error', '<?= addslashes($_SESSION['error']) ?>', 'error');</script>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <form id="registerForm" action="index.php?action=doRegister" method="POST">
                    <h3><i class="fas fa-users"></i> Datos de la familia</h3>
                    <div class="input-group">
                        <i class="fas fa-home"></i>
                        <input type="text" name="nombre_familia" placeholder="Nombre de la familia" required>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-user-friends"></i>
                        <input type="number" name="cantidad_integrantes" placeholder="Cantidad de integrantes" required>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-user-tie"></i>
                        <input type="text" name="responsable_nombre" placeholder="Nombre del responsable" required>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-id-card"></i>
                        <input type="text" name="identificacion_responsable" placeholder="Identificación" required>
                    </div>

                    <h3><i class="fas fa-user-shield"></i> Datos del administrador</h3>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nombre" placeholder="Nombre completo" required>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Correo electrónico" required>
                    </div>
                    <div class="input-group" style="position: relative;">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Contraseña (mínimo 6 caracteres)" required>
                        <i class="fas fa-eye toggle-password" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #aaa;"></i>
                    </div>
                    <div class="input-group" style="position: relative;">
                        <i class="fas fa-check-circle"></i>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Repetir contraseña" required>
                        <i class="fas fa-eye toggle-confirm" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #aaa;"></i>
                    </div>
                    <button type="submit" id="registerBtn"><i class="fas fa-check-circle"></i> Registrarse</button>
                </form>
                <p class="register-link">¿Ya tienes cuenta? <a href="index.php?action=login">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Mostrar/ocultar contraseña
document.querySelector('.toggle-password')?.addEventListener('click', function() {
    const pwd = document.getElementById('password');
    const type = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
    pwd.setAttribute('type', type);
    this.classList.toggle('fa-eye-slash');
});
document.querySelector('.toggle-confirm')?.addEventListener('click', function() {
    const pwd = document.getElementById('confirm_password');
    const type = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
    pwd.setAttribute('type', type);
    this.classList.toggle('fa-eye-slash');
});

// Validación en cliente y spinner
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    if (password !== confirm) {
        e.preventDefault();
        Swal.fire('Error', 'Las contraseñas no coinciden', 'error');
        return false;
    }
    if (password.length < 6) {
        e.preventDefault();
        Swal.fire('Error', 'La contraseña debe tener al menos 6 caracteres', 'error');
        return false;
    }
    const btn = document.getElementById('registerBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registrando...';
    btn.disabled = true;
});
</script>

<style>
/* ===== ESTILOS COMPACTOS SIN SCROLL ===== */
.auth-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    padding: 20px;
}
.auth-row {
    display: flex;
    flex-wrap: wrap;
    max-width: 1100px;
    width: 100%;
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    max-height: 90vh;
}
.auth-brand {
    flex: 1;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: white;
    padding: 20px 25px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    overflow-y: auto;
}
.auth-form {
    flex: 1;
    padding: 20px 25px;
    background: var(--card-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
}
.auth-card {
    width: 100%;
    max-width: 500px;
}
.logo-wrapper {
    background: rgba(255,255,255,0.15);
    border-radius: 60%;
    padding: 12px;
    margin-bottom: 12px;
}
.auth-logo {
    max-width: 100px;
    border-radius: 50%;
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    background: white;
    padding: 6px;
}
.auth-brand h1 {
    font-size: 1.5rem;
    margin-bottom: 8px;
}
.auth-brand p {
    font-size: 0.85rem;
    margin-bottom: 20px;
}
.brand-features {
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 0.8rem;
}
.brand-features span i {
    margin-right: 8px;
}
.auth-card h2 {
    text-align: center;
    margin-bottom: 15px;
    font-size: 1.4rem;
    color: #2c3e50;
}
.auth-card h3 {
    font-size: 0.9rem;
    margin: 12px 0 8px;
    border-left: 3px solid #2a5298;
    padding-left: 10px;
}
.input-group {
    position: relative;
    margin-bottom: 12px;
}
.input-group i:first-child {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
}
.input-group input {
    width: 100%;
    padding: 8px 12px 8px 40px;
    border: 1px solid #ddd;
    border-radius: 40px;
    background: #f9f9fc;
    font-size: 0.85rem;
    transition: 0.2s;
}
.input-group input:focus {
    border-color: #2a5298;
    background: white;
    outline: none;
    box-shadow: 0 0 0 3px rgba(42,82,152,0.1);
}
.auth-card button {
    width: 100%;
    padding: 10px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    border: none;
    border-radius: 40px;
    font-weight: bold;
    font-size: 0.9rem;
    cursor: pointer;
    transition: 0.2s;
    margin-top: 5px;
}
.auth-card button:hover {
    background: linear-gradient(135deg, #0f2b4f, #1e3c72);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
}
.register-link {
    text-align: center;
    margin-top: 15px;
    font-size: 0.85rem;
}
.toggle-password, .toggle-confirm {
    color: #aaa;
    transition: 0.2s;
}
.toggle-password:hover, .toggle-confirm:hover {
    color: #2a5298;
}
@media (max-height: 700px) {
    .auth-brand { padding: 12px 20px; }
    .auth-form { padding: 12px 20px; }
    .logo-wrapper { padding: 6px; margin-bottom: 6px; }
    .auth-logo { max-width: 70px; }
    .auth-brand h1 { font-size: 1.1rem; margin-bottom: 4px; }
    .auth-brand p { font-size: 0.7rem; margin-bottom: 10px; }
    .brand-features { display: none; }
    .auth-card h2 { font-size: 1.2rem; margin-bottom: 10px; }
    .auth-card h3 { font-size: 0.8rem; margin: 8px 0 5px; }
    .input-group { margin-bottom: 8px; }
    .input-group input { padding: 6px 12px 6px 36px; font-size: 0.75rem; }
    .auth-card button { padding: 7px; font-size: 0.8rem; }
    .register-link { margin-top: 8px; font-size: 0.75rem; }
}
@media (max-width: 768px) {
    .auth-row { flex-direction: column; max-height: none; }
    .auth-brand { padding: 20px; }
    .auth-form { padding: 20px; }
}
</style>
<?php require_once 'views/layout/footer.php'; ?>