<?php

class AdminDatabase
{
    private $host = '127.0.0.1';
    private $user = 'root';
    private $pass = '';
    private $dbname = 'myprojectdb';
    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        $this->conn->set_charset('utf8mb4');
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function userExist($adminID, $email, $username)
    {
        $sql = 'SELECT id FROM admins WHERE admin_code = ? OR email = ? OR username = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sss', $adminID, $email, $username);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function createUser($adminID, $name, $email, $phone, $role, $username, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = 'INSERT INTO admins (admin_code, name, email, phone, role, username, password)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('sssssss', $adminID, $name, $email, $phone, $role, $username, $passwordHash);
        $stmt->execute();
        $stmt->close();
    }

    public function loginUser($username, $password)
    {
        $sql = 'SELECT id, username, role, password FROM admins WHERE username = ?';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }
}
