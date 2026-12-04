<?php
/*
 * Arquivo: includes/perguntas.php
 * Função: guarda as cinco perguntas, alternativas e explicações do quiz.
 * Uso: carregado por includes/secoes/quiz.php para gerar o HTML do questionário.
 * Data: 2026-12-03.
 */

// A ordem desta lista também define a numeração e o gabarito apresentado ao final.
$perguntasCripto = [
    [
        'pergunta' => 'Na Cifra de César com deslocamento +3, como a letra A é transformada?',
        'alternativas' => ['D', 'X', 'A', 'Z'],
        'correta' => 0,
        'explicacao' => 'O alfabeto avança três posições: A → B → C → D.',
    ],
    [
        'pergunta' => 'Qual afirmação descreve corretamente a criptografia simétrica?',
        'alternativas' => ['Usa somente uma chave pública.', 'É o mesmo que codificação Base64.', 'Usa uma chave compartilhada para cifrar e decifrar.', 'Não usa chaves.'],
        'correta' => 2,
        'explicacao' => 'Em um sistema simétrico, as partes precisam compartilhar e proteger a chave usada nas operações.',
    ],
    [
        'pergunta' => 'O que um hash criptográfico faz?',
        'alternativas' => ['Oculta texto que pode sempre ser recuperado com uma chave.', 'Converte qualquer texto em Base64.', 'Comprime arquivos para reduzir seu tamanho.', 'Gera um resumo de tamanho fixo, sem decifrar a entrada.'],
        'correta' => 3,
        'explicacao' => 'Hash é uma transformação de mão única voltada a resumos e verificações; não é cifra reversível.',
    ],
    [
        'pergunta' => 'Qual é a diferença entre Base64, criptografia e hash?',
        'alternativas' => ['Todos são nomes para o mesmo tipo de proteção.', 'Base64 é uma cifra forte e usa senha.', 'Hash é decifrado usando uma chave privada.', 'Base64 é codificação reversível sem segredo; cifra usa chave; hash gera resumo.'],
        'correta' => 3,
        'explicacao' => 'Codificação representa dados, criptografia protege conteúdo com chave e hash calcula um resumo que não foi feito para ser revertido.',
    ],
    [
        'pergunta' => 'Como uma aplicação PHP deve conferir uma senha armazenada com password_hash()?',
        'alternativas' => ['Decifrar o hash para descobrir a senha original.', 'Comparar a senha em texto puro com o banco.', 'Usar Base64 para reverter o salt.', 'Usar password_verify() com a tentativa e o hash salvo.'],
        'correta' => 3,
        'explicacao' => 'password_verify() compara uma tentativa com o hash que já contém as informações necessárias; a senha original não é recuperada.',
    ],
];
