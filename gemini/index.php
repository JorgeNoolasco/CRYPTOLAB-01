<?php
/**
 * Arquivo: index.php
 * Descrição: Página inicial (Início) do CRIPTO Laboratório. Mantém a estrutura e a
 *            identidade visual do protótipo aprovado, reunindo as âncoras internas
 *            em uma página única de rolagem com seções modulares em includes/secoes/.
 * Usado por: Servidor PHP embutido (acesso direto em /index.php ou /)
 * Data: 2026-12-03
 */

// Metadados e identificação usados pelos arquivos compartilhados de cabeçalho e rodapé.
$tituloPagina = 'Início — CRIPTO Laboratório'; // Título exibido na aba do navegador.
$descricaoPagina = 'Explore o universo da criptografia, descubra como as informações são protegidas e experimente na prática mecanismos de proteção de dados e senhas.'; // Descrição da página inicial.
$paginaAtual = 'inicio'; // Marca o item "Início" como ativo no menu de navegação.
$classeBody = 'secao-superficie'; // Define fundo branco como base da página inicial.

// Inclui o início do HTML (<head>, Bootstrap 5.3.3, tokens.css, base.css, componentes.css).
require __DIR__ . '/includes/head.php';

// Inclui o cabeçalho fixo compartilhado com logotipo, menu de 7 itens e gaveta móvel.
require __DIR__ . '/includes/cabecalho.php';
?>

