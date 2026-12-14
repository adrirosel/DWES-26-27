<?php

declare(strict_types=1);
use Archivo\Controlador\FaccionesControlador;

require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';
$faccionesControlador = new FaccionesControlador($factoria);

$faccionesControlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);