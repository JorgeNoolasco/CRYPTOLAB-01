/*
 * Arquivo: js/cripto/diffie-hellman.js
 * Função: demonstra acordo de segredo Diffie–Hellman com números pequenos.
 * Uso: painel do laboratório e mini exemplo da linha histórica.
 * Data: 2026-12-03.
 */

/**
 * Calcula potência modular com exponenciação rápida para inteiros pequenos.
 *
 * @param {number} base Número que será elevado.
 * @param {number} expoente Expoente privado ou de exemplo.
 * @param {number} modulo Módulo público usado nas contas.
 * @returns {number} Resto da potência dividida pelo módulo.
 */
function potenciaModularPequena(base, expoente, modulo) {
    let resultado = 1; // A potência acumulada começa em 1.
    let fator = ((base % modulo) + modulo) % modulo; // Reduz a base antes de iniciar as multiplicações.
    let potencia = Math.floor(expoente); // Mantém expoente inteiro para a repetição binária.
    while (potencia > 0) { // Consome os bits do expoente até a potência chegar a zero.
        if (potencia % 2 === 1) resultado = (resultado * fator) % modulo; // Multiplica o fator quando o bit atual vale um.
        fator = (fator * fator) % modulo; // Eleva o fator ao quadrado para o próximo bit.
        potencia = Math.floor(potencia / 2); // Avança uma posição na representação binária.
    }
    return resultado; // Devolve a potência já reduzida, sem números grandes intermediários.
}

/**
 * Confere se o módulo pequeno do exemplo é primo.
 *
 * @param {number} valor Módulo público candidato.
 * @returns {boolean} Informa se o valor é primo para a demonstração.
 */
function ehPrimoPequenoDh(valor) {
    if (!Number.isInteger(valor) || valor < 2) return false; // Rejeita valores fora dos inteiros positivos.
    for (let divisor = 2; divisor <= valor / divisor; divisor += 1) { // Procura divisores somente até a raiz quadrada.
        if (valor % divisor === 0) return false; // Um resto zero indica que o módulo é composto.
    }
    return true; // Nenhum divisor inteiro foi encontrado.
}

/**
 * Simula os valores públicos trocados por Alice e Bob e calcula o segredo dos dois lados.
 *
 * @param {number} primo Módulo público pequeno, usado como p.
 * @param {number} base Base pública pequena, usada como g.
 * @param {number} segredoAlice Número privado escolhido por Alice.
 * @param {number} segredoBob Número privado escolhido por Bob.
 * @returns {{publicoAlice:number,publicoBob:number,segredoAlice:number,segredoBob:number,segredo:number}}
 * Valores que permitem confirmar que as duas partes chegam ao mesmo resultado.
 */
function calcularDiffieHellman(primo, base, segredoAlice, segredoBob) {
    const publicoAlice = potenciaModularPequena(base, segredoAlice, primo); // Alice publica g elevado ao seu segredo módulo p.
    const publicoBob = potenciaModularPequena(base, segredoBob, primo); // Bob publica o valor equivalente com seu segredo.
    const segredoCalculadoAlice = potenciaModularPequena(publicoBob, segredoAlice, primo); // Alice combina o valor recebido com seu segredo.
    const segredoCalculadoBob = potenciaModularPequena(publicoAlice, segredoBob, primo); // Bob faz a conta correspondente.
    return { publicoAlice, publicoBob, segredoAlice: segredoCalculadoAlice, segredoBob: segredoCalculadoBob, segredo: segredoCalculadoAlice }; // Agrupa as duas contas para comparação.
}

/**
 * Lê os quatro parâmetros da interface e mostra valores públicos e segredo comum.
 *
 * @returns {void} Atualiza a visualização ou um aviso de entrada inválida.
 */
function inicializarDemoDiffieHellman() {
    const campos = ['p', 'g', 'a', 'b'].map((nome) => document.querySelector(`#dh-${nome}`)); // Localiza os parâmetros identificados por p, g, a e b.
    const saida = document.querySelector('#resultado-diffie-hellman'); // Localiza a região de resultados acessível.
    if (campos.some((campo) => !campo) || !saida) return; // Sai com segurança nas páginas sem esta ferramenta.
    const atualizar = () => { // Recalcula o acordo depois de qualquer edição.
        const [p, g, a, b] = campos.map((campo) => Number(campo.value)); // Converte entradas validadas pelo formulário para números.
        if (![p, g, a, b].every(Number.isSafeInteger) || p < 5 || p > 997 || !ehPrimoPequenoDh(p) || g < 2 || g >= p || a < 1 || a > 999 || b < 1 || b > 999) { // Restringe magnitudes e exige módulo primo nesta demonstração.
            saida.querySelector('[data-resultado-dh]').textContent = 'Use p primo entre 5 e 997; g menor que p; segredos entre 1 e 999.'; // Explica limites da simulação.
            return; // Não tenta calcular dados fora do intervalo didático.
        }
        const resultado = calcularDiffieHellman(p, g, a, b); // Calcula os dois valores públicos e os segredos finais.
        saida.querySelector('[data-resultado-dh]').textContent = `Alice publica ${resultado.publicoAlice}; Bob publica ${resultado.publicoBob}. Segredo calculado: ${resultado.segredoAlice} e ${resultado.segredoBob}.`; // Mostra os dados que qualquer observador poderia ver e a conferência local.
    };
    campos.forEach((campo) => campo.addEventListener('input', atualizar)); // Atualiza ao editar qualquer parâmetro.
    atualizar(); // Apresenta o exemplo padrão.
}

document.addEventListener('DOMContentLoaded', inicializarDemoDiffieHellman); // Conecta a interface após a montagem do documento.

// ===== COMO TESTAR =====
// 1. calcularDiffieHellman(23, 5, 6, 15) deve produzir segredo 2 nos dois lados.
// 2. O público de Alice e o público de Bob são diferentes, mas o segredo calculado coincide.
// 3. No painel, altere a, b, p ou g; o aviso lembra que parâmetros pequenos não protegem dados reais.
