# Registro de assistência por IA

Este arquivo resume o trabalho efetivamente realizado nesta conversa. Não é uma transcrição literal de prompts que Kennedy tenha digitado, nem comprova uma execução individual em duas horas.

## Pedido do aluno

Concluir as atividades ainda sem envio da disciplina, usando o projeto já compartilhado e linguagem natural, com esclarecimentos quando necessários.

## Etapas realizadas pelo assistente

1. Ler a atividade final e separar o sistema de chamados do projeto Pata Renda.
2. Produzir planejamento, backlog e arquitetura simples em PHP/PDO.
3. Criar esquema e seed com administrador e dois funcionários fictícios.
4. Implementar autenticação, autorização, CRUD e atendimento em etapas versionadas.
5. Escrever testes HTTP que tentam contornar permissões, adulterar perfil/status e enviar SQL/HTML.
6. Executar os testes, corrigir a configuração local do PHP e repetir a validação.
7. Revisar a própria suíte: substituir token do administrador pelo token correto de Carlos no teste de edição bloqueada, evitando um resultado positivo pela razão errada; adicionar teste de e-mail duplicado e exclusão válida do autor.
8. Documentar resultados executados e deixar inspeção de navegador explicitamente pendente.

## Decisões adotadas

Usar PHP sem framework diminui a quantidade de abstrações que precisam ser explicadas. Concentrar as verificações comuns em bootstrap.php facilita localizar regras de segurança. Usar transação na edição evita uma alteração baseada em status antigo. Essas são decisões da implementação assistida; a opinião pessoal do aluno deve ser acrescentada por ele após revisar o código.

## Pendências autorais

Kennedy deve explicar quais decisões compreendeu, o que alteraria e como demonstraria os testes. Não foi inventado um relato de vulnerabilidade encontrada ou de sugestão rejeitada pelo aluno.
