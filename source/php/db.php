<?php
declare(strict_types=1);

function db(): PDO
{
    $dsn = getenv('DB_DSN');
    if ($dsn === false || $dsn === '') {
        $dsn = 'sqlite:' . dirname(__DIR__) . '/../OdlarWeb.sqlite';
    }

    $pdo = new PDO(
        $dsn,
        getenv('DB_USER') ?: '',
        getenv('DB_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $pdo->exec('CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL
        )');
        $pdo->exec('CREATE TABLE IF NOT EXISTS menu (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            link TEXT NOT NULL
        )');
        $pdo->exec('CREATE TABLE IF NOT EXISTS trees (
            name TEXT PRIMARY KEY,
            description TEXT NOT NULL,
            image TEXT NOT NULL
        )');
    }

    return $pdo;
}