<!-- ===== SEÇÃO: Conteúdo principal da página Início ===== -->
<main id="conteudo-principal" class="conteudo-principal">

    <!-- ===== SEÇÃO: Hero (idêntica ao protótipo) ===== -->
    <section class="secao-padrao secao-superficie" aria-labelledby="titulo-hero">
        <div class="container-cripto">
            <div class="row align-items-center g-5">
                <!-- Coluna esquerda: selo, título principal, descrição e dois botões de ação -->
                <div class="col-12 col-lg-7 d-flex flex-column gap-4">
                    <!-- Selo de identificação com ponto vermelho -->
                    <div class="selo-ponto">
                        <span class="selo-ponto-indicador" aria-hidden="true"></span>
                        <span class="texto-label-sm">Plataforma educacional de segurança digital</span>
                    </div>

                    <!-- Título de maior destaque da página inicial -->
                    <h1 id="titulo-hero" class="texto-display-lg mb-0">
                        A segurança começa pelo conhecimento.
                    </h1>

                    <!-- Parágrafo introdutório com largura de leitura controlada -->
                    <p class="texto-body-lg texto-variante largura-leitura mb-0">
                        Explore o universo da criptografia, descubra como as informações são protegidas e experimente na prática os mecanismos utilizados para proteger dados e senhas.
                    </p>

                    <!-- Botões principais do Hero exatamente como no protótipo -->
                    <div class="d-flex flex-wrap align-items-center gap-3 pt-1">
                        <a href="#por-que-aprender" class="btn-cripto-primario">
                            <span>Conhecer a criptografia</span>
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_downward</span>
                        </a>

                        <a href="#quiz" class="btn-cripto-secundario">
                            <span class="material-symbols-outlined icone-primario" style="font-size: 18px;" aria-hidden="true">quiz</span>
                            <span>Quiz</span>
                        </a>
                    </div>
                </div>

                <!-- Coluna direita: quadro visual da máquina Bombe em arquivo local -->
                <div class="col-12 col-lg-5 d-flex justify-content-center justify-content-lg-end">
                    <figure class="quadro-hero">
                        <div class="quadro-hero-moldura">
                            <!-- TROCAR por imagem de domínio público/Wikimedia Commons com crédito -->
                            <img
                                src="assets/img/bombe-ilustracao.svg"
                                alt="Ilustração esquemática dos rotores eletromecânicos da máquina Bombe usada na análise da Enigma"
                                width="512"
                                height="452"
                            >
                        </div>
                        <!-- Legenda explicando a natureza ilustrativa da imagem local -->
                        <figcaption class="texto-body-sm texto-variante">
                            Ilustração didática dos rotores da máquina Bombe (substituir por foto em domínio público com crédito).
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>
    <!-- fim: Hero -->

    <!-- ===== SEÇÃO: Por que aprender criptografia? (idêntica ao protótipo) ===== -->
    <section id="por-que-aprender" class="secao-padrao secao-clara" aria-labelledby="titulo-por-que-aprender">
        <div class="container-cripto d-flex flex-column gap-4">
            <!-- Título e texto de apoio limitados a 2/3 da largura para leitura confortável -->
            <div class="d-flex flex-column gap-2" style="max-width: 42rem;">
                <h2 id="titulo-por-que-aprender" class="texto-headline-lg mb-0">
                    Por que aprender criptografia?
                </h2>
                <p class="texto-body-md texto-variante mb-0">
                    A criptografia está presente em diversas atividades digitais, desde o acesso a contas e aplicativos até a comunicação segura entre sistemas. Compreender seus mecanismos é essencial para entender como informações são protegidas no ambiente digital.
                </p>
            </div>

            <!-- Três cartões com altura igualada pelo grid do Bootstrap -->
            <div class="row row-cols-1 row-cols-md-3 g-4 align-items-stretch">
                <!-- Card 1: Proteção de dados -->
                <div class="col">
                    <article class="card-elevated">
                        <header class="d-flex align-items-center gap-3">
                            <div class="icone-caixa">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">shield_lock</span>
                            </div>
                            <h3 class="texto-titulo-md mb-0">Proteção de dados</h3>
                        </header>
                        <p class="texto-body-md texto-variante mb-0">
                            Mantém documentos, registros financeiros e dados pessoais ilegíveis para quem não possui a chave de acesso correta.
                        </p>
                    </article>
                </div>

                <!-- Card 2: Comunicação segura -->
                <div class="col">
                    <article class="card-elevated">
                        <header class="d-flex align-items-center gap-3">
                            <div class="icone-caixa">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">vpn_lock</span>
                            </div>
                            <h3 class="texto-titulo-md mb-0">Comunicação segura</h3>
                        </header>
                        <p class="texto-body-md texto-variante mb-0">
                            Garante que mensagens e requisições trafeguem pela internet por meio de canais protegidos como HTTPS e TLS.
                        </p>
                    </article>
                </div>

                <!-- Card 3: Armazenamento de senhas -->
                <div class="col">
                    <article class="card-elevated">
                        <header class="d-flex align-items-center gap-3">
                            <div class="icone-caixa">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">password</span>
                            </div>
                            <h3 class="texto-titulo-md mb-0">Armazenamento de senhas</h3>
                        </header>
                        <p class="texto-body-md texto-variante mb-0">
                            Substitui senhas em texto puro por funções hash seguras com salt, impedindo a recuperação direta da senha original.
                        </p>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- fim: Por que aprender criptografia? -->

    <?php
    // Inclui as âncoras #aprenda e #tecnicas (estruturas provisórias na Etapa 1).
    require __DIR__ . '/includes/secoes/aprenda.php';
    require __DIR__ . '/includes/secoes/tecnicas.php';

    // Inclui o bloco "Explore o laboratório" (#laboratorio) na posição exata do protótipo.
    require __DIR__ . '/includes/secoes/laboratorio.php';
    ?>

    <!-- ===== SEÇÃO: Prévia da Linha do Tempo (idêntica ao protótipo) ===== -->
    <section class="secao-padrao secao-clara" aria-labelledby="titulo-previa-historia">
        <div class="container-cripto d-flex flex-column gap-4">
            <!-- Cabeçalho da prévia com botão para a linha do tempo completa -->
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                <div class="d-flex flex-column gap-2" style="max-width: 36rem;">
                    <h2 id="titulo-previa-historia" class="texto-headline-lg mb-0">
                        Uma história de evolução
                    </h2>
                    <p class="texto-body-md texto-variante mb-0">
                        Da substituição manual de letras na Antiguidade aos algoritmos matemáticos que protegem a web atual.
                    </p>
                </div>

                <a href="historia.php" class="btn-cripto-secundario align-self-start align-self-md-auto">
                    <span>Explorar linha do tempo completa</span>
                    <span class="material-symbols-outlined icone-primario" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <!-- Trilho visual com os 4 marcos resumidos do protótipo -->
            <div class="previa-trilho-wrapper">
                <!-- Linha horizontal decorativa exibida atrás dos círculos em telas médias/grandes -->
                <div class="previa-linha-horizontal" aria-hidden="true"></div>

                <div class="row row-cols-1 row-cols-md-4 g-4 align-items-stretch">
                    <!-- Marco prévia 1: Cifra de César -->
                    <div class="col">
                        <div class="previa-marco-item">
                            <div class="previa-marco-no previa-marco-no--contorno-primario">
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">history_edu</span>
                            </div>
                            <article class="previa-marco-card">
                                <span class="texto-mono-sm texto-data-primaria">Século I a.C.</span>
                                <h3 class="texto-titulo-md mb-0">Cifra de César</h3>
                                <p class="texto-body-sm texto-variante mb-0">
                                    Deslocamento fixo de letras no alfabeto para mensagens militares.
                                </p>
                            </article>
                        </div>
                    </div>

                    <!-- Marco prévia 2: Máquina Enigma -->
                    <div class="col">
                        <div class="previa-marco-item">
                            <div class="previa-marco-no">
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">settings</span>
                            </div>
                            <article class="previa-marco-card">
                                <span class="texto-mono-sm texto-variante">Década de 1920</span>
                                <h3 class="texto-titulo-md mb-0">Máquina Enigma</h3>
                                <p class="texto-body-sm texto-variante mb-0">
                                    Rotores eletromecânicos e o papel decisivo da criptoanálise.
                                </p>
                            </article>
                        </div>
                    </div>

                    <!-- Marco prévia 3: RSA e DES -->
                    <div class="col">
                        <div class="previa-marco-item">
                            <div class="previa-marco-no">
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">vpn_key</span>
                            </div>
                            <article class="previa-marco-card">
                                <span class="texto-mono-sm texto-variante">1977</span>
                                <h3 class="texto-titulo-md mb-0">RSA e DES</h3>
                                <p class="texto-body-sm texto-variante mb-0">
                                    Consolidação da criptografia assimétrica e do padrão simétrico.
                                </p>
                            </article>
                        </div>
                    </div>

                    <!-- Marco prévia 4: Web & HTTPS -->
                    <div class="col">
                        <div class="previa-marco-item">
                            <div class="previa-marco-no previa-marco-no--preenchido-primario">
                                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">public</span>
                            </div>
                            <article class="previa-marco-card">
                                <span class="texto-mono-sm texto-data-primaria">Atualidade</span>
                                <h3 class="texto-titulo-md mb-0">Web &amp; HTTPS</h3>
                                <p class="texto-body-sm texto-variante mb-0">
                                    AES, TLS, mensagens ponta a ponta e proteção de senhas.
                                </p>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- fim: Prévia da Linha do Tempo -->

    <?php
    // Inclui as âncoras #seguranca e #quiz (estruturas provisórias na Etapa 1).
    require __DIR__ . '/includes/secoes/seguranca.php';
    require __DIR__ . '/includes/secoes/quiz.php';
    ?>

    <!-- ===== SEÇÃO: Seção Final de Encerramento (fundo warning-container como no protótipo) ===== -->
    <section class="secao-alerta-final" aria-labelledby="titulo-secao-final">
        <div class="container-cripto text-center d-flex flex-column align-items-center gap-3" style="max-width: 56rem;">
            <h2 id="titulo-secao-final" class="texto-headline-lg mb-0">
                Entenda a tecnologia por trás da segurança digital.
            </h2>
            <p class="texto-body-lg texto-variante largura-leitura mb-0">
                Explore os módulos teóricos, compare métodos criptográficos e teste na prática como sistemas web protegem dados e credenciais.
            </p>
        </div>
    </section>
    <!-- fim: Seção Final -->

    <?php
    // Inclui a seção da equipe (#equipe) ao final do Início, logo antes do rodapé.
    require __DIR__ . '/includes/secoes/equipe.php';
    ?>

</main>
<!-- fim: Conteúdo principal da página Início -->

<?php
// Inclui o rodapé escuro compartilhado e os scripts finais (Bootstrap JS + principal.js).
require __DIR__ . '/includes/rodape.php';
?>
