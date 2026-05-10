<?php
require_once __DIR__ . '/BaseModel.php';
require_once __DIR__ . '/../env.php';


class User extends BaseModel
{
    protected $table = 'users';

    public function all()
    {
        $sql = "SELECT * FROM $this->table";
        return $this->queryAll($sql);
    }

    public function find($id)
    {
        $sql = "SELECT id, full_name, email, phone, address, role, active FROM $this->table WHERE id = ?";
        return $this->queryOne($sql, [$id]);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT id, full_name, email, password, phone, address, role, active FROM $this->table WHERE email = ?";
        return $this->queryOne($sql, [$email]);
    }

    public function create($data)
    {
        $full_name = $data['full_name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $phone = $data['phone'] ?? null;
        $address = $data['address'] ?? null;

        $role = 'user'; // mặc định
        $active = 1;

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO $this->table (full_name, email, password, phone, address, role, active) VALUES (?, ?, ?, ?, ?, ?, ?)";
        return $this->query(
            $sql,
            [$full_name, $email, $hashed_password, $phone, $address, $role, $active]
        );
    }

    public function update($data)
    {
        $sql = "UPDATE $this->table SET full_name = ?, email = ?, phone = ?, address = ?, role = ?, active = ? WHERE id = ?";
        return $this->query(
            $sql,
            [$data['full_name'], $data['email'], $data['phone'], $data['address'], $data['role'], $data['active'], $data['id']]
        );
    }

    public function updatePassword($id, $newPassword)
    {
        $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE $this->table SET password = ? WHERE id = ?";
        return $this->query($sql, [$hashed_password, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM $this->table WHERE id = ?";
        return $this->query($sql, [$id]);
    }

    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }
    public function updateActive($id, $status)
    {
        $sql = "UPDATE users SET active = :active WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':active' => $status,
            ':id' => $id
        ]);
    }
    public function findOne($conditions)
{
    $sql = "SELECT * FROM $this->table WHERE ";
    $sql .= implode(" OR ", array_map(fn($key) => "$key = :$key", array_keys($conditions)));

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($conditions);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
// dashboard
public function countAll() {
    $sql = "SELECT COUNT(*) FROM users";
    return $this->conn->query($sql)->fetchColumn();
}
}
