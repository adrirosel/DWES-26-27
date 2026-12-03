<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

// 1. Preparación de variables
$valores = ['titulo' => '', 'paginas' => ''];
$errores = [];
$datos = null;

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

if($esPost){
    // 2. Lectura de la petición
    foreach(['titulo', 'paginas'] as $campo){
        $entrada = $_POST[$campo] ?? '';
        if(!is_string($entrada)){
            $errores[$campo] = 'Debe ser texto.';
            $entrada = '';
        }
        $valores[$campo] = trim($entrada);
    }

    // 3. Validación
    if(!isset($errores['titulo'])){
        if($valores['titulo'] === ''){
            $errores['titulo'] = 'El título es obligatorio.';
        } elseif(mb_strlen($valores['titulo'], 'UTF-8') > 120){
            $errores['titulo'] = 'El título no puede superar 120 caracteres.';
        }
    }

    $paginas = null;
    if(!isset($errores['paginas'])){
        $paginas = filter_var($valores['paginas'], FILTER_VALIDATE_INT);
        if($paginas === false){
            $errores['paginas'] = 'Escribe un número entero.';
        } elseif($paginas < 1 || $paginas > 3000){
            $errores['paginas'] = 'Las páginas deben estar entre 1 y 3000.';
        }
    }

    // 4. Decisión sobre el resultado
    if($errores === []){
        $datos = [
            'titulo' => $valores['titulo'],
            'paginas' => $paginas,
        ];
    }
}

/*
 * Pruebas:
 *  titulo="Dune", paginas="12abc" -> error en páginas y se conserva "12abc" en el control
 *    (el navegador no lo deja con type="number": se prueba quitando el type con las DevTools
 *     o con curl -d "titulo=Dune&paginas=12abc").
 *  titulo='El "mejor" <libro>'   -> se muestra escapado en el control y en la confirmación.
 *  titulo="Dune", paginas="412"  -> confirmación.
 */

// 5. Generación del HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11</title>
</head>
<body>
    <?php if($datos !== null): ?>
        <p>Libro guardado: <strong><?= e($datos['titulo']) ?></strong> con <?= $datos['paginas'] ?> páginas.</p>
        <a href="ejemplo.php">Nuevo libro</a>
    <?php else: ?>
        <form method="post" action="ejemplo.php">
            <label for="titulo">Título</label>
            <input type="text" name="titulo" id="titulo" value="<?= e($valores['titulo']) ?>">
            <?php if(isset($errores['titulo'])): ?>
                <span><?= e($errores['titulo']) ?></span>
            <?php endif; ?>
            <br>
            <label for="paginas">Páginas</label>
            <input type="number" name="paginas" id="paginas" value="<?= e($valores['paginas']) ?>">
            <?php if(isset($errores['paginas'])): ?>
                <span><?= e($errores['paginas']) ?></span>
            <?php endif; ?>
            <br>
            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
