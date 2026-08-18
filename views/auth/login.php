<?php $modo_oscuro = false; ?>
<?php require_once 'views/layout/header.php'; ?>
<div class="auth-container">
    <div class="auth-row">
        <!-- Columna izquierda con logo y texto -->
        <div class="auth-brand">
            <div class="logo-wrapper">
                <img src="assets/img/LOGO.png" alt="Finanzas Familiares" class="auth-logo">
            </div>
            <h1>Finanzas Familiares</h1>
            <p>Controla tus ingresos, gastos, ahorros y deudas en un solo lugar.</p>
            <div class="brand-features">
                <span><i class="fas fa-chart-line"></i> Dashboards interactivos</span>
                <span><i class="fas fa-bell"></i> Recordatorios inteligentes</span>
                <span><i class="fas fa-lock"></i> Seguro y privado</span>
                <p>&copy; <?= date('Y') ?> CJGR Tecnologías. Todos los derechos reservados.</p>
            </div>
        </div>
        <!-- Columna derecha formulario -->
        <div class="auth-form">
            <div class="auth-card">
                <h2><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</h2>
                <?php if (isset($_SESSION['error'])): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire('Error', '<?= addslashes($_SESSION['error']) ?>', 'error');
                        });
                    </script>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <?php if (isset($_SESSION['success'])): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire('Éxito', '<?= addslashes($_SESSION['success']) ?>', 'success');
                        });
                    </script>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                <form id="loginForm" action="index.php?action=doLogin" method="POST">
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Correo electrónico" required>
                    </div>
                    <div class="input-group" style="position: relative;">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Contraseña" required>
                        <i class="fas fa-eye toggle-password" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #aaa;"></i>
                    </div>
                    <button type="submit" id="loginBtn"><i class="fas fa-key"></i> Ingresar</button>
                </form>
                <p class="register-link">¿No tienes cuenta? <a href="index.php?action=register">Regístrate aquí</a></p>
               <p class="forgot-password"><a href="index.php?action=recuperar">¿Olvidaste tu contraseña?</a></p>
            </div>
        </div>
    </div>
</div>

<script>
// Mostrar/ocultar contraseña
document.querySelector('.toggle-password')?.addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    this.classList.toggle('fa-eye-slash');
});

// Spinner en el botón al enviar
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ingresando...';
    btn.disabled = true;
});


</script>

<style>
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
}
.auth-brand {
    flex: 1;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: white;
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.logo-wrapper {
    background: rgba(255,255,255,0.15);
    border-radius: 60%;
    padding: 20px;
    margin-bottom: 20px;
    display: inline-block;
}
.auth-logo {
    max-width: 130px;
    border-radius: 50%;
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    background: white;
    padding: 8px;
}
.auth-brand h1 {
    font-size: 1.8rem;
    margin-bottom: 15px;
    font-weight: 600;
}
.auth-brand p {
    font-size: 0.95rem;
    margin-bottom: 30px;
    opacity: 0.9;
}
.brand-features {
    display: flex;
    flex-direction: column;
    gap: 10px;
    font-size: 0.85rem;
}
.brand-features span i {
    margin-right: 8px;
    width: 24px;
}
.auth-form {
    flex: 1;
    padding: 40px;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
}
.auth-card {
    width: 100%;
    max-width: 500px;
}
.auth-card h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
}
.input-group {
    position: relative;
    margin-bottom: 20px;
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
    padding: 12px 12px 12px 45px;
    border: 1px solid #ddd;
    border-radius: 40px;
    background: #f9f9fc;
    font-size: 0.95rem;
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
    padding: 12px;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    border: none;
    border-radius: 40px;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.2s;
}
.auth-card button:hover {
    background: linear-gradient(135deg, #0f2b4f, #1e3c72);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
}
.register-link {
    text-align: center;
    margin-top: 25px;
    font-size: 0.9rem;
}
.forgot-password {
    text-align: center;
    margin-top: 10px;
    font-size: 0.85rem;
}
.forgot-password a {
    color: #2a5298;
    text-decoration: none;
}
.toggle-password {
    color: #aaa;
    transition: 0.2s;
}
.toggle-password:hover {
    color: #2a5298;
}
@media (max-width: 768px) {
    .auth-row { flex-direction: column; }
    .auth-brand { padding: 30px; }
    .auth-form { padding: 30px; }
    .auth-logo { max-width: 100px; }
}
</style>
<?php require_once 'views/layout/footer.php'; ?>