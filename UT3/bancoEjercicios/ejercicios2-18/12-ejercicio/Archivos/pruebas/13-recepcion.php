<?php

declare(strict_types=1);

// Ejercicio 13. Ejecutar: php pruebas/13-recepcion.php
// Estos arrays prueban las decisiones del código, pero no convierten un archivo local
// en una subida HTTP: move_uploaded_file los seguiría rechazando.

require dirname(__DIR__) . '/config/archivos.php';

$casos = [
    'clave ausente' => [],
    'UPLOAD_ERR_NO_FILE' => ['portada' => ['error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'tmp_name' => '']],
    'UPLOAD_ERR_OK' => ['portada' => ['error' => UPLOAD_ERR_OK, 'size' => 1000, 'tmp_name' => '/tmp/php123']],
    'UPLOAD_ERR_INI_SIZE' => ['portada' => ['error' => UPLOAD_ERR_INI_SIZE, 'size' => 0, 'tmp_name' => '']],
    'UPLOAD_ERR_PARTIAL' => ['portada' => ['error' => UPLOAD_ERR_PARTIAL, 'size' => 500, 'tmp_name' => '']],
    'estructura portada[]' => ['portada' => ['error' => [0], 'size' => [10], 'tmp_name' => ['/tmp/x']]],
    'portada no es array' => ['portada' => 'texto'],
];

foreach($casos as $nombre => $archivos){
    $r = recibirPortada($archivos);
    $estado = match(true){
        $r['error'] !== null => 'ERROR: ' . $r['error'],
        $r['archivo'] === null => 'Sin portada nueva, se continúa',
        default => 'Recibida: pasar a tamaño y formato',
    };
    echo str_pad($nombre, 24) . ' -> ' . $estado . PHP_EOL;
}
