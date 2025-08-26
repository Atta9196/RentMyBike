<?php
header("Content-Type: application/json; charset=UTF-8");


include_once '../config/database.php';
include_once '../classes/Bike.php';

$database = new Database();
$db = $database->getConnection();
$bike = new Bike($db);

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
$stmt = $bike->getLatestBikes($limit);
$bikes = array();

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $bike_item = array(
        "vehicle_id" => $row['vehicle_id'],
        "bike_name" => $row['bike_name'],
        "bike_description" => $row['bike_description'],
        "bike_category" => $row['bike_category'],
        "brand" => $row['brand'],
        "model" => $row['model'],
        "rental_price_per_day" => $row['rental_price_per_day'],
        "rental_price_per_hour" => $row['rental_price_per_hour'],
        "location" => $row['location'],
        "image_url" => $row['image_url'],
        "owner_name" => $row['first_name'] . ' ' . $row['last_name'],
        "created_at" => $row['created_at']
    );
    array_push($bikes, $bike_item);
}

echo json_encode($bikes);
?>