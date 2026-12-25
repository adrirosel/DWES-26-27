<?php

use function Archivo\Soporte\h;

$seccion = 'facciones';
$faccion = $datos['faccion'] ?? [];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif;?>

<form class="campos panel" action="facciones.php" method="post">
    <?php if (isset($faccion['id'])): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($faccion['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre de la facción</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" value="<?= h($faccion['nombre'] ?? '') ?>">
    <button type="submit">Guardar</button>
</form>
s
<?php require dirname(__DIR__) . '/pie.php'; ?>