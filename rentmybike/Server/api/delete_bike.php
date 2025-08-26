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

if($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(empty($data->vehicle_id)) {
        http_response_code(400);
        echo json_encode(array("message" => "Bike ID is required."));
        exit;
    }

    if($bike->delete($data->vehicle_id, $_SESSION['user_id'])) {
        http_response_code(200);
        echo json_encode(array("message" => "Bike deleted successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to delete bike."));
    }
}
?>