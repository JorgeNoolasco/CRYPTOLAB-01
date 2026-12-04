<?php
/*
 * Arquivo: includes/secoes/laboratorio.php
 * Função: apresenta a área de demonstrações e liga o laboratório à futura demo PHP.
 * Uso: incluído por index.php antes da prévia da linha do tempo.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: explorar o laboratório ===== -->
<!-- aria-labelledby associa a região ao título visível para leitores de tela. -->
<section class="secao-conteudo secao-alternada" id="laboratorio" aria-labelledby="titulo-laboratorio">
    <div class="site-container">
        <header class="cabecalho-secao">
            <h2 class="titulo-secao" id="titulo-laboratorio">Explore o laboratório</h2>
            <p class="texto-apoio">
                Veja conceitos de criptografia em exemplos educativos e experimente a demonstração de senhas.
            </p>
        </header>

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <article class="card-elevated">
                    <header class="card-cabecalho">
                        <!-- aria-hidden remove o ícone decorativo da leitura repetida do card. -->
                        <span class="material-symbols-outlined icone-destaque" aria-hidden="true">science</span>
                        <h3 class="card-titulo">Demonstração de hash de senhas</h3>
                    </header>
                    <p class="card-texto mb-3">
                        A atividade prática em PHP mostrará como gerar um hash e verificar uma senha fictícia.
                    </p>
                    <a class="botao-secundario" href="demo-senha.php">Conhecer a demonstração de senhas</a>
                </article>
            </div>
            <div class="col-12 col-lg-5">
                <article class="card-elevated">
                    <header class="card-cabecalho">
                        <!-- aria-hidden remove o ícone decorativo da leitura repetida do card. -->
                        <span class="material-symbols-outlined icone-destaque" aria-hidden="true">info</span>
                        <h3 class="card-titulo">Uso educativo</h3>
                    </header>
                    <p class="card-texto">
                        Os exemplos serão explicados em linguagem introdutória e identificados quando forem simplificados.
                    </p>
                    <p class="aviso-provisorio mb-0">Use apenas dados fictícios nas demonstrações.</p>
                </article>
            </div>
        </div>
    </div>
</section>
<!-- fim: explorar o laboratório -->
