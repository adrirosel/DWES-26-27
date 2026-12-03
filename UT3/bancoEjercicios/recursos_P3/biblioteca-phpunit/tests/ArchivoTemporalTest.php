<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

// Ej28. Archivo temporal propio de cada test, eliminado en tearDown.
final class ArchivoTemporalTest extends TestCase
{
    private ?string $temporal = null;

    protected function setUp(): void
    {
        $ruta = tempnam(sys_get_temp_dir(), 'ut3_');
        if ($ruta === false) {
            throw new RuntimeException('No se ha podido crear el archivo temporal.');
        }
        $this->temporal = $ruta;
    }

    public function testEscribeEnElTemporal(): void
    {
        file_put_contents($this->temporal, 'Dune');

        $this->assertFileExists($this->temporal);
        $this->assertSame('Dune', file_get_contents($this->temporal));
    }

    protected function tearDown(): void
    {
        // Solo se borra la ruta generada por este test
        if ($this->temporal !== null && is_file($this->temporal)) {
            unlink($this->temporal);
        }
        $this->assertFileDoesNotExist($this->temporal);
    }
}
