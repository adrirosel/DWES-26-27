<?php

declare(strict_types=1);

// Ejercicio 17. Ejecutar: php pruebas/17-temporal.php
// Un archivo creado desde la terminal existe en disco, pero no es una subida HTTP.

require dirname(__DIR__) . '/config/archivos.php';

$temporal = tempnam(sys_get_temp_dir(), 'php');
file_put_contents($temporal, 'contenido');

$destino = prepararDestino('png');
var_dump(is_file($temporal));                                   // true
var_dump(is_uploaded_file($temporal));                          // false
var_dump(@move_uploaded_file($temporal, $destino['destino']));  // false: no viene de una petición POST

unlink($temporal);
