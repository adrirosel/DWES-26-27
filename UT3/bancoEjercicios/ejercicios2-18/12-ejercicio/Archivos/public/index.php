<?php

declare(strict_types=1);

// Ejercicios 12 a 16: receptor que analiza la portada sin moverla.
// Arrancar con: php -S localhost:8000 -t public   (desde la carpeta Archivos)

require dirname(__DIR__) . '/config/funciones.php';
require dirname(__DIR__) . '/config/archivos.php';

$esPost = esPost();
$titulo = '';
$errores = [];
$cliente = null;   // name y type enviados por el cliente (solo informativos)
$formato = null;   // MIME detectado por finfo
$destino = null;

if($esPost){
    // Ej 12: titulo está en $_POST y portada en $_FILES
    $titulo = $_POST['titulo'] ?? '';
    if(!is_string($titulo)){
        $titulo = '';
        $errores['titulo'] = 'El título debe ser texto.';
    }
    $titulo = trim($titulo);

    // name y type los decide el cliente: se muestran pero no se usan para nada.
    $archivo = $_FILES['portada'] ?? null;
    if(is_array($archivo)){
        $cliente = [
            'name' => $archivo['name'] ?? null,
            'type' => $archivo['type'] ?? null,
        ];
    }

    // Ej 13: ausencia / estructura / código de error
    $recibida = recibirPortada($_FILES);
    if($recibida['error'] !== null){
        $errores['portada'] = $recibida['error'];
    } elseif($recibida['archivo'] !== null){
        $archivo = $recibida['archivo'];

        // Ej 14: tamaño
        if(!tamanoValido($archivo['size'])){
            $errores['portada'] = 'La portada debe ocupar entre 1 byte y 2 MiB.';
        } else {
            // Ej 15: MIME por contenido
            $formato = detectarFormato($archivo['tmp_name']);
            if($formato['error'] !== null){
                $errores['portada'] = $formato['error'];
            } else {
                // Ej 16: nombre y destino controlados
                $destino = prepararDestino($formato['extension']);
                if($destino['error'] !== null){
                    $errores['portada'] = $destino['error'];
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
    <title>Ejercicios 12-16</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <label for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" value="<?= e($titulo) ?>">
        <br>
        <label for="portada">Portada (JPEG, PNG o WebP, máx. 2 MiB)</label>
        <input type="file" name="portada" id="portada" accept="image/jpeg,image/png,image/webp">
        <button type="submit">Analizar</button>
    </form>

    <!-- Ej 12: con name="portada[]" los datos llegan agrupados en arrays y la estructura no es válida -->
    <form method="post" enctype="multipart/form-data">
        <label for="portada2">Prueba portada[]</label>
        <input type="file" name="portada[]" id="portada2">
        <button type="submit">Enviar como array</button>
    </form>

    <?php if($esPost): ?>
        <h2>Resultado</h2>
        <p><strong>Título: </strong><?= e($titulo) ?></p>
        <?php if($cliente !== null): ?>
            <p><strong>name (cliente): </strong><?= e(print_r($cliente['name'], true)) ?></p>
            <p><strong>type (cliente): </strong><?= e(print_r($cliente['type'], true)) ?></p>
        <?php endif; ?>
        <?php if($formato !== null && $formato['mime'] !== false): ?>
            <p><strong>MIME detectado (finfo): </strong><?= e($formato['mime']) ?></p>
        <?php endif; ?>
        <?php foreach($errores as $campo => $mensaje): ?>
            <p><strong><?= e($campo) ?>: </strong><?= e($mensaje) ?></p>
        <?php endforeach; ?>
        <?php if($errores === [] && $destino === null): ?>
            <p>No se ha enviado portada: se continúa sin nueva portada.</p>
        <?php elseif($errores === [] && $destino !== null): ?>
            <p>Portada aceptada. Nombre generado: <?= e($destino['nombre']) ?></p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
