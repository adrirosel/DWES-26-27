<?php

declare(strict_types=1);

use App\Service\LibroFormService;
use App\Service\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LibroFormServiceTest extends TestCase
{
    private LibroFormService $servicio;

    protected function setUp(): void
    {
        $this->servicio = new LibroFormService(new Validator());
    }

    private static function entradaValida(): array
    {
        return [
            'titulo' => 'Dune',
            'autor' => 'Frank Herbert',
            'paginas' => '412',
            'genero' => 'ciencia',
            'fechaAlta' => '',
        ];
    }

    // Ej26
    public static function casosPaginas(): array
    {
        return [
            'mínimo' => ['1', true],
            'máximo' => ['3000', true],
            'cero' => ['0', false],
            'mayor que el máximo' => ['3001', false],
            'letras' => ['12abc', false],
            'decimal' => ['12.5', false],
            'array' => [['412'], false],
        ];
    }

    #[DataProvider('casosPaginas')]
    public function testPaginas(mixed $paginas, bool $aceptado): void
    {
        $entrada = self::entradaValida();
        $entrada['paginas'] = $paginas;

        $resultado = $this->servicio->procesar($entrada);

        if ($aceptado) {
            $this->assertArrayNotHasKey('paginas', $resultado['errores']);
            $this->assertSame((int) $paginas, $resultado['datos']['paginas']);
        } else {
            $this->assertArrayHasKey('paginas', $resultado['errores']);
            $this->assertNull($resultado['datos']);
        }
    }

    // Ej27. Salida completa con una entrada válida
    public function testSalidaCompleta(): void
    {
        $entrada = self::entradaValida();
        $entrada['titulo'] = ' Dune ';

        $resultado = $this->servicio->procesar($entrada);

        $this->assertSame('412', $resultado['valores']['paginas']);
        $this->assertSame('Dune', $resultado['valores']['titulo']);
        $this->assertSame([], $resultado['errores']);
        $this->assertSame(412, $resultado['datos']['paginas']);
        $this->assertSame('Dune', $resultado['datos']['titulo']);
        $this->assertNull($resultado['datos']['fechaAlta']);
    }

    public function testFechaValida(): void
    {
        $entrada = self::entradaValida();
        $entrada['fechaAlta'] = '2026-10-24';

        $resultado = $this->servicio->procesar($entrada);

        $this->assertInstanceOf(DateTimeImmutable::class, $resultado['datos']['fechaAlta']);
        $this->assertSame('2026-10-24', $resultado['datos']['fechaAlta']->format('Y-m-d'));
    }

    public function testFechaImposible(): void
    {
        $entrada = self::entradaValida();
        $entrada['fechaAlta'] = '2026-02-31';

        $resultado = $this->servicio->procesar($entrada);

        $this->assertArrayHasKey('fechaAlta', $resultado['errores']);
        $this->assertNull($resultado['datos']);
    }

    public function testTitulo120Caracteres(): void
    {
        $entrada = self::entradaValida();
        $entrada['titulo'] = str_repeat('a', 120);

        $resultado = $this->servicio->procesar($entrada);

        $this->assertArrayNotHasKey('titulo', $resultado['errores']);
        $this->assertSame(str_repeat('a', 120), $resultado['datos']['titulo']);
    }

    public function testTitulo121Caracteres(): void
    {
        $entrada = self::entradaValida();
        $entrada['titulo'] = str_repeat('a', 121);

        $resultado = $this->servicio->procesar($entrada);

        $this->assertSame('Máximo 120 caracteres.', $resultado['errores']['titulo']);
        $this->assertNull($resultado['datos']);
    }

    public function testTituloArrayConservaErrorDeTipo(): void
    {
        $entrada = self::entradaValida();
        $entrada['titulo'] = ['Dune'];

        $resultado = $this->servicio->procesar($entrada);

        $this->assertSame('Debe ser texto.', $resultado['errores']['titulo']);
        $this->assertSame('', $resultado['valores']['titulo']);
        $this->assertNull($resultado['datos']);
    }

    public function testGeneroNoPermitido(): void
    {
        $entrada = self::entradaValida();
        $entrada['genero'] = 'aventura';

        $resultado = $this->servicio->procesar($entrada);

        $this->assertArrayHasKey('genero', $resultado['errores']);
        $this->assertNull($resultado['datos']);
    }
}
