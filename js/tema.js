/*
 * Arquivo: js/tema.js
 * Função: alterna e sincroniza a preferência visual clara ou escura.
 * Uso: carregado em todas as páginas por includes/scripts.php.
 */
(function () {
    'use strict';

    const chavePreferencia = 'cripto-laboratorio-tema';
    const seletores = document.querySelectorAll('[data-theme-toggle]');
    const preferenciaSistema = window.matchMedia('(prefers-color-scheme: dark)');

    function lerPreferencia() {
        try {
            const salva = localStorage.getItem(chavePreferencia);
            return salva === 'light' || salva === 'dark' ? salva : null;
        } catch (erro) {
            return null;
        }
    }

    function aplicarTema(tema, salvar) {
        const temaValido = tema === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', temaValido);

        seletores.forEach((botao) => {
            const modoEscuro = temaValido === 'dark';
            botao.setAttribute('aria-label', modoEscuro ? 'Ativar modo claro' : 'Ativar modo escuro');
            botao.setAttribute('aria-pressed', String(modoEscuro));
        });

        if (salvar) {
            try {
                localStorage.setItem(chavePreferencia, temaValido);
            } catch (erro) {
                // O tema continua aplicado nesta aba mesmo quando o navegador bloqueia armazenamento.
            }
        }
    }

    seletores.forEach((botao) => {
        botao.addEventListener('click', () => {
            const atual = document.documentElement.getAttribute('data-theme');
            aplicarTema(atual === 'dark' ? 'light' : 'dark', true);
        });
    });

    window.addEventListener('storage', (evento) => {
        if (evento.key !== chavePreferencia && evento.key !== null) return;
        const tema = evento.newValue === 'dark' || evento.newValue === 'light'
            ? evento.newValue
            : (preferenciaSistema.matches ? 'dark' : 'light');
        aplicarTema(tema, false);
    });

    preferenciaSistema.addEventListener('change', (evento) => {
        if (lerPreferencia() !== null) return;
        aplicarTema(evento.matches ? 'dark' : 'light', false);
    });

    aplicarTema(document.documentElement.getAttribute('data-theme'), false);
}());
