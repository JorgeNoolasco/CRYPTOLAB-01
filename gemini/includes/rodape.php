<?php
/**
 * Arquivo: includes/rodape.php
 * Descrição: Renderiza o rodapé escuro (#171719) compartilhado pelas páginas do projeto,
 *            inclui o JavaScript do Bootstrap 5.3.3, o script principal e scripts extras.
 * Usado por: index.php, historia.php e demo-senha.php (via require)
 * Data: 2026-12-03
 */

// Garante lista vazia caso a página não informe scripts JavaScript adicionais.
$jsExtras = $jsExtras ?? [];
// Define se os links internos do rodapé precisam prefixar "index.php".
$paginaAtual = $paginaAtual ?? 'inicio';
$prefixoInicio = ($paginaAtual === 'inicio') ? '' : 'index.php';
?>
<!-- ===== SEÇÃO: Rodapé compartilhado ===== -->
<footer class="rodape-site">
    <div class="container-cripto">
        <div class="row g-4">
            <!-- Coluna 1: Logotipo sobre fundo branco e frase institucional do protótipo -->
            <div class="col-12 col-md-5 d-flex flex-column gap-3">
                <div class="rodape-caixa-logo">
                    <!-- loading="lazy" otimiza o carregamento de imagens fora da primeira dobra -->
                    <img src="assets/img/logo.png" alt="CRIPTO Laboratório" width="421" height="149" loading="lazy">
                </div>
                <p class="texto-body-sm rodape-texto-suave mb-0" style="max-width: 24rem;">
                    Plataforma educacional dedicada ao ensino acessível, visual e interativo de criptografia, segurança da informação e proteção de dados em sistemas web.
                </p>
            </div>

            <!-- Coluna 2: Links úteis para navegação direta incluindo a seção da equipe -->
            <div class="col-12 col-md-4 d-flex flex-column gap-1">
                <h3 class="texto-titulo-md text-white mb-2">Navegação</h3>
                <a href="historia.php" class="rodape-link">Linha do tempo histórica</a>
                <a href="demo-senha.php" class="rodape-link">Demonstração PHP de senhas</a>
                <a href="<?= htmlspecialchars($prefixoInicio . '#equipe', ENT_QUOTES, 'UTF-8') ?>" class="rodape-link">Equipe, créditos e referências</a>
            </div>

            <!-- Coluna 3: Identificação acadêmica exatamente como no protótipo -->
            <div class="col-12 col-md-3 d-flex flex-column gap-2">
                <h3 class="texto-titulo-md text-white mb-0">Identificação</h3>
                <p class="texto-label-lg text-white mb-0">SENAI | Grupo 03 | Criptografia</p>
                <p class="texto-body-sm rodape-texto-suave mb-0">
                    Projeto educacional — protótipo visual e interativo para fins de aprendizagem.
                </p>
            </div>
        </div>
    </div>
</footer>
<!-- fim: Rodapé compartilhado -->

<!-- Fecha o container estrutural aberto em includes/head.php -->
</div>

<!-- Bundle JavaScript do Bootstrap 5.3.3 (inclui Popper) via CDN jsDelivr -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script de comportamentos compartilhados (menu móvel e melhorias progressivas) -->
<script src="js/principal.js"></script>

<?php foreach ($jsExtras as $caminhoJs): // Carrega scripts específicos da página atual. ?>
    <script src="<?= htmlspecialchars($caminhoJs, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; // Fim dos scripts extras da página. ?>

</body>
</html>
