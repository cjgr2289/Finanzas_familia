<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Finanzas</h2>

        <button id="closeSidebarBtn" class="close-sidebar-btn">&times;</button>
    </div>

    <div class="familia-nombre">
        <i class="fas fa-users"></i> Familia <?= htmlspecialchars($_SESSION['nombre_familia'] ?? 'Mi Familia') ?>
    </div>
    <nav>
        <a href="index.php?action=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="index.php?action=ingresos"><i class="fas fa-arrow-up"></i> Ingresos</a>
        <a href="index.php?action=gastos"><i class="fas fa-arrow-down"></i> Gastos</a>
        <a href="index.php?action=servicios"><i class="fas fa-bolt"></i> Servicios</a>
        <a href="index.php?action=tarjetas"><i class="fas fa-credit-card"></i> Tarjetas</a>
        <a href="index.php?action=prestamos"><i class="fas fa-hand-holding-usd"></i> Préstamos</a>
        <a href="index.php?action=hipotecas"><i class="fas fa-home"></i> Hipotecas</a>
        <a href="index.php?action=ahorros"><i class="fas fa-piggy-bank"></i> Ahorros</a>
        <a href="index.php?action=configuracion"><i class="fas fa-cog"></i> Configuración</a>
    </nav>
    <div class="dark-mode-toggle">
        <button id="darkModeBtn"><i class="fas fa-moon"></i> Modo oscuro</button>
    </div>
</aside>

<button id="menuToggle" class="menu-toggle-btn"><i class="fas fa-bars"></i></button>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const closeSidebar = document.getElementById('closeSidebarBtn');

    function openSidebar() {
        sidebar.classList.add('open');
        document.body.classList.add('sidebar-open');
    }

    function closeSidebarFunc() {
        sidebar.classList.remove('open');
        document.body.classList.remove('sidebar-open');
    }

    function toggleSidebar() {
        if (sidebar.classList.contains('open')) {
            closeSidebarFunc();
        } else {
            openSidebar();
        }
    }

    // Evento del botón hamburguesa: alterna
    menuToggle.addEventListener('click', toggleSidebar);

    // Botón X: cierra
    if (closeSidebar) closeSidebar.addEventListener('click', closeSidebarFunc);

    // Cerrar al hacer clic fuera del sidebar en móvil
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                closeSidebarFunc();
            }
        }
    });

    // Al redimensionar a escritorio, asegurar que el sidebar esté cerrado (y visible por CSS)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeSidebarFunc();
        }
    });
});
</script>