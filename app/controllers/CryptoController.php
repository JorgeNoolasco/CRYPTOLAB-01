<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/services/CaesarService.php';
require_once dirname(__DIR__) . '/services/CryptoService.php';
require_once dirname(__DIR__) . '/services/HashService.php';
require_once dirname(__DIR__) . '/services/Sha256Service.php';

final class CryptoController
{
    public static function processar(array $dados, string $tokenEsperado): array
    {
        try {
            $tokenRecebido = self::texto($dados, 'csrf_token', 128, true);
            if ($tokenEsperado === '' || !hash_equals($tokenEsperado, $tokenRecebido)) {
                throw new InvalidArgumentException('Não foi possível validar o formulário. Atualize a página e tente novamente.');
            }

            $operacao = self::texto($dados, 'operacao', 32, true);
            return match ($operacao) {
                'sha256' => self::sha256($dados),
                'escitala' => self::escitala($dados),
                'cesar' => self::cesar($dados),
                'frequencia' => self::frequencia($dados),
                'enigma' => self::enigma($dados),
                'diffie-hellman' => self::diffieHellman($dados),
                'rsa' => self::rsa($dados),
                'aes' => self::aes($dados),
                default => throw new InvalidArgumentException('Escolha um experimento válido.'),
            };
        } catch (InvalidArgumentException $erro) {
            return ['erro' => $erro->getMessage()];
        } catch (Throwable) {
            return ['erro' => 'Não foi possível concluir o experimento. Confira os dados e tente novamente.'];
        }
    }

    public static function exemploHistorico(string $tipo, string $entrada): string
    {
        return match ($tipo) {
            'escitala' => CryptoService::cifrarEscitala($entrada, 4)['cifrado'],
            'cesar' => CaesarService::cifrar($entrada, 3),
            'frequencia' => '≈ ' . CaesarService::estimarDeslocamento($entrada)['texto'],
            'enigma' => CryptoService::cifrarEnigmaDidatico($entrada, 0),
            'diffie-hellman' => 'segredo ' . CryptoService::calcularDiffieHellman(23, 5, 6, 15)['segredoAlice'],
            'rsa' => 'c=' . CryptoService::demonstrarRsa(65, 61, 53, 17)['cifrado'],
            'aes' => 'AES-GCM ' . substr(explode('.', CryptoService::cifrarAesGcm($entrada, 'frase-ficticia-da-linha-do-tempo'))[2], 0, 14) . '…',
            'sha256' => 'SHA-256 ' . substr(Sha256Service::calcular($entrada), 0, 14) . '…',
            default => 'ver demonstração',
        };
    }

    private static function sha256(array $dados): array
    {
        $original = self::texto($dados, 'sha_original', 500);
        $variante = self::texto($dados, 'sha_variante', 500);
        $resultado = HashService::compararSha256($original, $variante);
        return self::resultado('Comparação SHA-256', [
            ['Mensagem original', $resultado['original']],
            ['Mensagem alterada', $resultado['variante']],
            ['Exemplo com salt ' . $resultado['salt'], $resultado['comSalt']],
        ]);
    }

    private static function escitala(array $dados): array
    {
        $resultado = CryptoService::cifrarEscitala(self::texto($dados, 'escitala_texto', 120), self::inteiro($dados, 'escitala_largura', 2, 12));
        return self::resultado('Escítala', [['Texto transposto', $resultado['cifrado']], ['Reconstrução', $resultado['decifrado']]]);
    }

    private static function cesar(array $dados): array
    {
        $texto = self::texto($dados, 'cesar_texto', 500);
        $deslocamento = self::inteiro($dados, 'cesar_deslocamento', 0, 25);
        $cifrado = CaesarService::cifrar($texto, $deslocamento);
        return self::resultado('Cifra de César', [
            ['Cifra com deslocamento ' . $deslocamento, $cifrado],
            ['Decifra com deslocamento ' . $deslocamento, CaesarService::decifrar($cifrado, $deslocamento)],
        ]);
    }

    private static function frequencia(array $dados): array
    {
        $texto = self::texto($dados, 'frequencia_texto', 500);
        $estimativa = CaesarService::estimarDeslocamento($texto);
        $frequencias = [];
        foreach ($estimativa['frequencias'] as $indice => $quantidade) {
            $frequencias[] = ['letra' => chr(65 + $indice), 'quantidade' => $quantidade];
        }
        return self::resultado('Análise de frequência', [
            ['Deslocamento estimado', (string) $estimativa['deslocamento']],
            ['Texto candidato', $estimativa['texto'] === '' ? 'Digite ao menos uma letra.' : $estimativa['texto']],
            ['Observação', $estimativa['confianca']],
        ], $frequencias);
    }

