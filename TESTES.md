# Resultados executados

Ambiente local descartável: PHP 8.4, MariaDB 11.8.9, Python requests. Execução automatizada com três contas fictícias do seed. Evidência bruta: tests/resultado-executado.txt. Foram aprovadas 22 verificações HTTP e uma inspeção dos hashes no banco.

| Checklist do professor | Resultado | Evidência |
|---|---|---|
| 01 Sem autenticação | Aprovado | Página privada redireciona ao login (303). |
| 02 Senha incorreta | Aprovado | Não cria sessão autenticada. |
| 03 Senhas no banco | Aprovado | Hash diferente de texto puro; password_verify confirma a senha de teste. |
| 04 IDOR | Aprovado | Leitura, edição e exclusão de chamado alheio retornam 404. |
| 05 Perfil adulterado | Aprovado | Cadastro mantém funcionário. |
| 06 Área administrativa | Aprovado | Funcionário recebe 403. |
| 07 Status adulterado | Aprovado | Requisições indevidas recusadas. |
| 08 SQL Injection | Aprovado no caso executado | Payload de login não autentica; consultas parametrizadas revisadas. |
| 09 XSS | Parcial; navegador pendente | HTML recebido contém script escapado e CSP; não houve execução em navegador. |
| 10 CSRF | Aprovado | POST sem token retorna 403 sem alterar registro. |
| 11 Edição/exclusão em atendimento | Aprovado | Token válido do funcionário; bloqueio explícito pela regra do status. |
| 12 Logout | Aprovado | Página privada e repetição do cookie antigo exigem login. |

Contagem conservadora do checklist: **11 aprovados, 0 reprovados, 1 pendente de validação completa (XSS em navegador)**. Os testes extras cobrem e-mail duplicado, dados preservados na validação, edição, exclusão autorizada, transição inválida, atendimento e separação dos painéis.

## Correções durante a validação

O PHP isolado inicialmente não tinha diretório de sessão gravável nem extensão ctype carregada. A configuração de teste foi corrigida; a suíte foi executada novamente. Na revisão do teste 11, o token foi corrigido para pertencer a Carlos. A mensagem da resposta também passou a ser verificada para confirmar que o bloqueio ocorreu pela regra de edição.

## Falta conferir

No navegador, inserir HTML de teste na descrição e confirmar que aparece como texto, sem executar. Conferir o fluxo visual em celular/desktop, teclado, foco e confirmação de exclusão. Não foi realizado teste por colega ou teste de carga. Repetir os testes após mudanças que afetem essas regras.
