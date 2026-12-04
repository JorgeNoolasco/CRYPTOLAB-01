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

<!-- Carrega o JavaScript do Bootstrap na mesma versão fixada no cabeçalho. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- defer aguarda o HTML antes de ligar os controles interativos da página. -->
<script src="js/principal.js" defer></script>
<!-- Carrega primeiro as funções clássicas compartilhadas pelos exemplos históricos. -->
<script src="js/cripto/cesar.js" defer></script>
<script src="js/cripto/escitala.js" defer></script>
<script src="js/cripto/frequencia.js" defer></script>
<script src="js/cripto/enigma.js" defer></script>
<script src="js/cripto/diffie-hellman.js" defer></script>
<script src="js/cripto/rsa.js" defer></script>
<!-- AES e SHA usam Web Crypto, disponível em localhost ou HTTPS em navegadores compatíveis. -->
<script src="js/cripto/aes.js" defer></script>
<script src="js/cripto/sha256.js" defer></script>
<!-- Os controladores só se conectam quando seus contêineres existem nesta página. -->
<script src="js/laboratorio.js" defer></script>
<script src="js/quiz.js" defer></script>
<script src="js/linha-do-tempo.js" defer></script>
</body>
</html>
