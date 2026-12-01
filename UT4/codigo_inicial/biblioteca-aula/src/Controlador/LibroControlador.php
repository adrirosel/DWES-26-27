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
        if (soloMetodos(['GET', 'POST']) === 'POST') {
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
}
