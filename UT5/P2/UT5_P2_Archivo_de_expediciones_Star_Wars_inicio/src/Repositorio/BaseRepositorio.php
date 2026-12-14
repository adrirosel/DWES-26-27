<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Modelo\Base;
use PDO;

final class BaseRepositorio{
    public function __construct(private readonly PDO $pdo){}

    public function listar(): array{
        $consulta = $this->pdo->query('SELECT b.id, b.nombre as nombre_base, b.planeta_id, p.nombre as nombre_planeta FROM bases b INNER JOIN planetas p ON b.planeta_id = p.id');
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorPlaneta(int $planetaId): array{
        $consulta = $this->pdo->prepare('SELECT id, nombre FROM bases WHERE planeta_id = :planeta_id ORDER BY nombre');
        $consulta->execute(['planeta_id' => $planetaId]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): ?array {
        $sql = 'SELECT b.id, b.nombre, b.planeta_id, p.nombre AS planeta_nombre
                FROM bases b
                INNER JOIN planetas p ON b.planeta_id = p.id
                WHERE b.id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $base = $stmt->fetch();

        return $base === false ? null : $base;
    }

    public function crear(array $datos): int{
        $consulta = $this->pdo->prepare('INSERT INTO bases (nombre, planeta_id) VALUES (:nombre, :planeta_id) RETURNING id');
        $consulta->execute([
            ':nombre' => $datos['nombre'],
            ':planeta_id' => $datos['planeta_id'],
        ]);
        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): int {
        $consulta = $this->pdo->prepare('DELETE FROM bases WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount();
    }

    public function actualizar(int $id, string $nombre, int $planetaId): int{
        $consulta = $this->pdo->prepare('UPDATE bases SET nombre = :nombre, planeta_id = :planeta_id WHERE id = :id');
        $consulta->execute(['id' => $id, 'nombre' => $nombre, 'planeta_id' => $planetaId]);
        return $consulta->rowCount();
    }
}
