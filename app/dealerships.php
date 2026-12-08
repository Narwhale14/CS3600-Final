<?php

$stmt = $db->query("
    SELECT d.dealership_id, d.name, CONCAT_WS(', ', d.city, d.state) AS location,
           COUNT(IF(c.status = 'Available', 1, NULL)) AS listings,
           COUNT(IF(c.status = 'Sold', 1, NULL)) AS sold,
           COUNT(DISTINCT s.user_id) AS salespeople
    FROM dealership d
    LEFT JOIN salesperson s
      ON s.dealership_id = d.dealership_id
    LEFT JOIN car c
      ON c.salesperson_id = s.user_id
    GROUP BY d.dealership_id
    ORDER BY d.name
");

echo json_encode($stmt->fetchAll());