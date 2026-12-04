/*
 * Arquivo: js/cripto/enigma.js
 * Função: simula um rotor e refletor fixos para demonstrar a ideia da Enigma.
 * Uso: laboratório e exemplos históricos; não reproduz a máquina completa.
 * Data: 2026-12-03.
 */

// Ligações conhecidas de um rotor I e do refletor B usados nesta simplificação didática.
const fiosRotorEnigma = 'EKMFLGDQVZNTOWYHXUSPAIBRCJ';
const fiosRefletorEnigma = 'YRUHQSLDPXNGOKMIEBFZCWVJAT';

/**
 * Transforma uma posição do alfabeto usando um rotor, refletor e retorno pelo rotor inverso.
 *
 * @param {number} posicao Posição de entrada entre 0 e 25.
 * @param {number} giro Número de passos que representa a posição atual do rotor.
 * @returns {number} Posição cifrada entre 0 e 25.
 */
function transformarRotorEnigma(posicao, giro) {
    const deslocada = (posicao + giro) % 26; // Simula o giro mecânico antes de entrar no rotor.
    const atravessouIda = fiosRotorEnigma.charCodeAt(deslocada) - 65; // Segue os fios do rotor no sentido de ida.
    const refletida = fiosRefletorEnigma.charCodeAt(atravessouIda) - 65; // Reflete o sinal para outro contato.
    const retorno = fiosRotorEnigma.indexOf(String.fromCharCode(65 + refletida)); // Localiza o caminho inverso pelo mesmo rotor.
    return (retorno - giro + 26) % 26; // Desfaz o giro para obter a letra de saída.
}

/**
 * Cifra ou decifra com um rotor didático, avançando uma posição por letra.
 *
 * @param {string} texto Texto A–Z; sinais e espaços são preservados e não fazem o rotor girar.
 * @param {number} posicaoInicial Posição inicial do rotor, de 0 a 25.
 * @returns {string} Texto transformado; cada letra cifrada difere da entrada nesta configuração.
 */
function cifrarEnigmaDidatico(texto, posicaoInicial = 0) {
    const normalizado = normalizarTextoClassico(texto); // Simplifica o alfabeto para A–Z sem diacríticos.
    let posicaoRotor = ((Math.floor(Number(posicaoInicial)) % 26) + 26) % 26; // Normaliza o ponto de partida do rotor.
    return Array.from(normalizado, (caractere) => { // Mantém sinais e espaços na mesma posição.
        if (caractere < 'A' || caractere > 'Z') return caractere; // Letras fora de A–Z não são conectadas ao rotor.
        const entrada = caractere.charCodeAt(0) - 65; // Converte a tecla em posição do alfabeto.
        const saida = transformarRotorEnigma(entrada, posicaoRotor); // Atravessa ida, refletor e retorno.
        posicaoRotor = (posicaoRotor + 1) % 26; // Avança o rotor depois de cada letra.
        return String.fromCharCode(65 + saida); // Converte a posição de saída para uma letra.
    }).join(''); // Junta a mensagem cifrada ou decifrada.
}

/**
 * Liga a entrada de texto e a posição inicial à demonstração do rotor.
 *
 * @returns {void} Exibe o texto convertido com a configuração didática atual.
 */
function inicializarDemoEnigma() {
    const entrada = document.querySelector('#entrada-enigma'); // Texto que passará pelo rotor.
    const posicao = document.querySelector('#posicao-enigma'); // Controle para escolher o ponto inicial.
    const saida = document.querySelector('#resultado-enigma'); // Região onde será exibida a saída.
    if (!entrada || !posicao || !saida) return; // Não faz nada nas páginas sem a ferramenta.
    const atualizar = () => { // Recalcula o resultado depois de cada alteração.
        saida.textContent = cifrarEnigmaDidatico(entrada.value, Number(posicao.value)); // Reinicia a mesma configuração para que a operação seja reversível.
    };
    entrada.addEventListener('input', atualizar); // Acompanha alterações no texto de entrada.
    posicao.addEventListener('input', atualizar); // Acompanha alterações na posição do rotor.
    atualizar(); // Mostra o resultado inicial.
}

document.addEventListener('DOMContentLoaded', inicializarDemoEnigma); // Aguarda o HTML do painel.

// ===== COMO TESTAR =====
// 1. cifrarEnigmaDidatico('A') não deve retornar 'A' nesta configuração.
// 2. cifrarEnigmaDidatico(cifrarEnigmaDidatico('HELLO WORLD', 0), 0) deve retornar 'HELLO WORLD'.
// 3. No painel, altere texto ou posição inicial; a saída usa sempre o rotor didático de um rotor.
