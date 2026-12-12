<?php
declare(strict_types=1);

require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/iconos.php';
requerirLogin();

$pdo = conectar();
$mensaje = tomarMensaje();
$errorConexion = null;
$totales = ['trabajadores' => 0, 'bienes' => 0, 'malos' => 0];
$ultimosBienes = [];

if ($pdo instanceof PDO) {
    try {
        $totales['trabajadores'] = (int) $pdo->query('SELECT COUNT(*) FROM tbl_propietario_educacion')->fetchColumn();
        $totales['bienes'] = (int) $pdo->query('SELECT COUNT(*) FROM tbl_bienes')->fetchColumn();
        $totales['malos'] = (int) $pdo->query("SELECT COUNT(*) FROM tbl_bienes WHERE est_bien = 'malo'")->fetchColumn();

        $ultimosBienes = $pdo->query(
            'SELECT b.cod_bien, b.nom_bien, p.ape_propietario, p.nom_propietario
             FROM tbl_bienes b
             LEFT JOIN tbl_propietario_educacion p ON p.idx_propietario = b.pro_bien
             ORDER BY b.id_bien DESC
             LIMIT 5'
        )->fetchAll();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $errorConexion = 'No se pudieron cargar los datos. Revisa la estructura de las tablas.';
    }
} else {
    $errorConexion = 'No se pudo conectar con la base de datos. Revisa la configuración de MySQL.';
}

$titulo = 'Dashboard';
$paginaActiva = 'dashboard';
require __DIR__ . '/includes/encabezado.php';
?>
        <h1>Dashboard</h1>
        <p class="texto-suave">Hola, <?= escapar($_SESSION['nombre']) ?>. ¿Qué deseas gestionar hoy?</p>

        <?php if ($errorConexion !== null): ?>
            <p class="aviso-error"><?= escapar($errorConexion) ?></p>
        <?php endif; ?>

        <section class="accesos">
            <a href="trabajadores.php" class="boton-grande"
               data-toast="Registro de trabajadores: agrega personal con cédula, nombres, cargo y teléfono.">
                <?= icono('trabajadores') ?>
                <span>Registro de trabajadores</span>
            </a>
            <a href="inventario.php" class="boton-grande"
               data-toast="Inventario: registra bienes, su estado y a qué trabajador están asignados.">
                <?= icono('inventario') ?>
                <span>Inventario</span>
            </a>
        </section>

        <h2>Resumen del sistema</h2>
        <section class="contadores">
            <article class="contador" data-toast="Cantidad de trabajadores registrados.">
                <?= icono('trabajadores') ?>
                <div>
                    <strong><?= $totales['trabajadores'] ?></strong>
                    <span>Trabajadores</span>
                </div>
            </article>
            <article class="contador" data-toast="Cantidad de bienes en el inventario.">
                <?= icono('inventario') ?>
                <div>
                    <strong><?= $totales['bienes'] ?></strong>
                    <span>Bienes registrados</span>
                </div>
            </article>
            <article class="contador" data-toast="Bienes marcados en estado malo, que pueden necesitar reparación.">
                <?= icono('alerta') ?>
                <div>
                    <strong><?= $totales['malos'] ?></strong>
                    <span>Bienes en mal estado</span>
                </div>
            </article>
        </section>

        <h2>Últimos bienes registrados</h2>
        <section class="panel">
            <?php if (!$ultimosBienes): ?>
                <p class="texto-suave">Todavía no hay bienes registrados.</p>
            <?php else: ?>
                <ul class="lista-simple">
                    <?php foreach ($ultimosBienes as $bien): ?>
                        <li>
                            <span class="codigo"><?= escapar($bien['cod_bien']) ?></span>
                            <?= escapar($bien['nom_bien']) ?>
                            <span class="texto-suave">· <?= escapar(trim(($bien['ape_propietario'] ?? '') . ' ' . ($bien['nom_propietario'] ?? ''))) ?: 'Sin asignar' ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
<?php require __DIR__ . '/includes/pie.php'; ?>
