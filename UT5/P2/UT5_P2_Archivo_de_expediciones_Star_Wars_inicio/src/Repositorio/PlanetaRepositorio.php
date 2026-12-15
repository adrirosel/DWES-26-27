<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Modelo\Planeta;
use PDO;

final class PlanetaRepositorio{
    public function __construct(private readonly PDO $pdo){}

    public function tabla(): string {
        return 'planetas';
    }

    // public function listar(): array{
    //     $consulta = $this->pdo->query('SELECT id, nombre FROM planetas');
    //     return $consulta->fetchAll(PDO::FETCH_ASSOC);
    // }

    // public function buscar(int $id): ?array {
    //     $sql = 'SELECT id, nombre FROM planetas WHERE id = :id';
    //     $stmt = $this->pdo->prepare($sql);
    //     $stmt->execute(['id' => $id]);
    //     $planeta = $stmt->fetch();

    //     return $planeta === false ? null : $planeta;
    // }

    // public function crear(array $datos): int{
    //     $consulta = $this->pdo->prepare('INSERT INTO planetas (nombre) VALUES (:nombre) RETURNING ID');
    //     $consulta->execute([':nombre'=> $datos['nombre']]);
    //     return (int) $consulta->fetchColumn();
    // }

    // public function borrar(int $id): int {
    //     $consulta = $this->pdo->prepare('DELETE FROM planetas WHERE id = :id');
    //     $consulta->execute(['id' => $id]);
    //     return $consulta->rowCount();
    // }

    // public function actualizar(int $id, string $nombre): int{
    //     $consulta = $this->pdo->prepare('UPDATE planetas SET nombre = :nombre WHERE id = :id');
    //     $consulta->execute(['id' => $id, 'nombre' => $nombre]);
    //     return $consulta->rowCount();
    // }
}