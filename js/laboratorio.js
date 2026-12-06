/*
 * Arquivo: js/laboratorio.js
 * Função: controla a navegação por abas do painel de demonstrações do laboratório.
 * Uso: carregado por includes/scripts.php e ativado somente na página inicial.
 * Data: 2026-12-03.
 */

/**
 * Ativa uma aba e oculta os demais painéis do laboratório.
 *
 * @param {HTMLElement[]} abas Botões que identificam cada demonstração.
 * @param {HTMLElement[]} paineis Seções de conteúdo na mesma ordem das abas.
 * @param {number} indice Índice da demonstração escolhida.
 * @returns {void} Sincroniza seleção, ordem de teclado e visibilidade dos painéis.
 */
function selecionarDemoLaboratorio(abas, paineis, indice) {
    abas.forEach((aba, posicao) => { // Aplica estados complementares a todo o conjunto.
        const ativa = posicao === indice; // Marca a posição solicitada.
        aba.setAttribute('aria-selected', String(ativa)); // Anuncia a aba selecionada para tecnologia assistiva.
        aba.tabIndex = ativa ? 0 : -1; // Mantém apenas a aba ativa na sequência de Tab.
        paineis[posicao].hidden = !ativa; // Mostra o painel correspondente e esconde os demais.
    });
}

/**
 * Liga clique e teclas de direção às oito abas de demonstração.
 *
 * @returns {void} Inicializa o laboratório se o contêiner e os controles estiverem disponíveis.
 */
function inicializarAbasLaboratorio() {
    const raiz = document.querySelector('[data-laboratorio]'); // Localiza o componente na página inicial.
    if (!raiz) return; // Não cria ouvintes nas páginas História e demonstração PHP.
    const abas = Array.from(raiz.querySelectorAll('[data-aba-lab]')); // Lê os controles em sua ordem documental.
    // Segue o vínculo aria-controls para preservar a correspondência entre aba e painel.
    const paineis = abas.map((aba) => document.getElementById(aba.getAttribute('aria-controls')));
    const paineisDaRaiz = raiz.querySelectorAll('[data-painel-lab]'); // Confere todos os painéis antes de ligar os controles.
    if (!abas.length || paineisDaRaiz.length !== abas.length || paineis.some((painel) => !painel || !raiz.contains(painel))) return; // Evita estados incompletos caso o HTML seja alterado.
    abas.forEach((aba, indice) => { // Liga interação direta e navegação acessível.
        aba.addEventListener('click', () => selecionarDemoLaboratorio(abas, paineis, indice)); // Seleciona o painel após clique ou ativação padrão do botão.
        aba.addEventListener('keydown', (evento) => { // Implementa o padrão de setas de um conjunto de abas.
            let destino = indice; // Começa no botão que recebeu a tecla.
            if (evento.key === 'ArrowRight' || evento.key === 'ArrowDown') destino = (indice + 1) % abas.length; // Avança e circula para o começo.
            else if (evento.key === 'ArrowLeft' || evento.key === 'ArrowUp') destino = (indice - 1 + abas.length) % abas.length; // Volta e circula para o final.
            else if (evento.key === 'Home') destino = 0; // Move para o primeiro painel.
            else if (evento.key === 'End') destino = abas.length - 1; // Move para o último painel.
            else return; // Não intercepta outras teclas do navegador.
            evento.preventDefault(); // Evita que as setas rolem a página durante a navegação.
            selecionarDemoLaboratorio(abas, paineis, destino); // Sincroniza o painel e a aba ativa.
            abas[destino].focus(); // Mantém o foco visível sobre a escolha atual.
        });
    });
}

document.addEventListener('DOMContentLoaded', inicializarAbasLaboratorio); // Espera os painéis PHP antes de conectá-los.

// ===== COMO TESTAR =====
// 1. Clique em cada uma das oito abas: deve aparecer um único painel por vez.
// 2. Use setas esquerda/direita ou Home/End sobre uma aba para navegar pelo teclado.
// 3. Confira que o leitor de tela recebe aria-selected no botão e aria-labelledby no painel.
