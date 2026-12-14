<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;
$seccion = "planetas";
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <?php if(Sesion::rol() === Sesion::GESTOR):?>
        <form action="/planetas.php" method="POST">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['planeta']['id']); ?>">
            <button type="submit">Borrar</button>
        </form>
        <a href="/planetas.php?accion=editar&id=<?= h($datos['planeta']['id']); ?>">Editar</a>
    <?php endif;?>
    <p>
        Planeta <?= h($datos['planeta']['nombre']); ?>
        con ID <?= h($datos['planeta']['id']); ?>
    </p>

    <h2>Bases</h2>
    <?php if ($datos['bases'] === []): ?>
        <p>Este planeta no tiene bases registradas</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['bases'] as $base): ?>
                <li><?= h($base['nombre']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>