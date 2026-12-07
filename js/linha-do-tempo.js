/* Arquivo: js/linha-do-tempo.js
   Função: controla abas, foco e estado visual da linha do tempo.
   Uso: carregado por includes/scripts.php somente para navegação visual.
*/

function selecionarMarco(abas, paineis, indice, progresso, atualizarFragmento = true) {
    const indiceValido = Math.max(0, Math.min(indice, abas.length - 1));
    abas.forEach((aba, posicao) => {
        const ativa = posicao === indiceValido;
        aba.setAttribute('aria-selected', String(ativa));
        aba.tabIndex = ativa ? 0 : -1;
        paineis[posicao].hidden = !ativa;
        paineis[posicao].classList.toggle('is-ativo', ativa);
    });
    progresso.textContent = `Marco ${indiceValido + 1} de ${abas.length}`;
    if (atualizarFragmento) history.replaceState(null, '', `#${abas[indiceValido].dataset.marcoId}`);
}

function inicializarLinhaDoTempo() {
    const raiz = document.querySelector('[data-linha-do-tempo]');
    if (!raiz) return;

    const abas = Array.from(raiz.querySelectorAll('[role="tab"]'));
    const paineis = Array.from(raiz.querySelectorAll('[data-painel-marco]'));
    const progresso = raiz.querySelector('[data-progresso-marco]');
    if (!abas.length || abas.length !== paineis.length || !progresso) return;

    abas.forEach((aba, indice) => {
        aba.addEventListener('click', () => selecionarMarco(abas, paineis, indice, progresso));
        aba.addEventListener('keydown', (evento) => {
            let destino = indice;
            if (evento.key === 'ArrowRight' || evento.key === 'ArrowDown') destino = (indice + 1) % abas.length;
            else if (evento.key === 'ArrowLeft' || evento.key === 'ArrowUp') destino = (indice - 1 + abas.length) % abas.length;
            else if (evento.key === 'Home') destino = 0;
            else if (evento.key === 'End') destino = abas.length - 1;
            else return;
            evento.preventDefault();
            selecionarMarco(abas, paineis, destino, progresso);
            abas[destino].focus();
        });
    });

    raiz.querySelector('[data-marco-anterior]')?.addEventListener('click', () => {
        const atual = abas.findIndex((aba) => aba.getAttribute('aria-selected') === 'true');
        const anterior = Math.max(0, atual - 1);
        selecionarMarco(abas, paineis, anterior, progresso);
        abas[anterior].focus();
    });
    raiz.querySelector('[data-proximo-marco]')?.addEventListener('click', () => {
        const atual = abas.findIndex((aba) => aba.getAttribute('aria-selected') === 'true');
        const seguinte = Math.min(abas.length - 1, atual + 1);
        selecionarMarco(abas, paineis, seguinte, progresso);
        abas[seguinte].focus();
    });

    const idDaUrl = window.location.href.split('#')[1]?.split('?')[0] ?? '';
    const indiceInicial = abas.findIndex((aba) => aba.dataset.marcoId === idDaUrl);
    selecionarMarco(abas, paineis, indiceInicial >= 0 ? indiceInicial : 0, progresso, false);
}

document.addEventListener('DOMContentLoaded', inicializarLinhaDoTempo);
