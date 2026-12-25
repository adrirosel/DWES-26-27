<?php

declare(strict_types=1);

namespace Archivo\Repositorio;


final class FaccionRepositorio extends CatalogoRepositorio {

    protected function tabla(): string {
        return 'facciones';
    }
}