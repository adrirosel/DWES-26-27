<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
</head>
<body>
    <h2>Variante 1: filter_input</h2>
    <form action="validacion.php" method="POST">
        <label for="email1">Email</label>
        <input type="text" name="email" id="email1">
        <button type="submit">Enviar</button>
    </form>

    <h2>Variante 2: $_POST + trim + filter_var</h2>
    <form action="validacion2.php" method="POST">
        <label for="email2">Email</label>
        <input type="text" name="email" id="email2">
        <button type="submit">Enviar</button>
    </form>

    <!-- Se usa type="text" para poder enviar " lector@example.org " y "lector@" sin que el navegador lo bloquee -->
</body>
</html>
