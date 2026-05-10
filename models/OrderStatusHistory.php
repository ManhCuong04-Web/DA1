<?php
require_once __DIR__ . '/BaseModel.php';

class OrderStatusHistory extends BaseModel
{
    protected $table = 'order_status_history';

    // Thêm bản ghi lịch sử trạng thái
    public function add($orderId, $oldStatus, $newStatus, $note = null)
    {
        $sql = "INSERT INTO {$this->table} (order_id, old_status, new_status, note) 
                VALUES (?, ?, ?, ?)";
        return $this->query($sql, [$orderId, $oldStatus, $newStatus, $note]);
    }

    // Lấy lịch sử theo ID đơn hàng
    public function getByOrderId($orderId)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE order_id = ? 
                ORDER BY changed_at DESC";
        return $this->queryAll($sql, [$orderId]);
    }

    // Optional: Lấy toàn bộ lịch sử (cho admin)
    public function all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY changed_at DESC";
        return $this->queryAll($sql);
    }
}
