<?php

$userID = $_SESSION['user_id'] ?? null;

if($userID === null) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$stmt = $db->prepare('SELECT 1 FROM salesperson WHERE user_id = :userID');
$stmt->execute(['userID' => $userID]);

if($stmt->fetchColumn()) {
    http_response_code(403);
    echo json_encode(['error' => 'Salespeople cannot make purchases']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET') {
    $stmt = $db->prepare('
        SELECT c.*, b.type_name AS body_type, NULL AS match_score, p.purchase_date
        FROM purchase p
        JOIN car c
          ON c.vin = p.vin
        JOIN body_type b
          ON b.body_type_id = c.body_type_id
        WHERE p.user_id = :userID
        ORDER BY p.purchase_date DESC
    ');
    $stmt->execute(['userID' => $userID]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$vin = $data['vin'] ?? null;

if(!is_string($vin) || strlen($vin) !== 17) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid VIN']);
    exit;
}

if($method === 'POST') {
    $stmt = $db->prepare("INSERT INTO purchase (user_id, vin) SELECT :userID, vin FROM car WHERE vin = :vin AND status = 'Available'");
    $stmt->execute(['userID' => $userID, 'vin' => $vin]);

    if(!$stmt->rowCount()) {
        http_response_code(409);
        echo json_encode(['error' => 'Car is not available']);
        exit;
    }

    $stmt = $db->prepare("UPDATE car SET status = 'Sold' WHERE vin = :vin");
    $stmt->execute(['vin' => $vin]);

    echo json_encode(['success' => true]);
    exit;
}

if($method === 'DELETE') {
    $stmt = $db->prepare('
        DELETE FROM purchase
        WHERE user_id = :userID
          AND vin = :vin
    ');
    $stmt->execute(['userID' => $userID, 'vin' => $vin]);

    if($stmt->rowCount()) {
        $stmt = $db->prepare("UPDATE car SET status = 'Available' WHERE vin = :vin");
        $stmt->execute(['vin' => $vin]);
    }

    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);