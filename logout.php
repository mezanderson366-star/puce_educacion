<?php
declare(strict_types=1);

require __DIR__ . '/includes/funciones.php';

// Borra los datos de la sesión y vuelve al login.
$_SESSION = [];
session_regenerate_id(true);

redirigirConMensaje('info', 'Cerraste sesión correctamente.', 'login.php');
