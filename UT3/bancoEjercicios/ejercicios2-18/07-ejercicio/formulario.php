<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="07-ejercicio.php" method="POST">
        <label for="paginas">Páginas</label>
        <input type="text" name="paginas" id="paginas">
        <button type="submit">Enviar</button>
    </form>

    <!-- Prueba con array -->
    <form action="07-ejercicio.php" method="POST">
        <input type="hidden" name="paginas[]" value="412">
        <button type="submit">Enviar paginas[]</button>
    </form>
</body>
</html>
