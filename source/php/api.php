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

function register(PDO $db, string $email): never
{
    $password = $_POST['password'] ?? '';
    if (!is_string($password) || strlen($password) > 72 || str_contains($password, "\0") || !preg_match('/^.{6,}$/usD', $password)) {
        respond(422, ['message' => 'Пароль должен содержать от 6 символов и занимать не более 72 байт.']);
    }

    $stmt = $db->prepare('INSERT INTO users (email, password) VALUES (?, ?) ON CONFLICT(email) DO NOTHING');
    $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);

    if ($stmt->rowCount() === 0) {
        respond(409, ['message' => 'Этот email уже зарегистрирован.']);
    }

    respond(201, ['message' => 'Регистрация завершена.']);
}

function placeOrder(PDO $db, string $email): never
{
    $quantities = $_POST['quantity'] ?? [];
    if (!is_array($quantities) || !$quantities) {
        respond(422, ['message' => 'Выберите хотя бы один саженец.']);
    }

    $prices = $db->query('SELECT id, price FROM products')->fetchAll(PDO::FETCH_KEY_PAIR);
    $items = [];
    foreach ($quantities as $id => $value) {
        $quantity = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
        if (!isset($prices[$id]) || $quantity === false) {
            respond(422, ['message' => 'Проверьте выбранные товары и количество.']);
        }

        $items[] = [$id, $quantity, $prices[$id]];
    }

    $db->beginTransaction();

    $stmt = $db->prepare('INSERT INTO orders (email) VALUES (?)');
    $stmt->execute([$email]);
    $orderId = $db->lastInsertId();

    $stmt = $db->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach ($items as [$id, $quantity, $price]) {
        $stmt->execute([$orderId, $id, $quantity, $price]);
    }

    $db->commit();

    respond(201, ['message' => 'Заказ №' . $orderId . ' принят.']);
}

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $resource = $_GET['resource'] ?? '';
    $db = db();

    if ($method === 'GET') {
        if ($resource === 'menu') {
            $stmt = $db->query('SELECT title, link FROM menu ORDER BY id');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }

        if ($resource === 'trees') {
            $stmt = $db->query('SELECT name, description, image, source FROM trees ORDER BY name');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }

        if ($resource === 'products') {
            $stmt = $db->query('SELECT products.id, trees.name, trees.image, trees.source, products.price
                FROM products JOIN trees ON trees.name = products.tree_name ORDER BY products.id');
            respond(200, $stmt->fetchAll(PDO::FETCH_ASSOC));
        }

        respond(404, ['message' => 'Раздел не найден.']);
    }

    if ($method !== 'POST') {
        header('Allow: GET, POST');
        respond(405, ['message' => 'Метод не поддерживается.']);
    }

    if ($resource !== '' && $resource !== 'orders') {
        respond(404, ['message' => 'Раздел не найден.']);
    }

    $email = $_POST['email'] ?? '';
    if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
        respond(422, ['message' => 'Введите корректный email.']);
    }

    if ($resource === 'orders') {
        placeOrder($db, trim($email));
    }

    register($db, trim($email));
} catch (PDOException $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }

    respond(500, ['message' => 'Ошибка базы данных.']);
} catch (Throwable $error) {
    respond(500, ['message' => 'Ошибка сервера.']);
}
