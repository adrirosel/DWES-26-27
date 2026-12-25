<?php

declare(strict_types=1);

namespace Archivo\Repositorio;


final class NaveRepositorio extends CatalogoRepositorio{

    protected function tabla(): string {
        return 'naves';
    }
}