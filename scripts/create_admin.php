<?php
declare(strict_types=1);
// Execute no terminal: php scripts/create_admin.php "Roberto Administrador" admin@empresa.test
require_once __DIR__ . '/../src/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Execute somente pela linha de comando.\n"); }
$nome = $argv[1] ?? 'Roberto Administrador';
$email = $argv[2] ?? 'admin@empresa.test';
echo "Senha forte para o administrador: ";
$senha = trim((string)fgets(STDIN));
if (strlen($senha) < 10 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "E-mail inválido ou senha com menos de 10 caracteres.\n"); exit(1);
}
$stmt = $pdo->prepare("INSERT INTO users(nome,email,password_hash,perfil) VALUES(?,?,?,'administrador')");
$stmt->execute([$nome,$email,password_hash($senha,PASSWORD_DEFAULT)]);
echo "Administrador criado. Guarde a senha em local seguro.\n";
