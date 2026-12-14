<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Modelo\Nave;
use PDO;

final class NaveRepositorio{
    public function __construct(private readonly PDO $pdo){}

    public function listar(): array{
        $consulta = $this->pdo->query('SELECT id, nombre FROM naves');
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array {
        $sql = 'SELECT id, nombre FROM naves WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $nave = $stmt->fetch();

        return $nave === false ? null : $nave;
    }

    public function crear(array $datos): int{
        $consulta = $this->pdo->prepare('INSERT INTO naves (nombre) VALUES (:nombre) RETURNING ID');
        $consulta->execute([':nombre'=> $datos['nombre']]);
        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): int {
        $consulta = $this->pdo->prepare('DELETE FROM naves WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount();
    }

    public function actualizar(int $id, string $nombre): int{
        $consulta = $this->pdo->prepare('UPDATE naves SET nombre = :nombre WHERE id = :id');
        $consulta->execute(['id' => $id, 'nombre' => $nombre]);
        return $consulta->rowCount();
    }
}