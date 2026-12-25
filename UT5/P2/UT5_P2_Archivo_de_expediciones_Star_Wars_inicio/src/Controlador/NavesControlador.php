<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\NaveRepositorio;
use PDO;
use Archivo\Repositorio\CatalogoRepositorio;
use Override;

final class NavesControlador extends CatalogoControlador
{

    #[Override]
    protected function crearRepositorio(PDO $pdo): CatalogoRepositorio
    {
        return new NaveRepositorio($pdo);
    }

    #[Override]
    protected function nombreTablasPlural(): string
    {
        return 'naves';
    }

    #[Override]
    protected function nombreElementoTabla(): string
    {
        return 'nave';
    }
}
