<?php
/*
 * Arquivo: includes/secoes/tecnicas.php
 * Função: compara criptografia simétrica, assimétrica, hash, codificação e TLS.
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

        <!-- ===== SUBSEÇÃO: simétrica e assimétrica ===== -->
        <!-- aria-labelledby identifica a primeira comparação técnica. -->
        <section class="bloco-tecnica mb-5" aria-labelledby="titulo-tipos-cripto">
            <h3 class="h4 mb-3" id="titulo-tipos-cripto">3.4 Criptografia simétrica e assimétrica</h3>
            <div class="table-responsive tabela-wrap">
                <table class="table tabela-cripto align-middle mb-0">
                    <caption class="visually-hidden">Comparação entre criptografia simétrica e assimétrica.</caption>
                    <thead><tr><th scope="col">Aspecto</th><th scope="col">Simétrica</th><th scope="col">Assimétrica</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Chaves</th><td>Uma chave compartilhada cifra e decifra.</td><td>Um par de chaves pública e privada executa operações relacionadas.</td></tr>
                        <tr><th scope="row">Desempenho</th><td>Em geral é eficiente para grandes volumes de dados.</td><td>Em geral exige mais operações; é usada para tarefas de chave e assinatura.</td></tr>
                        <tr><th scope="row">Exemplos</th><td>AES-GCM para confidencialidade e integridade.</td><td>RSA e esquemas de curva elíptica, conforme protocolo e finalidade.</td></tr>
                        <tr><th scope="row">Desafio</th><td>Entregar a chave compartilhada de forma segura.</td><td>Validar a associação entre a chave pública e a identidade esperada.</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="nota-didatica mt-3 mb-0">Protocolos modernos combinam técnicas: uma negociação autenticada estabelece chaves e uma cifra simétrica protege os dados da sessão.</p>
        </section>
        <!-- fim: subseção simétrica e assimétrica -->

        <!-- ===== SUBSEÇÃO: função hash ===== -->
        <!-- aria-labelledby nomeia a explicação sobre resumo criptográfico. -->
        <section class="bloco-tecnica mb-5" aria-labelledby="titulo-hash">
            <div class="row g-4 align-items-stretch">
                <div class="col-12 col-lg-7">
                    <article class="card-elevated h-100">
                        <h3 class="h4" id="titulo-hash">3.5 Funções hash</h3>
                        <p>Uma função hash calcula um resumo de tamanho definido. Uma boa função criptográfica torna difícil encontrar uma mensagem que produza um resumo escolhido ou duas mensagens diferentes com o mesmo resumo.</p>
                        <ul class="lista-compacta mb-0">
                            <li>Uma pequena mudança na entrada deve alterar bastante o resumo.</li>
                            <li>O resumo tem tamanho fixo para um mesmo algoritmo.</li>
                            <li>Hash não é cifra: não existe uma chave de decifragem para recuperar a entrada.</li>
                            <li>SHA-256 serve para integridade e outras tarefas, mas sozinho é rápido demais para guardar senhas.</li>
                        </ul>
                    </article>
                </div>
                <div class="col-12 col-lg-5">
                    <aside class="painel-curiosidade h-100">
                        <h3 class="h5">Senhas precisam de outra abordagem</h3>
                        <p>Uma função específica como <code>password_hash()</code> aplica salt e um custo configurável para tornar cada tentativa mais cara.</p>
                        <a href="demo-senha.php">Veja password_hash() e password_verify() em PHP</a>
                    </aside>
                </div>
            </div>
        </section>
        <!-- fim: subseção função hash -->

        <!-- ===== SUBSEÇÃO: codificação, cifra e hash ===== -->
        <!-- aria-labelledby nomeia a tabela que esclarece três conceitos parecidos. -->
        <section class="bloco-tecnica mb-5" aria-labelledby="titulo-diferencas">
            <h3 class="h4 mb-3" id="titulo-diferencas">3.6 Codificação, criptografia e hash</h3>
            <div class="table-responsive tabela-wrap">
                <table class="table tabela-cripto align-middle mb-0">
                    <caption class="visually-hidden">Diferença de objetivo entre codificação, criptografia e hash.</caption>
                    <thead><tr><th scope="col">Operação</th><th scope="col">Objetivo</th><th scope="col">Usa segredo?</th><th scope="col">Exemplo</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Codificação</th><td>Representar dados em outro formato compatível.</td><td>Não</td><td>Base64 pode transportar bytes como texto.</td></tr>
                        <tr><th scope="row">Criptografia</th><td>Ocultar conteúdo de quem não tem a chave autorizada.</td><td>Sim</td><td>AES-GCM com chave mantida em segurança.</td></tr>
                        <tr><th scope="row">Hash</th><td>Gerar um resumo para comparação ou integridade.</td><td>Não</td><td>SHA-256; para senhas, use uma função específica.</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="aviso-provisorio mt-3 mb-0"><strong>Base64 não é segurança:</strong> qualquer pessoa pode reverter essa codificação sem uma chave secreta.</p>
        </section>
        <!-- fim: subseção codificação, cifra e hash -->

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
