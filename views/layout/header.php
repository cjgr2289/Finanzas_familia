<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finanzas Familiares</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/png" href="assets/img/favicon_io/favicon.ico">
</head>
<body class="<?php echo isset($modo_oscuro) && $modo_oscuro ? 'dark-mode' : ''; ?>">
<?php
// Determinar si es una página de autenticación (login/register)
$current_action = $_GET['action'] ?? 'login';
$is_auth_page = in_array($current_action, ['login', 'register', 'recuperar', 'restablecer']);

// Solo abrir el contenedor principal si NO es página de autenticación
if (!$is_auth_page):
?>
<div class="app-container">
<?php endif; ?>