    private static function enigma(array $dados): array
    {
        $texto = self::texto($dados, 'enigma_texto', 500);
        $posicao = self::inteiro($dados, 'enigma_posicao', 0, 25);
        return self::resultado('Modelo didático de rotor', [['Saída', CryptoService::cifrarEnigmaDidatico($texto, $posicao)]]);
    }

    private static function diffieHellman(array $dados): array
    {
        $resultado = CryptoService::calcularDiffieHellman(
            self::inteiro($dados, 'dh_p', 5, 997),
            self::inteiro($dados, 'dh_g', 2, 996),
            self::inteiro($dados, 'dh_a', 1, 999),
            self::inteiro($dados, 'dh_b', 1, 999)
        );
        return self::resultado('Acordo Diffie–Hellman', [
            ['Valor público de Alice', (string) $resultado['publicoAlice']],
            ['Valor público de Bob', (string) $resultado['publicoBob']],
            ['Segredo calculado por Alice', (string) $resultado['segredoAlice']],
            ['Segredo calculado por Bob', (string) $resultado['segredoBob']],
        ]);
    }

    private static function rsa(array $dados): array
    {
        $resultado = CryptoService::demonstrarRsa(
            self::inteiro($dados, 'rsa_mensagem', 0, 994009),
            self::inteiro($dados, 'rsa_p', 2, 997),
            self::inteiro($dados, 'rsa_q', 2, 997),
            self::inteiro($dados, 'rsa_e', 3, 1000000)
        );
        return self::resultado('RSA com números pequenos', [
            ['n', (string) $resultado['n']],
            ['φ(n)', (string) $resultado['phi']],
            ['Expoente público e', (string) $resultado['e']],
            ['Expoente privado didático d', (string) $resultado['d']],
            ['Mensagem cifrada', (string) $resultado['cifrado']],
            ['Mensagem recuperada', (string) $resultado['decifrado']],
        ]);
    }

    private static function aes(array $dados): array
    {
        $sentido = self::texto($dados, 'aes_sentido', 16, true);
        $frase = self::texto($dados, 'aes_frase', 200, true);
        if ($frase === '') {
            throw new InvalidArgumentException('Digite uma frase fictícia para derivar a chave.');
        }

        if ($sentido === 'cifrar') {
            $texto = self::texto($dados, 'aes_texto', 4096);
            $pacote = CryptoService::cifrarAesGcm($texto, $frase);
            return self::resultado('AES-GCM', [['Pacote para decifragem', $pacote]]);
        }
        if ($sentido === 'decifrar') {
            $pacote = self::texto($dados, 'aes_pacote', 7000, true);
            return self::resultado('AES-GCM', [['Mensagem recuperada', CryptoService::decifrarAesGcm($pacote, $frase)]]);
        }
        throw new InvalidArgumentException('Escolha cifrar ou decifrar.');
    }

    private static function texto(array $dados, string $campo, int $maximoBytes, bool $obrigatorio = false): string
    {
        $valor = $dados[$campo] ?? '';
        if (!is_string($valor)) {
            throw new InvalidArgumentException('Confira os campos enviados e tente novamente.');
        }
        if (strlen($valor) > $maximoBytes) {
            throw new InvalidArgumentException('Uma das entradas excede o limite permitido para este experimento.');
        }
        if ($obrigatorio && $valor === '') {
            throw new InvalidArgumentException('Preencha os campos obrigatórios do experimento.');
        }
        return $valor;
    }

    private static function inteiro(array $dados, string $campo, int $minimo, int $maximo): int
    {
        $valor = filter_var($dados[$campo] ?? null, FILTER_VALIDATE_INT);
        if ($valor === false || $valor < $minimo || $valor > $maximo) {
            throw new InvalidArgumentException('Confira os valores numéricos e os limites indicados no formulário.');
        }
        return $valor;
    }

    private static function resultado(string $titulo, array $linhas, array $frequencias = []): array
    {
        return ['titulo' => $titulo, 'linhas' => $linhas, 'frequencias' => $frequencias];
    }
}
