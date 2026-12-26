<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\CatalogoRepositorio;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Sesion;
use Archivo\Servicio\ExpedicionServicio;
use Override;
use PDO;
use Archivo\Soporte\Vista;
use Archivo\Soporte\Entrada;

final class ExpedicionesControlador extends CatalogoControlador
{
    #[Override]
    protected function crearRepositorio(PDO $pdo): CatalogoRepositorio
    {
        return new ExpedicionRepositorio($pdo);
    }

    #[Override]
    protected function nombreTablasPlural(): string
    {
        return 'expediciones';
    }

    #[Override]
    protected function nombreElementoTabla(): string
    {
        return 'expedicion';
    }

    protected function datosFicha(PDO $pdo, int $id): array
    {
        $expedicion = new ExpedicionRepositorio($pdo);
        return ['tripulacion' => $expedicion->listarTripulacion($id)];
    }

    #[Override]
    protected function mostrarListado(PDO $pdo, array $consulta): void
    {
        $repositorio = new ExpedicionRepositorio($pdo);

        $planetaId = $consulta['planeta_id'] ?? null;

        if($planetaId === ''){
            $planetaId = null;
        } 

        if($planetaId !== null){
            $planetaId = Entrada::id($planetaId);
            if($planetaId === null){
                Vista::error(400, 'El planeta no es correcto');
                return;
            }
        }

        $faccionId = $consulta['faccion_id'] ?? null;

        if($faccionId === ''){
            $faccionId = null;
        } 

        if($faccionId !== null){
            $faccionId = Entrada::id($faccionId);
            if($faccionId === null){
                Vista::error(400, 'La facción no es correcta');
                return;
            }
        }

        Vista::mostrar($this->nombreTablasPlural() . '/listado', [
            'titulo' => 'Expediciones',
            'expediciones' => $repositorio->listar($planetaId, $faccionId), 
            'planetas' => (new PlanetaRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'planeta_id' => $planetaId,
            'faccion_id' => $faccionId
        ]);
        
    }

    #[Override]
    protected function datosFormulario(): array
    {
        $pdo = $this->factoria->crear();
        return [
            'bases' => (new BaseRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'naves' => (new NaveRepositorio($pdo))->listar(),
            'personajes' => (new PersonajeRepositorio($pdo))->listar()
        ];
    }

    #[Override]
    protected function mostrarEdicion(mixed $id, ?string $aviso = null, int $estado = 200): void
    {
        $id = Entrada::id($id);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $repositorio = new ExpedicionRepositorio($this->factoria->crear());
        $expedicion = $repositorio->buscar($id);
        if($expedicion === null){
            Vista::error(404, 'No existe esa expedición');
            return;
        }

        Vista::mostrar('expediciones/formulario', [
            'titulo' => 'Edición de una expedición',
            'expedicion' => $expedicion,
            'participaciones' => $repositorio->listarTripulacion($id),
            'error' => $aviso
        ] + $this->datosFormulario(), $estado);
    }

    #[Override]
    protected function crear(array $post): void
    {
        $this->guardar($post, null);
    }

    #[Override]
    protected function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $repositorio = new ExpedicionRepositorio($this->factoria->crear());
        if($repositorio->buscar($id) === null){
            Vista::error(404, 'No existe esa expedición');
            return;
        }

        $this->guardar($post, $id);
    }

    private function guardar(array $post, ?int $id): void
    {
        $pdo = $this->factoria->crear();
        $resultado = $this->validar($post, $pdo);

        if($resultado['error'] !== null){
            $this->mostrarErrores($post, $id, $resultado['error']);
            return;
        }

        $idGuardado = (new ExpedicionServicio($pdo))->guardar($resultado['datos'], $id);
        if($idGuardado === null){
            Vista::error(404, 'No existe esa expedición');
            return;
        }

        Sesion::avisar($id === null ? 'Expedición creada' : 'Expedición actualizada');
        Vista::redirigir('/expediciones.php?id=' . $idGuardado);
    }

    private function validar(array $post, PDO $pdo): array
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if($nombre === null){
            return ['error' => 'Escribe un nombre de 1 a 80 caracteres'];
        }

        $fecha = Entrada::fecha($post['fecha_salida'] ?? null);
        if($fecha === null){
            return ['error' => 'Escribe una fecha de salida válida'];
        }

        $baseId = Entrada::id($post['base_id'] ?? null);
        if($baseId === null || (new BaseRepositorio($pdo))->buscar($baseId) === null){
            return ['error' => 'Selecciona una base válida'];
        }

        $faccionId = Entrada::id($post['faccion_id'] ?? null);
        if($faccionId === null || (new FaccionRepositorio($pdo))->buscar($faccionId) === null){
            return ['error' => 'Selecciona una facción válida'];
        }

        $naveId = Entrada::id($post['nave_id'] ?? null);
        if($naveId === null || (new NaveRepositorio($pdo))->buscar($naveId) === null){
            return ['error' => 'Selecciona una nave válida'];
        }

        $tripulacion = $post['tripulacion'] ?? null;
        if(!is_array($tripulacion) || $tripulacion === []){
            return ['error' => 'Añade al menos un tripulante'];
        }

        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $participaciones = [];
        foreach($tripulacion as $fila){
            $personajeId = is_array($fila) ? Entrada::id($fila['personaje_id'] ?? null) : null;
            if($personajeId === null || $personajeRepositorio->buscar($personajeId) === null){
                return ['error' => 'Selecciona un personaje válido en cada fila'];
            }

            if(isset($participaciones[$personajeId])){
                return ['error' => 'No puedes repetir un personaje en la tripulación'];
            }

            $cometido = Entrada::texto($fila['cometido'] ?? null);
            if($cometido === null){
                return ['error' => 'Escribe un cometido de 1 a 80 caracteres en cada fila'];
            }

            $participaciones[$personajeId] = ['personaje_id' => $personajeId, 'cometido' => $cometido];
        }

        return ['error' => null, 'datos' => [
            'nombre' => $nombre,
            'fecha_salida' => $fecha,
            'base_id' => $baseId,
            'faccion_id' => $faccionId,
            'nave_id' => $naveId,
            'participaciones' => $participaciones
        ]];
    }

    private function mostrarErrores(array $post, ?int $id, string $error): void
    {
        $expedicion = [];
        foreach(['nombre', 'fecha_salida', 'base_id', 'faccion_id', 'nave_id'] as $campo){
            $valor = $post[$campo] ?? '';
            $expedicion[$campo] = is_string($valor) ? $valor : '';
        }
        if($id !== null){
            $expedicion['id'] = $id;
        }

        $tripulacion = $post['tripulacion'] ?? [];
        Vista::mostrar('expediciones/formulario', [
            'titulo' => $id === null ? 'Creación de una expedición' : 'Edición de una expedición',
            'expedicion' => $expedicion,
            'participaciones' => is_array($tripulacion) ? array_filter($tripulacion, 'is_array') : [],
            'error' => $error
        ] + $this->datosFormulario(), 422);
    }

    #[Override]
    protected function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if($id === null){
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        if(!(new ExpedicionServicio($this->factoria->crear()))->borrar($id)){
            Vista::error(404, 'No existe esa expedición');
            return;
        }

        Sesion::avisar('Expedición borrada');
        Vista::redirigir('/expediciones.php');
    }
}