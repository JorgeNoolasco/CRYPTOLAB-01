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

## Fluxo das demonstrações

As cifras clássicas, o rotor Enigma didático, Diffie–Hellman e RSA rodam em JavaScript no navegador. AES-GCM, PBKDF2 e SHA-256 usam Web Crypto no navegador. A demonstração `demo-senha.php` chama as funções nativas do PHP durante cada requisição; não usa banco de dados nem persiste senhas.

## Referências anteriores do repositório

Pastas como `app/`, `public/`, `resources/` e `gemini/` pertencem a versões e materiais anteriores preservados no repositório. A navegação atual começa pelos arquivos PHP na raiz descritos acima.
