<?php
/*
 * Arquivo: index.php
 * Função: monta a página única de Início com seções acessadas por âncoras.
 * Uso: ponto de entrada da página inicial do CRIPTO Laboratório.
 * Data: 2026-12-03.
 */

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
    // Mantém a introdução visual aprovada como a primeira seção da página.
    require __DIR__ . '/includes/secoes/hero.php';
    // Apresenta os três motivos do protótipo para estudar criptografia.
    require __DIR__ . '/includes/secoes/porque-aprender.php';
    // Mantém o bloco do laboratório antes da prévia histórica.
    require __DIR__ . '/includes/secoes/laboratorio.php';
    // Reproduz a prévia com quatro marcos e o link para a página de História.
    require __DIR__ . '/includes/secoes/previa-linha-do-tempo.php';
    // Reserva a âncora Aprenda para o conteúdo teórico da próxima etapa.
    require __DIR__ . '/includes/secoes/aprenda.php';
    // Reserva a âncora Técnicas para os exemplos e comparações da próxima etapa.
    require __DIR__ . '/includes/secoes/tecnicas.php';
    // Reserva a âncora Segurança para o conteúdo educativo da próxima etapa.
    require __DIR__ . '/includes/secoes/seguranca.php';
    // Reserva a âncora Quiz para cinco questões que serão incluídas na etapa de conteúdo.
    require __DIR__ . '/includes/secoes/quiz.php';
    // Fecha o conteúdo com a seção de alerta do protótipo.
    require __DIR__ . '/includes/secoes/encerramento.php';
    // Coloca a identificação da equipe antes do rodapé, sem adicioná-la ao menu.
    require __DIR__ . '/includes/secoes/equipe.php';
    ?>
</main>
<!-- fim: conteúdo principal -->

<?php
// Inclui a identificação institucional e fecha body e html.
require __DIR__ . '/includes/rodape.php';
?>
