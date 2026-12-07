<?php
/*
 * Arquivo: includes/cabecalho.php
 * Função: apresenta a marca, a navegação compartilhada e o controle do menu móvel.
 * Uso: incluído depois de includes/head.php em cada página.
 * Data: 2026-12-03.
 */

// Recebe o identificador da página para marcar o item de navegação atual.
$paginaAtual = $paginaAtual ?? 'inicio';

$itensNavegacao = [
    ['id' => 'inicio', 'rotulo' => 'Início'],
    ['id' => 'historia', 'rotulo' => 'História'],
    ['id' => 'aprenda', 'rotulo' => 'Aprenda'],
    ['id' => 'tecnicas', 'rotulo' => 'Técnicas'],
    ['id' => 'seguranca', 'rotulo' => 'Segurança'],
    ['id' => 'laboratorio', 'rotulo' => 'Laboratório'],
];

$linkNavegacao = static function (string $id) use ($paginaAtual): string {
    if ($id === 'historia' && $paginaAtual === 'historia') {
        return 'historia.php';
    }
    if ($id === 'laboratorio' && $paginaAtual === 'laboratorio') {
        return 'demo-senha.php';
    }
    return 'index.php#' . $id;
};

$estadoNavegacao = static function (string $id) use ($paginaAtual): string {
    if ($paginaAtual === 'inicio' && $id === 'inicio') {
        return 'aria-current="location"';
    }
    return $paginaAtual === $id ? 'aria-current="page"' : '';
};

$atributoScrollSpy = static fn (string $id): string => $paginaAtual === 'inicio'
    ? 'data-nav-section="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"'
    : '';
?>
<!-- ===== CABEÇALHO E NAVEGAÇÃO ===== -->
<header class="site-header">
    <!-- aria-label diferencia esta navegação principal dos outros menus da página. -->
    <nav class="navbar site-navbar" aria-label="Navegação principal">
        <div class="site-container d-flex align-items-center justify-content-between w-100">
            <!-- O link da marca retorna ao início do projeto. -->
            <a class="site-logo" href="index.php#inicio">
                <!-- Texto alternativo identifica a marca para leitores de tela. -->
                <img src="assets/img/logo.png" width="426" height="136" alt="CRIPTO Laboratório">
            </a>

            <!-- Links do desktop aparecem quando há largura para os seis itens do menu. -->
            <div class="desktop-navigation align-items-center gap-2">
                <ul class="navbar-nav site-nav flex-row align-items-center">
                    <?php foreach ($itensNavegacao as $itemNavegacao): ?>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="<?= htmlspecialchars($linkNavegacao($itemNavegacao['id']), ENT_QUOTES, 'UTF-8') ?>"
                                <?= $estadoNavegacao($itemNavegacao['id']) ?>
                                <?= $atributoScrollSpy($itemNavegacao['id']) ?>><?= htmlspecialchars($itemNavegacao['rotulo'], ENT_QUOTES, 'UTF-8') ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <!-- O botão principal leva à área prática sem criar um novo item de menu. -->
                <a class="botao-destaque ms-1" href="index.php#laboratorio">Explorar laboratório</a>
            </div>

            <!-- O botão só aparece em telas pequenas e abre o menu vertical. -->
            <!-- aria-expanded informa se o painel está aberto; aria-controls aponta para o painel controlado. -->
            <button
                class="botao-menu-mobile mobile-navigation-toggle d-inline-flex align-items-center justify-content-center"
                id="botao-menu-mobile"
                type="button"
                aria-label="Abrir menu de navegação"
                aria-expanded="false"
                aria-controls="menu-movel">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
        </div>

        <!-- O atributo hidden mantém os links fora da navegação até a abertura do menu. -->
        <div class="menu-movel" id="menu-movel" hidden>
            <!-- aria-label identifica a navegação móvel para leitores de tela. -->
            <nav class="site-container d-flex flex-column" aria-label="Navegação móvel">
                <?php foreach ($itensNavegacao as $itemNavegacao): ?>
                    <a class="nav-link"
                        href="<?= htmlspecialchars($linkNavegacao($itemNavegacao['id']), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $estadoNavegacao($itemNavegacao['id']) ?>
                        <?= $atributoScrollSpy($itemNavegacao['id']) ?>><?= htmlspecialchars($itemNavegacao['rotulo'], ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
            </nav>
            <!-- Repete a ação de destaque fora da lista principal de navegação. -->
            <div class="site-container pt-2">
                <a class="botao-destaque" href="index.php#laboratorio">Explorar laboratório</a>
            </div>
        </div>
    </nav>
</header>
<!-- fim: cabeçalho e navegação -->
