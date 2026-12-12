<?php
// Parte superior común: barra de arriba y menú lateral.
// Antes de incluirlo, cada página define $titulo y $paginaActiva.

$opcionesMenu = [
    'dashboard' => [
        'url' => 'dashboard.php',
        'icono' => 'dashboard',
        'nombre' => 'Dashboard',
        'ayuda' => 'Dashboard: resumen general del sistema.',
    ],
    'trabajadores' => [
        'url' => 'trabajadores.php',
        'icono' => 'trabajadores',
        'nombre' => 'Registro de trabajadores',
        'ayuda' => 'Registro de trabajadores: agrega y consulta al personal.',
    ],
    'inventario' => [
        'url' => 'inventario.php',
        'icono' => 'inventario',
        'nombre' => 'Inventario',
        'ayuda' => 'Inventario: registra los bienes y a quién están asignados.',
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapar($titulo) ?> · GestiónPro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="app">
    <header class="barra-superior">
        <a class="marca" href="dashboard.php">
            <?= icono('escudo') ?>
            <span>Gestión<strong>Pro</strong></span>
        </a>
        <div class="usuario-actual">
            <span class="avatar"><?= icono('usuario') ?></span>
            <span><?= escapar($_SESSION['nombre'] ?? '') ?></span>
        </div>
    </header>

    <nav class="menu-lateral" aria-label="Menú principal">
        <?php foreach ($opcionesMenu as $clave => $opcion): ?>
            <a href="<?= $opcion['url'] ?>"
               class="boton-icono<?= $paginaActiva === $clave ? ' activo' : '' ?>"
               aria-label="<?= escapar($opcion['nombre']) ?>"
               data-toast="<?= escapar($opcion['ayuda']) ?>">
                <?= icono($opcion['icono']) ?>
            </a>
        <?php endforeach; ?>

        <a href="logout.php" class="boton-icono salir"
           aria-label="Cerrar sesión"
           data-toast="Cerrar sesión: sale del sistema de forma segura.">
            <?= icono('salir') ?>
        </a>
    </nav>

    <main class="contenido">
