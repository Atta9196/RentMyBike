<?php
// config/database.php - Database configuration
class Database {
    private $host = "localhost";
    private $database_name = "rentmybike_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->database_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// classes/User.php - User class for authentication and user management
class User {
    private $conn;
    private $table_name = "users";

    public $user_id;
    public $username;
    public $password;
    public $title;
    public $first_name;
    public $last_name;
    public $gender;
    public $address1;
    public $address2;
    public $address3;
    public $postcode;
    public $description;
    public $email;
    public $telephone;
    public $profile_url;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET username=:username, password=:password, title=:title, 
                      first_name=:first_name, last_name=:last_name, gender=:gender,
                      address1=:address1, address2=:address2, address3=:address3,
                      postcode=:postcode, description=:description, email=:email, 
                      telephone=:telephone, profile_url=:profile_url";

        $stmt = $this->conn->prepare($query);

        // Hash password
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        // Bind values
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":address1", $this->address1);
        $stmt->bindParam(":address2", $this->address2);
        $stmt->bindParam(":address3", $this->address3);
        $stmt->bindParam(":postcode", $this->postcode);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":telephone", $this->telephone);
        $stmt->bindParam(":profile_url", $this->profile_url);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function login($username, $password) {
        $query = "SELECT user_id, username, password, first_name, last_name, email 
                  FROM " . $this->table_name . " 
                  WHERE username = :username LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($password, $row['password'])) {
                $this->user_id = $row['user_id'];
                $this->username = $row['username'];
                $this->first_name = $row['first_name'];
                $this->last_name = $row['last_name'];
                $this->email = $row['email'];
                return true;
            }
        }
        return false;
    }

    public function getUserById($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function usernameExists($username) {
        $query = "SELECT user_id FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function emailExists($email) {
        $query = "SELECT user_id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}

// classes/Bike.php - Bike class for bike management
class Bike {
    private $conn;
    private $table_name = "vehicle_details";

    public $vehicle_id;
    public $user_id;
    public $bike_name;
    public $bike_description;
    public $bike_category;
    public $brand;
    public $model;
    public $year_manufactured;
    public $rental_price_per_day;
    public $rental_price_per_hour;
    public $availability_status;
    public $location;
    public $keywords;
    public $image_url;
    public $video_url;
    public $additional_images;
    public $features;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, bike_name=:bike_name, bike_description=:bike_description,
                      bike_category=:bike_category, brand=:brand, model=:model,
                      year_manufactured=:year_manufactured, rental_price_per_day=:rental_price_per_day,
                      rental_price_per_hour=:rental_price_per_hour, availability_status=:availability_status,
                      location=:location, keywords=:keywords, image_url=:image_url,
                      video_url=:video_url, additional_images=:additional_images, features=:features";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":bike_name", $this->bike_name);
        $stmt->bindParam(":bike_description", $this->bike_description);
        $stmt->bindParam(":bike_category", $this->bike_category);
        $stmt->bindParam(":brand", $this->brand);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":year_manufactured", $this->year_manufactured);
        $stmt->bindParam(":rental_price_per_day", $this->rental_price_per_day);
        $stmt->bindParam(":rental_price_per_hour", $this->rental_price_per_hour);
        $stmt->bindParam(":availability_status", $this->availability_status);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":keywords", $this->keywords);
        $stmt->bindParam(":image_url", $this->image_url);
        $stmt->bindParam(":video_url", $this->video_url);
        $stmt->bindParam(":additional_images", $this->additional_images);
        $stmt->bindParam(":features", $this->features);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function readByUser($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function readOne($vehicle_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE vehicle_id = :vehicle_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":vehicle_id", $vehicle_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET bike_name=:bike_name, bike_description=:bike_description,
                      bike_category=:bike_category, brand=:brand, model=:model,
                      year_manufactured=:year_manufactured, rental_price_per_day=:rental_price_per_day,
                      rental_price_per_hour=:rental_price_per_hour, availability_status=:availability_status,
                      location=:location, keywords=:keywords, image_url=:image_url,
                      video_url=:video_url, additional_images=:additional_images, features=:features
                  WHERE vehicle_id=:vehicle_id AND user_id=:user_id";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(":bike_name", $this->bike_name);
        $stmt->bindParam(":bike_description", $this->bike_description);
        $stmt->bindParam(":bike_category", $this->bike_category);
        $stmt->bindParam(":brand", $this->brand);
        $stmt->bindParam(":model", $this->model);
        $stmt->bindParam(":year_manufactured", $this->year_manufactured);
        $stmt->bindParam(":rental_price_per_day", $this->rental_price_per_day);
        $stmt->bindParam(":rental_price_per_hour", $this->rental_price_per_hour);
        $stmt->bindParam(":availability_status", $this->availability_status);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":keywords", $this->keywords);
        $stmt->bindParam(":image_url", $this->image_url);
        $stmt->bindParam(":video_url", $this->video_url);
        $stmt->bindParam(":additional_images", $this->additional_images);
        $stmt->bindParam(":features", $this->features);
        $stmt->bindParam(":vehicle_id", $this->vehicle_id);
        $stmt->bindParam(":user_id", $this->user_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete($vehicle_id, $user_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE vehicle_id = :vehicle_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":vehicle_id", $vehicle_id);
        $stmt->bindParam(":user_id", $user_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getLatestBikes($limit = 5) {
        $query = "SELECT v.*, u.first_name, u.last_name FROM " . $this->table_name . " v 
                  LEFT JOIN users u ON v.user_id = u.user_id 
                  WHERE v.availability_status = 'Available'
                  ORDER BY v.created_at DESC LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}

// api/register.php - Registration endpoint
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

// api/login.php - Login endpoint
session_start();
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(empty($data->username) || empty($data->password)) {
        http_response_code(400);
        echo json_encode(array("message" => "Username and password are required."));
        exit;
    }

    if($user->login($data->username, $data->password)) {
        $_SESSION['user_id'] = $user->user_id;
        $_SESSION['username'] = $user->username;
        $_SESSION['first_name'] = $user->first_name;
        $_SESSION['last_name'] = $user->last_name;
        $_SESSION['email'] = $user->email;

        http_response_code(200);
        echo json_encode(array(
            "message" => "Login successful.",
            "user_id" => $user->user_id,
            "username" => $user->username,
            "first_name" => $user->first_name,
            "last_name" => $user->last_name
        ));
    } else {
        http_response_code(401);
        echo json_encode(array("message" => "Invalid username or password."));
    }
}

// api/logout.php - Logout endpoint
session_start();
header("Content-Type: application/json; charset=UTF-8");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_destroy();
    http_response_code(200);
    echo json_encode(array("message" => "Logout successful."));
}

// api/add_bike.php - Add bike endpoint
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

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    if(empty($data->bike_name)) {
        http_response_code(400);
        echo json_encode(array("message" => "Bike name is required."));
        exit;
    }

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

    $bike_id = $bike->create();
    if($bike_id) {
        http_response_code(201);
        echo json_encode(array("message" => "Bike added successfully.", "bike_id" => $bike_id));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to add bike."));
    }
}

// api/get_bikes.php - Get user's bikes endpoint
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

$stmt = $bike->readByUser($_SESSION['user_id']);
$bikes = array();

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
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
        "additional_images" => json_decode($row['additional_images']),
        "features" => json_decode($row['features']),
        "created_at" => $row['created_at']
    );
    array_push($bikes, $bike_item);
}

