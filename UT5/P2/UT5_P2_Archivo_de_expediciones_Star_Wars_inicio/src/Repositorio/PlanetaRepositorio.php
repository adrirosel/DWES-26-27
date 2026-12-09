<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Modelo\Planeta;
use PDO;

final class PlanetaRepositorio{
    public function __construct(private readonly PDO $pdo){}

    public function listar(): array{
        $consulta = $this->pdo->query('SELECT id, nombre FROM planetas');
        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function buscar(int $id): ?Planeta{
        $sql = 'SELECT id, nombre FROM planetas WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila === false ? null : new Planeta(
            (int) $fila['id'],
            $fila['nombre']
        );
    }
}