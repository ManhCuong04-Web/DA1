<?php

require_once 'BaseModel.php'; // hoặc sửa đúng đường dẫn nếu cần

class OrderDetail extends BaseModel
{
    protected $table = 'order_details';

    // Lấy chi tiết sản phẩm theo ID đơn hàng
    public function getDetailsByOrderId($orderId)
    {
        $sql = "
            SELECT od.*, p.name AS product_name
            FROM order_details od
            JOIN products p ON od.product_id = p.id
            WHERE od.order_id = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$orderId]);
        return $this->queryAll($sql, [$orderId]);
    }
}
