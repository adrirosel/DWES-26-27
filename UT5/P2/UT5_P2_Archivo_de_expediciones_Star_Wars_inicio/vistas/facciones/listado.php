<?php

declare(strict_types=1);

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'facciones'; 
require dirname(__DIR__) . '/cabecera.php';

?>
<section class="panel">
    <?php if(Sesion::rol() === Sesion::GESTOR) : ?>
        <p><a class="boton" href="/facciones.php?accion=nueva">Alta de facciones</a></p>
    <?php endif; ?>

    <?php if ($datos['facciones'] === []): ?>
        <p>No hay datos registrados</p>
    <?php else: ?>
            <ul>
            <?php foreach($datos['facciones'] as $faccion): ?>
                <li>
                    <a href="/facciones.php?id=<?= h($faccion['id']); ?>">
                        <?= h($faccion['nombre']); ?>
                    </a>
                </li>
            
            <?php endforeach;?>
            </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__). '/pie.php'; ?>