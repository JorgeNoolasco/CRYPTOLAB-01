<?php
/**
 * Arquivo: includes/cabecalho.php
 * Descrição: Renderiza o cabeçalho fixo (sticky) compartilhado pelas páginas do site,
 *            com logotipo, os 7 itens de navegação e o menu móvel via Bootstrap Collapse.
 * Usado por: index.php, historia.php e demo-senha.php (via require)
 * Data: 2026-12-03
 */

// Identificador da página atual para aplicar aria-current="page" e destaque vermelho.
$paginaAtual = $paginaAtual ?? 'inicio';

// Prefixo das âncoras: na página inicial usa "#secao" para rolagem direta; nas demais aponta para "index.php#secao".
$prefixoInicio = ($paginaAtual === 'inicio') ? '' : 'index.php';

// Lista fixa dos 7 itens de navegação exigidos pelo protótipo aprovado.
$itensNavegacao = [
    [
        'chave'  => 'inicio', // Chave usada para detectar se a página Início está ativa.
        'rotulo' => 'Início', // Texto exibido no link do menu.
        'href'   => 'index.php', // Destino da página inicial.
    ],
    [
        'chave'  => 'historia', // Chave usada para detectar se a página História está ativa.
        'rotulo' => 'História', // Texto exibido no menu conforme protótipo mobile/requisito.
        'href'   => 'historia.php', // Destino da linha do tempo interativa.
    ],
    [
        'chave'  => 'aprenda',
        'rotulo' => 'Aprenda',
        'href'   => $prefixoInicio . '#aprenda', // Âncora da seção de fundamentos na página inicial.
    ],
    [
        'chave'  => 'tecnicas',
        'rotulo' => 'Técnicas',
        'href'   => $prefixoInicio . '#tecnicas', // Âncora da seção de técnicas criptográficas.
    ],
    [
        'chave'  => 'laboratorio',
        'rotulo' => 'Laboratório',
        'href'   => $prefixoInicio . '#laboratorio', // Âncora da seção de demonstrações práticas.
    ],
    [
        'chave'  => 'seguranca',
        'rotulo' => 'Segurança',
        'href'   => $prefixoInicio . '#seguranca', // Âncora da seção de segurança web e boas práticas.
    ],
    [
        'chave'  => 'quiz',
        'rotulo' => 'Quiz',
        'href'   => $prefixoInicio . '#quiz', // Âncora do exercício de fixação com 5 questões.
    ],
];
?>
<!-- ===== SEÇÃO: Cabeçalho compartilhado ===== -->
<header class="cabecalho-site">
    <div class="container-cripto cabecalho-barra">
        <!-- Link da marca que retorna sempre à página inicial -->
        <a href="index.php" class="cabecalho-logo">
            <!-- Dimensões reais (421x149) preservam proporção e evitam deslocamento de layout -->
            <img src="assets/img/logo.png" alt="CRIPTO Laboratório" width="421" height="149">
        </a>

        <!-- Navegação principal visível em telas grandes (lg+) -->
        <nav aria-label="Navegação principal" class="navegacao-desktop">
            <?php foreach ($itensNavegacao as $item): // Percorre os 7 itens oficiais do menu. ?>
                <?php
                // Verifica se o item corresponde à página atualmente aberta.
                $estaAtivo = ($paginaAtual === $item['chave']);
                // Monta a classe CSS adicionando "ativo" somente no item da página atual.
                $classeLink = $estaAtivo ? 'link-menu ativo' : 'link-menu';
                ?>
                <a
                    href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= $classeLink ?>"
                    <?= $estaAtivo ? 'aria-current="page"' : '' /* Indica a página atual para leitores de tela */ ?>
                >
                    <?= htmlspecialchars($item['rotulo'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; // Fim do laço de links do menu desktop. ?>
        </nav>

        <!-- Área direita com botão de abertura do menu móvel via Bootstrap Collapse -->
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <!-- Atributos data-bs-* acionam o componente Collapse do Bootstrap sem JS manual -->
            <button
                id="mobile-menu-btn"
                type="button"
                class="botao-menu-mobile"
                data-bs-toggle="collapse"
                data-bs-target="#mobile-menu"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Abrir menu de navegação"
            >
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Gaveta móvel (drawer) controlada pelo Bootstrap Collapse em telas menores que 992px -->
    <div id="mobile-menu" class="collapse d-lg-none gaveta-mobile">
        <nav aria-label="Navegação móvel" class="container-cripto gaveta-mobile-lista">
            <?php foreach ($itensNavegacao as $item): // Repete os mesmos 7 itens para manter consistência no mobile. ?>
                <?php
                // Marca visualmente o item ativo no menu móvel também.
                $estaAtivo = ($paginaAtual === $item['chave']);
                $classeMobile = $estaAtivo ? 'link-menu-mobile ativo' : 'link-menu-mobile';
                ?>
                <a
                    href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= $classeMobile ?>"
                    <?= $estaAtivo ? 'aria-current="page"' : '' ?>
                >
                    <?= htmlspecialchars($item['rotulo'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; // Fim do laço de links do menu móvel. ?>
        </nav>
    </div>
</header>
<!-- fim: Cabeçalho compartilhado -->
