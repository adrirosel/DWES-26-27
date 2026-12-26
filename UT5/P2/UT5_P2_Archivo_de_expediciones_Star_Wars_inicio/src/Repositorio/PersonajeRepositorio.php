<?php

declare(strict_types=1);

namespace Archivo\Repositorio;


final class PersonajeRepositorio extends CatalogoRepositorio {

    protected function tabla(): string {
        return 'personajes';
    }

    // ILIKE no distingue mayúsculas; los % permiten que coincida con una parte del nombre
    public function buscarPorNombre(string $nombre): array {
        $consulta = $this->pdo->prepare('SELECT id, nombre FROM personajes WHERE nombre ILIKE :nombre ORDER BY nombre');
        $consulta->execute(['nombre' => '%' . $nombre . '%']);
        return $consulta->fetchAll();
    }
}