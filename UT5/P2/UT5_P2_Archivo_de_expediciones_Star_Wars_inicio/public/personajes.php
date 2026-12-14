<?php

declare(strict_types=1);
use Archivo\Controlador\PersonajesControlador;

require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';
$personajesControlador = new PersonajesControlador($factoria);

$personajesControlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);