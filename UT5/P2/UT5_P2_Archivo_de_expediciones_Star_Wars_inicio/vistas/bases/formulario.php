<?php

use function Archivo\Soporte\h;

$seccion = 'bases';
$base = $datos['base'] ?? [];
$planetaSeleccionado = (string) ($base['planeta_id'] ?? '');

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif;?>

<form class="campos panel" action="bases.php" method="post">
    <?php if (isset($base['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($base['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre de la base</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" value="<?= h($base['nombre'] ?? '') ?>">

    <label for="planeta_id">Planeta</label>
    <select id="planeta_id" name="planeta_id" required>
        <option value="">Selecciona un planeta</option>
        <?php foreach ($datos['planetas'] as $planeta): ?>
            <option value="<?= h($planeta['id']) ?>"
                <?= (string) $planeta['id'] === $planetaSeleccionado ? 'selected' : '' ?>>
                <?= h($planeta['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
