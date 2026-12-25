<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\CatalogoRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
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
}
