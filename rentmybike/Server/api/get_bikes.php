<?php
session_start();

include_once '../config/database.php';
include_once '../classes/Bike.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array("message" => "Access denied. Please login."));
    exit;
}

$database = new Database();
$db = $database->getConnection();
$bike = new Bike($db);

$stmt = $bike->readByUser($_SESSION['user_id']);
$bikes = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Validate JSON fields
    $additional_images = json_decode($row['additional_images'], true);
    $features = json_decode($row['features'], true);

    $bike_item = array(
        "vehicle_id" => $row['vehicle_id'],
        "bike_name" => $row['bike_name'],
        "bike_description" => $row['bike_description'],
        "bike_category" => $row['bike_category'],
        "brand" => $row['brand'],
        "model" => $row['model'],
        "year_manufactured" => $row['year_manufactured'],
        "rental_price_per_day" => $row['rental_price_per_day'],
        "rental_price_per_hour" => $row['rental_price_per_hour'],
        "availability_status" => $row['availability_status'],
        "location" => $row['location'],
        "keywords" => $row['keywords'],
        "image_url" => $row['image_url'],
        "video_url" => $row['video_url'],
        "additional_images" => $additional_images !== null ? $additional_images : [],
        "features" => $features !== null ? $features : [],
        "created_at" => $row['created_at']
    );
    array_push($bikes, $bike_item);
}

header('Content-Type: application/json');
echo json_encode($bikes);
?>