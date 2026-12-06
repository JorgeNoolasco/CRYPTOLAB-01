# Plano de testes

Roteiro manual para a revisão da plataforma. Preencha **Resultado observado** durante a execução; cada cenário deve ser repetido após mudanças relevantes.

| Cenário | Procedimento | Resultado esperado | Resultado observado |
| --- | --- | --- | --- |
| Gerar hash fictício | Em `demo-senha.php`, use um valor inventado e pressione **Gerar hashes**. | Dois hashes aparecem; a senha digitada não aparece na resposta. | |
| Verificar senha correta | Com os dois hashes do exemplo, informe a mesma senha fictícia. | A verificação aceita os dois hashes. | |
| Verificar senha incorreta | Informe um texto diferente do que gerou os hashes. | A tentativa é rejeitada sem revelar a senha original. | |
| Campo vazio | Envie o formulário sem preencher a senha. | A validação do navegador ou do servidor apresenta uma orientação compreensível. | |
| Salt independente | Gere dois hashes da mesma senha em uma única execução. | Os textos dos hashes são diferentes e os dois verificam a mesma tentativa. | |
| Teclado na linha do tempo | Abra `historia.php`; use Tab, setas, Home e End nos marcos. | Foco visível, um seletor ativo, painel correto e estado “Marco N de 8”. | |
| Quiz completo | Responda às cinco questões e altere uma resposta já selecionada. | Feedback é atualizado; pontuação reflete as escolhas; gabarito aparece após todas. | |
| Layout em 360 px | Abra Início e História em viewport de 360 px e percorra as seções. | Não há rolagem horizontal da página; menus, tabela e linha do tempo continuam acessíveis. | |
| Laboratório por teclado | Abra as abas e navegue com setas, Home e End. | Uma aba selecionada por vez, painel correspondente visível e foco perceptível. | |
| AES-GCM local | Em `localhost`, cifre texto fictício, decifre e altere um caractere do pacote. | Mensagem original retorna; pacote alterado ou frase errada falha na autenticação. | |

## Verificações executáveis

- `php -l` em todos os arquivos PHP da plataforma.
- Requisições locais GET/POST para validar geração, erro vazio e conferência de senha.
- `node --check` para sintaxe dos arquivos JavaScript, quando Node estiver disponível.

As capturas de tela de revisão ficam descritas em [evidencias/LEIAME.md](../evidencias/LEIAME.md).
