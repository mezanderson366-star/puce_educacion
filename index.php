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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventario de bienes</title>
    <style>
        :root { color-scheme: light; font-family: Arial, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px 16px; }
        main { max-width: 1000px; margin: 0 auto; }
        h1 { margin: 0 0 8px; color: #173b68; }
        h2 { margin-top: 0; color: #173b68; }
        .intro { margin: 0 0 24px; color: #526176; }
        .formularios { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .panel { padding: 24px; background: #fff; border: 1px solid #dce4ef; border-radius: 12px; box-shadow: 0 5px 18px #1720330b; }
        label { display: block; margin: 14px 0 6px; font-weight: 600; }
        input, select { width: 100%; padding: 11px 12px; border: 1px solid #b9c6d8; border-radius: 6px; font: inherit; }
        input:focus, select:focus { outline: 2px solid #8bb9f0; border-color: #2868a8; }
        button { margin-top: 20px; padding: 12px 18px; border: 0; border-radius: 6px; color: #fff; background: #175a96; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #104574; }
        .mensaje { margin: 0 0 20px; padding: 13px 16px; border-radius: 7px; }
        .exito { color: #14532d; background: #dcfce7; }
        .error { color: #842029; background: #f8d7da; }
        .aviso { margin: 0 0 20px; padding: 13px 16px; color: #744210; background: #fff3cd; border-radius: 7px; }
        .ayuda { color: #526176; font-size: .9rem; }
    </style>
</head>
<body>
<main>
    <h1>Inventario de bienes</h1>
    <p class="intro">Registra propietarios y bienes institucionales.</p>

    <?php if ($mensaje): ?>
        <p class="mensaje <?= escapar($mensaje['tipo']) ?>" role="status"><?= escapar($mensaje['texto']) ?></p>
    <?php endif; ?>

    <?php if ($errorConexion !== null): ?>
        <p class="aviso" role="alert"><?= escapar($errorConexion) ?></p>
    <?php endif; ?>

    <div class="formularios">
        <section class="panel" aria-labelledby="titulo-propietario">
            <h2 id="titulo-propietario">Registrar propietario</h2>
            <form method="post" action="index.php">
                <input type="hidden" name="token_formulario" value="<?= escapar($_SESSION['token_formulario']) ?>">
                <input type="hidden" name="accion" value="guardar_propietario">

                <label for="cex_propietario">Cédula</label>
                <input id="cex_propietario" name="cex_propietario" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required>

                <label for="ape_propietario">Apellidos</label>
                <input id="ape_propietario" name="ape_propietario" autocomplete="family-name" required>

                <label for="nom_propietario">Nombres</label>
                <input id="nom_propietario" name="nom_propietario" autocomplete="given-name" required>

                <label for="car_propietario">Cargo</label>
                <input id="car_propietario" name="car_propietario" required>

                <label for="tel_propietario">Teléfono</label>
                <input id="tel_propietario" name="tel_propietario" type="tel" autocomplete="tel" required>

                <button type="submit" <?= $errorConexion !== null ? 'disabled' : '' ?>>Guardar propietario</button>
            </form>
        </section>

        <section class="panel" aria-labelledby="titulo-bien">
            <h2 id="titulo-bien">Registrar bien</h2>
            <form method="post" action="index.php">
                <input type="hidden" name="token_formulario" value="<?= escapar($_SESSION['token_formulario']) ?>">
                <input type="hidden" name="accion" value="guardar_bien">

                <label for="nom_bien">Nombre del bien</label>
                <input id="nom_bien" name="nom_bien" maxlength="255" required>
                <p class="ayuda">Se guardará automáticamente en mayúsculas.</p>

                <label for="ubi_bien">Ubicación</label>
                <input id="ubi_bien" name="ubi_bien" required>

                <label for="est_bien">Estado</label>
                <select id="est_bien" name="est_bien" required>
                    <option value="">Selecciona el estado</option>
                    <option value="bueno">Bueno</option>
                    <option value="malo">Malo</option>
                    <option value="regular">Regular</option>
                </select>

                <label for="usu_bien">Registrado por</label>
                <input id="usu_bien" name="usu_bien" required>

                <label for="pro_bien">Asignar a</label>
                <select id="pro_bien" name="pro_bien" required>
                    <option value="">Selecciona un propietario</option>
                    <?php foreach ($propietarios as $propietario): ?>
                        <option value="<?= (int) $propietario['idx_propietario'] ?>">
                            <?= escapar($propietario['ape_propietario'] . ' ' . $propietario['nom_propietario'] . ' — ' . $propietario['cex_propietario']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$propietarios): ?>
                    <p class="ayuda">Primero registra un propietario para poder asignarle un bien.</p>
                <?php endif; ?>

                <button type="submit" <?= $errorConexion !== null || !$propietarios ? 'disabled' : '' ?>>Guardar bien</button>
            </form>
        </section>
    </div>
</main>
</body>
</html>