echo json_encode($bikes);

// api/get_bike.php - Get single bike endpoint
session_start();
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../classes/Bike.php';

if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array("message" => "Access denied. Please login."));
    exit;
}

if(!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Bike ID is required."));
    exit;
}

$database = new Database();
$db = $database->getConnection();
$bike = new Bike($db);

$bike_data = $bike->readOne($_GET['id']);

if($bike_data) {
    $bike_data['additional_images'] = json_decode($bike_data['additional_images']);
    $bike_data['features'] = json_decode($bike_data['features']);
    echo json_encode($bike_data);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Bike not found."));
}

// api/update_bike.php - Update bike endpoint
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

// api/delete_bike.php - Delete bike endpoint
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

// api/get_latest_bikes.php - Get latest bikes for welcome page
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

// api/check_session.php - Check if user is logged in
session_start();
header("Content-Type: application/json; charset=UTF-8");

if(isset($_SESSION['user_id'])) {
    echo json_encode(array(
        "logged_in" => true,
        "user_id" => $_SESSION['user_id'],
        "username" => $_SESSION['username'],
        "first_name" => $_SESSION['first_name'],
        "last_name" => $_SESSION['last_name'],
        "email" => $_SESSION['email']
    ));
} else {
    echo json_encode(array("logged_in" => false));
}

