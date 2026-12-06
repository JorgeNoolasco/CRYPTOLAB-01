<<<<<<< Updated upstream
=======
# Documentação técnica

## Execução

O projeto serve PHP diretamente pela raiz do repositório. Execute `php -S localhost:8000` e abra `http://localhost:8000`. Não há etapa de compilação nem dependência de banco de dados.

Na Vercel, `vercel.json` usa o runtime comunitário `vercel-php@0.9.0` para atender `index.php`, `historia.php` e `demo-senha.php`. O build copia `css/`, `js/` e `assets/img/` para `dist/`, usada como saída estática, e `api/` contém apenas adaptadores que incluem as páginas PHP originais. A pasta antiga `public/` fica fora da implantação.

## Hash de senha em PHP

`demo-senha.php` cria dois hashes independentes com `password_hash($senha, PASSWORD_DEFAULT)`. O PHP gera salt aleatório em cada chamada e inclui no resultado as informações necessárias a `password_verify()`. A senha de entrada não é impressa, gravada ou enviada a outro serviço. Para persistência em aplicações reais, a coluna de hash deve acomodar mudanças futuras de formato; a documentação do PHP recomenda até 255 caracteres.

A demonstração conserva hashes temporariamente em campos ocultos para que uma requisição seguinte possa verificar a tentativa. Esses valores vêm do cliente e são aceitos somente como material didático; não devem ser considerados um fluxo de autenticação ou de armazenamento de produção.

## Criptografia no navegador

- As cifras clássicas normalizam acentos via Unicode NFD e usam o alfabeto A–Z.
- O rotor Enigma usa ligações fixas e um único rotor; não reproduz a máquina histórica.
- Diffie–Hellman e RSA usam valores pequenos para que as operações sejam compreensíveis.
- AES-GCM gera um salt e IV novos, deriva uma chave PBKDF2 e reúne salt, IV e cifra em Base64.
- SHA-256 demonstra propriedades de hash; não é usado como armazenamento de senha.

Web Crypto requer um contexto seguro. O servidor local PHP em `localhost` fornece um contexto adequado nos navegadores compatíveis. O conteúdo do laboratório fica no navegador; os códigos não fazem requisições para enviar mensagens ou frases.

## Páginas e dados

`includes/marcos.php` é a lista de fonte única dos marcos. `historia.php` escapa os textos antes de renderizar abas e painéis. `includes/perguntas.php` guarda o conteúdo do quiz e `includes/secoes/quiz.php` constrói seus controles. Os arquivos JS procuram seus contêineres com atributos `data-*`, permitindo que o rodapé compartilhe scripts sem exigir cada componente em todas as páginas.

## Limites

As simulações clássicas e com números pequenos são estritamente didáticas. A demonstração PHP não tem usuários, sessão de login ou banco de dados. Esta plataforma não está pronta para operar como serviço de autenticação nem para receber segredos reais.
>>>>>>> Stashed changes
