/* Arquivo: js/principal.js
   Função: controla a abertura e o fechamento da navegação em telas pequenas.
   Uso: carregado com defer por includes/scripts.php.
   Data: 2026-12-03.
*/

/**
 * Atualiza o estado do menu móvel e o informa aos leitores de tela.
 *
 * @param {HTMLButtonElement} botaoMenu Botão que abre ou fecha a navegação móvel.
 * @param {HTMLElement} painelMenu Painel que contém os links de navegação.
 * @returns {void} Não retorna valor; altera o estado visual e acessível do menu.
 */
function alternarMenuMovel(botaoMenu, painelMenu) {
    const menuEstaFechado = painelMenu.hidden; // Lê se o painel está oculto antes de alternar.
    painelMenu.hidden = !menuEstaFechado; // Mostra o menu quando estava oculto e o esconde no próximo clique.
    botaoMenu.setAttribute('aria-expanded', String(menuEstaFechado)); // Mantém o estado acessível sincronizado com o painel.
    botaoMenu.setAttribute('aria-label', menuEstaFechado ? 'Fechar menu de navegação' : 'Abrir menu de navegação'); // Explica a próxima ação do botão.
}

/**
 * Fecha o painel móvel e devolve o foco ao botão que o controla.
 *
 * @param {HTMLButtonElement} botaoMenu Botão que abre e fecha o painel.
 * @param {HTMLElement} painelMenu Painel que contém os links de navegação.
 * @returns {void} Não retorna valor; restaura o estado fechado e o foco do teclado.
 */
function fecharMenuMovel(botaoMenu, painelMenu) {
    painelMenu.hidden = true; // Oculta os links para retirá-los da navegação por teclado.
    botaoMenu.setAttribute('aria-expanded', 'false'); // Anuncia que o painel está fechado.
    botaoMenu.setAttribute('aria-label', 'Abrir menu de navegação'); // Atualiza o nome acessível para a próxima ação.
    botaoMenu.focus(); // Devolve o foco ao controle após o fechamento pelo teclado.
}

// Procura o botão uma vez, pois ele recebe os eventos de abertura e fechamento.
const botaoMenuMovel = document.querySelector('#botao-menu-mobile');
// Procura o painel uma vez, pois ele recebe os links controlados pelo botão.
const painelMenuMovel = document.querySelector('#menu-movel');

/**
 * Responde ao clique no botão do menu móvel.
 *
 * @returns {void} Não retorna valor; alterna a navegação móvel.
 */
function aoClicarBotaoMenu() {
    alternarMenuMovel(botaoMenuMovel, painelMenuMovel); // Reaproveita a mesma regra de estado do painel.
}

/**
 * Fecha a navegação depois que um destino do menu foi escolhido.
 *
 * @returns {void} Não retorna valor; fecha o painel e devolve o foco ao botão.
 */
function aoEscolherDestinoMenu() {
    fecharMenuMovel(botaoMenuMovel, painelMenuMovel); // Fecha a navegação após ativar um link.
}

/**
 * Fecha o menu quando a tecla Escape é pressionada.
 *
 * @param {KeyboardEvent} eventoTeclado Evento de teclado que contém a tecla pressionada.
 * @returns {void} Não retorna valor; fecha o menu apenas se Escape foi usado.
 */
function aoPressionarTeclaMenu(eventoTeclado) {
    if (eventoTeclado.key === 'Escape' && painelMenuMovel && !painelMenuMovel.hidden) { // Verifica a tecla e se o painel está aberto.
        fecharMenuMovel(botaoMenuMovel, painelMenuMovel); // Fecha o menu e devolve o foco ao botão.
    }
}

/**
 * Localiza os controles do menu e conecta os eventos de clique e teclado.
 *
 * @returns {void} Não retorna valor; prepara a navegação móvel quando os elementos existem.
 */
function inicializarMenuMovel() {
    if (!botaoMenuMovel || !painelMenuMovel) { // Evita erro em páginas sem navegação móvel.
        return; // Encerra a inicialização quando os controles não existem.
    }

    botaoMenuMovel.addEventListener('click', aoClicarBotaoMenu); // Liga o clique do botão à alternância do painel.

    // Percorre os links do painel para fechar o menu após uma escolha de navegação.
    for (const linkMenu of painelMenuMovel.querySelectorAll('a')) {
        linkMenu.addEventListener('click', aoEscolherDestinoMenu); // Fecha o painel ao ativar qualquer link.
    }

    document.addEventListener('keydown', aoPressionarTeclaMenu); // Escuta Escape para permitir fechar o menu pelo teclado.
}

inicializarMenuMovel(); // Prepara a navegação após o carregamento diferido deste arquivo.

/** Atualiza o indicador acessível do link que representa a seção atual da página inicial. */
function inicializarScrollSpy() {
    const links = Array.from(document.querySelectorAll('[data-nav-section]'));
    const secoes = links
        .map((link) => document.getElementById(link.dataset.navSection))
        .filter((secao) => secao instanceof HTMLElement);

    if (!links.length || !secoes.length || !('IntersectionObserver' in window)) return;

    const aplicarEstado = (id) => {
        links.forEach((link) => {
            if (link.dataset.navSection === id) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    };

    links.forEach((link) => {
        link.addEventListener('click', () => aplicarEstado(link.dataset.navSection));
    });

    const idInicial = window.location.href.split('#')[1]?.split('?')[0] ?? '';
    aplicarEstado(secoes.some((secao) => secao.id === idInicial) ? idInicial : 'inicio');

    const alturaCabecalho = document.querySelector('.site-header')?.getBoundingClientRect().height ?? 0;
    const observador = new IntersectionObserver((entradas) => {
        const visiveis = entradas
            .filter((entrada) => entrada.isIntersecting)
            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
        if (visiveis.length) aplicarEstado(visiveis[0].target.id);
    }, {
        rootMargin: `-${Math.ceil(alturaCabecalho)}px 0px -65% 0px`,
        threshold: 0,
    });

    secoes.forEach((secao) => observador.observe(secao));
}

inicializarScrollSpy();

// ===== COMO TESTAR =====
// 1. Com a janela abaixo de 1200px, clique no botão de menu: os seis links devem aparecer.
// 2. Com o menu aberto, escolha “História”: o painel deve fechar e o navegador deve abrir historia.php.
// 3. Abra o menu e pressione Escape: o painel deve fechar e o foco deve voltar ao botão.
