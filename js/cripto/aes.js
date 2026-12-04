/*
 * Arquivo: js/cripto/aes.js
 * Função: cifra e decifra uma mensagem local com AES-GCM e chave derivada por PBKDF2.
 * Uso: formulário AES do laboratório; os dados permanecem no navegador.
 * Data: 2026-12-03.
 */

/**
 * Converte bytes para Base64 em blocos que não excedem os limites de argumentos do navegador.
 *
 * @param {Uint8Array} bytes Dados binários de salt, IV ou texto cifrado.
 * @returns {string} Representação Base64 adequada para copiar no campo do laboratório.
 */
function bytesParaBase64(bytes) {
    let binario = ''; // Cria uma string binária em blocos para evitar expansão excessiva na pilha.
    const tamanhoBloco = 0x8000; // Mantém cada conversão abaixo de um limite seguro de argumentos.
    for (let inicio = 0; inicio < bytes.length; inicio += tamanhoBloco) { // Percorre os bytes em trechos pequenos.
        binario += String.fromCharCode(...bytes.subarray(inicio, inicio + tamanhoBloco)); // Converte cada trecho em caracteres de byte.
    }
    return btoa(binario); // Codifica o texto binário em Base64 padrão.
}

/**
 * Converte texto Base64 em bytes para recuperar salt, IV e mensagem autenticada.
 *
 * @param {string} base64 Texto Base64 vindo do próprio campo do laboratório.
 * @returns {Uint8Array} Bytes decodificados.
 */
function base64ParaBytes(base64) {
    return Uint8Array.from(atob(base64), (caractere) => caractere.charCodeAt(0)); // Converte cada byte representado em um número entre 0 e 255.
}

/**
 * Deriva uma chave AES de 256 bits a partir de uma frase e um salt aleatório.
 *
 * @param {string} frase Frase de demonstração digitada pela pessoa.
 * @param {Uint8Array} salt Salt aleatório que acompanha o texto cifrado.
 * @returns {Promise<CryptoKey>} Chave AES-GCM não exportável, pronta para cifrar ou decifrar.
 */
async function derivarChaveAes(frase, salt) {
    const codificador = new TextEncoder(); // Converte texto Unicode em bytes antes da derivação.
    const chaveBase = await crypto.subtle.importKey('raw', codificador.encode(frase), 'PBKDF2', false, ['deriveKey']); // Entrega a frase à API criptográfica sem exportar a chave.
    return crypto.subtle.deriveKey( // Deriva uma chave para este salt específico.
        { name: 'PBKDF2', salt, iterations: 310000, hash: 'SHA-256' }, // Usa salt novo, custo explícito e SHA-256.
        chaveBase, // Usa o material importado do campo de frase.
        { name: 'AES-GCM', length: 256 }, // Escolhe a chave simétrica AES de 256 bits.
        false, // Mantém a chave não exportável no navegador.
        ['encrypt', 'decrypt'] // Permite as duas operações para esta demonstração.
    );
}

/**
 * Cifra localmente com AES-GCM e devolve salt, IV e conteúdo em Base64.
 *
 * @param {string} texto Mensagem de teste que será cifrada.
 * @param {string} frase Frase didática da qual a chave será derivada.
 * @returns {Promise<string>} Pacote Base64 em três partes separadas por pontos.
 */
async function cifrarAesGcmLocal(texto, frase) {
    const salt = crypto.getRandomValues(new Uint8Array(16)); // Cria um salt independente para a derivação desta mensagem.
    const iv = crypto.getRandomValues(new Uint8Array(12)); // Cria o vetor de inicialização de 96 bits recomendado para GCM.
    const chave = await derivarChaveAes(frase, salt); // Deriva a chave a partir da frase e do salt aleatório.
    const bytesCifrados = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, chave, new TextEncoder().encode(texto)); // Cifra e autentica o texto na API nativa.
    return [bytesParaBase64(salt), bytesParaBase64(iv), bytesParaBase64(new Uint8Array(bytesCifrados))].join('.'); // Reúne os três itens necessários à decifragem.
}

/**
 * Decifra e valida um pacote produzido por cifrarAesGcmLocal.
 *
 * @param {string} pacote Três partes Base64 separadas por pontos.
 * @param {string} frase A mesma frase usada durante a cifra.
 * @returns {Promise<string>} Texto original ou erro de autenticação se o pacote/frase estiver incorreto.
 */
