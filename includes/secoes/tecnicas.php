<?php
/*
 * Arquivo: includes/secoes/tecnicas.php
 * Função: apresenta o tópico 3.7 sobre HTTPS e TLS.
 * Uso: incluído por index.php na âncora #tecnicas.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: técnicas ===== -->
<!-- aria-labelledby identifica esta seção com seu cabeçalho visível. -->
<section class="secao-conteudo secao-alternada" id="tecnicas" aria-labelledby="titulo-tecnicas">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Métodos e aplicações</p>
            <h2 class="titulo-secao" id="titulo-tecnicas">Técnicas criptográficas</h2>
            <p class="texto-apoio">Escolher a ferramenta correta depende do que precisa ser protegido e de como as chaves são administradas.</p>
        </header>

        <!-- ===== SUBSEÇÃO: HTTPS e TLS ===== -->
        <!-- aria-labelledby associa o diagrama ao título visível. -->
        <section class="bloco-tecnica" aria-labelledby="titulo-tls">
            <h3 class="h4 mb-2" id="titulo-tls">3.7 HTTPS e TLS</h3>
            <p class="texto-apoio mb-4">TLS autentica o servidor e protege os dados em trânsito entre navegador e site, conforme a configuração. O cadeado não comprova que o conteúdo do site é confiável.</p>
            <!-- SVG com título, descrição e rótulos torna o fluxo legível visualmente e por tecnologia assistiva. -->
            <svg class="diagrama-tls" viewBox="0 0 920 240" role="img" aria-labelledby="titulo-diagrama-tls descricao-diagrama-tls">
                <title id="titulo-diagrama-tls">Fluxo simplificado de conexão HTTPS</title>
                <desc id="descricao-diagrama-tls">Navegador e servidor autenticam parâmetros TLS, estabelecem chaves e enviam dados protegidos pelo canal.</desc>
                <rect class="diagrama-tls-caixa" x="24" y="70" width="210" height="100" rx="16"></rect>
                <text class="diagrama-tls-rotulo" x="129" y="125" text-anchor="middle">Navegador</text>
                <rect class="diagrama-tls-caixa" x="686" y="70" width="210" height="100" rx="16"></rect>
                <text class="diagrama-tls-rotulo" x="791" y="125" text-anchor="middle">Servidor HTTPS</text>
                <path class="diagrama-tls-linha" d="M250 94 H668"></path>
                <path class="diagrama-tls-seta" d="M650 84 L670 94 L650 104"></path>
                <path class="diagrama-tls-linha" d="M668 146 H250"></path>
                <path class="diagrama-tls-seta" d="M268 136 L248 146 L268 156"></path>
                <text class="diagrama-tls-nota" x="460" y="77" text-anchor="middle">negociação e autenticação</text>
                <text class="diagrama-tls-nota" x="460" y="174" text-anchor="middle">dados de sessão protegidos por chaves</text>
            </svg>
            <p class="nota-didatica mt-3 mb-0">A criptografia de transporte reduz escuta e alteração no caminho, mas não corrige senhas fracas, falhas de autorização ou código vulnerável no próprio site.</p>
        </section>
        <!-- fim: subseção HTTPS e TLS -->
    </div>
</section>
<!-- fim: técnicas -->
