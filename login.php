<?php
declare(strict_types=1);

require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/iconos.php';

// Si ya inició sesión, va directo al dashboard.
if (!empty($_SESSION['usuario'])) {
    header('Location: dashboard.php');
    exit;
}

$pdo = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!tokenValido()) {
        redirigirConMensaje('error', 'La sesión del formulario venció. Intenta nuevamente.', 'login.php');
    }
    if (!$pdo instanceof PDO) {
        redirigirConMensaje('error', 'No se pudo conectar con la base de datos.', 'login.php');
    }

    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    if ($usuario === '' || $clave === '') {
        redirigirConMensaje('error', 'Ingresa tu usuario y contraseña.', 'login.php');
    }

    try {
        $consulta = $pdo->prepare(
            'SELECT id_usuario, usu_usuario, cla_usuario, nom_usuario
             FROM tbl_usuarios
             WHERE usu_usuario = :usuario
             LIMIT 1'
        );
        $consulta->execute(['usuario' => $usuario]);
        $fila = $consulta->fetch();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        redirigirConMensaje('error', 'Falta la tabla de usuarios. Importa database/usuarios.sql en phpMyAdmin.', 'login.php');
    }

    // password_verify compara la contraseña escrita con la guardada cifrada.
    if (!$fila || !password_verify($clave, $fila['cla_usuario'])) {
        redirigirConMensaje('error', 'Usuario o contraseña incorrectos.', 'login.php');
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = $fila['usu_usuario'];
    $_SESSION['nombre'] = $fila['nom_usuario'];

    redirigirConMensaje('exito', 'Bienvenido, ' . $fila['nom_usuario'] . '.', 'dashboard.php');
}

$mensaje = tomarMensaje();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · GestiónPro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pagina-login">
    <main class="tarjeta-login">
        <div class="marca marca-grande">
            <?= icono('escudo') ?>
            <span>Gestión<strong>Pro</strong></span>
        </div>

        <h1>Iniciar sesión</h1>
        <p class="texto-suave">Accede al sistema de gestión</p>

        <form method="post" action="login.php">
            <input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>">

            <label for="usuario">Usuario</label>
            <div class="campo-con-icono">
                <?= icono('usuario') ?>
                <input id="usuario" name="usuario" placeholder="Ingresa tu usuario"
                       autocomplete="username" required autofocus>
            </div>

            <label for="clave">Contraseña</label>
            <div class="campo-con-icono">
                <?= icono('candado') ?>
                <input id="clave" name="clave" type="password" placeholder="Ingresa tu contraseña"
                       autocomplete="current-password" required>
                <button type="button" class="ver-clave" aria-label="Mostrar contraseña"
                        data-toast="Muestra u oculta la contraseña que escribiste.">
                    <?= icono('ojo') ?>
                </button>
            </div>

            <button type="submit" class="boton-principal"
                    data-toast="Entrar: verifica tus datos y abre el dashboard.">
                <?= icono('candado') ?> Entrar
            </button>
        </form>
    </main>

<?php require __DIR__ . '/includes/pie.php'; ?>
