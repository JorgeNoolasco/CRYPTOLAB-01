<?php
/*
 * Arquivo: includes/secoes/aprenda.php
 * Função: introduz criptografia, a cifra de César e o vocabulário da plataforma.
 * Uso: incluído por index.php na âncora #aprenda.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: aprenda ===== -->
<!-- aria-labelledby identifica esta região por seu título principal. -->
<section class="secao-conteudo" id="aprenda" aria-labelledby="titulo-aprenda">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Fundamentos</p>
            <h2 class="titulo-secao" id="titulo-aprenda">Aprenda os conceitos essenciais</h2>
            <p class="texto-apoio">Criptografia transforma informações para que só as partes autorizadas possam entendê-las ou verificá-las, conforme a técnica usada.</p>
        </header>

        <!-- ===== SUBSEÇÃO: conceito e origem ===== -->
        <!-- aria-labelledby distingue a explicação introdutória dentro da seção Aprenda. -->
        <section class="bloco-aprenda mb-4" aria-labelledby="titulo-conceito-cripto">
            <div class="row g-4 align-items-stretch">
                <div class="col-12 col-lg-7">
                    <article class="card-elevated h-100">
                        <h3 class="h4" id="titulo-conceito-cripto">3.1 O que é criptografia?</h3>
                        <p>A criptografia reúne métodos para transformar dados de modo controlado. Uma cifra usa uma chave para converter texto legível em texto cifrado e, quando permitido, recuperar o original.</p>
                        <p class="mb-0">Ela é estudada há séculos, mas os sistemas atuais combinam matemática, algoritmos padronizados, protocolos e gestão de chaves. Um algoritmo conhecido pode ser seguro quando a chave e a implementação são protegidas corretamente.</p>
                    </article>
                </div>
                <div class="col-12 col-lg-5">
                    <aside class="painel-curiosidade h-100">
                        <span class="material-symbols-outlined icone-destaque" aria-hidden="true">lightbulb</span>
                        <h3 class="h5">Uma ideia central</h3>
                        <p class="mb-0">A chave controla a transformação. O algoritmo descreve as regras; a chave escolhe uma configuração entre as possibilidades previstas.</p>
                    </aside>
                </div>
            </div>
        </section>
        <!-- fim: subseção conceito e origem -->

        <!-- ===== SUBSEÇÃO: Cifra de César ===== -->
        <!-- aria-labelledby nomeia o exemplo que acompanha o conceito. -->
        <section class="bloco-aprenda mb-4" aria-labelledby="titulo-cesar-aprenda">
            <article class="card-elevated">
                <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
                    <div>
                        <p class="eyebrow">Substituição clássica</p>
                        <h3 class="h4" id="titulo-cesar-aprenda">3.2 Cifra de César</h3>
                        <p class="mb-0">Cada letra se desloca o mesmo número de posições. Com chave 3, A vira D, B vira E e a sequência volta ao início depois de Z.</p>
                    </div>
                    <a class="botao-secundario flex-shrink-0" href="historia.php#cesar">Ver o marco histórico</a>
                </div>
                <p class="resultado-demo mt-3 mb-0">Com chave 3: <code>SEGURANCA</code> → <code data-exemplo-cesar="SEGURANCA" data-deslocamento="3">calculando…</code></p>
                <p class="nota-didatica mt-3 mb-0">Essa cifra tem poucas chaves e não deve proteger informações reais. No laboratório, experimente todos os deslocamentos e observe a análise de frequência.</p>
            </article>
        </section>
        <!-- fim: subseção Cifra de César -->

        <!-- ===== SUBSEÇÃO: glossário ===== -->
        <!-- aria-labelledby associa a lista de definições a um título visível. -->
        <section class="bloco-aprenda" aria-labelledby="titulo-glossario">
            <h3 class="h4 mb-3" id="titulo-glossario">Glossário essencial</h3>
            <dl class="glossario-grade">
                <div><dt>Cifra</dt><dd>Transformação que usa uma chave para converter e recuperar uma mensagem.</dd></div>
                <div><dt>Chave</dt><dd>Valor que controla uma cifra ou participa de uma operação criptográfica.</dd></div>
                <div><dt>Texto claro</dt><dd>Mensagem legível antes da cifra ou depois de uma decifragem autorizada.</dd></div>
                <div><dt>Texto cifrado</dt><dd>Resultado da cifra, que deve ser difícil de compreender sem a chave.</dd></div>
                <div><dt>Hash</dt><dd>Resumo de tamanho fixo calculado a partir de dados; não foi projetado para ser revertido.</dd></div>
                <div><dt>Salt</dt><dd>Valor aleatório associado ao hash de cada senha para que senhas iguais produzam resultados diferentes.</dd></div>
            </dl>
        </section>
        <!-- fim: subseção glossário -->
    </div>
</section>
<!-- fim: aprenda -->
