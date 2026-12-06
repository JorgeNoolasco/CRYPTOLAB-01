/*
 * Arquivo: js/cripto/rsa.js
 * Função: cria um exemplo de RSA com primos pequenos usando BigInt.
 * Uso: painel do laboratório e mini exemplo do marco RSA/DES.
 * Data: 2026-12-03.
 */

/**
 * Calcula o máximo divisor comum de dois inteiros BigInt.
 *
 * @param {bigint} valorA Primeiro inteiro.
 * @param {bigint} valorB Segundo inteiro.
 * @returns {bigint} Maior divisor comum não negativo.
 */
function calcularMdcBigInt(valorA, valorB) {
    let a = valorA < 0n ? -valorA : valorA; // Trabalha com valores absolutos para simplificar os restos.
    let b = valorB < 0n ? -valorB : valorB; // Mantém o segundo valor não negativo também.
    while (b !== 0n) { // Repete o algoritmo de Euclides até não haver resto.
        const resto = a % b; // Calcula o resto da divisão atual.
        a = b; // Move o divisor para a posição do dividendo seguinte.
        b = resto; // Continua a busca com o resto.
    }
    return a; // O último divisor não nulo é o MDC.
}

/**
 * Confere por divisão de tentativa se um inteiro pequeno é primo para este exercício.
 *
 * @param {bigint} valor Inteiro positivo até 997.
 * @returns {boolean} Indica se o número tem exatamente dois divisores positivos.
 */
function ehPrimoDidaticoRsa(valor) {
    if (valor < 2n) return false; // Números menores que dois não são primos.
    for (let divisor = 2n; divisor <= valor / divisor; divisor += 1n) { // Testa divisores até a raiz sem usar números de ponto flutuante.
        if (valor % divisor === 0n) return false; // Um divisor exato prova que o número é composto.
    }
    return true; // Nenhum divisor encontrado significa primo neste intervalo pequeno.
}

/**
 * Calcula inverso multiplicativo com o algoritmo estendido de Euclides.
 *
 * @param {bigint} valor Número cujo inverso será encontrado.
 * @param {bigint} modulo Módulo da operação.
 * @returns {bigint} Inverso entre zero e modulo - 1.
 * @throws {Error} Quando os valores não são coprimos.
 */
function calcularInversoModular(valor, modulo) {
    let antigoResto = valor; // Guarda o resto da etapa anterior.
    let resto = modulo; // Guarda o divisor corrente.
    let antigoCoeficiente = 1n; // Coeficiente associado ao valor de entrada.
    let coeficiente = 0n; // Coeficiente associado ao módulo.
    while (resto !== 0n) { // Executa as substituições do algoritmo estendido de Euclides.
        const quociente = antigoResto / resto; // Divide para obter o próximo quociente inteiro.
        [antigoResto, resto] = [resto, antigoResto - quociente * resto]; // Atualiza os restos de forma simultânea.
        [antigoCoeficiente, coeficiente] = [coeficiente, antigoCoeficiente - quociente * coeficiente]; // Atualiza os coeficientes da combinação linear.
    }
    if (antigoResto !== 1n) throw new Error('O expoente escolhido não tem inverso módulo φ(n).'); // Só existe inverso quando MDC é um.
    return ((antigoCoeficiente % modulo) + modulo) % modulo; // Normaliza o resultado no intervalo do módulo.
}

/**
 * Calcula base elevada a expoente módulo n sem criar o número completo da potência.
 *
 * @param {bigint} base Valor de entrada para a operação.
 * @param {bigint} expoente Expoente público ou privado.
 * @param {bigint} modulo Módulo n calculado pelos primos.
 * @returns {bigint} Resto da potência modular.
 */
function potenciaModularBigInt(base, expoente, modulo) {
    let resultado = 1n; // Define a identidade multiplicativa como ponto inicial.
    let fator = base % modulo; // Reduz a base para manter valores menores que n.
    let potencia = expoente; // Faz uma cópia do expoente para consumi-lo por bits.
    while (potencia > 0n) { // Continua até todos os bits do expoente terem sido processados.
        if (potencia % 2n === 1n) resultado = (resultado * fator) % modulo; // Multiplica quando o bit menos significativo vale um.
        fator = (fator * fator) % modulo; // Eleva o fator ao quadrado para o próximo bit.
        potencia /= 2n; // Avança para o próximo bit do expoente.
    }
    return resultado; // Devolve o resultado reduzido módulo n.
}

