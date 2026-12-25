<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\FaccionRepositorio;
use PDO;
use Archivo\Repositorio\CatalogoRepositorio;
use Override;

final class FaccionesControlador extends CatalogoControlador
{
    #[Override]
    protected function crearRepositorio(PDO $pdo): CatalogoRepositorio
    {
        return new FaccionRepositorio($pdo);
    }

    #[Override]
    protected function nombreTablasPlural(): string
    {
        return 'facciones';
    }

    #[Override]
    protected function nombreElementoTabla(): string
    {
        return 'faccion';
    }
}
