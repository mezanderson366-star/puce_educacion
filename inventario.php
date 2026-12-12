<?php
declare(strict_types=1);

require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/iconos.php';
requerirLogin();

$pdo = conectar();
$errorConexion = $pdo instanceof PDO
    ? null
    : 'No se pudo conectar con la base de datos. Revisa la configuración de MySQL.';

// Guardar un bien (tabla tbl_bienes).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo instanceof PDO) {
    if (!tokenValido()) {
        redirigirConMensaje('error', 'La sesión del formulario venció. Intenta nuevamente.', 'inventario.php');
    }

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
        redirigirConMensaje('error', 'Completa los campos del bien y selecciona un trabajador válido.', 'inventario.php');
    }

    try {
        $consulta = $pdo->prepare(
            'SELECT 1 FROM tbl_propietario_educacion WHERE idx_propietario = :id LIMIT 1'
        );
        $consulta->execute(['id' => $propietario]);
        if (!$consulta->fetchColumn()) {
            redirigirConMensaje('error', 'El trabajador seleccionado ya no existe.', 'inventario.php');
        }

        // Se inserta con un código temporal y luego se arma BIEN-000001 con el id generado.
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
        $consulta = $pdo->prepare('UPDATE tbl_bienes SET cod_bien = :codigo WHERE id_bien = :id');
        $consulta->execute(['codigo' => $codigoBien, 'id' => $idBien]);
        $pdo->commit();
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($error->getMessage());
        redirigirConMensaje('error', 'No se pudo guardar el bien. Verifica los datos.', 'inventario.php');
    }

    redirigirConMensaje('exito', 'Bien registrado con el código ' . $codigoBien . '.', 'inventario.php');
}

$mensaje = tomarMensaje();
$trabajadores = [];
$bienes = [];

if ($pdo instanceof PDO) {
    try {
        $trabajadores = $pdo->query(
            'SELECT idx_propietario, cex_propietario, ape_propietario, nom_propietario
             FROM tbl_propietario_educacion
             ORDER BY ape_propietario, nom_propietario'
        )->fetchAll();

        $bienes = $pdo->query(
            'SELECT b.cod_bien, b.nom_bien, b.ubi_bien, b.est_bien, b.usu_bien,
                    p.ape_propietario, p.nom_propietario
             FROM tbl_bienes b
             LEFT JOIN tbl_propietario_educacion p ON p.idx_propietario = b.pro_bien
             ORDER BY b.id_bien DESC'
        )->fetchAll();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $errorConexion = 'No se pudo cargar el inventario. Revisa la estructura de las tablas.';
    }
}

$titulo = 'Inventario';
$paginaActiva = 'inventario';
require __DIR__ . '/includes/encabezado.php';
?>
        <h1>Inventario</h1>
        <p class="texto-suave">Registra los bienes y asígnalos a un trabajador.</p>

        <?php if ($errorConexion !== null): ?>
            <p class="aviso-error"><?= escapar($errorConexion) ?></p>
        <?php endif; ?>

        <section class="panel">
            <form method="post" action="inventario.php" class="formulario">
                <input type="hidden" name="token_formulario" value="<?= escapar(tokenFormulario()) ?>">

                <div class="campo">
                    <label for="nom_bien">Nombre del bien</label>
                    <input id="nom_bien" name="nom_bien" maxlength="240" required>
                </div>
                <div class="campo">
                    <label for="ubi_bien">Ubicación</label>
                    <input id="ubi_bien" name="ubi_bien" maxlength="100" required>
                </div>
                <div class="campo">
                    <label for="est_bien">Estado</label>
                    <select id="est_bien" name="est_bien" required>
                        <option value="">Selecciona</option>
                        <option value="bueno">Bueno</option>
                        <option value="regular">Regular</option>
                        <option value="malo">Malo</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="usu_bien">Registrado por</label>
                    <input id="usu_bien" name="usu_bien" maxlength="15"
                           value="<?= escapar(mb_substr($_SESSION['nombre'] ?? '', 0, 15)) ?>" required>
                </div>
                <div class="campo campo-ancho">
                    <label for="pro_bien">Asignar a</label>
                    <select id="pro_bien" name="pro_bien" required>
                        <option value="">Selecciona un trabajador</option>
                        <?php foreach ($trabajadores as $t): ?>
                            <option value="<?= (int) $t['idx_propietario'] ?>">
                                <?= escapar($t['ape_propietario'] . ' ' . $t['nom_propietario'] . ' - ' . $t['cex_propietario']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="acciones">
                    <button type="submit" class="boton-principal"
                            <?= $errorConexion !== null || !$trabajadores ? 'disabled' : '' ?>
                            data-toast="Guardar: registra el bien y le genera un código automático.">
                        <?= icono('guardar') ?> Guardar
                    </button>
                </div>
            </form>
        </section>

        <h2>Bienes registrados (<?= count($bienes) ?>)</h2>
        <section class="panel">
            <?php if (!$bienes): ?>
                <p class="texto-suave">Todavía no hay bienes registrados.</p>
            <?php else: ?>
                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr><th>Código</th><th>Bien</th><th>Ubicación</th><th>Estado</th><th>Asignado a</th><th>Registrado por</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bienes as $b): ?>
                                <tr>
                                    <td class="codigo"><?= escapar($b['cod_bien']) ?></td>
                                    <td><?= escapar($b['nom_bien']) ?></td>
                                    <td><?= escapar($b['ubi_bien']) ?></td>
                                    <td><span class="estado estado-<?= escapar($b['est_bien']) ?>"><?= escapar(ucfirst($b['est_bien'])) ?></span></td>
                                    <td><?= escapar(trim(($b['ape_propietario'] ?? '') . ' ' . ($b['nom_propietario'] ?? ''))) ?></td>
                                    <td><?= escapar($b['usu_bien']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
<?php require __DIR__ . '/includes/pie.php'; ?>
