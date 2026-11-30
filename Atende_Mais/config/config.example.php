<?php
declare(strict_types=1);

/*
 * Copie para config/config.php e ajuste os dados do MySQL.
 * Em produção, prefira variáveis de ambiente e mantenha este arquivo fora do Git.
 */
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_NAME') ?: 'sistema_chamados',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'session_name' => 'chamados_session',
];
