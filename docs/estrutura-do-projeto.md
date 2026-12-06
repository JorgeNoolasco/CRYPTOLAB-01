<<<<<<< Updated upstream
=======
# Estrutura do projeto

## Páginas de navegação

- `index.php` é a página Início e reúne as seções que o menu acessa por âncoras.
- `historia.php` monta a linha do tempo a partir do array de `includes/marcos.php`.
- `demo-senha.php` executa localmente as operações PHP de gerar e conferir hashes.

## Organização de código

- `includes/head.php` abre o documento HTML e inclui fontes, Bootstrap e CSS.
- `includes/cabecalho.php` e `includes/rodape.php` reúnem navegação, identificação e scripts.
- `includes/secoes/` contém os módulos da página inicial.
- `includes/perguntas.php` guarda perguntas, alternativas e justificativas.
- `js/cripto/` contém as funções das cifras clássicas e das APIs de criptografia do navegador.
- `css/tokens.css`, `base.css`, `componentes.css` e `interacoes.css` separam cores, base, componentes e interações.
- `docs/` registra requisitos, plano de teste, referências SQL e orientação técnica.
- `evidencias/` explica quais capturas podem documentar a revisão visual.
- `api/` adapta as três páginas PHP para funções serverless da Vercel.
- `scripts/prepare-vercel.mjs` copia os arquivos CSS, JavaScript e imagens para `dist/` durante o build de produção.
- `dist/` é a pasta de arquivos estáticos gerada para a implantação. `public/` preserva um protótipo anterior e fica fora do deploy.

## Fluxo das demonstrações

As cifras clássicas, o rotor Enigma didático, Diffie–Hellman e RSA rodam em JavaScript no navegador. AES-GCM, PBKDF2 e SHA-256 usam Web Crypto no navegador. A demonstração `demo-senha.php` chama as funções nativas do PHP durante cada requisição; não usa banco de dados nem persiste senhas.

## Referências anteriores do repositório

As pastas `app/`, `resources/`, `gemini/` e `public/` preservam versões anteriores do trabalho. A navegação atual começa pelos arquivos PHP na raiz descritos acima.
>>>>>>> Stashed changes
