<?php
// app/Controllers/StudentController.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Student.php';

class StudentController {
    private $studentModel;
    private $db;

    public function __construct() {
        // Session check
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=auth&action=login");
            exit;
        }
        
        $database = new Database();
        $this->db = $database->getConnection();
        $this->studentModel = new Student($this->db);
    }

    public function index() {
        $stmt = $this->studentModel->readAll();
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../Views/student/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../Views/student/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=student&action=create");
            exit;
        }

        $imageName = "";
        
        // Handle image upload
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
            $imageName = $this->uploadImage($_FILES['profile_pic']);
        }
        
        if ($this->studentModel->create($_POST, $imageName)) {
            header("Location: index.php?page=student&action=index&msg=created");
        } else {
            header("Location: index.php?page=student&action=create&error=1");
        }
        exit;
    }

    public function edit() {
        if (!isset($_GET['id'])) {
            header("Location: index.php?page=student&action=index");
            exit;
        }

        $id = $_GET['id'];
        $student = $this->studentModel->readOne($id);
        
        if (!$student) {
            header("Location: index.php?page=student&action=index&error=notfound");
            exit;
        }

        require_once __DIR__ . '/../Views/student/edit.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=student&action=index");
            exit;
        }

        $id = $_POST['id'];
        $current_pic = $_POST['current_pic'];
        $imageName = $current_pic;

        // Handle new image upload
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
            // Delete old image
            if (!empty($current_pic)) {
                $oldFilePath = __DIR__ . "/../../public/uploads/" . $current_pic;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            
            $imageName = $this->uploadImage($_FILES['profile_pic']);
        }

        if ($this->studentModel->update($id, $_POST, $imageName)) {
            header("Location: index.php?page=student&action=index&msg=updated");
        } else {
            header("Location: index.php?page=student&action=edit&id=" . $id . "&error=1");
        }
        exit;
    }

    public function delete() {
        if (!isset($_GET['id'])) {
            header("Location: index.php?page=student&action=index");
            exit;
        }

        $id = $_GET['id'];
        
        if ($this->studentModel->delete($id)) {
            header("Location: index.php?page=student&action=index&msg=deleted");
        } else {
            header("Location: index.php?page=student&action=index&error=delete");
        }
        exit;
    }

    // Helper for file upload
    private function uploadImage($file) {
        $uploadDir = __DIR__ . "/../../public/uploads/";
        
        // Create uploads directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        if (!in_array($file['type'], $allowedTypes)) {
            return "";
        }

        // Validate file size (max 5MB)
        if ($file['size'] > 5242880) {
            return "";
        }

        $fileExtension = pathinfo($file["name"], PATHINFO_EXTENSION);
        $fileName = uniqid() . "_" . time() . "." . $fileExtension;
        $targetFilePath = $uploadDir . $fileName;

        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            return $fileName;
        }

        return "";
    }
}
?>