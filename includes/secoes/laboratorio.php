<?php
/*
 * Arquivo: includes/secoes/laboratorio.php
 * Função: reúne oito demonstrações locais e a demonstração PHP de senhas.
 * Uso: incluído por index.php na seção Laboratório da página inicial.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: explorar o laboratório ===== -->
<!-- aria-labelledby dá um nome acessível à seção por meio do título visível. -->
<section class="secao-conteudo secao-alternada" id="laboratorio" aria-labelledby="titulo-laboratorio">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Experimente com dados fictícios</p>
            <h2 class="titulo-secao" id="titulo-laboratorio">Laboratório</h2>
            <p class="texto-apoio">As atividades desta página rodam no seu navegador. Os exemplos clássicos e de números pequenos servem para aprender conceitos, não para proteger dados.</p>
        </header>

        <!-- O hash SHA-256 abre o laboratório e recebe destaque visual. -->
        <article class="card-elevated laboratorio-hash-destaque mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="icone-caixa" aria-hidden="true"><span class="material-symbols-outlined">tag</span></span>
                    <div>
                        <h3 class="h5 mb-1">Hash SHA-256 no navegador</h3>
                        <p class="card-texto mb-0">Altere um caractere e compare os resumos. Um salt aleatório muda a saída de cada demonstração.</p>
                    </div>
                </div>
                <a class="botao-destaque flex-shrink-0" href="#painel-lab-sha256">Abrir demonstração SHA-256</a>
            </div>
        </article>

        <!-- role tablist agrupa os botões que alternam os oito painéis independentes do laboratório. -->
        <div class="laboratorio-interativo" data-laboratorio>
            <div class="laboratorio-abas" role="tablist" aria-label="Demonstrações de criptografia">
                <?php
                // Mantém rótulos e identificadores simples para a navegação acessível dos painéis.
                $abasLaboratorio = [
                    ['id' => 'sha256', 'rotulo' => 'SHA-256'],
                    ['id' => 'escitala', 'rotulo' => 'Escítala'],
                    ['id' => 'cesar', 'rotulo' => 'César'],
                    ['id' => 'frequencia', 'rotulo' => 'Frequência'],
                    ['id' => 'enigma', 'rotulo' => 'Enigma'],
                    ['id' => 'diffie-hellman', 'rotulo' => 'Diffie–Hellman'],
                    ['id' => 'rsa', 'rotulo' => 'RSA'],
                    ['id' => 'aes', 'rotulo' => 'AES-GCM'],
                ];
                foreach ($abasLaboratorio as $indiceAba => $abaLaboratorio):
                ?>
                    <!-- role tab indica que cada botão escolhe o painel com o mesmo identificador. -->
                    <button class="laboratorio-aba" id="aba-lab-<?= htmlspecialchars($abaLaboratorio['id'], ENT_QUOTES, 'UTF-8') ?>"
                        type="button" role="tab" aria-controls="painel-lab-<?= htmlspecialchars($abaLaboratorio['id'], ENT_QUOTES, 'UTF-8') ?>"
                        aria-selected="<?= $indiceAba === 0 ? 'true' : 'false' ?>" tabindex="<?= $indiceAba === 0 ? '0' : '-1' ?>"
                        data-aba-lab><?= htmlspecialchars($abaLaboratorio['rotulo'], ENT_QUOTES, 'UTF-8') ?></button>
                <?php endforeach; ?>
            </div>

            <!-- ===== DEMONSTRAÇÃO: escítala ===== -->
            <!-- role tabpanel associa os controles da cifra ao seletor Escítala. -->
            <section class="laboratorio-painel" id="painel-lab-escitala" role="tabpanel" aria-labelledby="aba-lab-escitala" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-escitala">Escítala</a>: reordene as letras</h3>
                <p class="texto-apoio mb-4">A transposição move a posição das letras. Este modelo de grade é uma simplificação, e a atribuição histórica da escítala como cifra é debatida.</p>
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-lg-7">
                        <label class="form-label" for="entrada-escitala">Mensagem fictícia</label>
                        <input class="form-control" id="entrada-escitala" type="text" value="DEFENDER A CIDADE" maxlength="120">
                    </div>
                    <div class="col-12 col-lg-5">
                        <label class="form-label" for="largura-escitala">Largura da grade: <output id="valor-largura-escitala">4</output></label>
                        <input class="form-range" id="largura-escitala" type="range" min="2" max="12" value="4" data-controle-range data-saida-range="valor-largura-escitala">
                    </div>
                </div>
                <div class="resultado-demo mt-3" id="resultado-escitala" aria-live="polite"><p><strong>Texto transposto:</strong> <code data-cifrado></code></p><p class="mb-0"><strong>Reconstrução:</strong> <code data-decifrado></code></p></div>
            </section>
            <!-- fim: demonstração escítala -->

            <!-- ===== DEMONSTRAÇÃO: cifra de César ===== -->
            <!-- role tabpanel associa os controles da cifra ao seletor César. -->
            <section class="laboratorio-painel" id="painel-lab-cesar" role="tabpanel" aria-labelledby="aba-lab-cesar" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-cesar">Cifra de César</a></h3>
                <p class="texto-apoio mb-4">Escolha um deslocamento entre 0 e 25. A forma clássica trabalha com A–Z; acentos são normalizados e pontuação permanece.</p>
                <label class="form-label" for="entrada-cesar">Texto para cifrar ou decifrar</label>
                <textarea class="form-control" id="entrada-cesar" rows="2" maxlength="500">SEGURANCA</textarea>
                <label class="form-label mt-3" for="chave-cesar">Deslocamento: <output id="valor-chave-cesar">3</output></label>
                <input class="form-range" id="chave-cesar" type="range" min="0" max="25" value="3">
                <div class="resultado-demo mt-3" id="resultado-cesar" aria-live="polite">
                    <p><strong>Cifra:</strong> <code data-cifrado></code></p><p class="mb-0"><strong>Decifra:</strong> <code data-decifrado></code></p>
                </div>
            </section>
            <!-- fim: demonstração César -->

            <!-- ===== DEMONSTRAÇÃO: análise de frequência ===== -->
            <!-- role tabpanel associa o gráfico e a estimativa ao seletor Frequência. -->
            <section class="laboratorio-painel" id="painel-lab-frequencia" role="tabpanel" aria-labelledby="aba-lab-frequencia" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-frequencia">Análise de frequência</a></h3>
                <p class="texto-apoio mb-3">A ferramenta tenta todos os deslocamentos e compara letras com frequências aproximadas do português. O texto sugerido é uma pista, não uma prova.</p>
                <label class="form-label" for="entrada-frequencia">Texto cifrado</label>
                <textarea class="form-control" id="entrada-frequencia" rows="2" maxlength="500">HVWDPRV DSUHQGHQGR FULSWRJUDILD</textarea>
                <div class="grafico-frequencia mt-4" id="grafico-frequencia" role="img" aria-label="Frequência relativa das letras de A a Z"></div>
                <div class="resultado-demo mt-3" id="resultado-frequencia" aria-live="polite">
                    <p><strong>Deslocamento estimado:</strong> <span data-chave-estimada></span></p>
                    <p><strong>Texto candidato:</strong> <code data-texto-estimado></code></p>
                    <p class="mb-0"><span data-aviso-frequencia></span></p>
                </div>
            </section>
            <!-- fim: demonstração análise de frequência -->

            <!-- ===== DEMONSTRAÇÃO: rotor Enigma ===== -->
            <!-- role tabpanel associa os controles do rotor ao seletor Enigma. -->
            <section class="laboratorio-painel" id="painel-lab-enigma" role="tabpanel" aria-labelledby="aba-lab-enigma" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-enigma">Rotor e refletor inspirados na Enigma</a></h3>
                <p class="texto-apoio mb-3">Modelo de um rotor e refletor fixos com avanço por letra. A máquina histórica tinha mais componentes, configurações e procedimentos; esta simulação não é uma reprodução completa.</p>
                <label class="form-label" for="entrada-enigma">Mensagem fictícia</label>
                <textarea class="form-control" id="entrada-enigma" rows="2" maxlength="500">HELLO WORLD</textarea>
                <label class="form-label mt-3" for="posicao-enigma">Posição inicial: A–Z, como número 0–25</label>
                <input class="form-control campo-numero-curto" id="posicao-enigma" type="number" min="0" max="25" value="0">
                <div class="resultado-demo mt-3" aria-live="polite"><strong>Saída:</strong> <code id="resultado-enigma"></code></div>
                <p class="nota-didatica mt-3 mb-0">Com a mesma configuração inicial, a mesma função recupera o texto. Nesta configuração de rotor, uma letra não cifra como ela mesma.</p>
            </section>
            <!-- fim: demonstração Enigma -->

            <!-- ===== DEMONSTRAÇÃO: Diffie–Hellman ===== -->
            <!-- role tabpanel associa os campos de acordo de chave ao seletor Diffie–Hellman. -->
            <section class="laboratorio-painel" id="painel-lab-diffie-hellman" role="tabpanel" aria-labelledby="aba-lab-diffie-hellman" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-diffie-hellman">Acordo Diffie–Hellman</a></h3>
                <p class="texto-apoio mb-3">Alice e Bob publicam valores derivados; cada um combina o valor recebido com seu segredo. Todos os números abaixo são pequenos e podem ser descobertos por busca.</p>
                <div class="row g-3">
                    <div class="col-6 col-lg-3"><label class="form-label" for="dh-p">Módulo p</label><input class="form-control" id="dh-p" type="number" min="5" max="997" value="23"></div>
                    <div class="col-6 col-lg-3"><label class="form-label" for="dh-g">Base g</label><input class="form-control" id="dh-g" type="number" min="2" max="996" value="5"></div>
                    <div class="col-6 col-lg-3"><label class="form-label" for="dh-a">Segredo de Alice</label><input class="form-control" id="dh-a" type="number" min="1" max="999" value="6"></div>
                    <div class="col-6 col-lg-3"><label class="form-label" for="dh-b">Segredo de Bob</label><input class="form-control" id="dh-b" type="number" min="1" max="999" value="15"></div>
                </div>
                <div class="resultado-demo mt-3" id="resultado-diffie-hellman" aria-live="polite"><p class="mb-0" data-resultado-dh></p></div>
                <p class="nota-didatica mt-3 mb-0">O acordo não autentica sozinho quem participa da conversa. Protocolos reais usam parâmetros e procedimentos robustos.</p>
            </section>
            <!-- fim: demonstração Diffie–Hellman -->

            <!-- ===== DEMONSTRAÇÃO: RSA ===== -->
            <!-- role tabpanel associa os cálculos de chave pública ao seletor RSA. -->
            <section class="laboratorio-painel" id="painel-lab-rsa" role="tabpanel" aria-labelledby="aba-lab-rsa" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-rsa">RSA com valores pequenos</a></h3>
                <p class="texto-apoio mb-3">A página calcula n, φ(n), expoente privado e a cifra de um número. Os primos pequenos deixam a aritmética visível, mas não oferecem segurança.</p>
                <div class="row g-3">
                    <div class="col-6 col-lg-3"><label class="form-label" for="rsa-mensagem">Mensagem m</label><input class="form-control" id="rsa-mensagem" type="number" min="0" value="65"></div>
                    <div class="col-6 col-lg-3"><label class="form-label" for="rsa-p">Primo p</label><input class="form-control" id="rsa-p" type="number" min="3" max="997" value="61"></div>
                    <div class="col-6 col-lg-3"><label class="form-label" for="rsa-q">Primo q</label><input class="form-control" id="rsa-q" type="number" min="3" max="997" value="53"></div>
                    <div class="col-6 col-lg-3"><label class="form-label" for="rsa-e">Expoente público e</label><input class="form-control" id="rsa-e" type="number" min="3" value="17"></div>
                </div>
                <div class="resultado-demo mt-3" id="resultado-rsa" aria-live="polite"><p class="mb-0" data-contas-rsa></p></div>
                <p class="aviso-provisorio mt-3 mb-0"><strong>Uso real:</strong> chaves RSA têm 2048 bits ou mais; este exercício usa números minúsculos e não deve proteger mensagens.</p>
            </section>
            <!-- fim: demonstração RSA -->

            <!-- ===== DEMONSTRAÇÃO: AES-GCM ===== -->
            <!-- role tabpanel associa a ferramenta criptográfica nativa ao seletor AES-GCM. -->
            <section class="laboratorio-painel" id="painel-lab-aes" role="tabpanel" aria-labelledby="aba-lab-aes" tabindex="0" data-painel-lab hidden>
                <h3 class="h4"><a href="index.php#tecnica-aes">AES-GCM com chave derivada</a></h3>
                <p class="texto-apoio mb-3">Este exemplo usa Web Crypto, salt aleatório e PBKDF2. A mensagem e a frase são processadas neste navegador; use somente dados fictícios.</p>
                <label class="form-label" for="entrada-aes">Mensagem fictícia</label>
                <textarea class="form-control" id="entrada-aes" rows="2" maxlength="4096">Mensagem de teste do laboratório</textarea>
                <label class="form-label mt-3" for="frase-aes">Frase de demonstração</label>
                <input class="form-control" id="frase-aes" type="password" autocomplete="off" maxlength="200">
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button class="botao-destaque" type="button" id="botao-cifrar-aes">Cifrar localmente</button>
                    <button class="botao-secundario" type="button" id="botao-decifrar-aes">Decifrar e conferir</button>
                </div>
                <label class="form-label mt-3" for="pacote-aes">Pacote Base64: salt . IV . conteúdo cifrado</label>
                <textarea class="form-control" id="pacote-aes" rows="3" spellcheck="false"></textarea>
                <p class="resultado-demo mt-3 mb-0" id="resultado-aes" aria-live="polite">O resultado será exibido aqui.</p>
            </section>
            <!-- fim: demonstração AES-GCM -->

            <!-- ===== DEMONSTRAÇÃO: SHA-256 ===== -->
            <!-- role tabpanel associa hashes e comparação ao seletor SHA-256. -->
            <section class="laboratorio-painel laboratorio-painel-hash is-ativo" id="painel-lab-sha256" role="tabpanel" aria-labelledby="aba-lab-sha256" tabindex="0" data-painel-lab>
                <h3 class="h4"><a href="index.php#tecnica-sha256">SHA-256, efeito avalanche e salt</a></h3>
                <p class="texto-apoio mb-3">Altere um caractere e compare os resumos. Um salt aleatório muda a saída de cada demonstração. SHA-256 simples não substitui o hash lento de senhas.</p>
                <div class="row g-3">
                    <div class="col-12 col-lg-6"><label class="form-label" for="entrada-sha256">Mensagem original</label><input class="form-control" id="entrada-sha256" type="text" value="Criptografia" maxlength="500"></div>
                    <div class="col-12 col-lg-6"><label class="form-label" for="variante-sha256">Mensagem alterada</label><input class="form-control" id="variante-sha256" type="text" value="Criptografia!" maxlength="500"></div>
                </div>
                <button class="botao-destaque mt-3" type="button" id="botao-calcular-sha256">Calcular no navegador</button>
                <div class="resultado-demo mt-3" id="resultado-sha256" aria-live="polite">
                    <p><strong>SHA-256 original:</strong> <code class="valor-hash" data-hash-base>—</code></p>
                    <p><strong>SHA-256 alterado:</strong> <code class="valor-hash" data-hash-variante>—</code></p>
                    <p><strong>Exemplo com salt:</strong> <code class="valor-hash" data-hash-salt>—</code></p>
                    <p class="mb-0" data-estado-sha256>Pressione o botão para calcular.</p>
                </div>
                <p class="nota-didatica mt-3 mb-0">Para senhas reais em PHP, use <code>password_hash()</code> e <code>password_verify()</code>. SHA-256 é rápido e, sozinho, não é adequado para armazenar senhas.</p>
            </section>
            <!-- fim: demonstração SHA-256 -->
        </div>
        <!-- A demonstração PHP de senhas continua disponível como atividade complementar. -->
        <article class="card-elevated mt-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="icone-caixa" aria-hidden="true"><span class="material-symbols-outlined">password</span></span>
                    <div>
                        <h3 class="h5 mb-1"><a href="index.php#tecnica-hash-senha">Hash de senha com PHP</a></h3>
                        <p class="card-texto mb-0">Gere dois hashes com salt aleatório e confira uma tentativa usando <code>password_verify()</code>.</p>
                    </div>
                </div>
                <a class="botao-destaque flex-shrink-0" href="demo-senha.php">Abrir demonstração PHP</a>
            </div>
            <p class="aviso-provisorio mt-3 mb-0">Use apenas uma senha fictícia. Esta atividade não guarda dados, e a senha digitada não é devolvida na página.</p>
        </article>
    </div>
</section>
<!-- fim: explorar o laboratório -->
