<?php
require_once __DIR__ . '/BaseModel.php';
require_once __DIR__ . '/../env.php';
require_once __DIR__ . '/OrderStatusHistory.php';

class Order extends BaseModel
{
    protected $table = 'orders';

    public function all()
    {
        $sql = "SELECT orders.*, users.full_name, users.email, users.phone, users.address 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        ORDER BY orders.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // public function find($id)
    // {
    //     $sql = "SELECT orders.*, users.full_name, users.email, users.phone, users.address, 
    //                    products.name AS productName, order_details.price, order_details.quantity 
    //             FROM orders 
    //            JOIN users ON orders.user_id = users.id 
    //             JOIN order_details ON order_details.orderId = orders.id
    //             JOIN products ON order_details.productId = products.id  
    //             WHERE orders.id = :id";
    //     $stmt = $this->conn->prepare($sql);
    //     $stmt->execute(['id' => $id]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function find($id)
    {
        $sql = "SELECT orders.*, 
                   users.full_name, 
                   users.email, 
                   users.phone, 
                   users.address, 
                   products.name AS productName, 
                   order_details.price, 
                   order_details.quantity 
            FROM orders 
            JOIN users ON orders.user_id = users.id 
            JOIN order_details ON order_details.order_id = orders.id
            JOIN products ON order_details.product_id = products.id  
            WHERE orders.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        if (!isset($data['user_id']) || !isset($data['payment_method']) || !isset($data['total_price'])) {
            throw new Exception("Thiếu dữ liệu bắt buộc khi tạo đơn hàng.");
        }

        $sql = "INSERT INTO orders 
    (user_id, status, payment_method, total_price, receiver_name, receiver_phone, receiver_address, created_at)
    VALUES 
    (:user_id, :status, :payment_method, :total_price, :receiver_name, :receiver_phone, :receiver_address, NOW())";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':status' => $data['status'],
            ':payment_method' => $data['payment_method'],
            ':total_price' => $data['total_price'],
            ':receiver_name' => $data['receiver_name'] ?? '',
            ':receiver_phone' => $data['receiver_phone'] ?? '',
            ':receiver_address' => $data['receiver_address'] ?? ''
        ]);

