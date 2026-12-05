<?php
declare(strict_types=1);

session_start();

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

function cedulaEcuatorianaValida(string $cedula): bool
{
    if (!preg_match('/^\d{10}$/', $cedula)) {
        return false;
    }

    $provincia = (int) substr($cedula, 0, 2);
    $tercerDigito = (int) $cedula[2];

    if ($provincia < 1 || $provincia > 24 || $tercerDigito > 5) {
        return false;
    }

    $suma = 0;
    for ($i = 0; $i < 9; $i++) {
        $digito = (int) $cedula[$i];
        if ($i % 2 === 0) {
            $digito *= 2;
            if ($digito > 9) {
                $digito -= 9;
            }
        }
        $suma += $digito;
    }

    $verificador = 10 - $suma % 10;
    if ($verificador === 10) {
        $verificador = 0;
    }
    return $verificador === (int) $cedula[9];
}

function redirigirConMensaje(string $tipo, string $mensaje): never
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $mensaje];
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['token_formulario'])) {
    $_SESSION['token_formulario'] = bin2hex(random_bytes(32));
}

$pdo = null;
$errorConexion = null;

try {
    $pdo = require __DIR__ . '/conexion.php';
} catch (PDOException $error) {
    error_log($error->getMessage());
    $errorConexion = 'No se pudo conectar con la base de datos. Revisa la configuración de MySQL.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo instanceof PDO) {
    $token = isset($_POST['token_formulario']) && is_string($_POST['token_formulario'])
        ? $_POST['token_formulario']
        : '';

    if (!hash_equals($_SESSION['token_formulario'], $token)) {
        redirigirConMensaje('error', 'La sesión del formulario venció. Intenta nuevamente.');
    }

    $accion = isset($_POST['accion']) && is_string($_POST['accion']) ? $_POST['accion'] : '';

    try {
        if ($accion === 'guardar_propietario') {
            $cedula = trim((string) ($_POST['cex_propietario'] ?? ''));
            $apellido = trim((string) ($_POST['ape_propietario'] ?? ''));
            $nombre = trim((string) ($_POST['nom_propietario'] ?? ''));
            $cargo = trim((string) ($_POST['car_propietario'] ?? ''));
            $telefono = trim((string) ($_POST['tel_propietario'] ?? ''));

            if (
                $cedula === '' || $apellido === '' || $nombre === ''
                || $cargo === '' || $telefono === ''
            ) {
                redirigirConMensaje('error', 'Completa todos los campos del propietario.');
            }

            if (!cedulaEcuatorianaValida($cedula)) {
                redirigirConMensaje('error', 'La cédula ecuatoriana no es válida.');
            }

            $consulta = $pdo->prepare(
                'SELECT 1 FROM tbl_propietario_educacion WHERE cex_propietario = :cedula LIMIT 1'
            );
            $consulta->execute(['cedula' => $cedula]);
            if ($consulta->fetchColumn()) {
                redirigirConMensaje('error', 'Ya existe un propietario registrado con esa cédula.');
            }

            $consulta = $pdo->prepare(
                'INSERT INTO tbl_propietario_educacion
                    (cex_propietario, ape_propietario, nom_propietario, car_propietario, tel_propietario)
                 VALUES
                    (:cedula, :apellido, :nombre, :cargo, :telefono)'
            );
            $consulta->execute([
                'cedula' => $cedula,
                'apellido' => $apellido,
                'nombre' => $nombre,
                'cargo' => $cargo,
                'telefono' => $telefono,
            ]);

            redirigirConMensaje('exito', 'Propietario registrado correctamente.');
        }

        if ($accion === 'guardar_bien') {
            $nombreBien = mayusculas(trim((string) ($_POST['nom_bien'] ?? '')));
            $ubicacion = trim((string) ($_POST['ubi_bien'] ?? ''));
            $estado = (string) ($_POST['est_bien'] ?? '');
            $usuario = trim((string) ($_POST['usu_bien'] ?? ''));
            $propietario = filter_var($_POST['pro_bien'] ?? null, FILTER_VALIDATE_INT);

            if (
                $nombreBien === '' || $ubicacion === '' || $usuario === ''
                || !in_array($estado, ['bueno', 'malo', 'regular'], true)
                || $propietario === false || $propietario === null
            ) {
                redirigirConMensaje('error', 'Completa los campos del bien y selecciona un propietario válido.');
            }

            $consulta = $pdo->prepare(
                'SELECT 1 FROM tbl_propietario_educacion WHERE idx_propietario = :id LIMIT 1'
            );
            $consulta->execute(['id' => $propietario]);
            if (!$consulta->fetchColumn()) {
                redirigirConMensaje('error', 'El propietario seleccionado ya no existe.');
            }

            $codigoTemporal = 'T' . strtoupper(bin2hex(random_bytes(4)));
            $pdo->beginTransaction();

            $consulta = $pdo->prepare(
                'INSERT INTO tbl_bienes
                    (cod_bien, nom_bien, ubi_bien, est_bien, usu_bien, pro_bien)
                 VALUES
                    (:codigo, :nombre, :ubicacion, :estado, :usuario, :propietario)'
            );
            $consulta->execute([
                'codigo' => $codigoTemporal,
                'nombre' => $nombreBien,
                'ubicacion' => $ubicacion,
                'estado' => $estado,
                'usuario' => $usuario,
                'propietario' => $propietario,
            ]);

            $idBien = (int) $pdo->lastInsertId();
            $codigoBien = 'BIEN-' . str_pad((string) $idBien, 6, '0', STR_PAD_LEFT);
            $consulta = $pdo->prepare(
                'UPDATE tbl_bienes SET cod_bien = :codigo WHERE id_bien = :id'
            );
            $consulta->execute(['codigo' => $codigoBien, 'id' => $idBien]);
            $pdo->commit();

            redirigirConMensaje('exito', 'Bien registrado correctamente con el código ' . $codigoBien . '.');
        }

        redirigirConMensaje('error', 'La acción solicitada no es válida.');
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($error->getMessage());
        redirigirConMensaje('error', 'No se pudo guardar la información. Verifica los datos y la estructura de las tablas.');
    }
}

$mensaje = $_SESSION['mensaje'] ?? null;
unset($_SESSION['mensaje']);
$propietarios = [];

if ($pdo instanceof PDO) {
    try {
        $consulta = $pdo->query(
            'SELECT idx_propietario, cex_propietario, ape_propietario, nom_propietario
             FROM tbl_propietario_educacion
             ORDER BY ape_propietario, nom_propietario'
        );
        $propietarios = $consulta->fetchAll();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $errorConexion = 'No se pudieron cargar los propietarios. Revisa la estructura de las tablas.';
    }
}

require __DIR__ . '/formulario.php';