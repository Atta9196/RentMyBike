<?php
session_start();

// Get the origin of the request
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// Define allowed origins
$allowed_origins = [
    'http://127.0.0.1:5500',
    'http://localhost:5500',
    'http://localhost:3000' // Add other ports as needed
];

header("Access-Control-Allow-Credentials: true");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Set content type for JSON responses
header('Content-Type: application/json');

include_once '../config/database.php';
include_once '../classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get JSON input
    $input = file_get_contents("php://input");
    $data = json_decode($input);

    // Check if JSON decode was successful
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(["message" => "Invalid JSON format."]);
        exit;
    }

    // Validate required fields
    if (empty($data->username) || empty($data->password)) {
        http_response_code(400);
        echo json_encode(["message" => "Username and password are required."]);
        exit;
    }

    // Attempt login
    if ($user->login($data->username, $data->password)) {
        // Set session variables
        $_SESSION['user_id'] = $user->user_id;
        $_SESSION['username'] = $user->username;
        $_SESSION['first_name'] = $user->first_name;
        $_SESSION['last_name'] = $user->last_name;
        $_SESSION['email'] = $user->email;


        http_response_code(200);
        echo json_encode([
            "message" => "Login successful.",
            "user_id" => $user->user_id,
            "username" => $user->username,
            "first_name" => $user->first_name,
            "last_name" => $user->last_name
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Invalid username or password."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed. Only POST requests are accepted."]);
}
?>