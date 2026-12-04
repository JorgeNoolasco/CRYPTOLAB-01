/*
 * Arquivo: js/cripto/sha256.js
 * Função: demonstra SHA-256, mudança de um caractere e salt aleatório com Web Crypto.
 * Uso: painel didático do laboratório; não usa SHA-256 para guardar senhas.
 * Data: 2026-12-03.
 */

/**
 * Calcula o resumo SHA-256 de um texto com a API criptográfica do navegador.
 *
 * @param {string} texto Mensagem que será resumida.
 * @returns {Promise<string>} Resumo de 256 bits em hexadecimal minúsculo.
 */
async function gerarSha256(texto) {
    const bytes = new TextEncoder().encode(texto); // Converte o texto UTF-8 em bytes para a API nativa.
    const resumo = await crypto.subtle.digest('SHA-256', bytes); // Calcula o algoritmo sem enviar o valor a um serviço externo.
    return Array.from(new Uint8Array(resumo), (byte) => byte.toString(16).padStart(2, '0')).join(''); // Formata os 32 bytes como 64 dígitos hexadecimais.
}

/**
 * Produz um resumo com prefixo aleatório para demonstrar o efeito do salt.
 *
 * @param {string} texto Texto de exemplo que será resumido.
 * @returns {Promise<{salt:string,resumo:string}>} Salt aleatório e resumo hexadecimal.
 */
async function gerarHashComSaltDidatico(texto) {
    const salt = crypto.getRandomValues(new Uint8Array(16)); // Gera 128 bits aleatórios para diferenciar esta demonstração.
    const saltHex = Array.from(salt, (byte) => byte.toString(16).padStart(2, '0')).join(''); // Exibe o salt como hexadecimal para leitura.
    const resumo = await gerarSha256(`${saltHex}:${texto}`); // Prefixa o salt no exemplo simples para mostrar sua influência no resultado.
    return { salt: saltHex, resumo }; // Devolve salt e hash para apresentação didática.
}

/**
 * Prepara os resultados de hash, efeito avalanche e salt para o painel do laboratório.
 *
 * @returns {void} Conecta o botão e exibe resultados calculados localmente.
 */
function inicializarDemoSha256() {
    const entrada = document.querySelector('#entrada-sha256'); // Campo com a mensagem base.
    const variante = document.querySelector('#variante-sha256'); // Campo com a mensagem alterada para comparação.
    const botao = document.querySelector('#botao-calcular-sha256'); // Botão inicia o cálculo assíncrono.
    const saida = document.querySelector('#resultado-sha256'); // Área viva para os resultados locais.
    if (!entrada || !variante || !botao || !saida) return; // Permite compartilhar o arquivo com outras páginas.
    botao.addEventListener('click', async () => { // Executa os hashes após a escolha explícita da pessoa.
        try { // Captura falta de suporte à Web Crypto e outras falhas assíncronas.
            if (!globalThis.crypto?.subtle || !globalThis.crypto?.getRandomValues) throw new Error('A API Web Crypto não está disponível. Abra o site em localhost ou HTTPS.'); // Informa a condição de segurança necessária.
            const [hashBase, hashVariante, hashComSalt] = await Promise.all([ // Calcula três saídas independentes no navegador.
                gerarSha256(entrada.value), // Hash determinístico da mensagem base.
                gerarSha256(variante.value), // Hash da mensagem com alteração para visualizar o efeito avalanche.
                gerarHashComSaltDidatico(entrada.value), // Hash de exemplo com salt aleatório novo.
            ]);
            saida.querySelector('[data-hash-base]').textContent = hashBase; // Exibe o primeiro resumo completo.
            saida.querySelector('[data-hash-variante]').textContent = hashVariante; // Exibe o resumo da segunda mensagem.
            saida.querySelector('[data-hash-salt]').textContent = `${hashComSalt.resumo} (salt ${hashComSalt.salt})`; // Associa o salt visível ao resumo correspondente.
            saida.querySelector('[data-estado-sha256]').textContent = 'Cálculo concluído localmente pelo navegador.'; // Confirma que nenhum envio foi feito.
        } catch (erro) { // Mantém o problema visível sem mostrar uma exceção técnica ao usuário.
            saida.querySelector('[data-estado-sha256]').textContent = erro instanceof Error ? erro.message : 'Não foi possível calcular os resumos.'; // Apresenta a causa ou uma orientação curta.
        }
    });
}

document.addEventListener('DOMContentLoaded', inicializarDemoSha256); // Aguarda a interface do laboratório antes de registrar o clique.

// ===== COMO TESTAR =====
// 1. gerarSha256('abc') deve retornar ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad.
// 2. Calcule dois textos que diferem por um caractere: os resumos devem parecer muito diferentes.
// 3. Calcule o mesmo texto com salt duas vezes: o salt e o resumo didático devem mudar.
