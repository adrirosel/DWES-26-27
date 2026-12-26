<?php

declare(strict_types=1);

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'expediciones';
require dirname(__DIR__) . '/cabecera.php';

?>
<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR) : ?>
        <p><a class="boton" href="/expediciones.php?accion=nueva">Alta de expediciones</a></p>
    <?php endif; ?>

    <form class="filtros" action="/expediciones.php" method="get">
        <label>
            Planeta
            <select name="planeta_id">
                <option value="">Todos los planetas</option>
                <?php foreach ($datos['planetas'] as $planeta): ?>
                    <option value="<?= h($planeta['id']) ?>"
                        <?= $planeta['id'] === $datos['planeta_id'] ? 'selected' : '' ?>>
                        <?= h($planeta['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Facción
            <select name="faccion_id">
                <option value="">Todas las facciones</option>
                <?php foreach ($datos['facciones'] as $faccion): ?>
                    <option value="<?= h($faccion['id']) ?>"
                        <?= $faccion['id'] === $datos['faccion_id'] ? 'selected' : '' ?>>
                        <?= h($faccion['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <?php if ($datos['expediciones'] === []): ?>
        <p>No hay datos registrados</p>
    <?php else: ?>
        <div class="tabla">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha de salida</th>
                        <th>Base</th>
                        <th>Planeta</th>
                        <th>Facción</th>
                        <th>Nave</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos['expediciones'] as $expedicion): ?>
                        <tr>
                            <td><a href="/expediciones.php?id=<?= h($expedicion['id']) ?>"><?= h($expedicion['nombre']) ?></a></td>
                            <td><?= h($expedicion['fecha_salida']) ?></td>
                            <td><?= h($expedicion['base']) ?></td>
                            <td><?= h($expedicion['planeta']) ?></td>
                            <td><?= h($expedicion['faccion']) ?></td>
                            <td><?= h($expedicion['nave']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>