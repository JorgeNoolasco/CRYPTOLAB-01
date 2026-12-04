<?php
/*
 * Arquivo: includes/secoes/equipe.php
 * Função: identifica instituição, turma, integrantes, funções e referências.
 * Uso: incluído por index.php antes do rodapé, fora do menu principal.
 * Data: 2026-12-03.
 */
?>
<!-- ===== SEÇÃO: equipe ===== -->
<!-- aria-labelledby identifica esta região pela chamada Equipe 03. -->
<section class="secao-conteudo secao-alternada" id="equipe" aria-labelledby="titulo-equipe">
    <div class="site-container">
        <header class="cabecalho-secao">
            <p class="eyebrow">Projeto de aprendizagem</p>
            <h2 class="titulo-secao" id="titulo-equipe">Equipe 03 — Criptografia</h2>
            <p class="texto-apoio">Trabalho educacional sobre fundamentos, história e aplicação da criptografia em sistemas web.</p>
        </header>

        <!-- ===== SUBSEÇÃO: identificação institucional ===== -->
        <!-- aria-labelledby separa a identificação acadêmica das funções da equipe. -->
        <section class="bloco-equipe mb-4" aria-labelledby="titulo-identificacao-equipe">
            <div class="equipe-cartao">
                <h3 class="h5" id="titulo-identificacao-equipe">Identificação</h3>
                <p class="mb-1"><strong>Instituição:</strong> SENAI Centro de Treinamento de Tecnologia da Informação</p>
                <p class="mb-1"><strong>Curso:</strong> Aprendizagem Industrial em Programação Web</p>
                <p class="mb-1"><strong>Turma:</strong> AI-APW-01-M-26-10495</p>
                <p class="mb-1"><strong>Orientador:</strong> Cláudio Iwakami</p>
                <p class="mb-0"><strong>Local e ano:</strong> Belo Horizonte, 2026</p>
            </div>
        </section>
        <!-- fim: identificação institucional -->

        <!-- ===== SUBSEÇÃO: integrantes ===== -->
        <!-- aria-labelledby associa os nomes às responsabilidades informadas no material de aprendizagem. -->
        <section class="bloco-equipe mb-4" aria-labelledby="titulo-integrantes">
            <h3 class="h4 mb-3" id="titulo-integrantes">Integrantes e contribuições</h3>
            <!-- CONFERIR: validar grafia dos nomes, funções, turma, orientador e atribuições com a equipe antes da entrega final. -->
            <div class="row row-cols-1 row-cols-md-3 g-3">
                <div class="col"><article class="card-elevated h-100"><h4 class="h5">Jorge Victor Nolasco de Souza</h4><p class="mb-0">Desenvolvimento da plataforma e das demonstrações práticas.</p></article></div>
                <div class="col"><article class="card-elevated h-100"><h4 class="h5">Maria Clara de Souza Cerqueira</h4><p class="mb-0">Pesquisa histórica, referências e coordenação do trabalho.</p></article></div>
                <div class="col"><article class="card-elevated h-100"><h4 class="h5">Maria Antonia Silva Moura Soares</h4><p class="mb-0">Pesquisa sobre segurança da informação e boas práticas.</p></article></div>
            </div>
        </section>
        <!-- fim: integrantes -->

        <!-- ===== SUBSEÇÃO: fontes e repositório ===== -->
        <!-- aria-labelledby nomeia os materiais de referência usados no desenvolvimento. -->
        <section class="bloco-equipe" aria-labelledby="titulo-fontes-equipe">
            <h3 class="h4 mb-3" id="titulo-fontes-equipe">Referências do projeto</h3>
            <ul class="lista-referencias">
                <li><a href="https://www.php.net/manual/pt_BR/function.password-hash.php" target="_blank" rel="noopener noreferrer">PHP Manual — password_hash()</a> (acesso em 03 dez. 2026).</li>
                <li><a href="https://www.php.net/manual/pt_BR/function.password-verify.php" target="_blank" rel="noopener noreferrer">PHP Manual — password_verify()</a> (acesso em 03 dez. 2026).</li>
                <li><a href="https://cartilha.cert.br/" target="_blank" rel="noopener noreferrer">CERT.br — Cartilha de Segurança para Internet</a> (acesso em 03 dez. 2026).</li>
                <li><a href="https://csrc.nist.gov/" target="_blank" rel="noopener noreferrer">NIST Computer Security Resource Center</a> (acesso em 03 dez. 2026).</li>
            </ul>
            <p class="mb-0">Repositório: <a href="https://github.com/JorgeNoolasco/CRYPTOLAB-01" target="_blank" rel="noopener noreferrer">github.com/JorgeNoolasco/CRYPTOLAB-01</a>.</p>
        </section>
        <!-- fim: fontes e repositório -->
    </div>
</section>
<!-- fim: equipe -->
