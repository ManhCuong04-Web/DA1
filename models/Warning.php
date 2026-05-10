<?php
require_once 'BaseModel.php';

class Warning extends BaseModel
{
    protected $table = 'warnings';

    public function create($userId, $message)
    {
        $sql = "INSERT INTO {$this->table} (user_id, message) VALUES (:user_id, :message)";
        return $this->query($sql, [
            'user_id' => $userId,
            'message' => $message
        ]);
    }

    public function getByUserId($userId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        return $this->queryAll($sql, [':user_id' => $userId]);
    }
}
