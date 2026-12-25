<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;
$seccion = "facciones";
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <?php if(Sesion::rol() === Sesion::GESTOR):?>
        <form action="/facciones.php" method="POST">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['faccion']['id']); ?>">
            <button type="submit">Borrar</button>
        </form>
        <a href="/facciones.php?accion=editar&id=<?= h($datos['faccion']['id']); ?>">Editar</a>
    <?php endif;?>
    <p>
        Facción <?= h($datos['faccion']['nombre']); ?>
        con ID <?= h($datos['faccion']['id']); ?>
    </p>
</section>

<?php

require dirname(__DIR__) .'/pie.php';