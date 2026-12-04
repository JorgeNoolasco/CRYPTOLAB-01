<?php
/*
 * Arquivo: includes/secoes/previa-linha-do-tempo.php
 * Função: mostra quatro marcos históricos como prévia da página História.
 * Uso: incluído por index.php depois do bloco do laboratório.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: prévia da linha do tempo ===== -->
<!-- aria-labelledby associa a região ao título visível para leitores de tela. -->
<section class="secao-conteudo timeline-preview" aria-labelledby="titulo-previa-historia">
    <div class="site-container">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 cabecalho-secao">
            <div>
                <h2 class="titulo-secao" id="titulo-previa-historia">Uma história de evolução</h2>
                <p class="texto-apoio">
                    Da substituição manual de letras na Antiguidade aos algoritmos matemáticos que protegem a web atual.
                </p>
            </div>
            <a class="botao-secundario flex-shrink-0" href="historia.php">
                Explorar linha do tempo completa
                <!-- aria-hidden evita anunciar o ícone que apenas reforça a direção do link. -->
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="timeline-preview-grid">
            <article class="timeline-preview-item">
                <div class="timeline-preview-node is-active">
                    <!-- aria-hidden remove o ícone decorativo do marco. -->
                    <span class="material-symbols-outlined" aria-hidden="true">history_edu</span>
                </div>
                <div class="timeline-preview-card">
                    <span class="timeline-preview-data">Século I a.C.</span>
                    <h3 class="card-titulo mb-2">Cifra de César</h3>
                    <p class="card-texto">Deslocamento fixo de letras no alfabeto para proteger cartas reservadas.</p>
                </div>
            </article>

            <article class="timeline-preview-item">
                <div class="timeline-preview-node">
                    <!-- aria-hidden remove o ícone decorativo do marco. -->
                    <span class="material-symbols-outlined" aria-hidden="true">settings</span>
                </div>
                <div class="timeline-preview-card">
                    <span class="timeline-preview-data timeline-preview-data-muted">Década de 1920</span>
                    <h3 class="card-titulo mb-2">Máquina Enigma</h3>
                    <p class="card-texto">Rotores eletromecânicos e o papel decisivo da criptoanálise.</p>
                </div>
            </article>

            <article class="timeline-preview-item">
                <div class="timeline-preview-node">
                    <!-- aria-hidden remove o ícone decorativo do marco. -->
                    <span class="material-symbols-outlined" aria-hidden="true">vpn_key</span>
                </div>
                <div class="timeline-preview-card">
                    <span class="timeline-preview-data timeline-preview-data-muted">1977</span>
                    <h3 class="card-titulo mb-2">RSA e DES</h3>
                    <p class="card-texto">Consolidação da criptografia assimétrica e do padrão simétrico.</p>
                </div>
            </article>

            <article class="timeline-preview-item">
                <div class="timeline-preview-node is-active">
                    <!-- aria-hidden remove o ícone decorativo do marco. -->
                    <span class="material-symbols-outlined" aria-hidden="true">public</span>
                </div>
                <div class="timeline-preview-card">
                    <span class="timeline-preview-data">Atualidade</span>
                    <h3 class="card-titulo mb-2">Web &amp; HTTPS</h3>
                    <p class="card-texto">AES, TLS, mensagens ponta a ponta e proteção de senhas.</p>
                </div>
            </article>
        </div>
    </div>
</section>
<!-- fim: prévia da linha do tempo -->
