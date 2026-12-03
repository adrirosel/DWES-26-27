<?php

declare(strict_types=1);

// Ejercicio 18: la imagen se pide por URL a portada.php, nunca por ruta de disco.

require dirname(__DIR__) . '/config/funciones.php';

$nombres = [
    '562b363df9c69db6e9519792c76555d1.png',  // existente
    '00000000000000000000000000000000.png',  // inexistente -> 404
    '../secreto.txt',                         // no cumple el patrón -> 404
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 18</title>
</head>
<body>
    <?php foreach($nombres as $nombre): ?>
        <figure>
            <img src="/portada.php?nombre=<?= e(rawurlencode($nombre)) ?>" alt="Portada <?= e($nombre) ?>" width="150">
            <figcaption><?= e($nombre) ?></figcaption>
        </figure>
    <?php endforeach; ?>
</body>
</html>
