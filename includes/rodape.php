<?php
/*
 * Arquivo: includes/rodape.php
 * Função: mostra a identificação institucional e encerra o documento HTML.
 * Uso: incluído depois do conteúdo principal em cada página.
 * Data: 2026-12-03.
 */
?>
<!-- ===== RODAPÉ INSTITUCIONAL ===== -->
<footer class="site-footer">
    <div class="site-container row g-4 align-items-start">
        <div class="col-12 col-md-7">
            <!-- O fundo claro mantém a logo legível na área escura do rodapé. -->
            <div class="footer-logo-wrap">
                <img src="assets/img/logo.png" width="213" height="68" alt="CRIPTO Laboratório">
            </div>
            <!-- Resume o objetivo educativo do projeto. -->
            <p class="footer-texto">
                Plataforma educacional dedicada ao ensino acessível, visual e interativo de criptografia,
                segurança da informação e proteção de dados em sistemas web.
            </p>
        </div>

        <div class="col-12 col-md-5">
            <h2 class="h6 text-white">Identificação</h2>
            <p class="mb-2 fw-semibold">SENAI | Grupo 03 | Criptografia</p>
            <p class="footer-texto mt-0">
                Projeto educacional — protótipo visual e interativo para fins de aprendizagem.
            </p>
            <!-- A seção final detalha a equipe sem adicionar item ao menu principal. -->
            <a class="footer-link" href="index.php#equipe">Conheça a equipe</a>
        </div>
    </div>
</footer>
<!-- fim: rodapé institucional -->

</body>

</html>
