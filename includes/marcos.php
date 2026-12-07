<?php
/*
 * Arquivo: includes/marcos.php
 * Função: centraliza os oito marcos históricos e suas fontes consultadas.
 * Uso: carregado por historia.php; a mesma lista cria navegação e painéis.
 * Data: 2026-12-03.
 */

// Cada marco mantém texto, exemplo e referências em um único lugar para evitar cópias divergentes.
$marcosHistoricos = [
    // CONFERIR: a atribuição da escítala como cifra é discutida na literatura histórica; o texto do marco usa formulação cautelosa.
    [
        'id' => 'escitala',
        'periodo' => 'Antiguidade',
        'titulo' => 'A escítala espartana',
        'subtitulo' => 'Uma transposição atribuída à Grécia antiga',
        'tecnicasRelacionadas' => [['id' => 'tecnica-escitala', 'rotulo' => 'Escítala']],
        'icone' => 'view_column',
        'contexto' => 'A escítala é descrita como uma tira enrolada em um bastão de diâmetro combinado. A mensagem era escrita ao longo do bastão e parecia embaralhada quando a tira era desenrolada.',
        'exemploEntrada' => 'DEFENDER',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'Spartan Scytale — Museum of Antiquities', 'instituicao' => 'University of New England', 'url' => 'https://www.une.edu.au/info-for/visitors/museums/museum-of-antiquities/codebreaker-challenge/spartan-scytale'],
            ['titulo' => 'Myths and Histories of the Spartan Scytale', 'instituicao' => 'University of Bristol', 'url' => 'https://research-information.bris.ac.uk/en/studentTheses/myths-and-histories-of-the-spartan-scytale/'],
        ],
        'tipoDemo' => 'escitala',
    ],
    [
        'id' => 'cesar',
        'periodo' => 'Século I a.C.',
        'titulo' => 'Cifra de César',
        'subtitulo' => 'Substituição por deslocamento fixo',
        'tecnicasRelacionadas' => [['id' => 'tecnica-cesar', 'rotulo' => 'Cifra de César']],
        'icone' => 'history_edu',
        'contexto' => 'O historiador Suetônio descreve uma forma de escrita cifrada associada a Júlio César. A explicação tradicional substitui cada letra pela que fica três posições adiante; este é o deslocamento usado no exemplo didático.',
        'exemploEntrada' => 'SEGURANCA',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'The Life of Julius Caesar, 56.6', 'instituicao' => 'Suetônio (texto antigo; tradução J. C. Rolfe)', 'url' => 'https://lexundria.com/suet_jul/56.6/r'],
        ],
        'tipoDemo' => 'cesar',
    ],
    [
        'id' => 'al-kindi',
        'periodo' => 'Século IX',
        'titulo' => 'Análise de frequência',
        'subtitulo' => 'Al-Kindi e a criptoanálise sistemática',
        'tecnicasRelacionadas' => [['id' => 'tecnica-frequencia', 'rotulo' => 'Análise de frequência']],
        'icone' => 'bar_chart',
        'contexto' => 'No século IX, o estudioso árabe Al-Kindi registrou uma contribuição importante para o desenvolvimento da criptoanálise sistemática.',
        'exemploEntrada' => 'HVWDPRV DSUHQGHQGR FULSWRJUDILD',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'Al-Kindi and frequency analysis', 'instituicao' => 'Islam Museum', 'url' => 'https://www.islam.museum/en/invention/kindi-frequency-analysis/'],
        ],
        'tipoDemo' => 'frequencia',
    ],
    [
        'id' => 'enigma',
        'periodo' => 'Década de 1920–1945',
        'titulo' => 'Máquina Enigma',
        'subtitulo' => 'Rotores, procedimentos e criptoanálise',
        'tecnicasRelacionadas' => [['id' => 'tecnica-enigma', 'rotulo' => 'Máquina Enigma']],
        'icone' => 'settings',
        'contexto' => 'A Enigma era uma família de máquinas eletromecânicas com rotores. Durante a Segunda Guerra Mundial, equipes em Bletchley Park trabalharam para recuperar mensagens alemãs; o trabalho de Alan Turing contribuiu para o projeto da Bombe.',
        'impactoHistorico' => 'A história reúne engenharia, matemática, inteligência e trabalho em equipe.',
        'exemploEntrada' => 'HELLO WORLD',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'Alan Turing', 'instituicao' => 'GCHQ', 'url' => 'https://www.gchq.gov.uk/information/alan-turing'],
            ['titulo' => 'The Bombe', 'instituicao' => 'The National Museum of Computing', 'url' => 'https://www.tnmoc.org/bombe'],
        ],
        'tipoDemo' => 'enigma',
    ],
    [
        'id' => 'diffie-hellman',
        'periodo' => '1976',
        'titulo' => 'Acordo Diffie–Hellman',
        'subtitulo' => 'Uma chave compartilhada sem enviá-la diretamente',
        'tecnicasRelacionadas' => [['id' => 'tecnica-diffie-hellman', 'rotulo' => 'Diffie–Hellman']],
        'icone' => 'key',
        'contexto' => 'Whitfield Diffie e Martin Hellman publicaram uma proposta de troca de chaves que permitiu estabelecer um segredo compartilhado por um canal público.',
        'exemploEntrada' => 'p=23, g=5; a=6, b=15',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'New Directions in Cryptography (1976)', 'instituicao' => 'IEEE Transactions on Information Theory', 'url' => 'https://doi.org/10.1109/TIT.1976.1055638'],
            ['titulo' => 'Registro bibliográfico do artigo', 'instituicao' => 'DBLP', 'url' => 'https://dblp.org/rec/journals/tit/DiffieH76.html'],
        ],
        'tipoDemo' => 'diffie-hellman',
    ],
    // CONFERIR: DES foi padronizado em 1977 e o artigo de RSA foi publicado em 1978; preservar ambas as datas e revisar a narrativa didática.
    [
        'id' => 'rsa-des',
        'periodo' => '1977–1978',
        'titulo' => 'DES e RSA',
        'subtitulo' => 'Padrões simétricos e criptografia de chave pública',
        'tecnicasRelacionadas' => [
            ['id' => 'tecnica-des', 'rotulo' => 'DES'],
            ['id' => 'tecnica-rsa', 'rotulo' => 'RSA'],
        ],
        'icone' => 'lock',
        'contexto' => 'O DES foi publicado como padrão federal dos Estados Unidos em 1977. O artigo que apresenta o RSA foi publicado em 1978; o trabalho começou antes da publicação.',
        'exemploEntrada' => 'm=65, p=61, q=53, e=17',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'Data Encryption Standard (FIPS 46)', 'instituicao' => 'NIST', 'url' => 'https://csrc.nist.gov/pubs/fips/46/final'],
            ['titulo' => 'A Method for Obtaining Digital Signatures and Public-Key Cryptosystems', 'instituicao' => 'ACM Digital Library', 'url' => 'https://doi.org/10.1145/359340.359342'],
        ],
        'tipoDemo' => 'rsa',
    ],
    [
        'id' => 'aes',
        'periodo' => '2001',
        'titulo' => 'AES',
        'subtitulo' => 'Padrão moderno de criptografia simétrica',
        'tecnicasRelacionadas' => [['id' => 'tecnica-aes', 'rotulo' => 'AES']],
        'icone' => 'enhanced_encryption',
        'contexto' => 'O NIST publicou o AES como padrão em 2001. O padrão define chaves de 128, 192 ou 256 bits e cifra blocos de 128 bits.',
        'exemploEntrada' => 'Mensagem local de exemplo',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'Advanced Encryption Standard (FIPS 197)', 'instituicao' => 'NIST', 'url' => 'https://csrc.nist.gov/pubs/fips/197/final'],
            ['titulo' => 'SubtleCrypto.encrypt()', 'instituicao' => 'MDN Web Docs', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/SubtleCrypto/encrypt'],
        ],
        'tipoDemo' => 'aes',
    ],
    [
        'id' => 'web-atual',
        'periodo' => 'Atualidade',
        'titulo' => 'HTTPS, TLS e proteção de senhas',
        'subtitulo' => 'Criptografia aplicada a serviços web',
        'tecnicasRelacionadas' => [
            ['id' => 'tecnica-tls', 'rotulo' => '3.7 HTTPS e TLS'],
            ['id' => 'tecnica-sha256', 'rotulo' => 'SHA-256'],
            ['id' => 'tecnica-hash-senha', 'rotulo' => 'Hashes de senhas'],
        ],
        'icone' => 'public',
        'contexto' => 'Na atualidade, navegadores e servidores usam TLS para proteger conexões HTTPS. O uso de HTTPS passou a fazer parte da proteção cotidiana de serviços web.',
        'exemploEntrada' => 'texto didático para SHA-256',
        'exemploSaida' => '',
        'fontes' => [
            ['titulo' => 'TLS 1.3 — RFC 9846', 'instituicao' => 'RFC Editor', 'url' => 'https://www.rfc-editor.org/info/rfc9846/'],
            ['titulo' => 'password_hash()', 'instituicao' => 'PHP Manual', 'url' => 'https://www.php.net/manual/pt_BR/function.password-hash.php'],
            ['titulo' => 'password_verify()', 'instituicao' => 'PHP Manual', 'url' => 'https://www.php.net/manual/pt_BR/function.password-verify.php'],
        ],
        'tipoDemo' => 'sha256',
    ],
];

// Registra a data de consulta em cada fonte para a documentação da atividade.
foreach ($marcosHistoricos as &$marcoHistorico) {
    foreach ($marcoHistorico['fontes'] as &$fonteHistorica) {
        $fonteHistorica['dataAcesso'] = '2026-12-03';
    }
    unset($fonteHistorica);
}
unset($marcoHistorico);
