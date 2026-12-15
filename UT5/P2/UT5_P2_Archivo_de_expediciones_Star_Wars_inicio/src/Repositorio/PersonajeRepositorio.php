<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Modelo\Personaje;
use PDO;

final class PersonajeRepositorio extends CatalogoRepositorio {
    public function __construct(private readonly PDO $pdo){}

    protected function tabla(): string {
        return 'personajes';
    }
}