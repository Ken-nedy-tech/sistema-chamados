# Preparação para a explicação individual

Material de estudo, não registro de respostas pessoais já dadas pelo aluno.

1. **Autenticação e autorização:** autenticação confirma quem entrou; autorização decide o que essa pessoa pode fazer.
2. **Senha em texto puro:** quem ler o banco obteria todas as senhas. O sistema armazena hash e compara a senha recebida usando password_verify.
3. **Hashing e criptografia:** hash não tem operação de decodificação por chave. Criptografia é reversível quando se tem a chave apropriada.
4. **Identificação:** o navegador envia o cookie da sessão; a sessão guarda user_id; current_user consulta a conta no banco.
5. **Permissões:** funções compartilhadas em src/bootstrap.php e verificações específicas em cada rota.
6. **Botão oculto:** alguém pode montar a URL ou requisição manualmente. O servidor precisa bloquear independentemente da tela.
7. **ID alheio:** para funcionário, a consulta exige simultaneamente ID e autor da sessão; não acha o registro e devolve 404.
8. **Prepared statements:** a estrutura SQL fica separada dos valores recebidos, que são tratados como dados.
9. **CSRF:** token liga o POST à sessão; uma página externa não conhece esse valor para forjar uma ação válida.
10. **Escalonamento:** o formulário público não escolhe perfil. O INSERT grava funcionário mesmo que alguém envie administrador.
11. **Front-end:** validação no navegador pode ser desativada ou ignorada por uma requisição manual.
12. **Logout:** destrói dados e cookie. A suíte também tentou reutilizar o cookie antigo, sem conseguir acesso.
13. **Vulnerabilidade identificada:** não há falha explorável comprovada nos testes feitos. Cite os limites de cobertura, sem inventar um achado.
14. **Decisão revisada:** a suíte foi ajustada para usar o token da conta correta. Isso é uma revisão feita pelo assistente. Para a resposta pessoal, explique uma decisão que você realmente revisou.
15. **Demonstração:** use Carlos e Mariana em sessões distintas, tente consultar/alterar um registro alheio, mostre o bloqueio e confirme que o registro original permanece.

Pratique o fluxo sem decorar frases. Abra o arquivo citado, explique uma condição e mostre o resultado no sistema.
