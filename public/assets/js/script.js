// Aguarda o carregamento completo do HTML
document.addEventListener('DOMContentLoaded', function () {

    // Seleciona o símbolo da logo
    const logo = document.querySelector('.logo-simbolo');

    // Função responsável por executar a animação
    function animarLogo() {

        // Remove a classe para permitir uma nova animação
        logo.classList.remove('animar');

        // Reinicia o ciclo de animação
        void logo.offsetWidth;

        // Adiciona novamente a classe de animação
        logo.classList.add('animar');
    }

    // Executa a animação quando a página é carregada
    animarLogo();

    // Seleciona o botão temporário de teste
const botaoTeste = document.querySelector('#testar-animacao');

// Executa a animação quando o botão for clicado
botaoTeste.addEventListener('click', animarLogo);

});