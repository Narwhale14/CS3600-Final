<?php

$db = require __DIR__ . '/db.php';
session_start();

header('Content-Type: application/json');

if(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/auth') {
    require __DIR__ . '/auth.php';
}

if(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/saved') {
    require __DIR__ . '/saved.php';
    exit;
}

if(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/purchases') {
    require __DIR__ . '/purchases.php';
    exit;
}

if(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/listed') {
    require __DIR__ . '/listed.php';
    exit;
}

if(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/api/dealerships') {
    require __DIR__ . '/dealerships.php';
    exit;
}

$searchScores = [
    'dealership' => "d.name LIKE CONCAT('%', :dealership, '%')", // 1 if dealership name contains it, else 0
    'make' => "c.make LIKE CONCAT('%', :make, '%')", // 1 if make contains it, else 0
    'model' => "c.model LIKE CONCAT('%', :model, '%')", // 1 if model contains it, else 0
    'city' => "c.city LIKE CONCAT('%', :city, '%')", // 1 if city contains it, else 0
    'exteriorColor' => "c.exterior_color LIKE CONCAT('%', :exteriorColor, '%')", // 1 if exterior color contains it, else 0
    'interiorColor' => "c.interior_color LIKE CONCAT('%', :interiorColor, '%')", // 1 if interior color contains it, else 0
    'state' => 'c.state = :state', // 1 if same state, else 0
    'bodyType' => "(
        SELECT CASE
            WHEN b.body_type_id = bt.body_type_id THEN 3.0 / 3
            WHEN b.parent_type_id = bt.parent_type_id THEN 2.0 / 3
            ELSE 1.0 / 3
        END
        FROM body_type bt
        WHERE bt.type_name = :bodyType
    )", // 1 if same body type, 2/3 if same parent type, else 1/3
    'fuelType' => 'c.fuel_type = :fuelType', // 1 if same fuel type, else 0
    'transmission' => 'c.transmission = :transmission', // 1 if same transmission, else 0
    'drivetrain' => 'c.drivetrain = :drivetrain', // 1 if same drivetrain, else 0
    'papers' => 'c.papers = :papers', // 1 if same title, else 0
    'minPrice' => 'COALESCE(LEAST(1.0, c.listing_price / NULLIF(:minPrice, 0)), 1.0)',
    'maxPrice' => 'COALESCE(LEAST(1.0, :maxPrice / NULLIF(c.listing_price, 0)), 1.0)',
    'minYear' => '1.0 / (1.0 + GREATEST(0, CAST(:minYear AS SIGNED) - CAST(c.year AS SIGNED)) / 10.0)',
    'maxYear' => '1.0 / (1.0 + GREATEST(0, CAST(c.year AS SIGNED) - CAST(:maxYear AS SIGNED)) / 10.0)',
    'maxMileage' => 'LEAST(1.0, (:maxMileage + 1.0) / (c.mileage + 1.0))',
];

$selectedScores = [];
$params = [];

$rangeScores = [
    'price' => [],
    'year' => []
];

$rangeGroups = [
    'minPrice' => 'price',
    'maxPrice' => 'price',
    'minYear' => 'year',
    'maxYear' => 'year'
];

foreach($searchScores as $key => $score) {
    if(isset($_GET[$key]) && is_string($_GET[$key]) && trim($_GET[$key]) !== '') {
        $params[$key] = trim($_GET[$key]);

        if(isset($rangeGroups[$key])) {
            $rangeScores[$rangeGroups[$key]][] = "($score)";
        } else {
            $selectedScores[] = "($score)";
        }
    }
}

foreach($rangeScores as $scores) {
    if(count($scores) === 1) {
        $selectedScores[] = $scores[0];
    } elseif(count($scores) > 1) {
        $selectedScores[] = 'LEAST(' . implode(', ', $scores) . ')';
    }
}

// search bar: fraction of words found in year, make, model or title (0 to 1)
if(isset($_GET['search']) && is_string($_GET['search'])) {
    $words = array_slice(preg_split('/\s+/', $_GET['search'], -1, PREG_SPLIT_NO_EMPTY), 0, 10);
    $wordScores = [];

    foreach($words as $i => $word) {
        $wordScores[] = "(CONCAT_WS(' ', c.year, c.make, c.model, c.title) LIKE CONCAT('%', :search$i, '%'))";
        $params["search$i"] = $word;
    }

    if(!empty($wordScores)) {
        $selectedScores[] = '(' . implode(' + ', $wordScores) . ') / ' . count($wordScores);
    }
}

// match_score = sum of selected search scores / number of selected searches
$sum = implode(' + ', $selectedScores);
$count = count($selectedScores);
$matchScore = $count === 0 ? 'NULL' : "($sum) / $count";

// body_type is joined in by name since car only stores its id
$select = "
    SELECT c.*, b.type_name AS body_type, d.name AS dealership, $matchScore AS match_score
    FROM car c
    JOIN body_type b
      ON b.body_type_id = c.body_type_id
    JOIN salesperson s
      ON s.user_id = c.salesperson_id
    JOIN dealership d
      ON d.dealership_id = s.dealership_id
";

// GET /api/cars?vin=
if(isset($_GET['vin'])) {
    $stmt = $db->prepare("$select WHERE c.vin = :vin");
    $stmt->execute(['vin' => $_GET['vin']] + $params);
    $car = $stmt->fetch();

    if($car) {
        $stmt = $db->prepare('SELECT image_url FROM car_image WHERE vin = :vin ORDER BY image_id');
        $stmt->execute(['vin' => $car['vin']]);
        $car['images'] = [$car['image_url'], ...$stmt->fetchAll(PDO::FETCH_COLUMN)];
    }

    echo json_encode($car ?: null);
    exit;
}

// GET /api/cars
$stmt = $db->prepare("$select WHERE c.status = 'Available' ORDER BY match_score DESC, c.created_at DESC");
$stmt->execute($params);
echo json_encode($stmt->fetchAll());
