<?php
/*
 * Arquivo: includes/secoes/laboratorio.php
 * Função: apresenta os oito experimentos com navegação e processamento no servidor.
 * Uso: incluído por index.php na seção Laboratório, antes do rodapé.
 * Data: 2026-12-06.
 */

$escaparLaboratorio = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
$gruposLaboratorio = [
    'Hash' => [['id' => 'sha256', 'rotulo' => 'SHA-256']],
    'Cifras clássicas' => [
        ['id' => 'escitala', 'rotulo' => 'Escítala'],
        ['id' => 'cesar', 'rotulo' => 'César'],
        ['id' => 'frequencia', 'rotulo' => 'Frequência'],
        ['id' => 'enigma', 'rotulo' => 'Enigma'],
    ],
    'Chaves e criptografia moderna' => [
        ['id' => 'diffie-hellman', 'rotulo' => 'Diffie-Hellman'],
        ['id' => 'rsa', 'rotulo' => 'RSA'],
        ['id' => 'aes', 'rotulo' => 'AES-GCM'],
    ],
];
$experimentosLaboratorio = [
    'sha256' => [
        'titulo' => 'SHA-256, efeito avalanche e salt', 'tecnica' => 'tecnica-sha256', 'nomeTecnica' => 'SHA-256',
        'oQueVaiVer' => 'Compare os resumos de duas mensagens e um exemplo com salt aleatório.',
        'oQueAconteceu' => 'SHA-256 gera um resumo de tamanho fixo. Uma pequena mudança na mensagem muda o resumo; SHA-256 simples não substitui o hash lento de senhas.',
        'acao' => 'Gerar comparação',
    ],
    'escitala' => [
        'titulo' => 'Escítala', 'tecnica' => 'tecnica-escitala', 'nomeTecnica' => 'Escítala',
        'oQueVaiVer' => 'Reorganize uma mensagem fictícia usando uma grade de largura escolhida.',
        'oQueAconteceu' => 'A transposição muda a posição das letras sem substituir os próprios símbolos. Esta grade é uma simplificação didática.',
        'acao' => 'Transpor letras',
    ],
    'cesar' => [
        'titulo' => 'Cifra de César', 'tecnica' => 'tecnica-cesar', 'nomeTecnica' => 'Cifra de César',
        'oQueVaiVer' => 'Compare a cifra e a recuperação do texto usando um deslocamento.',
        'oQueAconteceu' => 'Cada letra é deslocada pelo mesmo número de posições. A regra simples permite recuperar o texto quando o deslocamento é conhecido.',
        'acao' => 'Cifrar e decifrar',
    ],
    'frequencia' => [
        'titulo' => 'Análise de frequência', 'tecnica' => 'tecnica-frequencia', 'nomeTecnica' => 'Análise de frequência',
        'oQueVaiVer' => 'Conte as letras do texto e veja uma estimativa de deslocamento.',
        'oQueAconteceu' => 'As contagens mostram quais letras aparecem mais. A estimativa é uma pista e pode falhar em textos curtos.',
        'acao' => 'Analisar frequência',
    ],
    'enigma' => [
        'titulo' => 'Modelo de rotor inspirado na Enigma', 'tecnica' => 'tecnica-enigma', 'nomeTecnica' => 'Modelo inspirado na Enigma',
        'oQueVaiVer' => 'Observe como um rotor didático transforma uma mensagem fictícia.',
        'oQueAconteceu' => 'O modelo aplica uma transformação de rotor simplificada, com um rotor e um refletor fixos.',
        'acao' => 'Calcular saída',
    ],
    'diffie-hellman' => [
        'titulo' => 'Acordo Diffie-Hellman', 'tecnica' => 'tecnica-diffie-hellman', 'nomeTecnica' => 'Diffie-Hellman',
        'oQueVaiVer' => 'Compare os valores públicos e o segredo calculado por cada participante.',
        'oQueAconteceu' => 'Os dois lados chegam ao mesmo segredo a partir dos valores combinados. Os parâmetros pequenos servem apenas para acompanhar as contas.',
        'acao' => 'Calcular acordo',
    ],
    'rsa' => [
        'titulo' => 'RSA com valores pequenos', 'tecnica' => 'tecnica-rsa', 'nomeTecnica' => 'RSA',
        'oQueVaiVer' => 'Acompanhe as contas de chave, cifra e recuperação de uma mensagem numérica.',
        'oQueAconteceu' => 'A mensagem é transformada e recuperada com as chaves do exemplo. Os números são pequenos demais para proteger mensagens reais.',
        'acao' => 'Calcular RSA didático',
    ],
    'aes' => [
        'titulo' => 'AES-GCM com chave derivada', 'tecnica' => 'tecnica-aes', 'nomeTecnica' => 'AES-GCM',
        'oQueVaiVer' => 'Cifre uma mensagem fictícia ou confira um pacote usando a mesma frase.',
        'oQueAconteceu' => 'AES-GCM protege o conteúdo e detecta alterações. O pacote inclui os dados necessários para conferir a demonstração; a frase não é salva.',
        'acao' => 'Executar ação selecionada',
    ],
];
$experimentoAtual = $experimentosLaboratorio[$laboratorioAtivo];
$sentidoAes = $valorFormulario('aes_sentido', 'cifrar');
$pacoteAesAtual = $valorFormulario('aes_pacote');
if ($laboratorioAtivo === 'aes' && $operacaoEnviada === 'aes' && $sentidoAes === 'cifrar'
    && isset($resultadoLaboratorio['linhas'][0][1])) {
    $pacoteAesAtual = (string) $resultadoLaboratorio['linhas'][0][1];
}
?>
<!-- ===== SEÇÃO: laboratório ===== -->
<section class="secao-conteudo secao-alternada" id="laboratorio" aria-labelledby="titulo-laboratorio">
    <div class="site-container">
        <header class="cabecalho-secao laboratorio-cabecalho">
            <p class="eyebrow">Experimente com dados fictícios</p>
            <h2 class="titulo-secao" id="titulo-laboratorio">Laboratório</h2>
            <p class="texto-apoio">Escolha uma experiência por grupo. O PHP processa cada formulário; os exemplos servem para aprender, não para proteger dados.</p>
        </header>

        <div class="laboratorio-layout">
        <nav class="laboratorio-grupos" aria-label="Grupos de experimentos">
            <?php foreach ($gruposLaboratorio as $nomeGrupo => $itensGrupo): ?>
                <section class="laboratorio-grupo <?= $nomeGrupo === 'Hash' ? 'laboratorio-grupo-hash' : '' ?>" aria-label="<?= $escaparLaboratorio($nomeGrupo) ?>">
                    <h3 class="laboratorio-grupo-titulo"><?= $escaparLaboratorio($nomeGrupo) ?></h3>
                    <div class="laboratorio-opcoes">
                        <?php foreach ($itensGrupo as $itemLaboratorio): ?>
                            <?php $abaAtiva = $laboratorioAtivo === $itemLaboratorio['id']; ?>
                            <a class="laboratorio-aba"
                                href="index.php?lab=<?= $escaparLaboratorio($itemLaboratorio['id']) ?>#laboratorio"
                                <?= $abaAtiva ? 'aria-current="page"' : '' ?>><?= $escaparLaboratorio($itemLaboratorio['rotulo']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </nav>

        <div class="laboratorio-conteudo">
        <section class="laboratorio-painel <?= $laboratorioAtivo === 'sha256' ? 'laboratorio-painel-hash' : '' ?>"
            id="painel-lab-<?= $escaparLaboratorio($laboratorioAtivo) ?>" aria-labelledby="titulo-experimento" tabindex="-1">
            <header class="laboratorio-cabecalho-painel">
                <h3 class="laboratorio-titulo-experimento" id="titulo-experimento"><?= $escaparLaboratorio($experimentoAtual['titulo']) ?></h3>
                <p class="laboratorio-resumo-painel"><strong>O que você vai ver aqui:</strong> <?= $escaparLaboratorio($experimentoAtual['oQueVaiVer']) ?></p>
            </header>

            <form class="laboratorio-formulario" method="post" action="index.php?lab=<?= $escaparLaboratorio($laboratorioAtivo) ?>#laboratorio">
                <input type="hidden" name="csrf_token" value="<?= $escaparLaboratorio($csrfToken) ?>">
                <input type="hidden" name="operacao" value="<?= $escaparLaboratorio($laboratorioAtivo) ?>">

                <?php if ($laboratorioAtivo === 'sha256'): ?>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="entrada-sha256">Mensagem original</label>
                            <input class="form-control" id="entrada-sha256" name="sha_original" type="text" value="<?= $escaparLaboratorio($valorFormulario('sha_original', 'Criptografia')) ?>" maxlength="500">
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="variante-sha256">Mensagem alterada</label>
                            <input class="form-control" id="variante-sha256" name="sha_variante" type="text" value="<?= $escaparLaboratorio($valorFormulario('sha_variante', 'Criptografia!')) ?>" maxlength="500">
                        </div>
                    </div>
                <?php elseif ($laboratorioAtivo === 'escitala'): ?>
                    <div class="row g-3 align-items-end laboratorio-grid-entrada-chave">
                        <div class="col-12 col-lg-7">
                            <label class="form-label" for="entrada-escitala">Mensagem fictícia</label>
                            <input class="form-control" id="entrada-escitala" name="escitala_texto" type="text" value="<?= $escaparLaboratorio($valorFormulario('escitala_texto', 'DEFENDER A CIDADE')) ?>" maxlength="120">
                        </div>
                        <div class="col-12 col-lg-5">
                            <label class="form-label" for="largura-escitala">Largura da grade</label>
                            <input class="form-control" id="largura-escitala" name="escitala_largura" type="number" min="2" max="12" value="<?= $escaparLaboratorio($valorFormulario('escitala_largura', '4')) ?>">
                        </div>
                    </div>
                <?php elseif ($laboratorioAtivo === 'cesar'): ?>
                    <div class="row g-3 align-items-end laboratorio-grid-entrada-chave">
                        <div class="col-12 col-lg-8">
                            <label class="form-label" for="entrada-cesar">Texto para cifrar ou decifrar</label>
                            <textarea class="form-control" id="entrada-cesar" name="cesar_texto" rows="3" maxlength="500"><?= $escaparLaboratorio($valorFormulario('cesar_texto', 'SEGURANCA')) ?></textarea>
                        </div>
                        <div class="col-12 col-lg-4">
                            <label class="form-label" for="chave-cesar">Deslocamento (0–25)</label>
                            <input class="form-control" id="chave-cesar" name="cesar_deslocamento" type="number" min="0" max="25" value="<?= $escaparLaboratorio($valorFormulario('cesar_deslocamento', '3')) ?>">
                        </div>
                    </div>
                <?php elseif ($laboratorioAtivo === 'frequencia'): ?>
                    <label class="form-label" for="entrada-frequencia">Texto cifrado</label>
                    <textarea class="form-control" id="entrada-frequencia" name="frequencia_texto" rows="3" maxlength="500"><?= $escaparLaboratorio($valorFormulario('frequencia_texto', 'HVWDPRV DSUHQGHQGR FULSWRJUDILD')) ?></textarea>
                <?php elseif ($laboratorioAtivo === 'enigma'): ?>
                    <div class="row g-3 align-items-end laboratorio-grid-entrada-chave">
                        <div class="col-12 col-lg-8">
                            <label class="form-label" for="entrada-enigma">Mensagem fictícia</label>
                            <textarea class="form-control" id="entrada-enigma" name="enigma_texto" rows="3" maxlength="500"><?= $escaparLaboratorio($valorFormulario('enigma_texto', 'HELLO WORLD')) ?></textarea>
                        </div>
                        <div class="col-12 col-lg-4">
                            <label class="form-label" for="posicao-enigma">Posição inicial (0–25)</label>
                            <input class="form-control" id="posicao-enigma" name="enigma_posicao" type="number" min="0" max="25" value="<?= $escaparLaboratorio($valorFormulario('enigma_posicao', '0')) ?>">
                        </div>
                    </div>
                <?php elseif ($laboratorioAtivo === 'diffie-hellman'): ?>
                    <div class="row g-3">
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-p">Módulo p</label><input class="form-control" id="dh-p" name="dh_p" type="number" min="5" max="997" value="<?= $escaparLaboratorio($valorFormulario('dh_p', '23')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-g">Base g</label><input class="form-control" id="dh-g" name="dh_g" type="number" min="2" max="996" value="<?= $escaparLaboratorio($valorFormulario('dh_g', '5')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-a">Segredo de Alice</label><input class="form-control" id="dh-a" name="dh_a" type="number" min="1" max="999" value="<?= $escaparLaboratorio($valorFormulario('dh_a', '6')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="dh-b">Segredo de Bob</label><input class="form-control" id="dh-b" name="dh_b" type="number" min="1" max="999" value="<?= $escaparLaboratorio($valorFormulario('dh_b', '15')) ?>"></div>
                    </div>
                <?php elseif ($laboratorioAtivo === 'rsa'): ?>
                    <div class="row g-3">
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-mensagem">Mensagem m</label><input class="form-control" id="rsa-mensagem" name="rsa_mensagem" type="number" min="0" value="<?= $escaparLaboratorio($valorFormulario('rsa_mensagem', '65')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-p">Primo p</label><input class="form-control" id="rsa-p" name="rsa_p" type="number" min="2" max="997" value="<?= $escaparLaboratorio($valorFormulario('rsa_p', '61')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-q">Primo q</label><input class="form-control" id="rsa-q" name="rsa_q" type="number" min="2" max="997" value="<?= $escaparLaboratorio($valorFormulario('rsa_q', '53')) ?>"></div>
                        <div class="col-6 col-lg-3"><label class="form-label" for="rsa-e">Expoente público e</label><input class="form-control" id="rsa-e" name="rsa_e" type="number" min="3" value="<?= $escaparLaboratorio($valorFormulario('rsa_e', '17')) ?>"></div>
                    </div>
                    <p class="aviso-provisorio mt-3 mb-0"><strong>Uso real:</strong> chaves RSA têm 2048 bits ou mais; este exercício usa números minúsculos e não deve proteger mensagens.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="entrada-aes">Mensagem fictícia</label>
                            <textarea class="form-control" id="entrada-aes" name="aes_texto" rows="3" maxlength="4096"><?= $escaparLaboratorio($valorFormulario('aes_texto', 'Mensagem de teste do laboratório')) ?></textarea>
                        </div>
                        <div class="col-12 col-lg-6 d-flex flex-column gap-3">
                            <div>
                                <label class="form-label" for="frase-aes">Frase de demonstração</label>
                                <input class="form-control" id="frase-aes" name="aes_frase" type="password" autocomplete="off" maxlength="200" required>
                            </div>
                            <div>
                                <label class="form-label" for="sentido-aes">Ação</label>
                                <select class="form-select" id="sentido-aes" name="aes_sentido">
                                    <option value="cifrar" <?= $sentidoAes === 'cifrar' ? 'selected' : '' ?>>Cifrar mensagem</option>
                                    <option value="decifrar" <?= $sentidoAes === 'decifrar' ? 'selected' : '' ?>>Decifrar pacote</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 laboratorio-campo-largo">
                            <label class="form-label" for="pacote-aes">Pacote Base64: salt . IV . conteúdo cifrado</label>
                            <textarea class="form-control texto-mono" id="pacote-aes" name="aes_pacote" rows="3" spellcheck="false" maxlength="7000" placeholder="O pacote gerado aparecerá aqui"><?= $escaparLaboratorio($pacoteAesAtual) ?></textarea>
                        </div>
                    </div>
                <?php endif; ?>

                <button class="botao-destaque" type="submit"><?= $escaparLaboratorio($experimentoAtual['acao']) ?></button>
            </form>

            <section class="laboratorio-resultado" id="resultado-laboratorio" aria-labelledby="titulo-resultado" aria-live="polite">
                <h4 class="laboratorio-resultado-titulo" id="titulo-resultado">Resultado</h4>
                <?php if ($erroLaboratorio !== ''): ?>
                    <div class="alert alert-danger mb-0" role="alert"><?= $escaparLaboratorio($erroLaboratorio) ?></div>
                <?php elseif (is_array($resultadoLaboratorio)): ?>
                    <div class="resultado-demo">
                        <h5 class="h6"><?= $escaparLaboratorio($resultadoLaboratorio['titulo']) ?></h5>
                        <?php foreach ($resultadoLaboratorio['linhas'] as [$rotuloResultado, $valorResultado]): ?>
                            <?php
                            $saltNoRotulo = null;
                            if ($laboratorioAtivo === 'sha256' && preg_match('/^Exemplo com salt (.+)$/u', $rotuloResultado, $correspondenciaSalt) === 1) {
                                $saltNoRotulo = $correspondenciaSalt[1];
                            }
                            ?>
                            <div class="resultado-linha">
                                <strong class="resultado-rotulo">
                                    <?php if ($saltNoRotulo !== null): ?>Exemplo com salt <code class="valor-salt-inline"><?= $escaparLaboratorio($saltNoRotulo) ?></code>
                                    <?php else: ?><?= $escaparLaboratorio($rotuloResultado) ?><?php endif; ?>:
                                </strong>
                                <code class="<?= $laboratorioAtivo === 'sha256' ? 'valor-hash' : 'valor-resultado' ?>"><?= $escaparLaboratorio((string) $valorResultado) ?></code>
                            </div>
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
                <?php else: ?>
                    <div class="resultado-demo"><p class="resultado-vazio">O resultado aparecerá aqui após enviar os dados.</p></div>
                <?php endif; ?>
            </section>

            <p class="laboratorio-explicacao"><strong>O que aconteceu?</strong> <?= $escaparLaboratorio($experimentoAtual['oQueAconteceu']) ?></p>
            <p class="laboratorio-link-tecnica"><a href="index.php#<?= $escaparLaboratorio($experimentoAtual['tecnica']) ?>">Ler a explicação de <?= $escaparLaboratorio($experimentoAtual['nomeTecnica']) ?></a></p>
        </section>

        <article class="laboratorio-senha-card" aria-labelledby="titulo-hash-senha-php">
            <div class="laboratorio-senha-cabecalho">
                <div class="laboratorio-senha-identidade">
                    <span class="laboratorio-senha-icone-wrap" aria-hidden="true"><span class="material-symbols-outlined laboratorio-senha-icone">key</span></span>
                    <div class="laboratorio-senha-texto">
                        <p class="laboratorio-senha-grupo">Hash</p>
                        <h3 class="laboratorio-senha-titulo" id="titulo-hash-senha-php"><a class="laboratorio-senha-link" href="index.php#tecnica-hash-senha">Hash de senha com PHP</a></h3>
                        <p class="laboratorio-senha-descricao">Gere hashes de exemplo e confira uma tentativa com <code class="laboratorio-codigo-inline">password_verify()</code>.</p>
                    </div>
                </div>
                <a class="botao-destaque laboratorio-senha-botao" href="demo-senha.php">Abrir demonstração PHP</a>
            </div>
            <p class="laboratorio-senha-aviso"><span class="material-symbols-outlined" aria-hidden="true">warning</span><span>Use apenas uma senha fictícia. A senha digitada não será armazenada nem devolvida.</span></p>
        </article>
        </div>
        </div>
    </div>
</section>
<!-- fim: laboratório -->