        return $this->conn->lastInsertId();
    }


    public function updateStatus($orderId, $newStatus)
    {
        $sql = "SELECT status FROM orders WHERE id = ?";
        $oldStatus = $this->rawQuery($sql, [$orderId])[0]['status'] ?? null;

        $sql = "UPDATE orders SET status = ? WHERE id = ?";
        $this->query($sql, [$newStatus, $orderId]);

        if ($oldStatus !== null && $oldStatus != $newStatus) {
            $history = new OrderStatusHistory();
            $history->add($orderId, $oldStatus, $newStatus, 'Cập nhật trạng thái đơn hàng');
        }
    }

    public function addOrderStatusHistory($orderId, $note = '')
    {
        $order = $this->findWithUser($orderId);
        $oldStatus = $order['status'];

        $sql = "INSERT INTO order_status_history (order_id, old_status, new_status, note) VALUES (?, ?, ?, ?)";
        $this->query($sql, [$orderId, $oldStatus, 0, $note]);
    }

    public function createOrderDetail($data)
    {
        $sql = "INSERT INTO order_details (order_id, product_id, price, quantity) 
                VALUES (:order_id, :product_id, :price, :quantity)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
    }

    public function getOrdersByUser($userId)
    {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getAllOrders()
    {
        $stmt = $this->conn->prepare("SELECT orders.*, users.name AS user_name 
                                      FROM orders 
                                      JOIN users ON orders.user_id = users.id 
                                      ORDER BY orders.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getOrderDetails($orderId)
    {
        $sql = "SELECT od.*, p.name AS product_name, p.image 
                FROM order_details od
                JOIN products p ON od.product_id = p.id
                WHERE od.order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

public function cancelOrder($orderId)
{
    // Lấy trạng thái hiện tại của đơn
    $sql = "SELECT status FROM orders WHERE id = ?";
    $currentStatus = $this->rawQuery($sql, [$orderId])[0]['status'] ?? null;

    if ($currentStatus === null) {
        throw new Exception("Không tìm thấy đơn hàng.");
    }

    if ($currentStatus == 2) { // 2 = Đang giao hàng
        throw new Exception("Không thể hủy đơn hàng khi đang vận chuyển.");
    }

    $this->updateStatus($orderId, 4); // 4 = Đã hủy
}


    public function orderReset($orderId)
    {
        $this->updateStatus($orderId, 1);
    }

    public function allWithUser()
    {
        $sql = "SELECT o.*, u.full_name as user_name FROM orders o 
                JOIN users u ON o.user_id = u.id
                ORDER BY o.id DESC";
        return $this->rawQuery($sql);
    }

    public function findWithUser($id)
    {
        $sql = "SELECT o.*, u.full_name AS user_name, u.email AS user_email, 
                       u.phone AS user_phone, u.address AS user_address
                FROM orders o
                JOIN users u ON o.user_id = u.id
                WHERE o.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserOrderHistory($userId)
    {
        $sql = "SELECT o.*, 
                   CASE o.status
                       WHEN 0 THEN 'Đang đợi xác nhận'
                    WHEN 1 THEN 'Đã xác nhận'
                    WHEN 2 THEN 'Đang giao hàng'
                    WHEN 3 THEN 'Hoàn thành'
                    WHEN 4 THEN 'Đã hủy'
                    ELSE 'Không xác định'
                    END AS status_text
            FROM orders o
            WHERE o.user_id = :user_id
            ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getOrderItemsByUser($userId)
    {
        $sql = "SELECT o.id AS order_id, o.created_at, o.total_price, 
                       od.quantity, od.price, p.name AS product_name
                FROM orders o
                JOIN order_details od ON o.id = od.order_id
                JOIN products p ON od.product_id = p.id
                WHERE o.user_id = :user_id
                ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filter($status, $date)
    {
        $sql = "SELECT orders.*, users.full_name AS user_name
                FROM orders
                JOIN users ON orders.user_id = users.id";

        $conditions = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $conditions[] = "orders.status = ?";
            $params[] = $status;
        }

        if ($date !== null && $date !== '') {
            $startDate = $date . ' 00:00:00';
            $endDate = date('Y-m-d', strtotime($date . ' +1 day')) . ' 00:00:00';
            $conditions[] = "orders.created_at >= ? AND orders.created_at < ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY orders.id DESC";

        return $this->rawQuery($sql, $params);
    }

    public function getDeliveredOrdersByUser($userId)
    {
        $sql = "SELECT o.*, 
                       CASE o.status
                           WHEN 0 THEN 'Đang đợi xác nhận'
                    WHEN 1 THEN 'Đã xác nhận'
                    WHEN 2 THEN 'Đang giao hàng'
                    WHEN 3 THEN 'Hoàn thành'
                    WHEN 4 THEN 'Đã hủy'
                    ELSE 'Không xác định'
                        END AS status_text
                FROM orders o
                WHERE o.user_id = :user_id AND o.status = 3
                ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCanceledOrdersByUser($userId)
    {
        $sql = "SELECT o.*, 
                   CASE o.status
                       WHEN 0 THEN 'Đang đợi xác nhận'
                    WHEN 1 THEN 'Đã xác nhận'
                    WHEN 2 THEN 'Đang giao hàng'
                    WHEN 3 THEN 'Hoàn thành'
                    WHEN 4 THEN 'Đã hủy'
                    ELSE 'Không xác định'
                    END AS status_text
            FROM orders o
            WHERE o.user_id = :user_id AND o.status = 4
            ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getStatusHistory($orderId)
    {
        $history = new OrderStatusHistory();
        return $history->getByOrderId($orderId);
    }

    public function getOrderStatusHistory($orderId)
    {
        $sql = "SELECT * FROM order_status_history 
                WHERE order_id = :order_id 
                ORDER BY changed_at ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // dashboard

    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM orders";
        return $this->conn->query($sql)->fetchColumn();
    }

    public function getTotalRevenue()
    {
        $sql = "SELECT SUM(total_price) FROM orders WHERE status = 3";
        return $this->conn->query($sql)->fetchColumn() ?? 0;
    }

    // 
    // Doanh thu hôm nay
    public function getRevenueToday()
    {
        $sql = "SELECT SUM(total_price) FROM orders 
            WHERE status = 3 AND DATE(created_at) = CURDATE()";
        return $this->conn->query($sql)->fetchColumn() ?? 0;
    }

    // Doanh thu tuần này
    public function getRevenueThisWeek()
    {
        $sql = "SELECT SUM(total_price) FROM orders 
            WHERE status = 3 AND YEARWEEK(created_at, 1) = YEARWEEK(NOW(), 1)";
        return $this->conn->query($sql)->fetchColumn() ?? 0;
    }

    // Doanh thu tháng này
    public function getRevenueThisMonth()
    {
        $sql = "SELECT SUM(total_price) FROM orders 
            WHERE status = 3 AND MONTH(created_at) = MONTH(NOW()) 
            AND YEAR(created_at) = YEAR(NOW())";
        return $this->conn->query($sql)->fetchColumn() ?? 0;
    }

    // Doanh thu theo ngày (7 ngày gần nhất)
    public function getRevenueLast7Days()
    {
        $sql = "
        SELECT DATE(created_at) as date, SUM(total_price) as revenue
        FROM orders
        WHERE status = 3
        GROUP BY DATE(created_at)
        ORDER BY date DESC
        LIMIT 7
    ";
        return $this->rawQuery($sql);
    }

    // Doanh thu theo tuần (4 tuần gần nhất)
    public function getRevenueLast4Weeks()
    {
        $sql = "
        SELECT YEARWEEK(created_at, 1) as week, SUM(total_price) as revenue
        FROM orders
        WHERE status = 3
        GROUP BY YEARWEEK(created_at, 1)
        ORDER BY week DESC
        LIMIT 4
    ";
        return $this->rawQuery($sql);
    }

    // Doanh thu theo tháng (6 tháng gần nhất)
    public function getRevenueLast6Months()
    {
        $sql = "
        SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_price) as revenue
        FROM orders
        WHERE status = 3
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month DESC
        LIMIT 6
    ";
        return $this->rawQuery($sql);
    }

    public function getRevenueByDay($day)
    {
        $sql = "SELECT SUM(total_price) FROM orders WHERE status = 3 AND DATE(created_at) = ?";
        return $this->rawQuery($sql, [$day])[0]['SUM(total_price)'] ?? 0;
    }

    public function getRevenueByWeek($date)
    {
        $sql = "SELECT SUM(total_price) FROM orders WHERE status = 3 AND YEARWEEK(created_at, 1) = YEARWEEK(?, 1)";
        return $this->rawQuery($sql, [$date])[0]['SUM(total_price)'] ?? 0;
    }

    public function getRevenueByMonth($month)
    {
        $sql = "SELECT SUM(total_price) FROM orders WHERE status = 3 AND DATE_FORMAT(created_at, '%Y-%m') = ?";
        return $this->rawQuery($sql, [$month])[0]['SUM(total_price)'] ?? 0;
    }
}
