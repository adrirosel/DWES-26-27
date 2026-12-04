<?php

declare(strict_types=1);

namespace Archivo\Soporte;

final class Entrada
{
    public static function id(mixed $valor): ?int
    {
        if(is_string($valor) || is_null($valor) ||
            filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]) === false)
            {
                return null;
            }
        return (int) $valor;
    }

    public static function texto(mixed $valor): ?string
    {
        if(is_null($valor) || !is_string($valor)){
            return null;
        }
        return mb_strtolower(trim($valor), 'UTF-8');
    }

    public static function fecha(mixed $valor): ?string
    {

    }
}