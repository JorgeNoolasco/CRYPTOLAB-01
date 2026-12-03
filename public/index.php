<?php
// Inclui o cabeçalho da plataforma
require __DIR__ . '/../resources/views/layouts/header.php';
?>

<!-- Conteúdo principal da página -->
<main>

    <!-- Seção inicial da plataforma -->
    <section id="inicio" class="secao-inicio">

    <!-- Conteúdo textual da apresentação -->
    <div class="inicio-conteudo">

        <!-- Identificação da plataforma -->
        <span class="inicio-selo">
            Plataforma educacional de segurança digital
        </span>

        <!-- Título principal -->
        <h1>
            A segurança começa
            pelo conhecimento.
        </h1>

        <!-- Texto de apresentação -->
        <p class="inicio-descricao">
            Explore o universo da criptografia, descubra como
            as informações são protegidas e experimente na
            prática os mecanismos utilizados para proteger
            dados e senhas.
        </p>

        <!-- Botões de navegação -->
        <div class="inicio-acoes">

            <a href="#evolucaoCriptografia" class="botao-principal">
                Conhecer a criptografia
            </a>

            <a href="#quiz" class="botao-secundario">
                <i data-lucide="message-circle-question-mark"></i>

                <span>Quiz</span>
            </a>
        </div>

    </div>

    <!-- Imagem relacionada à história da criptografia -->
    <div class="inicio-imagem">

        <img
            src="/assets/img/img_alan_turing.jpeg"
            alt="Alan Turing diante da máquina Enigma"
            class="imagem-alan-turing"
        >

    </div>

    </section>

    <!-- Botão temporário para testar a animação da logo -->
    <button type="button" id="testar-animacao">
        Testar animação da logo
    </button>

</main>

<!-- Inicializa os ícones Lucide -->
<script>
    lucide.createIcons();
</script>

<!-- Carrega o JavaScript da plataforma -->
<script src="./assets/js/script.js"></script>

<?php
// Inclui o rodapé da plataforma
require __DIR__ . '/../resources/views/layouts/footer.php';
?>