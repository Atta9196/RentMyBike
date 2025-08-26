<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array("message" => "Access denied. Please login."));
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_dir = "../uploads/";
    
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $response = array();
    $uploaded_files = array();
    
    // Handle multiple file uploads
    if(isset($_FILES['images'])) {
        $files = $_FILES['images'];
        
        // If single file, convert to array format
        if(!is_array($files['name'])) {
            $files = array(
                'name' => array($files['name']),
                'type' => array($files['type']),
                'tmp_name' => array($files['tmp_name']),
                'error' => array($files['error']),
                'size' => array($files['size'])
            );
        }
        
        for($i = 0; $i < count($files['name']); $i++) {
            if($files['error'][$i] == UPLOAD_ERR_OK) {
                $file_name = $files['name'][$i];
                $file_tmp = $files['tmp_name'][$i];
                $file_size = $files['size'][$i];
                $file_type = $files['type'][$i];
                
                // Validate file type
                $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
                if(!in_array($file_type, $allowed_types)) {
                    continue;
                }
                
                // Validate file size (max 5MB)
                if($file_size > 5242880) {
                    continue;
                }
                
                // Generate unique filename
                $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
                $unique_name = uniqid() . '_' . time() . '.' . $file_extension;
                $target_file = $target_dir . $unique_name;
                
                if(move_uploaded_file($file_tmp, $target_file)) {
                    $uploaded_files[] = "Server/uploads/" . $unique_name;
                }
            }
        }
    }
    
    if(count($uploaded_files) > 0) {
        echo json_encode(array(
            "success" => true,
            "message" => "Files uploaded successfully.",
            "files" => $uploaded_files
        ));
    } else {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "No files uploaded or upload failed."
        ));
    }
}
?>