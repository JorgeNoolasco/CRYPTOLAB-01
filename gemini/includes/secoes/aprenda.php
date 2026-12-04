<?php
/**
 * Arquivo: includes/secoes/aprenda.php
 * Descrição: Seção âncora #aprenda da página inicial. Nesta Etapa 1 contém
 *            estrutura provisória que será preenchida na Etapa 5 com os itens
 *            3.1 (Conceito e origem), 3.2 (Cifra de César) e glossário.
 * Usado por: index.php (via require)
 * Data: 2026-12-03
 */
?>
<!-- ===== SEÇÃO: Aprenda (âncora #aprenda — conteúdo provisório Etapa 1) ===== -->
<section id="aprenda" class="secao-padrao secao-superficie" aria-labelledby="titulo-aprenda">
    <div class="container-cripto d-flex flex-column gap-4">
        <!-- Cabeçalho da seção seguindo o padrão editorial do protótipo -->
        <div class="d-flex flex-column gap-2" style="max-width: 42rem;">
            <span class="selo-etapa texto-label-sm">Etapa 1 · Estrutura provisória</span>
            <h2 id="titulo-aprenda" class="texto-headline-lg mb-0">
                Aprenda os fundamentos da criptografia
            </h2>
            <p class="texto-body-md texto-variante mb-0">
                Espaço reservado para o conceito e a origem da criptografia, o funcionamento da Cifra de César e o glossário básico (cifra, chave, texto claro, texto cifrado, hash e salt).
            </p>
        </div>

        <!-- Grade provisória de 3 cartões no mesmo estilo card-elevated -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">menu_book</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.1 Conceito e origem</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Conteúdo completo previsto para a Etapa 5 com definição didática e contexto histórico.
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">sync_alt</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.2 Cifra de César</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Conteúdo completo previsto para a Etapa 5 com exemplo de substituição e deslocamento.
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">dictionary</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">Glossário essencial</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Termos fundamentais reunidos para consulta rápida durante a aula introdutória.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>
<!-- fim: Aprenda -->
