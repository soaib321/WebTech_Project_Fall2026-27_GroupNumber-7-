<?php
class TouristDatabase{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "wandervista";

    private $conn;
    public function __construct()
    {
       $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
       if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function userExist($username, $email)
    {
        $sql = "SELECT id  FROM tourists WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function createuser($name, $age, $email, $phone, $gender, $destination, $address, $nationality, $interests, $emergency_phone, $document_type, $travel_document, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO tourists (name, age, email, phone, gender, destination, address, nationality, interests, emergency_phone, document_type, travel_document, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sissssssssssss", $name, $age, $email, $phone, $gender, $destination, $address, $nationality, $interests, $emergency_phone, $document_type, $travel_document, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, name, username, password FROM tourists WHERE username = ? AND status = 'Active'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s",$UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password"]))
            {
                return $user;
            }
        return null;
    }

    public function getTouristProfile($UserId)
    {
        $sql = "SELECT name, username, email, phone, age, gender, nationality, destination FROM tourists WHERE id = ? AND status = 'Active'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i",$UserId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
}
?>