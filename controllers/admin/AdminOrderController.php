<?php
require_once ROOT_DIR . 'models/Order.php';
require_once ROOT_DIR . 'models/OrderDetail.php'; // Đảm bảo có file này

class AdminOrderController
{
    // Hiển thị danh sách đơn hàng
    public function index()
    {
        $status = $_GET['status'] ?? null;
        $date = $_GET['created_at'] ?? null;

        $orderModel = new Order();

        if ($status !== null || $date !== null) {
            $orders = $orderModel->filter($status, $date);
        } else {
            $orders = $orderModel->allWithUser();
        }

        return view('admin.orders.index', compact('orders', 'status', 'date'));
    }


    // Hiển thị chi tiết đơn hàng
    public function show()
    {
        $id = $_GET['id'] ?? null;
        if (!$id || !is_numeric($id)) {
            die("ID đơn hàng không hợp lệ!");
        }

        // Lấy đơn hàng kèm thông tin user
        $order = (new Order)->findWithUser($id);
        if (!$order) {
            die("Không tìm thấy đơn hàng!");
        }

        // Lấy danh sách sản phẩm trong đơn hàng
        $orderDetails = (new OrderDetail)->getDetailsByOrderId($id);

        // Trả về view
        return view('admin.orders.show', compact('order', 'orderDetails'));
    }

    public function updateStatus()
    {
        $id = $_POST['order_id'] ?? null;

        // Dùng isset() để nhận cả status=0 là hợp lệ
        if ($id === null || !isset($_POST['status'])) {
            die("Thiếu dữ liệu.");
        }

        $status = $_POST['status'] ?? null;

        $orderModel = new Order();
        $order = $orderModel->findWithUser($id);

        if (!$order) {
            die("Không tìm thấy đơn hàng.");
        }

        $oldStatus = $order['status'];

        if ($status <= $oldStatus) {
            $_SESSION['error'] = "Không thể cập nhật trạng thái ngược hoặc trùng.";
            header("Location: " . ADMIN_URL . "?ctl=admin-orders-show&id=" . $id);
            exit;
        }


        // Chỉ trừ số lượng khi từ "Chờ xử lý" (0) → "Đang vận chuyển" (1)
        if ($oldStatus == 0 && $status == 1) {
            $orderDetails = $orderModel->getOrderDetails($id);
            $productModel = new Product();

            foreach ($orderDetails as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];

                // Gọi hàm decreaseQuantity (có kiểm tra tồn kho)
                $success = $productModel->decreaseQuantity($productId, $quantity);

                if (!$success) {
                    die("Sản phẩm ID $productId không đủ số lượng trong kho.");
                }
            }
        }

        // Cập nhật trạng thái đơn hàng
        $orderModel->updateStatus($id, $status);

        header("Location: " . ADMIN_URL . "?ctl=admin-orders-show&id=" . $id);
        exit;
    }
}
