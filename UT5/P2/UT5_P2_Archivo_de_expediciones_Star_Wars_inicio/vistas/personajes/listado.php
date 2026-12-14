<?php

declare(strict_types=1);

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'personajes'; 
require dirname(__DIR__) . '/cabecera.php';

?>
<section class="panel">
    <?php if(Sesion::rol() === Sesion::GESTOR) : ?>
        <p><a class="boton" href="/personajes.php?accion=nueva">Alta de personajes</a></p>
    <?php endif; ?>

    <?php if ($datos['personajes'] === []): ?>
        <p>No hay datos registrados</p>
    <?php else: ?>
            <ul>
            <?php foreach($datos['personajes'] as $personaje): ?>
                <li>
                    <a href="/personajes.php?id=<?= h($personaje['id']); ?>">
                        <?= h($personaje['nombre']); ?>
                    </a>
                </li>
            
            <?php endforeach;?>
            </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__). '/pie.php'; ?>