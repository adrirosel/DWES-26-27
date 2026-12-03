<?php

declare(strict_types=1);

$titulo = $_POST['titulo'] ?? '';
echo $titulo . '<br>';
$autor = $_POST['autor'] ?? '';
echo $autor . '<br>';
$paginas = $_POST['paginas'] ?? null;
echo $paginas . '<br>';

// Aunque el control sea type="number", PHP recibe paginas como string.
var_dump($_POST);
var_dump($paginas); // string(3) "412"
