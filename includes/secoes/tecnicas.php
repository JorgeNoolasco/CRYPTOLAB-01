<?php
/*
 * Arquivo: includes/secoes/tecnicas.php
 * Função: mantém a referência principal das técnicas usadas no site.
 * Uso: incluído por index.php na âncora #tecnicas.
 * Data: 2026-12-06.
 */
?>
<!-- ===== SEÇÃO: técnicas ===== -->
<section class="secao-conteudo secao-alternada" id="tecnicas" aria-labelledby="titulo-tecnicas">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Referência das técnicas</p>
            <h2 class="titulo-secao" id="titulo-tecnicas">Técnicas</h2>
            <p class="texto-apoio">As explicações completas ficam aqui. A história apresenta o contexto, e o laboratório permite experimentar com dados fictícios.</p>
        </header>

        <section class="bloco-tecnica mb-4" aria-labelledby="titulo-tecnicas-classicas">
            <h3 class="h4 mb-3" id="titulo-tecnicas-classicas">Clássicas e análise</h3>
            <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col"><article class="card-elevated h-100" id="tecnica-escitala">
                    <h4 class="h5">Escítala</h4>
                    <p>Uma transposição atribuída à Grécia antiga: as letras mudam de posição, mas não de identidade. A atribuição histórica é debatida; a grade do experimento é uma simplificação.</p>
                    <a href="index.php?lab=escitala#laboratorio">Experimentar a transposição</a>
                </article></div>
                <div class="col"><article class="card-elevated h-100" id="tecnica-cesar">
                    <h4 class="h5">Cifra de César</h4>
                    <p>Substitui cada letra por outra com deslocamento fixo. Com chave 3, A vira D. Há apenas 25 deslocamentos não nulos no alfabeto A–Z, por isso testar todos é simples.</p>
                    <a href="index.php?lab=cesar#laboratorio">Experimentar a cifra</a>
                </article></div>
                <div class="col"><article class="card-elevated h-100" id="tecnica-frequencia">
                    <h4 class="h5">Análise de frequência</h4>
                    <p>Compara a frequência dos símbolos cifrados com a frequência de letras de um idioma. Textos curtos e nomes próprios podem confundir a estimativa; o resultado é uma pista, não uma prova.</p>
                    <a href="index.php?lab=frequencia#laboratorio">Experimentar a análise</a>
                </article></div>
                <div class="col"><article class="card-elevated h-100" id="tecnica-enigma">
                    <h4 class="h5">Máquina Enigma</h4>
                    <p>A máquina eletromecânica usava rotores. O modelo do laboratório usa um rotor e um refletor fixos; não reproduz a máquina histórica completa nem seus procedimentos.</p>
                    <a href="index.php?lab=enigma#laboratorio">Experimentar o modelo</a>
                </article></div>
            </div>
        </section>

        <section class="bloco-tecnica mb-4" aria-labelledby="titulo-tecnicas-simetricas">
            <h3 class="h4 mb-3" id="titulo-tecnicas-simetricas">Simétricas</h3>
            <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col"><article class="card-elevated h-100" id="tecnica-des">
                    <h4 class="h5">DES</h4>
                    <p>Padronizado em 1977, cifra blocos com uma chave compartilhada de 56 bits efetivos. Esse tamanho de chave tornou o DES inseguro para proteção atual.</p>
                </article></div>
                <div class="col"><article class="card-elevated h-100" id="tecnica-aes">
                    <h4 class="h5">AES</h4>
                    <p>Publicado pelo NIST em 2001, cifra blocos de 128 bits com chaves de 128, 192 ou 256 bits. O exemplo do laboratório usa AES-GCM, salt e PBKDF2 para derivar a chave de uma frase fictícia.</p>
                    <a href="index.php?lab=aes#laboratorio">Experimentar AES-GCM</a>
                </article></div>
            </div>
        </section>

        <section class="bloco-tecnica mb-4" aria-labelledby="titulo-tecnicas-assimetricas">
            <h3 class="h4 mb-3" id="titulo-tecnicas-assimetricas">Assimétricas e acordo de chaves</h3>
            <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col"><article class="card-elevated h-100" id="tecnica-diffie-hellman">
                    <h4 class="h5">Diffie–Hellman</h4>
                    <p>Permite estabelecer um segredo compartilhado por um canal público. Sozinho, o acordo não autentica quem está do outro lado. Os números usados no experimento são pequenos e podem ser descobertos por busca.</p>
                    <a href="index.php?lab=diffie-hellman#laboratorio">Experimentar o acordo</a>
                </article></div>
                <div class="col"><article class="card-elevated h-100" id="tecnica-rsa">
                    <h4 class="h5">RSA</h4>
                    <p>Usa um par de chaves relacionado a números primos. O exemplo didático calcula com valores pequenos; chaves reais têm 2048 bits ou mais.</p>
                    <a href="index.php?lab=rsa#laboratorio">Experimentar as contas</a>
                </article></div>
            </div>
        </section>

        <section class="bloco-tecnica mb-4" aria-labelledby="titulo-tecnicas-hash">
            <h3 class="h4 mb-3" id="titulo-tecnicas-hash">Hashes</h3>
            <div class="row row-cols-1 row-cols-md-2 g-3">
                <div class="col"><article class="card-elevated h-100" id="tecnica-sha256">
                    <h4 class="h5">SHA-256</h4>
                    <p>Calcula um resumo de tamanho fixo; não foi projetado para ser revertido. SHA-256 simples é rápido e não substitui uma função lenta para armazenar senhas.</p>
                    <a href="index.php?lab=sha256#laboratorio">Experimentar SHA-256</a>
                </article></div>
                <div class="col"><article class="card-elevated h-100" id="tecnica-hash-senha">
                    <h4 class="h5">Hashes de senhas no PHP</h4>
                    <p><code>password_hash()</code> cria hashes com salt; <code>password_verify()</code> compara uma tentativa sem descriptografar o hash. Em sistemas reais, o hash é guardado no servidor, não exibido.</p>
                    <a href="demo-senha.php">Abrir demonstração PHP</a>
                </article></div>
            </div>
        </section>

        <section class="bloco-tecnica" id="tecnica-tls" aria-labelledby="titulo-tls">
            <h3 class="h4 mb-2" id="titulo-tls">3.7 HTTPS e TLS</h3>
            <p class="texto-apoio mb-4">TLS autentica o servidor e protege os dados em trânsito entre navegador e site, conforme a configuração. O cadeado não comprova que o conteúdo do site é confiável.</p>
            <svg class="diagrama-tls" viewBox="0 0 920 240" role="img" aria-labelledby="titulo-diagrama-tls descricao-diagrama-tls">
                <title id="titulo-diagrama-tls">Fluxo simplificado de conexão HTTPS</title>
                <desc id="descricao-diagrama-tls">Navegador e servidor autenticam parâmetros TLS, estabelecem chaves e enviam dados protegidos pelo canal.</desc>
                <rect class="diagrama-tls-caixa" x="24" y="70" width="210" height="100" rx="16"></rect>
                <text class="diagrama-tls-rotulo" x="129" y="125" text-anchor="middle">Navegador</text>
                <rect class="diagrama-tls-caixa" x="686" y="70" width="210" height="100" rx="16"></rect>
                <text class="diagrama-tls-rotulo" x="791" y="125" text-anchor="middle">Servidor HTTPS</text>
                <path class="diagrama-tls-linha" d="M250 94 H668"></path>
                <path class="diagrama-tls-seta" d="M650 84 L670 94 L650 104"></path>
                <path class="diagrama-tls-linha" d="M668 146 H250"></path>
                <path class="diagrama-tls-seta" d="M268 136 L248 146 L268 156"></path>
                <text class="diagrama-tls-nota" x="460" y="77" text-anchor="middle">negociação e autenticação</text>
                <text class="diagrama-tls-nota" x="460" y="174" text-anchor="middle">dados de sessão protegidos por chaves</text>
            </svg>
            <p class="nota-didatica mt-3 mb-0">A criptografia de transporte reduz escuta e alteração no caminho, mas não corrige senhas fracas, falhas de autorização ou código vulnerável no próprio site.</p>
        </section>
    </div>
</section>
<!-- fim: técnicas -->
