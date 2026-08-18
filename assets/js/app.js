document.addEventListener('DOMContentLoaded', function() {
    const darkModeBtn = document.getElementById('darkModeBtn');
    if (darkModeBtn) {
        darkModeBtn.addEventListener('click', function() {
            const body = document.body;
            const isDark = body.classList.contains('dark-mode');
            const newMode = !isDark;
            
            if (newMode) {
                body.classList.add('dark-mode');
                darkModeBtn.textContent = '☀️ Modo claro';
            } else {
                body.classList.remove('dark-mode');
                darkModeBtn.textContent = '🌙 Modo oscuro';
            }
            
            // Guardar preferencia en BD via AJAX
            fetch('index.php?action=toggleDarkMode', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ modo_oscuro: newMode })
            }).catch(err => console.error('Error al guardar preferencia:', err));
        });
        
        // Ajustar texto del botón según el modo inicial
        if (document.body.classList.contains('dark-mode')) {
            darkModeBtn.textContent = '☀️ Modo claro';
        } else {
            darkModeBtn.textContent = '🌙 Modo oscuro';
        }
    }
});