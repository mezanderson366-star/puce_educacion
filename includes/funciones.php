<?php
declare(strict_types=1);

// Funciones comunes que usan todas las páginas del sistema.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function mayusculas(string $valor): string
{
    if (function_exists('mb_strtoupper')) {
        return mb_strtoupper($valor, 'UTF-8');
    }

    return strtoupper(strtr($valor, [
        'á' => 'Á',
        'é' => 'É',
        'í' => 'Í',
        'ó' => 'Ó',
        'ú' => 'Ú',
        'ü' => 'Ü',
        'ñ' => 'Ñ',
    ]));
}

function cedulaValida(string $cedula): bool
{
    return preg_match('/^[0-9]{10}$/', $cedula) === 1;
}

// Devuelve la conexión PDO o null si MySQL no responde.
function conectar(): ?PDO
{
    static $pdo = null;
    static $intentado = false;

    if (!$intentado) {
        $intentado = true;
        try {
            $pdo = require __DIR__ . '/../conexion.php';
        } catch (PDOException $error) {
            error_log($error->getMessage());
            $pdo = null;
        }
    }

    return $pdo;
}

// Si no hay sesión iniciada, envía al usuario al login.
function requerirLogin(): void
{
    if (empty($_SESSION['usuario'])) {
        header('Location: login.php');
        exit;
    }
}

// Token para evitar que otro sitio envíe nuestros formularios (CSRF).
function tokenFormulario(): string
{
    if (empty($_SESSION['token_formulario'])) {
        $_SESSION['token_formulario'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_formulario'];
}

function tokenValido(): bool
{
    $token = isset($_POST['token_formulario']) && is_string($_POST['token_formulario'])
        ? $_POST['token_formulario']
        : '';

    return hash_equals(tokenFormulario(), $token);
}

// Guarda un mensaje (se muestra como toast) y redirige a la página indicada.
function redirigirConMensaje(string $tipo, string $mensaje, string $pagina): never
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $mensaje];
    header('Location: ' . $pagina);
    exit;
}

function tomarMensaje(): ?array
{
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);

    return $mensaje;
}
