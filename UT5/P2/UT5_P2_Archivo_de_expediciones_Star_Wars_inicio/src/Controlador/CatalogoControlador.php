<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\CatalogoRepositorio;
use PDO;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Vista;
use Archivo\Soporte\Entrada;

abstract class CatalogoControlador
{
    public function __construct(protected readonly FactoriaPDO $factoria) {}

    protected abstract function crearRepositorio(PDO $pdo): CatalogoRepositorio;

    protected abstract function nombreTablasPlural(): string;

    protected abstract function nombreElementoTabla(): string;

    protected function datosFicha(PDO $pdo, int $id): array
    {
        return [];
    }

    protected function mensajeConflicto(): string
    {
        return 'Acción fallida: el registro figura en alguna expedición...';
    }

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
            if (!Acceso::gestionar()) {
                return;
            }
            $accion = $post['accion'] ?? null;
            if ($accion === 'crear') {
                $this->crear($post);
            } elseif ($accion === 'borrar') {
                $this->borrar($post);
            } elseif ($accion === 'editar') {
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

        if (($consulta['accion'] ?? null) === 'editar') {
            if (Acceso::gestionar()) {
                $this->mostrarEdicion($consulta['id'] ?? null);
            }
            return;
        }

        if (($consulta['accion'] ?? null) === 'nueva') {
            if (!Acceso::gestionar()) {
                return;
            }
            Vista::mostrar($this->nombreTablasPlural() . '/formulario', [
                'titulo' => 'Creación de: ' . $this->nombreElementoTabla(),
                'error' => null,
            ] + $this->datosFormulario());

            return;
        }

        $pdo = $this->factoria->crear();
        $repositorio = $this->crearRepositorio($pdo);

        if (!isset($consulta['id'])) {
            $this->mostrarListado($pdo, $consulta);
            return;
        }
        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return;
        }
        $modulo = $repositorio->buscar($id);
        if ($modulo === null) {
            Vista::error(404, 'No existe ese registro');
            return;
        }

        Vista::mostrar($this->nombreTablasPlural() . '/ficha', [
            'titulo' => $modulo['nombre'],
            $this->nombreElementoTabla() => $modulo] + $this->datosFicha($pdo, $id)
        );
    }

    protected function crear(array $post): void{
        if(($post['accion'] ?? null) !== 'crear'){
            Vista::error(400,'La acción no es válida');
            return; 
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null) {
            Vista::mostrar($this->nombreTablasPlural() . '/formulario', [
                'titulo' => 'Creacion de un/a ' . $this->nombreElementoTabla(), 
                'error' => 'Escribe un nombre correcto'
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $repositorio = $this->crearRepositorio($pdo);
        $id = $repositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Registro creado');
        Vista::redirigir('/' . $this->nombreTablasPlural() . '.php?id=' . $id);
    }

    protected function borrar(array $post): void{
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
        $repositorio = $this->crearRepositorio($pdo);

        try {
            $borrado = $repositorio->borrar($id);
            if($borrado === false){
                Vista::error(404, 'No se ha encontrado el elemento a borrar');
                return;
            }
        } catch (\PDOException $e) {
            if($e->getCode() !== '23503'){
                throw $e;
            }
            Vista::error(409, $this->mensajeConflicto());
            return; 
        }

        Sesion::avisar('Registro borrado');
        Vista::redirigir('/' . $this->nombreTablasPlural() . '.php');
    }

    protected function mostrarEdicion(mixed $id, ?string $aviso = null, int $estado = 200): void{
        $id = Entrada::id($id);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return; 
        }

        $pdo = $this->factoria->crear();
        $repositorio = $this->crearRepositorio($pdo);
        $modulo = $repositorio->buscar($id);

        if($modulo === null){
            Vista::error(404, 'No hay ningun registro con ese id');
            return; 
        }

        Vista::mostrar($this->nombreTablasPlural() . '/formulario', [
            'titulo' => 'Edición de un/a ' . $this->nombreElementoTabla(),
            $this->nombreElementoTabla() => $modulo,
            'error' => $aviso
        ] + $this->datosFormulario(), $estado);
    }

    protected function actualizar(array $post): void{
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador debe de existir');
            return; 
        }
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if(is_null($nombre)){
            $this->mostrarEdicion($id, 'Falta el nombre', 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $repositorio = $this->crearRepositorio($pdo);

        if(!$repositorio->actualizar($id, ['nombre' => $nombre])){
            Vista::error(404, 'Registro no encontrado');
            return; 
        }

        Sesion::avisar('Registro actualizado');
        Vista::redirigir('/' . $this->nombreTablasPlural() . '.php?id=' . $id);
    }

    protected function datosFormulario(): array{
        return [];
    }

    protected function mostrarListado(PDO $pdo, array $consulta): void{
        $repositorio = $this->crearRepositorio($pdo);
        Vista::mostrar($this->nombreTablasPlural() . '/listado', [
                'titulo' => ucfirst($this->nombreTablasPlural()),
                $this->nombreTablasPlural() => $repositorio->listar()
            ]);
    }
}
