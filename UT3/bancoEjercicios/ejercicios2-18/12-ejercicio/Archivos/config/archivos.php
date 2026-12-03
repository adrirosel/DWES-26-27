<?php

declare(strict_types=1);

// Funciones de subida de portadas compartidas por los ejercicios 12 a 21.

const TAM_MAX_PORTADA = 2 * 1024 * 1024; // 2 MiB
const MIME_PORTADAS = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];
const PATRON_PORTADA = '/\A[a-f0-9]{32}\.(jpg|png|webp)\z/';

// Ejercicio 16: directorio fijo hermano de public.
function directorioPortadas(): string{
    return dirname(__DIR__) . '/storage/portadas';
}

// Ejercicio 12: estructura de un único archivo. name y type los envía el cliente y no se usan.
function estructuraArchivoValida(mixed $archivo): bool{
    return is_array($archivo)
        && isset($archivo['error'], $archivo['size'], $archivo['tmp_name'])
        && is_int($archivo['error'])
        && is_int($archivo['size'])
        && is_string($archivo['tmp_name']);
}

/**
 * Ejercicio 13: distingue ausencia y errores de recepción.
 * Devuelve ['archivo' => ?array, 'error' => ?string].
 * archivo === null y error === null significa "no se ha enviado portada".
 */
function recibirPortada(array $archivos): array{
    if(!array_key_exists('portada', $archivos)){
        return ['archivo' => null, 'error' => null];
    }

    $archivo = $archivos['portada'];
    if(!estructuraArchivoValida($archivo)){
        return ['archivo' => null, 'error' => 'La entrada de la portada no es válida.'];
    }

    if($archivo['error'] === UPLOAD_ERR_NO_FILE){
        return ['archivo' => null, 'error' => null];
    }

    if($archivo['error'] !== UPLOAD_ERR_OK){
        $mensaje = match($archivo['error']){
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La portada supera el límite de recepción.',
            UPLOAD_ERR_PARTIAL => 'La portada ha llegado incompleta.',
            default => 'No se ha podido recibir la portada.',
        };
        return ['archivo' => null, 'error' => $mensaje];
    }

    return ['archivo' => $archivo, 'error' => null];
}

// Ejercicio 14: entre 1 byte y 2 MiB, ambos incluidos.
function tamanoValido(int $size): bool{
    return $size >= 1 && $size <= TAM_MAX_PORTADA;
}

/**
 * Ejercicio 15: decide el formato por el contenido con finfo.
 * Devuelve ['mime' => string|false, 'extension' => ?string, 'error' => ?string].
 */
function detectarFormato(string $tmp): array{
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    if($mime === false){
        return ['mime' => false, 'extension' => null, 'error' => 'No se ha podido analizar la portada.'];
    }
    if(!isset(MIME_PORTADAS[$mime])){
        return ['mime' => $mime, 'extension' => null, 'error' => 'Formato no permitido (JPEG, PNG o WebP).'];
    }
    return ['mime' => $mime, 'extension' => MIME_PORTADAS[$mime], 'error' => null];
}

/**
 * Ejercicios 13 a 15 juntos: recepción, tamaño y formato.
 * Devuelve ['archivo' => ?array, 'extension' => ?string, 'error' => ?string].
 */
function comprobarPortada(array $archivos): array{
    $recibida = recibirPortada($archivos);
    if($recibida['error'] !== null || $recibida['archivo'] === null){
        return ['archivo' => null, 'extension' => null, 'error' => $recibida['error']];
    }

    $archivo = $recibida['archivo'];
    if(!tamanoValido($archivo['size'])){
        return ['archivo' => null, 'extension' => null, 'error' => 'La portada debe ocupar entre 1 byte y 2 MiB.'];
    }

    $formato = detectarFormato($archivo['tmp_name']);
    if($formato['error'] !== null){
        return ['archivo' => null, 'extension' => null, 'error' => $formato['error']];
    }

    return ['archivo' => $archivo, 'extension' => $formato['extension'], 'error' => null];
}

/**
 * Ejercicio 16: nombre aleatorio y destino controlado.
 * Devuelve ['nombre' => ?string, 'destino' => ?string, 'error' => ?string].
 */
function prepararDestino(string $extension, ?string $directorio = null): array{
    $directorio ??= directorioPortadas();

    try {
        $nombre = bin2hex(random_bytes(16)) . '.' . $extension;
    } catch (Random\RandomException) {
        return ['nombre' => null, 'destino' => null, 'error' => 'No se ha podido preparar la portada.'];
    }

    if(!is_dir($directorio) || !is_writable($directorio)){
        return ['nombre' => null, 'destino' => null, 'error' => 'Almacenamiento de portadas no disponible.'];
    }

    $destino = $directorio . '/' . $nombre;
    // file_exists no reserva el nombre: otro proceso podría crearlo entre esta comprobación
    // y move_uploaded_file. Con 128 bits aleatorios la colisión es prácticamente imposible.
    if(file_exists($destino)){
        return ['nombre' => null, 'destino' => null, 'error' => 'Nombre ocupado, vuelve a enviar la portada.'];
    }

    return ['nombre' => $nombre, 'destino' => $destino, 'error' => null];
}

// Ejercicio 19: retira solo nombres generados dentro del directorio controlado.
function eliminarPortada(string $nombre): bool{
    if(preg_match(PATRON_PORTADA, $nombre) !== 1){
        error_log('Intento de borrar una portada con nombre no válido.');
        return false;
    }
    $ruta = directorioPortadas() . '/' . $nombre;
    if(!is_file($ruta)){
        return true;
    }
    if(!unlink($ruta)){
        error_log('No se ha podido eliminar la portada ' . $nombre);
        return false;
    }
    return true;
}
