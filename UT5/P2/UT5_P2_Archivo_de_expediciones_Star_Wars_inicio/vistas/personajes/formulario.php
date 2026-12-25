<?php

use function Archivo\Soporte\h;

$seccion = 'personajes';
$personaje = $datos['personaje'] ?? [];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif;?>

<form class="campos panel" action="personajes.php" method="post">
    <?php if (isset($personaje['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($personaje['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre del personaje</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" value="<?= h($personaje['nombre'] ?? '') ?>">
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>