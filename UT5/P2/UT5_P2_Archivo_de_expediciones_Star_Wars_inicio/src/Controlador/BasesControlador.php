<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\ConnectionFactory;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Archivo\Seguridad\{Acceso, Sesion};
use PDOException;

final class BasesControlador
{
    public function __construct(private readonly ConnectionFactory $factoria) {}

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if($metodo === 'POST'){
            if(!Acceso::gestionar()){
                return;
            }
            $accion = $post['accion'] ?? null;
            if($accion === 'crear'){
                $this->crear($post);
            }elseif($accion === 'borrar'){
                $this->borrar($post);
            }elseif($accion === 'editar'){
                $this->actualizar($post);
            } else {
                Vista::error(400, 'La acción no es válida');
            }
            return;
        }

        if ($metodo !== 'GET') {
            Vista::error(405, 'Método no soportado');
            return;
        }

        if(($consulta['accion'] ?? null) === 'editar'){
            if(Acceso::gestionar()){
                $this->mostrarEdicion($consulta['id'] ?? null);
            }
            return;
        }

        if(($consulta['accion'] ?? null) === 'nueva'){
            if(!Acceso::gestionar()){
                return;
            }
            $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Creación de una base',
                'base' => [],
                'planetas' => $planetaRepositorio->listar(),
                'error' => null,
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('bases/listado', [
                'titulo' => 'Bases',
                'bases' => $baseRepositorio->listar()
            ]);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return;
        }
        $base = $baseRepositorio->buscar($id);
        if($base === null) {
            Vista::error(404, 'No hay ninguna base con ese id');
            return;
        }

        Vista::mostrar('bases/ficha', [
            'titulo' => $base['nombre'],
            'base' => $base
        ]);
    }

    private function crear(array $post): void{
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

    private function borrar(array $post): void{
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador debe de existir');
            return;
        }

        $baseRepositorio = new BaseRepositorio($this->factoria->crear());

        try {
            $borradas = $baseRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar la base porque figura en alguna expedición');
            return;
        }

        if($borradas === 0){
            Vista::error(404, 'No hay ninguna base con ese id');
            return;
        }

        Sesion::avisar('Base borrada');
        Vista::redirigir('/bases.php');
    }

    private function mostrarEdicion(mixed $valorId): void{
        $id = Entrada::id($valorId);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $baseRepositorio = new BaseRepositorio($this->factoria->crear());
        $base = $baseRepositorio->buscar($id);

        if($base === null){
            Vista::error(404, 'No hay ninguna base con ese id');
            return;
        }

        $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
        Vista::mostrar('bases/formulario', [
            'titulo' => 'Edición de una base',
            'base' => $base,
            'planetas' => $planetaRepositorio->listar(),
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void{
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador debe de existir');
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
                'planetas' => $planetaRepositorio->listar(),
                'error' => 'Escribe un nombre correcto',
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

        $baseRepositorio = new BaseRepositorio($this->factoria->crear());

        if(!$baseRepositorio->actualizar($id, $nombre, $planetaId)){
            Vista::error(404, 'Base no encontrada');
            return;
        }

        Sesion::avisar('Base actualizada');
        Vista::redirigir('/bases.php?id=' . $id);
    }
}
