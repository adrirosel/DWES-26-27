<?php

declare(strict_types=1);

namespace App\Soporte;

// Ejercicio 33: validación de portada extraída para poder probarla sin subir archivos.

const TAM_MAX_PORTADA = 2 * 1024 * 1024;
const MIME_PORTADAS = ['image/jpeg', 'image/png', 'image/webp'];

function validarPortada(int $tamano, string $mime): ?string
{
    if ($tamano < 1 || $tamano > TAM_MAX_PORTADA) {
        return 'La portada debe ocupar entre 1 byte y 2 MiB.';
    }
    if (!in_array($mime, MIME_PORTADAS, true)) {
        return 'Formato no permitido (JPEG, PNG o WebP).';
    }
    return null;
}
