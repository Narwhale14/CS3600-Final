<?php

function fail(string $error, int $status = 400): never {
    http_response_code($status);
    echo json_encode(['error' => $error]);
    exit;
}

function validUser(string $firstName, string $lastName, string $email): bool {
    return $firstName !== '' && strlen($firstName) <= 50 && $lastName !== '' && strlen($lastName) <= 50 && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 100;
}

function requireLogin(): int {
    return $_SESSION['user_id'] ?? fail('Not logged in', 401);
}

function signup(PDO $db, array $data): array {
    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $dealership = trim($data['dealership'] ?? '');
    if(!validUser($firstName, $lastName, $email) || strlen($password) < 8 || strlen($dealership) > 100) fail('Invalid registration information');

    $db->beginTransaction();
    $db->prepare('INSERT INTO user (first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?)')->execute([$firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT)]);
    $userID = (int) $db->lastInsertId();

    if($dealership !== '') {
        $db->prepare('INSERT INTO dealership (name, latitude, longitude) VALUES (?, NULL, NULL) ON DUPLICATE KEY UPDATE dealership_id = dealership_id')->execute([$dealership]);
        $db->prepare('INSERT INTO salesperson (user_id, dealership_id) SELECT ?, dealership_id FROM dealership WHERE name = ?')->execute([$userID, $dealership]);
    }
    $db->commit();

    session_regenerate_id(true);
    $_SESSION['user_id'] = $userID;
    return [];
}

function login(PDO $db, array $data): array {
    $stmt = $db->prepare('SELECT user_id, password_hash FROM user WHERE email = ?');
    $stmt->execute([trim($data['email'] ?? '')]);
    $user = $stmt->fetch();
    if(!$user || !$user['password_hash'] || !password_verify($data['password'] ?? '', $user['password_hash'])) fail('Invalid credentials', 401);

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['user_id'];
    return [];
}

function getUser(PDO $db): array {
    $stmt = $db->prepare('SELECT first_name AS firstName, last_name AS lastName, email, name AS dealership FROM user LEFT JOIN salesperson USING (user_id) LEFT JOIN dealership USING (dealership_id) WHERE user_id = ?');
    $stmt->execute([requireLogin()]);
    return $stmt->fetch() ?: fail('User not found', 404);
}

function editUser(PDO $db, array $data): array {
    $userID = requireLogin();
    $firstName = trim($data['firstName'] ?? '');
    $lastName = trim($data['lastName'] ?? '');
    $email = trim($data['email'] ?? '');
    $newPassword = $data['newPassword'] ?? '';
    $dealership = trim($data['dealership'] ?? '');
    if(!validUser($firstName, $lastName, $email) || ($newPassword !== '' && strlen($newPassword) < 8) || strlen($dealership) > 100) fail('Invalid user information');

    $hash = null;
    if($newPassword !== '') {
        $stmt = $db->prepare('SELECT password_hash FROM user WHERE user_id = ?');
        $stmt->execute([$userID]);
        if(!password_verify($data['currentPassword'] ?? '', $stmt->fetchColumn())) fail('Current password is incorrect', 403);
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    }

    $db->prepare('UPDATE user SET first_name = ?, last_name = ?, email = ?, password_hash = COALESCE(?, password_hash) WHERE user_id = ?')->execute([$firstName, $lastName, $email, $hash, $userID]);

    if($dealership !== '') {
        $db->prepare('INSERT INTO dealership (name, latitude, longitude) VALUES (?, NULL, NULL) ON DUPLICATE KEY UPDATE dealership_id = dealership_id')->execute([$dealership]);
        $db->prepare('UPDATE salesperson SET dealership_id = (SELECT dealership_id FROM dealership WHERE name = ?) WHERE user_id = ?')->execute([$dealership, $userID]);
    }
    return [];
}

function getSession(PDO $db): array {
    $stmt = $db->prepare('SELECT name FROM salesperson JOIN dealership USING (dealership_id) WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id'] ?? null]);
    $dealership = $stmt->fetchColumn() ?: null;
    return ['loggedIn' => isset($_SESSION['user_id']), 'salesperson' => $dealership !== null, 'dealership' => $dealership];
}

function logout(): array {
    session_destroy();
    return [];
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    echo json_encode(match($data['action'] ?? '') {
        'getSession' => getSession($db),
        'signup' => signup($db, $data),
        'login' => login($db, $data),
        'getUser' => getUser($db),
        'editUser' => editUser($db, $data),
        'logout' => logout(),
        default => fail('Unknown action'),
    });
} catch(PDOException $e) {
    if($db->inTransaction()) $db->rollBack();
    if($e->getCode() !== '23000') throw $e;
    fail('Email already taken', 409);
}
exit;