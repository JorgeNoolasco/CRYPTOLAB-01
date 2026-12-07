<?php

declare(strict_types=1);

require_once __DIR__ . '/CaesarService.php';

final class CryptoService
{
    public static function cifrarEscitala(string $texto, int $colunas): array
    {
        if ($colunas < 2 || $colunas > 12) {
            throw new InvalidArgumentException('Escolha uma largura entre 2 e 12.');
        }

        $letras = preg_replace('/[^A-Z]/', '', CaesarService::normalizarTexto($texto)) ?? '';
        $cifrado = '';
        for ($coluna = 0; $coluna < $colunas; $coluna++) {
            for ($posicao = $coluna, $tamanho = strlen($letras); $posicao < $tamanho; $posicao += $colunas) {
                $cifrado .= $letras[$posicao];
            }
        }

        return ['cifrado' => $cifrado, 'decifrado' => self::decifrarEscitala($cifrado, $colunas)];
    }

    public static function decifrarEscitala(string $textoCifrado, int $colunas): string
    {
        $letras = preg_replace('/[^A-Z]/', '', CaesarService::normalizarTexto($textoCifrado)) ?? '';
        $tamanho = strlen($letras);
        if ($tamanho === 0) {
            return '';
        }

        $linhas = (int) ceil($tamanho / $colunas);
        $linhasLongas = $tamanho % $colunas;
        $grade = array_fill(0, $linhas, array_fill(0, $colunas, ''));
        $indice = 0;
        for ($coluna = 0; $coluna < $colunas; $coluna++) {
            $altura = $linhas - ($linhasLongas > 0 && $coluna >= $linhasLongas ? 1 : 0);
            for ($linha = 0; $linha < $altura; $linha++) {
                $grade[$linha][$coluna] = $letras[$indice++];
            }
        }

        return implode('', array_map(static fn (array $linha): string => implode('', $linha), $grade));
    }

    public static function cifrarEnigmaDidatico(string $texto, int $posicaoInicial): string
    {
        if ($posicaoInicial < 0 || $posicaoInicial > 25) {
            throw new InvalidArgumentException('Use uma posição inicial entre 0 e 25.');
        }

        $rotor = 'EKMFLGDQVZNTOWYHXUSPAIBRCJ';
        $refletor = 'YRUHQSLDPXNGOKMIEBFZCWVJAT';
        $resultado = '';
        $giro = $posicaoInicial;

        foreach (str_split(CaesarService::normalizarTexto($texto)) as $caractere) {
            if ($caractere < 'A' || $caractere > 'Z') {
                $resultado .= $caractere;
                continue;
            }
            $entrada = (ord($caractere) - 65 + $giro) % 26;
            $ida = ord($rotor[$entrada]) - 65;
            $refletida = ord($refletor[$ida]) - 65;
            $retorno = strpos($rotor, chr(65 + $refletida));
            $saida = (((int) $retorno - $giro) % 26 + 26) % 26;
            $resultado .= chr(65 + $saida);
            $giro = ($giro + 1) % 26;
        }

        return $resultado;
    }

    public static function calcularDiffieHellman(int $primo, int $base, int $segredoAlice, int $segredoBob): array
    {
        if ($primo < 5 || $primo > 997 || !self::ehPrimo($primo)
            || $base < 2 || $base >= $primo
            || $segredoAlice < 1 || $segredoAlice > 999
            || $segredoBob < 1 || $segredoBob > 999) {
            throw new InvalidArgumentException('Use p primo entre 5 e 997; g menor que p; segredos entre 1 e 999.');
        }

        $publicoAlice = self::potenciaModular($base, $segredoAlice, $primo);
        $publicoBob = self::potenciaModular($base, $segredoBob, $primo);
        $segredoCalculadoAlice = self::potenciaModular($publicoBob, $segredoAlice, $primo);
        $segredoCalculadoBob = self::potenciaModular($publicoAlice, $segredoBob, $primo);

        return [
            'publicoAlice' => $publicoAlice,
            'publicoBob' => $publicoBob,
            'segredoAlice' => $segredoCalculadoAlice,
            'segredoBob' => $segredoCalculadoBob,
        ];
    }

