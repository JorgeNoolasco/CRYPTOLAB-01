<?php
/**
 * Arquivo: includes/secoes/laboratorio.php
 * Descrição: Seção âncora #laboratorio ("Explore o laboratório") posicionada no
 *            mesmo ponto do comentário correspondente do protótipo. Na Etapa 1 é
 *            provisória; nas Etapas 2 e 4 receberá o acesso à demo-senha.php e
 *            as abas interativas em JavaScript dos marcos 1 a 8.
 * Usado por: index.php (via require)
 * Data: 2026-12-03
 */
?>
<!-- ===== SEÇÃO: Laboratório (âncora #laboratorio — conteúdo provisório Etapa 1) ===== -->
<section id="laboratorio" class="secao-padrao secao-superficie" aria-labelledby="titulo-laboratorio">
    <div class="container-cripto d-flex flex-column gap-4">
        <!-- Cabeçalho da seção alinhado ao estilo editorial do Início -->
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
            <div class="d-flex flex-column gap-2" style="max-width: 42rem;">
                <span class="selo-etapa texto-label-sm">Etapas 2 e 4 · Em preparação</span>
                <h2 id="titulo-laboratorio" class="texto-headline-lg mb-0">
                    Explore o laboratório
                </h2>
                <p class="texto-body-md texto-variante mb-0">
                    Área destinada às simulações interativas em JavaScript (César, frequência, SHA-256, AES-GCM, Diffie-Hellman, RSA e Enigma) e ao acesso direto à demonstração PHP de proteção de senhas.
                </p>
            </div>
        </div>

        <!-- Card de destaque provisório apontando para a demonstração PHP da Etapa 2 -->
        <article class="card-elevated">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="icone-caixa">
                        <span class="material-symbols-outlined" aria-hidden="true">terminal</span>
                    </div>
                    <div class="d-flex flex-column gap-1">
                        <h3 class="texto-titulo-md mb-0">Demonstração prática em PHP: proteção de senhas</h3>
                        <p class="texto-body-md texto-variante mb-0">
                            Na Etapa 2, este bloco ligará diretamente para <code>demo-senha.php</code> com <code>password_hash()</code> e <code>password_verify()</code>.
                        </p>
                    </div>
                </div>
                <span class="selo-ponto texto-label-sm flex-shrink-0">
                    <span class="selo-ponto-indicador" aria-hidden="true"></span>
                    Próxima etapa (Etapa 2)
                </span>
            </div>
        </article>
    </div>
</section>
<!-- fim: Laboratório -->
