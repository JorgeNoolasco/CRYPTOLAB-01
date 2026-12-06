/*
 * Arquivo: js/cripto/frequencia.js
 * Função: conta letras e estima deslocamentos de César por frequências em português.
 * Uso: controla a demonstração de criptoanálise no painel do laboratório.
 * Data: 2026-12-03.
 */

// Frequências aproximadas de letras do português, usadas somente como pista didática.
const frequenciasPortugues = [14.63, 1.04, 3.88, 4.99, 12.57, 1.02, 1.30, 1.28, 6.18, 0.40, 0.02, 2.78, 4.74, 5.05, 10.73, 2.52, 1.20, 6.53, 7.81, 4.34, 4.63, 1.70, 0.01, 0.21, 0.01, 0.47];

/**
 * Conta as ocorrências de A a Z, ignorando espaços e pontuação.
 *
 * @param {string} texto Texto normalizado ou cifrado.
 * @returns {number[]} Vetor com uma contagem para cada letra, na ordem A–Z.
 */
function contarFrequenciaLetras(texto) {
    const contagens = Array(26).fill(0); // Inicia uma posição para cada letra do alfabeto.
    for (const caractere of normalizarTextoClassico(texto)) { // Normaliza acentos antes de contar letras latinas.
        if (caractere >= 'A' && caractere <= 'Z') contagens[caractere.charCodeAt(0) - 65] += 1; // Soma apenas caracteres A–Z.
    }
    return contagens; // Devolve os dados para o gráfico e a estimativa.
}

/**
 * Procura qual deslocamento de César gera uma distribuição mais parecida com português.
 *
 * @param {string} textoCifrado Texto cifrado que será analisado.
 * @returns {{deslocamento:number,texto:string,confianca:string}} Melhor tentativa e observação sobre o tamanho da amostra.
 */
function estimarDeslocamentoCesar(textoCifrado) {
    const total = contarFrequenciaLetras(textoCifrado).reduce((soma, valor) => soma + valor, 0); // Conta quantas letras úteis podem entrar na análise.
    let melhorPontuacao = -Infinity; // Começa abaixo de qualquer pontuação calculada.
    let melhorDeslocamento = 0; // Guarda a chave mais provável encontrada.
    for (let deslocamento = 0; deslocamento < 26; deslocamento += 1) { // Testa as 26 possibilidades, incluindo texto sem deslocamento.
        const tentativa = cifrarCesar(textoCifrado, -deslocamento); // Desfaz cada chave para observar uma hipótese de texto claro.
        const contagens = contarFrequenciaLetras(tentativa); // Mede a distribuição de letras da hipótese.
        const pontuacao = contagens.reduce((soma, quantidade, indice) => soma + quantidade * frequenciasPortugues[indice], 0); // Dá mais peso a letras comuns em português.
        if (pontuacao > melhorPontuacao) { // Mantém apenas a hipótese com maior coincidência aproximada.
            melhorPontuacao = pontuacao; // Atualiza a melhor medida observada.
            melhorDeslocamento = deslocamento; // Guarda a chave que produziu essa medida.
        }
    }
    return { // Retorna campos nomeados para evitar dependência da ordem de valores.
        deslocamento: melhorDeslocamento, // Deslocamento provável usado para decifrar.
        texto: cifrarCesar(textoCifrado, -melhorDeslocamento), // Texto candidato, que deve ser revisado por uma pessoa.
        confianca: total < 30 ? 'Amostra curta: a estimativa pode errar.' : 'Estimativa aproximada baseada na frequência de letras.', // Informa a limitação do método.
    };
}

/**
 * Conecta a análise de frequência ao campo e ao gráfico HTML.
 *
 * @returns {void} Atualiza tentativa, chave estimada e barras de frequência.
 */
function inicializarDemoFrequencia() {
    const entrada = document.querySelector('#entrada-frequencia'); // Campo com a mensagem cifrada para análise.
    const saida = document.querySelector('#resultado-frequencia'); // Região para texto candidato e explicação.
    const grafico = document.querySelector('#grafico-frequencia'); // Área para as 26 barras acessíveis.
    if (!entrada || !saida || !grafico) return; // Permite que o arquivo seja carregado nas outras páginas.
    const atualizar = () => { // Lê uma vez e reaproveita as contagens em todos os componentes.
        const contagens = contarFrequenciaLetras(entrada.value); // Gera o vetor usado no gráfico.
        const tentativa = estimarDeslocamentoCesar(entrada.value); // Busca o melhor texto candidato.
        saida.querySelector('[data-texto-estimado]').textContent = tentativa.texto || 'Digite ao menos uma letra.'; // Mostra a hipótese analisada.
        saida.querySelector('[data-chave-estimada]').textContent = String(tentativa.deslocamento); // Informa o deslocamento sugerido.
        saida.querySelector('[data-aviso-frequencia]').textContent = tentativa.confianca; // Deixa claro que frequência não garante uma resposta correta.
        const maiorContagem = Math.max(1, ...contagens); // Evita divisão por zero quando o campo está vazio.
        grafico.replaceChildren(); // Remove barras antigas antes de criar o estado atual.
        contagens.forEach((quantidade, indice) => { // Produz uma barra com nome e contagem para cada letra.
            const barra = document.createElement('span'); // Cria um elemento sem inserir texto recebido como HTML.
            barra.className = 'barra-frequencia'; // Aplica o estilo comum de uma barra.
            barra.style.setProperty('--altura-barra', `${Math.max(3, (quantidade / maiorContagem) * 100)}%`); // Escala a altura em relação à letra mais frequente.
            barra.setAttribute('aria-label', `${String.fromCharCode(65 + indice)}: ${quantidade}`); // Oferece nome e contagem aos leitores de tela.
            barra.title = `${String.fromCharCode(65 + indice)}: ${quantidade}`; // Repete o valor em uma dica visual simples.
            grafico.append(barra); // Insere a barra com a API DOM segura.
        });
    };
    entrada.addEventListener('input', atualizar); // Recalcula enquanto a mensagem é editada.
    atualizar(); // Preenche a hipótese e o gráfico de exemplo.
}

document.addEventListener('DOMContentLoaded', inicializarDemoFrequencia); // Aguarda os campos do painel existirem.

// ===== COMO TESTAR =====
// 1. estimarDeslocamentoCesar('HVWDPRV DSUHQGHQGR FULSWRJUDILD').texto deve começar com 'ESTAMOS'.
// 2. contarFrequenciaLetras('Aá!') deve contar duas ocorrências da letra A.
// 3. No painel, edite o texto: barras, deslocamento sugerido e alerta de amostra curta mudam.
