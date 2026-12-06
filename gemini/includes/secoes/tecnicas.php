<?php
/**
 * Arquivo: includes/secoes/tecnicas.php
 * Descrição: Seção âncora #tecnicas da página inicial. Nesta Etapa 1 contém
 *            estrutura provisória para receber na Etapa 5 os tópicos 3.4 a 3.7
 *            (simétrica x assimétrica, hash, diferenças e HTTPS/TLS).
 * Usado por: index.php (via require)
 * Data: 2026-12-03
 */
?>
<!-- ===== SEÇÃO: Técnicas (âncora #tecnicas — conteúdo provisório Etapa 1) ===== -->
<section id="tecnicas" class="secao-padrao secao-clara" aria-labelledby="titulo-tecnicas">
    <div class="container-cripto d-flex flex-column gap-4">
        <!-- Cabeçalho da seção com título e descrição introdutória -->
        <div class="d-flex flex-column gap-2" style="max-width: 42rem;">
            <span class="selo-etapa texto-label-sm">Etapa 1 · Estrutura provisória</span>
            <h2 id="titulo-tecnicas" class="texto-headline-lg mb-0">
                Técnicas criptográficas e protocolos web
            </h2>
            <p class="texto-body-md texto-variante mb-0">
                Espaço reservado para as tabelas comparativas (simétrica × assimétrica e criptografia × codificação × hash), funções hash e funcionamento de HTTPS/TLS.
            </p>
        </div>

        <!-- Cartões provisórios representando os quatro blocos previstos para a Etapa 5 -->
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">vpn_key</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.4 Simétrica × Assimétrica</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 a tabela comparativa de chaves, velocidade, uso típico e exemplos (AES e RSA).
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">fingerprint</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.5 Funções hash</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 a explicação sobre determinismo, tamanho fixo, efeito avalanche e resistência à inversão.
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">compare_arrows</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.6 Criptografia × Codificação × Hash</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 a tabela de finalidade e reversibilidade (destacando que Base64 não protege dados).
                    </p>
                </article>
            </div>
            <div class="col">
                <article class="card-elevated">
                    <header class="d-flex align-items-center gap-3">
                        <div class="icone-caixa">
                            <span class="material-symbols-outlined" aria-hidden="true">https</span>
                        </div>
                        <h3 class="texto-titulo-md mb-0">3.7 HTTPS e TLS</h3>
                    </header>
                    <p class="texto-body-md texto-variante mb-0">
                        Receberá na Etapa 5 o diagrama didático de proteção da comunicação entre navegador e servidor.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>
<!-- fim: Técnicas -->
