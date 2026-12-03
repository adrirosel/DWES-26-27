<?php

declare(strict_types=1);

// Ejercicio 21: formulario completo con titulo, paginas y portada opcional.

require dirname(__DIR__) . '/config/funciones.php';
require dirname(__DIR__) . '/config/archivos.php';

// Portada anterior A de la ficha (cuarto recorrido). Se asigna al inicio para poder repetirlo.
$portadaActual = '562b363df9c69db6e9519792c76555d1.png';

// Separación de estados
$valores = ['titulo' => '', 'paginas' => ''];   // valores de los controles
$errores = [];                                  // errores de campo
$errorPortada = null;                           // error de portada
$erroresGenerales = [];                         // errores de la operación
$datos = null;

$esPost = esPost();

if($esPost){
    $libro = validarLibro($_POST);
    $valores = $libro['valores'];
    $errores = $libro['errores'];

    $portada = comprobarPortada($_FILES);
    $errorPortada = $portada['error'];

    if($errores === [] && $errorPortada === null){
        $nuevaPortada = null;

        if($portada['archivo'] !== null){
            $destino = prepararDestino($portada['extension']);
            if($destino['error'] !== null){
                $erroresGenerales[] = $destino['error'];
            } elseif(!move_uploaded_file($portada['archivo']['tmp_name'], $destino['destino'])){
                $erroresGenerales[] = 'No se ha podido guardar la portada.';
            } else {
                $nuevaPortada = $destino['nombre'];
            }
        }

        if($erroresGenerales === []){
            if($nuevaPortada !== null){
                $portadaActual = $nuevaPortada;
            }
            $datos = $libro['datos'];
        }
    }
}

// En todos los casos se responde con 200 en esta misma página.

/*
 * Recorridos (antes de cada uno, lo esperado):
 * 1. Título, páginas y PNG válidos -> confirmación, $portadaActual = nombre nuevo,
 *    un archivo nuevo en storage/portadas.
 * 2. Páginas inválidas + PNG válido -> formulario con error en páginas, $portadaActual = A,
 *    ningún archivo nuevo en el directorio.
 * 3. Campos válidos + texto.jpg -> formulario con error de formato, $portadaActual = A,
 *    ningún archivo nuevo.
 * 4. Campos válidos sin archivo -> confirmación, $portadaActual = A (se conserva),
 *    directorio sin cambios.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 21</title>
</head>
<body>
    <?php if($datos !== null): ?>
        <p>Libro guardado: <strong><?= e($datos['titulo']) ?></strong>, <?= $datos['paginas'] ?> páginas.</p>
        <p><strong>$portadaActual: </strong><?= e($portadaActual) ?></p>
        <img src="/portada.php?nombre=<?= e(rawurlencode($portadaActual)) ?>" alt="Portada" width="150">
        <p><a href="formulario-portada.php">Volver</a></p>
    <?php else: ?>
        <?php foreach($erroresGenerales as $error): ?>
            <p><strong><?= e($error) ?></strong></p>
        <?php endforeach; ?>

        <p>Portada actual: <?= e($portadaActual) ?></p>

        <form method="post" enctype="multipart/form-data">
            <label for="titulo">Título</label>
            <input type="text" name="titulo" id="titulo" value="<?= e($valores['titulo']) ?>">
            <?php if(isset($errores['titulo'])): ?><span><?= e($errores['titulo']) ?></span><?php endif; ?>
            <br>
            <label for="paginas">Páginas</label>
            <input type="number" name="paginas" id="paginas" value="<?= e($valores['paginas']) ?>">
            <?php if(isset($errores['paginas'])): ?><span><?= e($errores['paginas']) ?></span><?php endif; ?>
            <br>
            <label for="portada">Nueva portada (opcional, máx. 2 MiB)</label>
            <input type="file" name="portada" id="portada" accept="image/jpeg,image/png,image/webp">
            <?php if($errorPortada !== null): ?><span><?= e($errorPortada) ?></span><?php endif; ?>
            <br>
            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
