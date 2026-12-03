<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

// Variante 1: filter_input consulta el dato ORIGINAL de la petición.

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

$email = '';
$errores = [];

if($esPost){
    $resultado = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if($resultado === null){
        $errores['email'] = 'No se ha recibido el correo.';
    } elseif($resultado === false){
        $errores['email'] = 'El correo no es válido.';
    } elseif(is_string($resultado)){
        $email = $resultado;
    }

    // Modificar $_POST no cambia lo que lee filter_input.
    $_POST['email'] = 'otro@example.org';
    $repetido = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
}

/*
 * "lector@example.org"   -> string (válido)
 * " lector@example.org " -> false: filter_input valida el texto original con los espacios
 *                           (en la variante 2 se recorta antes y sí se acepta).
 * "lector@"              -> false
 * Sin campo email         -> null
 * Tras $_POST['email'] = 'otro@example.org' filter_input sigue devolviendo el valor original.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variante filter_input</title>
</head>
<body>
    <?php if(!$esPost): ?>
        <p>Envía el formulario desde <a href="contacto.php">contacto.php</a>.</p>
    <?php elseif(isset($errores['email'])):?>
        <p><?= e($errores['email']) ?></p>
    <?php else: ?>
        <p>Correo válido: "<?= e($email) ?>"</p>
    <?php endif;?>

    <?php if($esPost): ?>
        <p>filter_input después de cambiar $_POST:</p>
        <?php var_dump($repetido); ?>
    <?php endif; ?>
    <a href="contacto.php">Volver</a>
</body>
</html>
