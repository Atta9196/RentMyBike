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
?>