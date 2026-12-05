<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventario de bienes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Inventario de bienes</h1>

    <?php if ($mensaje): ?>
        <p class="<?= escapar($mensaje['tipo']) ?>"><?= escapar($mensaje['texto']) ?></p>
    <?php endif; ?>

    <?php if ($errorConexion !== null): ?>
        <p class="error"><?= escapar($errorConexion) ?></p>
    <?php endif; ?>

    <h2>Registrar propietario</h2>
    <form method="post" action="index.php">
        <input type="hidden" name="token_formulario" value="<?= escapar($_SESSION['token_formulario']) ?>">
        <input type="hidden" name="accion" value="guardar_propietario">

        <label for="cex_propietario">Cédula:</label>
        <input id="cex_propietario" name="cex_propietario" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required>

        <label for="ape_propietario">Apellidos:</label>
        <input id="ape_propietario" name="ape_propietario" required>

        <label for="nom_propietario">Nombres:</label>
        <input id="nom_propietario" name="nom_propietario" required>

        <label for="car_propietario">Cargo:</label>
        <input id="car_propietario" name="car_propietario" required>

        <label for="tel_propietario">Teléfono:</label>
        <input id="tel_propietario" name="tel_propietario" type="tel" inputmode="numeric" pattern="[0-9]{1,10}" maxlength="10" title="Ingresa solo números, máximo 10 dígitos" required>

        <button type="submit" <?= $errorConexion !== null ? 'disabled' : '' ?>>Guardar propietario</button>
    </form>

    <h2>Registrar bien</h2>
    <form method="post" action="index.php">
        <input type="hidden" name="token_formulario" value="<?= escapar($_SESSION['token_formulario']) ?>">
        <input type="hidden" name="accion" value="guardar_bien">

        <label for="nom_bien">Nombre del bien:</label>
        <input id="nom_bien" name="nom_bien" required>

        <label for="ubi_bien">Ubicación:</label>
        <input id="ubi_bien" name="ubi_bien" required>

        <label for="est_bien">Estado:</label>
        <select id="est_bien" name="est_bien" required>
            <option value="">Selecciona</option>
            <option value="bueno">Bueno</option>
            <option value="malo">Malo</option>
            <option value="regular">Regular</option>
        </select>

        <label for="usu_bien">Registrado por:</label>
        <input id="usu_bien" name="usu_bien" required>

        <label for="pro_bien">Asignar a:</label>
        <select id="pro_bien" name="pro_bien" required>
            <option value="">Selecciona un propietario</option>
            <?php foreach ($propietarios as $propietario): ?>
                <option value="<?= (int) $propietario['idx_propietario'] ?>">
                    <?= escapar($propietario['ape_propietario'] . ' ' . $propietario['nom_propietario'] . ' - ' . $propietario['cex_propietario']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" <?= $errorConexion !== null || !$propietarios ? 'disabled' : '' ?>>Guardar bien</button>
    </form>
</body>
</html>
