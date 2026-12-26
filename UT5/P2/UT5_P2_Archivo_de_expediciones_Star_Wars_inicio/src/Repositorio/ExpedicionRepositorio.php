<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;

final class ExpedicionRepositorio extends CatalogoRepositorio{
    
    #[Override]
	protected function tabla(): string
    {
        return 'expediciones';
    }
    public function listar(?int $planetaId = null, ?int $faccionId = null): array{
        $sql = 
            'SELECT e.id, 
                    e.nombre as nombre,
                    e.fecha_salida,
                    b.nombre as base,
                    p.nombre as planeta,
                    f.nombre as faccion,
                    n.nombre as nave
            FROM expediciones e INNER JOIN bases b ON e.base_id = b.id
                                INNER JOIN planetas p ON b.planeta_id = p.id
                                INNER JOIN facciones f ON e.faccion_id = f.id
                                INNER JOIN naves n ON e.nave_id = n.id';
        $parametros = [];
        $condiciones = [];

        if(!is_null($planetaId)){
            $parametros['planetaId'] = $planetaId;
            $condiciones[] = 'p.id = :planetaId';
        }

        if(!is_null($faccionId)){
            $parametros['faccionId'] = $faccionId;
            $condiciones[] = 'f.id = :faccionId';
        }

        if(!empty($condiciones)){
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
            //No puede haber mas de un WHERE, con implode() uso AND como separador concatenando varios elementos
            //del array condiciones, si este está vacio, se listan todas las expediciones
        }

        //El ORDER BY no puede ir antes de un WHERE
        $sql .= ' ORDER BY e.nombre';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    #[Override]
    public function buscar(int $id): ?array
    {
        $sql = 
            'SELECT e.id, 
                    e.nombre as nombre,
                    e.fecha_salida,
                    b.nombre as base,
                    p.nombre as planeta,
                    f.nombre as faccion,
                    n.nombre as nave,
                    e.base_id, 
                    e.faccion_id, 
                    e.nave_id
            FROM expediciones e INNER JOIN bases b ON e.base_id = b.id
                                INNER JOIN planetas p ON b.planeta_id = p.id
                                INNER JOIN facciones f ON e.faccion_id = f.id
                                INNER JOIN naves n ON e.nave_id = n.id
        WHERE e.id = :id';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $expedicion = $stmt->fetch();
        return $expedicion === false ? null : $expedicion;
    }

    public function listarTripulacion(int $expedicionId): array{
        $sql = 'SELECT pa.personaje_id, p.nombre as personaje, pa.cometido
                    FROM participaciones pa INNER JOIN personajes p ON pa.personaje_id = p.id
                        WHERE pa.expedicion_id = :expedicionId
                        ORDER BY p.nombre';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute(['expedicionId' => $expedicionId]);
        return $consulta->fetchAll(); 
    }

    #[Override]
    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO expediciones (nombre, fecha_salida, base_id, faccion_id, nave_id)
            VALUES (:nombre, :fecha_salida, :base_id, :faccion_id, :nave_id) RETURNING id'
        );
        $consulta->execute([
            'nombre' => $datos['nombre'],
            'fecha_salida' => $datos['fecha_salida'],
            'base_id' => $datos['base_id'],
            'faccion_id' => $datos['faccion_id'],
            'nave_id' => $datos['nave_id']
        ]);
        return (int) $consulta->fetchColumn();
    }

    #[Override]
    public function actualizar(int $id, array $datos): bool
    {
        $consulta = $this->pdo->prepare(
            'UPDATE expediciones
            SET nombre = :nombre, fecha_salida = :fecha_salida, base_id = :base_id,
                faccion_id = :faccion_id, nave_id = :nave_id
            WHERE id = :id'
        );
        $consulta->execute([
            'id' => $id,
            'nombre' => $datos['nombre'],
            'fecha_salida' => $datos['fecha_salida'],
            'base_id' => $datos['base_id'],
            'faccion_id' => $datos['faccion_id'],
            'nave_id' => $datos['nave_id']
        ]);
        return $consulta->rowCount() > 0;
    }

    public function insertarParticipaciones(int $expedicionId, array $participaciones): void
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO participaciones (expedicion_id, personaje_id, cometido)
            VALUES (:expedicion_id, :personaje_id, :cometido)'
        );
        foreach($participaciones as $participacion){
            $consulta->execute([
                'expedicion_id' => $expedicionId,
                'personaje_id' => $participacion['personaje_id'],
                'cometido' => $participacion['cometido']
            ]);
        }
    }

    public function borrarParticipaciones(int $expedicionId): void
    {
        $consulta = $this->pdo->prepare('DELETE FROM participaciones WHERE expedicion_id = :expedicion_id');
        $consulta->execute(['expedicion_id' => $expedicionId]);
    }
}