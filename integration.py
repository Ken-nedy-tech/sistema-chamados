"""Testes locais com dados fictícios. Use somente em banco descartável inicializado pelo seed.
Requer Python 3 e requests. TEST_BASE_URL aponta para a aplicação local.
DEMO_PASSWORD deve ser a mesma senha escolhida no seed.
"""
import html
import os
import re
import time
import requests

BASE = os.environ.get('TEST_BASE_URL', 'http://127.0.0.1:8081').rstrip('/')
PASSWORD = os.environ['DEMO_PASSWORD']
results = []

def session():
    s = requests.Session()
    s.trust_env = False
    return s

def get(s, path):
    return s.get(BASE + '/' + path, timeout=10, allow_redirects=False)

def post(s, path, data):
    return s.post(BASE + '/' + path, data=data, timeout=10, allow_redirects=False)

def token(response):
    assert response.status_code == 200, (response.status_code, response.text[:300])
    return re.search(r'name="csrf" value="([a-f0-9]+)"', response.text)[1]

def check(name, condition, evidence):
    results.append((name, bool(condition), evidence))
    print(('PASS' if condition else 'FAIL') + ' | ' + name + ' | ' + evidence, flush=True)
    assert condition, name

def login(email):
    s = session()
    csrf = token(get(s, 'login.php'))
    previous = s.cookies.get('chamados_session')
    r = post(s, 'login.php', {'csrf': csrf, 'email': email, 'password': PASSWORD})
    assert r.status_code == 303
    assert s.cookies.get('chamados_session') != previous
    return s

anonymous = session()
r = get(anonymous, 'index.php')
check('01 Acesso sem autenticação', r.status_code == 303 and r.headers['Location']=='login.php', 'GET index.php → 303 login.php')
csrf = token(get(anonymous, 'login.php'))
r = post(anonymous, 'login.php', {'csrf': csrf, 'email': 'carlos@example.test', 'password':'incorreta'})
check('02 Credenciais inválidas', r.status_code == 200 and 'E-mail ou senha incorretos' in r.text and get(anonymous,'index.php').status_code==303, 'Senha incorreta não cria sessão autenticada')

carlos = login('carlos@example.test')
mariana = login('mariana@example.test')
admin = login('roberto@example.test')
check('Sessão regenerada', True, 'Identificador mudou após os três logins')

r = get(carlos,'ticket.php?id=2')
check('04 IDOR', r.status_code==404 and 'Falha de conexão' not in r.text, 'Carlos não consegue consultar o chamado 2 de Mariana')
csrf = token(get(carlos,'ticket-form.php?id=1'))
for path in ['ticket-form.php?id=2','ticket-delete.php?id=2']:
    assert post(carlos,path,{'csrf':csrf,'confirm':'yes','titulo':'Invasão','descricao':'Teste inválido','categoria':'rede','prioridade':'alta'}).status_code == 404
check('IDOR nas alterações', True, 'POST de edição e exclusão de registro alheio → 404')

unique = str(time.time_ns())
attacker = session(); csrf = token(get(attacker,'register.php'))
payload={'csrf':csrf,'nome':'Teste '+unique,'email':f'teste{unique}@example.test','password':PASSWORD,'confirmation':PASSWORD,'perfil':'administrador'}
r=post(attacker,'register.php',payload)
assert r.status_code==303
attacker=login(payload['email'])
check('05 Escalonamento de privilégios', get(attacker,'admin.php?id=1').status_code==403 and 'Funcionário' in get(attacker,'index.php').text, 'Cadastro manipulado continua com perfil funcionário')
duplicate=session(); duplicate_token=token(get(duplicate,'register.php'))
duplicate_payload=dict(payload,csrf=duplicate_token,email=payload['email'].upper())
r=post(duplicate,'register.php',duplicate_payload)
check('E-mail duplicado',r.status_code==200 and 'já está cadastrado' in r.text,'E-mail normalizado duplicado é rejeitado')
check('06 Rota administrativa', get(carlos,'admin.php?id=1').status_code==403, 'GET admin.php com funcionário → 403')

csrf=token(get(carlos,'ticket-form.php?id=1'))
r=post(carlos,'admin.php?id=1',{'csrf':csrf,'status':'resolvido','resposta':'alteração indevida'})
r2=post(carlos,'ticket-form.php?id=1',{'csrf':csrf,'status':'resolvido','titulo':'Alterado','descricao':'Alteração indevida','categoria':'rede','prioridade':'alta'})
check('07 Manipulação de status',r.status_code==403 and r2.status_code==403 and 'Pendente' in get(carlos,'ticket.php?id=1').text,'Rota administrativa e campo de status adulterado recusados')

sql = session(); csrf=token(get(sql,'login.php'))
r=post(sql,'login.php',{'csrf':csrf,'email':"' OR 1=1 -- ",'password':PASSWORD})
check('08 SQL Injection', 'E-mail ou senha incorretos' in r.text and get(sql,'index.php').status_code==303, 'Entrada de SQL não autentica; consultas PDO usam parâmetros')

