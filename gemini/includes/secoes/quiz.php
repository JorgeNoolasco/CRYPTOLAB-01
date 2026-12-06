<?php
/**
 * Arquivo: includes/secoes/quiz.php
 * Descrição: Seção âncora #quiz da página inicial. Nesta Etapa 1 exibe um bloco
 *            provisório que receberá na Etapa 5 as 5 questões interativas com
 *            feedback imediato, pontuação final e gabarito comentado.
 * Usado por: index.php (via require)
 * Data: 2026-12-03
 */
?>
<!-- ===== SEÇÃO: Quiz (âncora #quiz — conteúdo provisório Etapa 1) ===== -->
<section id="quiz" class="secao-padrao secao-clara" aria-labelledby="titulo-quiz">
    <div class="container-cripto d-flex flex-column gap-4">
        <!-- Cabeçalho do exercício de fixação -->
        <div class="d-flex flex-column gap-2" style="max-width: 42rem;">
            <span class="selo-etapa texto-label-sm">Etapa 5 · Em preparação</span>
            <h2 id="titulo-quiz" class="texto-headline-lg mb-0">
                Quiz de fixação
            </h2>
            <p class="texto-body-md texto-variante mb-0">
                Espaço reservado para o exercício com 5 questões de múltipla escolha (César, simétrica × assimétrica, hash, diferenças conceituais e password_hash/password_verify) com gabarito ao final.
            </p>
        </div>

        <!-- Cartão provisório preservando o visual limpo do protótipo -->
        <article class="card-elevated">
            <div class="d-flex align-items-center gap-3">
                <div class="icone-caixa">
                    <span class="material-symbols-outlined" aria-hidden="true">quiz</span>
                </div>
                <p class="texto-body-md texto-variante mb-0">
                    O questionário interativo será carregado a partir de <code>includes/perguntas.php</code> e controlado por <code>js/quiz.js</code> na Etapa 5.
                </p>
            </div>
        </article>
    </div>
</section>
<!-- fim: Quiz -->
