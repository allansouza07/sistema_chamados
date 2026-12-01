# Validação individual da aprendizagem — respostas orientadoras

As respostas abaixo descrevem a arquitetura deste MVP. Revise-as e pratique explicar com suas próprias palavras.

1. **Qual é a diferença entre autenticação e autorização?** Autenticação confirma quem é o usuário (login e senha); autorização define o que esse usuário pode fazer, conforme perfil e propriedade dos dados.
2. **Por que senhas não devem ser armazenadas em texto puro?** Se o banco vazar, as senhas ficariam imediatamente legíveis e poderiam ser reutilizadas em outros serviços. O sistema guarda hashes.
3. **Qual é a diferença entre hashing e criptografia?** Hashing é uma transformação unidirecional para verificação; criptografia é reversível mediante chave.
4. **Como o sistema identifica o usuário autenticado?** Após validar a senha, guarda ID, nome, e-mail e perfil na sessão do servidor.
5. **Em qual arquivo é realizada a verificação das permissões?** As funções comuns ficam em `src/functions.php` (`require_login()` e `require_admin()`), e as regras específicas também são aplicadas nas ações de `public/index.php`.
6. **Por que ocultar um botão não impede uma operação indevida?** Porque alguém pode chamar a URL ou enviar a requisição diretamente. A validação precisa ocorrer no servidor.
7. **O que acontece se um funcionário alterar o ID de um chamado na URL?** As consultas de funcionário também filtram por `user_id`; um chamado de outra pessoa não é retornado nem alterado.
8. **Como prepared statements ajudam a prevenir SQL Injection?** Mantêm os valores separados da estrutura SQL, impedindo que a entrada seja interpretada como parte do comando.
9. **Qual é a finalidade de um token CSRF?** Provar que a requisição de alteração foi originada de um formulário da sessão legítima, reduzindo requisições forjadas por outros sites.
10. **Como a aplicação impede que um funcionário se torne administrador?** O cadastro público define o perfil no servidor como `funcionario`; o campo de perfil enviado pelo cliente não é utilizado. O administrador é criado por script CLI.
11. **Por que a validação de formulários no front-end não é suficiente?** O navegador pode ser manipulado ou ignorado; por isso os dados são validados novamente no servidor.
12. **Como você garante que o logout encerra a sessão?** O código limpa `$_SESSION`, expira o cookie e chama `session_destroy()`.
13. **Qual vulnerabilidade a IA identificou durante a auditoria?** Não atribua uma descoberta sem auditoria real. Neste projeto, os principais riscos considerados e tratados no desenho são IDOR, CSRF, XSS, SQL Injection e escalonamento de privilégios. Após testar, registre qualquer falha concreta encontrada.
14. **Qual decisão sugerida pela IA você precisou revisar ou modificar?** Responda com uma decisão que você efetivamente revisou durante seu processo; não invente uma experiência. Um ponto que merece avaliação é se o status administrativo deve permitir qualquer valor ou apenas transições sequenciais.
15. **Como você demonstraria que o controle de acesso funciona corretamente?** Criaria usuários Carlos e Mariana, registraria chamados separados, tentaria trocar o ID, acessaria rota administrativa como funcionário e verificaria que o servidor nega as operações indevidas.
