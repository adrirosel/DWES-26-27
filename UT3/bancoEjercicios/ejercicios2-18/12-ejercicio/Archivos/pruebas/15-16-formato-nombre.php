<?php

declare(strict_types=1);

// Ejercicios 15 y 16. Ejecutar: php pruebas/15-16-formato-nombre.php

require dirname(__DIR__) . '/config/archivos.php';

// Ej 15: una PNG real y un texto renombrado a portada.jpg
$png = sys_get_temp_dir() . '/portada-real.png';
// PNG de 1x1 píxel
file_put_contents($png, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));

$texto = sys_get_temp_dir() . '/portada.jpg';
file_put_contents($texto, 'Esto es un texto, no una imagen.');

foreach(['PNG real' => $png, 'texto como portada.jpg' => $texto] as $caso => $ruta){
    $formato = detectarFormato($ruta);
    echo $caso . PHP_EOL;
    echo '  name           : ' . basename($ruta) . PHP_EOL;
    echo '  MIME (finfo)   : ' . var_export($formato['mime'], true) . PHP_EOL;
    echo '  resultado      : ' . ($formato['error'] ?? 'aceptado, extensión ' . $formato['extension']) . PHP_EOL;
}
// El type lo pone el navegador a partir de la extensión (image/jpeg para portada.jpg),
// por eso solo se confía en el MIME detectado por finfo.

unlink($png);
unlink($texto);

// Ej 16: nombre y destino
$destino = prepararDestino('png');
if($destino['error'] !== null){
    echo PHP_EOL . 'Error: ' . $destino['error'] . PHP_EOL;
} else {
    echo PHP_EOL . 'Nombre: ' . $destino['nombre'] . PHP_EOL;
    $base = pathinfo($destino['nombre'], PATHINFO_FILENAME);
    echo '32 hex: ' . (preg_match('/\A[a-f0-9]{32}\z/', $base) === 1 ? 'sí' : 'no') . PHP_EOL;
}

$fallo = prepararDestino('png', __DIR__ . '/no-existe');
echo 'Directorio inexistente: ' . $fallo['error'] . PHP_EOL;

/*
 * file_exists antes de mover no reserva el nombre: entre la comprobación y move_uploaded_file
 * otro proceso podría crear un archivo con ese mismo nombre (condición de carrera) y se
 * sobrescribiría. Lo que hace improbable la colisión es la aleatoriedad de random_bytes(16).
 */
