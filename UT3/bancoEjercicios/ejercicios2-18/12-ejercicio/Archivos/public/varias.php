<?php

declare(strict_types=1);

// Ejercicio 20: hasta tres portadas con name="portadas[]" y multiple.

require dirname(__DIR__) . '/config/funciones.php';
require dirname(__DIR__) . '/config/archivos.php';

const MAX_PORTADAS = 3;

// Comprueba que name, type, tmp_name, error y size son arrays con los mismos índices y tipos correctos.
function estructuraVariasValida(mixed $archivos): bool{
    if(!is_array($archivos)){
        return false;
    }
    $claves = ['name', 'type', 'tmp_name', 'error', 'size'];
    foreach($claves as $clave){
        if(!isset($archivos[$clave]) || !is_array($archivos[$clave])){
            return false;
        }
    }
    $indices = array_keys($archivos['error']);
    foreach($claves as $clave){
        if(array_keys($archivos[$clave]) !== $indices){
            return false;
        }
    }
    foreach($indices as $i){
        if(!is_string($archivos['name'][$i]) || !is_string($archivos['type'][$i])
            || !is_string($archivos['tmp_name'][$i])
            || !is_int($archivos['error'][$i]) || !is_int($archivos['size'][$i])){
            return false;
        }
    }
    return true;
}

$esPost = esPost();
$errores = [];        // errores por índice de archivo
$errorGeneral = null;
$aceptadas = [];

if($esPost){
    $forzarFallo = ($_POST['fallo'] ?? '') === '1';
    $archivos = $_FILES['portadas'] ?? null;

    if(!estructuraVariasValida($archivos)){
        $errorGeneral = 'La entrada de portadas no es válida.';
    } else {
        $indices = array_keys($archivos['error']);
        $sinArchivos = count($indices) === 1 && $archivos['error'][$indices[0]] === UPLOAD_ERR_NO_FILE;

        if($sinArchivos){
            $errorGeneral = 'No se ha seleccionado ninguna portada.';
        } elseif(count($indices) > MAX_PORTADAS){
            $errorGeneral = 'Puedes enviar como máximo ' . MAX_PORTADAS . ' portadas.';
        } else {
            // 1. Validar todas antes de mover la primera
            $validas = [];
            foreach($indices as $i){
                $uno = ['portada' => [
                    'error' => $archivos['error'][$i],
                    'size' => $archivos['size'][$i],
                    'tmp_name' => $archivos['tmp_name'][$i],
                ]];
                $r = comprobarPortada($uno);
                if($r['error'] !== null){
                    $errores[$i] = $r['error'];
                } elseif($r['archivo'] === null){
                    $errores[$i] = 'Falta el archivo.';
                } else {
                    $validas[$i] = $r;
                }
            }

            // 2. Mover solo si todas son válidas
            if($errores === []){
                $movidas = [];
                $fallo = false;
                foreach($validas as $i => $r){
                    $destino = prepararDestino($r['extension']);
                    if($destino['error'] !== null){
                        $errores[$i] = $destino['error'];
                        $fallo = true;
                        break;
                    }
                    // Fallo provocado durante el segundo movimiento
                    $simular = $forzarFallo && count($movidas) === 1;
                    $ok = !$simular && move_uploaded_file($r['archivo']['tmp_name'], $destino['destino']);
                    if(!$ok){
                        $errores[$i] = 'No se ha podido guardar esta portada.';
                        $fallo = true;
                        break;
                    }
                    $movidas[] = $destino['nombre'];
                }

                if($fallo){
                    // Se eliminan solo las nuevas movidas en este intento
                    foreach($movidas as $nombre){
                        if(!eliminarPortada($nombre)){
                            error_log('No se ha podido retirar una portada del intento fallido.');
                        }
                    }
                    $errorGeneral = 'No se ha guardado ninguna portada.';
                } else {
                    $aceptadas = $movidas;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 20</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <label for="portadas">Portadas (máx. 3)</label>
        <input type="file" name="portadas[]" id="portadas" multiple accept="image/jpeg,image/png,image/webp">
        <br>
        <input type="checkbox" name="fallo" id="fallo" value="1">
        <label for="fallo">Provocar fallo en el segundo movimiento</label>
        <br>
        <button type="submit">Subir</button>
    </form>

    <?php if($errorGeneral !== null): ?>
        <p><strong><?= e($errorGeneral) ?></strong></p>
    <?php endif; ?>
    <?php foreach($errores as $i => $error): ?>
        <p>Archivo <?= $i + 1 ?>: <?= e($error) ?></p>
    <?php endforeach; ?>

    <?php if($aceptadas !== []): ?>
        <p>Portadas aceptadas:</p>
        <?php foreach($aceptadas as $nombre): ?>
            <img src="/portada.php?nombre=<?= e(rawurlencode($nombre)) ?>" alt="Portada" width="120">
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
