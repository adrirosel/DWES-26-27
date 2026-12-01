<?php

declare(strict_types=1);

namespace App\Controlador;

use function App\Soporte\redirigir;
use function App\Soporte\soloMetodos;

final class LibroControlador extends Controlador
{
    public function añadir(): void
    {
        $error = null;
        $metodo = soloMetodos(['GET', 'POST']);
        $this->exigirAdmin();
        if ($metodo === 'POST') {
            $entrada = $_POST['titulo'] ?? null;
            $titulo = is_string($entrada) ? trim($entrada) : '';

            if ($titulo === '') {
                $error = 'El título del libro es obligatorio';
            } else {
                $this->app['catalogo']->crear($titulo);
                redirigir('index.php');
            }
        }

        $this->vista('libro', compact('error'));
    }

    public function eliminar(): void
    {
        soloMetodos(['POST']);
        $this->exigirAdmin();

        $entrada = $_POST['id'] ?? null;
        $id = is_string($entrada)
            ? filter_var($entrada, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
        if ($id === false) {
            http_response_code(400);
            exit;
        }
        if (!$this->app['catalogo']->eliminar($id)) {
            http_response_code(404);
            exit;
        }

        $_SESSION['flash'] = 'Libro eliminado';
        redirigir('index.php');
    }
}
