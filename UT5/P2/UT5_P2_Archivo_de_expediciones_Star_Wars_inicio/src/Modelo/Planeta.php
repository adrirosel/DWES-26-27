<?php

declare(strict_types=1);

namespace Archivo\Modelo;

final class Planeta{
    public function __construct(
        public int $id, 
        public string $nombre
    )
    {}
}