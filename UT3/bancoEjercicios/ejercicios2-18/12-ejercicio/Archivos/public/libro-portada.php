<?php

declare(strict_types=1);

// Ejercicio 17: formulario del ejercicio 11 + portada. Solo se mueve si todo es válido.

require dirname(__DIR__) . '/config/funciones.php';
require dirname(__DIR__) . '/config/archivos.php';

$esPost = esPost();
$valores = ['titulo' => '', 'paginas' => ''];
$errores = [];
$datos = null;
$portadaActual = null;

// ?fallo=destino simula un fallo al preparar el destino (directorio inexistente)
$directorio = ($_GET['fallo'] ?? '') === 'destino' ? dirname(__DIR__) . '/storage/no-existe' : directorioPortadas();

if($esPost){
    $libro = validarLibro($_POST);
    $valores = $libro['valores'];
    $errores = $libro['errores'];

    $portada = comprobarPortada($_FILES);
    if($portada['error'] !== null){
        $errores['portada'] = $portada['error'];
    }

    $destino = null;
    if($errores === [] && $portada['archivo'] !== null){
        $destino = prepararDestino($portada['extension'], $directorio);
        if($destino['error'] !== null){
            $errores['portada'] = $destino['error'];
        }
    }

    // Solo se mueve cuando no hay ningún error
    if($errores === [] && $destino !== null){
        $movido = move_uploaded_file($portada['archivo']['tmp_name'], $destino['destino']);
        if($movido === true){
            $portadaActual = $destino['nombre'];
        } else {
            $errores['portada'] = 'No se ha podido guardar la portada.';
        }
    }

    if($errores === []){
        $datos = $libro['datos'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 17</title>
</head>
<body>
    <?php if($datos !== null): ?>
        <p>Libro guardado: <strong><?= e($datos['titulo']) ?></strong>, <?= $datos['paginas'] ?> páginas.</p>
        <?php if($portadaActual === null): ?>
            <p>Sin portada.</p>
        <?php else: ?>
            <p>Portada: <?= e($portadaActual) ?></p>
            <img src="/portada.php?nombre=<?= e(rawurlencode($portadaActual)) ?>" alt="Portada" width="150">
        <?php endif; ?>
        <p><a href="libro-portada.php">Otro libro</a></p>
    <?php else: ?>
        <!-- El control file siempre se muestra vacío: el usuario debe volver a elegir la imagen -->
        <form method="post" enctype="multipart/form-data">
            <label for="titulo">Título</label>
            <input type="text" name="titulo" id="titulo" value="<?= e($valores['titulo']) ?>">
            <?php if(isset($errores['titulo'])): ?><span><?= e($errores['titulo']) ?></span><?php endif; ?>
            <br>
            <label for="paginas">Páginas</label>
            <input type="number" name="paginas" id="paginas" value="<?= e($valores['paginas']) ?>">
            <?php if(isset($errores['paginas'])): ?><span><?= e($errores['paginas']) ?></span><?php endif; ?>
            <br>
            <label for="portada">Portada (opcional, máx. 2 MiB)</label>
            <input type="file" name="portada" id="portada" accept="image/jpeg,image/png,image/webp">
            <?php if(isset($errores['portada'])): ?><span><?= e($errores['portada']) ?></span><?php endif; ?>
            <br>
            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
