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
    'exteriorColor' => "c.exterior_color LIKE CONCAT('%', :exteriorColor, '%')", // 1 if exterior color contains it, else 0
    'interiorColor' => "c.interior_color LIKE CONCAT('%', :interiorColor, '%')", // 1 if interior color contains it, else 0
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
    'drivetrain' => 'CASE :drivetrain
        WHEN c.drivetrain THEN 1.0
        WHEN "AWD" THEN IF(c.drivetrain = "4WD", 2.0 / 3.0, 0.0)
        WHEN "4WD" THEN IF(c.drivetrain = "AWD", 2.0 / 3.0, 0.0)
        ELSE 0.0
    END',
    'papers' => 'c.papers = :papers', // 1 if same title, else 0
    'minPrice' => 'COALESCE(LEAST(1.0, c.listing_price / NULLIF(:minPrice, 0)), 1.0)',
    'maxPrice' => 'COALESCE(LEAST(1.0, :maxPrice / NULLIF(c.listing_price, 0)), 1.0)',
    'minYear' => '1.0 / (1.0 + GREATEST(0, CAST(:minYear AS SIGNED) - CAST(c.year AS SIGNED)) / 10.0)',
    'maxYear' => '1.0 / (1.0 + GREATEST(0, CAST(c.year AS SIGNED) - CAST(:maxYear AS SIGNED)) / 10.0)',
    'maxMileage' => 'LEAST(1.0, (:maxMileage + 1.0) / (c.mileage + 1.0))',
    'maxOwners' => 'LEAST(1.0, (:maxOwners + 1.0) / (c.owners + 1.0))',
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

// geographical distance scoring: city and state count as one criterion
$city = isset($_GET['city']) && is_string($_GET['city'])
    ? trim($_GET['city']) : '';

$state = isset($_GET['state']) && is_string($_GET['state'])
    ? strtoupper(trim($_GET['state'])) : '';

if($city !== '' || $state !== '') {
    $origin = null;

    if($city !== '') {
        $locationQuery = "
            SELECT AVG(latitude) AS latitude,
                   AVG(longitude) AS longitude
            FROM dealership
            WHERE city = :city
              AND latitude IS NOT NULL
              AND longitude IS NOT NULL
        ";

        $locationParams = ['city' => $city];

        if($state !== '') {
            $locationQuery .= ' AND state = :state';
            $locationParams['state'] = $state;
        }

        $locationQuery .= ' GROUP BY state';

        $stmt = $db->prepare($locationQuery);
        $stmt->execute($locationParams);
        $locations = $stmt->fetchAll();

        if(count($locations) === 1) {
            $origin = $locations[0];
        }
    }

    if($origin) {
        $selectedScores[] = "
            COALESCE(
                1.0 / (1.0 + (
                    ST_Distance_Sphere(
                        POINT(d.longitude, d.latitude),
                        POINT(:searchLongitude, :searchLatitude)
                    ) / 1609.344
                ) / 50.0),
                0.0
            )
        ";

        $params['searchLongitude'] = $origin['longitude'];
        $params['searchLatitude'] = $origin['latitude'];
    } else {
        $locationScores = [];

        if($city !== '') {
            $locationScores[] = "d.city LIKE CONCAT('%', :city, '%')";
            $params['city'] = $city;
        }

        if($state !== '') {
            $locationScores[] = 'd.state = :state';
            $params['state'] = $state;
        }

        $selectedScores[] = 'COALESCE((' .
            implode(' AND ', $locationScores) . '), 0.0)';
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