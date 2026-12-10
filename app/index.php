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

$userID = $_SESSION['user_id'] ?? null;

$exactPrefs = ['fuel_type', 'transmission', 'drivetrain', 'papers', 'state'];
$containsPrefs = ['make', 'model', 'exterior_color', 'interior_color', 'city'];
$rangePrefs = [
    'min_price' => ['listing_price', 'p.min_price'],
    'max_price' => ['listing_price', 'p.max_price'],
    'max_mileage' => ['mileage', 'p.max_mileage'],
    'min_year' => ['year', 1],
    'max_year' => ['year', 1],
    'max_owners' => ['owners', 1]
];

$preferenceScores = [
    'body_type_id' => 'IF(c.body_type_id = p.body_type_id, 1, (b.parent_type_id = pb.parent_type_id) / 2)'
];

foreach($exactPrefs as $column) {
    $preferenceScores[$column] = "c.$column = p.$column";
}

foreach($containsPrefs as $column) {
    $preferenceScores[$column] = "c.$column LIKE CONCAT('%', p.$column, '%')";
}

foreach($rangePrefs as $pref => [$column, $step]) {
    $operator = str_starts_with($pref, 'min_') ? '>=' : '<=';
    $preferenceScores[$pref] = "IF(c.$column $operator p.$pref, 1, 1 / (1 + ABS(c.$column - p.$pref) / $step))";
}

$matched = implode(' + ', array_map(fn($score) => "IFNULL($score, 0)", $preferenceScores));
$preferenceCount = implode(' + ', array_map(fn($column) => "(p.$column IS NOT NULL)", array_keys($preferenceScores)));

// body_type is joined in by name since car only stores its id
$select = "
    SELECT c.*, b.type_name AS body_type, d.name AS dealership, ($matched) / NULLIF($preferenceCount, 0) AS match_score
    FROM car c
    JOIN body_type b
      ON b.body_type_id = c.body_type_id
    JOIN salesperson s
      ON s.user_id = c.salesperson_id
    JOIN dealership d
      ON d.dealership_id = s.dealership_id
    LEFT JOIN preference p
      ON p.user_id = :userID
    LEFT JOIN body_type pb
      ON pb.body_type_id = p.body_type_id
";

