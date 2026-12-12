<?php
// Parte inferior común: contenedor de toasts y el script.
$mensaje = $mensaje ?? null;
?>
<?php if (isset($paginaActiva)): // el login no tiene menú ni <main> ?>
    </main>
<?php endif; ?>

    <div id="toasts" class="toasts" aria-live="polite"></div>

    <?php if ($mensaje): ?>
        <div hidden data-mensaje-tipo="<?= escapar($mensaje['tipo']) ?>"
             data-mensaje-texto="<?= escapar($mensaje['texto']) ?>"></div>
    <?php endif; ?>

    <script src="js/toast.js"></script>
</body>
</html>