    public static function demonstrarRsa(int $mensagem, int $primoP, int $primoQ, int $expoente): array
    {
        if ($primoP > 997 || $primoQ > 997 || !self::ehPrimo($primoP)
            || !self::ehPrimo($primoQ) || $primoP === $primoQ || $expoente < 3) {
            throw new InvalidArgumentException('Use dois primos diferentes entre 2 e 997 e um expoente e maior que 2.');
        }

        $n = $primoP * $primoQ;
        $phi = ($primoP - 1) * ($primoQ - 1);
        if ($expoente >= $phi) {
            throw new InvalidArgumentException('O expoente público e deve ser menor que φ(n).');
        }
        if ($mensagem < 0 || $mensagem >= $n) {
            throw new InvalidArgumentException('A mensagem deve ser um número entre 0 e ' . ($n - 1) . '.');
        }
        if (self::mdc($expoente, $phi) !== 1) {
            throw new InvalidArgumentException('O expoente e precisa ser coprimo com φ(n).');
        }

        $privado = self::inversoModular($expoente, $phi);
        $cifrado = self::potenciaModular($mensagem, $expoente, $n);
        $decifrado = self::potenciaModular($cifrado, $privado, $n);

        return ['n' => $n, 'phi' => $phi, 'e' => $expoente, 'd' => $privado, 'cifrado' => $cifrado, 'decifrado' => $decifrado];
    }

    public static function cifrarAesGcm(string $texto, string $frase): string
    {
        if (!function_exists('openssl_encrypt')) {
            throw new RuntimeException('OpenSSL não está disponível.');
        }

        $salt = random_bytes(16);
        $iv = random_bytes(12);
        $chave = hash_pbkdf2('sha256', $frase, $salt, 310000, 32, true);
        $tag = '';
        $cifrado = openssl_encrypt($texto, 'aes-256-gcm', $chave, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
        if ($cifrado === false || strlen($tag) !== 16) {
            throw new RuntimeException('Não foi possível cifrar a mensagem.');
        }

        return implode('.', [base64_encode($salt), base64_encode($iv), base64_encode($cifrado . $tag)]);
    }

    public static function decifrarAesGcm(string $pacote, string $frase): string
    {
        if (!function_exists('openssl_decrypt')) {
            throw new RuntimeException('OpenSSL não está disponível.');
        }

        $partes = explode('.', $pacote);
        if (count($partes) !== 3) {
            throw new InvalidArgumentException('O pacote deve conter salt, IV e conteúdo separados por pontos.');
        }

        $salt = base64_decode($partes[0], true);
        $iv = base64_decode($partes[1], true);
        $cifradoComTag = base64_decode($partes[2], true);
        if ($salt === false || strlen($salt) !== 16 || $iv === false || strlen($iv) !== 12
            || $cifradoComTag === false || strlen($cifradoComTag) < 16) {
            throw new InvalidArgumentException('O pacote AES-GCM não tem um formato válido.');
        }

        $tag = substr($cifradoComTag, -16);
        $cifrado = substr($cifradoComTag, 0, -16);
        $chave = hash_pbkdf2('sha256', $frase, $salt, 310000, 32, true);
        $texto = openssl_decrypt($cifrado, 'aes-256-gcm', $chave, OPENSSL_RAW_DATA, $iv, $tag);
        if ($texto === false) {
            throw new InvalidArgumentException('Não foi possível confirmar o pacote. Confira a frase e o conteúdo.');
        }

        return $texto;
    }

    private static function ehPrimo(int $valor): bool
    {
        if ($valor < 2) {
            return false;
        }
        for ($divisor = 2; $divisor <= intdiv($valor, $divisor); $divisor++) {
            if ($valor % $divisor === 0) {
                return false;
            }
        }
        return true;
    }

    private static function potenciaModular(int $base, int $expoente, int $modulo): int
    {
        $resultado = 1;
        $fator = $base % $modulo;
        while ($expoente > 0) {
            if ($expoente % 2 === 1) {
                $resultado = ($resultado * $fator) % $modulo;
            }
            $fator = ($fator * $fator) % $modulo;
            $expoente = intdiv($expoente, 2);
        }
        return $resultado;
    }

    private static function mdc(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return abs($a);
    }

    private static function inversoModular(int $valor, int $modulo): int
    {
        $anteriorResto = $modulo;
        $resto = $valor;
        $anteriorCoeficiente = 0;
        $coeficiente = 1;
        while ($resto !== 0) {
            $quociente = intdiv($anteriorResto, $resto);
            [$anteriorResto, $resto] = [$resto, $anteriorResto - $quociente * $resto];
            [$anteriorCoeficiente, $coeficiente] = [$coeficiente, $anteriorCoeficiente - $quociente * $coeficiente];
        }
        return (($anteriorCoeficiente % $modulo) + $modulo) % $modulo;
    }
}
