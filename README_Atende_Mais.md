# Atende+ | Sistema de Gerenciamento de Chamados

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8%2B-4479A1?logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Projeto-MVP-blue)

O **Atende+** é um sistema web Full Stack para gerenciamento de chamados de suporte técnico. O projeto foi desenvolvido como atividade acadêmica da disciplina **Desenvolvimento Full Stack — 2026/2**, com foco em autenticação, autorização, operações CRUD e segurança no tratamento dos dados.

A aplicação permite que funcionários registrem problemas técnicos e acompanhem o atendimento, enquanto administradores gerenciam todas as solicitações.

---

## 🎯 Objetivo

Centralizar as solicitações de suporte técnico em uma única plataforma, permitindo:

- Registrar chamados com título, descrição, categoria e prioridade.
- Acompanhar o andamento de cada solicitação.
- Restringir o acesso aos chamados conforme o perfil autenticado.
- Permitir que administradores respondam e atualizem o status dos atendimentos.

## 🧰 Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP 8+ | Lógica de aplicação, autenticação e regras de negócio |
| MySQL 8+ | Persistência e relacionamento dos dados |
| PDO | Conexão com o banco e consultas parametrizadas |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| Git | Versionamento do código |

## 👥 Perfis de acesso

### Funcionário
- Criar uma conta e realizar login/logout.
- Abrir chamados de suporte.
- Visualizar exclusivamente os próprios chamados.
- Editar ou excluir chamados enquanto estiverem pendentes.
- Consultar o status e a resposta do administrador.

### Administrador
- Realizar login/logout.
- Visualizar todos os chamados e identificar seus autores.
- Alterar o status dos chamados.
- Registrar respostas aos funcionários.
- Excluir qualquer chamado.

## ⚙️ Funcionalidades

- Cadastro público de funcionários com e-mail único.
- Autenticação com senha armazenada em hash.
- Sessão autenticada e logout.
- Abertura, consulta, edição e exclusão de chamados conforme permissões.
- Painel com contadores dinâmicos de chamados pendentes, em atendimento e resolvidos.
- Fluxo de atendimento: `Pendente → Em atendimento → Resolvido`.
- Resposta administrativa vinculada ao chamado.

## 🗃️ Modelagem do banco de dados

O banco utiliza duas entidades principais relacionadas em uma associação **1:N**: um usuário pode possuir vários chamados.

### `users`

| Campo | Descrição |
|---|---|
| `id` | Chave primária |
| `nome` | Nome do usuário |
| `email` | E-mail único |
| `password_hash` | Hash da senha |
| `perfil` | `funcionario` ou `administrador` |
| `created_at` | Data de cadastro |

### `tickets`

| Campo | Descrição |
|---|---|
| `id` | Chave primária |
| `user_id` | Chave estrangeira para `users.id` |
| `titulo` | Título do chamado |
| `descricao` | Descrição do problema |
| `categoria` | Hardware, software, rede ou outros |
| `prioridade` | Baixa, média ou alta |
| `status` | Pendente, em atendimento ou resolvido |
| `resposta` | Resposta do administrador |
| `created_at` | Data de abertura |
| `updated_at` | Data da última atualização |

O script de criação está em `database/schema.sql`.

## 🔐 Segurança

A segurança é parte central do projeto. Os controles implementados incluem:

- **Hash de senhas:** `password_hash()` e `password_verify()`.
- **Proteção de páginas privadas:** validação da sessão no back-end.
- **Autorização por perfil:** operações administrativas exigem perfil de administrador.
- **SQL Injection:** PDO com prepared statements.
- **XSS:** escape de conteúdo dinâmico com `htmlspecialchars()`.
- **IDOR:** consultas de funcionários verificam a propriedade do chamado e seu status.
- **CSRF:** token validado nas operações enviadas por formulários POST.
- **Segurança de sessão:** regeneração do ID após login e destruição da sessão no logout.
- **Validação no servidor:** campos e valores permitidos são verificados no back-end.
- **Escalonamento de privilégios:** o cadastro público sempre define o perfil como `funcionario`; o administrador é criado por script executado no terminal.

Consulte `docs/SEGURANCA.md` para os detalhes.

## 🚀 Como executar localmente

### 1. Pré-requisitos

- PHP 8.1 ou superior.
- MySQL 8.0 ou superior.
- Extensões PHP `pdo_mysql` e `mbstring`.
- Git (opcional, para clonar o repositório).

### 2. Obter o projeto

Clone o repositório:

```bash
git clone URL_DO_SEU_REPOSITORIO
cd NOME_DA_PASTA
```

Ou extraia o arquivo ZIP disponibilizado.

### 3. Criar o banco de dados

Execute o arquivo `database/schema.sql` no MySQL. Ele cria o banco `sistema_chamados` e as tabelas necessárias.

### 4. Configurar a conexão

