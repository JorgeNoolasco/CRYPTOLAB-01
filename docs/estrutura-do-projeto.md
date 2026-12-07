# Estrutura do projeto

## Entrada e páginas

- `index.php` é o único ponto de entrada principal e monta as seções da página inicial.
- `historia.php` exibe a linha do tempo a partir de `includes/marcos.php`.
- `demo-senha.php` demonstra `password_hash()` e `password_verify()`.
- `api/index.php` é mantido como adaptador mínimo das rotas `/` e `/index.php` na Vercel; ele inclui a página principal. `api/historia.php` e `api/demo-senha.php` adaptam as outras rotas configuradas em `vercel.json`.

## Organização

- `includes/` contém o cabeçalho e menu compartilhados, as seções da página inicial, o carregamento de scripts, o rodapé e os dados da linha do tempo.
- `assets/img/` guarda as imagens usadas pelas páginas.
- `css/` separa tokens, estilos-base, componentes, interações e formulários.
- `js/` contém apenas o menu móvel, o scroll-spy e estados visuais das abas e da linha do tempo.
- `app/controllers/` recebe os formulários POST; `app/services/` contém as operações de cifras, hash e senha.
- `resources/data/` conserva os arquivos JSON de conceitos, métodos e referências.
- `api/` contém somente os adaptadores de rota usados no deploy da Vercel.
- `scripts/prepare-vercel.mjs` prepara CSS, JavaScript e imagens para a saída estática `dist/`.
- `docs/` e `evidencias/` guardam documentação e orientação para capturas da revisão.

O servidor PHP local é iniciado na raiz do repositório com `php -S localhost:8000`.
