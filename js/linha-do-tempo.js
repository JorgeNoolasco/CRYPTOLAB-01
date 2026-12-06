/*
 * Arquivo: js/linha-do-tempo.js
 * Função: controla seleção, teclado, hash da URL e exemplos dos oito marcos.
 * Uso: carregado por includes/scripts.php; só inicializa se existir a linha do tempo.
 * Data: 2026-12-03.
 */

/**
 * Calcula um exemplo curto para o marcador selecionado usando a demonstração correspondente.
 *
 * @param {HTMLElement} abaMarco Botão de marco que contém o tipo e o texto do exemplo.
 * @returns {Promise<string>} Resultado curto calculado pela demonstração relacionada ao marco.
 */
async function calcularExemploDoMarco(abaMarco) {
    const tipo = abaMarco.dataset.tipoDemo; // Lê o nome da demonstração definido junto aos dados PHP.
    const textoEntrada = abaMarco.querySelector('[data-exemplo-entrada]')?.textContent.trim() ?? ''; // Busca o texto que aparece no próprio marcador.

    if (tipo === 'escitala' && typeof cifrarEscitala === 'function') return cifrarEscitala(textoEntrada, 4); // Aplica transposição com largura didática de quatro colunas.
    if (tipo === 'cesar' && typeof cifrarCesar === 'function') return cifrarCesar(textoEntrada, 3); // Mostra deslocamento três do exemplo clássico.
    if (tipo === 'frequencia' && typeof estimarDeslocamentoCesar === 'function') return `≈ ${estimarDeslocamentoCesar(textoEntrada).texto}`; // Apresenta o melhor texto estimado pela frequência.
    if (tipo === 'enigma' && typeof cifrarEnigmaDidatico === 'function') return cifrarEnigmaDidatico(textoEntrada); // Usa o rotor didático reiniciado para cada chamada.
    if (tipo === 'diffie-hellman' && typeof calcularDiffieHellman === 'function') return `segredo ${calcularDiffieHellman(23, 5, 6, 15).segredo}`; // Resume o segredo comum do exemplo numérico.
    if (tipo === 'rsa' && typeof demonstrarRsaDidatico === 'function') return `c=${demonstrarRsaDidatico(65, 61, 53, 17).cifrado}`; // Mostra o bloco cifrado do exemplo pequeno.
    if (tipo === 'aes' && typeof cifrarAesGcmLocal === 'function') { // A saída muda por causa do salt e do IV aleatórios.
        try { // Converte indisponibilidade da Web Crypto em uma mensagem de orientação.
            const pacote = await cifrarAesGcmLocal(textoEntrada, 'frase-ficticia-da-linha-do-tempo'); // Cifra localmente o exemplo com AES-GCM.
            return `AES-GCM ${pacote.split('.')[2].slice(0, 14)}…`; // Mostra um trecho do conteúdo cifrado sem alargar o marcador.
        } catch { // O navegador pode não oferecer Web Crypto fora de um contexto seguro.
            return 'abra em localhost/HTTPS'; // Orienta como permitir a operação criptográfica local.
        }
    }
    if (tipo === 'sha256' && typeof gerarSha256 === 'function') return `SHA-256 ${(await gerarSha256(textoEntrada)).slice(0, 14)}…`; // Resume o digest real sem ocupar a largura do marcador.
    return 'ver demonstração'; // Mantém um resultado legível se um tipo ainda não estiver conectado.
}

/**
 * Ativa uma aba, atualiza o painel correspondente e sincroniza a URL.
 *
 * @param {HTMLElement[]} abas Botões de seleção na ordem apresentada.
 * @param {HTMLElement[]} paineis Seções de conteúdo na mesma ordem das abas.
 * @param {number} indice Índice da aba que deve ficar ativa.
 * @param {HTMLElement} progresso Texto de estado "Marco N de 8".
 * @param {boolean} atualizarHash Informa se a navegação deve gravar o marco na URL.
 * @returns {void} Atualiza atributos, visibilidade e foco opcional do painel.
 */
function selecionarMarco(abas, paineis, indice, progresso, atualizarHash = true) {
    const indiceValido = Math.max(0, Math.min(indice, abas.length - 1)); // Limita o índice aos marcos existentes.
    abas.forEach((aba, posicao) => { // Mantém os estados ARIA e a ordem de Tab consistentes.
        const estaAtiva = posicao === indiceValido; // Identifica apenas o botão escolhido como selecionado.
        aba.setAttribute('aria-selected', String(estaAtiva)); // Informa o estado do seletor aos leitores de tela.
        aba.tabIndex = estaAtiva ? 0 : -1; // Faz a navegação por Tab parar somente na aba ativa.
        paineis[posicao].hidden = !estaAtiva; // Exibe somente o painel relacionado à aba atual.
        paineis[posicao].classList.toggle('is-ativo', estaAtiva); // Reinicia a transição visual do painel ativo.
    });
    progresso.textContent = `Marco ${indiceValido + 1} de ${abas.length}`; // Atualiza o contador visível e anunciado.
    if (atualizarHash) history.replaceState(null, '', `#${abas[indiceValido].dataset.marcoId}`); // Permite compartilhar um marco sem adicionar cada clique ao histórico.
}

