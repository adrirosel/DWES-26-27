<?php

use function Archivo\Soporte\h;

$seccion = 'naves';
$nave = $datos['nave'] ?? [];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif;?>

<form class="campos panel" action="naves.php" method="post">
    <?php if (isset($nave['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($nave['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre de la nave</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" value="<?= h($nave['nombre'] ?? '') ?>">
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>