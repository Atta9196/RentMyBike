<?php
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
?>