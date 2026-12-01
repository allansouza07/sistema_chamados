# Segurança — controles e justificativas

| ID | Ameaça/requisito | Controle implementado |
|---|---|---|
| RS01 | Senhas | `password_hash(PASSWORD_DEFAULT)` e `password_verify`; nunca persiste senha em texto puro |
| RS02 | Páginas privadas | `require_login()` valida sessão no back-end |
| RS03 | Permissões | `require_admin()` e regras específicas em cada operação |
| RS04 | SQL Injection | PDO e prepared statements; emulação desativada |
| RS05 | XSS | `e()` aplica `htmlspecialchars` em conteúdo dinâmico exibido |
| RS06 | IDOR | SELECT/UPDATE/DELETE do funcionário incluem `user_id`; edição/exclusão também exigem status pendente |
| RS07 | CSRF | Token aleatório na sessão validado em toda requisição POST |
| RS08 | Sessão | `session_regenerate_id(true)` após login; logout limpa sessão, cookie e destrói sessão |
| RS09 | Validação | Nome, e-mail, senha, título, descrição, categoria, prioridade, status e IDs validados no servidor |
| RS10 | Privilégio | Cadastro público ignora qualquer perfil enviado e grava explicitamente `funcionario`; administrador só via script CLI |

## Observações e hardening
- Cookies configurados com HttpOnly, SameSite=Lax e Secure quando HTTPS está ativo.
- Erros de banco são registrados no log, sem expor detalhes SQL ao usuário.
- Em produção, usar HTTPS obrigatório, segredos via ambiente/secret manager, permissões mínimas no usuário MySQL, limitação de tentativas, expiração por inatividade, cabeçalhos de segurança, backup e atualização do PHP/MySQL.
- O formulário de administração permite alterar o status para qualquer valor permitido pelo enum. Se a regra de negócio exigir transição sequencial estrita, validar a transição atual→próxima no back-end.
- A aplicação não foi submetida a pentest externo. As proteções descritas são implementações no código e precisam ser confirmadas pelos testes locais.