async function decifrarAesGcmLocal(pacote, frase) {
    const partes = pacote.split('.'); // Separa salt, IV e bytes cifrados no formato didático da página.
    if (partes.length !== 3) throw new Error('O pacote deve conter salt, IV e conteúdo separados por pontos.'); // Evita repassar campos ausentes à API criptográfica.
    const [saltCodificado, ivCodificado, cifraCodificada] = partes; // Nomeia cada parte antes de decodificar.
    const salt = base64ParaBytes(saltCodificado); // Restaura o salt usado para derivar a chave.
    const iv = base64ParaBytes(ivCodificado); // Restaura o vetor de inicialização que acompanha o conteúdo.
    const bytesCifrados = base64ParaBytes(cifraCodificada); // Restaura o conteúdo autenticado.
    const chave = await derivarChaveAes(frase, salt); // Deriva de novo a mesma chave para verificar e decifrar.
    const textoAberto = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, chave, bytesCifrados); // A API rejeita frase errada ou alteração no pacote.
    return new TextDecoder().decode(textoAberto); // Converte os bytes autenticados para texto Unicode.
}

/**
 * Conecta os controles AES-GCM, limita o exemplo e anuncia erros ao usuário.
 *
 * @returns {void} Registra ações de cifrar e decifrar no painel AES.
 */
function inicializarDemoAes() {
    const texto = document.querySelector('#entrada-aes'); // Localiza a mensagem que será cifrada localmente.
    const frase = document.querySelector('#frase-aes'); // Localiza a frase usada para derivar a chave.
    const pacote = document.querySelector('#pacote-aes'); // Campo que mostra ou recebe o pacote Base64.
    const estado = document.querySelector('#resultado-aes'); // Região viva que confirma sucesso ou erro.
    const botaoCifrar = document.querySelector('#botao-cifrar-aes'); // Botão que cria um pacote novo.
    const botaoDecifrar = document.querySelector('#botao-decifrar-aes'); // Botão que tenta abrir o pacote do campo.
    if (!texto || !frase || !pacote || !estado || !botaoCifrar || !botaoDecifrar) return; // Não conecta ouvintes quando a ferramenta não está na página.
    const verificarDisponibilidade = () => { // A Web Crypto precisa de contexto seguro e suporte do navegador.
        if (!globalThis.crypto?.subtle) throw new Error('A API Web Crypto não está disponível. Abra o site em localhost ou HTTPS.'); // Informa por que a cifra nativa não pode ser chamada.
        if (!frase.value.trim()) throw new Error('Digite uma frase fictícia para derivar a chave.'); // Evita a derivação a partir de um campo vazio.
        if (texto.value.length > 4096) throw new Error('Use uma mensagem de até 4.096 caracteres neste exemplo.'); // Mantém a demonstração leve para o navegador.
    };
    botaoCifrar.addEventListener('click', async () => { // Cifra somente após ação explícita para a pessoa acompanhar os dados.
        try { // Captura problemas de contexto, entrada e Web Crypto.
            verificarDisponibilidade(); // Valida suporte e tamanho antes de gerar bytes aleatórios.
            pacote.value = await cifrarAesGcmLocal(texto.value, frase.value); // Gera salt, IV, cifra e autenticação no navegador.
            estado.textContent = 'Mensagem cifrada localmente. Copie o pacote para experimentar a decifragem.'; // Não envia o pacote a nenhum servidor.
        } catch (erro) { // Exibe falhas sem imprimir valores secretos no console.
            estado.textContent = erro instanceof Error ? erro.message : 'Não foi possível cifrar a mensagem.'; // Mantém feedback útil na própria página.
        }
    });
    botaoDecifrar.addEventListener('click', async () => { // Tenta abrir o pacote visível com a frase atual.
        try { // AES-GCM lança um erro se o conteúdo ou a frase estiverem incorretos.
            verificarDisponibilidade(); // Confere novamente a disponibilidade e o campo de frase.
            texto.value = await decifrarAesGcmLocal(pacote.value.trim(), frase.value); // Valida e decifra o pacote atual.
            estado.textContent = 'Autenticação confirmada; mensagem recuperada no campo de texto.'; // Confirma que a integridade do pacote foi verificada.
        } catch (erro) { // Rejeita pacote inválido sem revelar material criptográfico.
            estado.textContent = erro instanceof Error ? erro.message : 'Não foi possível decifrar; confira pacote e frase.'; // Orienta a revisão dos campos.
        }
    });
}

document.addEventListener('DOMContentLoaded', inicializarDemoAes); // Inicializa o painel quando o documento estiver pronto.

// ===== COMO TESTAR =====
// 1. Em localhost/HTTPS, cifre uma mensagem fictícia: o pacote Base64 deve aparecer no campo.
// 2. Sem alterar frase ou pacote, decifre: o texto original deve voltar após validação GCM.
// 3. Mude um caractere do pacote ou da frase e decifre: a autenticação deve falhar.
