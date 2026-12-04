<?php
/**
 * Arquivo: includes/head.php
 * Descrição: Renderiza o início do documento HTML5 (<head>, fontes oficiais,
 *            Bootstrap 5.3.3 via CDN jsDelivr, CSS do Design System e abertura
 *            do <body> com link de acessibilidade "Pular para o conteúdo").
 * Usado por: index.php, historia.php e demo-senha.php (via require)
 * Data: 2026-12-03
 */

// Garante valores padrão caso a página chamadora não tenha definido todas as variáveis.
$tituloPagina = $tituloPagina ?? 'CRIPTO Laboratório'; // Título exibido na aba do navegador.
$descricaoPagina = $descricaoPagina ?? 'Plataforma educacional dedicada ao ensino acessível e interativo de criptografia e segurança web.'; // Resumo para SEO e acessibilidade.
$classeBody = $classeBody ?? 'secao-superficie'; // Classe de fundo padrão do corpo da página.
$cssExtras = $cssExtras ?? []; // Lista opcional de folhas de estilo específicas da página atual.
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Codificação de caracteres UTF-8 para suportar acentuação em português -->
    <meta charset="UTF-8">
    <!-- Configuração responsiva essencial para telas a partir de 360px -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Descrição escapada com htmlspecialchars para prevenir injeção de HTML (XSS) -->
    <meta name="description" content="<?= htmlspecialchars($descricaoPagina, ENT_QUOTES, 'UTF-8') ?>">
    <!-- Título da página protegido contra XSS com htmlspecialchars -->
    <title><?= htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Pré-conexão com o Google Fonts para acelerar o carregamento das fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Fontes oficiais do Design System: Instrument Sans, Red Hat Mono e Red Hat Text -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Red+Hat+Mono:wght@400;500;600&amp;family=Red+Hat+Text:wght@500;600;700&amp;display=swap" rel="stylesheet">

    <!-- Biblioteca de ícones Material Symbols Outlined usada no protótipo -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">

    <!-- Bootstrap 5.3.3 com versão fixada via CDN jsDelivr (sem build, sem Node) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS do projeto: primeiro tokens (sobrescreve o Bootstrap), depois base e componentes -->
    <link rel="stylesheet" href="css/tokens.css">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/componentes.css">

    <?php foreach ($cssExtras as $caminhoCss): // Carrega CSS específico da página atual (ex.: linha do tempo ou formulário). ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($caminhoCss, ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; // Fim do carregamento de CSS extra. ?>
</head>
<body class="<?= htmlspecialchars($classeBody, ENT_QUOTES, 'UTF-8') ?>">
    <!-- Link visível ao focar via teclado para pular o menu e ir direto ao conteúdo -->
    <a href="#conteudo-principal" class="pular-conteudo">Pular para o conteúdo</a>

    <!-- Container geral em coluna para manter o rodapé fixado ao fim da página -->
    <div class="estrutura-pagina">
