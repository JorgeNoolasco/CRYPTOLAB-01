<?php
/*
 * Arquivo: includes/secoes/porque-aprender.php
 * Função: resume três aplicações da criptografia apresentadas no protótipo.
 * Uso: incluído por index.php logo depois do hero.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: por que aprender criptografia ===== -->
<!-- aria-labelledby associa a região ao título visível para leitores de tela. -->
<section class="secao-conteudo secao-alternada" id="por-que-aprender" aria-labelledby="titulo-por-que">
    <div class="site-container">
        <header class="cabecalho-secao">
            <h2 class="titulo-secao" id="titulo-por-que">Por que aprender criptografia?</h2>
            <p class="texto-apoio">
                Conhecer os mecanismos de proteção ajuda a entender como dados e comunicações são tratados na web.
            </p>
        </header>

        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card-elevated">
                    <header class="card-cabecalho">
                        <!-- aria-hidden remove o ícone decorativo da leitura repetida do card. -->
                        <span class="material-symbols-outlined icone-destaque" aria-hidden="true">shield</span>
                        <h3 class="card-titulo">Proteção de dados</h3>
                    </header>
                    <p class="card-texto">
                        A criptografia ajuda a manter informações legíveis apenas para quem tem autorização.
                    </p>
                </article>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <article class="card-elevated">
                    <header class="card-cabecalho">
                        <!-- aria-hidden remove o ícone decorativo da leitura repetida do card. -->
                        <span class="material-symbols-outlined icone-destaque" aria-hidden="true">forum</span>
                        <h3 class="card-titulo">Comunicação segura</h3>
                    </header>
                    <p class="card-texto">
                        Protocolos como TLS protegem informações durante a comunicação entre navegador e servidor.
                    </p>
                </article>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <article class="card-elevated">
                    <header class="card-cabecalho">
                        <!-- aria-hidden remove o ícone decorativo da leitura repetida do card. -->
                        <span class="material-symbols-outlined icone-destaque" aria-hidden="true">password</span>
                        <h3 class="card-titulo">Armazenamento de senhas</h3>
                    </header>
                    <p class="card-texto">
                        Funções próprias para senhas ajudam a evitar que o sistema guarde a senha em texto puro.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>
<!-- fim: por que aprender criptografia -->
