<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\ConnectionFactory;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Archivo\Seguridad\{Acceso, Sesion};
use PDOException;

final class NavesControlador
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
            Vista::mostrar('naves/formulario', [
                'titulo' => 'Creación de una nave',
                'error' => null,
            ]);

            return; 
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('naves/listado', [
                'titulo' => 'Naves',
                'naves' => $naveRepositorio->listar()
            ]);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }
        $nave = $naveRepositorio->buscar($id);
        if($nave === null) {
            Vista::error(404, 'No hay ninguna nave con ese id');
            return; 
        }

        Vista::mostrar('naves/ficha', [
            'titulo' => $nave['nombre'], 
            'nave' => $nave
        ]);
    }

    private function crear(array $post): void{
        if(($post['accion'] ?? null) !== 'crear'){
            Vista::error(400,'La acción no es válida');
            return; 
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null) {
            Vista::mostrar('naves/formulario', [
                'titulo' => 'Creacion de una nave', 
                'error' => 'Escribe un nombre correcto'
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);
        $id = $naveRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Nave creada');
        Vista::redirigir('/naves.php?id=' . $id);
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
        $naveRepositorio = new NaveRepositorio($pdo);

        try {
            $naveRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(400, 'La nave no existe');
            return; 
        }

        Sesion::avisar('Nave borrada');
        Vista::redirigir('/naves.php');
    }

    private function mostrarEdicion(int $id): void{
        $id = Entrada::id($id);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);
        $nave = $naveRepositorio->buscar($id);

        if($nave === null){
            Vista::error(404, 'No hay ninguna nave con ese id');
            return; 
        }

        Vista::mostrar('naves/formulario', [
            'titulo' => 'Edición de una nave',
            'nave' => $nave,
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
        $naveRepositorio = new NaveRepositorio($pdo);

        if(!$naveRepositorio->actualizar($id, $nombre)){
            Vista::error(400, 'Nave no encontrada');
            return; 
        }

        Sesion::avisar('Nave actualizada');
        Vista::redirigir('naves.php?id=' . $id);
    }
}
