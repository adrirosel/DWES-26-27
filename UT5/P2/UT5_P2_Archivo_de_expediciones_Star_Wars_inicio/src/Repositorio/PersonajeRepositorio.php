<?php

declare(strict_types=1);

namespace Archivo\Repositorio;


final class PersonajeRepositorio extends CatalogoRepositorio {

    protected function tabla(): string {
        return 'personajes';
    }
}