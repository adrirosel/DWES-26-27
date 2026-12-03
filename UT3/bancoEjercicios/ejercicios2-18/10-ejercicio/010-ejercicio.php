<?php

declare(strict_types=1);

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$esPost = $metodo === 'POST';

$fechaControl = '';
$fechaAlta = null;
$errores = [];

if($esPost){
    $entrada = $_POST['fechaAlta'] ?? '';
    if(!is_string($entrada)){
        $entrada = '';
        $errores['fechaAlta'] = 'La fecha debe ser texto.';
    }
    $fechaControl = trim($entrada);

    if(!isset($errores['fechaAlta']) && $fechaControl !== ''){
        try {
            $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $fechaControl);
        } catch (ValueError) {
            $fecha = false;
        }
        // Se compara con el texto para rechazar fechas imposibles que PHP ajustaría (2026-02-31 -> 2026-03-03).
        if($fecha === false || $fecha->format('Y-m-d') !== $fechaControl){
            $errores['fechaAlta'] = 'La fecha no es válida (formato AAAA-MM-DD).';
        } else {
            $fechaAlta = $fecha;
        }
    }
}

/*
 * Pruebas:
 *  ''            -> null
 *  '2026-10-24'  -> DateTimeImmutable
 *  '2026-02-31'  -> error (PHP lo convertiría en 2026-03-03)
 *  '24/10/2026'  -> error (createFromFormat devuelve false)
 *  fechaAlta[]   -> error de tipo
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 10</title>
</head>
<body>
    <!-- type="text" para poder probar formatos que el control date no permite -->
    <form method="post" action="010-ejercicio.php">
        <label for="fechaAlta">Fecha de alta (opcional)</label>
        <input type="text" name="fechaAlta" id="fechaAlta" placeholder="AAAA-MM-DD" value="<?= e($fechaControl) ?>">
        <?php if(isset($errores['fechaAlta'])): ?>
            <span><?= e($errores['fechaAlta']) ?></span>
        <?php endif; ?>
        <button type="submit">Enviar</button>
    </form>

    <form method="post" action="010-ejercicio.php">
        <input type="hidden" name="fechaAlta[]" value="2026-10-24">
        <button type="submit">Enviar fechaAlta[]</button>
    </form>

    <?php if($esPost && $errores === []): ?>
        <?php if($fechaAlta === null): ?>
            <p>Sin fecha de alta (null).</p>
        <?php else: ?>
            <p>Fecha de alta: <?= e($fechaAlta->format('d/m/Y')) ?></p>
        <?php endif; ?>
        <?php var_dump($fechaAlta); ?>
    <?php endif; ?>
</body>
</html>
