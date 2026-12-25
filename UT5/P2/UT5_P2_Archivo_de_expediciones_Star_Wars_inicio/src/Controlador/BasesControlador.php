<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\CatalogoRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Archivo\Seguridad\Sesion;
use PDO;
use Override;

final class BasesControlador extends CatalogoControlador
{
    #[Override]
    protected function crearRepositorio(PDO $pdo): CatalogoRepositorio
    {
        return new BaseRepositorio($pdo);
    }

    #[Override]
    protected function nombreTablasPlural(): string
    {
        return 'bases';
    }

    protected function nombreElementoTabla(): string{
        return 'base';
    }

    protected function crear(array $post): void{
        $enviado = [
            'nombre' => $post['nombre'] ?? '',
            'planeta_id' => $post['planeta_id'] ?? null,
        ];

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null) {
            $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Creación de una base',
                'base' => $enviado,
                'planetas' => $planetaRepositorio->listar(),
                'error' => 'Escribe un nombre correcto',
            ], 422);
            return;
        }

        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
        if($planetaId === null || $planetaRepositorio->buscar($planetaId) === null) {
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Creación de una base',
                'base' => $enviado,
                'planetas' => $planetaRepositorio->listar(),
                'error' => 'Selecciona un planeta válido',
            ], 422);
            return;
        }

        $baseRepositorio = new BaseRepositorio($this->factoria->crear());
        $id = $baseRepositorio->crear(['nombre' => $nombre, 'planeta_id' => $planetaId]);
        Sesion::avisar('Base creada');
        Vista::redirigir('/bases.php?id=' . $id);
    }

    protected function actualizar(array $post): void{
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador debe de existir');
            return;
        }

        $baseRepositorio = $this->crearRepositorio($this->factoria->crear());
        $base = $baseRepositorio->buscar($id);
        if(is_null($base)){
            Vista::error(404,'No se ha encontrado base con dicho identificador');
            return;
        }

        $enviado = [
            'id' => $id,
            'nombre' => $post['nombre'] ?? '',
            'planeta_id' => $post['planeta_id'] ?? null,
        ];

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null){
            $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Edición de una base',
                'base' => $enviado,
                'error' => 'Escribe un nombre correcto',
                'planetas' => $planetaRepositorio->listar(),
            ], 422);
            return;
        }

        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
        if($planetaId === null || $planetaRepositorio->buscar($planetaId) === null){
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Edición de una base',
                'base' => $enviado,
                'planetas' => $planetaRepositorio->listar(),
                'error' => 'Selecciona un planeta válido',
            ], 422);
            return;
        }

        if(!$baseRepositorio->actualizar($id, ['nombre' => $nombre, 'planeta_id' => $planetaId])){
            Vista::error(404, 'Base no encontrada');
            return;
        }

        Sesion::avisar('Base actualizada');
        Vista::redirigir('/bases.php?id=' . $id);
    }

    #[Override]
    protected function datosFormulario(): array
    {
        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        return ['planetas' => $planetaRepositorio->listar()];
    }

}
