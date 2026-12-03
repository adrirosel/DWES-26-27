<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

// Normalizar: se guardan los caracteres originales, solo se quitan los espacios de los extremos.
$titulo = trim('   <Dune> & "edición"   ');
// Escapar: solo en el momento de escribir dentro del HTML, con e().
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
</head>
<body>
    <p><?= e($titulo) ?></p>
    <br>
    <input type="text" name="titulo" value="<?= e($titulo) ?>">
</body>
</html>
