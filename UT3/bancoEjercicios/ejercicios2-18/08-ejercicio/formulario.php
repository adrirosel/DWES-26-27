<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Formulario para probar valores que no ofrece el select -->
    <form action="validacion.php" method="POST">
        <input type="hidden" name="genero" value="aventura">
        <button type="submit">Enviar genero=aventura</button>
    </form>
    <form action="validacion.php" method="POST">
        <input type="hidden" name="genero[]" value="ciencia">
        <input type="hidden" name="destacado[]" value="1">
        <input type="hidden" name="observaciones[]" value="x">
        <button type="submit">Enviar arrays</button>
    </form>
    <a href="validacion.php">Formulario normal</a>
</body>
</html>
