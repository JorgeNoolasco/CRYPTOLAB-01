<?php

declare(strict_types=1);

final class PasswordService
{
    public static function gerarDoisHashes(string $senha): array
    {
        return [
            password_hash($senha, PASSWORD_DEFAULT),
            password_hash($senha, PASSWORD_DEFAULT),
        ];
    }

    public static function verificarContraAmbos(string $senha, string $primeiroHash, string $segundoHash): array
    {
        return [
            password_verify($senha, $primeiroHash),
            password_verify($senha, $segundoHash),
        ];
    }
}
