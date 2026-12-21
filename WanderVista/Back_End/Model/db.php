<?php
class AdminDatabase
{
    private $conn;
    private const COLUMNS = [
        'admins' => 'admin_code,role',
        'tourists' => 'gender,status,age,destination,address,nationality,interests,emergency_phone,document_type,travel_document',
        'tour_managers' => 'gender,status,age,manager_id,experience,specialty,location,available_days',
        'hotel_managers' => 'gender,status,dob,hotel_name,hotel_type,address,city,rooms,website,position,experience,license,business_reg'
    ];

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli('localhost', 'root', '', 'wandervista');
        $this->conn->set_charset('utf8mb4');
    }

    public function loginUser($username, $password)
    {
        $stmt = $this->conn->prepare('SELECT id, username, role, password FROM admins WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $user, $role, $hash);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            return ['id' => $id, 'username' => $user, 'role' => $role];
        }
        return null;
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
        return $this->insertAccount('admins', compact('admin_code','name','email','phone','role','username','password'));
    }

    public function insertAccount($table, array $data)
    {
        // Only the schema names defined above can appear in the SQL.
        if (!isset(self::COLUMNS[$table])) {
            throw new InvalidArgumentException('Unknown account type');
        }
        $columns = 'name,email,phone,username,password,' . self::COLUMNS[$table];
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $values = [];
        foreach (explode(',', $columns) as $key) {
            $values[] = $data[$key];
        }
        $count = count($values);
        $marks = implode(',', array_fill(0, $count, '?'));
        $stmt = $this->conn->prepare("INSERT INTO $table ($columns) VALUES ($marks)");
        $stmt->bind_param(str_repeat('s', $count), ...$values);
        return $stmt->execute();
    }

    private function accountColumns($table)
    {
        if (!isset(self::COLUMNS[$table])) {
            throw new InvalidArgumentException('Unknown account type');
        }
        return explode(',', 'name,email,phone,username,' . self::COLUMNS[$table]);
    }

    public function allowedTypes($adminId)
    {
        $stmt = $this->conn->prepare('SELECT role FROM admins WHERE id = ?');
        $stmt->bind_param('i', $adminId);
        $stmt->execute();
        $stmt->bind_result($role);
        if (!$stmt->fetch()) return [];
        $permissions = [
            'Super Admin' => ['tourists','tour_managers','hotel_managers','admins'],
            'Tour Operations Admin' => ['tourists','tour_managers'],
            'Hotel & Booking Admin' => ['hotel_managers']
        ];
        return $permissions[$role] ?? [];
    }

    public function hasAdmin()
    {
        return $this->conn->query('SELECT id FROM admins LIMIT 1')->num_rows > 0;
    }

    public function accounts($table, $search, $offset)
    {
        $this->accountColumns($table);
        $state = $table === 'admins' ? 'role' : 'status';
        $sql = "SELECT id,name,username,email,phone,$state AS account_state FROM $table
                WHERE LOCATE(?,name) OR LOCATE(?,username) OR LOCATE(?,email) OR LOCATE(?,phone)
                ORDER BY id DESC LIMIT 11 OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssssi', $search, $search, $search, $search, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function account($table, $id)
    {
        $columns = array_diff($this->accountColumns($table), ['travel_document']);
        $fields = implode(',', $columns);
        $stmt = $this->conn->prepare("SELECT id,$fields FROM $table WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateAccount($table, $id, array $data)
    {
        $columns = $this->accountColumns($table);
        if ($table === 'tourists' && $data['travel_document'] === null) {
            $columns = array_diff($columns, ['travel_document','document_type']);
        }
        if ($data['password'] !== '') {
            $columns[] = 'password';
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $assignments = $values = [];
        foreach ($columns as $column) {
            $assignments[] = "$column = ?";
            $values[] = $data[$column];
        }
        $sql = "UPDATE $table SET " . implode(', ', $assignments) . ' WHERE id = ?';
        $stmt = $this->conn->prepare($sql);
        $types = str_repeat('s', count($values)) . 'i';
        $values[] = $id;
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
        return $stmt->affected_rows > 0 || $this->account($table,$id) !== null;
    }

    public function deleteAccount($table, $id)
    {
        $this->accountColumns($table);
        $stmt = $this->conn->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }
}
