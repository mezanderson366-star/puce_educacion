<?php
declare(strict_types=1);

require __DIR__ . '/includes/funciones.php';

// Página de entrada: si hay sesión va al dashboard, si no al login.
header('Location: ' . (empty($_SESSION['usuario']) ? 'login.php' : 'dashboard.php'));
exit;
