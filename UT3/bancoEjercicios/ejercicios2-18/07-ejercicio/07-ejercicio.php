<?php

declare(strict_types=1);

function e(string $texto):string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

/*
 * Fragmento original:
 *   $paginas = (int) ($_POST['paginas'] ?? '');
 * Con paginas="12abc" la conversión da 12, así que se aceptaría "Número aceptado"
 * aunque la entrada no sea un número entero. Por eso hay que validar antes de convertir.
 */

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

$paginasControl = '';
$paginas = null;
$errores = [];

if($esPost){
    $entrada = $_POST['paginas'] ?? '';
    if(!is_string($entrada)){
        $errores['paginas'] = 'Las páginas deben ser texto.';
        $paginasControl = '';
    } else {
        $paginasControl = $entrada;
        $numero = filter_var($entrada, FILTER_VALIDATE_INT);
        if($numero === false){
            $errores['paginas'] = 'Escribe un número entero.';
        } elseif($numero < 1 || $numero > 3000){
            $errores['paginas'] = 'Las páginas deben estar entre 1 y 3000.';
        } else {
            $paginas = $numero;
        }
    }
}

/*
 * Pruebas:
 *  "1", "3000"         -> aceptados como int
 *  "0", "3001"         -> fuera de rango
 *  "12abc", "12.5"     -> filter_var devuelve false
 *  paginas[]=1         -> error de tipo y control vacío
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7</title>
</head>
<body>
    <form action="07-ejercicio.php" method="POST">
        <label for="paginas">Páginas</label>
        <input type="text" name="paginas" id="paginas" value="<?= e($paginasControl) ?>">
        <?php if(isset($errores['paginas'])):?>
            <span><?= e($errores['paginas']) ?></span>
        <?php endif;?>
        <button type="submit">Enviar</button>
    </form>

    <?php if($esPost && $errores === []):?>
        <p>Número aceptado: <?= $paginas ?></p>
        <?php var_dump($paginas); ?>
    <?php endif;?>
</body>
</html>
