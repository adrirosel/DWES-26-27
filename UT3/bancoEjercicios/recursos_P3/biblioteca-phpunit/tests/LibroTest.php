<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Model\Libro;
use App\Model\LibroNoDisponibleException;

final class LibroTest extends TestCase{

    private Libro $libro;

    // Ej28. Cada test recibe un Libro nuevo: el préstamo de un test no afecta a los demás.
    protected function setUp(): void{
        $this->libro = new Libro('Dune', 'Frank Herbert', 412);
    }

    //Ej22.
    public function testConservaTitulo(): void{
        // Ej23: para provocar el fallo se cambia 'Dune' por 'Solaris'. PHPUnit muestra:
        //   Failed asserting that two strings are identical.
        //   -'Solaris'   (esperado)
        //   +'Dune'      (obtenido)
        $this->assertSame('Dune', $this->libro->titulo());
    }

    //Ej23. Preparación (setUp) - ejecución - comprobación
    public function testPrestarDejaNoDisponible(): void {
        $this->libro->prestar();

        $this->assertFalse($this->libro->estaDisponible());
    }

    //Ej23
    public function testPaginasDevuelveEntero(): void{
        $this->assertSame(412, $this->libro->paginas());
    }

    //Ej23. assertSame compara valor y tipo; assertEquals solo el valor.
    public function testDiferenciaSameEquals(): void{
        $this->assertEquals(412, '412');   // pasa: 412 == '412'
        $this->assertNotSame(412, '412');  // int frente a string: no son idénticos
    }

    //Ej28
    public function testDisponibleAlCrear(): void{
        $this->assertTrue($this->libro->estaDisponible());
    }

    //Ej24. El primer préstamo es preparación; la excepción se espera justo antes del segundo.
    public function testSegundoPrestamoLanzaExcepcion(): void{
        $this->libro->prestar();

        $this->expectException(LibroNoDisponibleException::class);
        $this->libro->prestar();
    }

    //Ej24
    public function testTituloVacioLanzaExcepcion(): void{
        $this->expectException(InvalidArgumentException::class);
        new Libro('', 'Frank Herbert', 412);
    }

    //Ej24
    public function testPaginasNegativasLanzaExcepcion(): void{
        $this->expectException(InvalidArgumentException::class);
        new Libro('Dune', 'Frank Herbert', -5);
    }

    //Ej33. Llamar a prestar() sin comprobar nada solo demuestra que no lanza excepción.
    // Si prestar() no cambiara el estado, el test seguiría pasando. La aserción comprueba el efecto.
    public function testPrestarCompruebaEfecto(): void{
        $libro = new Libro('Solaris', 'Stanislaw Lem', 204);
        $libro->prestar();
        $this->assertFalse($libro->estaDisponible());
    }
}
