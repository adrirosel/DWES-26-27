<?php

declare(strict_types=1);

/*
 * Ejercicio 1. Identificar los datos de una petición
 *
 * Petición: GET /libros.php?q=Dune
 *   $_GET = ['q' => 'Dune'];
 *   $_SERVER['REQUEST_METHOD'] = 'GET';
 *   $_POST = [] (una petición GET no lleva cuerpo de formulario).
 *
 * Petición: POST /libro-editar.php?id=3 con cuerpo titulo=Solaris
 *   $_GET  = ['id' => '3'];        -> el identificador viene en la query string de la URL.
 *   $_POST = ['titulo' => 'Solaris']; -> el título viene en el cuerpo de la petición.
 *   $_SERVER['REQUEST_METHOD'] = 'POST';
 *
 * Una petición POST también puede llevar parámetros en la URL porque la URL
 * (ruta + query string) y el cuerpo son partes distintas de la petición HTTP.
 * PHP rellena $_GET con la query string sea cual sea el método, y $_POST con el
 * cuerpo cuando llega como application/x-www-form-urlencoded o multipart/form-data.
 * Por eso el formulario puede enviarse a action="/libro-editar.php?id=3" con
 * method="post": el id identifica el recurso y el cuerpo lleva los datos.
 *
 * Para comprobarlo: php -S localhost:8000 en esta carpeta y abrir
 *   http://localhost:8000/01-ejercicio.php?q=Dune
 * y enviar el formulario de abajo.
 */

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
<body>
    <p><strong>REQUEST_METHOD: </strong><?= e($metodo) ?></p>
    <p><strong>$_GET:</strong></p>
    <pre><?= e(print_r($_GET, true)) ?></pre>
    <p><strong>$_POST:</strong></p>
    <pre><?= e(print_r($_POST, true)) ?></pre>

    <a href="?q=Dune">GET ?q=Dune</a>

    <form method="post" action="?id=3">
        <label for="titulo">Título</label>
        <input id="titulo" type="text" name="titulo" value="Solaris">
        <button type="submit">POST ?id=3</button>
    </form>
</body>
</html>
