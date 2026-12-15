<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

abstract class CatalogoRepositorio {
    public function __construct(private readonly PDO $pdo){}

    protected abstract function tabla(): string;

    protected function listar(): array {
        $consulta = $this->pdo->query('SELECT * FROM ' . $this->tabla());
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function buscar(int $id): array {
        $consulta = $this->pdo->prepare('SELECT * FROM ' . $this->tabla() . ' WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->fetch();
    }

    protected function crear(array $datos): int {
        $consulta = $this->pdo->prepare('INSERT INTO ' . $this->tabla() . ' (nombre) VALUES (:nombre) RETURNING id');
        $consulta->execute(['nombre' => $datos['nombre']]);
        return (int) $consulta->fetchColumn();
    }

    protected function borrar(int $id): int {
        $consulta = $this->pdo->prepare('DELETE FROM ' . $this->tabla() . ' WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount();
    }

    protected function actualizar(int $id, string $nombre): int {
        $consulta = $this->pdo->prepare('UPDATE ' . $this->tabla() . ' SET nombre = :nombre WHERE id = :id');
        $consulta->execute(['id' => $id, 'nombre' => $nombre]);
        return $consulta->rowCount();
    }
}