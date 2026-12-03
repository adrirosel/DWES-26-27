<?php

declare(strict_types=1);

// Ejercicio 18: sirve las portadas de storage/portadas mediante una URL.

require dirname(__DIR__) . '/config/archivos.php';

$nombre = $_GET['nombre'] ?? '';
if(!is_string($nombre) || preg_match(PATRON_PORTADA, $nombre) !== 1){
    http_response_code(404);
    exit;
}
$ruta = directorioPortadas() . '/' . $nombre;

if(!is_file($ruta) || !is_readable($ruta)){
    http_response_code(404);
    exit;
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($ruta);
if ($mime === false || !isset(MIME_PORTADAS[$mime])) {
    http_response_code(404);
    exit;
}
header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
// Sin echo: readfile ya envía los bytes y su retorno (número de bytes) no debe añadirse a la respuesta.
readfile($ruta);
exit;
