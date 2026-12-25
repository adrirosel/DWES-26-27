<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\CatalogoRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use PDO;

final class PlanetasControlador extends CatalogoControlador
{

    protected function crearRepositorio(PDO $pdo): CatalogoRepositorio
    {
        return new PlanetaRepositorio($pdo);
    }

    protected function nombreTablasPlural(): string
    {
        return 'planetas';
    }

    protected function nombreElementoTabla(): string
    {
        return 'planeta';
    }

    protected function mensajeConflicto(): string
    {
        return 'Acción fallida: El planeta tiene varias bases asociadas';
    }

    protected function datosFicha(PDO $pdo, int $id): array
    {
        $base = new BaseRepositorio($pdo);
        return ['bases' => $base->listarPorPlaneta($id)];
    }
}