/**
 * Conecta abas, setas do teclado, botões de avanço e hash inicial.
 *
 * @returns {void} Inicializa a linha do tempo quando seu contêiner existe.
 */
function inicializarLinhaDoTempo() {
    const raiz = document.querySelector('[data-linha-do-tempo]'); // Detecta a página que contém a linha do tempo.
    if (!raiz) return; // Evita procurar controles em páginas que não usam este componente.
    const abas = Array.from(raiz.querySelectorAll('[role="tab"]')); // Guarda os oito seletores na ordem visual.
    const paineis = Array.from(raiz.querySelectorAll('[data-painel-marco]')); // Guarda os painéis criados a partir da mesma lista PHP.
    const progresso = raiz.querySelector('[data-progresso-marco]'); // Localiza o estado curto que confirma a seleção.
    if (!abas.length || abas.length !== paineis.length || !progresso) return; // Garante que os dados e os painéis tenham correspondência.

    abas.forEach((aba) => { // Preenche o mini exemplo de cada marco com as funções reais do laboratório.
        const campoSaida = aba.querySelector('[data-exemplo-saida]'); // Encontra o espaço reservado para o resultado calculado.
        if (campoSaida) calcularExemploDoMarco(aba).then((resultado) => { campoSaida.textContent = resultado; }).catch(() => { campoSaida.textContent = 'consulte o painel'; }); // Atualiza após cálculos assíncronos sem inserir HTML recebido.
        aba.addEventListener('click', () => { // Ativa o marco quando clicado ou acionado com Espaço/Enter.
            const indice = abas.indexOf(aba); // Converte o botão clicado em posição no conjunto de abas.
            selecionarMarco(abas, paineis, indice, progresso); // Atualiza painel, estado acessível e URL.
        });
        aba.addEventListener('keydown', (evento) => { // Suporta o padrão de navegação de abas pelo teclado.
            let destino = abas.indexOf(aba); // Inicia pela posição atual e só muda para teclas reconhecidas.
            if (evento.key === 'ArrowRight' || evento.key === 'ArrowDown') destino = (destino + 1) % abas.length; // Avança e volta ao início após o último item.
            else if (evento.key === 'ArrowLeft' || evento.key === 'ArrowUp') destino = (destino - 1 + abas.length) % abas.length; // Volta e circula para o último item.
            else if (evento.key === 'Home') destino = 0; // Vai diretamente ao primeiro marco.
            else if (evento.key === 'End') destino = abas.length - 1; // Vai diretamente ao último marco.
            else return; // Deixa teclas sem função neste componente continuarem seu comportamento padrão.
            evento.preventDefault(); // Impede que as setas movam a página enquanto navegam nos marcos.
            selecionarMarco(abas, paineis, destino, progresso); // Aplica o novo estado selecionado.
            abas[destino].focus(); // Mantém o foco visível na aba ativada pelo teclado.
        });
    });

    raiz.querySelector('[data-marco-anterior]')?.addEventListener('click', () => { // Liga o botão de navegação anterior.
        const atual = abas.findIndex((aba) => aba.getAttribute('aria-selected') === 'true'); // Consulta qual marco está selecionado.
        selecionarMarco(abas, paineis, Math.max(0, atual - 1), progresso); // Não recua além do primeiro marco.
        abas[Math.max(0, atual - 1)].focus(); // Devolve foco ao seletor após o avanço por botão.
    });
    raiz.querySelector('[data-proximo-marco]')?.addEventListener('click', () => { // Liga o botão de navegação seguinte.
        const atual = abas.findIndex((aba) => aba.getAttribute('aria-selected') === 'true'); // Consulta qual marco está selecionado.
        const seguinte = Math.min(abas.length - 1, atual + 1); // Não avança além do último marco.
        selecionarMarco(abas, paineis, seguinte, progresso); // Exibe o conteúdo do marco seguinte.
        abas[seguinte].focus(); // Devolve foco ao seletor após o avanço por botão.
    });

    const idDaUrl = window.location.hash.slice(1); // Lê um marco opcional da URL compartilhada.
    const indiceInicial = abas.findIndex((aba) => aba.dataset.marcoId === idDaUrl); // Procura o identificador no conjunto de abas.
    selecionarMarco(abas, paineis, indiceInicial >= 0 ? indiceInicial : 0, progresso, false); // Mantém a URL recebida e seleciona o marco inicial correto.
}

document.addEventListener('DOMContentLoaded', inicializarLinhaDoTempo); // Aguarda o HTML PHP completo antes de conectar os controles.

// ===== COMO TESTAR =====
// 1. Abra historia.php e escolha um marco: o painel, o contador e o hash devem mudar juntos.
// 2. Use ←, →, Home e End sobre os botões da linha do tempo para navegar com teclado.
// 3. Abra historia.php#aes: o painel AES deve aparecer e seu mini exemplo deve ser preenchido.
