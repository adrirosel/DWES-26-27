<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\CatalogoRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Soporte\Vista;
use PDO;
use Override;

final class PersonajesControlador extends CatalogoControlador
{
    #[Override]
    protected function crearRepositorio(PDO $pdo): CatalogoRepositorio
    {
        return new PersonajeRepositorio($pdo);
    }

    #[Override]
    protected function nombreTablasPlural(): string
    {
        return 'personajes';
    }

    #[Override]
    protected function nombreElementoTabla(): string
    {
        return 'personaje';
    }

    #[Override]
    protected function mostrarListado(PDO $pdo, array $consulta): void
    {
        $repositorio = new PersonajeRepositorio($pdo);
        $nombre = $consulta['nombre'] ?? '';
        $nombre = is_string($nombre) ? trim($nombre) : '';

        Vista::mostrar('personajes/listado', [
            'titulo' => 'Personajes',
            'personajes' => $nombre === '' ? $repositorio->listar() : $repositorio->buscarPorNombre($nombre),
            'nombre' => $nombre
        ]);
    }
}
