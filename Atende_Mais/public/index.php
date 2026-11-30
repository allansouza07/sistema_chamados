<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/bootstrap.php';

$page = $_GET['page'] ?? (current_user() ? 'dashboard' : 'login');
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        $nome = trim((string)($_POST['nome'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $senha = (string)($_POST['senha'] ?? '');
        $confirmacao = (string)($_POST['confirmacao'] ?? '');
        $errors = [];
        if ($nome === '' || mb_strlen($nome) > 120) $errors[] = 'Informe um nome válido (até 120 caracteres).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'Informe um e-mail válido.';
        if (strlen($senha) < 10) $errors[] = 'A senha deve ter pelo menos 10 caracteres.';
        if ($senha !== $confirmacao) $errors[] = 'As senhas não conferem.';
        if (!$errors) {
            try {
                // O perfil não é recebido do formulário: cadastro público sempre cria funcionário.
                $stmt = $pdo->prepare('INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?,?)');
                $stmt->execute([$nome,$email,password_hash($senha, PASSWORD_DEFAULT),'funcionario']);
                flash('success', 'Cadastro realizado. Faça login.');
                redirect('index.php?page=login');
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') $errors[] = 'Este e-mail já está cadastrado.';
                else { error_log($e->getMessage()); $errors[] = 'Não foi possível concluir o cadastro.'; }
            }
        }
        $page = 'register';
    } elseif ($action === 'login') {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $senha = (string)($_POST['senha'] ?? '');
        $stmt = $pdo->prepare('SELECT id,nome,email,password_hash,perfil FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $found = $stmt->fetch();
        if ($found && password_verify($senha, $found['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$found['id'], 'nome' => $found['nome'],
                'email' => $found['email'], 'perfil' => $found['perfil']
            ];
            unset($_SESSION['csrf_token']);
            csrf_token();
            redirect('index.php?page=dashboard');
        }
        $errors = ['E-mail ou senha inválidos.'];
        $page = 'login';
    } elseif ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect('index.php?page=login');
    } elseif ($action === 'create_ticket') {
        $user = require_login();
        [$errors, $data] = validate_ticket($_POST);
        if (!$errors) {
            $stmt = $pdo->prepare("INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade,status) VALUES (?,?,?,?,?,'pendente')");
            $stmt->execute([$user['id'],$data['titulo'],$data['descricao'],$data['categoria'],$data['prioridade']]);
            flash('success','Chamado aberto com sucesso.');
            redirect('index.php?page=dashboard');
        }
        $page = 'new_ticket';
    } elseif ($action === 'update_ticket') {
        $user = require_login();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        [$errors, $data] = validate_ticket($_POST);
        if (!$id) $errors[] = 'Identificador inválido.';
        if (!$errors) {
            if ($user['perfil'] === 'administrador') {
                $stmt = $pdo->prepare("UPDATE tickets SET titulo=?,descricao=?,categoria=?,prioridade=? WHERE id=?");
                $stmt->execute([$data['titulo'],$data['descricao'],$data['categoria'],$data['prioridade'],$id]);
            } else {
                // IDOR: propriedade e status pendente são verificados no próprio UPDATE.
                $stmt = $pdo->prepare("UPDATE tickets SET titulo=?,descricao=?,categoria=?,prioridade=? WHERE id=? AND user_id=? AND status='pendente'");
                $stmt->execute([$data['titulo'],$data['descricao'],$data['categoria'],$data['prioridade'],$id,$user['id']]);
            }
            if ($stmt->rowCount() === 0) {
                $check = $pdo->prepare('SELECT id FROM tickets WHERE id=?'); $check->execute([$id]);
                if (!$check->fetch()) $errors[] = 'Chamado não encontrado ou sem permissão para edição.';
            }
            if (!$errors) { flash('success','Chamado atualizado.'); redirect('index.php?page=dashboard'); }
        }
        $page = 'edit_ticket';
        $_GET['id'] = (string)$id;
    } elseif ($action === 'delete_ticket') {
        $user = require_login();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) { http_response_code(400); exit('Identificador inválido.'); }
        if ($user['perfil'] === 'administrador') {
            $stmt = $pdo->prepare('DELETE FROM tickets WHERE id=?'); $stmt->execute([$id]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM tickets WHERE id=? AND user_id=? AND status='pendente'");
            $stmt->execute([$id,$user['id']]);
        }
        flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Chamado excluído.' : 'Chamado não encontrado ou sem permissão para exclusão.');
        redirect('index.php?page=dashboard');
    } elseif ($action === 'admin_update') {
        require_admin();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = (string)($_POST['status'] ?? '');
        $resposta = trim((string)($_POST['resposta'] ?? ''));
        if (!$id || !in_array($status, ['pendente','em_atendimento','resolvido'], true) || mb_strlen($resposta) > 10000) {
            flash('error','Dados administrativos inválidos.');
        } else {
            $stmt = $pdo->prepare('UPDATE tickets SET status=?, resposta=? WHERE id=?');
            $stmt->execute([$status, $resposta !== '' ? $resposta : null, $id]);
            flash('success','Atendimento atualizado.');
        }
        redirect('index.php?page=dashboard');
    }
}

$user = current_user();
$errors = $errors ?? [];
$flash = get_flash();
function selected(string $actual, string $value): string { return $actual === $value ? 'selected' : ''; }

function header_view(string $title, ?array $user, ?array $flash): void { ?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> · Chamados</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">Atende<span>+</span></a>
<?php if ($user): ?><nav><a href="index.php?page=dashboard">Painel</a><?php if ($user['perfil']==='funcionario'): ?><a href="index.php?page=new_ticket">Novo chamado</a><?php endif; ?></nav><div class="userbox"><span><?= e($user['nome']) ?> · <?= e($user['perfil']) ?></span><form method="post" action="index.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="logout"><button class="linkbtn">Sair</button></form></div><?php endif; ?></header>
<main class="container">
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php }
function footer_view(): void { ?></main><footer>Atende+ · Sistema interno de chamados</footer></body></html><?php }

if ($page === 'register') {
    header_view('Cadastro',$user,$flash); ?>
    <section class="auth-card"><p class="eyebrow">ACESSO À PLATAFORMA</p><h1>Criar conta</h1><p class="muted">Cadastros públicos recebem automaticamente o perfil de funcionário.</p>
    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="register">
    <label>Nome completo<input name="nome" maxlength="120" required value="<?= e($_POST['nome'] ?? '') ?>"></label>
    <label>E-mail<input type="email" name="email" maxlength="190" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Senha (mínimo 10 caracteres)<input type="password" name="senha" minlength="10" required></label>
    <label>Confirmar senha<input type="password" name="confirmacao" minlength="10" required></label><button class="primary full">Criar conta</button></form><p class="muted center">Já possui conta? <a href="index.php?page=login">Entrar</a></p></section>
<?php footer_view(); exit; }

if (!$user && $page !== 'login') redirect('index.php?page=login');
if ($page === 'login') {
    header_view('Login',$user,$flash); ?>
    <section class="auth-card"><p class="eyebrow">CENTRAL DE SUPORTE</p><h1>Bem-vindo de volta</h1><p class="muted">Entre para abrir e acompanhar seus chamados.</p>
    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="login">
    <label>E-mail<input type="email" name="email" autocomplete="username" required></label><label>Senha<input type="password" name="senha" autocomplete="current-password" required></label><button class="primary full">Entrar</button></form>
    <p class="muted center">Ainda não tem conta? <a href="index.php?page=register">Cadastre-se</a></p></section>
<?php footer_view(); exit; }

$user = require_login();
if ($page === 'new_ticket' || $page === 'edit_ticket') {
    $editing = $page === 'edit_ticket';
    $ticket = ['id'=>'','titulo'=>'','descricao'=>'','categoria'=>'software','prioridade'=>'media','status'=>'pendente'];
    if ($editing) {
        $id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
        if (!$id) { http_response_code(400); exit('ID inválido.'); }
        if ($user['perfil']==='administrador') {
            $stmt=$pdo->prepare('SELECT * FROM tickets WHERE id=?'); $stmt->execute([$id]);
        } else {
            $stmt=$pdo->prepare("SELECT * FROM tickets WHERE id=? AND user_id=? AND status='pendente'"); $stmt->execute([$id,$user['id']]);
        }
        $ticket=$stmt->fetch();
        if (!$ticket) { http_response_code(403); exit('Chamado não encontrado ou sem permissão para edição.'); }
    } elseif ($user['perfil'] !== 'funcionario') { redirect('index.php?page=dashboard'); }
    if ($_SERVER['REQUEST_METHOD']==='POST' && $errors) {
        foreach (['titulo','descricao','categoria','prioridade'] as $field) $ticket[$field] = $_POST[$field] ?? $ticket[$field];
    }
    header_view($editing?'Editar chamado':'Novo chamado',$user,$flash); ?>
    <section class="form-card"><a class="back" href="index.php?page=dashboard">← Voltar ao painel</a><p class="eyebrow"><?= $editing?'ATUALIZAÇÃO':'NOVA SOLICITAÇÃO' ?></p><h1><?= $editing?'Editar chamado':'Abrir chamado' ?></h1>
    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $editing?'update_ticket':'create_ticket' ?>"><?php if($editing): ?><input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>"><?php endif; ?>
    <label>Título<input name="titulo" maxlength="150" required value="<?= e($ticket['titulo']) ?>"></label><label>Descrição<textarea name="descricao" rows="6" maxlength="10000" required><?= e($ticket['descricao']) ?></textarea></label>
    <div class="two"><label>Categoria<select name="categoria"><?php foreach(['hardware'=>'Hardware','software'=>'Software','rede'=>'Rede','outros'=>'Outros'] as $v=>$l): ?><option value="<?= $v ?>" <?= selected($ticket['categoria'],$v) ?>><?= $l ?></option><?php endforeach; ?></select></label>
    <label>Prioridade<select name="prioridade"><?php foreach(['baixa'=>'Baixa','media'=>'Média','alta'=>'Alta'] as $v=>$l): ?><option value="<?= $v ?>" <?= selected($ticket['prioridade'],$v) ?>><?= $l ?></option><?php endforeach; ?></select></label></div>
    <button class="primary"><?= $editing?'Salvar alterações':'Enviar chamado' ?></button></form></section>
<?php footer_view(); exit; }

if ($page === 'dashboard') {
    if ($user['perfil']==='administrador') {
        $counts=$pdo->query("SELECT status,COUNT(*) total FROM tickets GROUP BY status")->fetchAll();
        $stmt=$pdo->query('SELECT t.*,u.nome autor,u.email FROM tickets t JOIN users u ON u.id=t.user_id ORDER BY t.created_at DESC');
    } else {
        $countStmt=$pdo->prepare("SELECT status,COUNT(*) total FROM tickets WHERE user_id=? GROUP BY status");
        $countStmt->execute([$user['id']]); $counts=$countStmt->fetchAll();
        $stmt=$pdo->prepare('SELECT t.*,u.nome autor FROM tickets t JOIN users u ON u.id=t.user_id WHERE t.user_id=? ORDER BY t.created_at DESC');
        $stmt->execute([$user['id']]);
    }
    $countMap=['pendente'=>0,'em_atendimento'=>0,'resolvido'=>0];
    foreach($counts as $c) $countMap[$c['status']] = (int)$c['total'];
    $tickets=$stmt->fetchAll();
    header_view('Painel',$user,$flash); ?>
    <div class="pagehead"><div><p class="eyebrow">VISÃO GERAL</p><h1><?= $user['perfil']==='administrador'?'Painel administrativo':'Meus chamados' ?></h1><p class="muted"><?= $user['perfil']==='administrador'?'Acompanhe e gerencie todas as solicitações.':'Acompanhe o andamento das suas solicitações.' ?></p></div>
    <?php if($user['perfil']==='funcionario'): ?><a class="primary buttonlink" href="index.php?page=new_ticket">+ Abrir chamado</a><?php endif; ?></div>
    <div class="stats"><div class="stat"><span>Pendentes</span><strong><?= $countMap['pendente'] ?></strong></div><div class="stat"><span>Em atendimento</span><strong><?= $countMap['em_atendimento'] ?></strong></div><div class="stat"><span>Resolvidos</span><strong><?= $countMap['resolvido'] ?></strong></div></div>
    <section class="table-card"><div class="table-title"><h2><?= $user['perfil']==='administrador'?'Todos os chamados':'Histórico de chamados' ?></h2><span><?= count($tickets) ?> registro(s)</span></div>
    <?php if(!$tickets): ?><div class="empty"><strong>Nenhum chamado por aqui.</strong><p>Quando houver solicitações, elas aparecerão nesta lista.</p></div><?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Chamado</th><?php if($user['perfil']==='administrador'): ?><th>Solicitante</th><?php endif; ?><th>Prioridade</th><th>Status</th><th>Data</th><th>Ações</th></tr></thead><tbody>
    <?php foreach($tickets as $t): ?><tr><td><strong><?= e($t['titulo']) ?></strong><small><?= e($t['categoria']) ?> · #<?= (int)$t['id'] ?></small><small><?= e(mb_strimwidth($t['descricao'],0,90,'…')) ?></small></td>
    <?php if($user['perfil']==='administrador'): ?><td><?= e($t['autor']) ?><small><?= e($t['email'] ?? '') ?></small></td><?php endif; ?>
    <td><span class="priority <?= e($t['prioridade']) ?>"><?= e(ucfirst($t['prioridade'])) ?></span></td><td><span class="status <?= e($t['status']) ?>"><?= e(str_replace('_',' ',ucfirst($t['status']))) ?></span></td><td><?= e(date('d/m/Y H:i',strtotime($t['created_at']))) ?></td><td><div class="actions">
    <?php if($user['perfil']==='administrador'): ?><details><summary>Atender</summary><form method="post" class="inlineform"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="admin_update"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><select name="status"><option value="pendente" <?= selected($t['status'],'pendente') ?>>Pendente</option><option value="em_atendimento" <?= selected($t['status'],'em_atendimento') ?>>Em atendimento</option><option value="resolvido" <?= selected($t['status'],'resolvido') ?>>Resolvido</option></select><textarea name="resposta" placeholder="Resposta ao funcionário"><?= e($t['resposta']) ?></textarea><button class="smallbtn">Salvar</button></form></details>
    <?php else: ?><?php if($t['status']==='pendente'): ?><a href="index.php?page=edit_ticket&id=<?= (int)$t['id'] ?>">Editar</a><form method="post" onsubmit="return confirm('Excluir este chamado?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete_ticket"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button class="dangerbtn">Excluir</button></form><?php else: ?><span class="muted">Somente consulta</span><?php endif; ?><?php endif; ?>
    </div><?php if($t['resposta']): ?><small class="reply">Resposta: <?= e($t['resposta']) ?></small><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php footer_view(); exit; }

http_response_code(404); header_view('Não encontrado',$user,$flash); ?><section class="empty"><h1>Página não encontrada</h1><a href="index.php?page=dashboard">Voltar ao painel</a></section><?php footer_view(); ?>
