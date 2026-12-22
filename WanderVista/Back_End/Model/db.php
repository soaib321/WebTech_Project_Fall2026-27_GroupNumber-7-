<?php
class AdminDatabase
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "wandervista";
    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // Only these four table names can be used in a query.
    private function checkTable($table)
    {
        if (!in_array($table, ['admins','tourists','tour_managers','hotel_managers'], true)) {
            throw new InvalidArgumentException('Unknown account type');
        }
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT id, username, role, password FROM admins WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return null;
    }

    // When editing, skip the row being edited. New accounts use 0.
    public function usernameExists($type, $username, $excludeId = 0)
    {
        $this->checkTable($type);
        $sql = "SELECT id FROM $type WHERE username = ? AND id <> ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $username, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function emailExists($type, $email, $excludeId = 0)
    {
        $this->checkTable($type);
        $sql = "SELECT id FROM $type WHERE email = ? AND id <> ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $email, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function adminIDExists($admin_code, $excludeId = 0)
    {
        $sql = "SELECT id FROM admins WHERE admin_code = ? AND id <> ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $admin_code, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function managerIDExists($manager_id, $excludeId = 0)
    {
        $sql = "SELECT id FROM tour_managers WHERE manager_id = ? AND id <> ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $manager_id, $excludeId);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function userExist($code, $email, $username)
    {
        $stmt = $this->conn->prepare('SELECT id FROM admins WHERE admin_code = ? OR email = ? OR username = ?');
        $stmt->bind_param('sss', $code, $email, $username);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    public function createUser($admin_code, $name, $email, $phone, $role, $username, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (admin_code, name, email, phone, role, username, password)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssss", $admin_code, $name, $email, $phone, $role, $username, $hash);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function account($table, $id)
    {
        $this->checkTable($table);
        if ($table === 'admins') {
            $sql = "SELECT id, name, email, phone, username,
                    admin_code, role
                    FROM admins WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",
                    $id);
        } elseif ($table === 'tourists') {
            $sql = "SELECT id, name, email, phone, username,
                    gender, status, age, destination,
                    address, nationality, interests, emergency_phone,
                    document_type
                    FROM tourists WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",
                    $id);
        } elseif ($table === 'tour_managers') {
            $sql = "SELECT id, name, email, phone, username,
                    gender, status, age, manager_id,
                    experience, specialty, location, available_days
                    FROM tour_managers WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",
                    $id);
        } elseif ($table === 'hotel_managers') {
            $sql = "SELECT id, name, email, phone, username,
                    gender, status, dob, hotel_name,
                    hotel_type, address, city, rooms,
                    website, position, experience, license,
                    business_reg
                    FROM hotel_managers WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i",
                    $id);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertAccount($table, $data)
    {
        $this->checkTable($table);
        $hash = password_hash($data["password"], PASSWORD_DEFAULT);
        if ($table === 'admins') {
            $sql = "INSERT INTO admins (name, email, phone, username,
                    password, admin_code, role)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssss",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['admin_code'], $data['role']);
        } elseif ($table === 'tourists') {
            $sql = "INSERT INTO tourists (name, email, phone, username,
                    password, gender, status, age,
                    destination, address, nationality, interests,
                    emergency_phone, document_type, travel_document)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssssssssssss",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['gender'], $data['status'], $data['age'],
                    $data['destination'], $data['address'], $data['nationality'], $data['interests'],
                    $data['emergency_phone'], $data['document_type'], $data['travel_document']);
        } elseif ($table === 'tour_managers') {
            $sql = "INSERT INTO tour_managers (name, email, phone, username,
                    password, gender, status, age,
                    manager_id, experience, specialty, location,
                    available_days)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssssssssss",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['gender'], $data['status'], $data['age'],
                    $data['manager_id'], $data['experience'], $data['specialty'], $data['location'],
                    $data['available_days']);
        } elseif ($table === 'hotel_managers') {
            $sql = "INSERT INTO hotel_managers (name, email, phone, username,
                    password, gender, status, dob,
                    hotel_name, hotel_type, address, city,
                    rooms, website, position, experience,
                    license, business_reg)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssssssssssssssss",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['gender'], $data['status'], $data['dob'],
                    $data['hotel_name'], $data['hotel_type'], $data['address'], $data['city'],
                    $data['rooms'], $data['website'], $data['position'], $data['experience'],
                    $data['license'], $data['business_reg']);
        }
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function updateAccount($table, $id, $data)
    {
        $this->checkTable($table);
        // A blank password leaves the current hash in the database.
        $hash = null;
        if ($data['password'] !== '') {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        // COALESCE uses the old column value when the new value is NULL.
        if ($table === 'admins') {
            $sql = "UPDATE admins SET
                    name = ?, email = ?, phone = ?, username = ?,
                    password = COALESCE(?, password), admin_code = ?, role = ?
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssssi",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['admin_code'], $data['role'], $id);
        } elseif ($table === 'tourists') {
            $sql = "UPDATE tourists SET
                    name = ?, email = ?, phone = ?, username = ?,
                    password = COALESCE(?, password), gender = ?, status = ?, age = ?,
                    destination = ?, address = ?, nationality = ?, interests = ?,
                    emergency_phone = ?, document_type = COALESCE(?, document_type), travel_document = COALESCE(?, travel_document)
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssssssssssssi",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['gender'], $data['status'], $data['age'],
                    $data['destination'], $data['address'], $data['nationality'], $data['interests'],
                    $data['emergency_phone'], $data['document_type'], $data['travel_document'], $id);
        } elseif ($table === 'tour_managers') {
            $sql = "UPDATE tour_managers SET
                    name = ?, email = ?, phone = ?, username = ?,
                    password = COALESCE(?, password), gender = ?, status = ?, age = ?,
                    manager_id = ?, experience = ?, specialty = ?, location = ?,
                    available_days = ?
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssssssssssi",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['gender'], $data['status'], $data['age'],
                    $data['manager_id'], $data['experience'], $data['specialty'], $data['location'],
                    $data['available_days'], $id);
        } elseif ($table === 'hotel_managers') {
            $sql = "UPDATE hotel_managers SET
                    name = ?, email = ?, phone = ?, username = ?,
                    password = COALESCE(?, password), gender = ?, status = ?, dob = ?,
                    hotel_name = ?, hotel_type = ?, address = ?, city = ?,
                    rooms = ?, website = ?, position = ?, experience = ?,
                    license = ?, business_reg = ?
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssssssssssssssssi",
                    $data['name'], $data['email'], $data['phone'], $data['username'],
                    $hash, $data['gender'], $data['status'], $data['dob'],
                    $data['hotel_name'], $data['hotel_type'], $data['address'], $data['city'],
                    $data['rooms'], $data['website'], $data['position'], $data['experience'],
                    $data['license'], $data['business_reg'], $id);
        }
        $stmt->execute();
        if ($stmt->affected_rows > 0) return true;
        // MySQL also reports zero when the submitted values did not change.
        return $this->account($table, $id) !== null;
    }

    public function isSuperAdmin($adminId)
    {
        $stmt = $this->conn->prepare('SELECT role FROM admins WHERE id = ?');
        $stmt->bind_param('i', $adminId);
        $stmt->execute();
        $stmt->bind_result($role);
        return $stmt->fetch() && $role === 'Super Admin';
    }

    public function accounts($table, $search, $offset, $filter = '')
    {
        $this->checkTable($table);
        $state = $table === 'admins' ? 'role' : 'status';
        $sql = "SELECT id,name,username,email,phone,$state AS account_state FROM $table
                WHERE (LOCATE(?,name) OR LOCATE(?,username) OR LOCATE(?,email) OR LOCATE(?,phone))
                AND (? = '' OR $state = ?)
                ORDER BY id DESC LIMIT 11 OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssssssi', $search, $search, $search, $search, $filter, $filter, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function deleteAccount($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }

    public function summary($table)
    {
        $this->checkTable($table);
        $field = $table === 'admins' ? 'role' : 'status';
        $result = $this->conn->query("SELECT $field AS category, COUNT(*) AS total FROM $table GROUP BY $field");
        return array_column($result->fetch_all(MYSQLI_ASSOC), 'total', 'category');
    }

    public function document($id)
    {
        $stmt = $this->conn->prepare('SELECT travel_document FROM tourists WHERE id = ?');
        $stmt->bind_param('i',$id);
        $stmt->execute();
        $stmt->bind_result($bytes);
        return $stmt->fetch() ? $bytes : null;
    }

    public function saveProfile($id, $name, $email, $phone, $password)
    {
        // No administrator can change their own permissions through this form.
        if ($password === '') {
            $stmt = $this->conn->prepare('UPDATE admins SET name=?, email=?, phone=? WHERE id=?');
            $stmt->bind_param('sssi',$name,$email,$phone,$id);
        } else {
            $hash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare('UPDATE admins SET name=?, email=?, phone=?, password=? WHERE id=?');
            $stmt->bind_param('ssssi',$name,$email,$phone,$hash,$id);
        }
        $stmt->execute();
    }

    public function changeStatus($table,$id,$previous,$next)
    {
        $this->checkTable($table);
        if ($table === 'admins' || !in_array($next,['Pending','Active','Suspended'],true)) {
            throw new InvalidArgumentException('Invalid account status');
        }
        $stmt = $this->conn->prepare("UPDATE $table SET status=? WHERE id=? AND status=?");
        $stmt->bind_param('sis',$next,$id,$previous);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }
}
