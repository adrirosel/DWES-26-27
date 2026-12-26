<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;
$seccion = "personajes";
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <?php if(Sesion::rol() === Sesion::GESTOR):?>
        <form action="/personajes.php" method="POST">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['personaje']['id']); ?>">
            <button type="submit">Borrar</button>
        </form>
        <a href="/personajes.php?accion=editar&id=<?= h($datos['personaje']['id']); ?>">Editar</a>
    <?php endif;?>
    <p>
        Personaje <?= h($datos['personaje']['nombre']); ?>
        con ID <?= h($datos['personaje']['id']); ?>
    </p>
</section>

<?php

require dirname(__DIR__) .'/pie.php';