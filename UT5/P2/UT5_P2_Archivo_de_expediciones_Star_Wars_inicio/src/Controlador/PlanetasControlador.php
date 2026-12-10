<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\ConnectionFactory;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use Archivo\Seguridad\{Acceso, Sesion};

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
            } else {
                Vista::error(400, 'La acción no es válida');
            }
            return;
        }
        
        if ($metodo !== 'GET') {
            Vista::error(405, 'Método no soportado');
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

        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'], 
            'planeta' => $planeta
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
}
