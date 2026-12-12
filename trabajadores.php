<?php
declare(strict_types=1);

require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/iconos.php';
requerirLogin();

$pdo = conectar();
$errorConexion = $pdo instanceof PDO
    ? null
    : 'No se pudo conectar con la base de datos. Revisa la configuración de MySQL.';

// Guardar un trabajador (tabla tbl_propietario_educacion).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo instanceof PDO) {
    if (!tokenValido()) {
        redirigirConMensaje('error', 'La sesión del formulario venció. Intenta nuevamente.', 'trabajadores.php');
    }

    $cedula = trim((string) ($_POST['cex_propietario'] ?? ''));
    $apellido = trim((string) ($_POST['ape_propietario'] ?? ''));
    $nombre = trim((string) ($_POST['nom_propietario'] ?? ''));
    $cargo = trim((string) ($_POST['car_propietario'] ?? ''));
    $telefono = trim((string) ($_POST['tel_propietario'] ?? ''));

    if ($cedula === '' || $apellido === '' || $nombre === '' || $cargo === '' || $telefono === '') {
        redirigirConMensaje('error', 'Completa todos los campos del trabajador.', 'trabajadores.php');
    }
    if (!cedulaValida($cedula)) {
        redirigirConMensaje('error', 'La cédula debe tener exactamente 10 dígitos.', 'trabajadores.php');
    }
    if (!preg_match('/^[0-9]{1,10}$/', $telefono)) {
        redirigirConMensaje('error', 'El teléfono debe contener solo números y no superar los 10 dígitos.', 'trabajadores.php');
    }

    try {
        $consulta = $pdo->prepare(
            'SELECT 1 FROM tbl_propietario_educacion WHERE cex_propietario = :cedula LIMIT 1'
        );
        $consulta->execute(['cedula' => $cedula]);
        if ($consulta->fetchColumn()) {
            redirigirConMensaje('error', 'Ya existe un trabajador registrado con esa cédula.', 'trabajadores.php');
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
    } catch (PDOException $error) {
        error_log($error->getMessage());
        redirigirConMensaje('error', 'No se pudo guardar el trabajador. Verifica los datos.', 'trabajadores.php');
    }

    redirigirConMensaje('exito', 'Trabajador registrado correctamente.', 'trabajadores.php');
}

$mensaje = tomarMensaje();
$trabajadores = [];

if ($pdo instanceof PDO) {
    try {
        $trabajadores = $pdo->query(
            'SELECT cex_propietario, ape_propietario, nom_propietario, car_propietario, tel_propietario
             FROM tbl_propietario_educacion
             ORDER BY ape_propietario, nom_propietario'
        )->fetchAll();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $errorConexion = 'No se pudieron cargar los trabajadores. Revisa la estructura de las tablas.';
    }
}

$titulo = 'Registro de trabajadores';
$paginaActiva = 'trabajadores';
require __DIR__ . '/includes/encabezado.php';
?>
        <h1>Registro de trabajadores</h1>
        <p class="texto-suave">Agrega al personal y consulta quiénes están registrados.</p>

        <?php if ($errorConexion !== null): ?>
            <p class="aviso-error"><?= escapar($errorConexion) ?></p>
        <?php endif; ?>

        <section class="panel">
            <form method="post" action="trabajadores.php" class="formulario">
                <input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>">

                <div class="campo">
                    <label for="cex_propietario">Cédula</label>
                    <input id="cex_propietario" name="cex_propietario" inputmode="numeric" pattern="[0-9]{10}"
                           maxlength="10" title="10 dígitos" required>
                </div>
                <div class="campo">
                    <label for="ape_propietario">Apellidos</label>
                    <input id="ape_propietario" name="ape_propietario" maxlength="50" required>
                </div>
                <div class="campo">
                    <label for="nom_propietario">Nombres</label>
                    <input id="nom_propietario" name="nom_propietario" maxlength="50" required>
                </div>
                <div class="campo">
                    <label for="car_propietario">Cargo</label>
                    <input id="car_propietario" name="car_propietario" maxlength="50" required>
                </div>
                <div class="campo">
                    <label for="tel_propietario">Teléfono</label>
                    <input id="tel_propietario" name="tel_propietario" type="tel" inputmode="numeric"
                           pattern="[0-9]{1,10}" maxlength="10" title="Solo números, máximo 10 dígitos" required>
                </div>

                <div class="acciones">
                    <button type="submit" class="boton-principal" <?= $errorConexion !== null ? 'disabled' : '' ?>
                            data-toast="Guardar: registra al trabajador con los datos escritos.">
                        <?= icono('guardar') ?> Guardar
                    </button>
                </div>
            </form>
        </section>

        <h2>Trabajadores registrados (<?= count($trabajadores) ?>)</h2>
        <section class="panel">
            <?php if (!$trabajadores): ?>
                <p class="texto-suave">Todavía no hay trabajadores registrados.</p>
            <?php else: ?>
                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr><th>Cédula</th><th>Apellidos</th><th>Nombres</th><th>Cargo</th><th>Teléfono</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trabajadores as $t): ?>
                                <tr>
                                    <td><?= escapar($t['cex_propietario']) ?></td>
                                    <td><?= escapar($t['ape_propietario']) ?></td>
                                    <td><?= escapar($t['nom_propietario']) ?></td>
                                    <td><?= escapar($t['car_propietario']) ?></td>
                                    <td><?= escapar($t['tel_propietario']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
<?php require __DIR__ . '/includes/pie.php'; ?>
