/*
 * Arquivo: js/quiz.js
 * Função: fornece feedback imediato, pontuação e gabarito para o quiz de cinco perguntas.
 * Uso: carregado por includes/rodape.php; só conecta quando há um elemento data-quiz.
 * Data: 2026-12-03.
 */

/**
 * Atualiza a contagem de respostas e a pontuação atual do questionário.
 *
 * @param {HTMLElement[]} perguntas Conjunto de perguntas que contém a alternativa correta.
 * @param {HTMLElement} campoPontuacao Texto de estado anunciado após cada resposta.
 * @param {HTMLElement} gabarito Painel que aparece depois da última pergunta respondida.
 * @returns {void} Exibe pontuação parcial ou abre o gabarito comentado.
 */
function atualizarPontuacaoQuiz(perguntas, campoPontuacao, gabarito) {
    const respondidas = perguntas.filter((pergunta) => pergunta.querySelector('input[type="radio"]:checked')); // Conta apenas questões que receberam uma escolha.
    const corretas = respondidas.filter((pergunta) => Number(pergunta.dataset.correta) === Number(pergunta.querySelector('input[type="radio"]:checked').value)); // Conta alternativas selecionadas com o índice correto.
    campoPontuacao.textContent = `Respondidas: ${respondidas.length} de ${perguntas.length}. Acertos até agora: ${corretas.length}.`; // Atualiza os números que a pessoa acompanha.
    if (respondidas.length === perguntas.length) { // Libera o resumo apenas depois de todas as questões terem resposta.
        gabarito.hidden = false; // Inclui o gabarito na árvore acessível ao final da atividade.
        gabarito.querySelector('[data-resultado-final]').textContent = `Você acertou ${corretas.length} de ${perguntas.length} questões.`; // Apresenta o total final.
    }
}

/**
 * Conecta as alternativas de cada questão ao seu feedback e à pontuação.
 *
 * @returns {void} Prepara o quiz quando a seção existe nesta página.
 */
function inicializarQuiz() {
    const raiz = document.querySelector('[data-quiz]'); // Localiza o conjunto de perguntas criado pelo PHP.
    if (!raiz) return; // Evita procurar campos em páginas que não incluem o questionário.
    const perguntas = Array.from(raiz.querySelectorAll('[data-pergunta]')); // Mantém a ordem dos itens para pontuação e gabarito.
    const pontuacao = raiz.querySelector('[data-pontuacao]'); // Localiza a linha de progresso e pontuação.
    const gabarito = raiz.querySelector('[data-gabarito]'); // Localiza o painel final inicialmente oculto.
    if (!perguntas.length || !pontuacao || !gabarito) return; // Confere os elementos essenciais antes de ligar eventos.

    perguntas.forEach((pergunta) => { // Liga um evento para cada grupo de alternativas.
        const alternativas = pergunta.querySelectorAll('input[type="radio"]'); // Seleciona as opções que pertencem a esta pergunta.
        alternativas.forEach((alternativa) => { // Liga o mesmo feedback para cada escolha possível.
            alternativa.addEventListener('change', () => { // Reage quando uma pessoa escolhe ou troca a alternativa.
                const estaCorreta = Number(alternativa.value) === Number(pergunta.dataset.correta); // Compara o índice escolhido ao gabarito gerado no HTML.
                const feedback = pergunta.querySelector('[data-feedback]'); // Seleciona a mensagem da pergunta atual.
                const explicacao = pergunta.querySelector('[data-explicacao]'); // Seleciona a explicação associada à pergunta.
                feedback.textContent = estaCorreta ? 'Resposta correta.' : 'Resposta incorreta. Confira a explicação e tente outra alternativa.'; // Entrega retorno imediato e objetivo.
                feedback.classList.toggle('quiz-correto', estaCorreta); // Aplica cor de acerto junto ao texto.
                feedback.classList.toggle('quiz-incorreto', !estaCorreta); // Aplica cor de erro junto ao texto.
                explicacao.hidden = false; // Exibe o motivo depois da primeira resposta.
                atualizarPontuacaoQuiz(perguntas, pontuacao, gabarito); // Recalcula pontos e conclusão, inclusive ao trocar uma escolha.
            });
        });
    });
}

document.addEventListener('DOMContentLoaded', inicializarQuiz); // Aguarda os controles das perguntas criados pelo PHP.

// ===== COMO TESTAR =====
// 1. Escolha uma opção na questão 1: o feedback verde ou vermelho deve aparecer imediatamente.
// 2. Troque uma resposta: a mensagem e a pontuação devem refletir a escolha atual.
// 3. Responda as cinco questões: o total e o gabarito comentado devem ficar visíveis.
