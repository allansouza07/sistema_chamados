<?php
declare(strict_types=1);

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Solicitação inválida ou expirada. Atualize a página e tente novamente.');
    }
}
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}
function require_login(): array {
    $user = current_user();
    if (!$user) {
        flash('error', 'Entre na sua conta para continuar.');
        redirect('index.php?page=login');
    }
    return $user;
}
function require_admin(): array {
    $user = require_login();
    if ($user['perfil'] !== 'administrador') {
        http_response_code(403);
        exit('Acesso negado: somente administradores podem executar esta operação.');
    }
    return $user;
}
function validate_ticket(array $input): array {
    $titulo = trim((string)($input['titulo'] ?? ''));
    $descricao = trim((string)($input['descricao'] ?? ''));
    $categoria = (string)($input['categoria'] ?? '');
    $prioridade = (string)($input['prioridade'] ?? '');
    $categorias = ['hardware','software','rede','outros'];
    $prioridades = ['baixa','media','alta'];
    $errors = [];
    if ($titulo === '' || mb_strlen($titulo) > 150) $errors[] = 'O título é obrigatório e deve ter até 150 caracteres.';
    if ($descricao === '' || mb_strlen($descricao) > 10000) $errors[] = 'A descrição é obrigatória e deve ter até 10.000 caracteres.';
    if (!in_array($categoria, $categorias, true)) $errors[] = 'Categoria inválida.';
    if (!in_array($prioridade, $prioridades, true)) $errors[] = 'Prioridade inválida.';
    return [$errors, compact('titulo','descricao','categoria','prioridade')];
}
