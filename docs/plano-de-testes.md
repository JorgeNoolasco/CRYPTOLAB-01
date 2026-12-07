# Plano de testes

Roteiro manual para a revisão da plataforma. Preencha **Resultado observado** durante a execução; cada cenário deve ser repetido após mudanças relevantes.

| Cenário | Procedimento | Resultado esperado | Resultado observado |
| --- | --- | --- | --- |
| Gerar hash fictício | Em `demo-senha.php`, use um valor inventado e pressione **Gerar hashes**. | Dois hashes aparecem; a senha digitada não aparece na resposta. | |
| Verificar senha correta | Com os dois hashes do exemplo, informe a mesma senha fictícia. | A verificação aceita os dois hashes. | |
| Verificar senha incorreta | Informe um texto diferente do que gerou os hashes. | A tentativa é rejeitada sem revelar a senha original. | |
| Campo vazio | Envie o formulário sem preencher a senha. | A validação do navegador ou do servidor apresenta uma orientação compreensível. | |
| Salt independente | Gere dois hashes da mesma senha em uma única execução. | Os textos dos hashes são diferentes e os dois verificam a mesma tentativa. | |
| Hash SHA-256 | Envie duas mensagens e compare os resumos com dados diferentes. | O PHP apresenta os resumos e um exemplo com salt. | |
| Cifras clássicas | Envie texto fictício para Escítala, César e Enigma. | Os resultados aparecem no retorno POST e a aba enviada continua selecionada. | |
| Análise de frequência | Envie texto cifrado, uma entrada vazia e uma entrada acima do limite. | A estimativa é marcada como aproximada; entradas vazias ou longas não causam erro interno. | |
| Diffie–Hellman e RSA | Envie os valores padrão e valores fora dos limites. | Os exemplos válidos apresentam as contas; os inválidos recebem orientação curta. | |
| Teclado na linha do tempo | Abra `historia.php`; use Tab, setas, Home e End nos marcos. | Foco visível, um seletor ativo, painel correto e estado “Marco N de 8”. | |
| Layout em 360 px | Abra Início e História em viewport de 360 px e percorra as seções. | Não há rolagem horizontal da página; menus, tabela e linha do tempo continuam acessíveis. | |
| Laboratório por teclado | Abra as abas e navegue com setas, Home e End. | Uma aba selecionada por vez, painel correspondente visível e foco perceptível. | |
| AES-GCM no servidor | Cifre texto fictício, copie o pacote e tente decifrar com a mesma frase e com uma frase incorreta. | O texto original retorna somente com pacote e frase corretos. | |

## Verificações executáveis

- `php -l` em todos os arquivos PHP da plataforma.
- Requisições locais GET/POST para validar todas as demonstrações, token CSRF, entradas vazias e limites.
- `node --check` para sintaxe dos arquivos JavaScript, quando Node estiver disponível.

As capturas de tela de revisão ficam descritas em [evidencias/LEIAME.md](../evidencias/LEIAME.md).
