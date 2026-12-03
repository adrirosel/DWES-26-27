<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

$q = '';
$errores = [];

$entrada = $_GET['q'] ?? '';
if(!is_string($entrada)){
    $errores['q'] = 'Entrada no válida.';
    $entrada = '';
}
$q = trim($entrada);

/*
 * Pruebas:
 *  - libros.php           -> búsqueda vacía.
 *  - libros.php?q=Dune    -> "Dune" en la página y en el control.
 *  - libros.php?q[]=Dune  -> mensaje de entrada no válida.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>
    <form action="libros.php" method="get">
        <label for="q">Buscar título</label>
        <input type="search" name="q" id="q" value="<?= e($q) ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php if(isset($errores['q'])): ?>
        <p><?= e($errores['q']) ?></p>
    <?php elseif($q === ''): ?>
        <p>Búsqueda vacía.</p>
    <?php else: ?>
        <p>Has buscado: <?= e($q) ?></p>
    <?php endif; ?>
</body>
</html>
