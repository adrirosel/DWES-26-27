<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class FaccionRepositorio extends CatalogoRepositorio {
    public function __construct(private readonly PDO $pdo){}

    protected function tabla(): string {
        return 'facciones';
    }
}