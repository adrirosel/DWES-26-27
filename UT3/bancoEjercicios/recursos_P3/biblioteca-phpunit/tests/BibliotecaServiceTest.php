<?php

declare(strict_types=1);

use App\Model\Libro;
use App\Repository\ArrayLibroRepository;
use App\Repository\LibroRepository;
use App\Service\BibliotecaService;
use PHPUnit\Framework\TestCase;

final class BibliotecaServiceTest extends TestCase
{
    // Ej29. Servicio + repositorio real + modelo juntos (no hay dobles de prueba).
    public function testPrestarConRepositorioReal(): void
    {
        $repo = new ArrayLibroRepository();
        $id = $repo->guardar(new Libro('Dune', 'Frank Herbert', 412));
        $servicio = new BibliotecaService($repo);

        $servicio->prestar($id);

        $this->assertFalse($repo->buscarPorId($id)->estaDisponible());
    }

    // Ej29
    public function testPrestarIdAusenteConRepositorioReal(): void
    {
        $servicio = new BibliotecaService(new ArrayLibroRepository());

        $this->expectException(OutOfBoundsException::class);
        $servicio->prestar(1);
    }

    // Ej30. El stub solo controla la respuesta de la consulta (buscarPorId -> null).
    // No se comprueba cuántas veces se llama: eso es trabajo de un mock (ej. 31).
    public function testPrestarIdInexistenteConStub(): void
    {
        $repo = $this->createStub(LibroRepository::class);
        $repo->method('buscarPorId')->willReturn(null);
        $servicio = new BibliotecaService($repo);

        $this->expectException(OutOfBoundsException::class);
        $servicio->prestar(999);
    }

    // Ej31. El mock comprueba la interacción: una única llamada a buscarPorId con el ID 1.
    // Si en BibliotecaService se cambia temporalmente a buscarPorId($id + 1), el test falla:
    //   Parameter 0 for invocation LibroRepository::buscarPorId(2): ?Libro does not match expected value.
    public function testPrestarConsultaUnaVezConMock(): void
    {
        $libro = new Libro('Dune', 'Frank Herbert', 412);
        $repo = $this->createMock(LibroRepository::class);
        $repo->expects($this->once())
            ->method('buscarPorId')
            ->with(1)
            ->willReturn($libro);
        $servicio = new BibliotecaService($repo);

        $servicio->prestar(1);

        $this->assertFalse($libro->estaDisponible());
    }
}
