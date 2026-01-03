<?php
// app/Controllers/AuthController.php
require_once __DIR__ . '/../../config/database.php';

class AuthController {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function login() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function register() {
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=auth&action=register");
            exit;
        }

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        // Basic validation
        if (empty($username) || empty($password)) {
            header("Location: index.php?page=auth&action=register&error=empty");
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $query = "INSERT INTO users (username, password) VALUES (:u, :p)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':u', $username);
            $stmt->bindParam(':p', $hashedPassword);
            
            if ($stmt->execute()) {
                header("Location: index.php?page=auth&action=login&msg=registered");
            }
        } catch (PDOException $e) {
            // Handle duplicate username
            header("Location: index.php?page=auth&action=register&error=exists");
        }
        exit;
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=auth&action=login");
            exit;
        }

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $query = "SELECT * FROM users WHERE username = :u LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':u', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php?page=student&action=index");
        } else {
            header("Location: index.php?page=auth&action=login&error=invalid");
        }
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=auth&action=login");
        exit;
    }
}
?>