<?php

declare(strict_types=1);

use Archivo\Infraestructura\ConnectionFactory;

$factoria = new ConnectionFactory([
    'host' => $_ENV['DB_HOST'],
    'puerto' => $_ENV['DB_PUERTO'],
    'base' =>   $_ENV['DB_BASE'],
    'usuario' => $_ENV['DB_USUARIO'],
    'contraseña' => $_ENV['DB_CONTRASEÑA']
]);

return $factoria;