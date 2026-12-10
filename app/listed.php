<?php

$userID = $_SESSION['user_id'] ?? null;

if($userID === null) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$stmt = $db->prepare('SELECT 1 FROM salesperson WHERE user_id = :userID');
$stmt->execute(['userID' => $userID]);

if(!$stmt->fetchColumn()) {
    http_response_code(403);
    echo json_encode(['error' => 'Only salespeople can list cars']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if($method === 'GET') {
    $stmt = $db->prepare('
        SELECT c.*, b.type_name AS body_type, NULL AS match_score
        FROM car c
        JOIN body_type b
          ON b.body_type_id = c.body_type_id
        JOIN salesperson s
          ON s.user_id = c.salesperson_id
        JOIN salesperson me
          ON me.dealership_id = s.dealership_id
        WHERE me.user_id = :userID
        ORDER BY c.created_at DESC
    ');
    $stmt->execute(['userID' => $userID]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if($method === 'POST') {
    $fields = ['title', 'price', 'year', 'make', 'model', 'bodyType', 'fuelType', 'transmission', 'drivetrain', 'exteriorColor', 'interiorColor', 'mileage', 'owners', 'papers', 'city', 'state'];
    $params = [];

    foreach($fields as $field) {
        $params[$field] = trim($_POST[$field] ?? '');
    }

    if(in_array('', $params, true)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing listing information']);
        exit;
    }

    $dir = __DIR__ . '/../public/images/uploads';
    is_dir($dir) || mkdir($dir, 0777, true);

    $urls = [];
    foreach($_FILES['images']['tmp_name'] ?? [] as $tmp) {
        $info = is_uploaded_file($tmp) ? getimagesize($tmp) : false;
        if(!$info) continue;

        $name = bin2hex(random_bytes(8)) . image_type_to_extension($info[2]);
        move_uploaded_file($tmp, "$dir/$name");
        $urls[] = "/images/uploads/$name";
    }

    if(empty($urls)) {
        http_response_code(400);
        echo json_encode(['error' => 'At least one image is required']);
        exit;
    }

    $params['vin'] = strtoupper(substr(bin2hex(random_bytes(9)), 0, 17));
    $params['userID'] = $userID;
    $params['description'] = trim($_POST['description'] ?? '') ?: null;
    $params['state'] = strtoupper($params['state']);
    $params['imageURL'] = array_shift($urls);

    $stmt = $db->prepare("
        INSERT INTO car (vin, salesperson_id, title, description, listing_price, year, make, model, body_type_id, fuel_type, transmission, drivetrain,
                         exterior_color, interior_color, mileage, owners, papers, city, state, image_url, status)
        VALUES (:vin, :userID, :title, :description, :price, :year, :make, :model, (SELECT body_type_id FROM body_type WHERE type_name = :bodyType), :fuelType, :transmission, :drivetrain,
                :exteriorColor, :interiorColor, :mileage, :owners, :papers, :city, :state, :imageURL, 'Unlisted')
    ");
    $stmt->execute($params);

    $stmt = $db->prepare('INSERT INTO car_image (vin, image_url) VALUES (:vin, :imageURL)');
    foreach($urls as $url) {
        $stmt->execute(['vin' => $params['vin'], 'imageURL' => $url]);
    }

    echo json_encode(['vin' => $params['vin']]);
    exit;
}

if($method === 'PATCH') {
    $data = json_decode(file_get_contents('php://input'), true);

    $stmt = $db->prepare("
        UPDATE car c
        JOIN salesperson s
          ON s.user_id = c.salesperson_id
        JOIN salesperson me
          ON me.dealership_id = s.dealership_id
        SET c.status = :status
        WHERE c.vin = :vin
          AND me.user_id = :userID
          AND c.status <> 'Sold'
    ");
    $stmt->execute(['status' => ($data['published'] ?? false) ? 'Available' : 'Unlisted', 'vin' => $data['vin'] ?? null, 'userID' => $userID]);

    echo json_encode(['success' => true]);
    exit;
}

if($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);

    $stmt = $db->prepare("
        DELETE c
        FROM car c
        JOIN salesperson s
          ON s.user_id = c.salesperson_id
        JOIN salesperson me
          ON me.dealership_id = s.dealership_id
        WHERE c.vin = :vin
          AND me.user_id = :userID
          AND c.status = 'Unlisted'
    ");
    $stmt->execute(['vin' => $data['vin'] ?? null, 'userID' => $userID]);

    if(!$stmt->rowCount()) {
        http_response_code(409);
        echo json_encode(['error' => 'Listing cannot be taken down']);
        exit;
    }

    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);