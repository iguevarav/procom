<?php

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    public const MAX_CENTS = 9999999999; // DECIMAL(10, 2).

    public static function cents(string|int|float $amount): int
    {
        $amount = (string) $amount;
        if (! preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $amount)) {
            throw new InvalidArgumentException('Importe inválido: use hasta dos decimales.');
        }
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function decimal(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
