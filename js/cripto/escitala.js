/*
 * Arquivo: js/cripto/escitala.js
 * Função: demonstra a transposição didática atribuída à escítala.
 * Uso: usado pelos marcadores históricos e pelo formulário do laboratório.
 * Data: 2026-12-03.
 */

/**
 * Organiza as letras em linhas e as lê por colunas, como uma transposição simples.
 *
 * @param {string} texto Mensagem de entrada; pontuação e espaços são ignorados.
 * @param {number} largura Número de letras por linha, usado aqui como diâmetro ilustrativo.
 * @returns {string} Símbolos lidos por coluna, sem espaços.
 */
function cifrarEscitala(texto, largura = 4) {
    const letras = normalizarTextoClassico(texto).replace(/[^A-Z]/g, ''); // Conserva só o alfabeto didático após remover acentos.
    const colunas = Math.max(2, Math.min(12, Math.floor(Number(largura) || 4))); // Restringe a largura para um exemplo manejável.
    let resultado = ''; // Acumula os símbolos lidos de cima para baixo em cada coluna.
    for (let coluna = 0; coluna < colunas; coluna += 1) { // Visita cada coluna do retângulo imaginário.
        for (let posicao = coluna; posicao < letras.length; posicao += colunas) { // Salta a uma linha seguinte mantendo a coluna.
            resultado += letras[posicao]; // Acrescenta o símbolo daquela posição.
        }
    }
    return resultado; // Devolve o texto transposto para o laboratório.
}

/**
 * Recompõe a mensagem lendo as colunas de um retângulo preenchido por linhas.
 *
 * @param {string} textoCifrado Símbolos transpostos pela função cifrarEscitala.
 * @param {number} largura Quantidade de colunas usada na cifra.
 * @returns {string} Mensagem recomposta sem espaços.
 */
function decifrarEscitala(textoCifrado, largura = 4) {
    const letras = normalizarTextoClassico(textoCifrado).replace(/[^A-Z]/g, ''); // Remove pontuação que a cifra didática não transporta.
    const colunas = Math.max(2, Math.min(12, Math.floor(Number(largura) || 4))); // Usa a mesma largura que orienta o preenchimento.
    const linhas = Math.ceil(letras.length / colunas); // Calcula quantas linhas inteiras ou parciais existiam.
    const linhasLongas = letras.length % colunas; // As primeiras colunas têm uma letra extra quando a grade não é retangular.
    const grade = Array.from({ length: linhas }, () => Array(colunas).fill('')); // Reserva uma grade vazia para reconstruir a ordem.
    let indice = 0; // Marca o próximo símbolo da entrada cifrada.
    for (let coluna = 0; coluna < colunas; coluna += 1) { // Preenche as colunas na ordem em que foram lidas.
        const altura = linhas - (linhasLongas > 0 && coluna >= linhasLongas ? 1 : 0); // Ajusta colunas finais que ficaram menores.
        for (let linha = 0; linha < altura; linha += 1) grade[linha][coluna] = letras[indice++]; // Devolve cada símbolo a sua célula.
    }
    return grade.map((linha) => linha.join('')).join(''); // Lê novamente por linhas para recuperar a ordem inicial.
}

/**
 * Prepara a demonstração da escítala e atualiza seus dois campos de resultado.
 *
 * @returns {void} Recalcula a transposição e a reconstrução da mensagem.
 */
function inicializarDemoEscitala() {
    const entrada = document.querySelector('#entrada-escitala'); // Localiza a mensagem didática.
    const largura = document.querySelector('#largura-escitala'); // Localiza a largura usada como chave demonstrativa.
    const resultado = document.querySelector('#resultado-escitala'); // Localiza os campos de saída.
    if (!entrada || !largura || !resultado) return; // Não cria trabalho em páginas sem este painel.
    const atualizar = () => { // Reusa os valores atuais em todas as saídas da ferramenta.
        const cifrado = cifrarEscitala(entrada.value, Number(largura.value)); // Faz a transposição por colunas.
        resultado.querySelector('[data-cifrado]').textContent = cifrado; // Exibe o texto reordenado.
        resultado.querySelector('[data-decifrado]').textContent = decifrarEscitala(cifrado, Number(largura.value)); // Confere a reconstrução com a mesma largura.
    };
    entrada.addEventListener('input', atualizar); // Atualiza durante a edição do texto.
    largura.addEventListener('input', atualizar); // Atualiza quando a largura da transposição muda.
    atualizar(); // Calcula o primeiro exemplo ao carregar o painel.
}

document.addEventListener('DOMContentLoaded', inicializarDemoEscitala); // Conecta controles depois que a página for criada.

// ===== COMO TESTAR =====
// 1. decifrarEscitala(cifrarEscitala('DEFENDER', 4), 4) deve retornar 'DEFENDER'.
// 2. cifrarEscitala('Criptografia segura', 5) deve produzir uma sequência de letras sem espaços.
// 3. No painel Escítala, mude largura e mensagem: a saída deve ser reordenada e recuperada.
