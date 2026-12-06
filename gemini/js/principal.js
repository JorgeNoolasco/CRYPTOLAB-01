/**
 * Arquivo: js/principal.js
 * Descrição: Controla comportamentos compartilhados de navegação no cliente, como
 *            o fechamento automático do menu móvel ao clicar em uma âncora da mesma
 *            página e a sincronização de atributos de acessibilidade.
 * Usado por: includes/rodape.php (carregado em todas as páginas)
 * Data: 2026-12-03
 */

/**
 * Fecha a gaveta de navegação móvel usando a API do Bootstrap Collapse.
 * O fechamento automático evita que o menu aberto cubra o título da seção após o clique.
 *
 * @param {HTMLElement} elementoMenu Elemento DOM da gaveta móvel (#mobile-menu).
 * @returns {boolean} Retorna true se a instância do Bootstrap existir e o menu for fechado; caso contrário, false.
 * @example
 * const fechou = fecharMenuMobile(document.getElementById('mobile-menu'));
 */
function fecharMenuMobile(elementoMenu) {
    // Verifica se o elemento foi encontrado e se o Bootstrap JS já está disponível na página.
    if (!elementoMenu || typeof window.bootstrap === 'undefined') {
        return false; // Sai sem erro caso a biblioteca ainda não esteja carregada.
    }

    // Verifica se o menu está visível no momento (classe "show" adicionada pelo Bootstrap).
    if (!elementoMenu.classList.contains('show')) {
        return false; // Não precisa fechar se já estiver recolhido.
    }

    // Obtém a instância existente ou cria uma nova sem alternar imediatamente (toggle: false).
    const instanciaCollapse = window.bootstrap.Collapse.getOrCreateInstance(elementoMenu, {
        toggle: false
    });

    // Recolhe a gaveta suavemente após a escolha do link.
    instanciaCollapse.hide();
    return true; // Informa que o fechamento foi executado.
}

/**
 * Atualiza o atributo aria-label do botão do menu móvel conforme o estado aberto/fechado.
 * Ajuda usuários de leitores de tela a saber se o clique abrirá ou fechará o menu.
 *
 * @param {HTMLElement} botaoMenu Botão que aciona o menu móvel (#mobile-menu-btn).
 * @param {boolean} estaAberto Indica se o menu móvel passou para o estado aberto.
 * @returns {string} O novo texto aplicado ao atributo aria-label.
 * @example
 * atualizarRotuloBotaoMenu(document.getElementById('mobile-menu-btn'), true);
 */
function atualizarRotuloBotaoMenu(botaoMenu, estaAberto) {
    // Define a descrição clara conforme o estado atual do menu.
    const novoRotulo = estaAberto ? 'Fechar menu de navegação' : 'Abrir menu de navegação';

    // Só altera o DOM se o botão realmente existir na página.
    if (botaoMenu) {
        botaoMenu.setAttribute('aria-label', novoRotulo);
    }

    return novoRotulo; // Retorna o rótulo aplicado para facilitar verificação em testes.
}

/**
 * Inicializa os ouvintes de evento do cabeçalho após o carregamento completo do DOM.
 * Garante que todos os elementos HTML existam antes de consultá-los.
 *
 * @returns {void}
 */
function inicializarNavegacaoCompartilhada() {
    // Seleciona a gaveta do menu móvel e o botão de alternância pelo ID oficial do protótipo.
    const menuMobile = document.getElementById('mobile-menu');
    const botaoMobile = document.getElementById('mobile-menu-btn');

    // Se algum dos elementos não estiver presente, encerra a inicialização com segurança.
    if (!menuMobile || !botaoMobile) {
        return;
    }

    // Atualiza o rótulo acessível sempre que o Bootstrap terminar de abrir o menu.
    menuMobile.addEventListener('shown.bs.collapse', function () {
        atualizarRotuloBotaoMenu(botaoMobile, true);
    });

    // Atualiza o rótulo acessível sempre que o Bootstrap terminar de fechar o menu.
    menuMobile.addEventListener('hidden.bs.collapse', function () {
        atualizarRotuloBotaoMenu(botaoMobile, false);
    });

    // Seleciona todos os links dentro da gaveta móvel para fechar o menu ao navegar para uma âncora.
    const linksMobile = menuMobile.querySelectorAll('a');

    // Percorre cada link e adiciona um ouvinte de clique.
    linksMobile.forEach(function (link) {
        link.addEventListener('click', function () {
            fecharMenuMobile(menuMobile);
        });
    });
}

// Registra a inicialização assim que a árvore DOM estiver pronta para manipulação.
document.addEventListener('DOMContentLoaded', inicializarNavegacaoCompartilhada);

// ===== COMO TESTAR =====
// 1. atualizarRotuloBotaoMenu(document.getElementById('mobile-menu-btn'), true)
//    -> esperado: retorna "Fechar menu de navegação" e atualiza o atributo aria-label.
// 2. atualizarRotuloBotaoMenu(document.getElementById('mobile-menu-btn'), false)
//    -> esperado: retorna "Abrir menu de navegação".
// 3. No navegador em largura <= 768px: abrir o menu, clicar em "Aprenda" -> menu recolhe sozinho ao rolar para #aprenda.
