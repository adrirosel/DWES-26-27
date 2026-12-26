<?php

declare(strict_types=1);

namespace Archivo\Servicio;

use Archivo\Repositorio\ExpedicionRepositorio;
use PDO;
use Throwable;

final class ExpedicionServicio
{
    private readonly ExpedicionRepositorio $repositorio;

    public function __construct(private readonly PDO $pdo)
    {
        $this->repositorio = new ExpedicionRepositorio($pdo);
    }

    public function guardar(array $datos, ?int $id): ?int
    {
        $this->pdo->beginTransaction();

        try {
            if($id === null){
                $id = $this->repositorio->crear($datos);
            } else {
                if(!$this->repositorio->actualizar($id, $datos)){
                    $this->pdo->rollBack();
                    return null;
                }
                $this->repositorio->borrarParticipaciones($id);
            }

            $this->repositorio->insertarParticipaciones($id, $datos['participaciones']);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $this->revertir();
            throw $e;
        }
    }

    public function borrar(int $id): bool
    {
        $this->pdo->beginTransaction();

        try {
            $this->repositorio->borrarParticipaciones($id);
            $borrada = $this->repositorio->borrar($id);
            $this->pdo->commit();
            return $borrada;
        } catch (Throwable $e) {
            $this->revertir();
            throw $e;
        }
    }

    private function revertir(): void
    {
        if($this->pdo->inTransaction()){
            $this->pdo->rollBack();
        }
    }
}
