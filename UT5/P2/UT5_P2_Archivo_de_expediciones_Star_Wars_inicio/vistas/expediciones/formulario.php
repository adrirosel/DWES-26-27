<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
$expedicion = $datos['expedicion'] ?? [];
$baseSeleccionada = (string) ($expedicion['base_id'] ?? '');
$faccionSeleccionada = (string) ($expedicion['faccion_id'] ?? '');
$naveSeleccionada = (string) ($expedicion['nave_id'] ?? '');

$personajes = $datos['personajes'];
$participaciones = $datos['participaciones'] ?? [];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form class="campos panel" action="/expediciones.php" method="post">
    <?php if (isset($expedicion['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre de la expedición</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" required value="<?= h($expedicion['nombre'] ?? '') ?>">

    <label for="fecha_salida">Fecha de salida</label>
    <input id="fecha_salida" type="date" name="fecha_salida" required value="<?= h($expedicion['fecha_salida'] ?? '') ?>">

    <label for="base_id">Base</label>
    <select id="base_id" name="base_id" required>
        <option value="">Selecciona una base</option>
        <?php foreach ($datos['bases'] as $base): ?>
            <option value="<?= h($base['id']) ?>"
                <?= (string) $base['id'] === $baseSeleccionada ? 'selected' : '' ?>>
                <?= h($base['nombre'] . ' (' . $base['planeta'] . ')') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="faccion_id">Facción</label>
    <select id="faccion_id" name="faccion_id" required>
        <option value="">Selecciona una facción</option>
        <?php foreach ($datos['facciones'] as $faccion): ?>
            <option value="<?= h($faccion['id']) ?>"
                <?= (string) $faccion['id'] === $faccionSeleccionada ? 'selected' : '' ?>>
                <?= h($faccion['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="nave_id">Nave</label>
    <select id="nave_id" name="nave_id" required>
        <option value="">Selecciona una nave</option>
        <?php foreach ($datos['naves'] as $nave): ?>
            <option value="<?= h($nave['id']) ?>"
                <?= (string) $nave['id'] === $naveSeleccionada ? 'selected' : '' ?>>
                <?= h($nave['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php require dirname(__DIR__) . '/fragmentos/tripulacion.php'; ?>

    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
