<?php
declare(strict_types=1);

function db(): PDO
{
    $pdo = new PDO(getenv('DB_DSN') ?: 'sqlite:' . dirname(__DIR__, 2) . '/OdlarWeb.sqlite');
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA busy_timeout = 5000');

    return $pdo;
}
