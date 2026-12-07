# Sistema de chamados — planejamento

Kennedy Kangethe Nganga — GRU3080293
Preparação assistida por ChatGPT/Codex em 02/12/2026.

## Objetivo
Organizar os pedidos de suporte de uma empresa fictícia. O funcionário abre e acompanha os próprios chamados. O administrador atende e responde. Esta atividade é independente do Pata Renda.

## Escopo
Cadastro, login, logout, painel com contagens, abertura, consulta, edição e exclusão de chamados pendentes pelo autor. O administrador consulta todos, responde, avança o atendimento e pode excluir qualquer chamado. Não inclui anexos, chat, envio de e-mail ou recuperação de senha.

## Arquitetura
PHP com páginas renderizadas no servidor, PDO e MySQL. `public/` é a única pasta exposta pelo servidor. `src/` reúne conexão, validações e regras de acesso. `templates/` contém os componentes visuais. `database/` contém esquema e inicialização via linha de comando. O CSS é local: esta atividade final não exige uma biblioteca visual.

Fluxo: formulário → validação da sessão e CSRF → validação de dados e permissão → consulta parametrizada → redirecionamento 303 → página com confirmação. GET não altera dados. Cadastro público não recebe o perfil do formulário.

O banco é relacional porque cada chamado pertence a um usuário. Escolhi um monólito pequeno para conseguir acompanhar todo o caminho da requisição. Uma SPA exigiria outra camada de autenticação e build sem melhorar o fluxo obrigatório.

## Backlog
| ID | Entrega | Origem | Depende de | Aceite |
|---|---|---|---|---|
| T01 | Esquema e dados fictícios | RF01, RF03 | — | Inicializar do zero com administrador e dois funcionários |
| T02 | Cadastro e autenticação | RF01, RF02, RS01, RS08, RS10 | T01 | Duplicata recusada; perfil fixo; sessão renovada; logout invalida |
| T03 | Painel e consulta | RF05, RS02, RS03, RS06 | T02 | Funcionário vê só seus totais e registros; administrador vê todos |
| T04 | Criar e editar chamados | RF03, RF04, RS04–RS07, RS09 | T03 | Criar sempre pendente; somente autor edita pendente; preservar valores inválidos |
| T05 | Atendimento e exclusão | RF04, RS03, RS06, RS07 | T04 | Administrador responde e avança um estado; exclusão exige confirmação |
| T06 | Auditoria e documentação | RS01–RS10 | T05 | Executar e registrar os 12 testes do enunciado, corrigir falhas |

Todos os itens acima são Must. Paginação, busca, limitação de tentativas, auditoria de ações e expiração por inatividade ficam fora desta entrega.

## Decisões de negócio
- O fluxo de status é estrito: pendente → em atendimento → resolvido. A resposta pode ser atualizada mantendo o estado. Não há reabertura ou salto direto.
- A exclusão física é permitida pelo enunciado. Uma versão operacional poderia usar exclusão lógica; não foi acrescentada neste MVP.
- O administrador mantém a resposta e o status, sem reescrever o relato do funcionário.
- Senha de 8 a 72 bytes; limite superior evita truncamento do bcrypt. Senhas não são cortadas nem têm espaços removidos.
- E-mail é normalizado para minúsculas e protegido por UNIQUE; campos de texto têm limites também no servidor.
- Usuários não podem ser excluídos por este MVP. A chave estrangeira impede remover um autor com chamados.

## Riscos e limites
Aplicação acadêmica com dados fictícios. Para uso real: HTTPS, política de retenção, recuperação de conta, limitação de tentativas, monitoramento, backups e revisão operacional. Não se declara implantação pública realizada. O prazo de duas horas do enunciado não é apresentado como tempo real desta preparação.
