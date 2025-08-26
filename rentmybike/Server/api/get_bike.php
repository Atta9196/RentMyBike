<?php
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../classes/Bike.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Bike ID is required."));
    exit;
}

$database = new Database();
$db = $database->getConnection();
$bike = new Bike($db);

$bike_data = $bike->readOne($_GET['id']);

if ($bike_data) {
    $bike_data['additional_images'] = json_decode($bike_data['additional_images']);
    $bike_data['features'] = json_decode($bike_data['features']);
    echo json_encode($bike_data);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Bike not found."));
}
?>