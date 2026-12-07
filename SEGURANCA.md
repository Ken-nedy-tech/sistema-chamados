# Segurança implementada

| Requisito | Onde e como |
|---|---|
| RS01 Senhas | Cadastro e seed usam password_hash; login usa password_verify. VARCHAR(255) permite evolução do algoritmo. |
| RS02 Sessão | require_login consulta a conta da sessão no banco antes de liberar cada página privada. |
| RS03 Perfil | require_admin protege admin.php; o perfil vem do banco, não do formulário. |
| RS04 SQL Injection | Valores externos são parâmetros de PDO; emulação desativada. Fragmentos SQL condicionais são constantes do código. |
| RS05 XSS | e() usa htmlspecialchars com aspas e UTF-8; descrições e respostas são texto. CSP restringe scripts e recursos. |
| RS06 IDOR | ticket_for_user adiciona user_id à consulta do funcionário. ID inexistente e alheio produzem 404. Escritas também verificam propriedade. |
| RS07 CSRF | Cada POST exige token aleatório da sessão, comparado com hash_equals, inclusive login, cadastro e logout. |
| RS08 Sessão | Login regenera o identificador; logout apaga os dados e o cookie e destrói a sessão. Cookie HttpOnly, SameSite=Lax e Secure quando HTTPS. |
| RS09 Validação | Servidor valida tamanhos, campos permitidos, e-mail, IDs e enumerações. Erros mantêm campos não secretos. |
| RS10 Privilégios | Cadastro usa perfil funcionário fixo; administrador nasce somente no seed CLI. |

## Regras que exigem mais de um teste

Ocultar botões ajuda a navegação, mas não autoriza operações. Um POST manual passa pelas mesmas verificações. A edição usa transação e SELECT FOR UPDATE para conferir o estado atual; a exclusão do funcionário contém user_id e status pendente no próprio DELETE. Assim, começar um atendimento entre a leitura e a alteração não permite modificar um pedido já em atendimento.

O fluxo administrativo permite manter o estado ao corrigir uma resposta ou avançar apenas uma etapa: pendente → em_atendimento → resolvido. Resolver exige resposta. Ações destrutivas usam confirmação e POST. Administração não recebe uma função para alterar a descrição do funcionário.

## Decisões de dados

INT UNSIGNED é suficiente para a escala acadêmica. A chave estrangeira impede chamados órfãos. ON DELETE RESTRICT preserva o vínculo com o autor; exclusão de contas não está no escopo. E-mail possui restrição UNIQUE além da validação de aplicação. ENUM limita os valores válidos. TEXT comporta descrição e resposta, com limites adicionais no servidor. DATETIME é armazenado em UTC e mostrado no fuso de São Paulo.

## Limites conhecidos

Não foram implementados rate limiting, expiração por inatividade, recuperação de senha ou trilha de auditoria. HTTPS não foi testado no servidor local. Não houve auditoria externa, teste de carga ou avaliação de navegador completa. Cabeçalhos e escape reduzem riscos, mas não equivalem a uma certificação de segurança.

A revisão não encontrou uma vulnerabilidade explorável nos casos executados. Foram encontrados problemas do ambiente de teste (diretório de sessões e extensão ctype indisponíveis), corrigidos na configuração do PHP. Não se apresentam esses problemas como vulnerabilidades da aplicação.