Copie o arquivo de exemplo:

```bash
cp config/config.example.php config/config.php
```

No Windows, também é possível copiar o arquivo pelo Explorador de Arquivos.

Edite `config/config.php` e informe as credenciais locais do MySQL:

```php
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'sistema_chamados',
        'username' => 'root',
        'password' => 'SUA_SENHA',
        'charset' => 'utf8mb4',
    ],
    'session_name' => 'chamados_session',
];
```

**Não envie `config/config.php` para o GitHub.** O arquivo já está previsto no `.gitignore`.

### 5. Criar o administrador

Na raiz do projeto, execute:

```bash
php scripts/create_admin.php "Roberto Administrador" admin@empresa.test
```

Informe uma senha forte quando o terminal solicitar. O script cria o perfil administrativo e só pode ser executado pela linha de comando.

### 6. Iniciar o servidor local

Execute:

```bash
php -S localhost:8000 -t public
```

Acesse no navegador:

```text
http://localhost:8000
```

### 7. Cadastrar funcionários

Na tela inicial, selecione **Cadastre-se**. Os cadastros públicos recebem automaticamente o perfil de funcionário.

## 🧪 Dados demonstrativos

Para criar dois funcionários fictícios e chamados de exemplo em um banco de desenvolvimento, execute:

```bash
php scripts/seed_demo.php
```

Credenciais de demonstração:

| Usuário | E-mail | Senha |
|---|---|---|
| Carlos Silva | `carlos@example.test` | `Carlos#Demo2026` |
| Mariana Costa | `mariana@example.test` | `Mariana#Demo2026` |

O script cria chamados distintos para Carlos e Mariana. Ele não cria administrador; utilize o script da etapa anterior.

> Use esses dados somente em ambiente local de demonstração. Não reutilize as senhas nem publique essas credenciais em um ambiente real.

## 📁 Estrutura do projeto

```text
Atende_Mais/
├── config/
│   └── config.example.php
├── database/
│   └── schema.sql
├── docs/
│   ├── DEMO.md
│   ├── PLANEJAMENTO.md
│   ├── PROMPTS.md
│   ├── SEGURANCA.md
│   ├── TESTES.md
│   ├── VALIDACAO_INDIVIDUAL.md
│   └── atividade_original.pdf
├── public/
│   ├── assets/
│   │   └── style.css
│   └── index.php
├── scripts/
│   ├── create_admin.php
│   └── seed_demo.php
├── src/
│   ├── bootstrap.php
│   └── functions.php
├── .gitignore
└── README.md
```

## ✅ Testes e validação

O projeto inclui um roteiro com 12 verificações de segurança em `docs/TESTES.md`, contemplando:

1. Acesso sem autenticação.
2. Credenciais inválidas.
3. Armazenamento de senhas.
4. Acesso indevido a chamados de terceiros (IDOR).
5. Escalonamento de privilégios.
6. Acesso administrativo indevido.
7. Manipulação de status.
8. SQL Injection.
9. Cross-Site Scripting (XSS).
10. CSRF.
11. Restrição de edição de chamados em atendimento.
12. Encerramento da sessão.

**Importante:** os testes estão documentados, mas devem ser executados no ambiente local. O arquivo `docs/TESTES.md` registra os 12 itens como não testados inicialmente; atualize os resultados somente após executar cada procedimento.

## 📚 Documentação complementar

- `docs/PLANEJAMENTO.md` — escopo, histórias de usuário, backlog e decisões de arquitetura.
- `docs/SEGURANCA.md` — controles de segurança e justificativas.
- `docs/TESTES.md` — procedimentos e registro dos testes.
- `docs/PROMPTS.md` — prompts de referência e síntese do uso de IA.
- `docs/VALIDACAO_INDIVIDUAL.md` — respostas orientadoras às 15 questões da atividade.
- `docs/DEMO.md` — credenciais e orientações dos dados demonstrativos.

## ⚠️ Limitações do MVP

Este projeto atende ao escopo central proposto na atividade, mas não inclui, nesta versão:

- Recuperação de senha por e-mail.
- Anexos nos chamados.
- Notificações automáticas.
- Pesquisa e paginação.
- Registro de auditoria das ações.
- Bloqueio temporário após tentativas inválidas.
- Expiração de sessão por inatividade.

Antes de disponibilizar o sistema em produção, configure HTTPS, variáveis de ambiente, usuário de banco com privilégios mínimos, política de backup, limitação de tentativas e demais controles operacionais.

## 🎓 Contexto acadêmico

Projeto desenvolvido para a atividade final da disciplina **Desenvolvimento Full Stack — 2026/2**, com o objetivo de integrar modelagem relacional, desenvolvimento PHP, MySQL, CRUD, autenticação, autorização e segurança de aplicações web.

---

**Atende+** — Organização e segurança no atendimento de suporte técnico.
