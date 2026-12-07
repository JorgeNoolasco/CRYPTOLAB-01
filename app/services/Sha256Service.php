<?php

declare(strict_types=1);

final class Sha256Service
{
    public static function calcular(string $texto): string
    {
        return hash('sha256', $texto);
    }
}
