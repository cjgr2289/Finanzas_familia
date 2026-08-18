<?php
$current_action = $_GET['action'] ?? 'dashboard';
$is_auth_page = in_array($current_action, ['login', 'register']);

// Si no es página de autenticación, cerramos el contenedor app-container y mostramos el footer
if (!$is_auth_page): ?>
</div> <!-- cierra app-container -->

<footer class="app-footer">
    <div class="footer-content">
        <p>&copy; <?= date('Y') ?> CJGR Tecnologías. Todos los derechos reservados.</p>
        <div class="social-links">
            <a href="https://instagram.com/tuusuario" target="_blank" rel="noopener noreferrer" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://tiktok.com/@tuusuario" target="_blank" rel="noopener noreferrer" title="TikTok">
                <i class="fab fa-tiktok"></i>
            </a>
            <a href="https://twitter.com/tuusuario" target="_blank" rel="noopener noreferrer" title="X (Twitter)">
                <i class="fab fa-x-twitter"></i>
            </a>
        </div>
    </div>
</footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/app.js"></script>
</body>
</html>