<<<<<<< Updated upstream
=======
# CRIPTO Laboratório

Plataforma educativa em português brasileiro para estudar criptografia, história dos métodos e segurança da informação. O site apresenta uma página inicial com seções por âncora, uma linha do tempo interativa e uma demonstração PHP de hash de senhas.

## Requisitos

- PHP 8.0 ou superior com a extensão padrão de hash habilitada.
- Node.js 22 para gerar a pasta estática durante o build na Vercel.
- Navegador atual. As demonstrações AES-GCM e SHA-256 usam Web Crypto e requerem `localhost` ou HTTPS.
- Conexão com a internet para carregar Bootstrap 5.3.3 e as fontes externas já previstas no layout.

Não há pacotes npm ou Composer para instalar. O projeto não conecta a banco de dados.

## Publicar na Vercel

O arquivo `vercel.json` configura as três páginas PHP como funções serverless pelo runtime comunitário `vercel-php@0.9.0`. O build usa Node.js 22 para copiar `css/`, `js/` e `assets/img/` para `dist/`, a saída estática da implantação. Não há variáveis de ambiente ou banco de dados para configurar.

Para publicar, importe este repositório na Vercel e mantenha o preset **Other** e as configurações de build detectadas pelo `vercel.json`. Depois, clique em **Deploy**. As páginas `/`, `/historia.php` e `/demo-senha.php` são encaminhadas às funções PHP em `api/`.

## Executar localmente

1. Abra um terminal na pasta raiz do repositório.
2. Inicie o servidor PHP:

   ```powershell
   php -S localhost:8000
   ```

3. Acesse `http://localhost:8000` no navegador.
4. Use o menu para abrir História, Aprenda, Técnicas, Laboratório, Segurança e Quiz.

## Demonstração de senha

1. Em Laboratório, abra **Demonstração PHP**.
2. Digite apenas uma senha inventada para o exercício e gere os hashes.
3. Compare os dois resultados: chamadas independentes produzem hashes diferentes por causa do salt.
4. Digite a mesma senha fictícia no campo de verificação. O PHP compara a tentativa com cada hash usando `password_verify()`.
5. Faça uma tentativa diferente para observar a rejeição.

Não use uma senha real nesta página. O formulário não grava dados; a demonstração do banco de dados é apenas SQL ilustrativo em `docs/sql-exemplo.sql`.

## Estrutura principal

| Caminho | Finalidade |
| --- | --- |
| `index.php` | Página inicial com conteúdo, laboratório, quiz e equipe |
| `historia.php` | Linha do tempo interativa e fontes dos oito marcos |
| `demo-senha.php` | Demonstração PHP de `password_hash()` e `password_verify()` |
| `includes/` | Cabeçalho, rodapé, seções, dados históricos e perguntas |
| `css/` | Tokens visuais, estilos base, componentes e interações |
| `js/` | Navegação, abas, quiz e demonstrações didáticas |
| `docs/` | SQL de referência, requisitos, estrutura, documentação técnica e plano de testes |
| `evidencias/` | Instruções para guardar capturas de tela da revisão |

## Tecnologias

- PHP 8+ para montar páginas e demonstrar a API nativa de hash de senhas.
- HTML semântico, CSS próprio e Bootstrap 5.3.3 via CDN.
- JavaScript nativo para controles interativos.
- Web Crypto (`SubtleCrypto`) para AES-GCM, PBKDF2 e SHA-256 no navegador.

## Créditos, referências e limites

As referências históricas e técnicas aparecem junto aos marcos em `historia.php`; as referências institucionais estão no final da página inicial. O repositório do trabalho é [JorgeNoolasco/CRYPTOLAB-01](https://github.com/JorgeNoolasco/CRYPTOLAB-01).

As cifras clássicas, rotor Enigma simplificado e exemplos de RSA/Diffie–Hellman com números pequenos são exercícios conceituais e não protegem dados. SHA-256 simples não deve ser usado para armazenar senhas. Para esse fim em PHP, use `password_hash()` e `password_verify()` no servidor, com armazenamento e controles adequados. Esta plataforma não é um sistema de autenticação nem deve ser usada em produção.
>>>>>>> Stashed changes
