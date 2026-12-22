<?php
class HotelManagerDatabase{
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
        $sql = "SELECT id  FROM hotel_managers WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function phoneExist($Phone)
    {
        $sql = "SELECT id FROM hotel_managers WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $Phone);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function licenseExist($License)
    {
        $sql = "SELECT id FROM hotel_managers WHERE license = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $License);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function businessRegExist($BusinessReg)
    {
        $sql = "SELECT id FROM hotel_managers WHERE business_reg = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $BusinessReg);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createuser($Name, $Email, $Phone, $Gender, $DOB, $HotelName, $HotelType, $Address, $City, $Rooms, $Website, $Position, $Experience, $License, $BusinessReg, $UserName, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO hotel_managers (name, email, phone, gender, dob, hotel_name, hotel_type, address, city, rooms, website, position, experience, license, business_reg, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssssississss", $Name, $Email, $Phone, $Gender, $DOB, $HotelName, $HotelType, $Address, $City, $Rooms, $Website, $Position, $Experience, $License, $BusinessReg, $UserName, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, name, username, password FROM hotel_managers WHERE username = ?";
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

    public function getManager($id)
{
    $sql = "SELECT name, hotel_name, rooms 
            FROM hotel_managers WHERE id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $manager = $result->fetch_assoc();

    $stmt->close();
    return $manager;
}


}


?>