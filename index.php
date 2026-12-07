<?php
/*
 * Arquivo: index.php
 * Função: monta a página única de Início com seções acessadas por âncoras.
 * Uso: ponto de entrada da página inicial do CRIPTO Laboratório.
 * Data: 2026-12-03.
 */

// Mantém o token da sessão disponível para os formulários processados no servidor.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/app/controllers/CryptoController.php';

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$resultadoLaboratorio = null;
$erroLaboratorio = '';
$operacaoEnviada = '';
$abasValidas = ['sha256', 'escitala', 'cesar', 'frequencia', 'enigma', 'diffie-hellman', 'rsa', 'aes'];
$labSolicitado = is_string($_GET['lab'] ?? null) ? $_GET['lab'] : '';
$laboratorioAtivo = in_array($labSolicitado, $abasValidas, true) ? $labSolicitado : 'sha256';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $operacaoEnviada = is_string($_POST['operacao'] ?? null) ? $_POST['operacao'] : '';
    $laboratorioAtivo = in_array($operacaoEnviada, $abasValidas, true) ? $operacaoEnviada : 'sha256';
    $respostaLaboratorio = CryptoController::processar($_POST, $csrfToken);
    if (isset($respostaLaboratorio['erro'])) {
        $erroLaboratorio = $respostaLaboratorio['erro'];
    } else {
        $resultadoLaboratorio = $respostaLaboratorio;
    }
}

$valorFormulario = static function (string $campo, string $padrao = ''): string {
    $valor = $_POST[$campo] ?? null;
    return is_string($valor) ? $valor : $padrao;
};

// Define o título que será exibido na aba do navegador.
$tituloPagina = 'Início | CRIPTO Laboratório';
// Define a descrição curta usada pelo cabeçalho compartilhado.
$descricaoPagina = 'Aprenda como a criptografia ajuda a proteger informações e senhas na web.';
// Informa ao cabeçalho compartilhado qual item de navegação está ativo.
$paginaAtual = 'inicio';

// Inclui metadados, estilos e a abertura do documento HTML.
require __DIR__ . '/includes/head.php';
// Inclui a navegação compartilhada antes do conteúdo principal.
require __DIR__ . '/includes/cabecalho.php';
?>

<!-- Link de salto permite que usuários de teclado alcancem o conteúdo principal rapidamente. -->
<a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>

<!-- ===== CONTEÚDO PRINCIPAL ===== -->
<main id="conteudo-principal">
    <?php
    // Mantém a introdução visual como a primeira seção da página.
    require __DIR__ . '/includes/secoes/hero.php';
    // Reproduz a prévia com quatro marcos e o link para a página de História.
    require __DIR__ . '/includes/secoes/previa-linha-do-tempo.php';
    // Inclui fundamentos, Cifra de César e glossário na âncora Aprenda.
    require __DIR__ . '/includes/secoes/aprenda.php';
    // Inclui comparações entre cifras, hash, codificação e TLS na âncora Técnicas.
    require __DIR__ . '/includes/secoes/tecnicas.php';
    // Inclui princípios de segurança web e boas práticas na âncora Segurança.
    require __DIR__ . '/includes/secoes/seguranca.php';
    // Fecha o conteúdo com a seção de alerta do protótipo.
    require __DIR__ . '/includes/secoes/encerramento.php';
    // Coloca a identificação da equipe antes do rodapé, sem adicioná-la ao menu.
    require __DIR__ . '/includes/secoes/equipe.php';
    // Deixa o laboratório como a última seção antes do rodapé.
    require __DIR__ . '/includes/secoes/laboratorio.php';
    ?>
</main>
<!-- fim: conteúdo principal -->

<?php
// Inclui o rodapé institucional como último elemento do body.
require __DIR__ . '/includes/rodape.php';
?>
