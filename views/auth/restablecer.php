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
            <p>Ingresa tu nueva contraseña.</p>
            <div class="brand-features">
                <span><i class="fas fa-chart-line"></i> Dashboards interactivos</span>
                <span><i class="fas fa-bell"></i> Recordatorios inteligentes</span>
                <span><i class="fas fa-lock"></i> Seguro y privado</span>
            </div>
        </div>
        <!-- Columna derecha formulario -->
        <div class="auth-form">
            <div class="auth-card">
                <h2><i class="fas fa-lock-open"></i> Nueva contraseña</h2>
                <?php if (isset($_SESSION['error'])): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire('Error', '<?= addslashes($_SESSION['error']) ?>', 'error');
                        });
                    </script>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <form id="restablecerForm" action="index.php?action=restablecerPassword" method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">
                    <div class="input-group" style="position: relative;">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Nueva contraseña" required>
                        <i class="fas fa-eye toggle-password" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #aaa;"></i>
                    </div>
                    <div class="input-group" style="position: relative;">
                        <i class="fas fa-check-circle"></i>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Repetir contraseña" required>
                        <i class="fas fa-eye toggle-confirm" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #aaa;"></i>
                    </div>
                    <div class="password-requirements">
                        <small>La contraseña debe tener:</small>
                        <ul>
                            <li id="req-length">✓ Al menos 8 caracteres</li>
                            <li id="req-upper">✓ Una letra mayúscula</li>
                            <li id="req-number">✓ Un número</li>
                            <li id="req-special">✓ Un carácter especial</li>
                        </ul>
                    </div>
                    <button type="submit" id="submitBtn"><i class="fas fa-save"></i> Actualizar contraseña</button>
                </form>
                <p class="register-link"><a href="index.php?action=login">← Volver al inicio de sesión</a></p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('.toggle-password')?.addEventListener('click', function() {
    let input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye-slash');
});
document.querySelector('.toggle-confirm')?.addEventListener('click', function() {
    let input = document.getElementById('confirm_password');
    input.type = input.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye-slash');
});

const passwordInput = document.getElementById('password');
const reqLength = document.getElementById('req-length');
const reqUpper = document.getElementById('req-upper');
const reqNumber = document.getElementById('req-number');
const reqSpecial = document.getElementById('req-special');

passwordInput.addEventListener('input', function() {
    const val = this.value;
    reqLength.style.color = val.length >= 8 ? 'green' : 'red';
    reqUpper.style.color = /[A-Z]/.test(val) ? 'green' : 'red';
    reqNumber.style.color = /\d/.test(val) ? 'green' : 'red';
    reqSpecial.style.color = /[\W_]/.test(val) ? 'green' : 'red';
});

document.getElementById('restablecerForm')?.addEventListener('submit', function(e) {
    const pwd = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    const pattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
    if (!pattern.test(pwd)) {
        e.preventDefault();
        Swal.fire('Error', 'La contraseña no cumple con los requisitos de seguridad', 'error');
        return false;
    }
    if (pwd !== confirm) {
        e.preventDefault();
        Swal.fire('Error', 'Las contraseñas no coinciden', 'error');
        return false;
    }
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';
    btn.disabled = true;
});
</script>

<style>
/* ===== ESTILOS COMPACTOS (igual que login/register/recuperar) ===== */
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
.password-requirements {
    background: #f5f5f5;
    padding: 10px;
    border-radius: 8px;
    margin: 15px 0;
    font-size: 0.8rem;
}
.password-requirements ul {
    margin: 5px 0 0 20px;
    padding: 0;
}
.password-requirements li {
    list-style: none;
    font-size: 0.75rem;
}
@media (max-width: 768px) {
    .auth-row { flex-direction: column; }
    .auth-brand { padding: 30px; }
    .auth-form { padding: 30px; }
    .auth-logo { max-width: 100px; }
}
</style>
<?php require_once 'views/layout/footer.php'; ?>