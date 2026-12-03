<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

const GENEROS = ['ciencia' => 'Ciencia', 'fantasia' => 'Fantasía', 'terror' => 'Terror'];

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

$genero = '';
$destacado = false;
$observaciones = '';
$errores = [];

if($esPost){
    // Género
    $genero = $_POST['genero'] ?? '';
    if(!is_string($genero)){
        $genero = '';
        $errores['genero'] = 'El género debe ser texto.';
    } elseif(!in_array($genero, array_keys(GENEROS), true)){
        $errores['genero'] = 'Elige un género válido.';
        $genero = '';
    }

    // Destacado: ausente -> false, "1" -> true, cualquier otra cosa -> error
    if(!array_key_exists('destacado', $_POST)){
        $destacado = false;
    } elseif($_POST['destacado'] === '1'){
        $destacado = true;
    } else {
        $errores['destacado'] = 'Valor de destacado no válido.';
    }

    // Observaciones
    $observaciones = $_POST['observaciones'] ?? '';
    if(!is_string($observaciones)){
        $observaciones = '';
        $errores['observaciones'] = 'Las observaciones deben ser texto.';
    }
    $observaciones = trim($observaciones);
}

/*
 * Pruebas: genero=aventura y genero[]=ciencia generan error.
 * destacado=2 o destacado[]=1 generan error.
 * observaciones[]=x genera error de tipo.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8</title>
</head>
<body>
    <form action="validacion.php" method="post">
        <label for="genero">Género</label>
        <select name="genero" id="genero">
            <option value="">-- Elige --</option>
            <?php foreach(GENEROS as $valor => $texto): ?>
                <option value="<?= e($valor) ?>" <?= $genero === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if(isset($errores['genero'])): ?>
            <span><?= e($errores['genero']) ?></span>
        <?php endif; ?>
        <br>

        <input type="checkbox" name="destacado" id="destacado" value="1" <?= $destacado ? 'checked' : '' ?>>
        <label for="destacado">Destacado</label>
        <?php if(isset($errores['destacado'])): ?>
            <span><?= e($errores['destacado']) ?></span>
        <?php endif; ?>
        <br>

        <label for="observaciones">Observaciones</label>
        <textarea name="observaciones" id="observaciones"><?= e($observaciones) ?></textarea>
        <?php if(isset($errores['observaciones'])): ?>
            <span><?= e($errores['observaciones']) ?></span>
        <?php endif; ?>
        <br>
        <button type="submit">Enviar</button>
    </form>

    <?php if($esPost && $errores === []): ?>
        <p><strong>Género: </strong><?= e($genero) ?></p>
        <p><strong>Destacado: </strong><?= $destacado ? 'sí' : 'no' ?></p>
        <p><strong>Observaciones: </strong><?= e($observaciones) ?></p>
    <?php endif; ?>
</body>
</html>
