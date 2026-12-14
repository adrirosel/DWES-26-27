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

final class PlanetasControlador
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
                $this->mostrarEdicion((int)$consulta['id'] ?? null);
            }
            return; 
        }

        if(($consulta['accion'] ?? null) === 'nueva'){
            if(!Acceso::gestionar()){
                return; 
            }
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Creación de un planeta',
                'error' => null,
            ]);

            return; 
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('planetas/listado', [
                'titulo' => 'Planetas',
                'planetas' => $planetaRepositorio->listar()
            ]);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }
        $planeta = $planetaRepositorio->buscar($id);
        if($planeta === null) {
            Vista::error(404, 'No hay ningun planeta con ese id');
            return; 
        }

        $baseRepositorio = new BaseRepositorio($pdo);

        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta,
            'bases' => $baseRepositorio->listarPorPlaneta($id)
        ]);
    }

    private function crear(array $post): void{
        if(($post['accion'] ?? null) !== 'crear'){
            Vista::error(400,'La acción no es válida');
            return; 
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null) {
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Creacion de un planeta', 
                'error' => 'Escribe un nombre correcto'
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $id = $planetaRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Planeta creado');
        Vista::redirigir('/planetas.php?id=' . $id);
    }

    private function borrar(array $post): void{
        if(($post['accion'] ?? null) !== 'borrar'){
            Vista::error(400, 'La acción no es válida');
            return;
        }

        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador debe de existir');
            return; 
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        try {
            $planetaRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(400, 'El planeta no existe');
            return; 
        }

        Sesion::avisar('Planeta borrado');
        Vista::redirigir('/planetas.php');
    }

    private function mostrarEdicion(int $id): void{
        $id = Entrada::id($id);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $planeta = $planetaRepositorio->buscar($id);

        if($planeta === null){
            Vista::error(404, 'No hay ningun planeta con ese id');
            return; 
        }

        Vista::mostrar('planetas/formulario', [
            'titulo' => 'Edición de un planeta',
            'planeta' => $planeta,
            'error' => null
        ]);
    }

    private function actualizar(array $post): void{
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador debe de existir');
            return; 
        }
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if(is_null($nombre)){
            $this->mostrarEdicion($id);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        if(!$planetaRepositorio->actualizar($id, $nombre)){
            Vista::error(400, 'Planeta no encontrado');
            return; 
        }

        Sesion::avisar('Planeta actualizado');
        Vista::redirigir('planetas.php?id=' . $id);
    }
}
