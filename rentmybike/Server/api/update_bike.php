<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../classes/Bike.php';

if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array("message" => "Access denied. Please login."));
    exit;
}

$database = new Database();
$db = $database->getConnection();
$bike = new Bike($db);

if($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(empty($data->vehicle_id) || empty($data->bike_name)) {
        http_response_code(400);
        echo json_encode(array("message" => "Bike ID and name are required."));
        exit;
    }

    $bike->vehicle_id = $data->vehicle_id;
    $bike->user_id = $_SESSION['user_id'];
    $bike->bike_name = $data->bike_name;
    $bike->bike_description = isset($data->bike_description) ? $data->bike_description : '';
    $bike->bike_category = isset($data->bike_category) ? $data->bike_category : '';
    $bike->brand = isset($data->brand) ? $data->brand : '';
    $bike->model = isset($data->model) ? $data->model : '';
    $bike->year_manufactured = isset($data->year_manufactured) ? $data->year_manufactured : null;
    $bike->rental_price_per_day = isset($data->rental_price_per_day) ? $data->rental_price_per_day : 0;
    $bike->rental_price_per_hour = isset($data->rental_price_per_hour) ? $data->rental_price_per_hour : 0;
    $bike->availability_status = isset($data->availability_status) ? $data->availability_status : 'Available';
    $bike->location = isset($data->location) ? $data->location : '';
    $bike->keywords = isset($data->keywords) ? $data->keywords : '';
    $bike->image_url = isset($data->image_url) ? $data->image_url : '';
    $bike->video_url = isset($data->video_url) ? $data->video_url : '';
    $bike->additional_images = isset($data->additional_images) ? json_encode($data->additional_images) : '';
    $bike->features = isset($data->features) ? json_encode($data->features) : '';

    if($bike->update()) {
        http_response_code(200);
        echo json_encode(array("message" => "Bike updated successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update bike."));
    }
}
?>