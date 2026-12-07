<?php

declare(strict_types=1);

require_once __DIR__ . '/Sha256Service.php';

final class HashService
{
    public static function compararSha256(string $original, string $variante): array
    {
        $salt = bin2hex(random_bytes(16));

        return [
            'original' => Sha256Service::calcular($original),
            'variante' => Sha256Service::calcular($variante),
            'salt' => $salt,
            'comSalt' => Sha256Service::calcular($salt . ':' . $original),
        ];
    }
}
