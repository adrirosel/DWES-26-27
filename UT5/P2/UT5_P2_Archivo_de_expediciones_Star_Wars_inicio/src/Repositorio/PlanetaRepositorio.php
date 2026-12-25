<?php

declare(strict_types=1);

namespace Archivo\Repositorio;


final class PlanetaRepositorio extends CatalogoRepositorio{

    protected function tabla(): string {
        return 'planetas';
    }

}