<?php

declare(strict_types=1);

use Archivo\Controlador\ExpedicionesControlador;

require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';
$expedicionesControlador = new ExpedicionesControlador($factoria);

$expedicionesControlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);