<?php
session_start();

function fail(string $error, int $status = 400): never {
    http_response_code($status);
    echo json_encode(['error' => $error]);
    exit;
}

function signup(PDO $db, array $data): array {
    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    $validName = fn($name) => $name !== '' && strlen($name) <= 50;
    if(!$validName($firstName) || !$validName($lastName) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($password) < 8) fail('Invalid registration information');

    try {
        $db->prepare('INSERT INTO customer (first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?)')->execute([$firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT)]);
    } catch(PDOException $e) {
        if($e->getCode() !== '23000') throw $e;
        fail('Email already taken', 409);
    }

    session_regenerate_id(true);
    $_SESSION['customer_id'] = (int) $db->lastInsertId();
    return [];
}

function login(PDO $db, array $data): array {
    $stmt = $db->prepare('SELECT customer_id, password_hash FROM customer WHERE email = ?');
    $stmt->execute([trim($data['email'] ?? '')]);
    $customer = $stmt->fetch();
    if(!$customer || !$customer['password_hash'] || !password_verify($data['password'] ?? '', $customer['password_hash'])) fail('Invalid credentials', 401);

    session_regenerate_id(true);
    $_SESSION['customer_id'] = (int) $customer['customer_id'];
    return [];
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];

echo json_encode(match($data['action'] ?? '') {
    'getSession' => ['loggedIn' => isset($_SESSION['customer_id'])],
    'signup' => signup($db, $data),
    'login' => login($db, $data),
    default => fail('Unknown action'),
});
exit;
