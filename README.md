# Sistema de chamados

Atividade final de Desenvolvimento Full Stack — IFSP Guarulhos. Aluno: Kennedy Nganga, GRU3080293.

MVP em PHP e MySQL: funcionários abrem e acompanham seus chamados; o administrador atende os pedidos. O código foi desenvolvido com assistência de IA. A atividade permite esse uso, mas a demonstração e a explicação individual precisam ser feitas pelo aluno.

## Preparação

Use PHP 8.2 ou superior com PDO, pdo_mysql, mbstring, ctype e session; MySQL 8 ou MariaDB 10.11+. Testado com PHP 8.4 e MariaDB 11.8.9. MySQL 8 ainda não foi executado neste ambiente. Não há dependências de Composer ou Node.

1. Crie um banco vazio chamado `chamados`, com charset utf8mb4, no MySQL/MariaDB.
2. Importe `database/schema.sql` nesse banco pelo cliente SQL ou phpMyAdmin. Exemplo: `mysql -u root -p chamados < database/schema.sql`.
3. Crie um usuário de aplicação com SELECT, INSERT, UPDATE e DELETE somente nesse banco. Não use root na aplicação.
4. Copie `config.example.php` para `config.local.php` e ajuste host, porta, usuário e senha. Esse arquivo fica fora da pasta pública e está no `.gitignore`. Também é possível configurar DB_DSN, DB_USER e DB_PASSWORD no ambiente.
5. Escolha uma senha de demonstração, de 8 a 72 bytes, e execute o seed em banco vazio.

Linux/macOS:
```bash
export DEMO_PASSWORD='EscolhaUmaSenhaLocal'
php database/seed.php
php -S 127.0.0.1:8081 -t public
```

PowerShell:
```powershell
$env:DEMO_PASSWORD='EscolhaUmaSenhaLocal'
php database/seed.php
php -S 127.0.0.1:8081 -t public
```

Abra http://127.0.0.1:8081. A senha escolhida acima vale para as três contas fictícias:

| Conta | Perfil |
|---|---|
| carlos@example.test | Funcionário |
| mariana@example.test | Funcionário |
| roberto@example.test | Administrador |

O seed recusa um banco que já contém usuários. Não execute testes no banco com trabalho real: a suíte cria, altera e remove dados. O servidor embutido do PHP é destinado à demonstração local. Em hospedagem, configure HTTPS e a raiz do site como `public/`.

## Organização

- `public/`: pontos de entrada e CSS; única pasta exposta pelo servidor.
- `src/bootstrap.php`: sessão, autorização, CSRF, validação e escape.
- `src/database.php`: conexão PDO.
- `templates/`: cabeçalho e rodapé.
- `database/`: esquema e inicialização.
- `tests/`: integração HTTP e inspeção de hashes.

## Demonstração

Entre como Carlos, abra um chamado e altere seu título. Tente acessar o chamado 2, que é de Mariana: o servidor deve responder 404. Entre como Roberto, avance o chamado de Carlos para Em atendimento e depois Resolvido, registrando a resposta. Carlos consegue consultar, mas perde edição e exclusão quando o atendimento começa. Faça logout e tente voltar à página privada.

## Testes

Com banco descartável recém-inicializado e servidor em execução:
```bash
python -m pip install requests
python tests/integration.py
php tests/passwords.php
```

DEMO_PASSWORD precisa estar definida no mesmo terminal e conter a senha do seed. TEST_BASE_URL permite trocar a URL local. O segundo teste deve rodar com a mesma configuração de banco. Leia `TESTES.md` para resultados e limites. `GUIA_DE_ESTUDO.md` serve para preparar a explicação individual.

## Entrega

O repositório inclui os documentos pedidos e commits reais de desenvolvimento. A URL GitHub ainda precisa ser criada/publicada e conferida antes de ser enviada à atividade. Nenhuma URL foi inventada. A inspeção visual no navegador permanece pendente.
