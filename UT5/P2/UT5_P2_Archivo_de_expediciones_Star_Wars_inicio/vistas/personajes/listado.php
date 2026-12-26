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

    <form class="filtros" action="/personajes.php" method="get">
        <label>
            Nombre
            <input type="text" name="nombre" value="<?= h($datos['nombre']) ?>">
        </label>
        <button type="submit">Buscar</button>
    </form>

    <?php if ($datos['personajes'] === [] && $datos['nombre'] !== ''): ?>
        <p>No hay personajes que coincidan con la búsqueda</p>
    <?php elseif ($datos['personajes'] === []): ?>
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