<?php

declare(strict_types=1);

final class CaesarService
{
    private const FREQUENCIAS_PORTUGUES = [14.63, 1.04, 3.88, 4.99, 12.57, 1.02, 1.30, 1.28, 6.18, 0.40, 0.02, 2.78, 4.74, 5.05, 10.73, 2.52, 1.20, 6.53, 7.81, 4.34, 4.63, 1.70, 0.01, 0.21, 0.01, 0.47];

    public static function normalizarTexto(string $texto): string
    {
        $ascii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto) : false;
        return strtoupper($ascii === false ? $texto : $ascii);
    }

    public static function cifrar(string $texto, int $deslocamento): string
    {
        $passo = (($deslocamento % 26) + 26) % 26;
        $resultado = '';

        foreach (str_split($texto) as $caractere) {
            $codigo = ord($caractere);
            if ($codigo >= 65 && $codigo <= 90) {
                $base = 65;
            } elseif ($codigo >= 97 && $codigo <= 122) {
                $base = 97;
            } else {
                $resultado .= $caractere;
                continue;
            }

            $resultado .= chr($base + (($codigo - $base + $passo) % 26));
        }

        return $resultado;
    }

    public static function decifrar(string $textoCifrado, int $deslocamento): string
    {
        return self::cifrar($textoCifrado, -$deslocamento);
    }

    public static function contarFrequencias(string $texto): array
    {
        $contagens = array_fill(0, 26, 0);
        foreach (str_split(self::normalizarTexto($texto)) as $caractere) {
            if ($caractere >= 'A' && $caractere <= 'Z') {
                $contagens[ord($caractere) - 65]++;
            }
        }
        return $contagens;
    }

    public static function estimarDeslocamento(string $textoCifrado): array
    {
        $total = array_sum(self::contarFrequencias($textoCifrado));
        $melhorPontuacao = -INF;
        $melhorDeslocamento = 0;

        for ($deslocamento = 0; $deslocamento < 26; $deslocamento++) {
            $tentativa = self::cifrar($textoCifrado, -$deslocamento);
            $contagens = self::contarFrequencias($tentativa);
            $pontuacao = 0.0;
            foreach ($contagens as $indice => $quantidade) {
                $pontuacao += $quantidade * self::FREQUENCIAS_PORTUGUES[$indice];
            }
            if ($pontuacao > $melhorPontuacao) {
                $melhorPontuacao = $pontuacao;
                $melhorDeslocamento = $deslocamento;
            }
        }

        return [
            'deslocamento' => $melhorDeslocamento,
            'texto' => self::cifrar($textoCifrado, -$melhorDeslocamento),
            'confianca' => $total < 30
                ? 'Amostra curta: a estimativa pode errar.'
                : 'Estimativa aproximada baseada na frequência de letras.',
            'frequencias' => self::contarFrequencias($textoCifrado),
        ];
    }
}