// api/upload_image.php - Image upload handler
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
                    $uploaded_files[] = "uploads/" . $unique_name;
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

// utils/FileHandler.php - File handling utility
class FileHandler {
    private $upload_dir;
    private $allowed_image_types;
    private $allowed_video_types;
    private $max_file_size;

    public function __construct() {
        $this->upload_dir = "../uploads/";
        $this->allowed_image_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
        $this->allowed_video_types = array('video/mp4', 'video/avi', 'video/mov', 'video/wmv');
        $this->max_file_size = 10485760; // 10MB
        
        // Create upload directory if it doesn't exist
        if (!file_exists($this->upload_dir)) {
            mkdir($this->upload_dir, 0777, true);
        }
    }

    public function uploadFile($file, $type = 'image') {
        if($file['error'] != UPLOAD_ERR_OK) {
            return false;
        }

        $file_type = $file['type'];
        $file_size = $file['size'];
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];

        // Validate file type
        $allowed_types = ($type == 'image') ? $this->allowed_image_types : $this->allowed_video_types;
        if(!in_array($file_type, $allowed_types)) {
            return false;
        }

        // Validate file size
        if($file_size > $this->max_file_size) {
            return false;
        }

        // Generate unique filename
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $unique_name = uniqid() . '_' . time() . '.' . $file_extension;
        $target_file = $this->upload_dir . $unique_name;

        if(move_uploaded_file($file_tmp, $target_file)) {
            return "uploads/" . $unique_name;
        }

        return false;
    }

    public function deleteFile($file_path) {
        $full_path = "../" . $file_path;
        if(file_exists($full_path)) {
            return unlink($full_path);
        }
        return false;
    }
}

// .htaccess - Apache configuration (place in root directory)
/*
RewriteEngine On

# API Routes
RewriteRule ^api/register/?$ api/register.php [L]
RewriteRule ^api/login/?$ api/login.php [L]
RewriteRule ^api/logout/?$ api/logout.php [L]
RewriteRule ^api/add_bike/?$ api/add_bike.php [L]
RewriteRule ^api/get_bikes/?$ api/get_bikes.php [L]
RewriteRule ^api/get_bike/([0-9]+)/?$ api/get_bike.php?id=$1 [L]
RewriteRule ^api/update_bike/?$ api/update_bike.php [L]
RewriteRule ^api/delete_bike/?$ api/delete_bike.php [L]
RewriteRule ^api/get_latest_bikes/?$ api/get_latest_bikes.php [L]
RewriteRule ^api/check_session/?$ api/check_session.php [L]
RewriteRule ^api/upload_image/?$ api/upload_image.php [L]

# Deny direct access to config and classes directories
<Files ~ "\.(php)$">
    Order allow,deny
    Deny from all
</Files>

# Allow access to API files
<Directory "api">
    <Files ~ "\.(php)$">
        Order allow,deny
        Allow from all
    </Files>
</Directory>

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
</IfModule>

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
    AddOutputFilterByType DEFLATE application/json
</IfModule>

# Cache control
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/x-javascript "access plus 1 month"
    ExpiresByType application/x-shockwave-flash "access plus 1 month"
    ExpiresByType image/x-icon "access plus 1 year"
    ExpiresDefault "access plus 2 days"
</IfModule>
*/