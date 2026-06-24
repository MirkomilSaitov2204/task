<?php

namespace App\Support;

final class Money
{
    private const SCALE = 2;

    public static function add(string $a, string $b): string
    {
        return bcadd($a, $b, self::SCALE);
    }

    public static function sub(string $a, string $b): string
    {
        return bcsub($a, $b, self::SCALE);
    }

    public static function multiply(string $amount, int $quantity): string
    {
        return bcmul($amount, (string) $quantity, self::SCALE);
    }

    public static function normalize(string $amount): string
    {
        return bcadd($amount, '0', self::SCALE);
    }
}
