<?php
/*
 * Arquivo: includes/secoes/seguranca.php
 * Função: relaciona criptografia à tríade CIA e a práticas seguras na web.
 * Uso: incluído por index.php na âncora #seguranca.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: segurança ===== -->
<!-- aria-labelledby associa o bloco ao cabeçalho Segurança. -->
<section class="secao-conteudo secao-alternada" id="seguranca" aria-labelledby="titulo-seguranca">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Proteção da informação</p>
            <h2 class="titulo-secao" id="titulo-seguranca">Segurança é um conjunto de práticas</h2>
            <p class="texto-apoio">Criptografia ajuda a proteger informações, mas precisa trabalhar junto com desenvolvimento seguro, controles de acesso e cuidado com dados.</p>
        </header>

        <!-- ===== SUBSEÇÃO: tríade CIA ===== -->
        <!-- aria-labelledby nomeia os três princípios de segurança da informação. -->
        <section class="bloco-seguranca mb-5" aria-labelledby="titulo-cia">
            <h3 class="h4 mb-3" id="titulo-cia">3.8 e 4.1 Confidencialidade, integridade e disponibilidade</h3>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                <div class="col"><article class="card-elevated h-100"><span class="material-symbols-outlined icone-destaque" aria-hidden="true">visibility_off</span><h4 class="h5">Confidencialidade</h4><p class="mb-0">A informação só deve ser acessada por pessoas e sistemas autorizados. Criptografia pode ajudar a protegê-la.</p></article></div>
                <div class="col"><article class="card-elevated h-100"><span class="material-symbols-outlined icone-destaque" aria-hidden="true">verified_user</span><h4 class="h5">Integridade</h4><p class="mb-0">Alterações precisam ser detectadas ou controladas. Códigos de autenticação e assinaturas podem contribuir.</p></article></div>
                <div class="col"><article class="card-elevated h-100"><span class="material-symbols-outlined icone-destaque" aria-hidden="true">schedule</span><h4 class="h5">Disponibilidade</h4><p class="mb-0">Pessoas autorizadas precisam conseguir usar os serviços e dados quando necessário.</p></article></div>
            </div>
        </section>
        <!-- fim: subseção tríade CIA -->

        <!-- ===== SUBSEÇÃO: riscos comuns ===== -->
        <!-- aria-labelledby identifica o conjunto de riscos citados na situação de aprendizagem. -->
        <section class="bloco-seguranca mb-5" aria-labelledby="titulo-riscos-web">
            <div class="row g-4 align-items-stretch">
                <div class="col-12 col-lg-6">
                    <article class="card-elevated h-100">
                        <h3 class="h4" id="titulo-riscos-web">4.2 Riscos em aplicações web</h3>
                        <p>No cenário SecureWeb, relacione cada ameaça ao dado afetado, ao impacto possível e a uma medida preventiva.</p>
                        <ul class="lista-compacta mb-0">
                            <li><strong>Phishing:</strong> páginas ou mensagens enganosas tentam obter credenciais.</li>
                            <li><strong>Injeção:</strong> entradas não tratadas alteram consultas ou comandos.</li>
                            <li><strong>Exposição de dados:</strong> respostas, logs ou permissões revelam informação desnecessária.</li>
                            <li><strong>Reuso de senhas:</strong> uma credencial vazada pode abrir outras contas.</li>
                            <li><strong>Falha de autorização:</strong> usuários acessam recursos que deveriam estar restritos.</li>
                        </ul>
                    </article>
                </div>
                <div class="col-12 col-lg-6">
                    <aside class="painel-curiosidade h-100">
                        <h3 class="h5">Criptografia não resolve tudo</h3>
                        <p class="mb-0">HTTPS protege o tráfego durante o transporte, mas não torna confiável um pedido de senha por phishing nem impede uma aplicação de exibir dados a quem não deveria.</p>
                    </aside>
                </div>
            </div>
        </section>
        <!-- fim: subseção riscos web -->

        <!-- ===== SUBSEÇÃO: hábitos e ética ===== -->
        <!-- aria-labelledby associa as recomendações ao subtítulo de boas práticas. -->
        <section class="bloco-seguranca" aria-labelledby="titulo-praticas">
            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    <article class="card-elevated h-100">
                        <h3 class="h4" id="titulo-praticas">4.3 Práticas para quem está começando</h3>
                        <ul class="lista-compacta mb-0">
                            <li>Use senhas longas e únicas; um gerenciador de senhas ajuda a não reutilizá-las.</li>
                            <li>Ative autenticação multifator quando disponível.</li>
                            <li>Confira o domínio antes de inserir credenciais e desconfie de pedidos inesperados.</li>
                            <li>Use consultas parametrizadas e valide entradas no servidor.</li>
                            <li>Guarde senhas com <code>password_hash()</code>, confira com <code>password_verify()</code> e proteja a base de dados.</li>
                            <li>Atualize dependências e aplique o menor privilégio necessário.</li>
                        </ul>
                    </article>
                </div>
                <div class="col-12 col-lg-5">
                    <aside class="painel-curiosidade h-100">
                        <h3 class="h5">Ética profissional</h3>
                        <p>Teste apenas sistemas para os quais você tem autorização. Registre o que observou, preserve informações pessoais e comunique falhas pelos canais adequados.</p>
                        <a href="demo-senha.php">Revisar a demonstração de senhas fictícias</a>
                    </aside>
                </div>
            </div>
        </section>
        <!-- fim: subseção hábitos e ética -->
    </div>
</section>
<!-- fim: segurança -->
