# Atende+ — Sistema Seguro de Chamados

MVP acadêmico em PHP 8+ e MySQL 8+, construído conforme a atividade **Desenvolvimento Full Stack / 2026–2**. A aplicação separa funcionário e administrador e aplica autorização no servidor, não apenas na interface.

## 1. Requisitos
- PHP 8.1 ou superior com extensões `pdo_mysql` e `mbstring`.
- MySQL 8.0+.
- Navegador moderno.

## 2. Instalação local
1. Crie o banco e as tabelas executando `database/schema.sql` no MySQL.
2. Copie `config/config.example.php` para `config/config.php` e informe host, banco, usuário e senha.
3. Na raiz do projeto, execute `php -S localhost:8000 -t public`.
4. Acesse `http://localhost:8000`.
5. Crie o administrador pelo terminal: `php scripts/create_admin.php "Roberto Administrador" admin@empresa.test`. Informe uma senha com pelo menos 10 caracteres quando solicitada.
6. Cadastre funcionários pela tela pública de cadastro. Para dados fictícios de demonstração, use `php scripts/seed_demo.php` em banco de desenvolvimento vazio.

> Não publique `config/config.php`, credenciais ou senhas reais. Em produção, use HTTPS, variáveis de ambiente, configuração segura do servidor e backups.

## 3. Perfis e funcionalidades
**Funcionário:** cadastro, login/logout, abrir chamados, consultar somente os próprios chamados, editar/excluir somente enquanto pendentes e acompanhar resposta/status.

**Administrador:** login/logout, consultar todos os chamados e autores, alterar status, registrar resposta e excluir qualquer chamado.

Fluxo de status: `pendente → em_atendimento → resolvido`. O servidor valida o perfil e a propriedade do registro em cada operação.

## 4. Estrutura
- `public/`: ponto de entrada e recursos públicos.
- `src/`: inicialização, conexão PDO, sessão, CSRF e funções de autorização/validação.
- `config/`: configuração local (arquivo real ignorado pelo Git).
- `database/schema.sql`: criação do banco e tabelas.
- `scripts/`: criação do administrador e dados fictícios.
- `docs/`: planejamento, segurança, testes, prompts e respostas individuais.

## 5. Decisões de implementação
- PDO com prepared statements e emulação de prepares desativada.
- Senhas armazenadas com `password_hash()` e verificadas com `password_verify()`.
- Sessão regenerada após autenticação; logout limpa dados e destrói a sessão.
- Tokens CSRF obrigatórios em todos os formulários POST.
- Escape de saída via `htmlspecialchars`.
- Cadastro público fixa o perfil `funcionario` no servidor.
- IDs de chamados são sempre verificados com usuário e status, evitando IDOR.
- Categorias, prioridades e status usam listas permitidas e enums no banco.

## 6. Testes
Consulte `docs/TESTES.md`. Os testes de segurança precisam ser executados no ambiente local; não se declara aprovação sem execução. Consulte também `docs/SEGURANCA.md`.

## 7. Limitações do MVP
Não há recuperação de senha por e-mail, anexos, notificações, paginação nem trilha de auditoria. O fluxo de status é validado por enum e permissão administrativa, mas a interface administrativa permite selecionar qualquer status; se a disciplina exigir transições estritamente sequenciais, a regra deve ser endurecida no servidor. O bloqueio de tentativas e expiração por inatividade são desafios adicionais, não requisitos obrigatórios.

## 8. Git
Para evidenciar evolução, faça commits reais durante o desenvolvimento, por exemplo: `feat: modelagem do banco`, `feat: autenticação`, `feat: CRUD de chamados`, `security: controles de autorização e CSRF`, `docs: documentação e testes`. Não simule histórico: os commits devem corresponder ao trabalho realizado.
