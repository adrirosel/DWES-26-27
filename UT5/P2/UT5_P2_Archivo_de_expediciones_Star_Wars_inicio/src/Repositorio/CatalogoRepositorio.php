<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

abstract class CatalogoRepositorio {
    public function __construct(protected readonly PDO $pdo){}

    protected abstract function tabla(): string;

    public function listar(): array {
        $consulta = $this->pdo->query('SELECT * FROM ' . $this->tabla() . ' ORDER BY nombre');
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array {
        $consulta = $this->pdo->prepare('SELECT * FROM ' . $this->tabla() . ' WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $fetch = $consulta->fetch();
        return $fetch === false ? null : $fetch;
    }

    public function crear(array $datos): int {
        $consulta = $this->pdo->prepare('INSERT INTO ' . $this->tabla() . ' (nombre) VALUES (:nombre) RETURNING id');
        $consulta->execute(['nombre' => $datos['nombre']]);
        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): bool {
        $consulta = $this->pdo->prepare('DELETE FROM ' . $this->tabla() . ' WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount() > 0;
    }

    public function actualizar(int $id, array $datos): bool {
        $consulta = $this->pdo->prepare('UPDATE ' . $this->tabla() . ' SET nombre = :nombre WHERE id = :id');
        $consulta->execute(['id' => $id, 'nombre' => $datos['nombre']]);
        return $consulta->rowCount() > 0;
    }
}