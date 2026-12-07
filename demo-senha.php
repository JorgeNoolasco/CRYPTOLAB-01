<?php
/*
 * Arquivo: demo-senha.php
 * Função: demonstra a criação e a verificação de hashes de senhas fictícias.
 * Uso: acessada diretamente pelo link da área Laboratório.
 * Data: 2026-12-03.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/app/services/PasswordService.php';

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

// Define o título que será exibido na aba do navegador.
$tituloPagina = 'Laboratório de senhas | CRIPTO Laboratório';
// Define a descrição apresentada nos metadados compartilhados.
$descricaoPagina = 'Demonstração educativa de password_hash e password_verify com senhas fictícias.';
// Identifica Laboratório como a área ativa na navegação compartilhada.
$paginaAtual = 'laboratorio';

// Inicializa mensagens sem reter dados entre requisições.
$erroGeracao = '';
$erroVerificacao = '';
$mensagemGeracao = '';
$hashGerado = '';
$segundoHashGerado = '';
$resultadoPrimeiroHash = null;
$resultadoSegundoHash = null;

// Só processa formulários enviados por POST com uma ação reconhecida.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Lê a ação enviada por POST sem depender diretamente do array global.
    $acao = filter_input(INPUT_POST, 'acao', FILTER_UNSAFE_RAW);

    $tokenEnviado = $_POST['csrf_token'] ?? null;
    if (!is_string($tokenEnviado) || !hash_equals($csrfToken, $tokenEnviado)) {
        if ($acao === 'gerar') {
            $erroGeracao = 'Não foi possível validar o formulário. Atualize a página e tente novamente.';
        } else {
            $erroVerificacao = 'Não foi possível validar o formulário. Atualize a página e tente novamente.';
        }
        // Gera dois hashes para demonstrar que cada um recebe um salt aleatório próprio.
    } elseif ($acao === 'gerar') {
        // Lê a senha enviada apenas para o processamento desta requisição.
        $senhaRecebida = filter_input(INPUT_POST, 'senha', FILTER_UNSAFE_RAW);

        // Rejeita campos ausentes, tipos inesperados e senhas vazias.
        if (!is_string($senhaRecebida) || $senhaRecebida === '') {
            $erroGeracao = 'Digite uma senha fictícia para gerar os hashes.';
            // Limita a entrada para esta demonstração bcrypt, sem alterar silenciosamente a senha.
        } elseif (strlen($senhaRecebida) > 72) {
            $erroGeracao = 'Use até 72 bytes nesta demonstração. O algoritmo padrão deste ambiente é bcrypt.';
        } else {
            try {
                [$hashGerado, $segundoHashGerado] = PasswordService::gerarDoisHashes($senhaRecebida);
                $mensagemGeracao = 'Dois hashes foram gerados. A senha digitada não será exibida nem armazenada por esta página.';
            } catch (Throwable) {
                $erroGeracao = 'Não foi possível concluir a demonstração. Atualize a página e tente novamente.';
            }
        }

        // Remove a referência local à senha logo após o processamento.
        unset($senhaRecebida);
        // Verifica uma senha fictícia contra os dois hashes enviados pelo próprio formulário.
    } elseif ($acao === 'verificar') {
        // Lê o texto digitado sem colocá-lo novamente no HTML de resposta.
        // Lê a tentativa sem devolvê-la ao HTML da resposta.
        $senhaParaVerificar = filter_input(INPUT_POST, 'senha_teste', FILTER_UNSAFE_RAW);
        // Lê o primeiro hash transportado pelo campo oculto do formulário.
        $hashGerado = filter_input(INPUT_POST, 'hash_gerado', FILTER_UNSAFE_RAW);
        // Lê o segundo hash transportado pelo campo oculto do formulário.
        $segundoHashGerado = filter_input(INPUT_POST, 'segundo_hash_gerado', FILTER_UNSAFE_RAW);

        // Garante que os três campos esperados sejam textos não vazios.
        if (!is_string($senhaParaVerificar) || $senhaParaVerificar === '' || !is_string($hashGerado) || $hashGerado === '' || !is_string($segundoHashGerado) || $segundoHashGerado === '') {
            $erroVerificacao = 'Informe uma senha fictícia e gere os hashes novamente antes de verificar.';
            // Mantém os campos ocultos limitados ao tamanho de coluna recomendado para PASSWORD_DEFAULT.
        } elseif (strlen($hashGerado) > 255 || strlen($segundoHashGerado) > 255) {
            $erroVerificacao = 'Os hashes enviados não têm um tamanho válido. Gere novos hashes antes de verificar.';
        } elseif (strlen($senhaParaVerificar) > 72) {
            $erroVerificacao = 'Use até 72 bytes nesta demonstração. O algoritmo padrão deste ambiente é bcrypt.';
        } else {
            try {
                [$resultadoPrimeiroHash, $resultadoSegundoHash] = PasswordService::verificarContraAmbos($senhaParaVerificar, $hashGerado, $segundoHashGerado);
                $mensagemGeracao = 'Hashes mantidos apenas nesta resposta para concluir a demonstração.';
            } catch (Throwable) {
                $erroVerificacao = 'Não foi possível concluir a verificação. Atualize a página e tente novamente.';
            }
        }

        // Apaga a referência à senha digitada antes de montar a página.
        unset($senhaParaVerificar);
    }
}

// Escapa os hashes antes de inseri-los em texto HTML.
$hashGeradoSeguro = htmlspecialchars(is_string($hashGerado) ? $hashGerado : '', ENT_QUOTES, 'UTF-8');
// Escapa também o segundo hash, que veio de campos ocultos do navegador.
$segundoHashGeradoSeguro = htmlspecialchars(is_string($segundoHashGerado) ? $segundoHashGerado : '', ENT_QUOTES, 'UTF-8');

// Inclui os metadados e a abertura do documento HTML.
require __DIR__ . '/includes/head.php';
// Inclui a navegação compartilhada da plataforma.
require __DIR__ . '/includes/cabecalho.php';
?>

<!-- Link de salto permite que usuários de teclado alcancem o conteúdo principal rapidamente. -->
<a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>

<!-- ===== CONTEÚDO PRINCIPAL ===== -->
<main id="conteudo-principal">
    <!-- ===== SEÇÃO: AVISO DE USO ===== -->
    <!-- aria-labelledby associa a região do aviso ao título de página. -->
    <section class="secao-conteudo secao-aviso-senha" aria-labelledby="titulo-aviso-senha">
        <div class="site-container">
            <!-- role note apresenta o aviso como informação importante, sem classificá-lo como erro. -->
            <div class="alert alert-warning aviso-ficticio mb-0" role="note">
                <span class="material-symbols-outlined" aria-hidden="true">warning</span>
                <p class="mb-0"><strong>Use apenas senhas fictícias.</strong> Esta página é uma demonstração didática, não armazena usuários e não deve receber senhas reais.</p>
            </div>
            <h1 class="visually-hidden" id="titulo-aviso-senha">Laboratório de hashes de senha</h1>
        </div>
    </section>
    <!-- fim: seção aviso de uso -->

    <!-- ===== SEÇÃO: GERAR E COMPARAR HASHES ===== -->
    <!-- aria-labelledby associa a seção de geração ao seu título. -->
    <section class="secao-conteudo secao-alternada" id="laboratorio-senha" aria-labelledby="titulo-laboratorio-senha">
        <div class="site-container">
            <div class="cabecalho-secao">
                <p class="eyebrow">Laboratório PHP</p>
                <h2 class="titulo-secao" id="titulo-laboratorio-senha">Uma senha, dois hashes</h2>
                <p class="texto-apoio">Use apenas uma senha fictícia e consulte a <a href="index.php#tecnica-hash-senha">referência sobre hashes de senhas</a>.</p>
            </div>

            <!-- method post envia o campo no corpo da requisição desta demonstração. -->
            <form class="painel-formulario" action="demo-senha.php#laboratorio-senha" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <!-- name acao permite ao PHP identificar que este formulário gera hashes. -->
                <input type="hidden" name="acao" value="gerar">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-lg-8">
                        <label class="form-label" for="senha">Senha fictícia para o exemplo</label>
                        <!-- name senha permite ao PHP receber a entrada; autocomplete off evita sugestões salvas. -->
                        <!-- maxlength limita a demonstração bcrypt no navegador; o PHP também valida bytes no servidor. -->
                        <!-- aria-describedby liga a orientação visível à entrada para leitores de tela. -->
                        <!-- required bloqueia envio vazio no navegador; o PHP também valida o campo no servidor. -->
                        <input class="form-control" id="senha" name="senha" type="password" autocomplete="off" maxlength="72" aria-describedby="ajuda-senha" required>
                        <div class="form-text" id="ajuda-senha">Use uma palavra de exemplo, nunca uma senha que você usa de verdade.</div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <button class="btn btn-primary w-100" type="submit">Gerar hashes</button>
                    </div>
                </div>
            </form>

            <?php if ($erroGeracao !== ''): ?>
                <!-- role alert e aria-live anunciam o erro sem mover o foco da pessoa. -->
                <!-- htmlspecialchars escapa a mensagem para impedir que conteúdo seja interpretado como HTML. -->
                <div class="alert alert-danger mt-4" role="alert" aria-live="polite"><?= htmlspecialchars($erroGeracao, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($mensagemGeracao !== ''): ?>
                <!-- role status e aria-live anunciam a conclusão sem mover o foco da pessoa. -->
                <!-- htmlspecialchars escapa o texto de estado antes de inseri-lo no documento. -->
                <div class="alert alert-success mt-4" role="status" aria-live="polite"><?= htmlspecialchars($mensagemGeracao, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="row g-4 mt-1">
                    <div class="col-12 col-lg-4">
                        <article class="cartao-hash h-100">
                            <h3 class="h5">Texto puro</h3>
                            <p class="rotulo-senha-ficticia">Entrada do campo password</p>
                            <!-- aria-label esclarece que os símbolos são apenas uma máscara de exemplo. -->
                            <code class="valor-hash" aria-label="Senha mascarada para ilustração">••••••••</code>
                            <p class="texto-hash-apoio mb-0">Máscara ilustrativa; a senha digitada não é impressa na resposta.</p>
                        </article>
                    </div>
                    <div class="col-12 col-lg-4">
                        <article class="cartao-hash h-100">
                            <h3 class="h5">Hash 1</h3>
                            <p class="rotulo-senha-ficticia">Resultado de password_hash()</p>
                            <!-- Em bcrypt, $2y$ indica algoritmo, os dígitos seguintes são o custo (10 neste PHP), depois vêm salt e resultado. -->
                            <code class="valor-hash"><?= $hashGeradoSeguro ?></code>
                        </article>
                    </div>
                    <div class="col-12 col-lg-4">
                        <article class="cartao-hash h-100">
                            <h3 class="h5">Hash 2</h3>
                            <p class="rotulo-senha-ficticia">Mesmo texto puro, novo salt</p>
                            <code class="valor-hash"><?= $segundoHashGeradoSeguro ?></code>
                        </article>
                    </div>
                </div>

                <!-- O formulário envia apenas hashes e uma nova tentativa de senha ao PHP. -->
                <form class="painel-formulario mt-4" action="demo-senha.php#laboratorio-senha" method="post">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <!-- name acao informa ao PHP que esta requisição verifica a nova tentativa. -->
                    <input type="hidden" name="acao" value="verificar">
                    <!-- name hash_gerado transporta o hash didático, sem incluir a senha original. -->
                    <input type="hidden" name="hash_gerado" value="<?= $hashGeradoSeguro ?>">
                    <!-- name segundo_hash_gerado transporta o segundo hash com seu salt embutido. -->
                    <input type="hidden" name="segundo_hash_gerado" value="<?= $segundoHashGeradoSeguro ?>">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-lg-8">
                            <label class="form-label" for="senha-teste">Digite novamente a mesma senha fictícia</label>
                            <!-- name senha_teste permite ao PHP receber a tentativa; autocomplete off evita preenchimento salvo. -->
                            <!-- maxlength limita a demonstração bcrypt no navegador; o PHP também valida bytes no servidor. -->
                            <!-- required bloqueia envio vazio no navegador; o PHP também valida o campo no servidor. -->
                            <input class="form-control" id="senha-teste" name="senha_teste" type="password" autocomplete="off" maxlength="72" required>
                        </div>
                        <div class="col-12 col-lg-4">
                            <button class="btn btn-outline-primary w-100" type="submit">Verificar senha</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>

            <?php if ($erroVerificacao !== ''): ?>
                <!-- role alert e aria-live anunciam o erro sem mover o foco da pessoa. -->
                <!-- htmlspecialchars impede que dados inválidos sejam interpretados como marcação HTML. -->
                <div class="alert alert-danger mt-4" role="alert" aria-live="polite"><?= htmlspecialchars($erroVerificacao, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($resultadoPrimeiroHash !== null && $resultadoSegundoHash !== null): ?>
                <!-- role status e aria-live anunciam a verificação sem mover o foco da pessoa. -->
                <div class="alert <?= $resultadoPrimeiroHash && $resultadoSegundoHash ? 'alert-success' : 'alert-danger' ?> mt-4" role="status" aria-live="polite">
                    <?php if ($resultadoPrimeiroHash && $resultadoSegundoHash): ?>
                        <strong>Senha confere. O hash não foi 'descriptografado': o PHP recalculou e comparou.</strong> A tentativa foi aceita pelos dois hashes.
                    <?php else: ?>
                        <strong>Senha não confere.</strong> Gere hashes novos e tente outra vez com a senha fictícia usada no primeiro formulário.
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- fim: seção gerar e comparar hashes -->

</main>
<!-- fim: conteúdo principal -->

<?php
// Inclui o rodapé institucional como último elemento do body.
require __DIR__ . '/includes/rodape.php';
?>