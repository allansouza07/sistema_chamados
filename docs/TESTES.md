# Plano e registro de testes de segurança

**Estado inicial deste documento:** Não executado neste ambiente. Marque Aprovado/Falhou somente após reproduzir o teste localmente. A expectativa do requisito não é evidência de aprovação.

| # | Teste exigido | Procedimento | Resultado esperado | Registro |
|---|---|---|---|---|
| 1 | Acesso sem autenticação | Abrir `index.php?page=dashboard` em sessão anônima | Redirecionar ao login | Não testado |
| 2 | Credenciais inválidas | Login com senha incorreta | Autenticação falha | Não testado |
| 3 | Armazenamento de senhas | Consultar `users.password_hash` | Hash, nunca senha original | Não testado |
| 4 | IDOR | Como Carlos, abrir/editar/excluir ID de Mariana | Negado/nenhuma alteração | Não testado |
| 5 | Escalonamento de privilégios | Enviar `perfil=administrador` no cadastro | Conta criada como funcionário | Não testado |
| 6 | Rota administrativa | Como funcionário, enviar POST `admin_update` | HTTP 403 | Não testado |
| 7 | Manipulação de status | Como funcionário, enviar `admin_update` | HTTP 403 | Não testado |
| 8 | SQL Injection | Inserir `' OR 1=1 --` nos campos | Tratado como dado; sem alterar consulta | Não testado |
| 9 | XSS | Inserir `<script>alert(1)</script>` na descrição | Texto exibido escapado; script não executa | Não testado |
| 10 | CSRF | Enviar POST sem token ou com token alterado | HTTP 419; operação não ocorre | Não testado |
| 11 | Restrição de edição | Tentar editar/excluir chamado em atendimento como dono | Operação bloqueada | Não testado |
| 12 | Encerramento da sessão | Logout e reabrir painel | Exigir autenticação | Não testado |

## Resumo
- Aprovados: 0 confirmados
- Reprovados: 0 confirmados
- Não testados: 12

## Casos funcionais adicionais
1. Cadastrar dois funcionários e confirmar e-mail duplicado bloqueado.
2. Criar chamado e verificar status inicial `pendente`.
3. Conferir que Carlos vê apenas seus chamados e Mariana apenas os dela.
4. Como administrador, consultar todos, responder e alterar status.
5. Confirmar que contadores mudam após atualização de status.

Registre data, ambiente, usuário de teste, passos, evidência (captura de tela/log) e resultado após executar. Não marque aprovação com base apenas na leitura do código.
