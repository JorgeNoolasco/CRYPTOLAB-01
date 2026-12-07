<?php
/*
 * Arquivo: includes/secoes/laboratorio.php
 * Função: reúne experimentos criptográficos processados em PHP.
 * Uso: incluído por index.php na seção Laboratório da página inicial.
 * Data: 2026-12-06.
 */

$escaparLaboratorio = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
$pacoteAesAtual = $valorFormulario('aes_pacote');
if ($operacaoEnviada === 'aes' && $valorFormulario('aes_sentido') === 'cifrar'
    && isset($resultadoLaboratorio['linhas'][0][1])) {
    $pacoteAesAtual = (string) $resultadoLaboratorio['linhas'][0][1];
}
?>
<!-- ===== SEÇÃO: laboratório ===== -->
<section class="secao-conteudo secao-alternada" id="laboratorio" aria-labelledby="titulo-laboratorio">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Experimente com dados fictícios</p>
            <h2 class="titulo-secao" id="titulo-laboratorio">Laboratório</h2>
            <p class="texto-apoio">Os formulários enviam as entradas por POST e o PHP processa cada experimento. Cifras clássicas e exemplos numéricos servem para aprender conceitos, não para proteger dados.</p>
        </header>

        <article class="card-elevated laboratorio-hash-destaque mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="icone-caixa" aria-hidden="true"><span class="material-symbols-outlined">tag</span></span>
                    <div>
                        <h3 class="h5 mb-1"><a href="index.php#tecnica-sha256">Hash SHA-256</a></h3>
                        <p class="card-texto mb-0">Compare dois resumos e veja o efeito de um salt aleatório nesta demonstração.</p>
                    </div>
                </div>
                <a class="botao-destaque flex-shrink-0" href="#painel-lab-sha256">Abrir demonstração SHA-256</a>
            </div>
        </article>

        <div class="laboratorio-interativo" data-laboratorio>
            <div class="laboratorio-abas" role="tablist" aria-label="Demonstrações de criptografia">
                <?php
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
                foreach ($abasLaboratorio as $abaLaboratorio):
                    $abaAtiva = $laboratorioAtivo === $abaLaboratorio['id'];
                ?>
                    <button class="laboratorio-aba" id="aba-lab-<?= $escaparLaboratorio($abaLaboratorio['id']) ?>"
                        type="button" role="tab" aria-controls="painel-lab-<?= $escaparLaboratorio($abaLaboratorio['id']) ?>"
                        aria-selected="<?= $abaAtiva ? 'true' : 'false' ?>" tabindex="<?= $abaAtiva ? '0' : '-1' ?>"
                        data-aba-lab><?= $escaparLaboratorio($abaLaboratorio['rotulo']) ?></button>
                <?php endforeach; ?>
            </div>

            <section class="laboratorio-painel laboratorio-painel-hash <?= $laboratorioAtivo === 'sha256' ? 'is-ativo' : '' ?>" id="painel-lab-sha256" role="tabpanel" aria-labelledby="aba-lab-sha256" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'sha256' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="sha256">
                    <h3 class="h4"><a href="index.php#tecnica-sha256">SHA-256</a>, efeito avalanche e salt</h3>
                    <p class="texto-apoio mb-3">Compare duas mensagens. SHA-256 simples não substitui o hash lento de senhas.</p>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6"><label class="form-label" for="entrada-sha256">Mensagem original</label><input class="form-control" id="entrada-sha256" name="sha_original" type="text" value="<?= $escaparLaboratorio($valorFormulario('sha_original', 'Criptografia')) ?>" maxlength="500"></div>
                        <div class="col-12 col-lg-6"><label class="form-label" for="variante-sha256">Mensagem alterada</label><input class="form-control" id="variante-sha256" name="sha_variante" type="text" value="<?= $escaparLaboratorio($valorFormulario('sha_variante', 'Criptografia!')) ?>" maxlength="500"></div>
                    </div>
                    <button class="botao-destaque mt-3" type="submit">Calcular no servidor</button>
                </form>
                <p class="nota-didatica mt-3 mb-0">Para senhas reais em PHP, use <code>password_hash()</code> e <code>password_verify()</code>.</p>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'escitala' ? 'is-ativo' : '' ?>" id="painel-lab-escitala" role="tabpanel" aria-labelledby="aba-lab-escitala" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'escitala' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="escitala">
                    <h3 class="h4"><a href="index.php#tecnica-escitala">Escítala</a></h3>
                    <p class="texto-apoio mb-4">Experimente a transposição com uma mensagem fictícia.</p>
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-lg-7"><label class="form-label" for="entrada-escitala">Mensagem fictícia</label><input class="form-control" id="entrada-escitala" name="escitala_texto" type="text" value="<?= $escaparLaboratorio($valorFormulario('escitala_texto', 'DEFENDER A CIDADE')) ?>" maxlength="120"></div>
                        <div class="col-12 col-lg-5"><label class="form-label" for="largura-escitala">Largura da grade</label><input class="form-control" id="largura-escitala" name="escitala_largura" type="number" min="2" max="12" value="<?= $escaparLaboratorio($valorFormulario('escitala_largura', '4')) ?>"></div>
                    </div>
                    <button class="botao-destaque mt-3" type="submit">Transpor letras</button>
                </form>
                <p class="nota-didatica mt-3 mb-0">A atribuição histórica da escítala como cifra é debatida; esta grade é uma simplificação.</p>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'cesar' ? 'is-ativo' : '' ?>" id="painel-lab-cesar" role="tabpanel" aria-labelledby="aba-lab-cesar" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'cesar' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="cesar">
                    <h3 class="h4"><a href="index.php#tecnica-cesar">Cifra de César</a></h3>
                    <label class="form-label" for="entrada-cesar">Texto para cifrar ou decifrar</label>
                    <textarea class="form-control" id="entrada-cesar" name="cesar_texto" rows="2" maxlength="500"><?= $escaparLaboratorio($valorFormulario('cesar_texto', 'SEGURANCA')) ?></textarea>
                    <label class="form-label mt-3" for="chave-cesar">Deslocamento (0–25)</label>
                    <input class="form-control campo-numero-curto" id="chave-cesar" name="cesar_deslocamento" type="number" min="0" max="25" value="<?= $escaparLaboratorio($valorFormulario('cesar_deslocamento', '3')) ?>">
                    <button class="botao-destaque mt-3" type="submit">Calcular cifra e decifra</button>
                </form>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'frequencia' ? 'is-ativo' : '' ?>" id="painel-lab-frequencia" role="tabpanel" aria-labelledby="aba-lab-frequencia" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'frequencia' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="frequencia">
                    <h3 class="h4"><a href="index.php#tecnica-frequencia">Análise de frequência</a></h3>
                    <p class="texto-apoio mb-3">Compare as letras de um exemplo cifrado e veja a estimativa do deslocamento.</p>
                    <label class="form-label" for="entrada-frequencia">Texto cifrado</label>
                    <textarea class="form-control" id="entrada-frequencia" name="frequencia_texto" rows="2" maxlength="500"><?= $escaparLaboratorio($valorFormulario('frequencia_texto', 'HVWDPRV DSUHQGHQGR FULSWRJUDILD')) ?></textarea>
                    <button class="botao-destaque mt-3" type="submit">Analisar frequência</button>
                </form>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'enigma' ? 'is-ativo' : '' ?>" id="painel-lab-enigma" role="tabpanel" aria-labelledby="aba-lab-enigma" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'enigma' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="enigma">
                    <h3 class="h4"><a href="index.php#tecnica-enigma">Modelo de rotor inspirado na Enigma</a></h3>
                    <label class="form-label" for="entrada-enigma">Mensagem fictícia</label>
                    <textarea class="form-control" id="entrada-enigma" name="enigma_texto" rows="2" maxlength="500"><?= $escaparLaboratorio($valorFormulario('enigma_texto', 'HELLO WORLD')) ?></textarea>
                    <label class="form-label mt-3" for="posicao-enigma">Posição inicial (0–25)</label>
                    <input class="form-control campo-numero-curto" id="posicao-enigma" name="enigma_posicao" type="number" min="0" max="25" value="<?= $escaparLaboratorio($valorFormulario('enigma_posicao', '0')) ?>">
                    <button class="botao-destaque mt-3" type="submit">Calcular saída</button>
                    <p class="nota-didatica mt-3 mb-0">A simulação usa apenas um rotor e um refletor fixos.</p>
                </form>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'diffie-hellman' ? 'is-ativo' : '' ?>" id="painel-lab-diffie-hellman" role="tabpanel" aria-labelledby="aba-lab-diffie-hellman" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'diffie-hellman' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="diffie-hellman">
                    <h3 class="h4"><a href="index.php#tecnica-diffie-hellman">Acordo Diffie–Hellman</a></h3>
                    <p class="texto-apoio mb-3">Observe os valores públicos e compare o segredo calculado por cada participante.</p>
                    <div class="row g-3">
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-p">Módulo p</label><input class="form-control" id="dh-p" name="dh_p" type="number" min="5" max="997" value="<?= $escaparLaboratorio($valorFormulario('dh_p', '23')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-g">Base g</label><input class="form-control" id="dh-g" name="dh_g" type="number" min="2" max="996" value="<?= $escaparLaboratorio($valorFormulario('dh_g', '5')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-a">Segredo de Alice</label><input class="form-control" id="dh-a" name="dh_a" type="number" min="1" max="999" value="<?= $escaparLaboratorio($valorFormulario('dh_a', '6')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-b">Segredo de Bob</label><input class="form-control" id="dh-b" name="dh_b" type="number" min="1" max="999" value="<?= $escaparLaboratorio($valorFormulario('dh_b', '15')) ?>"></div>
                    </div>
                    <button class="botao-destaque mt-3" type="submit">Calcular acordo</button>
                    <p class="nota-didatica mt-3 mb-0">O acordo não autentica sozinho quem participa da conversa; os parâmetros deste exercício são pequenos.</p>
                </form>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'rsa' ? 'is-ativo' : '' ?>" id="painel-lab-rsa" role="tabpanel" aria-labelledby="aba-lab-rsa" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'rsa' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="rsa">
                    <h3 class="h4"><a href="index.php#tecnica-rsa">RSA com valores pequenos</a></h3>
                    <p class="texto-apoio mb-3">Acompanhe as contas de chave, cifra e recuperação de uma mensagem numérica.</p>
                    <div class="row g-3">
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-mensagem">Mensagem m</label><input class="form-control" id="rsa-mensagem" name="rsa_mensagem" type="number" min="0" value="<?= $escaparLaboratorio($valorFormulario('rsa_mensagem', '65')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-p">Primo p</label><input class="form-control" id="rsa-p" name="rsa_p" type="number" min="2" max="997" value="<?= $escaparLaboratorio($valorFormulario('rsa_p', '61')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-q">Primo q</label><input class="form-control" id="rsa-q" name="rsa_q" type="number" min="2" max="997" value="<?= $escaparLaboratorio($valorFormulario('rsa_q', '53')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-e">Expoente público e</label><input class="form-control" id="rsa-e" name="rsa_e" type="number" min="3" value="<?= $escaparLaboratorio($valorFormulario('rsa_e', '17')) ?>"></div>
                    </div>
                    <button class="botao-destaque mt-3" type="submit">Calcular RSA didático</button>
                    <p class="aviso-provisorio mt-3 mb-0"><strong>Uso real:</strong> chaves RSA têm 2048 bits ou mais; este exercício usa números minúsculos e não deve proteger mensagens.</p>
                </form>
            </section>

            <section class="laboratorio-painel <?= $laboratorioAtivo === 'aes' ? 'is-ativo' : '' ?>" id="painel-lab-aes" role="tabpanel" aria-labelledby="aba-lab-aes" tabindex="0" data-painel-lab <?= $laboratorioAtivo === 'aes' ? '' : 'hidden' ?>>
                <form method="post" action="index.php#resultado-laboratorio">
                    <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                    <input type="hidden" name="operacao" value="aes">
                    <h3 class="h4"><a href="index.php#tecnica-aes">AES-GCM com chave derivada</a></h3>
                    <p class="texto-apoio mb-3">Cifre uma mensagem fictícia com uma frase de demonstração e tente recuperar o texto com o mesmo pacote.</p>
                    <label class="form-label" for="entrada-aes">Mensagem fictícia</label>
                    <textarea class="form-control" id="entrada-aes" name="aes_texto" rows="2" maxlength="4096"><?= $escaparLaboratorio($valorFormulario('aes_texto', 'Mensagem de teste do laboratório')) ?></textarea>
                    <label class="form-label mt-3" for="frase-aes">Frase de demonstração</label>
                    <input class="form-control" id="frase-aes" name="aes_frase" type="password" autocomplete="off" maxlength="200" required>
                    <label class="form-label mt-3" for="pacote-aes">Pacote Base64: salt . IV . conteúdo cifrado</label>
                    <textarea class="form-control" id="pacote-aes" name="aes_pacote" rows="3" spellcheck="false" maxlength="7000"><?= $escaparLaboratorio($pacoteAesAtual) ?></textarea>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button class="botao-destaque" type="submit" name="aes_sentido" value="cifrar">Cifrar</button>
                        <button class="botao-secundario" type="submit" name="aes_sentido" value="decifrar">Decifrar e conferir</button>
                    </div>
                    <p class="nota-didatica mt-3 mb-0">Use a mesma frase e o pacote completo para decifrar. Nenhum segredo é salvo na sessão.</p>
                </form>
            </section>
        </div>

        <div class="resultado-laboratorio mt-4" id="resultado-laboratorio" tabindex="-1" aria-live="polite">
            <?php if ($erroLaboratorio !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= $escaparLaboratorio($erroLaboratorio) ?></div>
            <?php elseif (is_array($resultadoLaboratorio)): ?>
                <div class="resultado-demo">
                    <h3 class="h5"><?= $escaparLaboratorio($resultadoLaboratorio['titulo']) ?></h3>
                    <?php foreach ($resultadoLaboratorio['linhas'] as [$rotuloResultado, $valorResultado]): ?>
                        <p><strong><?= $escaparLaboratorio($rotuloResultado) ?>:</strong> <code class="valor-hash"><?= $escaparLaboratorio((string) $valorResultado) ?></code></p>
                    <?php endforeach; ?>
                    <?php if (!empty($resultadoLaboratorio['frequencias'])): ?>
                        <?php $maiorFrequencia = max(1, ...array_column($resultadoLaboratorio['frequencias'], 'quantidade')); ?>
                        <div class="grafico-frequencia mt-4" role="img" aria-label="Frequência relativa das letras de A a Z">
                            <?php foreach ($resultadoLaboratorio['frequencias'] as $frequencia): ?>
                                <?php $alturaBarra = max(3, (int) round(($frequencia['quantidade'] / $maiorFrequencia) * 100)); ?>
                                <span class="barra-frequencia" style="--altura-barra: <?= $alturaBarra ?>%" aria-label="<?= $escaparLaboratorio($frequencia['letra'] . ': ' . (string) $frequencia['quantidade']) ?>"></span>
                            <?php endforeach; ?>
                        </div>
                        <ol class="visually-hidden" aria-label="Contagem de cada letra">
                            <?php foreach ($resultadoLaboratorio['frequencias'] as $frequencia): ?>
                                <li><?= $escaparLaboratorio($frequencia['letra'] . ': ' . (string) $frequencia['quantidade']) ?></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <article class="card-elevated mt-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="icone-caixa" aria-hidden="true"><span class="material-symbols-outlined">password</span></span>
                    <div>
                        <h3 class="h5 mb-1"><a href="index.php#tecnica-hash-senha">Hash de senha com PHP</a></h3>
                        <p class="card-texto mb-0">Gere hashes de exemplo e confira uma tentativa com <code>password_verify()</code>.</p>
                    </div>
                </div>
                <a class="botao-destaque flex-shrink-0" href="demo-senha.php">Abrir demonstração PHP</a>
            </div>
            <p class="aviso-provisorio mt-3 mb-0">Use apenas uma senha fictícia. A senha digitada não será armazenada nem devolvida.</p>
        </article>
    </div>
</section>
<!-- fim: laboratório -->