/**
 * Executa as contas de chave e de mensagem de um exemplo RSA de números pequenos.
 *
 * @param {number|string|bigint} mensagem Número m com 0 ≤ m < n.
 * @param {number|string|bigint} primoP Primeiro primo pequeno de demonstração.
 * @param {number|string|bigint} primoQ Segundo primo pequeno diferente.
 * @param {number|string|bigint} expoentePublico Expoente público e, coprimo com φ(n).
 * @returns {{n:bigint,phi:bigint,e:bigint,d:bigint,cifrado:bigint,decifrado:bigint}}
 * Contas intermediárias e resultado que permite conferir a reversibilidade do exemplo.
 * @throws {Error} Quando os dados não forem primos distintos ou a mensagem não couber em n.
 */
function demonstrarRsaDidatico(mensagem, primoP, primoQ, expoentePublico) {
    const p = BigInt(primoP); // Converte o primeiro primo sem perda de precisão.
    const q = BigInt(primoQ); // Converte o segundo primo sem perda de precisão.
    const e = BigInt(expoentePublico); // Converte o expoente público para aritmética inteira.
    const m = BigInt(mensagem); // Converte a mensagem numérica de exemplo.
    if (p > 997n || q > 997n || !ehPrimoDidaticoRsa(p) || !ehPrimoDidaticoRsa(q) || p === q || e < 3n) throw new Error('Use dois primos diferentes entre 2 e 997 e um expoente e maior que 2.'); // Valida os primos sem permitir uma busca muito extensa.
    const n = p * q; // Calcula o módulo compartilhado pelas duas chaves.
    const phi = (p - 1n) * (q - 1n); // Calcula φ(n) para este exemplo de dois primos.
    if (e >= phi) throw new Error('O expoente público e deve ser menor que φ(n).'); // Mantém o expoente dentro do intervalo usado por este exemplo RSA.
    if (m < 0n || m >= n) throw new Error(`A mensagem deve estar entre 0 e ${n - 1n}.`); // Garante que o bloco seja menor que n.
    if (calcularMdcBigInt(e, phi) !== 1n) throw new Error('O expoente e precisa ser coprimo com φ(n).'); // Confere a condição necessária para calcular d.
    const d = calcularInversoModular(e, phi); // Calcula o expoente privado didático.
    const cifrado = potenciaModularBigInt(m, e, n); // Aplica c = m^e mod n.
    const decifrado = potenciaModularBigInt(cifrado, d, n); // Aplica m = c^d mod n.
    return { n, phi, e, d, cifrado, decifrado }; // Expõe cada conta para o painel educativo.
}

/**
 * Atualiza as contas RSA e apresenta erros de entrada em linguagem simples.
 *
 * @returns {void} Mostra chave, bloco cifrado e mensagem recuperada.
 */
function inicializarDemoRsa() {
    const campos = ['mensagem', 'p', 'q', 'e'].map((nome) => document.querySelector(`#rsa-${nome}`)); // Localiza mensagem, dois primos e expoente público.
    const saida = document.querySelector('#resultado-rsa'); // Região viva com todas as contas do exemplo.
    if (campos.some((campo) => !campo) || !saida) return; // Ignora páginas sem demonstração RSA.
    const atualizar = () => { // Recalcula quando qualquer campo numérico muda.
        try { // Captura somente os erros de validação gerados pelas entradas didáticas.
            const resultado = demonstrarRsaDidatico(...campos.map((campo) => campo.value)); // Usa BigInt para preservar contas inteiras.
            saida.querySelector('[data-contas-rsa]').textContent = `n=${resultado.n}; φ(n)=${resultado.phi}; e=${resultado.e}; d=${resultado.d}; cifrado=${resultado.cifrado}; decifrado=${resultado.decifrado}.`; // Expõe cada etapa de modo legível.
        } catch (erro) { // Apresenta condições inválidas sem interromper a página.
            saida.querySelector('[data-contas-rsa]').textContent = erro instanceof Error ? erro.message : 'Confira os valores e tente novamente.'; // Informa a condição a corrigir.
        }
    };
    campos.forEach((campo) => campo.addEventListener('input', atualizar)); // Liga todos os controles ao mesmo recálculo.
    atualizar(); // Calcula a configuração inicial do formulário.
}

document.addEventListener('DOMContentLoaded', inicializarDemoRsa); // Inicializa depois que os campos foram renderizados.

// ===== COMO TESTAR =====
// 1. demonstrarRsaDidatico(65, 61, 53, 17).decifrado deve ser 65.
// 2. Use mensagem maior ou igual a n: o painel deve pedir um valor menor.
// 3. A conta usa primos pequenos para aprendizagem; a chave real de RSA deve ter pelo menos 2048 bits.
