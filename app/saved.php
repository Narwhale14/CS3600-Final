<?php

$userID = $_SESSION['user_id'] ?? null;

if ($userID === null) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $db->prepare('
        SELECT c.*, b.type_name AS body_type, s.saved_date,
               NULL AS match_score
        FROM saved s
        JOIN car c ON s.vin = c.vin
        JOIN body_type b ON c.body_type_id = b.body_type_id
        WHERE s.user_id = :userID
        ORDER BY s.saved_date DESC
    ');

    $stmt->execute(['userID' => $userID]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$vin = $data['vin'] ?? null;

if (!is_string($vin) || strlen($vin) !== 17) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid VIN']);
    exit;
}

if ($method === 'POST') {
    $stmt = $db->prepare('
        INSERT INTO saved (user_id, vin)
        VALUES (:userID, :vin)
        ON DUPLICATE KEY UPDATE vin = vin
    ');

    $stmt->execute([
        'userID' => $userID,
        'vin' => $vin
    ]);

    echo json_encode(['success' => true]);
    exit;
}

if ($method === 'DELETE') {
    $stmt = $db->prepare('
        DELETE FROM saved
        WHERE user_id = :userID
        AND vin = :vin
    ');

    $stmt->execute([
        'userID' => $userID,
        'vin' => $vin
    ]);

    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);