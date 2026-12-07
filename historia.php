<?php
/*
 * Arquivo: historia.php
 * Função: apresenta oito marcos de criptografia numa linha do tempo interativa.
 * Uso: página História aberta pelo menu principal; dados vêm de includes/marcos.php.
 * Data: 2026-12-03.
 */

// Define os dados editoriais que alimentam tanto os marcadores quanto os painéis.
require __DIR__ . '/includes/marcos.php';
require_once __DIR__ . '/app/controllers/CryptoController.php';
foreach ($marcosHistoricos as &$marcoHistorico) {
    if ($marcoHistorico['tipoDemo'] === '') {
        continue;
    }
    try {
        $marcoHistorico['exemploSaida'] = CryptoController::exemploHistorico(
            $marcoHistorico['tipoDemo'],
            $marcoHistorico['exemploEntrada']
        );
    } catch (Throwable) {
        $marcoHistorico['exemploSaida'] = 'consulte a referência';
    }
}
unset($marcoHistorico);
// Usa uma função local para escapar qualquer texto dinâmico no contexto HTML.
$escaparHtml = static fn (string $texto): string => htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
// Informa ao cabeçalho compartilhado qual página está ativa.
$tituloPagina = 'História da criptografia | CRIPTO Laboratório';
$descricaoPagina = 'Linha do tempo interativa com oito marcos da criptografia e demonstrações didáticas.';
$paginaAtual = 'historia';

// Inclui metadados e navegação que são compartilhados pelas páginas do projeto.
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/cabecalho.php';
?>
<!-- Link de salto permite que a navegação por teclado alcance a linha do tempo. -->
<a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>

