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
<!-- Controla apenas a preferência visual de tema, sem acessar operações criptográficas. -->
<script src="js/tema.js" defer></script>
<!-- A linha do tempo mantém apenas interação visual; o laboratório usa links processados no servidor. -->
<script src="js/linha-do-tempo.js" defer></script>
