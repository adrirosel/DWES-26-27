<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Service\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

final class ValidatorTest extends TestCase
{
    // Ej25. Proveedor estático: no usa $this ni depende de setUp.
    public static function titulosVacios(): array
    {
        return [
            'vacío' => [''],
            'espacios' => ['   '],   // Ej32: caso de regresión
            'tabulación' => ["\t"],
        ];
    }

    #[DataProvider('titulosVacios')]
    public function testTituloRequerido(string $titulo): void{
        $v = new Validator();
        $this->assertSame('Escribe el título.', $v->requerido($titulo, 'Escribe el título.'));
    }

    public function testTituloConTextoDevuelveNull(): void{
        $v = new Validator();
        $this->assertNull($v->requerido('Dune', 'Escribe el título.'));
    }

    /*
     * Ej32. Con la versión defectuosa:
     *     return $valor === '' ? $mensaje : null;
     * composer test -- --filter testTituloRequerido falla en los casos "espacios" y "tabulación":
     *     Failed asserting that null is identical to 'Escribe el título.'
     * Eso es una aserción con un valor distinto del esperado (F, failure).
     * Si la clase no existiera (p. ej. new Validatorr()) PHPUnit mostraría un error (E):
     *     Error: Class "App\Service\Validatorr" not found
     * Se restaura trim($valor) === '' y la suite completa (composer test) vuelve a pasar.
     */
}
