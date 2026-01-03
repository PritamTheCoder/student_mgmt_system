<?php
// app/Models/Student.php
class Student {
    private $conn;
    private $table_name = "students";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data, $image) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (fname, lname, section, dob, phone, gender, hobby, address, profile_pic) 
                  VALUES (:fname, :lname, :section, :dob, :phone, :gender, :hobby, :address, :pic)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":fname", $data['fname']);
        $stmt->bindParam(":lname", $data['lname']);
        $stmt->bindParam(":section", $data['section']);
        $stmt->bindParam(":dob", $data['dob']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":hobby", $data['hobby']);
        $stmt->bindParam(":address", $data['address']);
        $stmt->bindParam(":pic", $image);

        return $stmt->execute();
    }

    public function update($id, $data, $image) {
        $query = "UPDATE " . $this->table_name . " SET 
                  fname=:fname, lname=:lname, section=:section, dob=:dob, 
                  phone=:phone, gender=:gender, hobby=:hobby, address=:address, profile_pic=:pic 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":fname", $data['fname']);
        $stmt->bindParam(":lname", $data['lname']);
        $stmt->bindParam(":section", $data['section']);
        $stmt->bindParam(":dob", $data['dob']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":hobby", $data['hobby']);
        $stmt->bindParam(":address", $data['address']);
        $stmt->bindParam(":pic", $image);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function delete($id) {
        // Get student data to delete profile pic
        $row = $this->readOne($id);
        
        // Delete physical file if exists
        if (!empty($row['profile_pic'])) {
            $filePath = __DIR__ . "/../../public/uploads/" . $row['profile_pic'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Delete database record
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }
}
?>