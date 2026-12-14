<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\ConnectionFactory;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Archivo\Seguridad\{Acceso, Sesion};
use PDOException;

final class FaccionesControlador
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
            Vista::mostrar('facciones/formulario', [
                'titulo' => 'Creación de una facción',
                'error' => null,
            ]);

            return; 
        }

        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('facciones/listado', [
                'titulo' => 'Facciones',
                'facciones' => $faccionRepositorio->listar()
            ]);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }
        $faccion = $faccionRepositorio->buscar($id);
        if($faccion === null) {
            Vista::error(404, 'No hay ninguna facción con ese id');
            return; 
        }

        Vista::mostrar('facciones/ficha', [
            'titulo' => $faccion['nombre'], 
            'faccion' => $faccion
        ]);
    }

    private function crear(array $post): void{
        if(($post['accion'] ?? null) !== 'crear'){
            Vista::error(400,'La acción no es válida');
            return; 
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null) {
            Vista::mostrar('facciones/formulario', [
                'titulo' => 'Creacion de una facción', 
                'error' => 'Escribe un nombre correcto'
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);
        $id = $faccionRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Facción creada');
        Vista::redirigir('/facciones.php?id=' . $id);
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
        $faccionRepositorio = new FaccionRepositorio($pdo);

        try {
            $faccionRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(400, 'La facción no existe');
            return; 
        }

        Sesion::avisar('Facción borrada');
        Vista::redirigir('/facciones.php');
    }

    private function mostrarEdicion(int $id): void{
        $id = Entrada::id($id);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }

        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);
        $faccion = $faccionRepositorio->buscar($id);

        if($faccion === null){
            Vista::error(404, 'No hay ninguna facción con ese id');
            return; 
        }

        Vista::mostrar('facciones/formulario', [
            'titulo' => 'Edición de una facción',
            'faccion' => $faccion,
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
        $faccionRepositorio = new FaccionRepositorio($pdo);

        if(!$faccionRepositorio->actualizar($id, $nombre)){
            Vista::error(400, 'Facción no encontrada');
            return; 
        }

        Sesion::avisar('Facción actualizada');
        Vista::redirigir('facciones.php?id=' . $id);
    }
}
