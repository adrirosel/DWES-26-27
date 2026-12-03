<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

use function App\Soporte\validarPortada;

// Ej33. Cada test cambia una sola condición respecto a un caso válido (1000 bytes, image/png).
final class ValidarPortadaTest extends TestCase
{
    public function testUnByteAceptado(): void
    {
        $this->assertNull(validarPortada(1, 'image/png'));
    }

    public function testDosMibAceptado(): void
    {
        $this->assertNull(validarPortada(2 * 1024 * 1024, 'image/png'));
    }

    public function testDosMibMasUnoRechazado(): void
    {
        $this->assertIsString(validarPortada(2 * 1024 * 1024 + 1, 'image/png'));
    }

    public function testMimePngAceptado(): void
    {
        $this->assertNull(validarPortada(1000, 'image/png'));
    }

    public function testMimeTextoRechazado(): void
    {
        $this->assertIsString(validarPortada(1000, 'text/plain'));
    }

    /*
     * Comprobación de integración (receptor del ejercicio 21):
     *   1. Arrancar el servidor:  php -S localhost:8000 -t public   (en 12-ejercicio/Archivos)
     *   2. Enviar un multipart real:
     *        curl -i -F "titulo=Dune" -F "paginas=412" -F "portada=@portada.png" http://localhost:8000/formulario-portada.php
     *   3. Comprobar: estado 200, la confirmación en el HTML y un archivo nuevo de 32 hex + .png
     *      en storage/portadas. Repetir con paginas=12abc y comprobar que no aparece ningún archivo.
     *
     * Un archivo temporal creado desde la terminal (tempnam + file_put_contents) existe en disco,
     * pero PHP no lo ha registrado como subido en esta petición: is_uploaded_file() devuelve false
     * y move_uploaded_file() se niega a moverlo. Solo una petición HTTP multipart real demuestra
     * que la recepción y el movimiento funcionan.
     *
     * Cobertura: composer test -- --coverage-text necesita Xdebug (con XDEBUG_MODE=coverage) o PCOV
     * en el PHP de la terminal (php -m). El porcentaje solo indica qué líneas se han recorrido,
     * no que se hayan comprobado los límites (1, 2 MiB, 2 MiB + 1) ni los resultados.
     */
}
