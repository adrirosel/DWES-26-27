<?php

declare(strict_types=1);

namespace Archivo\Soporte;

use DateTimeImmutable;

final class Entrada
{
    private const ID_MAXIMO = 2147483647;
    private const LONGITUD_TEXTO = 80;

    public static function id(mixed $valor): ?int
    {
        if (is_string($valor)) {
            if (preg_match('/^[0-9]+$/', $valor) !== 1) {
                return null;
            }
        } elseif (!is_int($valor)) {
            return null;
        }

        $id = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => self::ID_MAXIMO],
        ]);

        return $id === false ? null : $id;
    }

    public static function texto(mixed $valor, int $maximo = self::LONGITUD_TEXTO): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $texto = trim($valor);

        if ($texto === '' || mb_strlen($texto, 'UTF-8') > $maximo) {
            return null;
        }

        return $texto;
    }

    public static function fecha(mixed $valor): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $valor = trim($valor);
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);

        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            return null;
        }

        return $valor;
    }
}
