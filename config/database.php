<?php
// config/database.php
class Database {
    private static $host = "localhost";
    private static $db_name = "student_db";
    private static $username = "root";
    private static $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$db_name, 
                self::$username, 
                self::$password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            die("Connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>