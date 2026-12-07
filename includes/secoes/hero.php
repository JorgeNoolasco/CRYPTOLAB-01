<?php
/*
 * Arquivo: includes/secoes/hero.php
 * Função: apresenta a mensagem principal e os dois caminhos de entrada do site.
 * Uso: incluído por index.php como primeira seção do Início.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: hero ===== -->
<!-- aria-labelledby associa a região ao título visível para leitores de tela. -->
<section class="hero-section" id="inicio" aria-labelledby="titulo-inicio">
    <div class="site-container row align-items-center g-5">
        <div class="col-12 col-lg-7 hero-copy">
            <span class="hero-selo">Plataforma educacional de segurança digital</span>
            <h1 class="hero-titulo" id="titulo-inicio">A segurança começa pelo conhecimento.</h1>
            <p class="hero-descricao">
                Explore o universo da criptografia, descubra como as informações são protegidas e
                experimente na prática os mecanismos utilizados para proteger dados e senhas.
            </p>
            <div class="hero-acoes">
                <a class="botao-destaque" href="#aprenda">Conhecer a criptografia</a>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <!-- Imagem fornecida sobre Alan Turing, acima da demonstração ilustrativa. -->
            <figure class="hero-visual">
                <figcaption class="hero-visual-legenda">Como uma mensagem pode ser protegida</figcaption>
                <picture>
                    <source srcset="assets/img/img_alan_turing.webp" type="image/webp">
                    <img class="hero-protecao-imagem" src="assets/img/img_alan_turing.png" alt="Representação de Alan Turing diante de uma máquina de criptografia" width="1024" height="1024" loading="eager" decoding="async">
                </picture>
                <div class="fluxo-criptografico">
                    <div class="fluxo-bloco">
                        <span class="fluxo-rotulo">Mensagem original</span>
                        <code class="fluxo-valor">SEGURANCA</code>
                    </div>
                    <!-- aria-hidden remove o cadeado decorativo, pois o texto explica o fluxo. -->
                    <span class="material-symbols-outlined fluxo-icone" aria-hidden="true">lock</span>
                    <div class="fluxo-bloco">
                        <span class="fluxo-rotulo">Mensagem protegida</span>
                        <code class="fluxo-valor">•••••••••</code>
                    </div>
                </div>
                <p class="texto-apoio mb-0">
                </p>
            </figure>
        </div>
    </div>
</section>
<!-- fim: hero -->