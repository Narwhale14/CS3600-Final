<?php
session_start();

function fail(string $error, int $status = 400): never {
    http_response_code($status);
    echo json_encode(['error' => $error]);
    exit;
}

function validUser(string $firstName, string $lastName, string $email): bool {
    return $firstName !== '' && strlen($firstName) <= 50 && $lastName !== '' && strlen($lastName) <= 50 && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 100;
}

function requireLogin(): int {
    return $_SESSION['customer_id'] ?? fail('Not logged in', 401);
}

function signup(PDO $db, array $data): array {
    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    if(!validUser($firstName, $lastName, $email) || strlen($password) < 8) fail('Invalid registration information');

    $db->prepare('INSERT INTO customer (first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?)')->execute([$firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT)]);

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

function getUser(PDO $db): array {
    $stmt = $db->prepare('SELECT first_name AS firstName, last_name AS lastName, email FROM customer WHERE customer_id = ?');
    $stmt->execute([requireLogin()]);
    return $stmt->fetch() ?: fail('User not found', 404);
}

function editUser(PDO $db, array $data): array {
    $customerID = requireLogin();
    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email'] ?? '');
    $newPassword = $data['newPassword'] ?? '';
    if(!validUser($firstName, $lastName, $email) || ($newPassword !== '' && strlen($newPassword) < 8)) fail('Invalid user information');

    $hash = null;
    if($newPassword !== '') {
        $stmt = $db->prepare('SELECT password_hash FROM customer WHERE customer_id = ?');
        $stmt->execute([$customerID]);
        if(!password_verify($data['currentPassword'] ?? '', $stmt->fetchColumn())) fail('Current password is incorrect', 403);
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    }

    $db->prepare('UPDATE customer SET first_name = ?, last_name = ?, email = ?, password_hash = COALESCE(?, password_hash) WHERE customer_id = ?')->execute([$firstName, $lastName, $email, $hash, $customerID]);
    return [];
}

function logout(): array {
    session_destroy();
    return [];
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    echo json_encode(match($data['action'] ?? '') {
        'getSession' => ['loggedIn' => isset($_SESSION['customer_id'])],
        'signup' => signup($db, $data),
        'login' => login($db, $data),
        'getUser' => getUser($db),
        'editUser' => editUser($db, $data),
        'logout' => logout(),
        default => fail('Unknown action'),
    });
} catch(PDOException $e) {
    if($e->getCode() !== '23000') throw $e;
    fail('Email already taken', 409);
}
exit;
