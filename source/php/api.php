<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $code, array $data): never
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (($_GET['resource'] ?? '') === 'menu') {
            $stmt = db()->query('SELECT title, link FROM menu ORDER BY id DESC');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        if (($_GET['resource'] ?? '') === 'assets') {
            $stmt = db()->query('SELECT path FROM assets ORDER BY id DESC');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        if (($_GET['resource'] ?? '') === 'trees') {
            $stmt = db()->query('SELECT name, description, image FROM trees ORDER BY name');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        if (($_GET['resource'] ?? '') === 'best-sellers') {
            $stmt = db()->query('SELECT name, description, image FROM trees LIMIT 6');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }

        $stmt = db()->query('SELECT email FROM users ORDER BY id DESC');
        respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: GET, POST');
        respond(405, ['message' => 'Метод не поддерживается.']);
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($email) || !is_string($password)) {
        respond(422, ['message' => 'Некорректные данные.']);
    }

    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        respond(422, ['message' => 'Введите корректный email и пароль от 6 символов.']);
    }

    $stmt = db()->prepare('INSERT INTO users (email, password) VALUES (:email, :password)');
    $stmt->execute([
        ':email' => $email,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    respond(201, ['message' => 'Пользователь зарегистрирован.']);
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        respond(409, ['message' => 'Этот email уже зарегистрирован.']);
    }
    respond(500, ['message' => 'Ошибка базы данных.']);
} catch (Throwable $error) {
    respond(500, ['message' => 'Ошибка сервера.']);
}
