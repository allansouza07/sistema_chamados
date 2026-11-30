<?php
declare(strict_types=1);
// Execute apenas em banco de desenvolvimento vazio: php scripts/seed_demo.php
require_once __DIR__ . '/../src/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Execute somente pela linha de comando.\n"); }
$users = [
 ['Carlos Silva','carlos@example.test','Carlos#Demo2026'],
 ['Mariana Costa','mariana@example.test','Mariana#Demo2026'],
];
$ids=[];
foreach($users as [$nome,$email,$senha]) {
 $q=$pdo->prepare('SELECT id FROM users WHERE email=?'); $q->execute([$email]); $id=$q->fetchColumn();
 if(!$id){$q=$pdo->prepare("INSERT INTO users(nome,email,password_hash,perfil) VALUES(?,?,?,'funcionario')");$q->execute([$nome,$email,password_hash($senha,PASSWORD_DEFAULT)]);$id=$pdo->lastInsertId();}
 $ids[]=(int)$id;
}
$examples=[
 [$ids[0],'Impressora indisponível','A impressora do setor não responde aos comandos.','hardware','alta','pendente'],
 [$ids[0],'Computador lento','A estação apresenta lentidão durante o expediente.','hardware','media','em_atendimento'],
 [$ids[1],'Falha de conexão','Não consigo acessar a rede interna.','rede','media','pendente'],
 [$ids[1],'Instalação de software','Solicito instalação de ferramenta autorizada.','software','baixa','resolvido'],
];
foreach($examples as $row){$q=$pdo->prepare('INSERT INTO tickets(user_id,titulo,descricao,categoria,prioridade,status) VALUES(?,?,?,?,?,?)');$q->execute($row);}
echo "Dados demonstrativos criados (Carlos e Mariana). Senhas fictícias documentadas em docs/DEMO.md.\n";