csrf=token(get(carlos,'ticket-form.php'))
xss='<script>alert("teste")</script>'
data={'csrf':csrf,'titulo':'Teste de validação '+unique,'descricao':xss,'categoria':'software','prioridade':'baixa'}
r=post(carlos,'ticket-form.php',data)
assert r.status_code==303
ticket_url=r.headers['Location']; new_id=re.search(r'id=(\d+)',ticket_url)[1]
r=get(carlos,ticket_url)
check('09 XSS — escape HTTP',xss not in r.text and '&lt;script&gt;' in r.text and "script-src 'self'" in r.headers.get('Content-Security-Policy',''),'Script aparece escapado no HTML; CSP restringe scripts. Execução visual deve ser verificada no navegador.')

r=post(carlos,'ticket-form.php?id='+new_id,{'titulo':'Sem token','descricao':'Descrição válida','categoria':'rede','prioridade':'alta'})
check('10 CSRF',r.status_code==403 and 'Sem token' not in get(carlos,ticket_url).text,'POST sem token → 403 e dados permanecem')

csrf=token(get(carlos,'ticket-form.php?id='+new_id))
data.update(csrf=csrf,titulo='',descricao='Texto a preservar')
r=post(carlos,'ticket-form.php?id='+new_id,data)
check('Validação preserva dados',r.status_code==200 and 'Informe um título' in r.text and 'Texto a preservar' in r.text,'Título vazio não grava; descrição reaparece')
data.update(titulo='Título atualizado '+unique)
r=post(carlos,'ticket-form.php?id='+new_id,data)
check('Edição válida',r.status_code==303 and 'Título atualizado' in get(carlos,ticket_url).text,'Edição persiste após nova consulta')

csrf=token(get(admin,'admin.php?id='+new_id))
r=post(admin,'admin.php?id='+new_id,{'csrf':csrf,'status':'resolvido','resposta':'Não pode saltar'})
check('Transição inválida',r.status_code==200 and 'Avance apenas uma etapa' in r.text,'Pendente → resolvido é recusado')
r=post(admin,'admin.php?id='+new_id,{'csrf':csrf,'status':'em_atendimento','resposta':'Verificando o problema.'})
assert r.status_code==303
employee_csrf=token(get(carlos,'index.php'))
for path in ['ticket-form.php?id='+new_id,'ticket-delete.php?id='+new_id]:
    denied=post(carlos,path,{'csrf':employee_csrf,'confirm':'yes'})
    assert denied.status_code==403 and 'Somente o autor pode editar um chamado pendente' in denied.text
check('11 Restrição de edição e exclusão',True,'Funcionário não edita nem exclui chamado em atendimento')
csrf=token(get(admin,'admin.php?id='+new_id))
r=post(admin,'admin.php?id='+new_id,{'csrf':csrf,'status':'resolvido','resposta':'Problema resolvido.'})
check('Atendimento completo',r.status_code==303 and 'Problema resolvido.' in get(carlos,ticket_url).text,'Administrador resolve; funcionário consulta a resposta')

csrf=token(get(admin,'ticket-delete.php?id='+new_id))
r=post(admin,'ticket-delete.php?id='+new_id,{'csrf':csrf,'confirm':'yes'})
check('Exclusão administrativa',r.status_code==303 and get(admin,ticket_url).status_code==404,'Administrador exclui inclusive chamado resolvido')
csrf=token(get(carlos,'ticket-form.php'))
r=post(carlos,'ticket-form.php',{'csrf':csrf,'titulo':'Pedido para remover','descricao':'Exclusão pelo próprio autor','categoria':'outros','prioridade':'baixa'})
assert r.status_code==303
own_url=r.headers['Location']; own_id=re.search(r'id=(\d+)',own_url)[1]
csrf=token(get(carlos,'ticket-delete.php?id='+own_id))
r=post(carlos,'ticket-delete.php?id='+own_id,{'csrf':csrf,'confirm':'yes'})
check('Exclusão pelo autor',r.status_code==303 and get(carlos,own_url).status_code==404,'Autor exclui chamado pendente com confirmação')
check('ID inexistente',get(carlos,'ticket.php?id=4294967295').status_code==404,'ID inexistente → 404')
check('Separação dos painéis','Falha de conexão' not in get(carlos,'index.php').text and 'Falha de conexão' in get(admin,'index.php').text,'Carlos não vê chamado da Mariana; administrador vê')

csrf=token(get(carlos,'index.php'))
old_cookie=carlos.cookies.get('chamados_session')
r=post(carlos,'logout.php',{'csrf':csrf})
replay=session(); replay.cookies.set('chamados_session',old_cookie)
check('12 Logout',r.status_code==303 and get(carlos,'index.php').status_code==303 and get(replay,'index.php').status_code==303,'Sessão encerrada; repetir cookie antigo também exige login')

print(f'\n{len(results)} verificações HTTP aprovadas. Teste 03 (hash) é executado diretamente no banco pelo roteiro PHP.')
