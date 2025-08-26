<?php

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start(); // Start session

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    http_response_code(200);
    echo json_encode([
        "logged_in" => true,
        "user_id" => $_SESSION['user_id'],
        "username" => $_SESSION['username'],
        "first_name" => $_SESSION['first_name'],
        "last_name" => $_SESSION['last_name'],
        "email" => $_SESSION['email']
    ]);
} else {
    http_response_code(200);
    echo json_encode(["logged_in" => false]);
}
?>