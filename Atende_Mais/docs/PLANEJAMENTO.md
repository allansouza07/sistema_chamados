# Planejamento técnico

## Objetivo e escopo do MVP
Centralizar solicitações internas de suporte e permitir acompanhamento com isolamento por usuário e perfil. Prioridade máxima: segurança e regras de autorização; identidade visual é secundária.

## Histórias de usuário
- Como funcionário, quero criar conta e entrar para usar o sistema.
- Como funcionário, quero abrir um chamado categorizado e priorizado.
- Como funcionário, quero visualizar apenas meus chamados e acompanhar status/resposta.
- Como funcionário, quero editar ou excluir meus chamados enquanto estiverem pendentes.
- Como administrador, quero visualizar todos os chamados e identificar seus autores.
- Como administrador, quero alterar status, responder e excluir qualquer chamado.

## Backlog priorizado (MoSCoW)
| Prioridade | Item | Dependência | Critério de aceite |
|---|---|---|---|
| Must | Banco users/tickets e FK 1:N | MySQL | Integridade referencial aplicada |
| Must | Cadastro/login/logout e sessão | Banco | E-mail único; senha hash; sessão regenerada |
| Must | Autorização por perfil | Sessão | Funcionário não acessa operações administrativas |
| Must | CRUD de chamados | Banco/sessão | Dono só altera/exclui pendentes |
| Must | Painel e contadores dinâmicos | Consultas | Dados filtrados pelo perfil |
| Must | Segurança CSRF, XSS, SQLi, IDOR | Rotas | Proteções no servidor |
| Must | Documentação e testes | Funcionalidades | Evidências registradas sem inventar resultados |
| Should | Busca e paginação | Painel | Filtrar e paginar listagem |
| Could | Auditoria e bloqueio de login | Autenticação | Eventos e tentativas registrados |
| Could | Expiração por inatividade | Sessão | Sessão encerrada após período configurado |
| Won't (neste MVP) | Anexos e notificações | Infraestrutura | Fora do escopo de 120 minutos |

## Arquitetura
Aplicação PHP server-rendered com ponto de entrada único (`public/index.php`), camada de inicialização (`src/bootstrap.php`), funções comuns (`src/functions.php`), MySQL via PDO e arquivos SQL versionáveis. A abordagem reduz complexidade operacional e facilita demonstrar o fluxo completo.

## Modelo relacional
`users(id PK, nome, email UNIQUE, password_hash, perfil, created_at)` possui relação 1:N com `tickets(id PK, user_id FK, titulo, descricao, categoria, prioridade, status, resposta, created_at, updated_at)`.

## Justificativas de dados e integridade
- IDs `BIGINT UNSIGNED`: chaves técnicas auto incrementais.
- `VARCHAR` para nome, e-mail e título com limites definidos.
- `TEXT` para descrição/resposta.
- `ENUM` restringe perfis, categorias, prioridades e estados conhecidos.
- `NOT NULL` nos campos essenciais; resposta aceita `NULL` até existir atendimento.
- `UNIQUE(email)` evita duplicidade; FK impede chamado sem usuário.
- Índices em `user_id`, `status` e `created_at` apoiam listagens.

## Critérios gerais de aceite
Cada rota privada exige sessão; cada ação verifica papel e/ou propriedade; operações de escrita exigem CSRF; entrada é validada no servidor; saída dinâmica é escapada; consultas usam parâmetros; as contagens vêm do banco.