<!-- ===== CONTEÚDO PRINCIPAL ===== -->
<main id="conteudo-principal">
    <!-- ===== SEÇÃO: linha do tempo histórica ===== -->
    <!-- aria-labelledby identifica a seção usando seu título visível. -->
    <section class="secao-conteudo historia-introducao" aria-labelledby="titulo-historia">
        <div class="site-container">
            <p class="eyebrow">História da criptografia</p>
            <h1 class="titulo-secao" id="titulo-historia">Ideias que transformaram a comunicação</h1>
            <p class="texto-apoio historia-resumo">Escolha um marco para conhecer o contexto histórico, consulte a referência da técnica e veja as fontes consultadas.</p>

            <!-- role tablist agrupa controles que selecionam painéis de conteúdo relacionados. -->
            <div class="linha-tempo" data-linha-do-tempo>
                <div class="linha-tempo-rolagem">
                    <ol class="linha-marcos" role="tablist" aria-label="Marcos da história da criptografia">
                        <?php foreach ($marcosHistoricos as $indiceMarco => $marco): ?>
                            <li class="linha-marco-item <?= $indiceMarco % 2 === 1 ? 'linha-marco-invertido' : '' ?>">
                                <!-- role tab declara o botão como seletor do painel histórico correspondente. -->
                                <button class="linha-marco-botao" type="button" role="tab"
                                    id="aba-<?= $escaparHtml($marco['id']) ?>"
                                    aria-controls="painel-<?= $escaparHtml($marco['id']) ?>"
                                    aria-selected="<?= $indiceMarco === 0 ? 'true' : 'false' ?>"
                                    tabindex="<?= $indiceMarco === 0 ? '0' : '-1' ?>"
                                    data-marco-id="<?= $escaparHtml($marco['id']) ?>">
                                    <span class="linha-marco-periodo"><?= $escaparHtml($marco['periodo']) ?></span>
                                    <span class="linha-marco-no" aria-hidden="true"><span class="material-symbols-outlined"><?= $escaparHtml($marco['icone']) ?></span></span>
                                    <span class="linha-marco-titulo"><?= $escaparHtml($marco['titulo']) ?></span>
                                    <?php if ($marco['exemploEntrada'] !== ''): ?>
                                        <span class="linha-marco-exemplo"><span><?= $escaparHtml($marco['exemploEntrada']) ?></span><span aria-hidden="true"> → </span><code><?= $escaparHtml($marco['exemploSaida']) ?></code></span>
                                    <?php else: ?>
                                        <span class="linha-marco-exemplo">Ver referência em Técnicas</span>
                                    <?php endif; ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <!-- aria-live anuncia o marco selecionado sem interromper a leitura atual. -->
                <p class="linha-tempo-progresso" data-progresso-marco aria-live="polite">Marco 1 de <?= count($marcosHistoricos) ?></p>

                <?php foreach ($marcosHistoricos as $indiceMarco => $marco): ?>
                    <!-- role tabpanel associa o conteúdo detalhado ao botão histórico selecionado. -->
                    <section class="painel-marco <?= $indiceMarco === 0 ? 'is-ativo' : '' ?>"
                        id="painel-<?= $escaparHtml($marco['id']) ?>" role="tabpanel"
                        aria-labelledby="aba-<?= $escaparHtml($marco['id']) ?>"
                        tabindex="0" <?= $indiceMarco === 0 ? '' : 'hidden' ?> data-painel-marco>
                        <div class="painel-marco-cabecalho">
                            <p class="eyebrow"><?= $escaparHtml($marco['periodo']) ?></p>
                            <h2><?= $escaparHtml($marco['titulo']) ?></h2>
                            <p class="texto-apoio"><?= $escaparHtml($marco['subtitulo']) ?></p>
                        </div>
                        <div class="row g-4">
                            <div class="col-12 col-lg-7">
                                <div class="painel-explicacao h-100">
                                    <h3 class="h5">Contexto histórico</h3>
                                    <p class="<?= isset($marco['impactoHistorico']) ? 'mb-3' : 'mb-0' ?>"><?= $escaparHtml($marco['contexto']) ?></p>
                                    <?php if (isset($marco['impactoHistorico'])): ?>
                                        <h3 class="h5">Impacto histórico</h3>
                                        <p class="mb-0"><?= $escaparHtml($marco['impactoHistorico']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-12 col-lg-5">
                                <aside class="painel-curiosidade h-100">
                                    <h3 class="h5">Técnicas relacionadas</h3>
                                    <ul class="mb-0">
                                        <?php foreach ($marco['tecnicasRelacionadas'] as $tecnicaRelacionada): ?>
                                            <li><a href="index.php#<?= $escaparHtml($tecnicaRelacionada['id']) ?>"><?= $escaparHtml($tecnicaRelacionada['rotulo']) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </aside>
                            </div>
                        </div>
                        <div class="referencias-marco mt-4">
                            <h3 class="h6">Fontes consultadas</h3>
                            <ul>
                                <?php foreach ($marco['fontes'] as $fonte): ?>
                                    <li><a href="<?= $escaparHtml($fonte['url']) ?>" target="_blank" rel="noopener noreferrer"><?= $escaparHtml($fonte['titulo']) ?></a> — <?= $escaparHtml($fonte['instituicao']) ?> (acesso em <?= $escaparHtml($fonte['dataAcesso']) ?>).</li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php if ($marco['tipoDemo'] === 'sha256'): ?>
                            <!-- A etapa atual fecha com um atalho direto para a verificação PHP de senhas. -->
                            <p class="mt-4 mb-0"><a class="botao-destaque" href="demo-senha.php">Abrir demonstração PHP de senhas</a></p>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>

                <div class="linha-tempo-controles">
                    <button class="botao-secundario" type="button" data-marco-anterior>← Marco anterior</button>
                    <button class="botao-destaque" type="button" data-proximo-marco>Próximo marco →</button>
                </div>
            </div>
        </div>
    </section>
    <!-- fim: linha do tempo histórica -->
</main>
<!-- fim: conteúdo principal -->

<?php
// Inclui o rodapé institucional como último elemento do body.
require __DIR__ . '/includes/rodape.php';
?>
