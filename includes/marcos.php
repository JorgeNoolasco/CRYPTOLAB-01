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
        'icone' => 'view_column',
        'contexto' => 'A escítala é descrita como uma tira enrolada em um bastão de diâmetro combinado. A mensagem era escrita ao longo do bastão e parecia embaralhada quando a tira era desenrolada.',
        'comoFuncionava' => 'Quem recebia a tira enrolava-a em um bastão compatível e lia as letras alinhadas. É uma transposição: as letras mudam de posição, mas não de identidade.',
        'importancia' => 'O exemplo ajuda a separar transposição de substituição. A atribuição histórica da escítala como cifra espartana é debatida, por isso não deve ser tratada como fato comprovado.',
        'exemploEntrada' => 'DEFENDER',
        'exemploSaida' => '',
        'curiosidade' => 'A largura do bastão funciona como parte da chave. Sem a medida adequada, as colunas não se alinham.',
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
        'icone' => 'history_edu',
        'contexto' => 'O historiador Suetônio descreve uma forma de escrita cifrada associada a Júlio César. A explicação tradicional substitui cada letra pela que fica três posições adiante; este é o deslocamento usado no exemplo didático.',
        'comoFuncionava' => 'Cada letra é substituída por outra que fica algumas posições à frente. A cifra original não oferece segurança moderna: basta experimentar os 25 deslocamentos possíveis.',
        'importancia' => 'É uma forma simples de apresentar texto claro, texto cifrado, chave e a diferença entre uma cifra clássica e a criptografia atual.',
        'exemploEntrada' => 'SEGURANCA',
        'exemploSaida' => '',
        'curiosidade' => 'Com um alfabeto de 26 letras, só existem 25 deslocamentos não nulos; testar todos é um ataque de força bruta pequeno.',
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
        'icone' => 'bar_chart',
        'contexto' => 'O estudioso árabe Al-Kindi descreveu um método para comparar a frequência dos símbolos cifrados com a frequência de letras em uma língua conhecida.',
        'comoFuncionava' => 'O analista contava letras em um texto longo e comparava os símbolos mais comuns com padrões da língua provável. A repetição pode revelar substituições simples.',
        'importancia' => 'A análise mostra que uma cifra pode ser quebrada por padrões do idioma, mesmo sem conhecer sua chave. O volume e o contexto do texto influenciam o resultado.',
        'exemploEntrada' => 'HVWDPRV DSUHQGHQGR FULSWRJUDILD',
        'exemploSaida' => '',
        'curiosidade' => 'A ferramenta deste site experimenta deslocamentos de César e apresenta uma estimativa; textos curtos ou nomes próprios podem confundir a análise.',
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
        'icone' => 'settings',
        'contexto' => 'A Enigma era uma família de máquinas eletromecânicas com rotores. Durante a Segunda Guerra Mundial, equipes em Bletchley Park trabalharam para recuperar mensagens alemãs; o trabalho de Alan Turing contribuiu para o projeto da Bombe.',
        'comoFuncionava' => 'A configuração dos rotores e os procedimentos operacionais mudavam o mapeamento das letras. O movimento dos rotores alterava a substituição a cada tecla.',
        'importancia' => 'A história reúne engenharia, matemática, inteligência e trabalho em equipe. O resultado dependia tanto da máquina quanto de erros e previsibilidade nos procedimentos.',
        'exemploEntrada' => 'HELLO WORLD',
        'exemploSaida' => '',
        'curiosidade' => 'A Enigma não cifra uma letra como ela mesma. A demonstração abaixo usa um rotor e um refletor para explicar a ideia; não reproduz a máquina histórica completa.',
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
        'icone' => 'key',
        'contexto' => 'Whitfield Diffie e Martin Hellman publicaram uma proposta de troca de chaves que permitiu estabelecer um segredo compartilhado por um canal público.',
        'comoFuncionava' => 'Alice e Bob combinam parâmetros públicos e escolhem números privados. Cada um calcula um valor público; ao combinar o valor recebido com seu segredo, ambos chegam ao mesmo resultado.',
        'importancia' => 'O acordo de chaves ajudou a separar distribuição de segredo de criptografia de mensagens. Sozinho, Diffie–Hellman não autentica quem está do outro lado.',
        'exemploEntrada' => 'p=23, g=5; a=6, b=15',
        'exemploSaida' => '',
        'curiosidade' => 'Nesta demonstração os números são pequenos para que a conta seja visível. Parâmetros pequenos não protegem comunicações reais.',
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
        'icone' => 'lock',
        'contexto' => 'O DES foi publicado como padrão federal dos Estados Unidos em 1977. O artigo que apresenta o RSA foi publicado em 1978; o trabalho começou antes da publicação.',
        'comoFuncionava' => 'DES cifra blocos com uma chave compartilhada de 56 bits efetivos. RSA usa um par de chaves relacionado a números primos grandes; esta página calcula apenas um exemplo com valores pequenos.',
        'importancia' => 'Os dois exemplos ajudam a comparar criptografia simétrica e assimétrica. DES é considerado inseguro para proteção atual por causa do tamanho de sua chave.',
        'exemploEntrada' => 'm=65, p=61, q=53, e=17',
        'exemploSaida' => '',
        'curiosidade' => '1977 é a data do padrão DES; o artigo original que apresenta RSA foi publicado em 1978.',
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
        'icone' => 'enhanced_encryption',
        'contexto' => 'O NIST publicou o AES como padrão em 2001. O padrão define chaves de 128, 192 ou 256 bits e cifra blocos de 128 bits.',
        'comoFuncionava' => 'AES usa uma chave secreta compartilhada. A demonstração web usa AES-GCM, um modo autenticado disponível na API Web Crypto, e deriva uma chave de uma frase com PBKDF2.',
        'importancia' => 'Criptografia autenticada pode proteger confidencialidade e detectar alterações. A proteção real também depende da gestão de chaves, dos parâmetros e do protocolo.',
        'exemploEntrada' => 'Mensagem local de exemplo',
        'exemploSaida' => '',
        'curiosidade' => 'Os bytes do salt, do vetor de inicialização e do conteúdo cifrado ficam juntos em Base64 para permitir a tentativa de decifrar neste navegador.',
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
        'icone' => 'public',
        'contexto' => 'Navegadores e servidores usam TLS para proteger conexões HTTPS. Alguns aplicativos também oferecem criptografia ponta a ponta, em que as chaves ficam nos dispositivos participantes. Senhas devem ser tratadas com funções próprias de derivação, como password_hash() no PHP.',
        'comoFuncionava' => 'TLS autentica o servidor e negocia chaves para proteger os dados em trânsito. Na criptografia ponta a ponta, o conteúdo é cifrado e decifrado nos dispositivos finais. Hashes de senha usam salt e custo computacional para dificultar tentativas offline; não são criptografia reversível.',
        'importancia' => 'Uma conexão segura não corrige uma aplicação vulnerável nem impede todo tipo de ataque. O conjunto inclui atualizações, validação, controle de acesso e práticas de desenvolvimento seguro.',
        'exemploEntrada' => 'texto didático para SHA-256',
        'exemploSaida' => '',
        'curiosidade' => 'O resumo SHA-256 desta página serve apenas para demonstrar uma função de hash. Para senhas reais, use password_hash() e password_verify() no servidor.',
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
