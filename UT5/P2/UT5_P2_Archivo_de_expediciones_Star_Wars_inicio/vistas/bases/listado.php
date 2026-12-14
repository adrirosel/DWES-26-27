<?php

declare(strict_types=1);

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'bases'; 
require dirname(__DIR__) . '/cabecera.php';

?>
<section class="panel">
    <?php if(Sesion::rol() === Sesion::GESTOR) : ?>
        <p><a class="boton" href="/bases.php?accion=nueva">Alta de bases</a></p>
    <?php endif; ?>

    <?php if ($datos['bases'] === []): ?>
        <p>No hay datos registrados</p>
    <?php else: ?>
            <ul>
            <?php foreach($datos['bases'] as $base): ?>
                <li>
                    <a href="/bases.php?id=<?= h($base['id']); ?>">
                        <?= h($base['nombre_base'] . ' (' . $base['nombre_planeta'] . ')'); ?>
                    </a>
                </li>
            
            <?php endforeach;?>
            </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__). '/pie.php'; ?>