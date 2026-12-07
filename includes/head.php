<?php
/*
 * Arquivo: includes/head.php
 * Função: abre o documento HTML e carrega Bootstrap, fontes e estilos compartilhados.
 * Uso: incluído no início de index.php, historia.php e demo-senha.php.
 * Data: 2026-12-03.
 */
?>
<!doctype html>
<!-- lang informa aos recursos assistivos o idioma principal desta página. -->
<html lang="pt-BR">

<head>
    <!-- Define a codificação para exibir corretamente o português brasileiro. -->
    <meta charset="utf-8">
    <!-- Aplica a preferência salva ou a do sistema antes de carregar os estilos e pintar a página. -->
    <script>
        (function() {
            var tema = 'light';
            try {
                var salvo = localStorage.getItem('cripto-laboratorio-tema');
                tema = salvo === 'light' || salvo === 'dark' ?
                    salvo :
                    (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            } catch (erro) {
                tema = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            document.documentElement.setAttribute('data-theme', tema);
        }());
    </script>
    <!-- Ajusta a largura e a escala da página para celulares e tablets. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Resume a finalidade educativa da página nos resultados de busca. -->
    <!-- htmlspecialchars protege o contexto HTML caso a descrição receba texto não confiável no futuro. -->
    <meta name="description" content="<?= htmlspecialchars($descricaoPagina ?? 'Plataforma educativa de criptografia e segurança da informação.', ENT_QUOTES, 'UTF-8') ?>">
    <!-- Permite que cada página inclua seu próprio título sem repetir este arquivo. -->
    <!-- htmlspecialchars impede que caracteres especiais do título sejam interpretados como marcação HTML. -->
    <title><?= htmlspecialchars($tituloPagina ?? 'CRIPTO Laboratório', ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Carrega as famílias tipográficas previstas no design system. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <!-- Abre a conexão segura com o servidor de fontes para reduzir atrasos. -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Red Hat Text, Instrument Sans e Red Hat Mono formam a hierarquia tipográfica do site. -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Red+Hat+Mono:wght@400;500;600&amp;family=Red+Hat+Text:wght@500;600;700&amp;display=swap" rel="stylesheet">
    <!-- Carrega os ícones usados no protótipo como fonte de símbolos. -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">

    <!-- Fixa Bootstrap na versão solicitada e confere o arquivo com Subresource Integrity. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Carrega primeiro as cores que sobrescrevem os padrões azuis do Bootstrap. -->
    <link href="css/tokens.css" rel="stylesheet">
    <!-- Carrega reset, tipografia, contêiner e foco acessível. -->
    <link href="css/base.css" rel="stylesheet">
    <!-- Carrega os componentes visuais compartilhados pelas páginas. -->
    <link href="css/componentes.css" rel="stylesheet">
    <!-- Carrega os estilos dos componentes interativos e dos conteúdos didáticos completos. -->
    <link href="css/interacoes.css" rel="stylesheet">
    <!-- Carrega estilos dos formulários usados nas páginas de demonstração. -->
    <link href="css/formulario.css" rel="stylesheet">
    <!-- Os scripts diferidos são executados após a leitura do documento HTML. -->
    <?php require __DIR__ . '/scripts.php'; ?>
</head>

<body>