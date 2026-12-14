<?php

declare(strict_types=1);

namespace Archivo\Modelo;

final class Base{
    public function __construct(
        public int $id, 
        public string $nombre,
        public int $planeta_id, 
        public string $planeta_nombre
    )
    {}
}