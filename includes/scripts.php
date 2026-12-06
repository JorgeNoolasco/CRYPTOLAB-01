<?php
/*
 * Arquivo: includes/scripts.php
 * Função: carrega os scripts compartilhados de forma diferida.
 * Uso: incluído por includes/head.php antes da abertura do body.
 * Data: 2026-12-06.
 */
?>
<!-- Carrega o JavaScript do Bootstrap na mesma versão fixada no cabeçalho. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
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
<script src="js/linha-do-tempo.js" defer></script>