// GET /api/cars?vin=
if(isset($_GET['vin'])) {
    $stmt = $db->prepare("$select WHERE c.vin = :vin");
    $stmt->execute(['vin' => $_GET['vin'], 'userID' => $userID]);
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
$where = ["c.status = 'Available'"];
$params = ['userID' => $userID];

$textFilters = [
    'make' => 'c.make',
    'model' => 'c.model',
    'city' => 'c.city',
    'dealership' => 'd.name',
    'exteriorColor' => 'c.exterior_color',
    'interiorColor' => 'c.interior_color'
];

foreach($textFilters as $key => $column) {
    if(isset($_GET[$key]) && is_string($_GET[$key]) && trim($_GET[$key]) !== '') {
        $where[] = "$column LIKE :$key";
        $params[$key] = '%' . trim($_GET[$key]) . '%';
    }
}

if(isset($_GET['state']) && is_string($_GET['state']) && trim($_GET['state']) !== '') {
    $where[] = 'c.state = :state';
    $params['state'] = strtoupper(trim($_GET['state']));
}

// Search bar matches across year, make, model and title at once
if(isset($_GET['search']) && is_string($_GET['search']) && trim($_GET['search']) !== '') {
    $where[] = "CONCAT_WS(' ', c.year, c.make, c.model, c.title) LIKE :search";
    $params['search'] = '%' . trim($_GET['search']) . '%';
}

$dropdownFilters = [
    'fuelType' => 'c.fuel_type',
    'transmission' => 'c.transmission',
    'drivetrain' => 'c.drivetrain',
    'papers' => 'c.papers'
];

foreach($dropdownFilters as $key => $column) {
    if(isset($_GET[$key]) && is_string($_GET[$key]) && $_GET[$key] !== '') {
        $where[] = "$column = :$key";
        $params[$key] = $_GET[$key];
    }
}

$numberFilters = [
    'minPrice' => ['c.listing_price', '>='],
    'maxPrice' => ['c.listing_price', '<='],
    'minYear' => ['c.year', '>='],
    'maxYear' => ['c.year', '<='],
    'maxMileage' => ['c.mileage', '<='],
    'maxOwners' => ['c.owners', '<=']
];

foreach($numberFilters as $key => [$column, $operator]) {
    if(isset($_GET[$key]) && is_scalar($_GET[$key]) && is_numeric($_GET[$key]) && (float) $_GET[$key] >= 0) {
        $where[] = "$column $operator :$key";
        $params[$key] = $_GET[$key];
    }
}

function searchCars(PDO $db, string $select, array $where, array $params, ?array $typeIds = null): array {
    $conditions = $where;
    $bindings = $params;

    if($typeIds !== null) {
        if(empty($typeIds)) {
            return [];
        }

        $placeholders = [];
        foreach(array_values($typeIds) as $i => $id) {
            $key = "bodyId$i";
            $placeholders[] = ":$key";
            $bindings[$key] = $id;
        }

        $conditions[] = 'c.body_type_id IN (' . implode(', ', $placeholders) . ')';
    }

    $sql = $select;
    if(!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY match_score DESC, c.created_at DESC';
    $stmt = $db->prepare($sql);
    $stmt->execute($bindings);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function respond(array $cars, ?array $relaxation = null): void {
    echo json_encode([ 'cars' => $cars, 'relaxation' => $relaxation ]);
    exit;
}

function shownTypes(array $cars): array {
    return array_values(array_unique(array_column($cars, 'body_type')));
}

function searchByBodyType(PDO $db, string $select, array $where, array $params, string $bodyType): array {
    if($bodyType === '') {
        return [searchCars($db, $select, $where, $params), null];
    }

    $stmt = $db->prepare('SELECT body_type_id, parent_type_id FROM body_type WHERE type_name = :name');
    $stmt->execute(['name' => $bodyType]);
    $selected = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$selected) {
        return [[], null];
    }

    $selectedId = (int) $selected['body_type_id'];
    $parentId = $selected['parent_type_id'];

    // Exact body type
    $cars = searchCars($db, $select, $where, $params, [$selectedId]);

    if(!empty($cars)) {
        return [$cars, null];
    }

    // Sibling body types
    $siblingIds = [];

    if($parentId !== null) {
        $stmt = $db->prepare('
            SELECT body_type_id
            FROM body_type
            WHERE parent_type_id = :parent
              AND body_type_id <> :selected
        ');

        $stmt->execute(['parent' => $parentId, 'selected' => $selectedId]);

        $siblingIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    if(!empty($siblingIds)) {
        $cars = searchCars($db, $select, $where, $params, $siblingIds);

        if(!empty($cars)) {
            return [$cars, [
                'requested' => $bodyType,
                'level' => 'siblings',
                'shownTypes' => shownTypes($cars)
            ]];
        }
    }

    // Other body types
    $stmt = $db->query('
        SELECT b.body_type_id
        FROM body_type b
        WHERE NOT EXISTS (
            SELECT 1
            FROM body_type child
            WHERE child.parent_type_id = b.body_type_id
        )
    ');

    $leafIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    $excludedIds = array_merge([$selectedId], $siblingIds);
    $otherIds = array_values(array_diff($leafIds, $excludedIds));

    $cars = searchCars($db, $select, $where, $params, $otherIds);

    if(!empty($cars)) {
        return [$cars, [
            'requested' => $bodyType,
            'level' => 'root',
            'shownTypes' => shownTypes($cars)
        ]];
    }

    return [[], null];
}

function drivetrainAlternative(string $drivetrain): ?string {
    return match($drivetrain) {
        'AWD' => '4WD',
        '4WD' => 'AWD',
        default => null
    };
}

function searchWithTAH(PDO $db, string $select, array $where, array $params, string $bodyType): array {
    [$cars, $bodyRelaxation] = searchByBodyType($db, $select, $where, $params, $bodyType);

    $relaxation = [];

    if(empty($cars)) {
        $drivetrain = $params['drivetrain'] ?? '';
        $alternative = drivetrainAlternative($drivetrain);

        if($alternative !== null) {
            $params['drivetrain'] = $alternative;

            [$cars, $bodyRelaxation] = searchByBodyType($db, $select, $where, $params, $bodyType);

            if(!empty($cars)) {
                $relaxation['drivetrain'] = [
                    'requested' => $drivetrain,
                    'shown' => $alternative
                ];
            }
        }
    }

    if($bodyRelaxation !== null) {
        $relaxation['bodyType'] = $bodyRelaxation;
    }

    return [$cars, $relaxation];
}

$bodyType = (isset($_GET['bodyType']) && is_string($_GET['bodyType'])) ? trim($_GET['bodyType']) : '';

[$cars, $relaxation] = searchWithTAH($db, $select, $where, $params, $bodyType);

if(empty($cars)) {
    $rules = [
        'minPrice' => ['listing_price', 'price', 0.10],
        'maxPrice' => ['listing_price', 'price', 0.10],
        'maxMileage' => ['mileage', 'mileage', 0.10],
        'minYear' => ['year', 'year', null],
        'maxYear' => ['year', 'year', null]
    ];

    $expandedParams = $params;
    $activeRules = [];

    foreach($rules as $key => [$column, $label, $percent]) {
        if(!isset($params[$key])) continue;

        $limit = (float) $params[$key];
        $tolerance = $percent === null ? 2 : $limit * $percent;

        if($tolerance <= 0) continue;

        $isMin = str_starts_with($key, 'min');

        $expandedParams[$key] = $isMin
            ? max(0, $limit - $tolerance)
            : $limit + $tolerance;

        $activeRules[] = [$column, $label, $limit, $tolerance, $isMin];
    }

    if(!empty($activeRules)) {
        [$cars, $relaxation] = searchWithTAH($db, $select, $where, $expandedParams, $bodyType);

        $distances = [];
        $violated = [];

        foreach($cars as $car) {
            $distance = 0;

            foreach($activeRules as [$column, $label, $limit, $tolerance, $isMin]) {
                $value = (float) $car[$column];

                $difference = max(0, $isMin
                    ? $limit - $value
                    : $value - $limit);

                if($difference > 0) {
                    $violated[$label] = true;
                    $distance += $difference / $tolerance;
                }
            }

            $distances[$car['vin']] = $distance;
        }

        usort($cars, fn($a, $b) =>
            $distances[$a['vin']] <=> $distances[$b['vin']]
        );

        if(!empty($violated)) {
            $relaxation['numeric'] = array_keys($violated);
        }
    }
}

respond($cars, empty($cars) || empty($relaxation) ? null : $relaxation);