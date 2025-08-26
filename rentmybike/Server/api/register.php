<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    // Validate required fields
    if(empty($data->username) || empty($data->password) || empty($data->first_name) || 
       empty($data->last_name) || empty($data->email)) {
        http_response_code(400);
        echo json_encode(array("message" => "Required fields are missing."));
        exit;
    }

    // Check if username exists
    if($user->usernameExists($data->username)) {
        http_response_code(400);
        echo json_encode(array("message" => "Username already exists."));
        exit;
    }

    // Check if email exists
    if($user->emailExists($data->email)) {
        http_response_code(400);
        echo json_encode(array("message" => "Email already exists."));
        exit;
    }

    // Set user properties
    $user->username = $data->username;
    $user->password = $data->password;
    $user->title = isset($data->title) ? $data->title : '';
    $user->first_name = $data->first_name;
    $user->last_name = $data->last_name;
    $user->gender = isset($data->gender) ? $data->gender : '';
    $user->address1 = isset($data->address1) ? $data->address1 : '';
    $user->address2 = isset($data->address2) ? $data->address2 : '';
    $user->address3 = isset($data->address3) ? $data->address3 : '';
    $user->postcode = isset($data->postcode) ? $data->postcode : '';
    $user->description = isset($data->description) ? $data->description : '';
    $user->email = $data->email;
    $user->telephone = isset($data->telephone) ? $data->telephone : '';
    $user->profile_url = isset($data->profile_url) ? $data->profile_url : '';

    if($user->register()) {
        http_response_code(201);
        echo json_encode(array("message" => "User registered successfully."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to register user."));
    }
}
?>