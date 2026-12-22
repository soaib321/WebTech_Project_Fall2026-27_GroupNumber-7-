<?php
class TourManagerDatabase
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "wandervista";
    private $conn;
    private $nameColumn;
    private $hasStatus = false;

    public function __construct()
    {
        // Match the shared database.sql. Fall back to the older local spelling only if needed.
        try
        {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        }
        catch(mysqli_sql_exception $e)
        {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, "Wandervista");
        }

        $this->conn->set_charset("utf8mb4");

        // Old existing table uses full_name, while the four-role shared SQL uses name.
        $result = $this->conn->query("SHOW COLUMNS FROM tour_managers");
        $columns = array_column($result->fetch_all(MYSQLI_ASSOC), "Field");
        if(in_array("name", $columns, true))
        {
            $this->nameColumn = "name";
        }
        elseif(in_array("full_name", $columns, true))
        {
            $this->nameColumn = "full_name";
        }
        else
        {
            throw new RuntimeException("Tour Manager name column not found");
        }
        $this->hasStatus = in_array("status", $columns, true);
    }

    public function usernameExists($username)
    {
        $stmt = $this->conn->prepare("SELECT id FROM tour_managers WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT id FROM tour_managers WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function managerIdExists($manager_id)
    {
        $stmt = $this->conn->prepare("SELECT id FROM tour_managers WHERE manager_id = ? LIMIT 1");
        $stmt->bind_param("s", $manager_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function userExist($username, $email)
    {
        $stmt = $this->conn->prepare("SELECT id FROM tour_managers WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createUser($full_name, $email, $phone, $age, $gender, $manager_id,
                               $experience, $specialty, $location, $available_days,
                               $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        // Name column is chosen from two known schema names, never from user input.
        $sql = "INSERT INTO tour_managers
                (`{$this->nameColumn}`, email, phone, age, gender, manager_id,
                 experience, specialty, location, available_days, username, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssississsss", $full_name, $email, $phone, $age, $gender,
                          $manager_id, $experience, $specialty, $location,
                          $available_days, $username, $hashedPassword);
        try
        {
            $success = $stmt->execute();
        }
        catch(mysqli_sql_exception $e)
        {
            // A concurrent registration may still violate a UNIQUE key.
            if((int)$e->getCode() != 1062)
            {
                $stmt->close();
                throw $e;
            }
            $success = false;
        }
        $stmt->close();
        return $success;
    }

    public function loginUser($username, $password)
    {
        $activeCondition = $this->hasStatus ? " AND status = 'Active'" : "";
        $sql = "SELECT id, `{$this->nameColumn}` AS full_name, username, password
                FROM tour_managers WHERE username = ?" . $activeCondition;
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($user && password_verify($password, $user["password"]))
        {
            return $user;
        }
        return false;
    }

    public function createTour($tour_manager_id, $tour_name, $destination,
                               $tour_date, $tourists, $budget)
    {
        $sql = "INSERT INTO tour_plans
                (tour_manager_id, tour_name, destination, tour_date, tourists, budget)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssid", $tour_manager_id, $tour_name, $destination,
                          $tour_date, $tourists, $budget);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }
}
