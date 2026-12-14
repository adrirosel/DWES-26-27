<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\ConnectionFactory;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Archivo\Seguridad\{Acceso, Sesion};
use PDOException;

final class PersonajesControlador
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
            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Creación de un personaje',
                'error' => null,
            ]);

            return; 
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('personajes/listado', [
                'titulo' => 'Personajes',
                'personajes' => $personajeRepositorio->listar()
            ]);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }
        $personaje = $personajeRepositorio->buscar($id);
        if($personaje === null) {
            Vista::error(404, 'No hay ningún personaje con ese id');
            return; 
        }

        Vista::mostrar('personajes/ficha', [
            'titulo' => $personaje['nombre'], 
            'personaje' => $personaje
        ]);
    }

    private function crear(array $post): void{
        if(($post['accion'] ?? null) !== 'crear'){
            Vista::error(400,'La acción no es válida');
            return; 
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null) {
            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Creacion de un personaje', 
                'error' => 'Escribe un nombre correcto'
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $id = $personajeRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Personaje creado');
        Vista::redirigir('/personajes.php?id=' . $id);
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
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        try {
            $personajeRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(400, 'El personaje no existe');
            return; 
        }

        Sesion::avisar('Personaje borrado');
        Vista::redirigir('/personajes.php');
    }

    private function mostrarEdicion(int $id): void{
        $id = Entrada::id($id);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $personaje = $personajeRepositorio->buscar($id);

        if($personaje === null){
            Vista::error(404, 'No hay ningún personaje con ese id');
            return; 
        }

        Vista::mostrar('personajes/formulario', [
            'titulo' => 'Edición de un personaje',
            'personaje' => $personaje,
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
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        if(!$personajeRepositorio->actualizar($id, $nombre)){
            Vista::error(400, 'Personaje no encontrado');
            return; 
        }

        Sesion::avisar('Personaje actualizado');
        Vista::redirigir('personajes.php?id=' . $id);
    }
}
