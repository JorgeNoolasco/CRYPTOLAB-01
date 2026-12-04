/*
 * Arquivo: js/cripto/cesar.js
 * Função: normaliza texto clássico e cifra/decifra a Cifra de César.
 * Uso: carregado globalmente para o laboratório e a linha do tempo.
 * Data: 2026-12-03.
 */

/**
 * Remove diacríticos e converte para maiúsculas para trabalhar com o alfabeto A–Z.
 *
 * @param {string} texto Texto digitado pela pessoa.
 * @returns {string} Texto em maiúsculas com acentos removidos e sinais preservados.
 * @example normalizarTextoClassico('Criptografia segura!') // 'CRIPTOGRAFIA SEGURA!'
 */
function normalizarTextoClassico(texto) {
    return String(texto).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase(); // Decompõe acentos, remove marcas e conserva espaços/sinais.
}

/**
 * Aplica um deslocamento de César; valores negativos fazem a operação inversa.
 *
 * @param {string} texto Entrada em português ou texto cifrado.
 * @param {number} deslocamento Quantidade de posições; pode ser positiva ou negativa.
 * @returns {string} Texto normalizado com letras deslocadas e demais caracteres mantidos.
 */
function cifrarCesar(texto, deslocamento) {
    const normalizado = normalizarTextoClassico(texto); // Trata acentos antes de mapear o alfabeto latino básico.
    const passo = ((Number(deslocamento) % 26) + 26) % 26; // Mantém o passo entre 0 e 25 mesmo com valores negativos.
    return Array.from(normalizado, (caractere) => { // Processa cada símbolo sem descartar espaços ou pontuação.
        if (caractere < 'A' || caractere > 'Z') return caractere; // Copia sinais e caracteres que não pertencem a A–Z.
        const indice = caractere.charCodeAt(0) - 65; // Converte A–Z para a faixa numérica de 0 a 25.
        return String.fromCharCode(65 + ((indice + passo) % 26)); // Soma o deslocamento e volta ao início do alfabeto.
    }).join(''); // Remonta o texto para exibição.
}

/**
 * Liga os campos da demonstração interativa de César.
 *
 * @returns {void} Atualiza cifra e decifra sempre que texto ou chave mudarem.
 */
function inicializarDemoCesar() {
    const texto = document.querySelector('#entrada-cesar'); // Localiza o campo de texto da ferramenta.
    const chave = document.querySelector('#chave-cesar'); // Localiza o controle do deslocamento.
    const valorChave = document.querySelector('#valor-chave-cesar'); // Exibe o valor numérico atual da chave.
    const resultado = document.querySelector('#resultado-cesar'); // Mostra os dois resultados calculados.
    if (!texto || !chave || !valorChave || !resultado) return; // Mantém a função inofensiva em páginas sem a ferramenta.
    const atualizar = () => { // Recalcula os exemplos a partir dos valores mais recentes.
        const passo = Number(chave.value); // Converte a chave de texto do controle para número.
        valorChave.textContent = String(passo); // Mantém a etiqueta visível sincronizada com o controle.
        resultado.querySelector('[data-cifrado]').textContent = cifrarCesar(texto.value, passo); // Calcula o sentido de cifra.
        resultado.querySelector('[data-decifrado]').textContent = cifrarCesar(texto.value, -passo); // Calcula o sentido inverso.
    };
    texto.addEventListener('input', atualizar); // Atualiza enquanto o texto é editado.
    chave.addEventListener('input', atualizar); // Atualiza ao mover o deslocamento.
    atualizar(); // Preenche resultados iniciais sem exigir uma primeira interação.
}

/**
 * Preenche exemplos de César usados em cartões teóricos fora do laboratório.
 *
 * @returns {void} Calcula cada saída com a mesma função usada no controle interativo.
 */
function inicializarExemplosCesar() {
    document.querySelectorAll('[data-exemplo-cesar]').forEach((campoSaida) => { // Procura saídas marcadas no texto teórico.
        const entrada = campoSaida.dataset.exemploCesar ?? ''; // Lê a mensagem de demonstração registrada no atributo.
        const chave = Number(campoSaida.dataset.deslocamento ?? 0); // Lê o deslocamento associado àquele exemplo.
        campoSaida.textContent = cifrarCesar(entrada, chave); // Calcula o resultado em vez de copiá-lo como texto fixo.
    });
}

/**
 * Sincroniza etiquetas textuais com os controles de deslocamento range.
 *
 * @returns {void} Atualiza outputs sem usar manipuladores JavaScript embutidos no HTML.
 */
function inicializarEtiquetasDeslocamento() {
    document.querySelectorAll('[data-controle-range][data-saida-range]').forEach((controle) => { // Procura ranges que declaram seu output associado.
        const campoSaida = document.querySelector(`#${controle.dataset.saidaRange}`); // Localiza o output relacionado pelo identificador informado.
        if (!campoSaida) return; // Evita erro se o controle não tiver um output correspondente.
        const atualizar = () => { campoSaida.value = controle.value; }; // Copia o valor atual para a etiqueta visível.
        controle.addEventListener('input', atualizar); // Atualiza durante o movimento do controle.
        atualizar(); // Preenche a etiqueta no primeiro carregamento.
    });
}

document.addEventListener('DOMContentLoaded', inicializarDemoCesar); // Aguarda o painel do laboratório estar no documento.
document.addEventListener('DOMContentLoaded', inicializarExemplosCesar); // Preenche o resultado teórico a partir da função de cifra.
document.addEventListener('DOMContentLoaded', inicializarEtiquetasDeslocamento); // Sincroniza saída textual do controle de escítala.

// ===== COMO TESTAR =====
// 1. cifrarCesar('SEGURANCA', 3) deve retornar 'VHJXUDQFD'.
// 2. cifrarCesar(cifrarCesar('Olá, mundo!', 3), -3) deve retornar 'OLA, MUNDO!'.
// 3. No painel César, altere o texto e o deslocamento: cifra e decifra acompanham a entrada.
