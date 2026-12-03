<?php

declare(strict_types=1);

// Ejercicio 19: sustituir la portada A por B y compensar un fallo posterior al movimiento.

require dirname(__DIR__) . '/config/funciones.php';
require dirname(__DIR__) . '/config/archivos.php';

// La ficha guarda el nombre de su portada en este archivo. "Confirmar el cambio" = escribirlo.
$ficha = dirname(__DIR__) . '/storage/ficha-19.txt';
$portadaInicial = '5f33265b0feca7f2078f1351da3e0aeb.png'; // A de partida

$portadaActual = is_file($ficha) ? trim((string) file_get_contents($ficha)) : $portadaInicial;

// Portadas que usan otras fichas: nunca se borran.
$portadasEnUso = ['562b363df9c69db6e9519792c76555d1.png'];

$esPost = esPost();
$errores = [];
$mensajes = [];

if($esPost){
    $forzarFallo = ($_POST['fallo'] ?? '') === '1';

    $portada = comprobarPortada($_FILES);
    if($portada['error'] !== null){
        // B no válido: se conserva A y su referencia
        $errores['portada'] = $portada['error'];
    } elseif($portada['archivo'] === null){
        // No llega archivo: se conserva A
        $mensajes[] = 'No se ha enviado portada: se conserva la actual.';
    } else {
        $destino = prepararDestino($portada['extension']);
        if($destino['error'] !== null){
            $errores['portada'] = $destino['error'];
        } elseif(!move_uploaded_file($portada['archivo']['tmp_name'], $destino['destino'])){
            $errores['portada'] = 'No se ha podido guardar la portada.';
        } else {
            $anterior = $portadaActual;
            $portadaActual = $destino['nombre'];

            try {
                if($forzarFallo){
                    throw new RuntimeException('Fallo provocado antes de confirmar el cambio.');
                }
                if(file_put_contents($ficha, $portadaActual) === false){
                    throw new RuntimeException('No se ha podido guardar la ficha.');
                }
                $mensajes[] = 'Portada sustituida.';

                // Cambio confirmado: se retira A si ninguna otra ficha la usa.
                // Si la limpieza falla, solo se registra; no se deshace el cambio.
                if($anterior !== '' && !in_array($anterior, $portadasEnUso, true)){
                    if(!eliminarPortada($anterior)){
                        error_log('Limpieza pendiente de la portada anterior.');
                    }
                }
            } catch (RuntimeException $ex) {
                // Compensación: se restaura A y se elimina solo B
                error_log($ex->getMessage());
                $portadaActual = $anterior;
                if(!eliminarPortada($destino['nombre'])){
                    error_log('No se ha podido retirar la portada nueva tras el fallo.');
                }
                $errores['general'] = 'No se ha podido cambiar la portada. Se conserva la anterior.';
            }
        }
    }
}

$enDirectorio = array_values(array_filter(
    scandir(directorioPortadas()) ?: [],
    fn(string $f): bool => preg_match(PATRON_PORTADA, $f) === 1
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 19</title>
</head>
<body>
    <p><strong>$portadaActual: </strong><?= e($portadaActual) ?></p>
    <img src="/portada.php?nombre=<?= e(rawurlencode($portadaActual)) ?>" alt="Portada actual" width="150">

    <?php foreach($mensajes as $mensaje): ?>
        <p><?= e($mensaje) ?></p>
    <?php endforeach; ?>
    <?php foreach($errores as $error): ?>
        <p><strong><?= e($error) ?></strong></p>
    <?php endforeach; ?>

    <form method="post" enctype="multipart/form-data">
        <label for="portada">Nueva portada</label>
        <input type="file" name="portada" id="portada" accept="image/jpeg,image/png,image/webp">
        <br>
        <input type="checkbox" name="fallo" id="fallo" value="1">
        <label for="fallo">Provocar RuntimeException antes de confirmar</label>
        <br>
        <button type="submit">Sustituir</button>
    </form>

    <h2>Archivos en storage/portadas</h2>
    <ul>
        <?php foreach($enDirectorio as $archivo): ?>
            <li><?= e($archivo) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
