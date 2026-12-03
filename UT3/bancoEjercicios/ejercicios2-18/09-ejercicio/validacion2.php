<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

// Variante 2: leer de $_POST, comprobar tipo, recortar y filter_var.

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

$email = '';
$errores = [];

if($esPost){
    $entrada = $_POST['email'] ?? '';
    if(!is_string($entrada)){
        $entrada = '';
        $errores['email'] = 'El correo debe ser texto.';
    }
    $email = trim($entrada);

    if(!isset($errores['email'])){
        if($email === ''){
            $errores['email'] = 'El correo es obligatorio.';
        } elseif(filter_var($email, FILTER_VALIDATE_EMAIL) === false){
            $errores['email'] = 'El correo no es válido.';
        }
    }
}

/*
 * "lector@example.org"   -> válido
 * " lector@example.org " -> se recorta a "lector@example.org" -> válido
 * "lector@"              -> no válido
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variante filter_var</title>
</head>
<body>
    <form action="validacion2.php" method="post">
        <label for="email">Email</label>
        <input type="text" name="email" id="email" value="<?= e($email) ?>">
        <?php if(isset($errores['email'])):?>
            <span><?= e($errores['email']) ?></span>
        <?php endif;?>
        <button type="submit">Enviar</button>
    </form>

    <?php if($esPost && $errores === []): ?>
        <p>Correo válido: "<?= e($email) ?>"</p>
    <?php endif; ?>
    <a href="contacto.php">Volver</a>
</body>
</html>
