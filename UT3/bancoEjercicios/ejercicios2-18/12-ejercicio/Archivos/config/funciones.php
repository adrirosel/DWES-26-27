<?php

declare(strict_types=1);

// Código compartido fuera de public (ejercicio 12).

function e(string $texto): string{
    return htmlspecialchars($texto, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');
}

function esPost(): bool{
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    return $metodo === 'POST';
}

/**
 * Lee titulo y paginas de la entrada (ejercicio 11) y devuelve
 * ['valores' => [...], 'errores' => [...], 'datos' => ?array].
 */
function validarLibro(array $entrada): array{
    $valores = ['titulo' => '', 'paginas' => ''];
    $errores = [];

    foreach(['titulo', 'paginas'] as $campo){
        $dato = $entrada[$campo] ?? '';
        if(!is_string($dato)){
            $errores[$campo] = 'Debe ser texto.';
            $dato = '';
        }
        $valores[$campo] = trim($dato);
    }

    if(!isset($errores['titulo'])){
        if($valores['titulo'] === ''){
            $errores['titulo'] = 'El título es obligatorio.';
        } elseif(mb_strlen($valores['titulo'], 'UTF-8') > 120){
            $errores['titulo'] = 'El título no puede superar 120 caracteres.';
        }
    }

    $paginas = null;
    if(!isset($errores['paginas'])){
        $paginas = filter_var($valores['paginas'], FILTER_VALIDATE_INT);
        if($paginas === false){
            $errores['paginas'] = 'Escribe un número entero.';
        } elseif($paginas < 1 || $paginas > 3000){
            $errores['paginas'] = 'Las páginas deben estar entre 1 y 3000.';
        }
    }

    return [
        'valores' => $valores,
        'errores' => $errores,
        'datos' => $errores === [] ? ['titulo' => $valores['titulo'], 'paginas' => $paginas] : null,
    ];
}
