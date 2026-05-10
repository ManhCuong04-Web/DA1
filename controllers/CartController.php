<?php

class CartController
{
    // Kiểm tra đăng nhập
    private function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: " . ROOT_URL . "?ctl=login");
            exit;
        }
    }

    // Thêm vào giỏ hàng
    public function addToCart()
    {
        $this->requireLogin();

        $carts = $_SESSION['cart'] ?? [];

        $id = $_GET['id'] ?? $_POST['id'] ?? null;
        if (!$id || !is_numeric($id) || $id <= 0) {
            die("ID sản phẩm không hợp lệ.");
        }

        // Ưu tiên lấy từ POST nếu có, không thì lấy từ GET
        if (isset($_POST['quantity'])) {
            $quantity = (int)$_POST['quantity'];
        } elseif (isset($_GET['quantity'])) {
            $quantity = (int)$_GET['quantity'];
        } else {
            $quantity = 1;
        }

        $quantity = max(1, $quantity);

        // Lấy sản phẩm từ DB
        $product = (new Product())->findById($id);
        if (!$product) {
            die("Sản phẩm không tồn tại.");
        }

        $stockQuantity = (int)($product['quantity'] ?? 0);
        if ($stockQuantity <= 0) {
            die("Sản phẩm đã hết hàng.");
        }

        // Nếu sản phẩm đã trong giỏ => cộng dồn nhưng không vượt tồn kho
        if (isset($carts[$id])) {
            $newQuantity = $carts[$id]['quantity'] + $quantity;
            $carts[$id]['quantity'] = min($newQuantity, $stockQuantity);
        } else {
            $carts[$id] = [
                'name'     => $product['name'],
                'image'    => $product['image'],
                'price'    => $product['price'],
                'quantity' => min($quantity, $stockQuantity),
            ];
        }

        // Nếu là mua ngay
        if (isset($_GET['checkout']) && $_GET['checkout'] === 'true') {
            $_SESSION['checkout_cart'] = [
                $id => [
                    'name'     => $product['name'],
                    'image'    => $product['image'],
                    'price'    => $product['price'],
                    'quantity' => min($quantity, $stockQuantity),
                ]
            ];
            header("Location: " . ROOT_URL . "?ctl=view-checkout");
            exit;
        }

        $_SESSION['cart'] = $carts;
        $_SESSION['totalQuantity'] = $this->totalQuantityInCart();

        header("Location: " . ROOT_URL);
        exit;
        
    }


    // Tính tổng số lượng
    public function totalQuantityInCart()
    {
        $carts = $_SESSION['cart'] ?? [];
        return array_sum(array_column($carts, 'quantity'));
    }

    // Hiển thị giỏ hàng
    public function viewCart()
    {
        $carts = $_SESSION['cart'] ?? [];
        $sumPrice = $this->sumPrice();
        $categories = (new Category())->all();

        return view("clients.cart.cart", compact('carts', 'categories', 'sumPrice'));
    }

    // Tính tổng tiền
    public function sumPrice()
    {
        $carts = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($carts as $cart) {
            $total += $cart['quantity'] * $cart['price'];
        }
        return $total;
    }

    // Xóa sản phẩm
    public function deleteProductInCart()
    {
        $id = $_GET['id'] ?? null;
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        $_SESSION['totalQuantity'] = $this->totalQuantityInCart();
        header("Location: " . ROOT_URL . "?ctl=view-cart");
        exit;
    }

    // Hiển thị thanh toán
    public function viewCheckout()
    {
        $this->requireLogin();
        $user = $_SESSION['user'];
        $carts = $_SESSION['cart'] ?? [];
        $sumPrice = $this->sumPrice();

        return view("clients.cart.checkout", compact('user', 'carts', 'sumPrice'));
    }

    // Xử lý thanh toán
    // Xử lý thanh toán
    public function checkOut()
    {
        $this->requireLogin();

        if (empty($_POST['payment_method'])) {
            die("Thiếu phương thức thanh toán!");
        }

        $total = $this->sumPrice();

        // Giới hạn 100 triệu
        if ($total > 100000000) {
            echo "<script>
        alert('Giá trị đơn hàng vượt quá 100 triệu. Nếu bạn muốn mua hàng giá trị lớn, vui lòng liên hệ 0832459331 để được hỗ trợ.');
        window.location.href = '" . ROOT_URL . "?ctl=view-cart';
        </script>";
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $paymentMethod = $_POST['payment_method'];
        $carts = $_SESSION['cart'] ?? [];

        $receiverName = trim($_POST['receiver_name'] ?? '');
        $receiverPhone = trim($_POST['receiver_phone'] ?? '');
        $receiverAddress = trim($_POST['receiver_address'] ?? '');

        $orderModel = new Order();
        $orderId = $orderModel->create([
            'user_id'          => $userId,
            'status'           => 0, // 0 = Chờ thanh toán
            'payment_method'   => $paymentMethod,
            'total_price'      => $total,
            'receiver_name'    => $receiverName,
            'receiver_phone'   => $receiverPhone,
            'receiver_address' => $receiverAddress
        ]);

        foreach ($carts as $productId => $item) {
            $price = $item['price'];
            $orderModel->createOrderDetail([
                'order_id'   => $orderId,
                'product_id' => $productId,
                'price'      => $price,
                'quantity'   => $item['quantity']
            ]);
        }

        // Xóa giỏ hàng
        unset($_SESSION['cart']);
        $_SESSION['totalQuantity'] = 0;

        // Nếu chọn thanh toán qua chuyển khoản ngân hàng → sang trang QR
        if ($paymentMethod === 'bank_transfer') {
            header("Location: " . ROOT_URL . "?ctl=payment_info&order_id=" . $orderId);
            exit;
        }

        // Nếu không phải chuyển khoản → sang trang thành công
        header("Location: " . ROOT_URL . "?ctl=success&id=" . $orderId);
        exit;
    }

public function paymentInfo()
{
    if (!isset($_SESSION['user'])) {
        echo "Bạn chưa đăng nhập!";
        return;
    }

    $userId = $_SESSION['user']['id']; // Lấy user_id từ session
    $orderId = $_GET['id'] ?? null; // ID đơn hàng cần xem

     if (isset($_GET['order_id']) && !empty($_GET['order_id'])) {
        $orderId = (int) $_GET['order_id'];
    } elseif (isset($_POST['order_id']) && !empty($_POST['order_id'])) {
        $orderId = (int) $_POST['order_id'];
    } else {
        echo "Thiếu ID đơn hàng!";
        exit;
    }

    $orderModel = new Order();
    $order = $orderModel->findWithUser($orderId);

    // Kiểm tra quyền xem đơn hàng
    if (!$order || $order['user_id'] != $userId) {
        echo "Bạn không có quyền xem đơn hàng này";
        return;
    }

    // Lấy chi tiết đơn hàng
    $orderDetails = $orderModel->getOrderDetails($orderId);

     return view("clients.user.payment_info", compact('order', 'orderDetails'));

    // return view("clients.user.payment_info", [
    //     'order' => $order,
    //     'orderDetails' => $orderDetails
    // ]);
}





    public function success()
    {
        return view('clients.cart.success');
    }

    // Theo dõi đơn hàng
    // public function orderTracking()
    // {
    //     $this->requireLogin();

    //     $orderId = $_GET['id'] ?? null;
    //     if (!$orderId) {
    //         die("Thiếu ID đơn hàng!");
    //     }

    //     $orderModel = new Order();
    //     $history = $orderModel->getOrderStatusHistory($orderId);
    //     $order = $orderModel->findWithUser($orderId);

    //     return view("clients.user.tracking", compact('history', 'order'));
    // }

    // Theo dõi đơn hàng
public function orderTracking()
{
    $this->requireLogin();

    $orderId = $_GET['id'] ?? null;
    if (!$orderId) {
        die("Thiếu ID đơn hàng!");
    }

    $orderModel = new Order();

    $order   = $orderModel->findWithUser($orderId);
    $history = $orderModel->getOrderStatusHistory($orderId);
    $orderDetails = $orderModel->getOrderDetails($orderId); // danh sách sản phẩm

    return view("clients.user.tracking", compact('order', 'history', 'orderDetails'));
}

    public function deliveredOrders()
    {
        $this->requireLogin();
        $userId = $_SESSION['user']['id'];
        $orders = (new Order())->getDeliveredOrdersByUser($userId);
        return view("clients.user.delivered", compact('orders'));
    }

    public function canceledOrders()
    {
        $this->requireLogin();
        $userId = $_SESSION['user']['id'];
        $orders = (new Order())->getCanceledOrdersByUser($userId);
        return view("clients.user.canceled", compact('orders'));
    }

    public function orderReset()
    {
        $this->requireLogin();
        $orderId = $_GET['id'] ?? null;
        if (!$orderId) {
            die("Thiếu ID đơn hàng để reset.");
        }

        $orderModel = new Order();
        $order = $orderModel->find($orderId);

        if ($order && $order['status'] == 3) {
            die("Không thể reset đơn hàng đã hủy.");
        }

        $orderModel->updateStatus($orderId, 0);
        $orderModel->addOrderStatusHistory($orderId, 'Reset trạng thái về xử lý');

        header("Location: " . ROOT_URL . "?ctl=order-tracking&id=" . $orderId);
        exit;
    }

    public function orderHistory()
    {
        $this->requireLogin();
        $userId = $_SESSION['user']['id'];
        $orders = (new Order())->getUserOrderHistory($userId);
        include ROOT_DIR . "/views/clients/user/order-history.php";
    }

    public function ordersCanceled()
    {
        $this->requireLogin();
        $orderId = $_GET['id'] ?? null;
        if (!$orderId) {
            die("Thiếu ID đơn hàng!");
        }

        $orderModel = new Order();
        $orderModel->cancelOrder($orderId);
        $orderModel->addOrderStatusHistory($orderId, 'Người dùng hủy đơn hàng');

        header("Location: " . ROOT_URL . "?ctl=orders-canceled");
        exit;
    }

    // Cập nhật số lượng trong giỏ hàng
    public function updateCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
            $carts = $_SESSION['cart'] ?? [];
            foreach ($_POST['quantity'] as $id => $qty) {
                $qty = max(1, (int)$qty);
                if (isset($carts[$id])) {
                    $product = (new Product)->findById($id);
                    $stock = $product['quantity'] ?? 0;
                    $carts[$id]['quantity'] = min($qty, $stock);
                }
            }
            $_SESSION['cart'] = $carts;
            header("Location: " . ROOT_URL . "?ctl=view-cart");
            exit;
        }
    }
}
