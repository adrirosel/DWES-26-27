<?php

declare(strict_types=1);

// Ejercicio 14. Ejecutar: php pruebas/14-tamano.php

require dirname(__DIR__) . '/config/archivos.php';

foreach([0, 1, 2097152, 2097153] as $size){
    echo str_pad((string) $size, 8) . ' -> ' . (tamanoValido($size) ? 'aceptado' : 'rechazado (máx. 2 MiB)') . PHP_EOL;
}

echo PHP_EOL . 'upload_max_filesize = ' . ini_get('upload_max_filesize') . PHP_EOL;
echo 'post_max_size       = ' . ini_get('post_max_size') . PHP_EOL;
echo 'max_file_uploads    = ' . ini_get('max_file_uploads') . PHP_EOL;

/*
 * Diagnóstico con upload_max_filesize=2M y post_max_size=8M:
 *
 * - Archivo de 3 MiB: le afecta upload_max_filesize (límite por archivo de PHP). El POST
 *   sí llega, $_POST tiene los campos y $_FILES['portada']['error'] vale UPLOAD_ERR_INI_SIZE,
 *   sin archivo temporal. Mi código nunca llega a comprobar el tamaño.
 *
 * - Cuerpo POST de 9 MiB: le afecta post_max_size (límite del cuerpo completo). PHP descarta
 *   todo el cuerpo: $_POST y $_FILES llegan vacíos y solo queda un aviso en el log.
 *
 * - Si $_POST y $_FILES llegan vacíos revisaría: que el método sea POST, que el form tenga
 *   enctype="multipart/form-data", el CONTENT_LENGTH frente a post_max_size, que
 *   file_uploads=On y el log de errores de PHP.
 *
 * Tres límites distintos:
 *   1. El de mi código (tamanoValido): regla de negocio, 1 byte - 2 MiB, error en $errores.
 *   2. upload_max_filesize: límite por archivo que aplica PHP antes de ejecutar el script.
 *   3. post_max_size: límite de la petición completa (campos + todos los archivos).
 *
 * max_file_uploads: número máximo de archivos que PHP acepta en una petición (20 por defecto).
 * Los que sobran se ignoran y no aparecen en $_FILES, por eso con varios archivos hay que
 * comprobar también la cantidad que se ha recibido.
 */
