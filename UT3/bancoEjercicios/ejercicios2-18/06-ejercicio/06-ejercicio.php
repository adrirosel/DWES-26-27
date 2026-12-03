<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

$titulo = '';
$autor = '';
$errores = [];

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

if($esPost){
    $titulo = $_POST['titulo'] ?? '';
    $autor = $_POST['autor'] ?? '';

    if(!is_string($titulo)){
        $titulo = '';
        $errores['titulo'] = 'El título debe ser texto.';
    }
    $titulo = trim($titulo);

    if(!is_string($autor)){
        $autor = '';
        $errores['autor'] = 'El autor debe ser texto.';
    }
    $autor = trim($autor);

    // Si ya hay error de tipo se conserva y no se sustituye por el de obligatorio.
    if(!isset($errores['titulo'])){
        if($titulo === ''){
            $errores['titulo'] = 'El título es obligatorio.';
        } elseif(mb_strlen($titulo, 'UTF-8') > 120){
            $errores['titulo'] = 'El título no puede superar 120 caracteres.';
        }
    }

    if(!isset($errores['autor']) && $autor === ''){
        $errores['autor'] = 'El autor es obligatorio.';
    }
}

/*
 * Pruebas de titulo:
 *  ''               -> obligatorio
 *  '   '            -> se queda en '' -> obligatorio
 *  'A'              -> aceptado
 *  120 caracteres   -> aceptado (str_repeat('a', 120))
 *  121 caracteres   -> error de longitud
 * Pruebas de autor:
 *  ''                      -> obligatorio
 *  ' Ursula K. Le Guin '   -> aceptado como 'Ursula K. Le Guin'
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
</head>
<body>
    <form action="06-ejercicio.php" method="post">
        <label for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" value="<?= e($titulo) ?>">
        <?php if(isset($errores['titulo'])):?>
            <span><?= e($errores['titulo']) ?></span>
        <?php endif;?>
        <br>
        <label for="autor">Autor</label>
        <input type="text" name="autor" id="autor" value="<?= e($autor) ?>">
        <?php if(isset($errores['autor'])):?>
            <span><?= e($errores['autor']) ?></span>
        <?php endif;?>
        <br>
        <button type="submit">Enviar</button>
    </form>

    <?php if($esPost && $errores === []):?>
        <p><strong>Título: </strong>"<?= e($titulo) ?>" (<?= mb_strlen($titulo, 'UTF-8') ?> caracteres)</p>
        <p><strong>Autor: </strong>"<?= e($autor) ?>"</p>
    <?php endif;?>
</body>
</html>
